<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    AuthController,
    StudentController,
    LecturerController,
    SubjectController,
    ClassController,
    AttendanceSessionController,
    AttendanceRecordController,
    FaceController,
    NotificationController,
    ReportController
};

// ==== AUTH ====
Route::post('/auth/login', [AuthController::class, 'login']);

// ==== PROTECTED ROUTES ====
Route::middleware('auth:sanctum')->group(function () {

    // Auth info
    Route::get('/auth/profile', [AuthController::class, 'profile']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // RESTful APIs
    Route::apiResource('students', StudentController::class);
    Route::apiResource('lecturers', LecturerController::class);
    Route::apiResource('subjects', SubjectController::class);
    Route::apiResource('classes', ClassController::class);
    Route::apiResource('attendance-sessions', AttendanceSessionController::class);
    Route::apiResource('attendance-records', AttendanceRecordController::class);
    Route::apiResource('faces', FaceController::class);
    Route::apiResource('notifications', NotificationController::class);

    // Reports
    Route::get('/reports/attendance-summary', [ReportController::class, 'attendanceSummary']);
});
