<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Student;
use App\Models\StudentProgress;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    public function dashboard()
    {
        $students = Student::with('progresses')->get();
        $totalStudents = $students->count();
        $totalActiveStudents = $students->filter(function($student) {
            return $student->progresses->isNotEmpty();
        })->count();

        // Hitung jumlah siswa per juz (siswa yang memiliki progress di juz tersebut)
        $juzData = [];
        for ($juz = 1; $juz <= 30; $juz++) {
            $studentCount = Student::whereHas('progress', function($query) use ($juz) {
                $query->where('juz', $juz);
            })->count();
            $juzData[$juz] = $studentCount;
        }

        $sub = StudentProgress::select('student_id', DB::raw('MAX(id) as max_id'))
            ->groupBy('student_id');

        $recentProgress = StudentProgress::joinSub($sub, 'latest', function($join) {
            $join->on('student_progress.id', '=', 'latest.max_id');
        })->with('student')->orderBy('date', 'desc')->orderBy('id', 'desc')->take(10)->get();

        return view('admin.dashboard', compact('students', 'totalStudents', 'totalActiveStudents', 'juzData', 'recentProgress'));
    }

    public function manageUsers()
    {
        $users = User::with('student')->whereIn('role', ['admin', 'teacher', 'parent'])->orderBy('created_at', 'desc')->get();
        return view('admin.users', compact('users'));
    }

    public function manageTeachers()
    {
        $teachers = User::where('role', 'teacher')->get();
        return view('admin.teachers.index', compact('teachers'));
    }

    public function createUser(Request $request)
    {
        Log::info('Create user request:', $request->all());

        $role = $request->role;

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'role' => 'required|in:admin,teacher,parent',
            'password' => 'required|string|min:8',
        ];

        // Custom validation for admin/teacher name uniqueness
        if (in_array($role, ['admin', 'teacher'])) {
            $existingUser = User::where('name', $request->name)
                ->whereIn('role', ['admin', 'teacher'])
                ->first();
            if ($existingUser) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Validasi gagal.',
                        'errors' => ['name' => ['Nama sudah digunakan untuk admin atau teacher.']],
                    ], 422);
                }
                return redirect()->back()
                    ->withErrors(['name' => 'Nama sudah digunakan untuk admin atau teacher.'])
                    ->withInput();
            }
        }

        if ($role === 'parent') {
            $rules['nik'] = ['required', 'string', 'size:10', 'regex:/^[0-9]+$/'];
            $rules['child_name'] = ['required', 'string', 'max:255'];
            // Custom validation for child_name uniqueness (case-insensitive)
            $rules['child_name'][] = function ($attribute, $value, $fail) {
                $existing = Student::whereRaw('LOWER(name) = ?', [strtolower($value)])->first();
                if ($existing) {
                    $fail('Nama anak sudah digunakan.');
                }
            };
        } else {
            $rules['nik'] = ['required', 'string'];
        }

        // Custom validation for username uniqueness (case-sensitive)
        $rules['nik'][] = function ($attribute, $value, $fail) {
            $existing = User::whereRaw('username = BINARY ?', [$value])->first();
            if ($existing) {
                $fail('Username sudah digunakan.');
            }
        };

        $messages = [
            'name.required' => 'Nama wajib diisi.',
            'name.string' => 'Nama harus berupa teks.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'email.email' => 'Email harus berformat valid.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role tidak valid.',
            'nik.required' => 'NISN wajib diisi.',
            'nik.string' => 'NISN harus berupa teks.',
            'nik.size' => 'NISN harus 10 digit.',
            'nik.regex' => 'NISN harus berupa angka.',
            'child_name.required' => 'Nama anak wajib diisi.',
            'child_name.string' => 'Nama anak harus berupa teks.',
            'child_name.max' => 'Nama anak maksimal 255 karakter.',
            'password.required' => 'Password wajib diisi.',
            'password.string' => 'Password harus berupa teks.',
            'password.min' => 'Password minimal 8 karakter.',
        ];

        try {
            // Validate the request
            $validated = $request->validate($rules, $messages);
            Log::info('Validation passed', $validated);

            DB::beginTransaction();

            // For parent users, we'll use the NIK as is for the username
            // but we'll modify it slightly for the student record to ensure uniqueness
            $username = $request->nik;
            $studentNik = $request->nik;

            if ($role === 'parent') {
                // Check if student exists with the NIK and name
                $student = Student::where('nik', $request->nik)->where('name', $request->child_name)->first();
                // If not exists, it's okay, just create the user
                $studentNik = $request->nik;
            }

            // Create the user
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
                'username' => $username,
                'role' => $request->role,
                'password' => Hash::make($request->password),
            ];
            Log::info('Creating user with data:', $userData);

            $user = User::create($userData);
            Log::info('User created successfully', ['user_id' => $user->id]);

            // If the role is parent, link to existing student and set child fields
            if ($role === 'parent') {
                $user->child_nik = $request->nik;
                $user->child_name = $request->child_name;
                $user->save();
                if ($student) {
                    $student->update(['user_id' => $user->id]);
                }
            }

            DB::commit();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'User berhasil dibuat!',
                ]);
            }

            return redirect()->route('admin.users')
                ->with('success', 'User berhasil dibuat!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation error', ['errors' => $e->errors()]);
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Validasi gagal.',
                    'errors' => $e->errors(),
                ], 422);
            }
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating user: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal membuat user: ' . $e->getMessage(),
                ], 500);
            }
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal membuat user: ' . $e->getMessage());
        }
    }

    public function editUser($id)
    {
        try {
            $user = User::findOrFail($id);
            return response()->json([
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'username' => $user->username,
                    'role' => $user->role,
                    'child_name' => $user->child_name
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Error fetching user data: ' . $e->getMessage());
            return response()->json([
                'error' => 'Failed to fetch user data',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $role = $request->role;

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'role' => 'required|in:admin,teacher,parent',
        ];

        if ($role === 'parent') {
            $rules['nik'] = ['required', 'string', 'size:10', 'regex:/^[0-9]+$/'];
            // For update, child_name may not be present, but if role is parent, assume it's there
            if ($request->has('child_name')) {
                $rules['child_name'] = ['required', 'string', 'max:255'];
                // Custom validation for child_name uniqueness (case-insensitive), exclude current user's student
                $rules['child_name'][] = function ($attribute, $value, $fail) use ($user) {
                    $existing = Student::whereRaw('LOWER(name) = ?', [strtolower($value)])
                        ->when($user->student, function($query) use ($user) {
                            return $query->where('id', '!=', $user->student->id);
                        })
                        ->first();
                    if ($existing) {
                        $fail('Nama anak sudah digunakan.');
                    }
                };
            }
        } else {
            $rules['nik'] = ['required', 'string'];
        }

        // Custom validation for username uniqueness (case-sensitive)
        $rules['nik'][] = function ($attribute, $value, $fail) use ($id) {
            $existing = User::whereRaw('username = BINARY ?', [$value])
                ->where('id', '!=', $id)
                ->first();
            if ($existing) {
                $fail('Username sudah digunakan.');
            }
        };

        // Jika password diisi, validasi password
        if ($request->filled('password')) {
            $rules['password'] = 'string|min:8';
        }

        $messages = [
            'name.required' => 'Nama wajib diisi.',
            'name.string' => 'Nama harus berupa teks.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'email.email' => 'Email harus berformat valid.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role tidak valid.',
            'nik.required' => 'NISN wajib diisi.',
            'nik.string' => 'NISN harus berupa teks.',
            'nik.size' => 'NISN harus 10 digit.',
            'nik.regex' => 'NISN harus berupa angka.',
            'password.string' => 'Password harus berupa teks.',
            'password.min' => 'Password minimal 8 karakter.',
        ];

        $request->validate($rules, $messages);

        // Prevent changing parent role to admin
        if ($user->role === 'parent' && $request->role === 'admin') {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Tidak dapat mengubah role orang tua menjadi admin.',
                ], 422);
            }

            return redirect()->back()->with('error', 'Tidak dapat mengubah role orang tua menjadi admin.');
        }

        // Custom validation for admin/teacher name uniqueness
        if (in_array($request->role, ['admin', 'teacher'])) {
            $existingUser = User::where('name', $request->name)
                ->whereIn('role', ['admin', 'teacher'])
                ->where('id', '!=', $id)
                ->first();
            if ($existingUser) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Validasi gagal.',
                        'errors' => [
                            'name' => ['Nama sudah digunakan untuk admin atau teacher.'],
                        ],
                    ], 422);
                }

                return redirect()->back()
                    ->withErrors(['name' => 'Nama sudah digunakan untuk admin atau teacher.'])
                    ->withInput();
            }
        }

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        // Set username = NISN for all roles
        $userData['username'] = $request->nik;

        // Update password jika diisi
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        // If role is parent, update child fields
        if ($role === 'parent') {
            $userData['child_nik'] = $request->nik;
            $userData['child_name'] = $request->child_name;
        }

        $user->update($userData);

        // Sync changes to Student record if the user is a parent
        if ($role === 'parent') {
            // Find the associated student
            // We use the relationship or find by user_id to be safe
            $student = $user->student ?? Student::where('user_id', $user->id)->first();
            
            if ($student) {
                $student->update([
                    'name' => $userData['child_name'],
                    'nik' => $userData['child_nik'],
                ]);
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'User berhasil diperbarui!',
            ]);
        }

        return redirect()->back()->with('success', 'User berhasil diperbarui!');
    }

    public function deleteUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Jangan hapus admin
        if ($user->role === 'admin') {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Tidak dapat menghapus admin!',
                ], 403);
            }

            return redirect()->back()->with('error', 'Tidak dapat menghapus admin!');
        }

        // Jangan hapus diri sendiri
        if ($user->id === auth()->id()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Tidak dapat menghapus akun sendiri!',
                ], 403);
            }

            return redirect()->back()->with('error', 'Tidak dapat menghapus akun sendiri!');
        }

        $user->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'User berhasil dihapus!',
            ]);
        }

        return redirect()->back()->with('success', 'User berhasil dihapus!');
    }

    public function checkNisn(Request $request)
    {
        $nik = $request->input('nik');
        $excludeId = $request->input('exclude_id', null);

        $exists = User::whereRaw('username = BINARY ?', [$nik])->when($excludeId, function($query) use ($excludeId) {
            return $query->where('id', '!=', $excludeId);
        })->exists();

        return response()->json(['exists' => $exists]);
    }

    public function checkName(Request $request)
    {
        $name = $request->input('name');
        $excludeId = $request->input('exclude_id', null);

        $exists = User::where('name', $name)
            ->whereIn('role', ['admin', 'teacher'])
            ->when($excludeId, function($query) use ($excludeId) {
                return $query->where('id', '!=', $excludeId);
            })->exists();

        return response()->json(['exists' => $exists]);
    }

    public function checkStudent(Request $request)
    {
        $nik = $request->input('nik');
        $childName = $request->input('child_name');

        $exists = Student::where('nik', $nik)->where('name', $childName)->exists();

        return response()->json(['exists' => $exists]);
    }

    public function checkChildName(Request $request)
    {
        $childName = $request->input('child_name');

        $exists = Student::whereRaw('LOWER(name) = ?', [strtolower($childName)])->exists();

        return response()->json(['exists' => $exists]);
    }

    public function getStudent($userId)
    {
        $user = User::findOrFail($userId);
        if ($user->role === 'parent' && ($user->student || ($user->child_nik && $user->child_name))) {
            if ($user->student) {
                return response()->json(['student' => $user->student]);
            } elseif ($user->child_nik && $user->child_name) {
                return response()->json(['student' => ['nik' => $user->child_nik, 'name' => $user->child_name]]);
            }
        }
        return response()->json(['student' => null]);
    }

    public function manageStudents()
    {
        $students = Student::with('parentUser')->get();
        $users = User::where('role', 'parent')->get();
        return view('admin.students', compact('students', 'users'));
    }

    public function createStudent(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|regex:/^[A-Za-z\s]+$/',
            'nik' => 'required|string|regex:/^[0-9]{10}$/|unique:students',
            'user_id' => 'nullable|exists:users,id',
            'class' => 'nullable|string|regex:/^[0-9]{1,2}$/',
        ]);

        $student = Student::create($request->all());

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Siswa berhasil ditambahkan!']);
        }

        return redirect()->back()->with('success', 'Siswa berhasil ditambahkan!');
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

    public function editStudent($id)
    {
        $student = Student::with('parentUser')->findOrFail($id);
        return response()->json($student);
    }

    public function updateStudent(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|regex:/^[A-Za-z\s]+$/',
            'nik' => 'required|string|size:10|unique:students,nik,' . $id . '|regex:/^[0-9]+$/',
            'user_id' => 'nullable|exists:users,id',
            'class' => 'nullable|string|regex:/^[0-9]{1,2}$/',
        ]);

        $student->update($request->all());

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Siswa berhasil diperbarui!']);
        }

        return redirect()->back()->with('success', 'Siswa berhasil diperbarui!');
    }

    public function deleteStudent(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Siswa berhasil dihapus!']);
        }

        return redirect()->back()->with('success', 'Siswa berhasil dihapus!');
    }

    public function deleteProgress($id)
    {
        try {
            $progress = StudentProgress::findOrFail($id);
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

    public function bulkUpdateClass(Request $request)
    {
        $validated = $request->validate([
            'student_ids' => 'required|array|min:1',
            'student_ids.*' => 'integer|exists:students,id',
            'action' => 'required|in:set,increment',
            'class' => 'nullable|string|max:255',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $students = Student::whereIn('id', $validated['student_ids'])->get();

                if ($validated['action'] === 'set') {
                    $newClass = $validated['class'] ?? '';
                    foreach ($students as $s) {
                        $s->class = $newClass;
                        $s->save();
                    }
                } else {
                    // increment: naikan tingkat kelas secara sederhana, misal "Kelas 1" -> "Kelas 2"
                    foreach ($students as $s) {
                        $current = trim((string)($s->class ?? ''));

                        // Coba deteksi angka terakhir dan naikkan +1
                        if (preg_match('/(\d+)$/', $current, $m)) {
                            $num = (int)$m[1] + 1;
                            $s->class = preg_replace('/(\d+)$/', (string)$num, $current);
                        } else {
                            // Jika tidak ada angka, tambahkan suffix sederhana
                            $s->class = $current === '' ? 'Kelas 1' : ($current . ' +1');
                        }
                        $s->save();
                    }
                }
            });

            return response()->json(['success' => true, 'message' => 'Kelas siswa berhasil diperbarui secara massal']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal memperbarui kelas massal: ' . $e->getMessage()], 500);
        }
    }

    public function bulkDeleteStudents(Request $request)
    {
        try {
            $request->validate([
                'ids' => 'required|array',
                'ids.*' => 'integer|exists:students,id'
            ]);

            $ids = $request->ids;
            Student::whereIn('id', $ids)->delete();

            return response()->json(['success' => true, 'message' => count($ids) . ' siswa berhasil dihapus']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal menghapus siswa: ' . $e->getMessage()], 500);
        }
    }
}
