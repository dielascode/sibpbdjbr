<?php

namespace App\Http\Controllers;

use App\Models\Destana;
use App\Models\Pestana;
use App\Models\Kencana;
use App\Models\Spab;
use Illuminate\Http\Request;

class PrabencanaController extends Controller
{
    public function index()
    {
        // Hanya mengambil total data utama saja (pasti aman dari error)
        $totalDestana = Destana::count();
        $totalPestana = Pestana::count();
        $totalSpab    = Spab::count();
        $totalKencana = Kencana::count();

        return view('prabencana.index', compact(
            'totalDestana', 
            'totalPestana', 
            'totalSpab', 
            'totalKencana'
        ));
    }
}