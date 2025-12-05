<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\LoginController;

// --- Public Routes ---
Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

// Login & Logout
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// --- TEACHER ROUTES (Protected by 'web' guard) ---
Route::prefix('teacher')->middleware('auth:web')->group(function () {
    
    Route::get('/dashboard', [TeacherController::class, 'dashboard'])->name('teacher.dashboard');

    // Manage Students
    Route::get('/students', [TeacherController::class, 'students'])->name('teacher.students');
    Route::get('/students/create', [TeacherController::class, 'create'])->name('teacher.students.create');
    Route::post('/students/store', [TeacherController::class, 'store'])->name('teacher.students.store');
    
    Route::get('/students/edit/{id}', [TeacherController::class, 'edit'])->name('teacher.students.edit');
    Route::post('/students/update/{id}', [TeacherController::class, 'update'])->name('teacher.students.update');
    Route::post('/students/delete/{id}', [TeacherController::class, 'delete'])->name('teacher.students.delete');

    // Attendance Monitor
    Route::get('/attendance', [TeacherController::class, 'attendanceMonitor'])->name('teacher.attendance');
    Route::post('/attendance/update/{id}', [TeacherController::class, 'updateAttendance'])->name('teacher.attendance.update');

}); // ✅ Closing bracket ng Teacher Group

// --- STUDENT ROUTES (Protected by 'student' guard) ---
Route::prefix('student')->middleware('auth:student')->group(function () {
    
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('student.dashboard');
    Route::get('/attendance', [StudentController::class, 'attendance'])->name('student.attendance');

}); // ✅ Closing bracket ng Student Group