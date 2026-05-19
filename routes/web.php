<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\RakController;
use App\Http\Controllers\JenisArsipController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\AuthController;

// --- LOGIN & LOGOUT ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- ROUTE TERPROTEKSI ---
Route::middleware(['auth'])->group(function () {
    
    // Dashboard (Logika sudah pindah ke Controller)
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/tren-detail', [DashboardController::class, 'trenDetail'])->name('dashboard.trenDetail');

    // Laporan & Export
    Route::get('/arsip-cetak/pdf', [ArsipController::class, 'cetak'])->name('arsip.cetak');
    Route::get('/arsip-cetak/excel', [ArsipController::class, 'excel'])->name('arsip.excel');

    // CRUD Utama
    Route::resource('arsip', ArsipController::class);
    Route::resource('peminjaman', PeminjamanController::class);
    Route::put('/peminjaman/{id}/kembali', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembali');
    
    
    // Master Data
    Route::resource('rak', RakController::class);
    Route::resource('jenis-arsip', JenisArsipController::class);
    Route::resource('pegawai', PegawaiController::class);

    // API SPRI
    Route::get('/api/cek-spri/{nomor}', [ArsipController::class, 'cekSpri']);
});

// Ngintip SPRI
Route::get('/intip-spri', [ArsipController::class, 'intipSpri']);