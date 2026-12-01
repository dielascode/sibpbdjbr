<?php

namespace App\Http\Controllers;

use App\Models\IncidentReport;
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
        $statuses = [
            'pending' => 'Menunggu Verifikasi',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
        ];

        return view('pages.pusdalops-incident-report-export', [
            'title' => 'Ekspor Laporan Kejadian Pusdalops',
            'events' => TypeOfEvent::query()->orderBy('name')->get(),
            'incidents' => TypeOfIncident::query()->orderBy('name')->get(),
            'spots' => TypeOfSpots::query()->orderBy('name')->get(),
            'subdistricts' => SubDistrict::query()->orderBy('name')->get(),
            'villages' => Village::query()->orderBy('name')->get(),
            'statuses' => $statuses,
        ]);
    }

    public function process(Request $request): Response
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'event_id' => ['nullable', 'integer', 'exists:type_of_events,id'],
            'incident_id' => ['nullable', 'integer', 'exists:type_of_incidents,id'],
            'spot_id' => ['nullable', 'integer', 'exists:type_of_spots,id'],
            'subdistrict_id' => ['nullable', 'integer', 'exists:sub_districts,id'],
            'village_id' => ['nullable', 'integer', 'exists:villages,id'],
            'validation_status' => ['nullable', 'in:pending,approved,rejected'],
        ], [
            'start_date.date_format' => 'Format tanggal awal tidak valid.',
            'end_date.date_format' => 'Format tanggal akhir tidak valid.',
            'end_date.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal mulai.',
        ]);

        $filters = array_filter($validated, static fn ($value) => $value !== null && $value !== '');

        $query = IncidentReport::query()
            ->with([
                'user',
                'event',
                'incident',
                'spot',
                'subdistrict',
                'village',
                'houseImpact',
                'populationImpact',
                'victim',
                'infrastructureImpacts.infrastructure',
                'otherImpacts',
                'incidentDocs',
                'handlingHistories',
            ]);

        if (!empty($filters['start_date'])) {
            $query->whereDate('date', '>=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $query->whereDate('date', '<=', $filters['end_date']);
        }

        foreach ([
            'event_id',
            'incident_id',
            'spot_id',
            'subdistrict_id',
            'village_id',
        ] as $field) {
            if (!empty($filters[$field])) {
                $query->where($field, $filters[$field]);
            }
        }

        if (!empty($filters['validation_status'])) {
            $query->where('validation_status', $filters['validation_status']);
        }

        $statusLabels = [
            'pending' => 'Menunggu Verifikasi',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
        ];

        $filterOptions = [
            'event_id' => ['Jenis Kejadian', TypeOfEvent::class],
            'incident_id' => ['Jenis Insiden', TypeOfIncident::class],
            'spot_id' => ['Lokasi Kejadian', TypeOfSpots::class],
            'subdistrict_id' => ['Kecamatan', SubDistrict::class],
            'village_id' => ['Desa', Village::class],
        ];

        $filterLabels = [];

        foreach ($filterOptions as $field => [$label, $model]) {
            if (!empty($filters[$field])) {
                $name = $model::query()->whereKey($filters[$field])->value('name');
                if ($name) {
                    $filterLabels[$label] = $name;
                }
            }
        }

        if (!empty($filters['validation_status'])) {
            $filterLabels['Status Validasi'] = $statusLabels[$filters['validation_status']];
        }

        $laporan = $query->latest('date')->get();

        $summary = [
            'total_incidents' => $laporan->count(),
            'damaged_houses' => $laporan->sum(fn ($item) =>
                (int) ($item->houseImpact?->light_damaged ?? 0)
                + (int) ($item->houseImpact?->medium_damaged ?? 0)
                + (int) ($item->houseImpact?->heavy_damaged ?? 0)
            ),
            'affected_people' => $laporan->sum(fn ($item) => (int) ($item->populationImpact?->affected_people ?? 0)),
            'total_victims' => $laporan->sum(fn ($item) =>
                (int) ($item->victim?->wound ?? 0)
                + (int) ($item->victim?->died ?? 0)
                + (int) ($item->victim?->missing ?? 0)
            ),
        ];

        return Pdf::loadView('exports.pusdalops-incident-report', [
            'laporan' => $laporan,
            'filters' => $filters,
            'filterLabels' => $filterLabels,
            'summary' => $summary,
        ])
            ->setPaper('a4', 'landscape')
            ->stream('Laporan_Pusdalops_' . now()->format('d_M_Y') . '.pdf');
    }
}