<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\ReportController;
use Illuminate\Support\Facades\Route;

// AUTH
Route::post('/login', [AuthController::class, 'login']);

// USER YANG SUDAH LOGIN
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/me', [AuthController::class, 'me']);

    // EMPLOYEES
    Route::get('/employees', [EmployeeController::class, 'index']);
    Route::get('/employees/{employee}', [EmployeeController::class, 'show']);

    // ATTENDANCES
    Route::get('/attendances', [AttendanceController::class, 'index']);
    Route::get('/attendances/{attendance}', [AttendanceController::class, 'show']);

    // REPORT
    Route::get('/reports/attendance', [ReportController::class, 'attendance']);

    // ADMIN ONLY
    Route::middleware('admin')->group(function () {

        // Employee CRUD
        Route::post('/employees', [EmployeeController::class, 'store']);
        Route::put('/employees/{employee}', [EmployeeController::class, 'update']);
        Route::patch('/employees/{employee}', [EmployeeController::class, 'update']);
        Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy']);

        // Attendance CRUD
        Route::post('/attendances', [AttendanceController::class, 'store']);
        Route::put('/attendances/{attendance}', [AttendanceController::class, 'update']);
        Route::patch('/attendances/{attendance}', [AttendanceController::class, 'update']);
        Route::delete('/attendances/{attendance}', [AttendanceController::class, 'destroy']);

        // Report CRUD (Admin Only)
        Route::post('/reports/attendance', [ReportController::class, 'store']);
        Route::put('/reports/attendance/{attendance}', [ReportController::class, 'update']);
        Route::patch('/reports/attendance/{attendance}', [ReportController::class, 'update']);
        Route::delete('/reports/attendance/{attendance}', [ReportController::class, 'destroy']);
    });
});