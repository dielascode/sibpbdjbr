<?php

namespace App\Http\Controllers;

use App\Models\IncidentReport;
use App\Models\IncidentStatus;
use App\Models\SubDistrict;
use App\Models\TypeOfEvent;
use App\Models\TypeOfIncident;
use App\Models\TypeOfSpots;
use App\Models\Village;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PusdalopsIncidentReportExportController extends Controller
{
    public function index(): View
    {
        $periods = collect(range(0, 11))
            ->map(function (int $monthsAgo): array {
                $start = now()->startOfMonth()->subMonths($monthsAgo);
                $end = $start->copy()->endOfMonth();

                return [
                    'start_date' => $start->toDateString(),
                    'end_date' => $end->toDateString(),
                    'label' => $start->format('d').'–'.$end->format('d').' '.$start->translatedFormat('F Y'),
                ];
            });

        return view('pages.pusdalops-incident-report-export', [
            'events' => TypeOfEvent::query()->orderBy('name')->get(),
            'incidents' => TypeOfIncident::query()->orderBy('name')->get(),
            'spots' => TypeOfSpots::query()->orderBy('name')->get(),
            'subdistricts' => SubDistrict::query()->orderBy('name')->get(),
            'villages' => Village::query()->orderBy('name')->get(),
            'statuses' => IncidentStatus::query()->orderBy('name')->get(),
            'periods' => $periods,
        ]);
    }

    public function process(Request $request): Response
    {
        $validated = $request->validate([
            'period' => ['nullable', 'string'],
            'start_date' => [
                'nullable',
                'required_if:period,custom',
                'date_format:Y-m-d',
            ],
            'end_date' => [
                'nullable',
                'required_if:period,custom',
                'date_format:Y-m-d',
                'after_or_equal:start_date',
            ],
            'event_id' => ['nullable', 'integer', 'exists:type_of_events,id'],
            'incident_id' => ['nullable', 'integer', 'exists:type_of_incidents,id'],
            'spot_id' => ['nullable', 'integer', 'exists:type_of_spots,id'],
            'subdistrict_id' => ['nullable', 'integer', 'exists:sub_districts,id'],
            'village_id' => ['nullable', 'integer', 'exists:villages,id'],
            'status_id' => ['nullable', 'integer', 'exists:incident_statuses,id'],
        ]);

        $query = IncidentReport::query()
            ->with([
                'user',
                'event',
                'incident',
                'spot',
                'subdistrict',
                'village',
                'status',
                'houseImpact',
                'populationImpact',
                'victim',
                'infrastructureImpacts.infrastructure',
                'otherImpacts',
                'incidentDocs',
                'handlingHistories.status',
            ]);

        if (! empty($validated['start_date'])) {
            $query->whereBetween('date', [$validated['start_date'], $validated['end_date']]);
        }

        foreach ([
            'event_id',
            'incident_id',
            'spot_id',
            'subdistrict_id',
            'village_id',
            'status_id',
        ] as $filter) {
            if (! empty($validated[$filter])) {
                $query->where($filter, $validated[$filter]);
            }
        }

        $filterOptions = [
            'event_id' => ['Jenis kejadian', TypeOfEvent::class],
            'incident_id' => ['Jenis insiden', TypeOfIncident::class],
            'spot_id' => ['Lokasi kejadian', TypeOfSpots::class],
            'subdistrict_id' => ['Kecamatan', SubDistrict::class],
            'village_id' => ['Desa', Village::class],
            'status_id' => ['Status kejadian', IncidentStatus::class],
        ];
        $filterLabels = [];

        foreach ($filterOptions as $field => [$label, $model]) {
            if (! empty($validated[$field])) {
                $filterLabels[$label] = $model::query()
                    ->whereKey($validated[$field])
                    ->value('name');
            }
        }

        $laporan = $query->latest('date')->get();

        return Pdf::loadView('exports.pusdalops-incident-report', [
            'laporan' => $laporan,
            'filters' => $validated,
            'filterLabels' => $filterLabels,
        ])
            ->setPaper('a4', 'landscape')
            ->download('Laporan_Pusdalops_'.now()->format('d_M_Y').'.pdf');
    }
}
