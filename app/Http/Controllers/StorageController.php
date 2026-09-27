<?php

namespace App\Http\Controllers;

use App\Models\Storage;
use Illuminate\Http\Request;
use App\Http\Controllers\Logistic\SourceController;
use App\Http\Controllers\StorageController;

class StorageController extends Controller
{
    // Menampilkan halaman tabel data Gudang
    public function index()
    {
        $storages = Storage::latest()->get();
        return view('admin.logistic.masterdata.storage.index', compact('storages'));
    }

    // Menampilkan form tambah data
    public function create()
    {
        return view('admin.logistic.masterdata.storage.create');
    }

    // Memproses penyimpanan data baru
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            // Hanya huruf, angka, dan spasi
            'name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z0-9\s]+$/'],
            // Mengizinkan huruf, angka, spasi, titik, koma, dan strip untuk alamat
            'location' => ['nullable', 'string', 'max:255', 'regex:/^[a-zA-Z0-9\s\,\.\-]+$/'],
        ], [
            'name.required' => 'Nama Gudang wajib diisi.',
            'name.regex' => 'Nama Gudang hanya boleh berisi huruf dan angka (tanpa simbol).',
            'location.regex' => 'Lokasi hanya boleh berisi huruf, angka, spasi, titik, koma, dan strip.'
        ]);

        Storage::create($validatedData);

        return redirect()->route('storages.index')->with('success', 'Data gudang berhasil ditambahkan!');
    }

    // Menampilkan form edit data
    public function edit(Storage $storage)
    {
        return view('admin.logistic.masterdata.storage.edit', compact('storage'));
    }

    // Memproses perubahan data
    public function update(Request $request, Storage $storage)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z0-9\s]+$/'],
            'location' => ['nullable', 'string', 'max:255', 'regex:/^[a-zA-Z0-9\s\,\.\-]+$/'],
        ], [
            'name.required' => 'Nama Gudang wajib diisi.',
            'name.regex' => 'Nama Gudang hanya boleh berisi huruf dan angka (tanpa simbol).',
            'location.regex' => 'Lokasi hanya boleh berisi huruf, angka, spasi, titik, koma, dan strip.'
        ]);

        $storage->update($validatedData);

        return redirect()->route('storages.index')->with('success', 'Data gudang berhasil diperbarui!');
    }

    // Memproses penghapusan data
    public function destroy(Storage $storage)
    {
        $storage->delete();
        return redirect()->route('storages.index')->with('success', 'Data gudang berhasil dihapus!');
    }
}