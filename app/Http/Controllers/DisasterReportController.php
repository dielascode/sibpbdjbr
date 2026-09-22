<?php

namespace App\Http\Controllers;
use App\Models\Storage;
use App\Models\Disaster;
use App\Models\ReportFile;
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
    public function show($id)
    {
        $report = Disaster_Report::with([
            'sub_district',
            'disaster',
            'village',
            'user',
            'report_files',
            'handlings'
        ])->findOrFail($id);

        return view('admin.disaster_reports.show', compact('report'));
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
            'files' => 'nullable|array',
            'files.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',

        ]);

        // $validated['user_id'] = Auth::user();
        $validated['user_id'] = 2;

        $report = Disaster_Report::create($validated);

        if ($request->hasFile('files')) {

            foreach ($request->file('files') as $file) {

                $path = $file->store('report_files', 'public');

                ReportFile::create([
                    'report_id' => $report->id,
                    'file' => $path,
                ]);
            }
        }

        return redirect()
            ->route('reports.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $subdistrict = SubDistrict::all();
        $village = Village::all();
        $disaster = Disaster::all();

        $report = Disaster_Report::with('report_files')->findOrFail($id);

        return view(
            'admin.disaster_reports.edit',
            compact('subdistrict', 'village', 'disaster', 'report')
        );
    }

    public function update(Request $request, $id)
    {
        $report = Disaster_Report::findOrFail($id);

        $validated = $request->validate([
            'disaster_id' => 'required',
            'subdistrict_id' => 'required',
            'village_id' => 'required',

            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',

            'address' => 'nullable|string|max:255',

            'chronology' => 'required|string',

            'date_time' => 'required|date',

            'magnitude' => 'nullable|numeric',

            'duration' => 'nullable|string|max:100',

            'status' => 'required|in:menunggu,diproses,selesai',

            'files' => 'nullable|array',
            'files.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $report->update($validated);

        if ($request->hasFile('files')) {

            foreach ($request->file('files') as $file) {

                $path = $file->store('report_files', 'public');

                ReportFile::create([
                    'report_id' => $report->id,
                    'file' => $path,
                ]);
            }
        }

        return redirect()
            ->route('reports.index')
            ->with('success', 'Laporan bencana berhasil diperbarui.');
    }
    public function destroy($id)
    {
        $report = Disaster_Report::with('report_files')->findOrFail($id);

        // Hapus semua file dokumentasi dari storage
        foreach ($report->report_files as $reportFile) {

            if ($reportFile->file && \Storage::disk('public')->exists($reportFile->file)) {
                \Storage::disk('public')->delete($reportFile->file);
            }

            $reportFile->delete();
        }
        $report->delete();

        return redirect()
            ->route('reports.index')
            ->with('success', 'Laporan bencana berhasil dihapus.');
    }
}
