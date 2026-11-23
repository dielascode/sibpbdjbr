<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class PrabencanaController extends Controller
{
    public function masterData()
    {
        return response()->json([
            'success' => true,
            'message' => 'Master data Prabencana berhasil diambil.',
            'data' => [
                'subdistricts' => DB::table('sub_districts')
                    ->select('id', 'name')->orderBy('name')->get(),
                'villages' => DB::table('villages')
                    ->select('id', 'subdistrict_id', 'name')->orderBy('name')->get(),
                'spab_institutions' => [
                    ['value' => 'dispendikprov', 'label' => 'Dinas Pendidikan Provinsi'],
                    ['value' => 'kemenag', 'label' => 'Kementerian Agama'],
                    ['value' => 'dispendikkab', 'label' => 'Dinas Pendidikan Kabupaten'],
                ],
                'spab_education_levels' => ['SD', 'SMP', 'SMA', 'SMK', 'MI', 'MTS', 'MA', 'MAK'],
            ],
        ]);
    }
    public function spabIndex(Request $request)
    {
        $query = DB::table('spabs as s')
            ->leftJoin('sub_districts as sd', 'sd.id', '=', 's.subdistrict_id')
            ->leftJoin('villages as v', 'v.id', '=', 's.village_id')
            ->select('s.*', 'sd.name as subdistrict_name', 'v.name as village_name');

        if ($request->filled('subdistrict_id')) $query->where('s.subdistrict_id', $request->subdistrict_id);
        if ($request->filled('village_id')) $query->where('s.village_id', $request->village_id);
        if ($request->filled('status')) $query->where('s.status', $request->status);
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('s.name', 'like', "%{$search}%")
                    ->orWhere('s.address', 'like', "%{$search}%");
            });
        }

        $rows = $query->orderByDesc('s.tanggal_pelaksanaan')->orderByDesc('s.id')
            ->paginate(max(1, min($request->integer('per_page', 15), 100)));
        $rows->getCollection()->transform(fn($row) => $this->formatSpab($row));

        return $this->success('Daftar SPAB berhasil diambil.', $rows);
    }

    public function spabShow($id)
    {
        $row = DB::table('spabs as s')
            ->leftJoin('sub_districts as sd', 'sd.id', '=', 's.subdistrict_id')
            ->leftJoin('villages as v', 'v.id', '=', 's.village_id')
            ->select('s.*', 'sd.name as subdistrict_name', 'v.name as village_name')
            ->where('s.id', $id)->first();

        if (!$row) return $this->notFound('Data SPAB tidak ditemukan.');
        return $this->success('Detail SPAB berhasil diambil.', $this->formatSpab($row));
    }

    public function spabStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'subdistrict_id' => 'required|integer|exists:sub_districts,id',
            'village_id' => [
                'required',
                'integer',
                Rule::exists('villages', 'id')->where(fn($q) => $q->where('subdistrict_id', $request->subdistrict_id)),
            ],
            'name' => 'required|string|max:200',
            'address' => 'required|string|max:500',
            'desc' => 'required|string',
            'youtube_url' => 'nullable|url|max:2048',
            'institution' => ['required', Rule::in(['dispendikprov', 'kemenag', 'dispendikkab'])],
            'level_education' => ['required', Rule::in(['SD', 'SMP', 'SMA', 'SMK', 'MI', 'MTS', 'MA', 'MAK'])],
            'status' => 'required|string|max:30',
            'tanggal_pelaksanaan' => 'nullable|date',
            'jumlah_siswa' => 'nullable|integer|min:0',
            'jumlah_guru' => 'nullable|integer|min:0',
            'jumlah_tenaga_kependidikan' => 'nullable|integer|min:0',
            'dokumen_spab' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
        ]);
        if ($validator->fails()) return $this->validationError($validator);

        $data = $this->spabPayload($request);
        if ($request->hasFile('dokumen_spab')) {
            $data['dokumen_spab'] = $request->file('dokumen_spab')->store('prabencana/spab', 'public');
        }
        $data['created_at'] = now();
        $data['updated_at'] = now();
        $id = DB::table('spabs')->insertGetId($data);

        return $this->success('Data SPAB berhasil ditambahkan.', $this->spabRecord($id), 201);
    }

    public function spabUpdate(Request $request, $id)
    {
        $old = DB::table('spabs')->where('id', $id)->first();
        if (!$old) return $this->notFound('Data SPAB tidak ditemukan.');

        $validator = Validator::make($request->all(), [
            'subdistrict_id' => 'sometimes|required|integer|exists:sub_districts,id',
            'village_id' => 'sometimes|required|integer|exists:villages,id',
            'name' => 'sometimes|required|string|max:200',
            'address' => 'sometimes|required|string|max:500',
            'desc' => 'sometimes|required|string',
            'youtube_url' => 'nullable|url|max:2048',
            'institution' => ['sometimes', 'required', Rule::in(['dispendikprov', 'kemenag', 'dispendikkab'])],
            'level_education' => ['sometimes', 'required', Rule::in(['SD', 'SMP', 'SMA', 'SMK', 'MI', 'MTS', 'MA', 'MAK'])],
            'status' => 'sometimes|required|string|max:30',
            'tanggal_pelaksanaan' => 'nullable|date',
            'jumlah_siswa' => 'sometimes|integer|min:0',
            'jumlah_guru' => 'sometimes|integer|min:0',
            'jumlah_tenaga_kependidikan' => 'sometimes|integer|min:0',
            'dokumen_spab' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
        ]);
        if ($validator->fails()) return $this->validationError($validator);

        $data = $this->spabPayload($request, true);
        if ($request->hasFile('dokumen_spab')) {
            $data['dokumen_spab'] = $request->file('dokumen_spab')->store('prabencana/spab', 'public');
        }
        $data['updated_at'] = now();
        DB::table('spabs')->where('id', $id)->update($data);
        if (isset($data['dokumen_spab']) && $old->dokumen_spab) Storage::disk('public')->delete($old->dokumen_spab);

        return $this->success('Data SPAB berhasil diperbarui.', $this->spabRecord($id));
    }

    public function spabDestroy($id)
    {
        $row = DB::table('spabs')->where('id', $id)->first();
        if (!$row) return $this->notFound('Data SPAB tidak ditemukan.');
        DB::table('spabs')->where('id', $id)->delete();
        if ($row->dokumen_spab) Storage::disk('public')->delete($row->dokumen_spab);
        return $this->success('Data SPAB berhasil dihapus.');
    }

    public function kencanaIndex(Request $request)
    {
        $query = DB::table('kencanas as k')
            ->leftJoin('sub_districts as sd', 'sd.id', '=', 'k.subdistrict_id')
            ->select('k.*', 'sd.name as subdistrict_name');
        if ($request->filled('subdistrict_id')) $query->where('k.subdistrict_id', $request->subdistrict_id);
        if ($request->filled('status')) $query->where('k.status', $request->status);
        if ($request->filled('search')) $query->where('k.activity_name', 'like', '%' . $request->search . '%');
        $rows = $query->orderByDesc('k.id')->paginate(max(1, min($request->integer('per_page', 15), 100)));
        return $this->success('Daftar Kencana berhasil diambil.', $rows);
    }

    public function kencanaShow($id)
    {
        $row = DB::table('kencanas as k')->leftJoin('sub_districts as sd', 'sd.id', '=', 'k.subdistrict_id')
            ->select('k.*', 'sd.name as subdistrict_name')->where('k.id', $id)->first();
        return $row ? $this->success('Detail Kencana berhasil diambil.', $row) : $this->notFound('Data Kencana tidak ditemukan.');
    }

    public function kencanaStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'subdistrict_id' => 'required|integer|exists:sub_districts,id',
            'activity_name' => 'required|string|max:200',
            'desc' => 'required|string',
            'status' => 'required|string|max:30',
        ]);
        if ($validator->fails()) return $this->validationError($validator);
        $now = now();
        $id = DB::table('kencanas')->insertGetId([
            'subdistrict_id' => $request->subdistrict_id,
            'activity_name' => $request->activity_name,
            'desc' => $request->desc,
            'status' => $request->status,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        return $this->success('Data Kencana berhasil ditambahkan.', $this->kencanaRecord($id), 201);
    }

    public function kencanaUpdate(Request $request, $id)
    {
        if (!DB::table('kencanas')->where('id', $id)->exists()) return $this->notFound('Data Kencana tidak ditemukan.');
        $validator = Validator::make($request->all(), [
            'subdistrict_id' => 'sometimes|required|integer|exists:sub_districts,id',
            'activity_name' => 'sometimes|required|string|max:200',
            'desc' => 'sometimes|required|string',
            'status' => 'sometimes|required|string|max:30',
        ]);
        if ($validator->fails()) return $this->validationError($validator);
        $data = $request->only(['subdistrict_id', 'activity_name', 'desc', 'status']);
        $data['updated_at'] = now();
        DB::table('kencanas')->where('id', $id)->update($data);
        return $this->success('Data Kencana berhasil diperbarui.', $this->kencanaRecord($id));
    }

    public function kencanaDestroy($id)
    {
        if (!DB::table('kencanas')->where('id', $id)->exists()) return $this->notFound('Data Kencana tidak ditemukan.');
        DB::table('kencanas')->where('id', $id)->delete();
        return $this->success('Data Kencana berhasil dihapus.');
    }

    public function destanaIndex(Request $request)
    {
        $query = DB::table('destanas as d')
            ->join('villages as v', 'v.id', '=', 'd.village_id')
            ->leftJoin('sub_districts as sd', 'sd.id', '=', 'v.subdistrict_id')
            ->select('d.*', 'v.name as village_name', 'v.subdistrict_id', 'sd.name as subdistrict_name');
        if ($request->filled('village_id')) $query->where('d.village_id', $request->village_id);
        if ($request->filled('subdistrict_id')) $query->where('v.subdistrict_id', $request->subdistrict_id);
        if ($request->filled('search')) $query->where('d.leader_name', 'like', '%' . $request->search . '%');
        $rows = $query->orderByDesc('d.id')->paginate(max(1, min($request->integer('per_page', 15), 100)));
        $rows->getCollection()->transform(fn($row) => $this->formatFile($row, 'file_sk'));
        return $this->success('Daftar Destana berhasil diambil.', $rows);
    }

    public function destanaShow($id)
    {
        $row = DB::table('destanas as d')->join('villages as v', 'v.id', '=', 'd.village_id')
            ->leftJoin('sub_districts as sd', 'sd.id', '=', 'v.subdistrict_id')
            ->select('d.*', 'v.name as village_name', 'v.subdistrict_id', 'sd.name as subdistrict_name')
            ->where('d.id', $id)->first();
        if (!$row) return $this->notFound('Data Destana tidak ditemukan.');
        return $this->success('Detail Destana berhasil diambil.', $this->formatFile($row, 'file_sk'));
    }

    public function destanaStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'village_id' => 'required|integer|exists:villages,id',
            'leader_name' => 'required|string|max:150',
            'phone_number' => 'required|string|max:20',
            'file_sk' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
        ]);
        if ($validator->fails()) return $this->validationError($validator);
        $data = $request->only(['village_id', 'leader_name', 'phone_number']);
        if ($request->hasFile('file_sk')) $data['file_sk'] = $request->file('file_sk')->store('prabencana/destana', 'public');
        $data['created_at'] = now();
        $data['updated_at'] = now();
        $id = DB::table('destanas')->insertGetId($data);
        return $this->success('Data Destana berhasil ditambahkan.', $this->destanaRecord($id), 201);
    }

    public function destanaUpdate(Request $request, $id)
    {
        $old = DB::table('destanas')->where('id', $id)->first();
        if (!$old) return $this->notFound('Data Destana tidak ditemukan.');
        $validator = Validator::make($request->all(), [
            'village_id' => 'sometimes|required|integer|exists:villages,id',
            'leader_name' => 'sometimes|required|string|max:150',
            'phone_number' => 'sometimes|required|string|max:20',
            'file_sk' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
        ]);
        if ($validator->fails()) return $this->validationError($validator);
        $data = $request->only(['village_id', 'leader_name', 'phone_number']);
        if ($request->hasFile('file_sk')) $data['file_sk'] = $request->file('file_sk')->store('prabencana/destana', 'public');
        $data['updated_at'] = now();
        DB::table('destanas')->where('id', $id)->update($data);
        if (isset($data['file_sk']) && $old->file_sk) Storage::disk('public')->delete($old->file_sk);
        return $this->success('Data Destana berhasil diperbarui.', $this->destanaRecord($id));
    }

    public function destanaDestroy($id)
    {
        $row = DB::table('destanas')->where('id', $id)->first();
        if (!$row) return $this->notFound('Data Destana tidak ditemukan.');
        DB::table('destanas')->where('id', $id)->delete();
        if ($row->file_sk) Storage::disk('public')->delete($row->file_sk);
        return $this->success('Data Destana berhasil dihapus.');
    }

    public function pestanaIndex(Request $request)
    {
        $query = DB::table('pestanas as p')
            ->leftJoin('sub_districts as sd', 'sd.id', '=', 'p.subdistrict_id')
            ->leftJoin('villages as v', 'v.id', '=', 'p.village_id')
            ->select('p.*', 'sd.name as subdistrict_name', 'v.name as village_name');
        if ($request->filled('subdistrict_id')) $query->where('p.subdistrict_id', $request->subdistrict_id);
        if ($request->filled('village_id')) $query->where('p.village_id', $request->village_id);
        if ($request->filled('status')) $query->where('p.status', $request->status);
        if ($request->filled('search')) $query->where('p.name', 'like', '%' . $request->search . '%');
        $rows = $query->orderByDesc('p.id')->paginate(max(1, min($request->integer('per_page', 15), 100)));
        return $this->success('Daftar Pestana berhasil diambil.', $rows);
    }

    public function pestanaShow($id)
    {
        $row = DB::table('pestanas as p')->leftJoin('sub_districts as sd', 'sd.id', '=', 'p.subdistrict_id')
            ->leftJoin('villages as v', 'v.id', '=', 'p.village_id')
            ->select('p.*', 'sd.name as subdistrict_name', 'v.name as village_name')
            ->where('p.id', $id)->first();
        return $row ? $this->success('Detail Pestana berhasil diambil.', $row) : $this->notFound('Data Pestana tidak ditemukan.');
    }

    public function pestanaStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'subdistrict_id' => 'required|integer|exists:sub_districts,id',
            'village_id' => [
                'required',
                'integer',
                Rule::exists('villages', 'id')->where(fn($q) => $q->where('subdistrict_id', $request->subdistrict_id)),
            ],
            'name' => 'required|string|max:150',
            'address' => 'required|string|max:500',
            'contact' => 'required|string|max:20',
            'description' => 'required|string',
            'status' => 'required|string|max:30',
        ]);
        if ($validator->fails()) return $this->validationError($validator);
        $now = now();
        $id = DB::table('pestanas')->insertGetId([
            'subdistrict_id' => $request->subdistrict_id,
            'village_id' => $request->village_id,
            'name' => $request->name,
            'address' => $request->address,
            'contact' => $request->contact,
            'description' => $request->description,
            'status' => $request->status,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        return $this->success('Data Pestana berhasil ditambahkan.', $this->pestanaRecord($id), 201);
    }

    public function pestanaUpdate(Request $request, $id)
    {
        if (!DB::table('pestanas')->where('id', $id)->exists()) return $this->notFound('Data Pestana tidak ditemukan.');
        $validator = Validator::make($request->all(), [
            'subdistrict_id' => 'sometimes|required|integer|exists:sub_districts,id',
            'village_id' => 'sometimes|required|integer|exists:villages,id',
            'name' => 'sometimes|required|string|max:150',
            'address' => 'sometimes|required|string|max:500',
            'contact' => 'sometimes|required|string|max:20',
            'description' => 'sometimes|required|string',
            'status' => 'sometimes|required|string|max:30',
        ]);
        if ($validator->fails()) return $this->validationError($validator);
        $data = $request->only(['subdistrict_id', 'village_id', 'name', 'address', 'contact', 'description', 'status']);
        $data['updated_at'] = now();
        DB::table('pestanas')->where('id', $id)->update($data);
        return $this->success('Data Pestana berhasil diperbarui.', $this->pestanaRecord($id));
    }

    public function pestanaDestroy($id)
    {
        if (!DB::table('pestanas')->where('id', $id)->exists()) return $this->notFound('Data Pestana tidak ditemukan.');
        DB::table('pestanas')->where('id', $id)->delete();
        return $this->success('Data Pestana berhasil dihapus.');
    }

    private function spabPayload(Request $request, bool $partial = false): array
    {
        $fields = [
            'subdistrict_id',
            'village_id',
            'name',
            'address',
            'desc',
            'youtube_url',
            'institution',
            'level_education',
            'status',
            'tanggal_pelaksanaan',
            'jumlah_siswa',
            'jumlah_guru',
            'jumlah_tenaga_kependidikan'
        ];
        $data = $request->only($fields);
        if (!$partial) {
            $data['jumlah_siswa'] = $data['jumlah_siswa'] ?? 0;
            $data['jumlah_guru'] = $data['jumlah_guru'] ?? 0;
            $data['jumlah_tenaga_kependidikan'] = $data['jumlah_tenaga_kependidikan'] ?? 0;
        }
        return $data;
    }

    private function spabRecord($id)
    {
        $row = DB::table('spabs as s')->leftJoin('sub_districts as sd', 'sd.id', '=', 's.subdistrict_id')
            ->leftJoin('villages as v', 'v.id', '=', 's.village_id')
            ->select('s.*', 'sd.name as subdistrict_name', 'v.name as village_name')
            ->where('s.id', $id)->first();
        return $row ? $this->formatSpab($row) : null;
    }

    private function formatSpab($row)
    {
        $row->jumlah_peserta = (int) $row->jumlah_siswa + (int) $row->jumlah_guru + (int) $row->jumlah_tenaga_kependidikan;
        $row->dokumen_spab_url = $row->dokumen_spab ? asset('storage/' . $row->dokumen_spab) : null;
        return $row;
    }

    private function kencanaRecord($id)
    {
        return DB::table('kencanas as k')->leftJoin('sub_districts as sd', 'sd.id', '=', 'k.subdistrict_id')
            ->select('k.*', 'sd.name as subdistrict_name')->where('k.id', $id)->first();
    }

    private function destanaRecord($id)
    {
        $row = DB::table('destanas as d')->join('villages as v', 'v.id', '=', 'd.village_id')
            ->leftJoin('sub_districts as sd', 'sd.id', '=', 'v.subdistrict_id')
            ->select('d.*', 'v.name as village_name', 'v.subdistrict_id', 'sd.name as subdistrict_name')
            ->where('d.id', $id)->first();
        return $row ? $this->formatFile($row, 'file_sk') : null;
    }

    private function pestanaRecord($id)
    {
        return DB::table('pestanas as p')->leftJoin('sub_districts as sd', 'sd.id', '=', 'p.subdistrict_id')
            ->leftJoin('villages as v', 'v.id', '=', 'p.village_id')
            ->select('p.*', 'sd.name as subdistrict_name', 'v.name as village_name')
            ->where('p.id', $id)->first();
    }

    private function formatFile($row, string $field)
    {
        $row->{$field . '_url'} = $row->{$field} ? asset('storage/' . $row->{$field}) : null;
        return $row;
    }

    private function success(string $message, $data = null, int $status = 200)
    {
        return response()->json(['success' => true, 'message' => $message, 'data' => $data], $status);
    }

    private function notFound(string $message)
    {
        return response()->json(['success' => false, 'message' => $message], 404);
    }

    private function validationError($validator)
    {
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal.',
            'errors' => $validator->errors(),
        ], 422);
    }
}
