<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LogisticController;
use App\Http\Controllers\Api\PrabencanaController;
use App\Http\Controllers\Api\PublicController;
use App\Http\Controllers\Api\PublicDataController;
use App\Http\Controllers\Api\PusdalopController;
use App\Http\Controllers\Api\TrcController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.')->group(function () {

    Route::prefix('public')->name('public.')->controller(PublicController::class)
        ->middleware('throttle:60,1')
        ->group(function () {
            Route::get('/home', 'home')->name('home');
            Route::get('/news', 'news')->name('news.index');
            Route::get('/news/{id}', 'showNews')->whereNumber('id')->name('news.show');
            // BMKG public data endpoints (halaman Data)
            Route::get('/weather/forecast', [PublicDataController::class, 'forecast'])->name('weather.forecast');
            Route::get('/weather/alerts', [PublicDataController::class, 'alerts'])->name('weather.alerts');
            Route::get('/earthquakes/latest', [PublicDataController::class, 'latestEarthquake'])->name('earthquakes.latest');
            Route::get('/earthquakes/m5', [PublicDataController::class, 'earthquakesM5'])->name('earthquakes.m5');
            Route::get('/earthquakes/felt', [PublicDataController::class, 'feltEarthquakes'])->name('earthquakes.felt');
        });

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:6,1')
        ->name('login');

    Route::post('/trc/login', [AuthController::class, 'loginTrc'])
        ->middleware('throttle:6,1')
        ->name('trc.login');

    Route::middleware('auth:sanctum')->group(function () {

        Route::get('/me', [AuthController::class, 'me'])
            ->name('me');

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

        // API TRC
        Route::prefix('trc')->name('trc.')
            ->controller(TrcController::class)
            ->group(function () {
                Route::get('/assignments', 'index')
                    ->name('assignments.index');

                Route::get('/assignments/{id}', 'show')
                    ->name('assignments.show');

                Route::patch('/assignments/{id}/status', 'updateStatus')
                    ->name('assignments.update-status');

                Route::post('/assignments/{id}/situation-reports', 'storeSituationReport')
                    ->name('assignments.situation-reports.store');
                Route::post('/assignments/{id}/resource-requests', 'storeResourceRequest')
                    ->name('assignments.resource-requests.store');
                Route::post('/assignments/{id}/final-report', 'storeFinalReport')
                    ->name('assignments.final-report.store');
                Route::patch(
                    '/assignments/{assignmentId}/resource-requests/{requestId}/receipt',
                    'confirmResourceReceipt'
                )->name('assignments.resource-requests.receipt');
            });


        Route::prefix('pusdalop')->name('pusdalop.')
            ->controller(PusdalopController::class)
            ->group(function () {
                Route::get('/master-data', 'masterData');

                Route::get('/laporan', 'index');
                Route::post('/laporan', 'store');
                Route::get('/laporan/{id}', 'show');
                Route::put(
                    '/pusdalop/laporan/{id}',
                    [PusdalopController::class, 'update']
                );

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

            Route::get('/items', [
                LogisticController::class,
                'indexItems'
            ]);

            Route::get('/items/{id}', [
                LogisticController::class,
                'detailItem'
            ]);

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
            Route::get('/permintaan-trc', [
                LogisticController::class,
                'indexTrcResourceRequests',
            ])->name('permintaan-trc.index');

            Route::patch('/permintaan-trc/{id}/review', [
                LogisticController::class,
                'reviewTrcResourceRequest',
            ])->name('permintaan-trc.review');
            Route::patch('/permintaan-trc/{id}/preparation', [
                LogisticController::class,
                'prepareTrcResourceRequest',
            ])->name('permintaan-trc.preparation');

            Route::post('/permintaan-trc/{id}/distribution', [
                LogisticController::class,
                'distributeTrcResourceRequest',
            ])->name('permintaan-trc.distribution');
            Route::get('/barang-tersedia', [LogisticController::class, 'searchAvailableTrcItems']);
        });

        Route::prefix('prabencana')->controller(PrabencanaController::class)->group(function () {
            Route::get('/master-data', 'masterData');

            Route::get('/spab', 'spabIndex');
            Route::post('/spab', 'spabStore');
            Route::get('/spab/{id}', 'spabShow');
            Route::put('/spab/{id}', 'spabUpdate');
            Route::post('/spab/{id}', 'spabUpdate'); // untuk multipart/form-data dari Postman/mobile
            Route::delete('/spab/{id}', 'spabDestroy');

            Route::get('/kencana', 'kencanaIndex');
            Route::post('/kencana', 'kencanaStore');
            Route::get('/kencana/{id}', 'kencanaShow');
            Route::put('/kencana/{id}', 'kencanaUpdate');
            Route::delete('/kencana/{id}', 'kencanaDestroy');

            Route::get('/destana', 'destanaIndex');
            Route::post('/destana', 'destanaStore');
            Route::get('/destana/{id}', 'destanaShow');
            Route::put('/destana/{id}', 'destanaUpdate');
            Route::post('/destana/{id}', 'destanaUpdate'); // multipart/form-data
            Route::delete('/destana/{id}', 'destanaDestroy');

            Route::get('/pestana', 'pestanaIndex');
            Route::post('/pestana', 'pestanaStore');
            Route::get('/pestana/{id}', 'pestanaShow');
            Route::put('/pestana/{id}', 'pestanaUpdate');
            Route::delete('/pestana/{id}', 'pestanaDestroy');
        });
    });
});
