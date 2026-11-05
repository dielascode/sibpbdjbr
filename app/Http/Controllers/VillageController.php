<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VillageController extends Controller
{

    public function getVillagesForAjax($subdistrict_id)
    {
        // Menggunakan nama kolom yang benar: 'subdistrict_id'
        $villages = DB::table('villages')
            ->where('subdistrict_id', $subdistrict_id)
            ->orderBy('name', 'asc')
            ->get();
            
        return response()->json($villages);
    }
}
