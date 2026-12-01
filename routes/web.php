<?php

use App\Http\Controllers\AuthLoginController;
use App\Http\Controllers\BatchStockController;
use App\Http\Controllers\CallCenterController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CategoryItemController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DestanaController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\ExpenseHistoryController;
use App\Http\Controllers\ExpenseHistoryDetailController;
use App\Http\Controllers\HouseImpactController;
use App\Http\Controllers\IncidentDocsController;
use App\Http\Controllers\IncidentReportController;
use App\Http\Controllers\IncidentValidationController;
use App\Http\Controllers\InfrastructureController;
use App\Http\Controllers\InfrastructureImpactController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\KencanaController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\OtherImpactController;
use App\Http\Controllers\PestanaController;
use App\Http\Controllers\PopulationImpactController;
use App\Http\Controllers\PrabencanaController;
use App\Http\Controllers\PusdalopsExportController;
use App\Http\Controllers\PusdalopsIncidentReportExportController;
use App\Http\Controllers\ReceiptHistoryController;
use App\Http\Controllers\ReceiptHistoryDetailController;
use App\Http\Controllers\SourceController;
use App\Http\Controllers\SpabController;
use App\Http\Controllers\StorageController;
use App\Http\Controllers\SubDistrictController;
use App\Http\Controllers\ToolsController;
use App\Http\Controllers\TypeOfEventController;
use App\Http\Controllers\TypeOfIncidentController;
use App\Http\Controllers\TypeOfSpotsController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VictimController;
use App\Http\Controllers\VillageController;
use App\Models\ExpenseHistory;
use App\Models\Item;
use App\Models\ReceiptHistory;
use App\Models\Storage;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MitigationController;
use App\Http\Controllers\PublicInformationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicNewsController;

Route::get('/', function () {
    return view('admin.login');
});

