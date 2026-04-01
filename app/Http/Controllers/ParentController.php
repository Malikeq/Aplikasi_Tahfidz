<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\StudentProgress;

class ParentController extends Controller
{
    public function dashboard()
    {
        // Cari siswa berdasarkan username (NIK) yang sama dengan user yang login
        $student = Student::where('nik', auth()->user()->username)
                         ->with('progress')
                         ->first();

        if (!$student) {
            return view('parent.dashboard', [
                'student' => null,
                'juzProgress' => [],
                'overallProgress' => 0,
                'recentProgress' => collect()
            ]);
        }

        // Hitung total halaman yang disetor per juz untuk anak ini (halaman 1-1 = 1 halaman)
        $juzProgress = [];
        $totalProgress = 0;
        $completedJuz = 0;

        for ($juz = 1; $juz <= 30; $juz++) {
            // Get all progress records for this juz
            $progressRecords = $student->progress()
                ->where('juz', $juz)
                ->whereNotNull('start_page')
                ->whereNotNull('end_page')
                ->get();
            
            // Calculate total pages: (end_page - start_page + 1) for each record
            $totalPages = 0;
            foreach ($progressRecords as $record) {
                $totalPages += ($record->end_page - $record->start_page + 1);
            }
            $juzProgress[$juz] = $totalPages;
            $totalProgress += $totalPages;

            // Hitung juz yang sudah selesai (20+ halaman = ~1 juz)
            if ($totalPages >= 20) {
                $completedJuz++;
            }
        }

        // Hitung overall progress (total dari semua juz, cap at 3000 = 30 juz x 100%)
        $overallProgress = min($totalProgress, 3000);

        // Ambil semua progress terurut dari paling awal (untuk penomoran setoran)
        $allProgressAsc = $student->progress()
            ->orderBy('date', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        // Tambahkan nomor urut setoran berdasarkan urutan kronologis
        $numbered = $allProgressAsc->values()->map(function ($item, $index) {
            $item->setoran_number = $index + 1; // setoran ke-1 untuk paling awal
            return $item;
        });

        // Kirim juga 5 terbaru (untuk efisiensi tampilan) namun tetap dengan nomor urut yang benar
        $recentProgress = $numbered->sortByDesc('date')->sortByDesc('id')->take(5)->values();

        return view('parent.dashboard', compact('student', 'juzProgress', 'overallProgress', 'recentProgress', 'completedJuz'));
    }
}
