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
        $kencanas = Kencana::with(['subdistrict'])->get();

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
        // Validasi input disesuaikan dengan kolom di tabel kencanas
        $request->validate([
            'subdistrict_id' => 'required|exists:sub_districts,id', // Pastikan nama tabel relasinya sub_districts
            'activity_name'  => 'required|string|max:255',
            'desc'           => 'nullable|string',
            'status'         => 'required|string',
        ]);

        Kencana::create([
            'subdistrict_id' => $request->subdistrict_id,
             'activity_name'  => $request->activity_name,
            'desc'           => $request->desc,
            'status'         => $request->status,
        ]);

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
        $request->validate([
            'subdistrict_id' => 'required|exists:sub_districts,id',
            'activity_name'  => 'required|string|max:255',
            'desc'           => 'nullable|string',
            'status'         => 'required|string',
        ]);

        $kencana = Kencana::findOrFail($id);

        $kencana->update([
            'subdistrict_id' => $request->subdistrict_id,
            'activity_name'  => $request->activity_name,
            'desc'           => $request->desc,
            'status'         => $request->status,
        ]);

        return redirect()
            ->route('kencana.index')
            ->with('success', 'Data Kencana berhasil diperbarui.');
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