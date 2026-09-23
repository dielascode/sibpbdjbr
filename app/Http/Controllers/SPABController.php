<?php

namespace App\Http\Controllers;

use App\Models\Spab;
use App\Models\SubDistrict;
use App\Models\Village;
use Illuminate\Http\Request;

class SpabController extends Controller
{
    /**
     * Tampilkan daftar data SPAB.
     */
    public function index()
    {
        $spabs = Spab::with(['subdistrict', 'village'])->latest()->paginate(10);
        return view('admin.prabencana.spab.index', compact('spabs'));
    }

    /**
     * Tampilkan form untuk membuat SPAB baru.
     */
    public function create()
    {
        $subdistricts = SubDistrict::all();
        $villages = Village::all();

        return view('admin.prabencana.spab.create', compact('subdistricts', 'villages'));
    }

    /**
     * Simpan data SPAB baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:200',
            'sub_district_id'  => 'required|exists:sub_districts,id',
            'village_id'      => 'required|exists:villages,id',
            'institution'     => 'required|in:dispendikprov,kemenag,dispendikkab',
            'level_education' => 'required|in:SD,SMP,SMA,SMK,MI,MTS,MA,MAK',
            'status'          => 'required|string|max:30',
            'address'         => 'required|string|max:500',
            'desc'            => 'required|string',
        ]);

        Spab::create($validated);

        return redirect()->route('spab.index')
            ->with('success', 'Data SPAB berhasil ditambahkan!');
    }

    /**
     * Tampilkan detail SPAB (jika diperlukan).
     */
    public function show(Spab $spab)
    {
        return view('spab.show', compact('spab'));
    }

    /**
     * Tampilkan form untuk mengedit SPAB.
     */
    public function edit(Spab $spab)
    {
        $subdistricts = SubDistrict::all();
        $villages = Village::all();

        return view('admin.prabencana.spab.edit', compact('spab', 'subdistricts', 'villages'));
    }

    /**
     * Update data SPAB di database.
     */
    public function update(Request $request, Spab $spab)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:200',
            'sub_district_id' => 'required|exists:sub_districts,id',
            'village_id'      => 'required|exists:villages,id',
            'institution'     => 'required|in:dispendikprov,kemenag,dispendikkab',
            'level_education' => 'required|in:SD,SMP,SMA,SMK,MI,MTS,MA,MAK',
            'status'          => 'required|string|max:30',
            'address'         => 'required|string|max:500',
            'desc'            => 'required|string',
        ]);

        $spab->update($validated);

        return redirect()->route('admin.prabencana.spab.index')
            ->with('success', 'Data SPAB berhasil diperbarui!');
    }

    /**
     * Hapus data SPAB dari database.
     */
    public function destroy(Spab $spab)
    {
        $spab->delete();

        return redirect()->route('admin.prabencana.spab.index')
            ->with('success', 'Data SPAB berhasil dihapus!');
    }
}