Route::get('/login', [AuthLoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthLoginController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthLoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Route::post('/loginproses', [AuthLoginController::class, 'login']);

// Route::middleware(['auth', 'role:superadmin'])
//     ->prefix('superadmin')
//     ->name('superadmin.')
//     ->group(function () {

//         Route::get('/dashboard', [DashboardController::class, 'index'])
//             ->name('dashboard');
//         // Manajemen pengguna
//         Route::resource('user', UserController::class)
//             ->except(['show']);

//         // Data prabencana
//         Route::resource('destana', DestanaController::class)
//             ->except(['show']);

//         Route::resource('kencana', KencanaController::class)
//             ->except(['show']);

//         Route::resource('pestana', PestanaController::class)
//             ->except(['show']);

//         Route::resource('spab', SpabController::class);

//         // Informasi
//         Route::resource('News', NewsController::class)
//             ->except(['show']);

//         Route::resource('edukasi', EducationController::class)
//             ->except(['show']);

//         // Pusdalops
//         Route::resource('call_centers', CallCenterController::class)
//             ->except(['show']);

//         Route::resource('events', TypeOfEventController::class)
//             ->except(['show']);

//         Route::resource('incidents', TypeOfIncidentController::class)
//             ->except(['show']);

//         Route::resource('spots', TypeOfSpotsController::class)
//             ->except(['show']);

//         Route::resource('infrastructures', InfrastructureController::class)
//             ->except(['show']);

//         Route::resource('statuses', IncidentStatusController::class)
//             ->except(['show']);

//         Route::resource('incident_reports', IncidentReportController::class);

//         Route::resource('incident_docs', IncidentDocsController::class)
//             ->only(['create', 'store', 'edit', 'update'])
//             ->parameters(['incident_docs' => 'incidentDoc']);

//         // Logistik
//         Route::resource('items', ItemController::class)
//             ->except(['show', 'destroy']);

//         Route::patch(
//             'items/{item}/toggle-status',
//             [ItemController::class, 'toggleStatus']
//         )->name('items.toggle-status');

//         Route::resource('category_items', CategoryItemController::class)
//             ->except(['show']);

//         Route::resource('units', UnitController::class)
//             ->except(['show']);

//         Route::resource('sources', SourceController::class);

//         Route::resource('storages', StorageController::class);

//         Route::resource('receipts', ReceiptHistoryController::class);

//         Route::get(
//             '/receipts/{receipt}/details/create',
//             [ReceiptHistoryDetailController::class, 'create']
//         )->name('receipts.details.create');

//         Route::post(
//             '/receipts/{receipt}/details',
//             [ReceiptHistoryDetailController::class, 'store']
//         )->name('receipts.details.store');

//         Route::get(
//             '/stocks',
//             [BatchStockController::class, 'index']
//         )->name('stocks.index');

//         Route::get(
//             '/stocks/{id}',
//             [BatchStockController::class, 'show']
//         )->name('stocks.show');

//         Route::resource('expenses', ExpenseHistoryController::class)
//             ->except(['destroy']);

//         Route::resource(
//             'expenses.details',
//             ExpenseHistoryDetailController::class
//         )->only([
//             'create',
//             'store',
//         ]);

//         // Detail incident
//         Route::prefix('incident_reports/{incidentReport}')->group(function () {

//             Route::get(
//                 '/infrastructure_impacts/create',
//                 [InfrastructureImpactController::class, 'create']
//             )->name('incident_reports.infrastructure_impacts.create');

//             Route::post(
//                 '/infrastructure_impacts',
//                 [InfrastructureImpactController::class, 'store']
//             )->name('incident_reports.infrastructure_impacts.store');

//             Route::get(
//                 '/infrastructure_impacts/edit',
//                 [InfrastructureImpactController::class, 'edit']
//             )->name('incident_reports.infrastructure_impacts.edit');

//             Route::get(
//                 '/victims/create',
//                 [VictimController::class, 'create']
//             )->name('incident_reports.victims.create');

//             Route::post(
//                 '/victims',
//                 [VictimController::class, 'store']
//             )->name('incident_reports.victims.store');

//             Route::get(
//                 '/house-impact/create',
//                 [HouseImpactController::class, 'create']
//             )->name('house_impacts.create');

//             Route::post(
//                 '/house-impact',
//                 [HouseImpactController::class, 'store']
//             )->name('house_impacts.store');

//             Route::get(
//                 '/house_impacts/{id}/edit',
//                 [HouseImpactController::class, 'edit']
//             )->name('house_impacts.edit');

//             Route::put(
//                 '/house_impacts/{id}',
//                 [HouseImpactController::class, 'update']
//             )->name('house_impacts.update');

//             Route::get(
//                 '/population-impact/create',
//                 [PopulationImpactController::class, 'create']
//             )->name('population_impacts.create');

//             Route::post(
//                 '/population-impact',
//                 [PopulationImpactController::class, 'store']
//             )->name('population_impacts.store');

//             Route::get(
//                 '/other-impact/create',
//                 [OtherImpactController::class, 'create']
//             )->name('other_impacts.create');

//             Route::post(
//                 '/other-impact',
//                 [OtherImpactController::class, 'store']
//             )->name('other_impacts.store');

//             Route::get(
//                 '/other-impact/{otherImpact}/edit',
//                 [OtherImpactController::class, 'edit']
//             )->name('other_impacts.edit');

//             Route::put(
//                 '/other-impact/{otherImpact}',
//                 [OtherImpactController::class, 'update']
//             )->name('other_impacts.update');
//         });
//     });

// // ============================================================
// // PUSDALOP
// // ============================================================

// // ============================================================
// // PUSDALOP
// // ============================================================

// Route::middleware(['auth', 'role:admin_pusdalop'])
//     ->prefix('pusdalop')
//     ->name('pusdalop.')
//     ->group(function () {

//         // Dashboard
//         Route::get('/dashboard', [DashboardController::class, 'index'])
//             ->name('dashboard');

//         // Call Center
//         Route::resource('call_centers', CallCenterController::class)
//             ->except(['show']);

//         // Master Data
//         Route::resource('events', TypeOfEventController::class)
//             ->except(['show']);

//         Route::resource('incidents', TypeOfIncidentController::class)
//             ->except(['show']);

//         Route::resource('spots', TypeOfSpotsController::class)
//             ->except(['show']);

//         Route::resource('infrastructures', InfrastructureController::class)
//             ->except(['show']);

//         Route::resource('statuses', IncidentStatusController::class)
//             ->except(['show']);

//         // Kejadian
//         Route::resource('incident_reports', IncidentReportController::class);

//         Route::resource('incident_docs', IncidentDocsController::class)
//             ->only(['create', 'store', 'edit', 'update'])
//             ->parameters([
//                 'incident_docs' => 'incidentDoc'
//             ]);

//         // Detail Kejadian
//         Route::prefix('incident_reports/{incidentReport}')
//             ->name('incident_reports.')
//             ->group(function () {

//                 Route::get(
//                     '/infrastructure_impacts/create',
//                     [InfrastructureImpactController::class, 'create']
//                 )->name('infrastructure_impacts.create');

//                 Route::post(
//                     '/infrastructure_impacts',
//                     [InfrastructureImpactController::class, 'store']
//                 )->name('infrastructure_impacts.store');

//                 Route::get(
//                     '/victims/create',
//                     [VictimController::class, 'create']
//                 )->name('victims.create');

//                 Route::post(
//                     '/victims',
//                     [VictimController::class, 'store']
//                 )->name('victims.store');

//                 Route::get(
//                     '/house_impacts/create',
//                     [HouseImpactController::class, 'create']
//                 )->name('house_impacts.create');

//                 Route::post(
//                     '/house_impacts',
//                     [HouseImpactController::class, 'store']
//                 )->name('house_impacts.store');

//                 Route::get(
//                     '/house_impacts/{id}/edit',
//                     [HouseImpactController::class, 'edit']
//                 )->name('house_impacts.edit');

//                 Route::put(
//                     '/house_impacts/{id}',
//                     [HouseImpactController::class, 'update']
//                 )->name('house_impacts.update');

//                 Route::get(
//                     '/population_impacts/create',
//                     [PopulationImpactController::class, 'create']
//                 )->name('population_impacts.create');

//                 Route::post(
//                     '/population_impacts',
//                     [PopulationImpactController::class, 'store']
//                 )->name('population_impacts.store');

//                 Route::get(
//                     '/other_impacts/create',
//                     [OtherImpactController::class, 'create']
//                 )->name('other_impacts.create');

//                 Route::post(
//                     '/other_impacts',
//                     [OtherImpactController::class, 'store']
//                 )->name('other_impacts.store');
//             });
//         Route::resource('News', NewsController::class)
//             ->except(['show']);

//         Route::resource('edukasi', EducationController::class)
//             ->except(['show']);
//     });

// // ============================================================
// // LOGISTIK
// // ============================================================

// Route::middleware(['auth', 'role:admin_logistik'])
//     ->prefix('logistik')
//     ->name('logistik.')
//     ->group(function () {

//         // Dashboard
//         Route::get('/dashboard', [DashboardController::class, 'index'])
//             ->name('dashboard');

//         // Barang
//         Route::resource('items', ItemController::class)
//             ->except(['show', 'destroy']);

//         Route::patch(
//             'items/{item}/toggle-status',
//             [ItemController::class, 'toggleStatus']
//         )->name('items.toggle-status');

//         // Master Data
//         Route::resource('category_items', CategoryItemController::class)
//             ->except(['show']);

//         Route::resource('units', UnitController::class)
//             ->except(['show']);

//         Route::resource('sources', SourceController::class);

//         Route::resource('storages', StorageController::class);

//         // Penerimaan
//         Route::resource('receipts', ReceiptHistoryController::class);

//         Route::get(
//             '/receipts/{receipt}/details/create',
//             [ReceiptHistoryDetailController::class, 'create']
//         )->name('receipts.details.create');

//         Route::post(
//             '/receipts/{receipt}/details',
//             [ReceiptHistoryDetailController::class, 'store']
//         )->name('receipts.details.store');

//         // Stok
//         Route::get(
//             '/stocks',
//             [BatchStockController::class, 'index']
//         )->name('stocks.index');

//         Route::get(
//             '/stocks/{id}',
//             [BatchStockController::class, 'show']
//         )->name('stocks.show');

//         // Pengeluaran
//         Route::resource('expenses', ExpenseHistoryController::class)
//             ->except(['destroy']);

//         Route::resource(
//             'expenses.details',
//             ExpenseHistoryDetailController::class
//         )->only([
//             'create',
//             'store',
//         ]);
//     });

// // ============================================================
// // PRABENCANA
// // ============================================================

// // ============================================================
// // PRABENCANA
// // ============================================================

// Route::middleware(['auth', 'role:admin_praben'])
//     ->prefix('prabencana')
//     ->name('prabencana.')
//     ->group(function () {

//         // Dashboard
//         Route::get('/dashboard', [DashboardController::class, 'index'])
//             ->name('dashboard');

//         // Data Prabencana
//         Route::resource('destana', DestanaController::class)
//             ->except(['show']);

//         Route::resource('kencana', KencanaController::class)
//             ->except(['show']);

//         Route::resource('pestana', PestanaController::class)
//             ->except(['show']);

//         Route::resource('spab', SpabController::class);

//         // Master Data
//         Route::resource('events', TypeOfEventController::class)
//             ->except(['show']);

//         Route::resource('incidents', TypeOfIncidentController::class)
//             ->except(['show']);

//         Route::resource('spots', TypeOfSpotsController::class)
//             ->except(['show']);

//         Route::resource('infrastructures', InfrastructureController::class)
//             ->except(['show']);
//     });

Route::middleware('auth')->prefix('superadmin')->group(function () {

    // Dashboard: semua role

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:super_admin,admin_pusdalop,admin_praben,admin_logistik,kepala_prabencana,kepala_pusdalop,kepala_logistik')
        ->name('admin.dashboard');

    // ===== SUPER ADMIN SAJA =====
    Route::middleware('role:super_admin')->group(function () {
        Route::resource('user', UserController::class)->except(['show']);
        Route::resource('tools', ToolsController::class)->except(['show']);
    });
    // Kepala Divisi (Kepala Prabencana, Kepala Pusdalop, Kepala Logistik) hanya bisa mengelola akun admin yang sesuai dengan divisinya.
    Route::middleware('role:kepala_prabencana,kepala_pusdalop,kepala_logistik')->group(function () {
        Route::get('/users', [UserController::class, 'index'])
            ->name('head.users.index');

        Route::patch('/users/{user}/deactivate', [UserController::class, 'deactivate'])
            ->name('head.users.deactivate');

        Route::patch('/users/{user}/activate', [UserController::class, 'activate'])
            ->name('head.users.activate');
    });

    // ===== PRABENCANA: READ-ONLY SUPERADMIN, CRUD ADMIN PRABENCANA =====
    Route::middleware('role:admin_praben')->group(function () {
        Route::resource('destana', DestanaController::class)->except(['index', 'show']);
        Route::resource('kencana', KencanaController::class)->except(['index', 'show']);
        Route::resource('pestana', PestanaController::class)->except(['index', 'show']);
        Route::resource('spab', SpabController::class)->except(['index', 'show']);
    });

    Route::middleware('role:super_admin,admin_praben,kepala_prabencana')->group(function () {
        Route::get('/prabencana', [PrabencanaController::class, 'index'])->name('prabencana.index');
        Route::resource('destana', DestanaController::class)->only(['index']);
        Route::resource('kencana', KencanaController::class)->only(['index']);
        Route::resource('pestana', PestanaController::class)->only(['index']);
        Route::resource('spab', SpabController::class)->only(['index', 'show']);
    });

    // ===== PUSDALOP =====
    Route::middleware('role:super_admin,admin_pusdalop,kepala_pusdalop')->group(function () {
        Route::resource('News', NewsController::class)->except(['show']);
        Route::resource('mitigations', MitigationController::class)->except(['show']);
        Route::resource('edukasi', EducationController::class)->except(['show']);
        Route::resource('call_centers', CallCenterController::class)->except(['show']);
        Route::resource('events', TypeOfEventController::class)->except(['show']);
        Route::resource('incidents', TypeOfIncidentController::class)->except(['show']);
        Route::resource('spots', TypeOfSpotsController::class)->except(['show']);
        Route::resource('infrastructures', InfrastructureController::class)->except(['show']);
        Route::resource('categories', CategoryController::class)->except(['show'])->names('categories');
// Ekspor Laporan Kejadian Pusdalops
Route::get('/pusdalops/export-laporan', [PusdalopsIncidentReportExportController::class, 'index'])
    ->name('pusdalops.incident_reports.export.index');
Route::get('/pusdalops/export-laporan/cetak', [PusdalopsIncidentReportExportController::class, 'process'])
    ->name('pusdalops.incident_reports.export.process');
    
        Route::get('/edukasi/categories', [EducationController::class, 'categoryIndex'])->name('edukasi.categories.index');
        Route::get('/edukasi/categories/create', [EducationController::class, 'categoryCreate'])->name('edukasi.categories.create');
        Route::post('/edukasi/categories', [EducationController::class, 'categoryStore'])->name('edukasi.categories.store');
        Route::get('/edukasi/categories/{id}/edit', [EducationController::class, 'categoryEdit'])->name('edukasi.categories.edit');
        Route::put('/edukasi/categories/{id}', [EducationController::class, 'categoryUpdate'])->name('edukasi.categories.update');
        Route::delete('/edukasi/categories/{id}', [EducationController::class, 'categoryDestroy'])->name('edukasi.categories.destroy');

    });

    Route::middleware('role:admin_pusdalop')->group(function () {
        Route::resource('incident_reports', IncidentReportController::class)->except(['index', 'show']);
        Route::post(
            'incident_reports/{incidentReport}/trc-assignments',
            [\App\Http\Controllers\TrcAssignmentController::class, 'store']
        )->name('incident_reports.trc-assignments.store');
        Route::resource('incident_docs', IncidentDocsController::class)
            ->only(['edit', 'update', 'destroy'])
            ->parameters(['incident_docs' => 'incidentDoc']);

        Route::prefix('incident_reports/{incidentReport}')->middleware('incident.approved')->group(function () {
            Route::get('/incident_docs/create', [IncidentDocsController::class, 'create'])->name('incident_docs.create');
            Route::post('/incident_docs', [IncidentDocsController::class, 'store'])->name('incident_docs.store');
            Route::get('/infrastructure_impacts/create', [InfrastructureImpactController::class, 'create'])->name('incident_reports.infrastructure_impacts.create');
            Route::post('/infrastructure_impacts', [InfrastructureImpactController::class, 'store'])->name('incident_reports.infrastructure_impacts.store');
            Route::get('/infrastructure_impacts/edit', [InfrastructureImpactController::class, 'edit'])->name('incident_reports.infrastructure_impacts.edit');
            Route::put('/infrastructure_impacts', [InfrastructureImpactController::class, 'update'])->name('incident_reports.infrastructure_impacts.update');
            Route::delete('/infrastructure_impacts/{infrastructureImpact}', [InfrastructureImpactController::class, 'destroy'])->name('incident_reports.infrastructure_impacts.destroy');
            Route::get('/victims/create', [VictimController::class, 'create'])->name('incident_reports.victims.create');
            Route::post('/victims', [VictimController::class, 'store'])->name('incident_reports.victims.store');
            Route::get('/victims/{id}/edit', [VictimController::class, 'edit'])->name('incident_reports.victims.edit');
            Route::put('/victims/{id}', [VictimController::class, 'update'])->name('incident_reports.victims.update');
            Route::get('/house-impact/create', [HouseImpactController::class, 'create'])->name('house_impacts.create');
            Route::post('/house-impact', [HouseImpactController::class, 'store'])->name('house_impacts.store');
            Route::get('/house_impacts/{id}/edit', [HouseImpactController::class, 'edit'])->name('house_impacts.edit');
            Route::put('/house_impacts/{id}', [HouseImpactController::class, 'update'])->name('house_impacts.update');
            Route::get('/population-impact/create', [PopulationImpactController::class, 'create'])->name('population_impacts.create');
            Route::post('/population-impact', [PopulationImpactController::class, 'store'])->name('population_impacts.store');
            Route::get('/population-impact/{id}/edit', [PopulationImpactController::class, 'edit'])->name('population_impacts.edit');
            Route::put('/population-impact/{id}', [PopulationImpactController::class, 'update'])->name('population_impacts.update');
            Route::get('/other-impact/create', [OtherImpactController::class, 'create'])->name('other_impacts.create');
            Route::post('/other-impact', [OtherImpactController::class, 'store'])->name('other_impacts.store');
            Route::get('/other-impact/{otherImpact}/edit', [OtherImpactController::class, 'edit'])->name('other_impacts.edit');
            Route::put('/other-impact/{otherImpact}', [OtherImpactController::class, 'update'])->name('other_impacts.update');
            Route::delete('/other-impact/{otherImpact}', [OtherImpactController::class, 'destroy'])->name('other_impacts.destroy');
        });

    });

    // ===== KEJADIAN: baca saja =====
    Route::middleware('role:super_admin,admin_pusdalop,kepala_pusdalop')->group(function () {
        Route::resource('incident_reports', IncidentReportController::class)->only(['index', 'show']);
        Route::get('/incident_docs/{incidentDoc}', [IncidentDocsController::class, 'show'])->name('incident_docs.show');
    });

    // ===== VALIDASI LAPORAN =====
    Route::middleware('role:super_admin,kepala_pusdalop')->group(function () {
        Route::get('/validasi-laporan', [IncidentValidationController::class, 'index'])
            ->name('validations.index');
    });

    Route::middleware('role:kepala_pusdalop')->group(function () {
        Route::post('/validasi-laporan/{incidentReport}/approve', [IncidentValidationController::class, 'approve'])
            ->name('validations.approve');
        Route::post('/validasi-laporan/{incidentReport}/reject', [IncidentValidationController::class, 'reject'])
            ->name('validations.reject');
        // Verifikasi laporan akhir TRC
        Route::post(
            '/incident_reports/{incidentReport}/trc-assignments/{assignment}/final-report/approve',
            [IncidentReportController::class, 'approveTrcFinalReport']
        )->name('incident_reports.trc-final-report.approve');

        Route::post(
            '/incident_reports/{incidentReport}/trc-assignments/{assignment}/final-report/revision',
            [IncidentReportController::class, 'requestTrcFinalReportRevision']
        )->name('incident_reports.trc-final-report.revision');
    });

    // ===== LOGISTIK =====
    Route::middleware('role:super_admin,admin_logistik,kepala_logistik')->group(function () {
        Route::resource('items', ItemController::class)->except(['show', 'destroy']);
        Route::patch('items/{item}/toggle-status', [ItemController::class, 'toggleStatus'])->name('items.toggle-status');
        Route::resource('category_items', CategoryItemController::class)->except(['show']);
        Route::resource('units', UnitController::class)->except(['show']);
        Route::resource('sources', SourceController::class);
        Route::resource('storages', StorageController::class);
        // Admin Logistik: membuat dan mengelola pengajuan penerimaan
        Route::resource('receipts', ReceiptHistoryController::class)
            ->except(['index', 'show']);
        Route::post('/receipts/{receipt}/submit', [ReceiptHistoryController::class, 'submit'])
            ->middleware('role:admin_logistik')
            ->name('receipts.submit');
        Route::post('/receipts/{receipt}/approve', [ReceiptHistoryController::class, 'approve'])
            ->middleware('role:kepala_logistik')
            ->name('receipts.approve');
        Route::post('/receipts/{receipt}/reject', [ReceiptHistoryController::class, 'reject'])
            ->middleware('role:kepala_logistik')
            ->name('receipts.reject');
        // Daftar dan detail penerimaan barang
        Route::middleware('role:super_admin,admin_logistik,kepala_logistik')->group(function () {
            Route::get('/receipts', [ReceiptHistoryController::class, 'index'])
                ->name('receipts.index');

            Route::get('/receipts/{receipt}', [ReceiptHistoryController::class, 'show'])
                ->name('receipts.show');

            Route::get('/receipts/{receipt}/attachment/{type}', [ReceiptHistoryController::class, 'attachment'])
                ->whereIn('type', ['photo', 'document'])
                ->name('receipts.attachment');
        });
        Route::get('/receipts/{receipt}/details/create', [ReceiptHistoryDetailController::class, 'create'])->name('receipts.details.create');
        Route::post('/receipts/{receipt}/details', [ReceiptHistoryDetailController::class, 'store'])->name('receipts.details.store');
        Route::get('/receipts/{receipt}/details/{detail}/edit', [ReceiptHistoryDetailController::class, 'edit'])->name('receipts.details.edit');
        Route::put('/receipts/{receipt}/details/{detail}', [ReceiptHistoryDetailController::class, 'update'])->name('receipts.details.update');
        Route::delete('/receipts/{receipt}/details/{detail}', [ReceiptHistoryDetailController::class, 'destroy'])->name('receipts.details.destroy');
        Route::get('/stocks', [BatchStockController::class, 'index'])->name('stocks.index');
        Route::get('/stocks/export-pdf', [BatchStockController::class, 'exportPdf'])->name('stocks.export-pdf');
        Route::get('/stocks/{id}', [BatchStockController::class, 'show'])->name('stocks.show');
        Route::resource('expenses', ExpenseHistoryController::class)->except(['destroy']);
        Route::get('expenses/{expense}/attachment/{type}', [ExpenseHistoryController::class, 'attachment'])
            ->whereIn('type', ['photo', 'document'])
            ->name('expenses.attachment');
        Route::delete('expenses/{expense}', [ExpenseHistoryController::class, 'destroy'])
            ->middleware('role:admin_logistik')
            ->name('expenses.destroy');
        Route::resource('expenses.details', ExpenseHistoryDetailController::class)->only(['create', 'store']);
        Route::post('expenses/{expense}/approve', [ExpenseHistoryController::class, 'approve'])
            ->middleware('role:super_admin,kepala_logistik')
            ->name('expenses.approve');

        Route::post('expenses/{expense}/reject', [ExpenseHistoryController::class, 'reject'])
            ->middleware('role:super_admin,kepala_logistik')
            ->name('expenses.reject');
        
        // Permintaan Logistik TRC
        Route::get('/logistic-trc-requests', [
            \App\Http\Controllers\TrcResourceRequestController::class,
            'index'
        ])->name('logistic.trc-requests.index');

        Route::patch('/logistic-trc-requests/{id}/review', [
            \App\Http\Controllers\TrcResourceRequestController::class,
            'review'
        ])->name('logistic.trc-requests.review');

        Route::patch('/logistic-trc-requests/{id}/prepare', [
            \App\Http\Controllers\TrcResourceRequestController::class,
            'prepare'
        ])->name('logistic.trc-requests.prepare');

        Route::post('/logistic-trc-requests/{id}/distribute', [
            \App\Http\Controllers\TrcResourceRequestController::class,
            'distribute'
        ])->name('logistic.trc-requests.distribute');

        // ===== LOGISTIK =====

        // Dashboard Logistik beserta statistik dan aktivitas terbaru
        Route::get('/logistic-dashboard', function () {

            // Label status transaksi
            $statusLabels = [
                'draft' => 'Draf',
                'pending' => 'Menunggu Validasi',
                'approved' => 'Disetujui',
                'rejected' => 'Ditolak',
            ];

            // Ambil aktivitas penerimaan barang
            $receiptActivities = ReceiptHistory::with([
                'user',
                'source',
                'storage',
            ])
                ->latest('created_at')
                ->get()
                ->map(function ($receipt) use ($statusLabels) {

                    return [
                        'activity' => 'Penerimaan Barang - '.$receipt->rec_number,
                        'date' => $receipt->date
                            ? $receipt->date->format('d-m-Y')
                            : '-',
                        'officer' => $receipt->user?->name ?? '-',
                        'status' => $statusLabels[$receipt->status ?? ''] ?? 'Tercatat',
                        'sort_date' => $receipt->created_at?->timestamp ?? 0,
                    ];
                });

            // Ambil aktivitas pengeluaran barang
            $expenseActivities = ExpenseHistory::with([
                'user',
                'incidentReport',
            ])
                ->latest('created_at')
                ->get()
                ->map(function ($expense) use ($statusLabels) {

                    return [
                        'activity' => 'Pengeluaran Barang - '.$expense->expen_number,
                        'date' => $expense->date
                            ? $expense->date->format('d-m-Y')
                            : '-',
                        'officer' => $expense->user?->name ?? '-',
                        'status' => $statusLabels[$expense->status ?? ''] ?? 'Tercatat',
                        'sort_date' => $expense->created_at?->timestamp ?? 0,
                    ];
                });

            // Gabungkan penerimaan dan pengeluaran,
            // kemudian urutkan berdasarkan aktivitas terbaru
            $recentActivities = $receiptActivities
                ->merge($expenseActivities)
                ->sortByDesc('sort_date')
                ->take(10)
                ->values();

            return view('admin.logistic.dashboard', [
                'title' => 'Dashboard Logistik',

                // Statistik dashboard
                'totalItems' => Item::count(),
                'totalReceipts' => ReceiptHistory::count(),
                'totalExpenses' => ExpenseHistory::count(),
                'totalStorages' => Storage::count(),

                // Data untuk tabel aktivitas terbaru
                'recentActivities' => $recentActivities,
            ]);

        })
            ->middleware('role:super_admin,admin_logistik,kepala_logistik')
            ->name('logistic.dashboard');

    });
});

// tampilan news

// Locale Switch Route
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

// dashboard pages
Route::get('/dashboard', function () {
    return view('pages.dashboard.ecommerce', ['title' => 'E-commerce Dashboard']);
})->name('demo.dashboard');

// calender pages
Route::get('/calendar', function () {
    return view('pages.calender', ['title' => 'Calendar']);
})->name('calendar');


// Profile Pages
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});

