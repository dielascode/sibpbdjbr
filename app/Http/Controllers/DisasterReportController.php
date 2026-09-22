<?php

namespace App\Http\Controllers;

use App\Models\Disaster;
use App\Models\Disaster_Report;
use App\Models\SubDistrict;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DisasterReportController extends Controller
{
    public function index()
    {
        $reports = Disaster_Report::with(['sub_district', 'disaster', 'village', 'user', 'report_files', 'handlings'])->get();

        return view('admin.disaster_reports.index', compact('reports'));
    }

    public function create()
    {
        $subdistrict = SubDistrict::all();
        $village = Village::all();
        $disaster = Disaster::all();


        return view('admin.disaster_reports.create', compact('subdistrict', 'village', 'disaster'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'disaster_id' => [
                'required'
            ],
            'subdistrict_id' => [
                'required'
            ],
            'village_id' => [
                'required'
            ],


            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'address' => [
                'string',
                'max:255',
            ],

            'chronology' => 'required|string',

            'date_time' => 'required|date',

            'magnitude' => 'nullable|numeric',

            'duration' => 'nullable|string|max:100',

            'status' => [
                'required',
                'in:menunggu, diproses, selesai',
            ],

        ]);

        // $validated['user_id'] = Auth::user();
        $validated['user_id'] = 2;

        Disaster_Report::create($validated);

        return redirect()
            ->route('reports.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function edit()
    {
        $subdistrict = SubDistrict::all();
        $village = Village::all();
        $disaster = Disaster::all();


        return view('admin.disaster_reports.edit', compact('subdistrict', 'village', 'disaster'));
    }
}
