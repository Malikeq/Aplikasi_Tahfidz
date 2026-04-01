<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ParentController;
use App\Http\Controllers\NewsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [NewsController::class, 'landing'])->name('landing');
Route::get('/news/image/{filename}', [NewsController::class, 'getNewsImage'])->name('news.image');

// Redirect dashboard berdasarkan role
Route::get('/dashboard', function () {
    $user = auth()->user();
    switch ($user->role) {
        case 'admin':
            return redirect()->route('admin.dashboard');
        case 'teacher':
            return redirect()->route('teacher.dashboard');
        case 'parent':
            return redirect()->route('parent.dashboard');
        default:
            return redirect()->route('login');
    }
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    // News management
    Route::get('/news', [NewsController::class, 'index'])->name('news.index');
    Route::post('/news', [NewsController::class, 'store'])->name('news.store');
    Route::delete('/news/{id}', [NewsController::class, 'destroy'])->name('news.delete');

    // User management
    Route::get('/users', [AdminController::class, 'manageUsers'])->name('users');
    Route::post('/users', [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users/check-nisn', [AdminController::class, 'checkNisn'])->name('users.checkNisn');
    Route::post('/users/check-name', [AdminController::class, 'checkName'])->name('users.checkName');
    Route::post('/users/check-student', [AdminController::class, 'checkStudent'])->name('users.checkStudent');
    Route::post('/users/check-child-name', [AdminController::class, 'checkChildName'])->name('users.checkChildName');
    Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::get('/users/{id}/student', [AdminController::class, 'getStudent'])->name('users.student');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.delete');

    // Student management
    Route::get('/students', [AdminController::class, 'manageStudents'])->name('students');
    Route::post('/students', [AdminController::class, 'createStudent'])->name('students.create');
    Route::post('/students/bulk-class', [AdminController::class, 'bulkUpdateClass'])->name('students.bulkClass');
    Route::delete('/students/bulk-delete', [AdminController::class, 'bulkDeleteStudents'])->name('students.bulkDelete');
    Route::get('/students/{id}/progress', [AdminController::class, 'viewStudentProgress'])->name('students.progress');
    Route::get('/students/{id}/edit', [AdminController::class, 'editStudent'])->name('students.edit');
    Route::put('/students/{id}', [AdminController::class, 'updateStudent'])->name('students.update');
    Route::delete('/students/{id}', [AdminController::class, 'deleteStudent'])->name('students.delete');
    Route::delete('/progress/{progress}', [AdminController::class, 'deleteProgress'])->name('progress.delete');
});

// Teacher routes
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', [TeacherController::class, 'dashboard'])->name('dashboard');
    Route::get('/students', [TeacherController::class, 'students'])->name('students');
    Route::get('/students/{id}/progress', [TeacherController::class, 'viewStudentProgress'])->name('students.progress');
    Route::post('/students/{id}/progress', [TeacherController::class, 'addProgress'])->name('students.progress.add');
    Route::post('/students/{student}/progress', [TeacherController::class, 'updateProgress'])->name('progress.update');
    Route::delete('/progress/{progress}', [TeacherController::class, 'deleteProgress'])->name('progress.delete');
});

// Parent routes
Route::middleware(['auth', 'role:parent'])->prefix('parent')->name('parent.')->group(function () {
    Route::get('/dashboard', [ParentController::class, 'dashboard'])->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
