<?php

namespace App\Http\Controllers;

use App\Models\BatchStock;
use App\Models\Destana;
use App\Models\IncidentReport;

class DashboardController extends Controller
{
    /**
     * Dashboard umum (khusus super_admin).
     * Admin divisi dialihkan ke dashboard divisinya.
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->role !== 'super_admin') {
            return redirect()->route(match ($user->role) {
                'admin_praben'   => 'prabencana.index',
                'admin_logistik' => 'logistic.dashboard',
                'admin_pusdalop' => 'pusdalop.dashboard',
                default          => 'login',
            });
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

    /**
     * Dashboard khusus admin_pusdalop.
     */
    public function pusdalop()
    {
        $totalKejadian = IncidentReport::count();

        $kejadianTerbaru = IncidentReport::with([
            'subdistrict',
            'village',
            'event',
            'incident',
        ])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.pusdalop.dashboard', compact(
            'totalKejadian',
            'kejadianTerbaru'
        ));
    }
}