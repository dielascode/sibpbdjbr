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

                'validation_statuses' => [
                    [
                        'value' => 'pending',
                        'label' => 'Belum Tervalidasi'
                    ],
                    [
                        'value' => 'approved',
                        'label' => 'Tervalidasi'
                    ],
                    [
                        'value' => 'rejected',
                        'label' => 'Ditolak'
                    ],
                ],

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
            ->leftJoin('users as u', 'u.id', '=', 'ir.user_id')
            ->leftJoin('users as validator', 'validator.id', '=', 'ir.validated_by')
            ->select(
                'ir.id',
                'ir.date',

                'ir.event_id',
                'ir.incident_id',
                'ir.spot_id',

                'ir.subdistrict_id',
                'ir.village_id',

                'ir.user_id',
                'u.name as reporter_name',

                'ir.validation_status',
                'ir.validation_note',
                'ir.validated_by',
                'validator.name as validator_name',
                'ir.validated_at',

                'ir.hamlet',
                'ir.street',
                'ir.rt',
                'ir.rw',

                'ir.latitude',
                'ir.longitude',
                'ir.desc',

                'e.name as event_name',
                'i.name as incident_name',
                's.name as spot_name',
                'sd.name as subdistrict_name',
                'v.name as village_name',

                DB::raw("
                CASE ir.validation_status
                    WHEN 'pending' THEN 'Belum Tervalidasi'
                    WHEN 'approved' THEN 'Tervalidasi'
                    WHEN 'rejected' THEN 'Ditolak'
                END AS status_name
            ")
            );

        // Filter kecamatan
        if ($request->filled('subdistrict_id')) {
            $query->where(
                'ir.subdistrict_id',
                $request->subdistrict_id
            );
        }

        // Filter status validasi
        if ($request->filled('validation_status')) {
            $query->where(
                'ir.validation_status',
                $request->validation_status
            );
        }

        // Filter tanggal
        if ($request->filled('date')) {
            $query->whereDate('ir.date', $request->date);
        }

        $perPage = max(
            1,
            min($request->integer('per_page', 15), 100)
        );

        $reports = $query
            ->orderByDesc('ir.date')
            ->orderByDesc('ir.id')
            ->paginate($perPage);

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
            ->leftJoin('users as u', 'u.id', '=', 'ir.user_id')
            ->leftJoin('users as validator', 'validator.id', '=', 'ir.validated_by')
            ->select(
                'ir.*',

                'e.name as event_name',
                'i.name as incident_name',
                's.name as spot_name',
                'sd.name as subdistrict_name',
                'v.name as village_name',

                'u.name as reporter_name',
                'validator.name as validator_name',

                DB::raw("
                CASE ir.validation_status
                    WHEN 'pending' THEN 'Belum Tervalidasi'
                    WHEN 'approved' THEN 'Tervalidasi'
                    WHEN 'rejected' THEN 'Ditolak'
                END AS status_name
            ")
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
            ->first();

        $report->population_impacts = DB::table('population_impacts')
            ->where('incident_reports_id', $id)
            ->first();

        $report->victims = DB::table('victims')
            ->where('incident_reports_id', $id)
            ->first();

        $report->infrastructure_impacts = DB::table('infrastructure_impacts as ii')
            ->leftJoin('infrastructures as inf', 'inf.id', '=', 'ii.infrastructures_id')
            ->select('ii.*', 'inf.name as infrastructure_name', 'inf.category')
            ->where('ii.incident_reports_id', $id)
            ->orderBy('ii.id')
            ->get();

        $report->other_impacts = DB::table('other_impacts')
            ->where('incident_reports_id', $id)
            ->orderBy('id')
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
            ->leftJoin('users as u', 'u.id', '=', 'hh.user_id')
            ->select('hh.*', 'u.name as user_name')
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

            'event_id' => 'required|integer|exists:type_of_events,id',
            'incident_id' => 'required|integer|exists:type_of_incidents,id',
            'spot_id' => 'required|integer|exists:type_of_spots,id',

            'subdistrict_id' => 'required|integer|exists:sub_districts,id',
            'village_id' => 'required|integer|exists:villages,id',

            'hamlet' => 'nullable|string|max:100',
            'street' => 'nullable|string|max:150',
            'rt' => 'nullable|string|max:3',
            'rw' => 'nullable|string|max:3',

            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',

            'desc' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data laporan tidak valid',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        // Validasi hubungan jenis kejadian dan jenis bencana
        $incidentIsValid = DB::table('type_of_incidents')
            ->where('id', $data['incident_id'])
            ->where('event_id', $data['event_id'])
            ->where('is_active', 1)
            ->exists();

        if (!$incidentIsValid) {
            return response()->json([
                'success' => false,
                'message' => 'Jenis bencana tidak sesuai dengan jenis kejadian',
            ], 422);
        }

        // Validasi hubungan jenis bencana dan lokasi
        $spotIsValid = DB::table('type_of_spots')
            ->where('id', $data['spot_id'])
            ->where('incident_id', $data['incident_id'])
            ->exists();

        if (!$spotIsValid) {
            return response()->json([
                'success' => false,
                'message' => 'Jenis lokasi tidak sesuai dengan jenis bencana',
            ], 422);
        }

        // Validasi hubungan kecamatan dan desa
        $villageIsValid = DB::table('villages')
            ->where('id', $data['village_id'])
            ->where('subdistrict_id', $data['subdistrict_id'])
            ->exists();

        if (!$villageIsValid) {
            return response()->json([
                'success' => false,
                'message' => 'Desa tidak sesuai dengan kecamatan',
            ], 422);
        }

        try {

            $reportId = DB::transaction(function () use ($data, $userId) {

                return DB::table('incident_reports')->insertGetId([

                    'date' => $data['date'],

                    'event_id' => $data['event_id'],
                    'incident_id' => $data['incident_id'],
                    'spot_id' => $data['spot_id'],

                    'subdistrict_id' => $data['subdistrict_id'],
                    'village_id' => $data['village_id'],

                    'user_id' => $userId,

                    // Status awal laporan
                    'validation_status' => 'pending',
                    'validation_note' => null,
                    'validated_by' => null,
                    'validated_at' => null,

                    'hamlet' => $data['hamlet'] ?? null,
                    'street' => $data['street'] ?? null,
                    'rt' => $data['rt'] ?? null,
                    'rw' => $data['rw'] ?? null,

                    'latitude' => $data['latitude'] ?? null,
                    'longitude' => $data['longitude'] ?? null,

                    'desc' => $data['desc'] ?? null,

                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Laporan berhasil dibuat dan menunggu validasi',
                'data' => [
                    'id' => $reportId,
                    'validation_status' => 'pending',
                    'status_name' => 'Belum Tervalidasi',
                ],
            ], 201);
        } catch (\Throwable $e) {

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat laporan',
                'error' => config('app.debug')
                    ? $e->getMessage()
                    : null,
            ], 500);
        }
    }

    // Memperbarui informasi utama kejadian
    public function update(Request $request, $id)
    {
        // Pastikan laporan tersedia
        $report = DB::table('incident_reports')
            ->where('id', $id)
            ->first();

        if (!$report) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan tidak ditemukan',
            ], 404);
        }

        // Validasi seluruh field informasi kejadian
        $validator = Validator::make($request->all(), [
            'date' => 'required|date',

            'event_id' => 'required|integer|exists:type_of_events,id',
            'incident_id' => 'required|integer|exists:type_of_incidents,id',
            'spot_id' => 'required|integer|exists:type_of_spots,id',

            'subdistrict_id' => 'required|integer|exists:sub_districts,id',
            'village_id' => 'required|integer|exists:villages,id',

            'hamlet' => 'nullable|string|max:100',
            'street' => 'nullable|string|max:150',
            'rt' => 'nullable|string|max:3',
            'rw' => 'nullable|string|max:3',

            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',

            'desc' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data laporan tidak valid',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        // Pastikan jenis bencana sesuai jenis kejadian
        $incidentIsValid = DB::table('type_of_incidents')
            ->where('id', $data['incident_id'])
            ->where('event_id', $data['event_id'])
            ->where('is_active', 1)
            ->exists();

        if (!$incidentIsValid) {
            return response()->json([
                'success' => false,
                'message' => 'Jenis bencana tidak sesuai dengan jenis kejadian',
            ], 422);
        }

        // Pastikan jenis lokasi sesuai jenis bencana
        $spotIsValid = DB::table('type_of_spots')
            ->where('id', $data['spot_id'])
            ->where('incident_id', $data['incident_id'])
            ->exists();

        if (!$spotIsValid) {
            return response()->json([
                'success' => false,
                'message' => 'Jenis lokasi tidak sesuai dengan jenis bencana',
            ], 422);
        }

        // Pastikan desa sesuai kecamatan
        $villageIsValid = DB::table('villages')
            ->where('id', $data['village_id'])
            ->where('subdistrict_id', $data['subdistrict_id'])
            ->exists();

        if (!$villageIsValid) {
            return response()->json([
                'success' => false,
                'message' => 'Desa tidak sesuai dengan kecamatan',
            ], 422);
        }

        try {
            DB::transaction(function () use ($id, $data) {
                DB::table('incident_reports')
                    ->where('id', $id)
                    ->update([
                        'date' => $data['date'],

                        'event_id' => $data['event_id'],
                        'incident_id' => $data['incident_id'],
                        'spot_id' => $data['spot_id'],

                        'subdistrict_id' => $data['subdistrict_id'],
                        'village_id' => $data['village_id'],

                        'hamlet' => $data['hamlet'] ?? null,
                        'street' => $data['street'] ?? null,
                        'rt' => $data['rt'] ?? null,
                        'rw' => $data['rw'] ?? null,

                        'latitude' => $data['latitude'] ?? null,
                        'longitude' => $data['longitude'] ?? null,

                        'desc' => $data['desc'] ?? null,

                        'updated_at' => now(),
                    ]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Informasi kejadian berhasil diperbarui',
                'data' => [
                    'id' => (int) $id,
                ],
            ]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui informasi kejadian',
                'error' => config('app.debug')
                    ? $e->getMessage()
                    : null,
            ], 500);
        }
    }


    private function laporanExists($id): bool
    {
        return DB::table('incident_reports')
            ->where('id', $id)
            ->exists();
    }

    private function laporanApproved($id): bool
    {
        return DB::table('incident_reports')
            ->where('id', $id)
            ->where('validation_status', 'approved')
            ->exists();
    }

    private function belumTervalidasi()
    {
        return response()->json([
            'success' => false,
            'message' => 'Laporan belum divalidasi kepala bidang, detail belum bisa diisi.',
        ], 403);
    }

    private function saveSingleImpact(string $table, $reportId, array $data): void
    {
        $exists = DB::table($table)
            ->where('incident_reports_id', $reportId)
            ->exists();

        $data['updated_at'] = now();

        if ($exists) {
            DB::table($table)
                ->where('incident_reports_id', $reportId)
                ->update($data);
        } else {
            $data['incident_reports_id'] = $reportId;
            $data['created_at'] = now();

            DB::table($table)->insert($data);
        }
    }
    public function saveDampakRumah(Request $request, $id)
    {
        if (!$this->laporanExists($id)) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan tidak ditemukan',
            ], 404);
        }

        if (!$this->laporanApproved($id)) {
            return $this->belumTervalidasi();
        }

        $validator = Validator::make($request->all(), [
            'light_damaged' => 'nullable|integer|min:0',
            'medium_damaged' => 'nullable|integer|min:0',
            'heavy_damaged' => 'nullable|integer|min:0',
            'desc' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data dampak rumah tidak valid',
                'errors' => $validator->errors(),
            ], 422);
        }

        $this->saveSingleImpact('house_impacts', $id, [
            'light_damaged' => $request->input('light_damaged', 0),
            'medium_damaged' => $request->input('medium_damaged', 0),
            'heavy_damaged' => $request->input('heavy_damaged', 0),
            'desc' => $request->desc,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Dampak rumah berhasil disimpan',
        ]);
    }
    public function saveDampakPenduduk(Request $request, $id)
    {
        if (!$this->laporanExists($id)) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan tidak ditemukan',
            ], 404);
        }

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

        $rules = [];
        foreach ($fields as $field) {
            $rules[$field] = 'nullable|integer|min:0';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data dampak penduduk tidak valid',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = [];
        foreach ($fields as $field) {
            $data[$field] = $request->input($field, 0);
        }

        $this->saveSingleImpact('population_impacts', $id, $data);

        return response()->json([
            'success' => true,
            'message' => 'Dampak penduduk berhasil disimpan',
        ]);
    }

    public function saveKorban(Request $request, $id)
    {
        if (!$this->laporanExists($id)) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'wound' => 'nullable|integer|min:0',
            'died' => 'nullable|integer|min:0',
            'missing' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data korban tidak valid',
                'errors' => $validator->errors(),
            ], 422);
        }

        $this->saveSingleImpact('victims', $id, [
            'wound' => $request->input('wound', 0),
            'died' => $request->input('died', 0),
            'missing' => $request->input('missing', 0),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data korban berhasil disimpan',
        ]);
    }

    public function storeDampakInfrastruktur(Request $request, $id)
    {
        if (!$this->laporanExists($id)) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'infrastructures_id' => 'required|exists:infrastructures,id',
            'qty' => 'nullable|integer|min:0',
            'wide' => 'nullable|numeric|min:0',
            'light_damaged' => 'nullable|integer|min:0',
            'medium_damaged' => 'nullable|integer|min:0',
            'heavy_damaged' => 'nullable|integer|min:0',
            'desc' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data dampak infrastruktur tidak valid',
                'errors' => $validator->errors(),
            ], 422);
        }

        $impactId = DB::table('infrastructure_impacts')->insertGetId([
            'incident_reports_id' => $id,
            'infrastructures_id' => $request->infrastructures_id,
            'qty' => $request->input('qty', 0),
            'wide' => $request->wide,
            'light_damaged' => $request->input('light_damaged', 0),
            'medium_damaged' => $request->input('medium_damaged', 0),
            'heavy_damaged' => $request->input('heavy_damaged', 0),
            'desc' => $request->desc,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Dampak infrastruktur berhasil ditambahkan',
            'data' => ['id' => $impactId],
        ], 201);
    }

    public function updateDampakInfrastruktur(Request $request, $id, $impactId)
    {
        if (!$this->laporanExists($id)) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan tidak ditemukan',
            ], 404);
        }

        $impact = DB::table('infrastructure_impacts')
            ->where('id', $impactId)
            ->where('incident_reports_id', $id)
            ->first();

        if (!$impact) {
            return response()->json([
                'success' => false,
                'message' => 'Data dampak infrastruktur tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'infrastructures_id' => 'sometimes|required|exists:infrastructures,id',
            'qty' => 'sometimes|nullable|integer|min:0',
            'wide' => 'sometimes|nullable|numeric|min:0',
            'light_damaged' => 'sometimes|integer|min:0',
            'medium_damaged' => 'sometimes|integer|min:0',
            'heavy_damaged' => 'sometimes|integer|min:0',
            'desc' => 'sometimes|nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data dampak infrastruktur tidak valid',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $data['updated_at'] = now();

        DB::table('infrastructure_impacts')
            ->where('id', $impactId)
            ->where('incident_reports_id', $id)
            ->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Dampak infrastruktur berhasil diperbarui',
        ]);
    }
    public function deleteDampakInfrastruktur($id, $impactId)
    {
        if (!$this->laporanExists($id)) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan tidak ditemukan',
            ], 404);
        }

        $deleted = DB::table('infrastructure_impacts')
            ->where('id', $impactId)
            ->where('incident_reports_id', $id)
            ->delete();

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Data dampak infrastruktur tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Dampak infrastruktur berhasil dihapus',
        ]);
    }

    public function storeDampakLainnya(Request $request, $id)
    {
        if (!$this->laporanExists($id)) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'unit' => 'required|string|max:30',
            'name' => 'required|string|max:100',
            'qty' => 'nullable|integer|min:0',
            'light_damaged' => 'nullable|integer|min:0',
            'medium_damaged' => 'nullable|integer|min:0',
            'heavy_damaged' => 'nullable|integer|min:0',
            'wide' => 'nullable|numeric|min:0',
            'desc' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data dampak lainnya tidak valid',
                'errors' => $validator->errors(),
            ], 422);
        }

        $impactId = DB::table('other_impacts')->insertGetId([
            'incident_reports_id' => $id,
            'unit' => $request->unit,
            'name' => $request->name,
            'qty' => $request->input('qty', 0),
            'light_damaged' => $request->input('light_damaged', 0),
            'medium_damaged' => $request->input('medium_damaged', 0),
            'heavy_damaged' => $request->input('heavy_damaged', 0),
            'wide' => $request->wide,
            'desc' => $request->desc,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Dampak lainnya berhasil ditambahkan',
            'data' => ['id' => $impactId],
        ], 201);
    }
    public function updateDampakLainnya(Request $request, $id, $impactId)
    {
        if (!$this->laporanExists($id)) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan tidak ditemukan',
            ], 404);
        }

        $impact = DB::table('other_impacts')
            ->where('id', $impactId)
            ->where('incident_reports_id', $id)
            ->first();

        if (!$impact) {
            return response()->json([
                'success' => false,
                'message' => 'Data dampak lainnya tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'unit' => 'sometimes|required|string|max:30',
            'name' => 'sometimes|required|string|max:100',
            'qty' => 'sometimes|nullable|integer|min:0',
            'light_damaged' => 'sometimes|integer|min:0',
            'medium_damaged' => 'sometimes|integer|min:0',
            'heavy_damaged' => 'sometimes|integer|min:0',
            'wide' => 'sometimes|nullable|numeric|min:0',
            'desc' => 'sometimes|nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data dampak lainnya tidak valid',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $data['updated_at'] = now();

        DB::table('other_impacts')
            ->where('id', $impactId)
            ->where('incident_reports_id', $id)
            ->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Dampak lainnya berhasil diperbarui',
        ]);
    }
    public function deleteDampakLainnya($id, $impactId)
    {
        if (!$this->laporanExists($id)) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan tidak ditemukan',
            ], 404);
        }

        $deleted = DB::table('other_impacts')
            ->where('id', $impactId)
            ->where('incident_reports_id', $id)
            ->delete();

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Data dampak lainnya tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Dampak lainnya berhasil dihapus',
        ]);
    }
    public function storeDokumentasi(Request $request, $id)
    {
        if (!$this->laporanExists($id)) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan tidak ditemukan',
            ], 404);
        }

        $userId = $request->user()?->id;

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'User belum terautentikasi',
            ], 401);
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

        $savedPaths = [];
        $savedDocuments = [];

        try {
            DB::transaction(function () use (
                $request,
                $id,
                $userId,
                &$savedPaths,
                &$savedDocuments
            ) {
                foreach ($request->file('files') as $file) {
                    $path = $file->store(
                        "pusdalop/laporan/{$id}",
                        'public'
                    );

                    if (!$path) {
                        throw new \RuntimeException('File gagal disimpan.');
                    }

                    $savedPaths[] = $path;

                    $docId = DB::table('incident_docs')->insertGetId([
                        'incident_reports_id' => $id,
                        'user_id' => $userId,
                        'file_path' => $path,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $savedDocuments[] = [
                        'id' => $docId,
                        'file_path' => $path,
                        'url' => asset('storage/' . $path),
                    ];
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Dokumentasi berhasil diunggah',
                'data' => $savedDocuments,
            ], 201);
        } catch (\Throwable $e) {
            foreach ($savedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengunggah dokumentasi',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
    public function storePenanganan(Request $request, $id)
    {
        if (!$this->laporanExists($id)) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan tidak ditemukan',
            ], 404);
        }

        $userId = $request->user()?->id;

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'User belum terautentikasi',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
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

        DB::table('handling_histories')->insert([
            'incident_reports_id' => $id,
            'user_id' => $userId,
            'date' => $request->date,
            'action' => $request->action,
            'desc' => $request->desc,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Riwayat penanganan berhasil disimpan',
        ], 201);
    }
}
