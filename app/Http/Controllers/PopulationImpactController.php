<?php

namespace App\Http\Controllers;

use App\Models\IncidentReport;
use App\Models\PopulationImpact;
use Illuminate\Http\Request;

class PopulationImpactController extends Controller
{
    public function create($incident_report)
    {
        $incidentReport = IncidentReport::findOrFail($incident_report);
        if ($incidentReport->populationImpact) {
            return redirect()
                ->route('incident_reports.show', $incidentReport->id)
                ->with('error', 'Dampak penduduk untuk kejadian ini sudah tersedia.');
        }

        return view(
            'admin.pusdalops.incident.population_impact.create',
            compact('incidentReport')
        );
    }

    public function store(Request $request, $incident_report)
    {
        $incidentReport = IncidentReport::findOrFail($incident_report);
        if ($incidentReport->populationImpact) {
            return redirect()
                ->route('incident_reports.show', $incidentReport->id)
                ->with('error', 'Dampak penduduk untuk kejadian ini sudah tersedia.');
        }

        $validated = $request->validate([
            'affected_kk' => ['required', 'integer', 'min:0'],
            'affected_people' => ['required', 'integer', 'min:0'],
            'elderly' => ['required', 'integer', 'min:0'],
            'toddler' => ['required', 'integer', 'min:0'],
            'pregnant' => ['required', 'integer', 'min:0'],
            'risk_kk' => ['required', 'integer', 'min:0'],
            'evacuated_kk' => ['required', 'integer', 'min:0'],
            'evacuated_people' => ['required', 'integer', 'min:0'],
            'handled_kk' => ['required', 'integer', 'min:0'],
            'handled_people' => ['required', 'integer', 'min:0'],
        ]);

        $validated['incident_reports_id'] = $incidentReport->id;

        PopulationImpact::create($validated);

        return redirect()
            ->route('incident_reports.show', $incidentReport->id)
            ->with('success', 'Data dampak penduduk berhasil ditambahkan.');
    }
}
