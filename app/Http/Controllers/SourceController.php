<?php

namespace App\Http\Controllers;

use App\Models\Source;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class SourceController extends Controller
{
    public function index(Request $request)
    {
        $query = Source::query()->orderBy('id');

        if ($search = trim((string) $request->query('search'))) {
            $query->where('name', 'like', "%{$search}%");
        }

        $sources = Source::attachUsageCounts($query->get());

        return view('admin.logistic.masterdata.sources_item.index', compact('sources'));
    }

    public function create()
    {
        return view('admin.logistic.masterdata.sources_item.create');
    }

    public function store(Request $request)
    {
        // 1. Validasi: Wajib diisi, maksimal 100 karakter, anti simbol, dan tidak boleh duplikat
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:100', 'regex:/^[a-zA-Z0-9\s]+$/', 'unique:sources,name'],
        ], [
            'name.required' => 'Nama sumber barang wajib diisi.',
            'name.unique' => 'Sumber barang ini sudah terdaftar. Hindari duplikasi data.',
            'name.regex' => 'Sumber barang hanya boleh berisi huruf dan angka (tanpa simbol).',
            'name.max' => 'Nama sumber maksimal 100 karakter.',
        ]);

        // 2. Transformasi: Memaksa teks menjadi Huruf Kapital semua (Uppercase)
        $validatedData['name'] = strtoupper(trim($validatedData['name']));

        Source::create($validatedData);

        return redirect()
            ->route('sources.index')
            ->with('success', 'Data sumber barang berhasil ditambahkan!');
    }

    public function edit(Source $source)
    {
        return view('admin.logistic.masterdata.sources_item.edit', compact('source'));
    }

    public function update(Request $request, Source $source)
    {
        // 1. Validasi untuk update dengan pengecualian ID yang sedang diedit
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:100', 'regex:/^[a-zA-Z0-9\s]+$/', 'unique:sources,name,' . $source->id],
        ], [
            'name.required' => 'Nama sumber barang wajib diisi.',
            'name.unique' => 'Sumber barang ini sudah terdaftar. Hindari duplikasi data.',
            'name.regex' => 'Sumber barang hanya boleh berisi huruf dan angka (tanpa simbol).',
            'name.max' => 'Nama sumber maksimal 100 karakter.',
        ]);

        // 2. Transformasi: Memaksa teks menjadi Huruf Kapital semua (Uppercase)
        $validatedData['name'] = strtoupper(trim($validatedData['name']));

        $source->update($validatedData);

        return redirect()
            ->route('sources.index')
            ->with('success', 'Data sumber barang berhasil diperbarui!');
    }

    public function destroy(Source $source)
    {
        // Lapisan 1: Cek apakah sumber barang sudah dipakai di transaksi/data logistik
        $usageCount = $source->getLogisticUsageCount();

        if ($usageCount > 0) {
            return redirect()
                ->route('sources.index')
                ->with('locked_delete', [
                    'name' => $source->name,
                    'count' => $usageCount,
                ]);
        }

        // Lapisan 2: Failsafe jika terjadi foreign key constraint violation (MySQL 1451)
        try {
            $source->delete();

            return redirect()
                ->route('sources.index')
                ->with('success', 'Data sumber barang berhasil dihapus!');
        } catch (QueryException $e) {
            if (($e->errorInfo[1] ?? null) === 1451) {
                return redirect()
                    ->route('sources.index')
                    ->with('locked_delete', [
                        'name' => $source->name,
                        'count' => 1,
                    ]);
            }

            throw $e;
        }
    }
}
