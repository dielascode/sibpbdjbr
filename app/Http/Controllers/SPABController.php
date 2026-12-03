<?php

namespace App\Http\Controllers;

use App\Models\Spab;
use App\Models\SubDistrict;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SPABController extends Controller
{
    /**
     * Menampilkan daftar SPAB.
     */
    public function index()
    {
        $spabs = Spab::with(['subdistrict', 'village'])->get();

        return view('admin.prabencana.spab.index', compact('spabs'));
    }

    /**
     * Menampilkan form tambah SPAB.
     */
    public function create()
    {
        $subdistricts = SubDistrict::all();
        $villages = Village::all();

        return view('admin.prabencana.spab.create', compact(
            'subdistricts',
            'villages'
        ));
    }

    /**
     * Menyimpan data SPAB baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:200',
                'regex:/^(?=.*\pL)(?!.*(.)\1{2,})[\pL\pN\s.,\'()&\-\/]+$/u',
            ],

            'subdistrict_id' => [
                'required',
                'exists:sub_districts,id',
            ],

            'village_id' => [
                'required',
                'exists:villages,id',
            ],

            'institution' => [
                'nullable',
                'required_without:instansi_pengaung',
                'in:dispendikprov,kemenag,dispendikkab',
            ],

            'level_education' => [
                'nullable',
                'required_without:satuan_pendidikan',
                'in:SD,SMP,SMA,SMK,MI,MTS,MA,MAK',
            ],

            'instansi_pengaung' => [
                'nullable',
                'required_without:institution',
                'in:Kementrian Pendidikan dan Kebudayaan (Kemendikdasmen),Kementrian Agama (Kemenag),Kementrian Sosial (Kemensos)',
            ],

            'satuan_pendidikan' => [
                'nullable',
                'required_without:level_education',
                'in:Taman Kanak-kanak (TK),Sekolah Dasar (SD),Sekolah Menengah Pertama (SMP),Sekolah Menengah Atas (SMA),Sekolah Menengah Kejuruan (SMK),Raudhatul Athfal (RA),Madrasah Ibtidaiyah (MI),Madrasah Tsanawiyah (MTs),Madrasah Aliyah (MA),Madrasah Aliyah Ketrampilan (MAK),Sekolah Rakyat (SD Rakyat),Sekolah Rakyat (SMP Rakyat),Sekolah Rakyat (SMA Rakyat)',
            ],

            'status' => [
                'required',
                'in:Tangguh,Tanggap,Tangkas',
            ],

            'address' => [
                'required',
                'string',
                'min:10',
                'max:500',
                'regex:/^(?=.*\pL)(?!.*(.)\1{2,})[\pL\pN\s.,\'()\-\/]+$/u',
            ],

            'desc' => [
                'required',
                'string',
                'min:10',
                'max:1000',
                'regex:/^(?=.*\pL)(?!.*(.)\1{2,})[\pL\pN\s.,\'()\-\/]+$/u',
            ],
            'youtube_url' => [
                'nullable',
                'string',
                'url',
                'regex:/^https?:\/\/(www\.)?(youtube\.com\/(watch\?v=[a-zA-Z0-9_-]{11}(&[a-zA-Z0-9_=&%-]*)?|embed\/[a-zA-Z0-9_-]{11}|shorts\/[a-zA-Z0-9_-]{11}|live\/[a-zA-Z0-9_-]{11})|youtu\.be\/[a-zA-Z0-9_-]{11})([?&][a-zA-Z0-9_=&%-]*)?$/i',
            ],
            'tanggal_pelaksanaan' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:'.today()->toDateString(),
            ],
            // Jumlah siswa
            'jumlah_siswa' => [
                'required',
                'integer',
                'min:0',
                'max:10000',
            ],

            // Jumlah guru
            'jumlah_guru' => [
                'required',
                'integer',
                'min:0',
                'max:1000',
            ],

            // Jumlah tenaga kependidikan
            'jumlah_tenaga_kependidikan' => [
                'required',
                'integer',
                'min:0',
                'max:1000',
            ],
            'dokumen_spab' => [
                'nullable',
                'file',
                'mimes:pdf',
                'max:10240',
            ],
        ], [
            'name.required' => 'Nama SPAB wajib diisi.',
            'name.min' => 'Nama SPAB minimal 3 karakter.',
            'name.max' => 'Nama SPAB maksimal 200 karakter.',
            'name.regex' => 'Nama SPAB harus mengandung huruf dan tidak boleh memiliki karakter yang sama secara berulang 3 kali atau lebih.',

            'subdistrict_id.required' => 'Kecamatan wajib dipilih.',
            'subdistrict_id.exists' => 'Kecamatan yang dipilih tidak valid.',

            'village_id.required' => 'Desa/Kelurahan wajib dipilih.',
            'village_id.exists' => 'Desa/Kelurahan yang dipilih tidak valid.',

            'institution.required' => 'Instansi wajib dipilih.',
            'institution.in' => 'Instansi yang dipilih tidak valid.',
            'institution.required_without' => 'Instansi wajib dipilih.',
            'instansi_pengaung.required_without' => 'Kementerian/Lembaga wajib dipilih.',
            'instansi_pengaung.in' => 'Kementerian/Lembaga yang dipilih tidak valid.',

            'level_education.required' => 'Jenjang pendidikan wajib dipilih.',
            'level_education.in' => 'Jenjang pendidikan tidak valid.',
            'level_education.required_without' => 'Jenjang pendidikan wajib dipilih.',
            'satuan_pendidikan.required_without' => 'Bentuk satuan pendidikan wajib dipilih.',
            'satuan_pendidikan.in' => 'Bentuk satuan pendidikan yang dipilih tidak valid.',

            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status hanya boleh Tangguh, Tanggap, atau Tangkas.',

            'address.required' => 'Alamat wajib diisi.',
            'address.min' => 'Alamat minimal 10 karakter.',
            'address.max' => 'Alamat maksimal 500 karakter.',
            'address.regex' => 'Alamat harus mengandung huruf dan tidak boleh memiliki karakter yang sama secara berulang 3 kali atau lebih.',

            'desc.required' => 'Deskripsi wajib diisi.',
            'desc.min' => 'Deskripsi minimal 10 karakter.',
            'desc.max' => 'Deskripsi maksimal 1000 karakter.',
            'desc.regex' => 'Deskripsi harus mengandung huruf dan tidak boleh memiliki karakter yang sama secara berulang 3 kali atau lebih.',

            'youtube_url.string' => 'Link video YouTube harus berupa teks yang valid.',
            'youtube_url.url' => 'Link video yang dimasukkan bukan URL yang valid.',
            'youtube_url.regex' => 'Masukkan link video YouTube yang benar.',

            'tanggal_pelaksanaan.required' => 'Tanggal pelaksanaan SPAB wajib diisi.',
            'tanggal_pelaksanaan.date_format' => 'Format tanggal pelaksanaan tidak valid.',
            'tanggal_pelaksanaan.after_or_equal' => 'Tanggal pelaksanaan tidak boleh sebelum hari ini.',

            'jumlah_siswa.required' => 'Jumlah siswa wajib diisi.',

            'jumlah_siswa.integer' => 'Jumlah siswa harus berupa bilangan bulat tanpa huruf atau desimal.',

            'jumlah_siswa.min' => 'Jumlah siswa tidak boleh kurang dari 0.',

            'jumlah_siswa.max' => 'Jumlah siswa tidak boleh melebihi 10000 orang.',

            'jumlah_guru.required' => 'Jumlah guru wajib diisi.',

            'jumlah_guru.integer' => 'Jumlah guru harus berupa bilangan bulat tanpa huruf atau desimal.',

            'jumlah_guru.min' => 'Jumlah guru tidak boleh kurang dari 0.',

            'jumlah_guru.max' => 'Jumlah guru tidak boleh melebihi 1000 orang.',

            'jumlah_tenaga_kependidikan.required' => 'Jumlah tenaga kependidikan wajib diisi.',

            'jumlah_tenaga_kependidikan.integer' => 'Jumlah tenaga kependidikan harus berupa bilangan bulat tanpa huruf atau desimal.',

            'jumlah_tenaga_kependidikan.min' => 'Jumlah tenaga kependidikan tidak boleh kurang dari 0.',

            'jumlah_tenaga_kependidikan.max' => 'Jumlah tenaga kependidikan tidak boleh melebihi 1000 orang.',

            'dokumen_spab.file' => 'Dokumen SPAB harus berupa file.',
            'dokumen_spab.mimes' => 'Dokumen SPAB hanya boleh menggunakan format PDF.',
            'dokumen_spab.max' => 'Ukuran dokumen SPAB maksimal 10 MB.',
        ]);

        if (isset($validated['satuan_pendidikan'])) {
            $validated['level_education'] = match ($validated['satuan_pendidikan']) {
                'Taman Kanak-kanak (TK)', 'Sekolah Dasar (SD)', 'Sekolah Rakyat (SD Rakyat)' => 'SD',
                'Sekolah Menengah Pertama (SMP)', 'Sekolah Rakyat (SMP Rakyat)' => 'SMP',
                'Sekolah Menengah Atas (SMA)', 'Sekolah Rakyat (SMA Rakyat)' => 'SMA',
                'Sekolah Menengah Kejuruan (SMK)' => 'SMK',
                'Raudhatul Athfal (RA)', 'Madrasah Ibtidaiyah (MI)' => 'MI',
                'Madrasah Tsanawiyah (MTs)' => 'MTS',
                'Madrasah Aliyah (MA)' => 'MA',
                'Madrasah Aliyah Ketrampilan (MAK)' => 'MAK',
            };
        }

        if (isset($validated['instansi_pengaung'])) {
            $validated['institution'] = match ($validated['instansi_pengaung']) {
                'Kementrian Agama (Kemenag)' => 'kemenag',
                'Kementrian Pendidikan dan Kebudayaan (Kemendikdasmen)',
                'Kementrian Sosial (Kemensos)' => in_array($validated['level_education'], ['SD', 'SMP'], true)
                    ? 'dispendikkab'
                    : 'dispendikprov',
            };
        }

        unset($validated['satuan_pendidikan'], $validated['instansi_pengaung']);

        /*
        |--------------------------------------------------------------------------
        | CEK DATA DUPLIKAT
        |--------------------------------------------------------------------------
        */

        $duplicate = Spab::where('name', $validated['name'])
            ->where('subdistrict_id', $validated['subdistrict_id'])
            ->where('village_id', $validated['village_id'])
            ->where('institution', $validated['institution'])
            ->where('level_education', $validated['level_education'])
            ->where('status', $validated['status'])
            ->where('address', $validated['address'])
            ->exists();

        if ($duplicate) {
            return back()
                ->withInput()
                ->withErrors([
                    'name' => 'Data SPAB tersebut sudah terdaftar. Silakan periksa kembali karena data yang sama tidak boleh dimasukkan dua kali.',
                ]);
        }

        if ($request->hasFile('dokumen_spab')) {
            $validated['dokumen_spab'] = $request
                ->file('dokumen_spab')
                ->store('dokumen-spab', 'public');
        } else {
            $validated['dokumen_spab'] = null;
        }

        /*
        |--------------------------------------------------------------------------
        | SIMPAN DATA
        |--------------------------------------------------------------------------
        */

        Spab::create($validated);

        return redirect()
            ->route('spab.index')
            ->with('success', 'Data SPAB berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail SPAB.
     */
    public function show(Spab $spab)
    {
        $spab->load(['subdistrict', 'village']);

        return view('admin.prabencana.spab.index', compact('spab'));
    }

    /**
     * Menampilkan form edit SPAB.
     */
    public function edit(Spab $spab)
    {
        $subdistricts = SubDistrict::all();
        $villages = Village::all();

        return view(
            'admin.prabencana.spab.edit',
            compact('spab', 'subdistricts', 'villages')
        );
    }

    /**
     * Update data SPAB.
     */
    public function update(Request $request, Spab $spab)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:200',
                'regex:/^(?=.*\pL)(?!.*(.)\1{2,})[\pL\pN\s.,\'()&\-\/]+$/u',
            ],

            'subdistrict_id' => [
                'required',
                'exists:sub_districts,id',
            ],

            'village_id' => [
                'required',
                'exists:villages,id',
            ],

            'institution' => [
                'nullable',
                'required_without:instansi_pengaung',
                'in:dispendikprov,kemenag,dispendikkab',
            ],

            'level_education' => [
                'nullable',
                'required_without:satuan_pendidikan',
                'in:SD,SMP,SMA,SMK,MI,MTS,MA,MAK',
            ],

            'instansi_pengaung' => [
                'nullable',
                'required_without:institution',
                'in:Kementrian Pendidikan dan Kebudayaan (Kemendikdasmen),Kementrian Agama (Kemenag),Kementrian Sosial (Kemensos)',
            ],

            'satuan_pendidikan' => [
                'nullable',
                'required_without:level_education',
                'in:Taman Kanak-kanak (TK),Sekolah Dasar (SD),Sekolah Menengah Pertama (SMP),Sekolah Menengah Atas (SMA),Sekolah Menengah Kejuruan (SMK),Raudhatul Athfal (RA),Madrasah Ibtidaiyah (MI),Madrasah Tsanawiyah (MTs),Madrasah Aliyah (MA),Madrasah Aliyah Ketrampilan (MAK),Sekolah Rakyat (SD Rakyat),Sekolah Rakyat (SMP Rakyat),Sekolah Rakyat (SMA Rakyat)',
            ],

            'status' => [
                'required',
                'in:Tangguh,Tanggap,Tangkas',
            ],

            'address' => [
                'sometimes',
                'required',
                'string',
                'min:10',
                'max:500',
                'regex:/^(?=.*\pL)(?!.*(.)\1{2,})[\pL\pN\s.,\'()\-\/]+$/u',
            ],

            'desc' => [
                'required',
                'string',
                'min:10',
                'max:1000',
                'regex:/^(?=.*\pL)(?!.*(.)\1{2,})[\pL\pN\s.,\'()\-\/]+$/u',
            ],
            'youtube_url' => [
                'nullable',
                'string',
                'url',
                'regex:/^https?:\/\/(www\.)?(youtube\.com\/(watch\?v=[a-zA-Z0-9_-]{11}(&[a-zA-Z0-9_=&%-]*)?|embed\/[a-zA-Z0-9_-]{11}|shorts\/[a-zA-Z0-9_-]{11}|live\/[a-zA-Z0-9_-]{11})|youtu\.be\/[a-zA-Z0-9_-]{11})([?&][a-zA-Z0-9_=&%-]*)?$/i',
            ],
            'tanggal_pelaksanaan' => [
                'required',
                'date_format:Y-m-d',
                ...($request->input('tanggal_pelaksanaan') === $spab->tanggal_pelaksanaan
                    ? []
                    : ['after_or_equal:'.today()->toDateString()]),
            ],

            // Jumlah siswa
            'jumlah_siswa' => [
                'required',
                'integer',
                'min:0',
                'max:10000',
            ],

            // Jumlah guru
            'jumlah_guru' => [
                'required',
                'integer',
                'min:0',
                'max:1000',
            ],

            // Jumlah tenaga kependidikan
            'jumlah_tenaga_kependidikan' => [
                'required',
                'integer',
                'min:0',
                'max:1000',
            ],
            'dokumen_spab' => [
                'nullable',
                'file',
                'mimes:pdf',
                'max:10240',
            ],

        ], [
            'name.required' => 'Nama SPAB wajib diisi.',
            'name.min' => 'Nama SPAB minimal 3 karakter.',
            'name.regex' => 'Nama SPAB harus mengandung huruf dan tidak boleh memiliki karakter yang sama secara berulang 3 kali atau lebih.',

            'subdistrict_id.required' => 'Kecamatan wajib dipilih.',
            'subdistrict_id.exists' => 'Kecamatan tidak valid.',

            'village_id.required' => 'Desa/Kelurahan wajib dipilih.',
            'village_id.exists' => 'Desa/Kelurahan tidak valid.',

            'institution.required' => 'Instansi wajib dipilih.',
            'institution.in' => 'Instansi tidak valid.',
            'institution.required_without' => 'Instansi wajib dipilih.',
            'instansi_pengaung.required_without' => 'Kementerian/Lembaga wajib dipilih.',
            'instansi_pengaung.in' => 'Kementerian/Lembaga tidak valid.',

            'level_education.required' => 'Jenjang pendidikan wajib dipilih.',
            'level_education.in' => 'Jenjang pendidikan tidak valid.',
            'level_education.required_without' => 'Jenjang pendidikan wajib dipilih.',
            'satuan_pendidikan.required_without' => 'Bentuk satuan pendidikan wajib dipilih.',
            'satuan_pendidikan.in' => 'Bentuk satuan pendidikan tidak valid.',

            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status hanya boleh Tangguh, Tanggap, atau Tangkas.',

            'address.required' => 'Alamat wajib diisi.',
            'address.min' => 'Alamat minimal 10 karakter.',
            'address.regex' => 'Alamat harus mengandung huruf dan tidak boleh memiliki karakter yang sama secara berulang 3 kali atau lebih.',

            'desc.required' => 'Deskripsi wajib diisi.',
            'desc.min' => 'Deskripsi minimal 10 karakter.',
            'desc.regex' => 'Deskripsi harus mengandung huruf dan tidak boleh memiliki karakter yang sama secara berulang 3 kali atau lebih.',

            'youtube_url.string' => 'Link video YouTube harus berupa teks yang valid.',
            'youtube_url.url' => 'Link video yang dimasukkan bukan URL yang valid.',
            'youtube_url.regex' => 'Masukkan link video YouTube yang benar.',

            'tanggal_pelaksanaan.required' => 'Tanggal pelaksanaan SPAB wajib diisi.',
            'tanggal_pelaksanaan.date_format' => 'Format tanggal pelaksanaan tidak valid.',
            'tanggal_pelaksanaan.after_or_equal' => 'Tanggal pelaksanaan tidak boleh sebelum hari ini.',

            'jumlah_siswa.required' => 'Jumlah siswa wajib diisi.',

            'jumlah_siswa.integer' => 'Jumlah siswa harus berupa bilangan bulat tanpa huruf atau desimal.',

            'jumlah_siswa.min' => 'Jumlah siswa tidak boleh kurang dari 0.',

            'jumlah_siswa.max' => 'Jumlah siswa tidak boleh melebihi 10000 orang.',

            'jumlah_guru.required' => 'Jumlah guru wajib diisi.',

            'jumlah_guru.integer' => 'Jumlah guru harus berupa bilangan bulat tanpa huruf atau desimal.',

            'jumlah_guru.min' => 'Jumlah guru tidak boleh kurang dari 0.',

            'jumlah_guru.max' => 'Jumlah guru tidak boleh melebihi 1000 orang.',

            'jumlah_tenaga_kependidikan.required' => 'Jumlah tenaga kependidikan wajib diisi.',

            'jumlah_tenaga_kependidikan.integer' => 'Jumlah tenaga kependidikan harus berupa bilangan bulat tanpa huruf atau desimal.',

            'jumlah_tenaga_kependidikan.min' => 'Jumlah tenaga kependidikan tidak boleh kurang dari 0.',

            'jumlah_tenaga_kependidikan.max' => 'Jumlah tenaga kependidikan tidak boleh melebihi 1000 orang.',

            'dokumen_spab.file' => 'Dokumen SPAB harus berupa file.',
            'dokumen_spab.mimes' => 'Dokumen SPAB hanya boleh menggunakan format PDF.',
            'dokumen_spab.max' => 'Ukuran dokumen SPAB maksimal 10 MB.',
        ]);

        if (isset($validated['satuan_pendidikan'])) {
            $validated['level_education'] = match ($validated['satuan_pendidikan']) {
                'Taman Kanak-kanak (TK)', 'Sekolah Dasar (SD)', 'Sekolah Rakyat (SD Rakyat)' => 'SD',
                'Sekolah Menengah Pertama (SMP)', 'Sekolah Rakyat (SMP Rakyat)' => 'SMP',
                'Sekolah Menengah Atas (SMA)', 'Sekolah Rakyat (SMA Rakyat)' => 'SMA',
                'Sekolah Menengah Kejuruan (SMK)' => 'SMK',
                'Raudhatul Athfal (RA)', 'Madrasah Ibtidaiyah (MI)' => 'MI',
                'Madrasah Tsanawiyah (MTs)' => 'MTS',
                'Madrasah Aliyah (MA)' => 'MA',
                'Madrasah Aliyah Ketrampilan (MAK)' => 'MAK',
            };
        }

        if (isset($validated['instansi_pengaung'])) {
            $validated['institution'] = match ($validated['instansi_pengaung']) {
                'Kementrian Agama (Kemenag)' => 'kemenag',
                'Kementrian Pendidikan dan Kebudayaan (Kemendikdasmen)',
                'Kementrian Sosial (Kemensos)' => in_array($validated['level_education'], ['SD', 'SMP'], true)
                    ? 'dispendikkab'
                    : 'dispendikprov',
            };
        }

        unset($validated['satuan_pendidikan'], $validated['instansi_pengaung']);
        $validated['address'] = $validated['address'] ?? $spab->address;

        /*
        |--------------------------------------------------------------------------
        | CEK DUPLIKAT SAAT EDIT
        |--------------------------------------------------------------------------
        */

        $duplicate = Spab::where('id', '!=', $spab->id)
            ->where('name', $validated['name'])
            ->where('subdistrict_id', $validated['subdistrict_id'])
            ->where('village_id', $validated['village_id'])
            ->where('institution', $validated['institution'])
            ->where('level_education', $validated['level_education'])
            ->where('status', $validated['status'])
            ->where('address', $validated['address'])
            ->exists();

        if ($duplicate) {
            return back()
                ->withInput()
                ->withErrors([
                    'name' => 'Data SPAB tersebut sudah terdaftar. Data yang sama tidak dapat digunakan.',
                ]);
        }
        if ($request->hasFile('dokumen_spab')) {
            // Hapus dokumen lama jika ada.
            if ($spab->dokumen_spab) {
                Storage::disk('public')->delete($spab->dokumen_spab);
            }

            // Simpan dokumen baru.
            $validated['dokumen_spab'] = $request
                ->file('dokumen_spab')
                ->store('dokumen-spab', 'public');
        } else {
            // Jangan menghapus dokumen lama jika tidak upload file baru.
            unset($validated['dokumen_spab']);
        }

        $spab->update($validated);

        return redirect()
            ->route('spab.index')
            ->with('success', 'Data SPAB berhasil diperbarui!');
    }

    /**
     * Menampilkan dokumen PDF SPAB secara aman.
     */
    public function document(Spab $spab): BinaryFileResponse
    {
        abort_if(blank($spab->dokumen_spab), 404);

        $path = ltrim(preg_replace('#^(?:public/|storage/)#', '', (string) $spab->dokumen_spab), '/');

        foreach (['public', 'local'] as $diskName) {
            $disk = Storage::disk($diskName);
            if ($disk->exists($path)) {
                return response()->file($disk->path($path), [
                    'Content-Disposition' => 'inline; filename="'.basename($path).'"',
                ]);
            }
        }

        abort(404);
    }

    /**
     * Menghapus SPAB.
     */
    public function destroy(Spab $spab)
    {
        $spab->delete();

        return redirect()
            ->route('spab.index')
            ->with('success', 'Data SPAB berhasil dihapus!');
    }
}
