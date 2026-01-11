<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\TeacherDashboardController;
use App\Http\Controllers\StudentCourseController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeacherCourseController;
use App\Http\Controllers\TeacherAssignmentController;

Route::get('/', fn() => view('welcome'));

// ----- Login -----
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// ----- Register Student -----
Route::get('/register/student', [AuthController::class, 'showStudentRegister'])->name('register.student');
Route::post('/register/student', [AuthController::class, 'registerStudent'])->name('register.student.post');

// ----- Register Teacher -----
Route::get('/register/teacher', [AuthController::class, 'showTeacherRegister'])->name('register.teacher');
Route::post('/register/teacher', [AuthController::class, 'registerTeacher'])->name('register.teacher.post');

// ----- Student Dashboard -----
Route::get('/student/dashboard', fn() => view('auth.student-dashboard'))->name('student.dashboard');

// ----- Logout -----
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// ----- Course Details ----
Route::get('/student/courses', [StudentCourseController::class, 'index'])->name('student.courses');
Route::get('/student/courses/{id}', [StudentCourseController::class, 'show'])->name('student.course.detail');

// ----- Teacher Dashboard -----
Route::get('/teacher/dashboard', [TeacherDashboardController::class, 'index'])
     ->name('teacher.dashboard');

// ----- Teacher Courses -----
Route::get('/teacher/courses', [TeacherCourseController::class, 'index'])->name('teacher.courses');
Route::get('/teacher/courses/{cid}', [TeacherCourseController::class, 'show'])->name('teacher.course.details');

// ----- Teacher Materials (lectures) -----
Route::post('/teacher/courses/{cid}/materials/add', [TeacherCourseController::class, 'addMaterial'])->name('teacher.material.add');
Route::get('/teacher/materials/{mid}/edit', [TeacherCourseController::class, 'editMaterial'])->name('teacher.material.edit');
Route::put('/teacher/materials/{mid}', [TeacherCourseController::class, 'updateMaterial'])->name('teacher.material.update');
Route::delete('/teacher/materials/{mid}', [TeacherCourseController::class, 'deleteMaterial'])->name('teacher.material.delete');

// ----- Teacher Assignments -----
Route::get('/teacher/assignments', [TeacherAssignmentController::class, 'index'])->name('teacher.assignments');
Route::post('/teacher/assignments', [TeacherAssignmentController::class, 'store'])->name('teacher.assignment.store');
Route::put('/teacher/assignments/{aid}', [TeacherAssignmentController::class, 'update'])->name('teacher.assignment.update');
Route::delete('/teacher/assignments/{aid}', [TeacherAssignmentController::class, 'destroy'])->name('teacher.assignment.delete');
