<?php

namespace App\Http\Controllers;

use App\Models\IncidentReport;
use App\Models\OtherImpact;
use Illuminate\Http\Request;

class OtherImpactController extends Controller
{
    public function create($incident_report)
    {
        $incidentReport = IncidentReport::findOrFail($incident_report);

        return view(
            'admin.pusdalops.incident.other_impact.create',
            compact('incidentReport')
        );
    }

    public function store(Request $request, $incident_report)
    {
        $incidentReport = IncidentReport::findOrFail($incident_report);

        $validated = $request->validate([


            'unit' => [
                'required',
                'string',
                'max:30',
            ],

            'name' => [
                'required',
                'string',
                'max:100',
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
                'max:1000',
            ],
        ]);

        $validated['incident_reports_id'] = $incidentReport->id;

        OtherImpact::create($validated);

        return redirect()
            ->route('incident_reports.show', $incidentReport->id)
            ->with('success', 'Data dampak lainnya berhasil ditambahkan.');
    }
}
