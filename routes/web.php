<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SparepartController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\TokoController;
use App\Http\Controllers\RakController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\SparepartQrController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Login dan logout
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Halaman yang memerlukan login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:Admin')
        ->name('dashboard');

    Route::resource('spareparts', SparepartController::class);

    Route::middleware('role:Admin')
        ->prefix('spareparts/{sparepart}/qr')
        ->name('spareparts.qr.')
        ->controller(SparepartQrController::class)
        ->group(function () {
            Route::get('/', 'show')->name('show');
            Route::get('/download', 'download')->name('download');
        });

    Route::get('/stok', [StokController::class, 'index'])
        ->name('stok.index');

    Route::resource('toko', TokoController::class);

    Route::resource('rak', RakController::class);

    // Transaksi
    Route::get('/transaksi', [TransaksiController::class, 'index'])
        ->name('transaksi.index');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');

    // Manajemen Pegawai (Khusus Admin: membuat dan mengelola akun pegawai)
    Route::middleware('role:Admin')->group(function () {
        Route::resource('pegawai', PegawaiController::class)->except(['show', 'create', 'edit']);
    });
});
