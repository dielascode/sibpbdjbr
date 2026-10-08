<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UnitController extends Controller
{
    /**
     * Daftar satuan barang yang diperbolehkan
     * untuk kebutuhan makanan dan bantuan/logistik BPBD.
     */
    private const ALLOWED_UNITS = [
        'Kg',
        'Gram',
        'Liter',
        'Ml',
        'Karung',
        'Sak',
        'Dus',
        'Karton',
        'Box',
        'Paket',
        'Bungkus',
        'Sachet',
        'Botol',
        'Kaleng',
        'Pack',
        'Pcs',
        'Buah',
        'Unit',
        'Set',
        'Pasang',
    ];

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
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:20',
                Rule::in(self::ALLOWED_UNITS),
                'unique:units,name',
            ],
        ], [
            'name.required' => 'Nama satuan wajib diisi.',
            'name.max' => 'Nama satuan maksimal 20 karakter.',
            'name.in' => 'Satuan yang dimasukkan tidak sesuai dengan satuan barang logistik BPBD yang tersedia.',
            'name.unique' => 'Satuan tersebut sudah tersedia.',
        ]);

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
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:20',
                Rule::in(self::ALLOWED_UNITS),
                'unique:units,name,' . $unit->id,
            ],
        ], [
            'name.required' => 'Nama satuan wajib diisi.',
            'name.max' => 'Nama satuan maksimal 20 karakter.',
            'name.in' => 'Satuan yang dimasukkan tidak sesuai dengan satuan barang logistik BPBD yang tersedia.',
            'name.unique' => 'Satuan tersebut sudah tersedia.',
        ]);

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
}