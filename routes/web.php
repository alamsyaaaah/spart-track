
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SparepartController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\TokoController;
use App\Http\Controllers\RakController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::resource('spareparts', SparepartController::class);

Route::get('/stok', [StokController::class, 'index'])
    ->name('stok.index');

Route::resource('toko', TokoController::class);

Route::resource('rak', RakController::class);