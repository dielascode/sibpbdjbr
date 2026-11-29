<?php

namespace App\Http\Controllers;

use App\Models\BatchStock;
use App\Models\Destana;
use App\Models\IncidentReport;
use Illuminate\Support\Facades\Route;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role !== 'super_admin') {
            $targetRoute = $user->dashboardRoute();

            if ($targetRoute !== 'admin.dashboard' && Route::has($targetRoute)) {
                return redirect()->route($targetRoute);
            }

            abort(403, 'Akses ditolak. Anda tidak memiliki izin membuka halaman Super Admin.');
        }

        $totalKejadian = IncidentReport::count();
        $laporanMasuk  = IncidentReport::count();
        $totalLogistik = BatchStock::sum('qty_avb');
        $totalDestana  = Destana::count();

        $kejadianTerbaru = IncidentReport::with([
            'subdistrict',
            'village',
            'event',
            'incident',
        ])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'totalKejadian',
            'laporanMasuk',
            'totalLogistik',
            'totalDestana',
            'kejadianTerbaru'
        ));
    }
}
