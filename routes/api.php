<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LogisticController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.')->group(function () {

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:6,1')
        ->name('login');

    Route::middleware('auth:sanctum')->group(function () {

        Route::get('/me', [AuthController::class, 'me'])->name('me');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });

    //ini harus masuk ke dalam auth:sanctum tp nanti
    Route::prefix('logistik')->name('logistik.')->group(function () {

        Route::get('/barang-masuk', [LogisticController::class, 'indexBarangMasuk']);
        Route::get('/barang-masuk/{id}', [LogisticController::class, 'detailBarangMasuk']);
        Route::post('/barang-masuk', [LogisticController::class, 'storeBarangMasuk']);

        Route::get('/barang-keluar', [LogisticController::class, 'indexBarangKeluar']);
        Route::get('/barang-keluar/{id}', [LogisticController::class, 'detailBarangKeluar']);
        Route::post('/barang-keluar', [LogisticController::class, 'storeBarangKeluar']);

        Route::get('/stok', [LogisticController::class, 'indexStok']);
        Route::get('/stok/{id}', [LogisticController::class, 'detailStok']);
    });
});
