<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PenggajianController;
use App\Http\Controllers\SlipGajiController;
use App\Http\Controllers\DashboardController;

// ==========================================
// 1. RUTE OTENTIKASI (Bisa diakses publik / tamu)
// ==========================================
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.process');

Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);


// ==========================================
// 2. RUTE YANG WAJIB LOGIN (Dilindungi Middleware)
// ==========================================
Route::middleware(['auth'])->group(function () {
    
    // Halaman Utama / Dashboard diarahkan langsung ke DashboardController
    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Route Aplikasi (CRUD)
    Route::resource('jabatan', JabatanController::class);
    Route::resource('pegawai', PegawaiController::class);
    Route::resource('penggajian', PenggajianController::class);
    Route::resource('slip_gaji', SlipGajiController::class);

    // Route khusus cetak slip gaji
    Route::get('/penggajian/{id}/slip', [SlipGajiController::class, 'cetak'])->name('penggajian.slip');
    Route::get('/slip-gaji', [SlipGajiController::class, 'index'])->name('slip_gaji.index');

    // Route Logout
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});