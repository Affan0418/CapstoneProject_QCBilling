<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman awal otomatis arahkan sesuai status login
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Rute Guest (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Rute Authenticated (Sudah Login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // 1 Dashboard Tunggal untuk semua role
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pembatas akses fitur khusus Region
    Route::middleware('role:region')->group(function () {
        // Nanti diisi: Monitoring Agency, Laporan Regional, dll.
    });

    // Pembatas akses fitur khusus Admin Branch
    Route::middleware('role:admin_branch')->group(function () {
        // Nanti diisi: Import Excel Pelanggan, Tambah Pelanggan, Data Sales, dll.
    });

    // Pembatas akses fitur khusus Agency (SPV)
    Route::middleware('role:agency')->group(function () {
        // Nanti diisi: Daftar Pelanggan Agency, Form Input QC, dll.
    });

    // Pembatas akses fitur bersama (misal: Daftar Pelanggan untuk Region, Branch, Agency)
    Route::middleware('role:region,admin_branch,agency')->group(function () {
        // Nanti diisi: Detail / Daftar Pelanggan (dengan filter data scoping di controller)
    });
});