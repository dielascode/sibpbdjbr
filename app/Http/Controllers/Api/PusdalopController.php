<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class PusdalopController extends Controller
{
    public function masterData()
    {
        return response()->json([
            'success' => true,
            'message' => 'Master data berhasil diambil',
            'data' => [
                'events' => DB::table('type_of_events')
                    ->select('id', 'name')
                    ->orderBy('name')
                    ->get(),

                'incidents' => DB::table('type_of_incidents')
                    ->select('id', 'event_id', 'name', 'is_active')
                    ->where('is_active', 1)
                    ->orderBy('name')
                    ->get(),

                'spots' => DB::table('type_of_spots')
                    ->select('id', 'incident_id', 'name')
                    ->orderBy('name')
                    ->get(),

                'subdistricts' => DB::table('sub_districts')
                    ->select('id', 'name')
                    ->orderBy('name')
                    ->get(),

                'villages' => DB::table('villages')
                    ->select('id', 'subdistrict_id', 'name')
                    ->orderBy('name')
                    ->get(),

                'statuses' => DB::table('incident_statuses')
                    ->select('id', 'name')
                    ->orderBy('id')
                    ->get(),

                'infrastructures' => DB::table('infrastructures')
                    ->select('id', 'name', 'category')
                    ->orderBy('name')
                    ->get(),
            ],
        ]);
    }
    public function index(Request $request)
    {
        $query = DB::table('incident_reports as ir')
            ->leftJoin('type_of_events as e', 'e.id', '=', 'ir.event_id')
            ->leftJoin('type_of_incidents as i', 'i.id', '=', 'ir.incident_id')
            ->leftJoin('type_of_spots as s', 's.id', '=', 'ir.spot_id')
            ->leftJoin('sub_districts as sd', 'sd.id', '=', 'ir.subdistrict_id')
            ->leftJoin('villages as v', 'v.id', '=', 'ir.village_id')
            ->leftJoin('incident_statuses as st', 'st.id', '=', 'ir.status_id')
            ->select(
                'ir.id',
                'ir.date',
                'ir.event_id',
                'ir.incident_id',
                'ir.spot_id',
                'ir.subdistrict_id',
                'ir.village_id',
                'ir.hamlet',
                'ir.street',
                'ir.rt',
                'ir.rw',
                'ir.latitude',
                'ir.longitude',
                'ir.desc',
                'ir.status_id',
                'e.name as event_name',
                'i.name as incident_name',
                's.name as spot_name',
                'sd.name as subdistrict_name',
                'v.name as village_name',
                'st.name as status_name'
            );

        if ($request->filled('subdistrict_id')) {
            $query->where('ir.subdistrict_id', $request->subdistrict_id);
        }

        if ($request->filled('status_id')) {
            $query->where('ir.status_id', $request->status_id);
        }

        if ($request->filled('date')) {
            $query->whereDate('ir.date', $request->date);
        }

        $reports = $query
            ->orderByDesc('ir.date')
            ->orderByDesc('ir.id')
            ->paginate($request->integer('per_page', 15));

        return response()->json([
            'success' => true,
            'message' => 'Daftar laporan berhasil diambil',
            'data' => $reports,
        ]);
    }
    public function show($id)
    {
        $report = DB::table('incident_reports as ir')
            ->leftJoin('type_of_events as e', 'e.id', '=', 'ir.event_id')
            ->leftJoin('type_of_incidents as i', 'i.id', '=', 'ir.incident_id')
            ->leftJoin('type_of_spots as s', 's.id', '=', 'ir.spot_id')
            ->leftJoin('sub_districts as sd', 'sd.id', '=', 'ir.subdistrict_id')
            ->leftJoin('villages as v', 'v.id', '=', 'ir.village_id')
            ->leftJoin('incident_statuses as st', 'st.id', '=', 'ir.status_id')
            ->select(
                'ir.*',
                'e.name as event_name',
                'i.name as incident_name',
                's.name as spot_name',
                'sd.name as subdistrict_name',
                'v.name as village_name',
                'st.name as status_name'
            )
            ->where('ir.id', $id)
            ->first();

        if (!$report) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan tidak ditemukan',
            ], 404);
        }

        $report->house_impacts = DB::table('house_impacts')
            ->where('incident_reports_id', $id)
            ->get();

        $report->population_impacts = DB::table('population_impacts')
            ->where('incident_reports_id', $id)
            ->get();

        $report->victims = DB::table('victims')
            ->where('incident_reports_id', $id)
            ->get();

        $report->infrastructure_impacts = DB::table('infrastructure_impacts as ii')
            ->leftJoin('infrastructures as inf', 'inf.id', '=', 'ii.infrastructures_id')
            ->select('ii.*', 'inf.name as infrastructure_name', 'inf.category')
            ->where('ii.incident_reports_id', $id)
            ->get();

        $report->other_impacts = DB::table('other_impacts')
            ->where('incident_reports_id', $id)
            ->get();

        $report->documents = DB::table('incident_docs')
            ->where('incident_reports_id', $id)
            ->orderByDesc('id')
            ->get()
            ->map(function ($doc) {
                $doc->url = asset('storage/' . $doc->file_path);
                return $doc;
            });

        $report->handling_histories = DB::table('handling_histories as hh')
            ->leftJoin('incident_statuses as st', 'st.id', '=', 'hh.status_id')
            ->leftJoin('users as u', 'u.id', '=', 'hh.user_id')
            ->select(
                'hh.*',
                'st.name as status_name',
                'u.name as user_name'
            )
            ->where('hh.incident_reports_id', $id)
            ->orderByDesc('hh.date')
            ->orderByDesc('hh.id')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Detail laporan berhasil diambil',
            'data' => $report,
        ]);
    }

    public function store(Request $request)
    {
        $userId = $request->user()?->id;
        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'User belum terautentikasi',
            ], 401);
        }
        $validator = Validator::make($request->all(), [
            'date' => 'required|date',
            'event_id' => 'required|exists:type_of_events,id',
            'incident_id' => 'required|exists:type_of_incidents,id',
            'spot_id' => 'required|exists:type_of_spots,id',
            'subdistrict_id' => 'required|exists:sub_districts,id',
            'village_id' => 'required|exists:villages,id',

            'hamlet' => 'nullable|string|max:100',
            'street' => 'nullable|string|max:150',
            'rt' => 'nullable|string|max:3',
            'rw' => 'nullable|string|max:3',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'desc' => 'nullable|string',

            'house_impacts' => 'nullable|array',
            'house_impacts.light_damaged' => 'nullable|integer|min:0',
            'house_impacts.medium_damaged' => 'nullable|integer|min:0',
            'house_impacts.heavy_damaged' => 'nullable|integer|min:0',
            'house_impacts.desc' => 'nullable|string',

            'population_impacts' => 'nullable|array',
            'population_impacts.affected_kk' => 'nullable|integer|min:0',
            'population_impacts.affected_people' => 'nullable|integer|min:0',
            'population_impacts.elderly' => 'nullable|integer|min:0',
            'population_impacts.toddler' => 'nullable|integer|min:0',
            'population_impacts.pregnant' => 'nullable|integer|min:0',
            'population_impacts.risk_kk' => 'nullable|integer|min:0',
            'population_impacts.evacuated_kk' => 'nullable|integer|min:0',
            'population_impacts.evacuated_people' => 'nullable|integer|min:0',
            'population_impacts.handled_kk' => 'nullable|integer|min:0',
            'population_impacts.handled_people' => 'nullable|integer|min:0',

            'victims' => 'nullable|array',
            'victims.wound' => 'nullable|integer|min:0',
            'victims.died' => 'nullable|integer|min:0',
            'victims.missing' => 'nullable|integer|min:0',

            'infrastructure_impacts' => 'nullable|array',
            'infrastructure_impacts.*.infrastructures_id' => 'required|exists:infrastructures,id',
            'infrastructure_impacts.*.qty' => 'nullable|integer|min:0',
            'infrastructure_impacts.*.wide' => 'nullable|numeric|min:0',
            'infrastructure_impacts.*.light_damaged' => 'nullable|integer|min:0',
            'infrastructure_impacts.*.medium_damaged' => 'nullable|integer|min:0',
            'infrastructure_impacts.*.heavy_damaged' => 'nullable|integer|min:0',
            'infrastructure_impacts.*.desc' => 'nullable|string',

            'other_impacts' => 'nullable|array',
            'other_impacts.*.unit' => 'required|string|max:30',
            'other_impacts.*.name' => 'required|string|max:100',
            'other_impacts.*.qty' => 'nullable|integer|min:0',
            'other_impacts.*.light_damaged' => 'nullable|integer|min:0',
            'other_impacts.*.medium_damaged' => 'nullable|integer|min:0',
            'other_impacts.*.heavy_damaged' => 'nullable|integer|min:0',
            'other_impacts.*.wide' => 'nullable|numeric|min:0',
            'other_impacts.*.desc' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data laporan tidak valid',
                'errors' => $validator->errors(),
            ], 422);
        }

        $incident = DB::table('type_of_incidents')
            ->where('id', $request->incident_id)
            ->where('event_id', $request->event_id)
            ->where('is_active', 1)
            ->first();

        if (!$incident) {
            return response()->json([
                'success' => false,
                'message' => 'Jenis kejadian tidak sesuai dengan kategori kejadian',
            ], 422);
        }

        $spot = DB::table('type_of_spots')
            ->where('id', $request->spot_id)
            ->where('incident_id', $request->incident_id)
            ->exists();

        if (!$spot) {
            return response()->json([
                'success' => false,
                'message' => 'Jenis lokasi tidak sesuai dengan jenis bencana',
            ], 422);
        }

        $village = DB::table('villages')
            ->where('id', $request->village_id)
            ->where('subdistrict_id', $request->subdistrict_id)
            ->exists();

        if (!$village) {
            return response()->json([
                'success' => false,
                'message' => 'Desa tidak sesuai dengan kecamatan',
            ], 422);
        }

        try {
            $reportId = DB::transaction(function () use ($request, $userId) {
                // Status awal mengikuti status pertama yang tersedia.
                $initialStatus = DB::table('incident_statuses')
                    ->orderBy('id')
                    ->value('id');

                if (!$initialStatus) {
                    throw new \RuntimeException(
                        'Master status laporan belum tersedia.'
                    );
                }

                $reportId = DB::table('incident_reports')->insertGetId([
                    'date' => $request->date,
                    'event_id' => $request->event_id,
                    'incident_id' => $request->incident_id,
                    'spot_id' => $request->spot_id,
                    'subdistrict_id' => $request->subdistrict_id,
                    'village_id' => $request->village_id,
                    'user_id' => $userId,
                    'hamlet' => $request->hamlet,
                    'street' => $request->street,
                    'rt' => $request->rt,
                    'rw' => $request->rw,
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude,
                    'desc' => $request->desc,
                    'status_id' => $initialStatus,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $this->saveImpacts($request, $reportId);

                return $reportId;
            });

            return response()->json([
                'success' => true,
                'message' => 'Laporan berhasil disimpan',
                'data' => [
                    'id' => $reportId,
                ],
            ], 201);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan laporan',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    private function saveImpacts(Request $request, int $reportId): void
    {
        $now = now();

        if ($request->filled('house_impacts')) {
            DB::table('house_impacts')->insert([
                'incident_reports_id' => $reportId,
                'light_damaged' => $request->input('house_impacts.light_damaged', 0),
                'medium_damaged' => $request->input('house_impacts.medium_damaged', 0),
                'heavy_damaged' => $request->input('house_impacts.heavy_damaged', 0),
                'desc' => $request->input('house_impacts.desc'),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        if ($request->filled('population_impacts')) {
            $fields = [
                'affected_kk',
                'affected_people',
                'elderly',
                'toddler',
                'pregnant',
                'risk_kk',
                'evacuated_kk',
                'evacuated_people',
                'handled_kk',
                'handled_people',
            ];

            $data = [
                'incident_reports_id' => $reportId,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            foreach ($fields as $field) {
                $data[$field] = $request->input(
                    "population_impacts.$field",
                    0
                );
            }

            DB::table('population_impacts')->insert($data);
        }

        if ($request->filled('victims')) {
            DB::table('victims')->insert([
                'incident_reports_id' => $reportId,
                'wound' => $request->input('victims.wound', 0),
                'died' => $request->input('victims.died', 0),
                'missing' => $request->input('victims.missing', 0),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        foreach ($request->input('infrastructure_impacts', []) as $impact) {
            DB::table('infrastructure_impacts')->insert([
                'incident_reports_id' => $reportId,
                'infrastructures_id' => $impact['infrastructures_id'],
                'qty' => $impact['qty'] ?? 0,
                'wide' => $impact['wide'] ?? null,
                'light_damaged' => $impact['light_damaged'] ?? 0,
                'medium_damaged' => $impact['medium_damaged'] ?? 0,
                'heavy_damaged' => $impact['heavy_damaged'] ?? 0,
                'desc' => $impact['desc'] ?? null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        foreach ($request->input('other_impacts', []) as $impact) {
            DB::table('other_impacts')->insert([
                'incident_reports_id' => $reportId,
                'unit' => $impact['unit'],
                'name' => $impact['name'],
                'qty' => $impact['qty'] ?? 0,
                'light_damaged' => $impact['light_damaged'] ?? 0,
                'medium_damaged' => $impact['medium_damaged'] ?? 0,
                'heavy_damaged' => $impact['heavy_damaged'] ?? 0,
                'wide' => $impact['wide'] ?? null,
                'desc' => $impact['desc'] ?? null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
    public function storeDokumentasi(Request $request, $id)
    {
        $reportExists = DB::table('incident_reports')
            ->where('id', $id)
            ->exists();

        if (!$reportExists) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'files' => 'required|array|min:1',
            'files.*' => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:10240',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'File tidak valid',
                'errors' => $validator->errors(),
            ], 422);
        }

        $saved = [];

        try {
            DB::transaction(function () use ($request, $id, &$saved) {
                foreach ($request->file('files') as $file) {
                    $path = $file->store(
                        "pusdalop/laporan/{$id}",
                        'public'
                    );

                    $docId = DB::table('incident_docs')->insertGetId([
                        'incident_reports_id' => $id,
                        'user_id' => $request->user()->id,
                        'file_path' => $path,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $saved[] = [
                        'id' => $docId,
                        'file_path' => $path,
                        'url' => asset('storage/' . $path),
                    ];
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Dokumentasi berhasil diunggah',
                'data' => $saved,
            ], 201);
        } catch (\Throwable $e) {
            foreach ($saved as $file) {
                Storage::disk('public')->delete($file['file_path']);
            }

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengunggah dokumentasi',
            ], 500);
        }
    }

    public function storePenanganan(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status_id' => 'required|exists:incident_statuses,id',
            'date' => 'required|date',
            'action' => 'required|string|max:150',
            'desc' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data penanganan tidak valid',
                'errors' => $validator->errors(),
            ], 422);
        }

        $reportExists = DB::table('incident_reports')
            ->where('id', $id)
            ->exists();

        if (!$reportExists) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan tidak ditemukan',
            ], 404);
        }

        DB::transaction(function () use ($request, $id) {
            DB::table('handling_histories')->insert([
                'incident_reports_id' => $id,
                'user_id' => $request->user()->id,
                'status_id' => $request->status_id,
                'date' => $request->date,
                'action' => $request->action,
                'desc' => $request->desc,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('incident_reports')
                ->where('id', $id)
                ->update([
                    'status_id' => $request->status_id,
                    'updated_at' => now(),
                ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Riwayat penanganan berhasil disimpan',
        ], 201);
    }
}
