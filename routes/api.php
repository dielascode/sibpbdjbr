
<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LogisticController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PusdalopController;

Route::prefix('v1')->name('api.')->group(function () {

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:6,1')
        ->name('login');

    Route::middleware('auth:sanctum')->group(function () {

        Route::get('/me', [AuthController::class, 'me'])
            ->name('me');

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

        Route::prefix('pusdalop')->name('pusdalop.')
            ->controller(PusdalopController::class)
            ->group(function () {
                Route::get('/master-data', 'masterData');

                Route::get('/laporan', 'index');
                Route::post('/laporan', 'store');
                Route::get('/laporan/{id}', 'show');

                Route::put('/laporan/{id}/dampak-rumah', 'saveDampakRumah');

                Route::put('/laporan/{id}/dampak-penduduk', 'saveDampakPenduduk');

                Route::put('/laporan/{id}/korban', 'saveKorban');

                Route::post(
                    '/laporan/{id}/dampak-infrastruktur',
                    'storeDampakInfrastruktur'
                );

                Route::put(
                    '/laporan/{id}/dampak-infrastruktur/{impactId}',
                    'updateDampakInfrastruktur'
                );

                Route::delete(
                    '/laporan/{id}/dampak-infrastruktur/{impactId}',
                    'deleteDampakInfrastruktur'
                );

                Route::post(
                    '/laporan/{id}/dampak-lainnya',
                    'storeDampakLainnya'
                );

                Route::put(
                    '/laporan/{id}/dampak-lainnya/{impactId}',
                    'updateDampakLainnya'
                );

                Route::delete(
                    '/laporan/{id}/dampak-lainnya/{impactId}',
                    'deleteDampakLainnya'
                );

                Route::post('/laporan/{id}/dokumentasi', 'storeDokumentasi');

                Route::post('/laporan/{id}/penanganan', 'storePenanganan');
            });
        Route::prefix('logistik')->name('logistik.')->group(function () {
            Route::get('/sumber', [LogisticController::class, 'indexSumber']);
            Route::get('/gudang', [LogisticController::class, 'indexGudang']);
            Route::get('/satuan', [LogisticController::class, 'indexSatuan']);
            Route::get('/laporan-insiden', [LogisticController::class, 'indexLaporanInsiden']);
            // BARANG MASUK
            Route::get(
                '/barang-masuk',
                [LogisticController::class, 'indexBarangMasuk']
            );

            Route::get(
                '/barang-masuk/{id}',
                [LogisticController::class, 'detailBarangMasuk']
            );

            Route::post(
                '/barang-masuk',
                [LogisticController::class, 'storeBarangMasuk']
            );


            // BARANG KELUAR
            Route::get(
                '/barang-keluar',
                [LogisticController::class, 'indexBarangKeluar']
            );

            Route::get(
                '/barang-keluar/{id}',
                [LogisticController::class, 'detailBarangKeluar']
            );

            Route::post(
                '/barang-keluar',
                [LogisticController::class, 'storeBarangKeluar']
            );


            // STOK
            Route::get(
                '/stok',
                [LogisticController::class, 'indexStok']
            );

            Route::get(
                '/stok/{id}',
                [LogisticController::class, 'detailStok']
            );
        });
    });
});
