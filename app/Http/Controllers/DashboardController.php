<?php

namespace App\Http\Controllers;

use App\Models\BatchStock;
use App\Models\Destana;
use App\Models\IncidentReport;

class DashboardController extends Controller
{
    
    public function index()
    {
        $user = auth()->user();

        if ($user->role !== 'super_admin') {
            return redirect()->route($user->dashboardRoute());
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