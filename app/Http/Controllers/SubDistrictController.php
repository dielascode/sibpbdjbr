<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SubDistrictController extends Controller
{
    // Fungsi untuk melayani JavaScript Live Search Kecamatan
    public function getSubDistrictsForAjax()
    {
        // Ambil semua kecamatan, urutkan berdasarkan abjad
        $subdistricts = DB::table('sub_districts')->orderBy('name', 'asc')->get();
        return response()->json($subdistricts);
    }
}
