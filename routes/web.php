
<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ParticipantController;
use Illuminate\Support\Facades\Route;

// Login dan logout
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Halaman aplikasi
Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    // Audit Log
    Route::get('/audit-logs', [AuditLogController::class, 'index'])
        ->name('audit-logs.index');

    // Export Course
    Route::get('/courses/export/csv', [CourseController::class, 'exportCsv'])
        ->name('courses.export.csv');

    Route::get('/courses/export/pdf', [CourseController::class, 'exportPdf'])
        ->name('courses.export.pdf');

    // Course
    Route::get('/courses/availability', [CourseController::class, 'availability'])
        ->name('courses.availability');

    Route::resource('courses', CourseController::class);

    // Export Enrollment
    Route::get('/enrollments/export/csv', [EnrollmentController::class, 'exportCsv'])
        ->name('enrollments.export.csv');

    Route::get('/enrollments/export/pdf', [EnrollmentController::class, 'exportPdf'])
        ->name('enrollments.export.pdf');

    // Enrollment
    Route::resource('enrollments', EnrollmentController::class);

    // Participant
    Route::get('/participants', [ParticipantController::class, 'index'])
        ->name('participants.index');

    Route::get('/participants/export/csv', [ParticipantController::class, 'exportCsv'])
        ->name('participants.export.csv');

    Route::get('/participants/export/pdf', [ParticipantController::class, 'exportPdf'])
        ->name('participants.export.pdf');

    // Pendaftaran
    Route::get('/pendaftaran', function () {
        return redirect()->route('enrollments.create');
    });
});
