<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemoDataController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::post('/attendance/{employee}/clock-in', [AttendanceController::class, 'clockIn'])
    ->name('attendance.clock-in');

Route::post('/attendance/{employee}/clock-out', [AttendanceController::class, 'clockOut'])
    ->name('attendance.clock-out');

Route::post('/demo/reset', [DemoDataController::class, 'reset'])
    ->name('demo.reset');
