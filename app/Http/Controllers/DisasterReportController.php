<?php

namespace App\Http\Controllers;

use App\Models\Disaster_Report;
use Illuminate\Http\Request;

class DisasterReportController extends Controller
{
    public function index()
    {
        $reports = Disaster_Report::with(['sub_district', 'disaster', 'village', 'user', 'report_files', 'handlings'])->get();

        return view('admin.reports.index', compact('reports'));
    }
}
