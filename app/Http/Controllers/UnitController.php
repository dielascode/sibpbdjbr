<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Database\QueryException;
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
     * Tampilkan daftar satuan beserta total pemakaiannya di seluruh modul logistik.
     */
    public function index(Request $request)
    {
        $units = Unit::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . trim((string) $request->search) . '%');
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        Unit::attachUsageCounts($units);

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

        $lastPage = max(1, (int) ceil(Unit::count() / 10));

        return redirect()
            ->route('units.index', $lastPage > 1 ? ['page' => $lastPage] : [])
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
     * Hapus satuan dengan proteksi relasi lintas tabel logistik.
     */
    public function destroy(Unit $unit)
    {
        // Lapisan 1: Cek pemakaian satuan di seluruh tabel logistik
        $usageCount = $unit->getTotalUsageCount();

        if ($usageCount > 0) {
            return redirect()
                ->route('units.index')
                ->with('locked_delete', [
                    'name' => $unit->name,
                    'count' => $usageCount,
                ]);
        }

        // Lapisan 2: Penanganan aman jika terjadi foreign key constraint violation (MySQL 1451)
        try {
            $unit->delete();

            return redirect()
                ->route('units.index')
                ->with('success', 'Satuan berhasil dihapus.');
        } catch (QueryException $e) {
            if (($e->errorInfo[1] ?? null) === 1451) {
                return redirect()
                    ->route('units.index')
                    ->with('locked_delete', [
                        'name' => $unit->name,
                        'count' => 1,
                    ]);
            }

            throw $e;
        }
    }

    /**
     * Validasi input form satuan barang.
     */
    private function validateUnit(Request $request, ?int $unitId = null): array
    {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:20',
                Rule::in(self::ALLOWED_UNITS),
                'unique:units,name,' . $unitId,
            ],
        ], [
            'name.required' => 'Nama satuan wajib diisi.',
            'name.max' => 'Nama satuan maksimal 20 karakter.',
            'name.in' => 'Satuan yang dimasukkan tidak sesuai dengan satuan barang logistik BPBD yang tersedia.',
            'name.unique' => 'Satuan tersebut sudah tersedia.',
        ]);
    }
}
