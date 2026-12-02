<?php

namespace App\Http\Controllers;

use App\Models\Kencana;
use App\Models\SubDistrict; // Asumsi model untuk tabel kecamatan adalah SubDistrict
use Illuminate\Http\Request;

class KencanaController extends Controller
{
    public function index()
    {
        // Menggunakan Eager Loading untuk memanggil data relasi kecamatan (subdistrict)
        // Pastikan di model Kencana sudah ada public function subdistrict()
        $kencanas = Kencana::with('subdistrict')->latest()->paginate(10);

        return view('admin.prabencana.kencana.index', compact('kencanas'));
    }

    public function create()
    {
        // Mengambil semua data kecamatan untuk ditampilkan di dropdown form tambah data
        $subdistricts = SubDistrict::all();

        return view('admin.prabencana.kencana.create', compact('subdistricts'));
    }

    public function store(Request $request)
    {
        $validatedData = $this->validateKencana($request);

        Kencana::create($validatedData);

        return redirect()
            ->route('kencana.index')
            ->with('success', 'Data Kencana berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kencana = Kencana::findOrFail($id);

        // Tetap mengambil data kecamatan untuk opsi dropdown saat edit
        $subdistricts = SubDistrict::all();

        return view('admin.prabencana.kencana.edit', compact('kencana', 'subdistricts'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $this->validateKencana($request);

        $kencana = Kencana::findOrFail($id);

        $kencana->update($validatedData);

        return redirect()
            ->route('kencana.index')
            ->with('success', 'Data Kencana berhasil diperbarui.');
    }

    private function validateKencana(Request $request): array
    {
        $validated = $request->validate([
            'subdistrict_id' => 'required|exists:sub_districts,id',
            'activity_name'  => ['required', 'string', 'max:100', 'regex:/^[a-zA-Z0-9\s\.\,\-]+$/'],
            'desc'           => ['nullable', 'string', 'max:255', 'regex:/^[a-zA-Z0-9\s\.\,\-]+$/'],
        ], [
            'subdistrict_id.required' => 'Kecamatan wajib dipilih.',
            'subdistrict_id.exists'   => 'Kecamatan yang dipilih tidak valid.',
            'activity_name.required'  => 'Nama kegiatan wajib diisi.',
            'activity_name.max'       => 'Nama kegiatan maksimal 100 karakter.',
            'activity_name.regex'     => 'Nama kegiatan hanya boleh berisi huruf, angka, spasi, titik, koma, dan strip.',
            'desc.max'                => 'Deskripsi maksimal 255 karakter.',
            'desc.regex'              => 'Deskripsi hanya boleh berisi huruf, angka, spasi, titik, koma, dan strip.',
        ]);

        $validated['desc'] = $validated['desc'] ?? '';

        return $validated;
    }

    public function destroy($id)
    {
        $kencana = Kencana::findOrFail($id);
        $kencana->delete();

        return redirect()
            ->route('kencana.index')
            ->with('success', 'Data Kencana berhasil dihapus.');
    }
}