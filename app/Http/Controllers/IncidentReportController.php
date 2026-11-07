<?php

namespace App\Http\Controllers;

use App\Models\HouseImpact;
use App\Models\IncidentReport;
use App\Models\IncidentStatus;
use App\Models\PopulationImpact;
use App\Models\SubDistrict;
use App\Models\TypeOfEvent;
use App\Models\TypeOfIncident;
use App\Models\TypeOfSpots;
use App\Models\Victim;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class IncidentReportController extends Controller
{
    public function index(Request $request)
    {
        $totalKejadian = IncidentReport::count();
        $kkTerdampak = PopulationImpact::sum('affected_kk');
        $rumahRusak = HouseImpact::query()
            ->selectRaw('COALESCE(SUM(light_damaged + medium_damaged + heavy_damaged), 0) as total')
            ->value('total');
        $korban = Victim::query()
            ->selectRaw('COALESCE(SUM(wound + died + missing), 0) as total')
            ->value('total');

        $query = IncidentReport::with([
            'event',
            'incident',
            'spot',
            'subdistrict',
            'village',
            'status',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('hamlet', 'like', "%{$search}%")
                    ->orWhere('street', 'like', "%{$search}%")
                    ->orWhereHas('event', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('incident', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('village', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $data = $query
            ->latest('date')
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.pusdalops.incident.index',
            compact('data', 'totalKejadian', 'kkTerdampak', 'rumahRusak', 'korban')
        );
    }

    public function create()
    {
        $events = TypeOfEvent::orderBy('name')
            ->get();

        $incidents = TypeOfIncident::where('is_active', true)
            ->orderBy('name')
            ->get();

        $spots = TypeOfSpots::orderBy('name')->get();

        $statuses = IncidentStatus::orderBy('name')->get();

        $subdistricts = SubDistrict::orderBy('name')->get();

        $villages = Village::orderBy('name')->get();

        return view(
            'admin.pusdalops.incident.create',
            compact(
                'events',
                'incidents',
                'spots',
                'statuses',
                'subdistricts',
                'villages'
            )
        );
    }

    public function edit($id)
    {
        $incidentReport = IncidentReport::findOrFail($id);
        $events = TypeOfEvent::orderBy('name')->get();
        $incidents = TypeOfIncident::orderBy('name')->get();
        $spots = TypeOfSpots::orderBy('name')->get();
        $statuses = IncidentStatus::orderBy('name')->get();
        $subdistricts = SubDistrict::orderBy('name')->get();
        $villages = Village::orderBy('name')->get();

        return view(
            'admin.pusdalops.incident.create',
            compact('incidentReport', 'events', 'incidents', 'spots', 'statuses', 'subdistricts', 'villages')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'event_id' => [
                'required',
                'exists:type_of_events,id',
            ],

            'incident_id' => [
                'required',
                'exists:type_of_incidents,id',
            ],

            'spot_id' => [
                'required',
                'exists:type_of_spots,id',
            ],

            'subdistrict_id' => [
                'required',
                'exists:sub_districts,id',
            ],

            'village_id' => [
                'required',
                Rule::exists('villages', 'id')
                    ->where('subdistrict_id', $request->subdistrict_id),
            ],

            'hamlet' => [
                'required',
                'string',
                'max:100',
            ],

            'street' => [
                'required',
                'string',
                'max:255',
            ],

            'rt' => [
                'nullable',
                'string',
                'max:5',
            ],

            'rw' => [
                'nullable',
                'string',
                'max:5',
            ],

            'latitude' => [
                'nullable',
                'numeric',
                'between:-90,90',
            ],

            'longitude' => [
                'nullable',
                'numeric',
                'between:-180,180',
            ],

            'desc' => [
                'nullable',
                'string',
            ],

            'status_id' => [
                'required',
                'exists:incident_statuses,id',
            ],
        ], [
            'date.required' => 'Tanggal kejadian wajib diisi.',
            'date.date' => 'Format tanggal kejadian tidak valid.',
            'date.before_or_equal' => 'Tanggal kejadian tidak boleh lebih dari hari ini.',

            'event_id.required' => 'Jenis event wajib dipilih.',
            'event_id.exists' => 'Jenis event tidak valid.',

            'incident_id.required' => 'Jenis kejadian wajib dipilih.',
            'incident_id.exists' => 'Jenis kejadian tidak valid.',

            'spot_id.required' => 'Lokasi/spot kejadian wajib dipilih.',
            'spot_id.exists' => 'Spot kejadian tidak valid.',

            'subdistrict_id.required' => 'Kecamatan wajib dipilih.',
            'subdistrict_id.exists' => 'Kecamatan tidak valid.',

            'village_id.required' => 'Desa wajib dipilih.',
            'village_id.exists' => 'Desa tidak valid.',

            'hamlet.required' => 'Dusun wajib diisi.',
            'hamlet.max' => 'Nama dusun maksimal 100 karakter.',

            'street.required' => 'Jalan wajib diisi.',
            'street.max' => 'Nama jalan maksimal 255 karakter.',

            'rt.max' => 'RT maksimal 5 karakter.',
            'rw.max' => 'RW maksimal 5 karakter.',

            'latitude.numeric' => 'Latitude harus berupa angka.',
            'latitude.between' => 'Latitude harus berada antara -90 sampai 90.',

            'longitude.numeric' => 'Longitude harus berupa angka.',
            'longitude.between' => 'Longitude harus berada antara -180 sampai 180.',

            'status_id.required' => 'Status kejadian wajib dipilih.',
            'status_id.exists' => 'Status kejadian tidak valid.',
        ]);

        // $validated['user_id'] = Auth::user();
        $validated['user_id'] = 1;

        IncidentReport::create($validated);

        return redirect()
            ->route('incident_reports.index')
            ->with('success', 'Data kejadian berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $incidentReport = IncidentReport::findOrFail($id);

        $validated = $request->validate([
            'date' => ['required', 'date', 'before_or_equal:today'],
            'event_id' => ['required', 'exists:type_of_events,id'],
            'incident_id' => ['required', 'exists:type_of_incidents,id'],
            'spot_id' => ['required', 'exists:type_of_spots,id'],
            'subdistrict_id' => ['required', 'exists:sub_districts,id'],
            'village_id' => [
                'required',
                Rule::exists('villages', 'id')
                    ->where('subdistrict_id', $request->subdistrict_id),
            ],
            'hamlet' => ['required', 'string', 'max:100'],
            'street' => ['required', 'string', 'max:255'],
            'rt' => ['nullable', 'string', 'max:5'],
            'rw' => ['nullable', 'string', 'max:5'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'desc' => ['nullable', 'string'],
            'status_id' => ['required', 'exists:incident_statuses,id'],
        ]);

        $incidentReport->update($validated);

        return redirect()
            ->route('incident_reports.show', $incidentReport->id)
            ->with('success', 'Data kejadian berhasil diperbarui.');
    }

    public function show($id)
    {
        $incident = IncidentReport::with([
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
            'incidentDocs.user',
            'handlingHistories.user',
            'handlingHistories.status',
        ])->findOrFail($id);

        return view(
            'admin.pusdalops.incident.show',
            compact('incident')
        );
    }
}
