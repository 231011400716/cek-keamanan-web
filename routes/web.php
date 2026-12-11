<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PemilikController;
use App\Http\Controllers\PenghuniController;

Route::get('/', fn() => redirect('/login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

// Rute Pemilik Kos
Route::middleware(['auth', 'role:pemilik'])->prefix('pemilik')->group(function () {
    Route::get('/dashboard', [PemilikController::class, 'dashboard']);

    Route::get('/kamar', [PemilikController::class, 'kamarIndex']);
    Route::post('/kamar', [PemilikController::class, 'kamarStore']);
    Route::put('/kamar/{kamar}', [PemilikController::class, 'kamarUpdate']);
    Route::delete('/kamar/{kamar}', [PemilikController::class, 'kamarDestroy']);

    Route::get('/penghuni', [PemilikController::class, 'penghuniIndex']);
    Route::post('/penghuni', [PemilikController::class, 'penghuniStore']);
    Route::post('/penghuni/{penghuni}/checkout', [PemilikController::class, 'penghuniCheckout']);

    Route::get('/tagihan', [PemilikController::class, 'tagihanIndex']);
    Route::post('/tagihan/generate', [PemilikController::class, 'tagihanGenerateBulanan']);
    Route::post('/tagihan/{tagihan}/verifikasi', [PemilikController::class, 'tagihanVerifikasi']);
    Route::post('/tagihan/{tagihan}/wa', [PemilikController::class, 'tagihanKirimPengingatWa']);

    Route::get('/keluhan', [PemilikController::class, 'keluhanIndex']);
    Route::put('/keluhan/{keluhan}', [PemilikController::class, 'keluhanUpdate']);

    Route::get('/keuangan', [PemilikController::class, 'keuanganIndex']);
    Route::post('/keuangan', [PemilikController::class, 'keuanganStore']);
    Route::get('/keuangan/export', [PemilikController::class, 'keuanganExportCsv']);
    Route::get('/keuangan/cetak', [PemilikController::class, 'keuanganCetak']);
    Route::delete('/keuangan/{keuangan}', [PemilikController::class, 'keuanganDestroy']);

    Route::get('/pengaturan', [PemilikController::class, 'pengaturanIndex']);
    Route::post('/pengaturan', [PemilikController::class, 'pengaturanUpdate']);
    Route::post('/akun', [PemilikController::class, 'akunUpdate']);
    Route::post('/pengumuman', [PemilikController::class, 'pengumumanStore']);
    Route::delete('/pengumuman/{pengumuman}', [PemilikController::class, 'pengumumanDestroy']);
});

// Rute Penghuni Kos
Route::middleware(['auth', 'role:penghuni'])->prefix('penghuni')->group(function () {
    Route::get('/dashboard', [PenghuniController::class, 'dashboard']);
    Route::post('/tagihan/{tagihan}/bayar', [PenghuniController::class, 'uploadBuktiBayar']);
    Route::get('/tagihan/{tagihan}/kuitansi', [PenghuniController::class, 'cetakKuitansi']);
    Route::post('/keluhan', [PenghuniController::class, 'kirimKeluhan']);
});