// form pages
Route::get('/form-elements', function () {
    return view('pages.form.form-elements', ['title' => 'Form Elements']);
})->name('form-elements');

// tables pages
Route::get('/basic-tables', function () {
    return view('pages.tables.basic-tables', ['title' => 'Basic Tables']);
})->name('basic-tables');

// pages

Route::get('/blank', function () {
    return view('pages.blank', ['title' => 'Blank']);
})->name('blank');

// error pages
Route::get('/error-404', function () {
    return view('pages.errors.error-404', ['title' => 'Error 404']);
})->name('error-404');

// chart pages
Route::get('/line-chart', function () {
    return view('pages.chart.line-chart', ['title' => 'Line Chart']);
})->name('line-chart');

Route::get('/bar-chart', function () {
    return view('pages.chart.bar-chart', ['title' => 'Bar Chart']);
})->name('bar-chart');

// authentication pages
Route::get('/signup', function () {
    return view('pages.auth.signup', ['title' => 'Sign Up']);
})->name('signup');

// ui elements pages
Route::get('/alerts', function () {
    return view('pages.ui-elements.alerts', ['title' => 'Alerts']);
})->name('alerts');

Route::get('/avatars', function () {
    return view('pages.ui-elements.avatars', ['title' => 'Avatars']);
})->name('avatars');

