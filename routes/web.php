
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SparepartController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\TokoController;
use App\Http\Controllers\RakController;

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

    Route::get('/stok', [StokController::class, 'index'])
        ->name('stok.index');

    Route::resource('toko', TokoController::class);

    Route::resource('rak', RakController::class);
});
