<?php

namespace App\Http\Controllers;

use App\Models\IncidentReport;
use App\Models\OtherImpact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OtherImpactController extends Controller
{
    public function create(int $incidentReport): View
    {
        $incidentReport = IncidentReport::findOrFail($incidentReport);

        return view('admin.pusdalops.incident.other_impact.create', compact('incidentReport'));
    }

    public function store(Request $request, int $incidentReport): RedirectResponse
    {
        $incidentReport = IncidentReport::findOrFail($incidentReport);

        $validated = $this->validateImpact($request);

        $validated['incident_reports_id'] = $incidentReport->id;

        OtherImpact::create($validated);

        return redirect()
            ->route('incident_reports.show', $incidentReport->id)
            ->with('success', 'Data dampak lainnya berhasil ditambahkan.');
    }

    public function edit(IncidentReport $incidentReport, OtherImpact $otherImpact): View
    {
        $otherImpact = $incidentReport->otherImpacts()->findOrFail($otherImpact->id);

        return view(
            'admin.pusdalops.incident.other_impact.edit',
            compact('incidentReport', 'otherImpact')
        );
    }

    public function update(Request $request, IncidentReport $incidentReport, OtherImpact $otherImpact): RedirectResponse
    {
        $otherImpact = $incidentReport->otherImpacts()->findOrFail($otherImpact->id);
        $otherImpact->update($this->validateImpact($request));

        return redirect()
            ->route('incident_reports.show', $incidentReport->id)
            ->with('success', 'Data dampak lainnya berhasil diperbarui.');
    }

    public function destroy(IncidentReport $incidentReport, OtherImpact $otherImpact): RedirectResponse
    {
        $impact = $incidentReport->otherImpacts()->findOrFail($otherImpact->id);
        $impact->delete();

        return redirect()
            ->route('incident_reports.show', $incidentReport->id)
            ->with('success', 'Data dampak lainnya berhasil dihapus.');
    }

    /**
     * @return array{
     *     unit: string,
     *     name: string,
     *     qty: numeric-string,
     *     wide: numeric-string|null,
     *     light_damaged: numeric-string,
     *     medium_damaged: numeric-string,
     *     heavy_damaged: numeric-string,
     *     desc: string|null
     * }
     */
    private function validateImpact(Request $request): array
    {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
            ],
            'qty' => [
                'required',
                'integer',
                'min:0',
                'max:100',
            ],
            'wide' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999.99',
            ],
            'light_damaged' => [
                'required',
                'integer',
                'min:0',
                'max:100',
            ],
            'medium_damaged' => [
                'required',
                'integer',
                'min:0',
                'max:100',
            ],
            'heavy_damaged' => [
                'required',
                'integer',
                'min:0',
                'max:100',
            ],
            'desc' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);
    }
}