Route::get('/badge', function () {
    return view('pages.ui-elements.badges', ['title' => 'Badges']);
})->name('badges');

Route::get('/buttons', function () {
    return view('pages.ui-elements.buttons', ['title' => 'Buttons']);
})->name('buttons');

Route::get('/image', function () {
    return view('pages.ui-elements.images', ['title' => 'Images']);
})->name('images');

Route::get('/videos', function () {
    return view('pages.ui-elements.videos', ['title' => 'Videos']);
})->name('videos');

Route::get('/nyobak', function () {
    return view('public.home');
})->name('public.nyobak');

Route::get('/profil', function () {
    return view('public.profil');
})->name('public.profil');

Route::get('/informasi/{slug?}', [PublicInformationController::class, 'show'])
    ->name('public.informasi');

Route::get('/berita', [PublicNewsController::class, 'index'])
    ->name('berita.index');
    
Route::get('/berita/{slug}', [PublicNewsController::class, 'show'])
    ->name('berita.show');

Route::get('/data', function () {
    return view('public.data');
})->name('public.data');

Route::get('/pusdalops/export', [PusdalopsExportController::class, 'index'])
    ->name('pusdalops.export.index');
    
Route::post('/pusdalops/export', [PusdalopsExportController::class, 'process'])
    ->name('pusdalops.export.process');

Route::get('/get-subdistricts', [SubDistrictController::class, 'getSubDistrictsForAjax']);
Route::get('/get-villages/{sub_district_id}', [VillageController::class, 'getVillagesForAjax']);
