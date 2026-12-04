<?php

namespace App\Http\Controllers;

use App\Models\HouseImpact;
use App\Models\IncidentReport;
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
use App\Models\User;
use App\Models\TrcAssignment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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


        $subdistricts = SubDistrict::orderBy('name')->get();

        $villages = Village::orderBy('name')->get();

        return view(
            'admin.pusdalops.incident.create',
            compact(
                'events',
                'incidents',
                'spots',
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
        $subdistricts = SubDistrict::orderBy('name')->get();
        $villages = Village::orderBy('name')->get();

        return view(
            'admin.pusdalops.incident.create',
            compact('incidentReport', 'events', 'incidents', 'spots', 'subdistricts', 'villages')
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
        ]);

        $validated['user_id'] = Auth::id() ?? 1;

    $assignmentNumber = DB::transaction(function () use ($validated) {
        // Simpan laporan kejadian.
        $incidentReport = IncidentReport::create($validated);

        // Ambil seluruh akun TRC yang aktif.
        $trcUsers = User::query()
            ->where('role', 'trc')
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        // Penugasan tidak dapat dibuat tanpa petugas TRC aktif.
        if ($trcUsers->isEmpty()) {
            abort(422, 'Tidak ada petugas TRC aktif untuk menerima penugasan.');
        }

        // Buat nomor penugasan otomatis dan unik.
        do {
            $number = 'ST-TRC-'
                . now()->format('YmdHis')
                . '-'
                . Str::upper(Str::random(4));
        } while (
            TrcAssignment::where('assignment_number', $number)->exists()
        );

        // Buat penugasan tanpa menunggu validasi laporan.
        $assignment = TrcAssignment::create([
            'assignment_number' => $number,
            'incident_report_id' => $incidentReport->id,
            'assigned_by' => Auth::id(),
            'priority' => 'medium',
            'instructions' => null,
            'status' => 'new',
            'assigned_at' => now(),
        ]);

        // Masukkan semua petugas TRC aktif sebagai anggota.
        foreach ($trcUsers as $index => $trcUser) {
            $assignment->members()->create([
                'user_id' => $trcUser->id,
                'member_role' => $index === 0 ? 'leader' : 'member',
            ]);
        }

        // Catat riwayat pembuatan penugasan.
        $assignment->statusHistories()->create([
            'changed_by' => Auth::id(),
            'previous_status' => null,
            'new_status' => 'new',
            'event_type' => 'assignment_created',
            'note' => 'Penugasan TRC dibuat otomatis saat laporan kejadian ditambahkan.',
        ]);

        return $number;
    });

    return redirect()
        ->route('incident_reports.index')
        ->with(
            'success',
            'Data kejadian dan penugasan TRC berhasil ditambahkan. Nomor penugasan: '
                . $assignmentNumber
        );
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
            'houseImpact',
            'populationImpact',
            'victim',
            'infrastructureImpacts.infrastructure',
            'otherImpacts',
            'incidentDocs.user',
            'handlingHistories.user',
            'trcAssignments.assignedBy',
            'trcAssignments.members.user',
            'trcAssignments.statusHistories.changedBy',
            'trcAssignments.finalReport.createdBy',
            'trcAssignments.finalReport.reviewedBy',
        ])->findOrFail($id);

        $trcUsers = User::where('role', 'trc')
            ->where('is_active', true)
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'phone_number',
                'position',
            ]);

        return view(
            'admin.pusdalops.incident.show',
            compact('incident', 'trcUsers')
        );
    }

    public function approveTrcFinalReport($incidentReportId, $assignmentId)
    {
        $incident = IncidentReport::findOrFail($incidentReportId);

        $assignment = $incident->trcAssignments()
            ->with('finalReport')
            ->findOrFail($assignmentId);

        $report = $assignment->finalReport;

        abort_unless(
            $report && $report->status === 'submitted',
            422,
            'Laporan akhir belum tersedia atau sudah diproses.'
        );

        \Illuminate\Support\Facades\DB::transaction(function () use ($assignment, $report) {
            $userId = Auth::id();
            $previousStatus = $assignment->status;

            $report->update([
                'status' => 'approved',
                'reviewed_by' => $userId,
                'reviewed_at' => now(),
                'review_note' => null,
            ]);

            $assignment->update([
                'status' => 'completed',
                'verified_by' => $userId,
                'verified_at' => now(),
                'verification_note' => null,
            ]);

            $assignment->statusHistories()->create([
                'changed_by' => $userId,
                'previous_status' => $previousStatus,
                'new_status' => 'completed',
                'event_type' => 'final_report_approved',
                'note' => 'Laporan akhir TRC disetujui.',
            ]);
        });

        return back()->with('success', 'Laporan akhir TRC berhasil disetujui.');
    }

    public function requestTrcFinalReportRevision(Request $request, $incidentReportId, $assignmentId)
    {
        $validated = $request->validate([
            'review_note' => ['required', 'string', 'max:2000'],
        ], [
            'review_note.required' => 'Alasan revisi wajib diisi.',
            'review_note.max' => 'Alasan revisi maksimal 2000 karakter.',
        ]);

        $incident = IncidentReport::findOrFail($incidentReportId);

        $assignment = $incident->trcAssignments()
            ->with('finalReport')
            ->findOrFail($assignmentId);

        $report = $assignment->finalReport;

            abort_unless(
                $report && $report->status === 'submitted',
                422,
                'Laporan akhir belum tersedia atau sudah diproses.'
            );

            // Batasi permintaan revisi hanya satu kali.
            abort_if(
                (int) $report->revision >= 1,
                422,
                'Anda hanya bisa melakukan satu kali perbaikan untuk final laporan ini'
            );

        \Illuminate\Support\Facades\DB::transaction(function () use ($assignment, $report, $validated) {
            $userId = Auth::id();
            $previousStatus = $assignment->status;

            $report->update([
                'status' => 'revision',
                'reviewed_by' => $userId,
                'reviewed_at' => now(),
                'review_note' => $validated['review_note'],
            ]);

            $assignment->update([
                'status' => 'handling',
                'verified_by' => null,
                'verified_at' => null,
                'verification_note' => $validated['review_note'],
            ]);

            $assignment->statusHistories()->create([
                'changed_by' => $userId,
                'previous_status' => $previousStatus,
                'new_status' => 'handling',
                'event_type' => 'final_report_revision_requested',
                'note' => $validated['review_note'],
            ]);
        });

        return back()->with('success', 'Laporan akhir dikembalikan untuk revisi.');
    }

}
