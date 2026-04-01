<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\StudentProgress;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    public function dashboard()
    {
        $students = Student::with('progresses')->get();
        $totalStudents = $students->count();
        $totalActiveStudents = $students->filter(function($student) {
            return $student->progresses->isNotEmpty();
        })->count();

        // Hitung total halaman yang disetor per juz (halaman 1-1 = 1 halaman)
        $juzProgress = [];
        for ($juz = 1; $juz <= 30; $juz++) {
            // Get all progress records for this juz
            $progressRecords = StudentProgress::where('juz', $juz)
                ->whereNotNull('start_page')
                ->whereNotNull('end_page')
                ->get();
            
            // Calculate total pages: (end_page - start_page + 1) for each record
            $totalPages = 0;
            foreach ($progressRecords as $record) {
                $totalPages += ($record->end_page - $record->start_page + 1);
            }
            $juzProgress[$juz] = $totalPages;
        }

        $sub = StudentProgress::select('student_id', DB::raw('MAX(id) as max_id'))
            ->groupBy('student_id');

        $recentProgress = StudentProgress::joinSub($sub, 'latest', function($join) {
            $join->on('student_progress.id', '=', 'latest.max_id');
        })->with('student')->orderBy('date', 'desc')->orderBy('id', 'desc')->take(10)->get();

        return view('teacher.dashboard', compact('students', 'totalStudents', 'totalActiveStudents', 'juzProgress', 'recentProgress'));
    }

    public function students()
    {
        $students = Student::with(['parentUser', 'progress'])->get();
        return view('teacher.students', compact('students'));
    }

    public function viewStudentProgress($id)
    {
        $student = Student::with(['parentUser', 'progress'])->findOrFail($id);

        // Hitung progress per juz (total dari semua setoran)
        $progressData = [];
        $completedJuz = 0;
        for ($juz = 1; $juz <= 30; $juz++) {
            $juzProgress = $student->progress()->where('juz', $juz)->sum('amount');
            $progressData[$juz] = min($juzProgress, 100); // Cap at 100%

            // Hitung juz yang sudah selesai (100%)
            if ($progressData[$juz] >= 100) {
                $completedJuz++;
            }
        }

        // Hitung total progress
        $totalProgress = $student->progress()->sum('amount');
        $totalPossible = 30 * 100; // Asumsi setiap juz maksimal 100%
        $overallProgress = $totalPossible > 0 ? ($totalProgress / $totalPossible) * 100 : 0;

        // Ambil riwayat progress lengkap terurut dari paling awal (untuk penomoran setoran)
        $allProgressAsc = $student->progress()
            ->orderBy('date', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        // Tambahkan nomor urut setoran berdasarkan urutan kronologis
        $numbered = $allProgressAsc->values()->map(function ($item, $index) {
            $item->setoran_number = $index + 1; // setoran ke-1 untuk paling awal
            return $item;
        });

        // Kirim juga 10 terbaru (untuk efisiensi tampilan) namun tetap dengan nomor urut yang benar
        $recentProgress = $numbered->sortByDesc('date')->sortByDesc('id')->take(10)->values();

        return response()->json([
            'student' => $student,
            'progressData' => $progressData,
            'overallProgress' => round($overallProgress, 2),
            'recentProgress' => $recentProgress,
            'completedJuz' => $completedJuz
        ]);
    }

    public function addProgress(Request $request, $id)
    {
        try {
            Log::info('AddProgress called', [
                'student_id' => $id,
                'request_data' => $request->all(),
                'user' => auth()->user()
            ]);

            $request->validate([
                'juz' => 'required|integer|min:1|max:30',
                'surah' => 'nullable|string|max:255',
                'start_ayah' => 'nullable|integer|min:1',
                'end_ayah' => 'nullable|integer|min:1',
                'start_page' => 'nullable|integer|min:1',
                'end_page' => 'nullable|integer|min:1',
                'detail' => 'nullable|string|max:255',
                'amount' => 'required|integer|min:1|max:100',
                'date' => 'nullable|date',
            ]);

            $student = Student::findOrFail($id);

            Log::info('Student found', ['student' => $student]);

            // Create new progress record (keep history)
            $progress = StudentProgress::create([
                'student_id' => $id,
                'juz' => $request->juz,
                'surah' => $request->surah,
                'start_ayah' => $request->start_ayah,
                'end_ayah' => $request->end_ayah,
                'start_page' => $request->start_page,
                'end_page' => $request->end_page,
                'detail' => $request->detail,
                'amount' => $request->amount,
                'date' => $request->date ?? now(),
            ]);

            Log::info('Progress created/updated', ['progress' => $progress]);

            return response()->json([
                'success' => true,
                'message' => 'Progress hafalan berhasil ditambahkan!',
                'data' => $progress
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation error', ['errors' => $e->errors()]);
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('AddProgress error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateProgress(Request $request, $studentId)
    {
        $request->validate([
            'juz' => 'required|integer|min:1|max:30',
            'detail' => 'nullable|string|max:255',
            'amount' => 'nullable|integer|min:0',
            'date' => 'nullable|date',
        ]);

        StudentProgress::updateOrCreate(
            ['student_id' => $studentId, 'juz' => $request->juz],
            [
                'detail' => $request->detail,
                'amount' => $request->amount ?? 0,
                'date' => $request->date ?? now(),
            ]
        );

        return redirect()->back()->with('success', 'Progress hafalan berhasil diperbarui!');
    }

    public function deleteProgress($progressId)
    {
        try {
            $progress = StudentProgress::findOrFail($progressId);
            $progress->delete();

            return response()->json([
                'success' => true,
                'message' => 'Riwayat setoran berhasil dihapus!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus riwayat setoran: ' . $e->getMessage()
            ], 500);
        }
    }
}
