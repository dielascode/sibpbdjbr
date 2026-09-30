<?php

namespace App\Http\Controllers;

use App\Models\IncidentReport;
use App\Models\Victim;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VictimController extends Controller
{
    public function create(IncidentReport $incidentReport)
    {
        // Satu incident hanya boleh memiliki satu data korban
        if ($incidentReport->victim) {
            return redirect()
                ->route('incident_reports.show', $incidentReport->id)
                ->with('error', 'Data korban untuk kejadian ini sudah tersedia.');
        }

        return view(
            'admin.pusdalops.incident.victims.create',
            compact('incidentReport')
        );
    }

    public function store(Request $request, IncidentReport $incidentReport)
    {
        // Proteksi server-side
        if ($incidentReport->victim) {
            return redirect()
                ->route('incident_reports.show', $incidentReport->id)
                ->with('error', 'Data korban untuk kejadian ini sudah tersedia.');
        }

        $validated = $request->validate([
            'wound' => [
                'required',
                'integer',
                'min:0',
            ],

            'died' => [
                'required',
                'integer',
                'min:0',
            ],

            'missing' => [
                'required',
                'integer',
                'min:0',
            ],
        ], [
            'wound.required' => 'Jumlah korban luka wajib diisi.',
            'wound.integer' => 'Jumlah korban luka harus berupa angka bulat.',
            'wound.min' => 'Jumlah korban luka tidak boleh kurang dari 0.',

            'died.required' => 'Jumlah korban meninggal wajib diisi.',
            'died.integer' => 'Jumlah korban meninggal harus berupa angka bulat.',
            'died.min' => 'Jumlah korban meninggal tidak boleh kurang dari 0.',

            'missing.required' => 'Jumlah korban hilang wajib diisi.',
            'missing.integer' => 'Jumlah korban hilang harus berupa angka bulat.',
            'missing.min' => 'Jumlah korban hilang tidak boleh kurang dari 0.',
        ]);

        $validated['incident_reports_id'] = $incidentReport->id;

        Victim::create($validated);

        return redirect()
            ->route('incident_reports.show', $incidentReport->id)
            ->with('success', 'Data korban berhasil ditambahkan.');
    }

    public function edit(IncidentReport $incidentReport, int $id): View
    {
        $victim = Victim::where('incident_reports_id', $incidentReport->id)
            ->findOrFail($id);

        return view('admin.pusdalops.incident.victims.edit', compact('incidentReport', 'victim'));
    }

    public function update(Request $request, IncidentReport $incidentReport, int $id): RedirectResponse
    {
        $victim = Victim::where('incident_reports_id', $incidentReport->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'wound' => ['required', 'integer', 'min:0'],
            'died' => ['required', 'integer', 'min:0'],
            'missing' => ['required', 'integer', 'min:0'],
        ]);

        $victim->update($validated);

        return redirect()
            ->route('incident_reports.show', $incidentReport->id)
            ->with('success', 'Data korban berhasil diperbarui.');
    }
}
