<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KasController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Bisa diakses Guest)
Route::get('/', [HomeController::class, 'index'])->name('beranda');

// Auth Login & Register
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Direktori Siswa (Publik)
Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
Route::get('/siswa/{id}', [SiswaController::class, 'show'])->name('siswa.show');

// Jadwal Piket & Schedule Kegiatan (Publik)
Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');

// Uang Kas (Publik lihat bulan berjalan)
Route::get('/kas', [KasController::class, 'index'])->name('kas.index');

// Fitur Khusus Pengguna yang Sudah Login
Route::middleware('auth')->group(function () {
    // Organigram, Piket, & Agenda (Khusus PS)
    Route::middleware('role:ps')->group(function () {
        Route::put('/organigram/{id}', [HomeController::class, 'updateOrganigram'])->name('organigram.update');

        Route::post('/jadwal-piket', [JadwalController::class, 'storePiket'])->name('piket.store');
        Route::delete('/jadwal-piket/{id}', [JadwalController::class, 'destroyPiket'])->name('piket.destroy');
        Route::post('/agenda', [JadwalController::class, 'storeAgenda'])->name('agenda.store');
        Route::put('/agenda/{id}', [JadwalController::class, 'updateAgenda'])->name('agenda.update');
        Route::delete('/agenda/{id}', [JadwalController::class, 'destroyAgenda'])->name('agenda.destroy');
    });

    // Lengkapi Profil & Portofolio (Khusus Siswa)
    Route::middleware('role:siswa')->group(function () {
        Route::get('/profil-saya', [SiswaController::class, 'edit'])->name('siswa.edit');
        Route::put('/profil-saya', [SiswaController::class, 'update'])->name('siswa.update');
        Route::post('/portofolio', [SiswaController::class, 'storePortofolio'])->name('portofolio.store');
        Route::delete('/portofolio/{id}', [SiswaController::class, 'destroyPortofolio'])->name('portofolio.destroy');
    });

    // Kelola Kas, History, & Export (Khusus PS & Bendahara)
    Route::middleware('role:ps,bendahara')->group(function () {
        Route::post('/kas', [KasController::class, 'store'])->name('kas.store');
        Route::get('/kas/history', [KasController::class, 'history'])->name('kas.history');
        Route::get('/kas/export', [KasController::class, 'export'])->name('kas.export');
        Route::delete('/kas/{id}', [KasController::class, 'destroy'])->name('kas.destroy');
    });
});
