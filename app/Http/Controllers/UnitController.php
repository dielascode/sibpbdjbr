<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    /**
     * Tampilkan daftar satuan.
     */
    public function index(Request $request)
    {
        $units = Unit::when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%');
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.logistic.masterdata.unit.index', compact('units'));
    }

    /**
     * Tampilkan form tambah satuan.
     */
    public function create()
    {
        return view('admin.logistic.masterdata.unit.create');
    }

    /**
     * Simpan satuan baru.
     */
    public function store(Request $request)
    {
        $validated = $this->validateUnit($request);

        Unit::create($validated);

        return redirect()
            ->route('units.index')
            ->with('success', 'Satuan berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit satuan.
     */
    public function edit(Unit $unit)
    {
        return view('admin.logistic.masterdata.unit.edit', compact('unit'));
    }

    /**
     * Update data satuan.
     */
    public function update(Request $request, Unit $unit)
    {
        $validated = $this->validateUnit($request, $unit->id);

        $unit->update($validated);

        return redirect()
            ->route('units.index')
            ->with('success', 'Satuan berhasil diperbarui.');
    }

    /**
     * Hapus satuan.
     */
    public function destroy(Unit $unit)
    {
        $unit->delete();

        return redirect()
            ->route('units.index')
            ->with('success', 'Satuan berhasil dihapus.');
    }

    /**
     * Validasi input form satuan.
     */
    private function validateUnit(Request $request, $unitId = null)
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:50', 'regex:/^[\pL\pN\s]+$/u', 'unique:units,name,' . $unitId],
        ], [
            'name.regex' => 'Nama satuan hanya boleh berisi huruf, angka, dan spasi (tanpa simbol).',
        ]);
    }
}