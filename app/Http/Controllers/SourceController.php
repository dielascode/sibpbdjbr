<?php

namespace App\Http\Controllers;

use App\Models\Source;
use Illuminate\Http\Request;

class SourceController extends Controller
{
    public function index()
    {
        $sources = Source::latest()->get(); 
        return view('admin.logistic.masterdata.sources_item.index', compact('sources'));
    }

    public function create()
    {
        return view('admin.logistic.masterdata.sources_item.create');
    }

    public function store(Request $request)
    {
        // 1. Validasi: Wajib diisi, maksimal 100 huruf, anti simbol, dan tidak boleh duplikat
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:100', 'regex:/^[a-zA-Z0-9\s]+$/', 'unique:sources,name'],
        ], [
            'name.required' => 'Nama sumber barang wajib diisi.',
            'name.unique' => 'Sumber barang ini sudah terdaftar. Hindari duplikasi data.',
            'name.regex' => 'Sumber barang hanya boleh berisi huruf dan angka (tanpa simbol).',
            'name.max' => 'Nama sumber maksimal 100 karakter.'
        ]);

        // 2. Transformasi: Memaksa teks menjadi Huruf Kapital semua (Uppercase) untuk menghindari redudansi
        $validatedData['name'] = strtoupper($validatedData['name']);

        Source::create($validatedData);

        return redirect()->route('sources.index')->with('success', 'Data sumber barang berhasil ditambahkan!');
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
            'name.max' => 'Nama sumber maksimal 100 karakter.'
        ]);

        // 2. Transformasi: Memaksa teks menjadi Huruf Kapital semua (Uppercase)
        $validatedData['name'] = strtoupper($validatedData['name']);

        $source->update($validatedData);

        return redirect()->route('sources.index')->with('success', 'Data sumber barang berhasil diperbarui!');
    }

    public function destroy(Source $source)
    {
        $source->delete();
        return redirect()->route('sources.index')->with('success', 'Data sumber barang berhasil dihapus!');
    }
}