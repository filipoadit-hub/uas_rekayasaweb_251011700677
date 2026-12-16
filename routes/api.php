<?php

use App\Http\Controllers\Api\V1\AsetApiController;
use App\Http\Controllers\Api\V1\AuthApiController;
use App\Http\Controllers\Api\V1\PeminjamanApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Autentikasi API (Public)
    Route::post('/login', [AuthApiController::class, 'login'])->middleware('throttle:5,1');

    // Endpoint terproteksi Sanctum
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthApiController::class, 'me']);
        Route::post('/logout', [AuthApiController::class, 'logout']);

        // Read Aset & Peminjaman (Admin & Peminjam)
        Route::get('/aset', [AsetApiController::class, 'index']);
        Route::get('/aset/{aset}', [AsetApiController::class, 'show']);
        Route::get('/peminjaman', [PeminjamanApiController::class, 'index']);
        Route::post('/peminjaman', [PeminjamanApiController::class, 'store']);

        // Mutasi Aset & Persetujuan Peminjaman (Khusus Admin)
        Route::middleware('role:admin')->group(function () {
            Route::post('/aset', [AsetApiController::class, 'store']);
            Route::put('/aset/{aset}', [AsetApiController::class, 'update']);
            Route::delete('/aset/{aset}', [AsetApiController::class, 'destroy']);
            Route::patch('/peminjaman/{peminjaman}/setujui', [PeminjamanApiController::class, 'setujui']);
        });
    });
});