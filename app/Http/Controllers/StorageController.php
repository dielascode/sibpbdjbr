<?php

namespace App\Http\Controllers;

use App\Models\Storage;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StorageController extends Controller
{
    public function index(Request $request)
    {
        $storages = Storage::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim((string) $request->search);
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('position', 'like', "%{$search}%")
                        ->orWhere('desc', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        Storage::attachUsageCounts($storages);

        return view('admin.logistic.masterdata.storage.index', compact('storages'));
    }

    public function create()
    {
        return view('admin.logistic.masterdata.storage.create');
    }

    public function store(Request $request)
    {
        $validatedData = $this->validateStorage($request);

        Storage::create($validatedData);

        $lastPage = max(1, (int) ceil(Storage::count() / 10));

        return redirect()
            ->route('storages.index', $lastPage > 1 ? ['page' => $lastPage] : [])
            ->with('success', 'Data gudang dan rak berhasil ditambahkan!');
    }

    public function edit(Storage $storage)
    {
        return view('admin.logistic.masterdata.storage.edit', compact('storage'));
    }

    public function update(Request $request, Storage $storage)
    {
        $validatedData = $this->validateStorage($request, $storage->id);

        $storage->update($validatedData);

        return redirect()
            ->route('storages.index')
            ->with('success', 'Data gudang dan rak berhasil diperbarui!');
    }

    public function destroy(Storage $storage)
    {
        // Lapisan 1: Cek pemakaian gudang/rak di seluruh tabel stok & logistik
        $usageCount = $storage->getTotalUsageCount();

        if ($usageCount > 0) {
            return redirect()
                ->route('storages.index')
                ->with('locked_delete', [
                    'name' => $storage->display_label,
                    'count' => $usageCount,
                ]);
        }

        // Lapisan 2: Penanganan aman jika terjadi foreign key constraint violation (MySQL 1451)
        try {
            $storage->delete();

            return redirect()
                ->route('storages.index')
                ->with('success', 'Data gudang berhasil dihapus!');
        } catch (QueryException $e) {
            if (($e->errorInfo[1] ?? null) === 1451) {
                return redirect()
                    ->route('storages.index')
                    ->with('locked_delete', [
                        'name' => $storage->display_label,
                        'count' => 1,
                    ]);
            }

            throw $e;
        }
    }

    /**
     * Validasi input form gudang dan posisi rak.
     */
    private function validateStorage(Request $request, ?int $storageId = null): array
    {
        $uniquePositionRule = Rule::unique('storages', 'position')->where(function ($query) use ($request) {
            return $query->where('name', $request->name);
        });

        if ($storageId !== null) {
            $uniquePositionRule->ignore($storageId);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:25', 'regex:/^[a-zA-Z0-9\s]+$/'],
            'position' => [
                'nullable',
                'string',
                'max:25',
                'regex:/^(?!.*\d{2})[a-zA-Z0-9\s\,\.\-]+$/',
                $uniquePositionRule,
            ],
            'desc' => ['nullable', 'string', 'max:100', 'regex:/^[a-zA-Z0-9\s\,\.\-]+$/'],
        ], [
            'name.required' => 'Nama Gudang wajib diisi.',
            'name.regex' => 'Nama Gudang hanya boleh berisi huruf dan angka.',
            'name.max' => 'Nama Gudang maksimal 25 karakter.',
            'position.regex' => 'Posisi Rak hanya boleh menggunakan maksimal 1 digit angka berderet (contoh: Rak 5).',
            'position.max' => 'Posisi Rak maksimal 25 karakter.',
            'position.unique' => 'Nomor rak ini sudah terdaftar di gudang tersebut. Silakan gunakan nomor rak lain.',
            'desc.regex' => 'Keterangan hanya boleh berisi huruf, angka, spasi, titik, koma, dan strip.',
            'desc.max' => 'Keterangan maksimal 100 karakter.',
        ]);
    }
}
