<?php

namespace App\Http\Controllers;

use App\Models\HouseImpact;
use App\Models\IncidentReport;
use Illuminate\Http\Request;

class HouseImpactController extends Controller
{

    public function create($incident_report)
    {
        $incidentReport = IncidentReport::findOrFail($incident_report);

        if ($incidentReport->houseImpact) {
            return redirect()
                ->route('incident_reports.show', $incidentReport->id)
                ->with('error', 'Dampak rumah untuk kejadian ini sudah tersedia.');
        }

        return view('admin.pusdalops.incident.house_impact.create', compact('incidentReport'));
    }

    
    public function store(Request $request, $incident_report)
    {
        $incidentReport = IncidentReport::findOrFail($incident_report);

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
    public function edit($incidentReport, $id)
    {
        $houseImpact = HouseImpact::findOrFail($id);

        $incidentReport = IncidentReport::findOrFail($incidentReport);

        return view(
            'admin.pusdalops.incident.house_impact.edit',
            compact('houseImpact', 'incidentReport')
        );
    }

    public function update(Request $request, $incidentReport, $id)
    {
        $houseImpact = HouseImpact::findOrFail($id);

        $validated = $request->validate([
            'light_damaged' => ['required', 'integer', 'min:0'],
            'medium_damaged' => ['required', 'integer', 'min:0'],
            'heavy_damaged' => ['required', 'integer', 'min:0'],
            'desc' => ['nullable', 'string'],
        ], [
            'light_damaged.required' => 'Jumlah rusak ringan wajib diisi.',
            'light_damaged.integer' => 'Rusak ringan harus berupa angka.',
            'light_damaged.min' => 'Jumlah rusak ringan tidak boleh kurang dari 0.',

            'medium_damaged.required' => 'Jumlah rusak sedang wajib diisi.',
            'medium_damaged.integer' => 'Rusak sedang harus berupa angka.',
            'medium_damaged.min' => 'Jumlah rusak sedang tidak boleh kurang dari 0.',

            'heavy_damaged.required' => 'Jumlah rusak berat wajib diisi.',
            'heavy_damaged.integer' => 'Rusak berat harus berupa angka.',
            'heavy_damaged.min' => 'Jumlah rusak berat tidak boleh kurang dari 0.',

            'desc.string' => 'Keterangan harus berupa teks.',
        ]);

        $houseImpact->update($validated);

        return redirect()
            ->route('incident_reports.show', $incidentReport)
            ->with('success', 'Data dampak rumah berhasil diperbarui.');
    }
}
