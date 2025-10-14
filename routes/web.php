<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EdukasiController;
use App\Http\Controllers\LaporController;
use App\Http\Controllers\NavigasiController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\TrayekController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// =========================================================================
// RUTE PUBLIK (Bisa diakses siapa saja)
// =========================================================================
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Fitur Navigasi (Halaman Utama dan API-nya)
Route::get('/navigasi', [NavigasiController::class, 'index'])->name('navigasi.index');
Route::get('/api/lokasi/all', [NavigasiController::class, 'getAllLokasi'])->name('api.lokasi.all'); // TAMBAHKAN INI
Route::get('/api/rute/search', [NavigasiController::class, 'search'])->name('api.rute.search'); // TAMBAHKAN INI

// Fitur Lihat Trayek
Route::get('/trayek', [TrayekController::class, 'index'])->name('trayek.index');
Route::get('/trayek/{idtrayek}', [TrayekController::class, 'show'])->name('trayek.show');

// Fitur Edukasi
Route::get('/edukasi', [EdukasiController::class, 'index'])->name('edukasi.index');



// =========================================================================
// RUTE KHUSUS PENGGUNA (Hanya untuk yang SUDAH login)
// =========================================================================
Route::middleware('auth')->group(function () {
    // Profil Pengguna
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Fitur Lapor Dinas
    Route::get('/lapor', [LaporController::class, 'create'])->name('lapor.create');
    Route::post('/lapor', [LaporController::class, 'store'])->name('lapor.store');
    Route::get('/lapor/riwayat', [LaporController::class, 'history'])->name('lapor.history');
});

// =========================================================================
// RUTE KHUSUS TAMU (Hanya untuk yang BELUM login)
// =========================================================================
Route::middleware('guest')->group(function () {
    // Pastikan baris untuk register ada dan punya nama
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    // PASTIKAN BARIS INI ADA PERSIS SEPERTI DI BAWAH
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

    // Pastikan baris untuk submit login ada dan punya nama
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});