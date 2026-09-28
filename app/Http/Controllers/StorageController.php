<?php

namespace App\Http\Controllers;

use App\Models\Storage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
            'name' => ['required', 'string', 'max:25', 'regex:/^[a-zA-Z0-9\s]+$/'],
            'position' => [
                'nullable', 
                'string', 
                'max:25', 
                'regex:/^(?!.*\d{2})[a-zA-Z0-9\s\,\.\-]+$/',
                Rule::unique('storages', 'position')->where(function ($query) use ($request) {
                    return $query->where('name', $request->name);
                })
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
            'desc.max' => 'Keterangan maksimal 100 karakter.'
        ]);

        Storage::create($validatedData);

        return redirect()->route('storages.index')->with('success', 'Data gudang dan rak berhasil ditambahkan!');
    }

    public function edit(Storage $storage)
    {
        return view('admin.logistic.masterdata.storage.edit', compact('storage'));
    }

    public function update(Request $request, Storage $storage)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:25', 'regex:/^[a-zA-Z0-9\s]+$/'],
            'position' => [
                'nullable', 
                'string', 
                'max:25', 
                'regex:/^(?!.*\d{2})[a-zA-Z0-9\s\,\.\-]+$/',
                Rule::unique('storages', 'position')->where(function ($query) use ($request) {
                    return $query->where('name', $request->name);
                })->ignore($storage->id)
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
            'desc.max' => 'Keterangan maksimal 100 karakter.'
        ]);

        $storage->update($validatedData);

        return redirect()->route('storages.index')->with('success', 'Data gudang dan rak berhasil diperbarui!');
    }

    public function destroy(Storage $storage)
    {
        $storage->delete();
        return redirect()->route('storages.index')->with('success', 'Data gudang berhasil dihapus!');
    }
}