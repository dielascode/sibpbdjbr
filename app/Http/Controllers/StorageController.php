<?php

namespace App\Http\Controllers;

use App\Models\Storage;
use Illuminate\Http\Request;

class StorageController extends Controller
{
    public function index()
    {
        $storages = Storage::latest()->get();
        return view('admin.logistic.masterdata.storage.index', compact('storages'));
    }

    public function create()
    {
        return view('admin.logistic.masterdata.storage.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            // Aturan 'unique' dicabut, sehingga nama gudang boleh sama
            'name' => ['required', 'string', 'max:50', 'regex:/^[a-zA-Z0-9\s]+$/'],
            'position' => ['nullable', 'string', 'max:50', 'regex:/^(?!.*\d{2})[a-zA-Z0-9\s\,\.\-]+$/'],
            'desc' => ['nullable', 'string', 'max:100', 'regex:/^[a-zA-Z0-9\s\,\.\-]+$/'],
        ], [
            'name.required' => 'Nama Gudang wajib diisi.',
            'name.regex' => 'Nama Gudang hanya boleh berisi huruf dan angka.',
            'name.max' => 'Nama Gudang maksimal 50 karakter.',
            'position.regex' => 'Posisi hanya boleh menggunakan maksimal 1 digit angka (contoh: Lantai 5). Tidak boleh puluhan/ratusan.',
            'position.max' => 'Posisi maksimal 50 karakter.',
            'desc.regex' => 'Keterangan hanya boleh berisi huruf, angka, spasi, titik, koma, dan strip.',
            'desc.max' => 'Keterangan maksimal 100 karakter.'
        ]);

        Storage::create($validatedData);

        return redirect()->route('storages.index')->with('success', 'Data gudang berhasil ditambahkan!');
    }

    public function edit(Storage $storage)
    {
        return view('admin.logistic.masterdata.storage.edit', compact('storage'));
    }

    public function update(Request $request, Storage $storage)
    {
        $validatedData = $request->validate([
            // Aturan 'unique' juga dicabut untuk proses update
            'name' => ['required', 'string', 'max:50', 'regex:/^[a-zA-Z0-9\s]+$/'],
            'position' => ['nullable', 'string', 'max:50', 'regex:/^(?!.*\d{2})[a-zA-Z0-9\s\,\.\-]+$/'],
            'desc' => ['nullable', 'string', 'max:100', 'regex:/^[a-zA-Z0-9\s\,\.\-]+$/'],
        ], [
            'name.required' => 'Nama Gudang wajib diisi.',
            'name.regex' => 'Nama Gudang hanya boleh berisi huruf dan angka.',
            'name.max' => 'Nama Gudang maksimal 50 karakter.',
            'position.regex' => 'Posisi hanya boleh menggunakan maksimal 1 digit angka (contoh: Lantai 5). Tidak boleh puluhan/ratusan.',
            'position.max' => 'Posisi maksimal 50 karakter.',
            'desc.regex' => 'Keterangan hanya boleh berisi huruf, angka, spasi, titik, koma, dan strip.',
            'desc.max' => 'Keterangan maksimal 100 karakter.'
        ]);

        $storage->update($validatedData);

        return redirect()->route('storages.index')->with('success', 'Data gudang berhasil diperbarui!');
    }

    public function destroy(Storage $storage)
    {
        $storage->delete();
        return redirect()->route('storages.index')->with('success', 'Data gudang berhasil dihapus!');
    }
}