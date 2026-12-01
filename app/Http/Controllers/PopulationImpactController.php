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

        $validated = $this->validatePopulationImpact($request);
        $validated['incident_reports_id'] = $incidentReport->id;

        PopulationImpact::create($validated);

        return redirect()
            ->route('incident_reports.show', $incidentReport->id)
            ->with('success', 'Data dampak penduduk berhasil ditambahkan.');
    }

    public function edit($incidentReport, $id)
    {
        $incidentReport = IncidentReport::findOrFail($incidentReport);
        $populationImpact = PopulationImpact::where('incident_reports_id', $incidentReport->id)
            ->findOrFail($id);

        return view(
            'admin.pusdalops.incident.population_impact.edit',
            compact('populationImpact', 'incidentReport')
        );
    }

    public function update(Request $request, $incidentReport, $id)
    {
        $incidentReport = IncidentReport::findOrFail($incidentReport);
        $populationImpact = PopulationImpact::where('incident_reports_id', $incidentReport->id)
            ->findOrFail($id);

        $validated = $this->validatePopulationImpact($request);

        $populationImpact->update($validated);

        return redirect()
            ->route('incident_reports.show', $incidentReport->id)
            ->with('success', 'Data dampak penduduk berhasil diperbarui.');
    }

    private function validatePopulationImpact(Request $request): array
    {
        return $request->validate([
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
    }
}
