<?php

namespace App\Http\Controllers;

use App\Models\IncidentReport;
use App\Models\Infrastructure;
use App\Models\InfrastructureImpact;
use Illuminate\Http\Request;

class InfrastructureImpactController extends Controller
{
    public function create(IncidentReport $incidentReport)
    {
        if ($incidentReport->infrastructureImpact) {
            return redirect()
                ->route('incident_reports.show', $incidentReport->id)
                ->with('error', 'Dampak infrastruktur untuk kejadian ini sudah tersedia.');
        }

        $infrastructures = Infrastructure::orderBy('name')
            ->get();

        return view(
            'admin.pusdalops.incident.infrastructure_impact.create',
            compact('incidentReport', 'infrastructures')
        );
    }

    public function store(Request $request, IncidentReport $incidentReport)
    {
        if ($incidentReport->infrastructureImpact) {
            return redirect()
                ->route('incident_reports.show', $incidentReport->id)
                ->with('error', 'Dampak infrastruktur untuk kejadian ini sudah tersedia.');
        }

        $validated = $request->validate([
            'infrastructures_id' => [
                'required',
                'exists:infrastructures,id',
            ],

            'qty' => [
                'required',
                'integer',
                'min:0',
            ],

            'wide' => [
                'nullable',
                'numeric',
                'min:0',
            ],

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
            ],
        ], [
            'infrastructures_id.required' => 'Infrastruktur wajib dipilih.',
            'infrastructures_id.exists' => 'Infrastruktur yang dipilih tidak valid.',

            'qty.required' => 'Jumlah wajib diisi.',
            'qty.integer' => 'Jumlah harus berupa angka bulat.',
            'qty.min' => 'Jumlah tidak boleh kurang dari 0.',

            'wide.numeric' => 'Luas harus berupa angka.',
            'wide.min' => 'Luas tidak boleh kurang dari 0.',

            'light_damaged.required' => 'Jumlah rusak ringan wajib diisi.',
            'light_damaged.integer' => 'Rusak ringan harus berupa angka bulat.',
            'light_damaged.min' => 'Rusak ringan tidak boleh kurang dari 0.',

            'medium_damaged.required' => 'Jumlah rusak sedang wajib diisi.',
            'medium_damaged.integer' => 'Rusak sedang harus berupa angka bulat.',
            'medium_damaged.min' => 'Rusak sedang tidak boleh kurang dari 0.',

            'heavy_damaged.required' => 'Jumlah rusak berat wajib diisi.',
            'heavy_damaged.integer' => 'Rusak berat harus berupa angka bulat.',
            'heavy_damaged.min' => 'Rusak berat tidak boleh kurang dari 0.',

            'desc.string' => 'Keterangan harus berupa teks.',
        ]);

        $validated['incident_reports_id'] = $incidentReport->id;

        InfrastructureImpact::create($validated);

        return redirect()
            ->route('incident_reports.show', $incidentReport->id)
            ->with('success', 'Dampak infrastruktur berhasil ditambahkan.');
    }


    public function edit(IncidentReport $incidentReport){
        $infrastructuresImpact = InfrastructureImpact::findOrFail($incidentReport);
        $infrastructures = Infrastructure::orderBy('name')
            ->get();

        return view(
            'admin.pusdalops.incident.infrastructure_impact.edit',
            compact('incidentReport', 'infrastructures', 'infrastructuresImpact')
        );
    }
}
