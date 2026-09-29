<?php

namespace App\Http\Controllers;

use App\Models\HouseImpact;
use App\Models\IncidentReport;
use Illuminate\Http\Request;

class HouseImpactController extends Controller
{
    /**
     * Menampilkan form tambah dampak rumah.
     */
    public function create($incident_report)
    {
        $incidentReport = IncidentReport::findOrFail($incident_report);

        // Cek apakah kejadian ini sudah memiliki data dampak rumah
        if ($incidentReport->houseImpact) {
            return redirect()
                ->route('incident_reports.show', $incidentReport->id)
                ->with('error', 'Dampak rumah untuk kejadian ini sudah tersedia.');
        }

        return view('admin.pusdalops.incident.house_impact.create', compact('incidentReport'));
    }

    /**
     * Menyimpan data dampak rumah.
     */
    public function store(Request $request, $incident_report)
    {
        $incidentReport = IncidentReport::findOrFail($incident_report);

        // Pastikan satu kejadian hanya memiliki satu dampak rumah
        if ($incidentReport->houseImpact) {
            return redirect()
                ->route('incident_reports.show', $incidentReport->id)
                ->with('error', 'Dampak rumah untuk kejadian ini sudah tersedia.');
        }

        $validated = $request->validate([
            'light_damaged' => [
                'required',
                'integer',
                'min:0',
            ],

            'medium_damaged' => [
                'required',
                'integer',
                'min:0',
            ],

            'heavy_damaged' => [
                'required',
                'integer',
                'min:0',
            ],

            'desc' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'light_damaged.required' => 'Jumlah rumah rusak ringan wajib diisi.',
            'light_damaged.integer' => 'Jumlah rumah rusak ringan harus berupa angka.',
            'light_damaged.min' => 'Jumlah rumah rusak ringan tidak boleh kurang dari 0.',

            'medium_damaged.required' => 'Jumlah rumah rusak sedang wajib diisi.',
            'medium_damaged.integer' => 'Jumlah rumah rusak sedang harus berupa angka.',
            'medium_damaged.min' => 'Jumlah rumah rusak sedang tidak boleh kurang dari 0.',

            'heavy_damaged.required' => 'Jumlah rumah rusak berat wajib diisi.',
            'heavy_damaged.integer' => 'Jumlah rumah rusak berat harus berupa angka.',
            'heavy_damaged.min' => 'Jumlah rumah rusak berat tidak boleh kurang dari 0.',

            'desc.string' => 'Keterangan harus berupa teks.',
            'desc.max' => 'Keterangan maksimal 1000 karakter.',
        ]);

        $validated['incident_reports_id'] = $incidentReport->id;

        HouseImpact::create($validated);

        return redirect()
            ->route('incident_reports.show', $incidentReport->id)
            ->with('success', 'Data dampak rumah berhasil ditambahkan.');
    }
// uji coba
    public function edit(HouseImpact $house_impact)
    {
        return view('admin.pusdalops.incident.house_impact.edit', [
            'incidentReport' => $house_impact->incidentReport,
            'houseImpact'    => $house_impact,
        ]);
    }

    public function update(Request $request, HouseImpact $house_impact)
    {
        $validated = $request->validate([
            // ...
        ]);

        $house_impact->update($validated);

        return redirect()
            ->route('incident_reports.show', $house_impact->incident_reports_id)   // ← pakai ini, bukan $incidentReport->id
            ->with('success', 'Dampak rumah berhasil diperbarui.');
    }
}
