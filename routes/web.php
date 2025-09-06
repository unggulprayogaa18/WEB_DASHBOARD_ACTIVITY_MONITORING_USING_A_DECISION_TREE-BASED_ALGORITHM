<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\WargaBelajarController;
use App\Http\Controllers\Admin\KegiatanController;
use App\Http\Controllers\Admin\KehadiranController;
use App\Http\Controllers\Admin\KlasifikasiController;
use App\Http\Controllers\Warga\WargaDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini adalah tempat Anda mendaftarkan semua rute untuk aplikasi Anda.
|
*/

// Rute Halaman Utama & Autentikasi
Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// Grup Rute untuk Admin
// Semua rute di sini hanya bisa diakses oleh pengguna yang sudah login dan memiliki peran 'admin'.
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Warga Belajar (hanya create & store yang kita buat)
    // Manajemen Warga Belajar (CRUD Lengkap)
    Route::resource('warga-belajar', WargaBelajarController::class)->names('wargabelajar');
    // Note: Anda bisa menambahkan route resource untuk CRUD lengkap warga belajar di sini jika diperlukan.

    // Manajemen Kegiatan (CRUD Lengkap)
    Route::resource('kegiatan', KegiatanController::class);

    // Manajemen Kehadiran
    Route::get('/kehadiran', [KehadiranController::class, 'index'])->name('kehadiran.index');
    Route::get('/kehadiran/create', [KehadiranController::class, 'create'])->name('kehadiran.create');
    Route::post('/kehadiran', [KehadiranController::class, 'store'])->name('kehadiran.store');

    // Klasifikasi
    Route::get('/klasifikasi', [KlasifikasiController::class, 'index'])->name('klasifikasi.index');
    Route::post('/klasifikasi', [KlasifikasiController::class, 'store'])->name('klasifikasi.store');
});


// Grup Rute untuk Warga Belajar
// Semua rute di sini hanya bisa diakses oleh pengguna yang sudah login dan memiliki peran 'warga_belajar'.
Route::middleware(['auth', 'warga'])->prefix('warga')->name('warga.')->group(function () {

    // Dashboard Warga Belajar
    Route::get('/dashboard', [WargaDashboardController::class, 'index'])->name('dashboard');


});
