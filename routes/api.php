<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\TokoApiController;
use App\Http\Controllers\Api\SparepartApiController;
use App\Http\Controllers\Api\StockApiController;
use App\Http\Controllers\Api\PembelianApiController;

Route::post('/login', [AuthApiController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);

    Route::get('/user', [AuthApiController::class, 'user']);

    Route::get(
        '/spareparts/barcode/{barcode}',
        [SparepartApiController::class, 'showByBarcode']
    );

    Route::get('/tokos', [TokoApiController::class, 'index']);

    Route::get('/spareparts', [SparepartApiController::class, 'index']);

    Route::get('/stocks', [StockApiController::class, 'index']);

    Route::post('/pembelian', [PembelianApiController::class, 'store']);
});