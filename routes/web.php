<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// Route default langsung ke dashboard
Route::get('/', [DashboardController::class, 'index'])->name('home');

// Dashboard (tetap bisa diakses via /dashboard)
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Resource Routes lainnya tetap sama...
Route::resource('room-types', RoomTypeController::class);
Route::resource('rooms', RoomController::class);
Route::resource('bookings', BookingController::class);

Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('/reports/download-pdf', [ReportController::class, 'downloadPdf'])->name('reports.download-pdf');
