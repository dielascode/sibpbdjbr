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
        // Menambahkan aturan 'unique:sources,name' untuk mencegah duplikat saat Create
        $validatedData = $request->validate([
            'name' => 'required|in:BPBD Provinsi,BNPB Pusat,APBD Pemkab|unique:sources,name',
        ], [
            'name.required' => 'Sumber barang wajib dipilih.',
            'name.in' => 'Pilihan sumber barang tidak valid.',
            'name.unique' => 'Sumber barang ini sudah terdaftar di sistem. Tidak boleh ada data ganda.'
        ]);

        Source::create($validatedData);

        return redirect()->route('sources.index')->with('success', 'Data sumber barang berhasil ditambahkan!');
    }

    public function edit(Source $source)
    {
        return view('admin.logistic.masterdata.sources_item.edit', compact('source'));
    }

    public function update(Request $request, Source $source)
    {
        // Menambahkan aturan unique dengan pengecualian ID saat ini agar bisa di-update
        $validatedData = $request->validate([
            'name' => 'required|in:BPBD Provinsi,BNPB Pusat,APBD Pemkab|unique:sources,name,' . $source->id,
        ], [
            'name.required' => 'Sumber barang wajib dipilih.',
            'name.in' => 'Pilihan sumber barang tidak valid.',
            'name.unique' => 'Sumber barang ini sudah terdaftar di sistem. Tidak boleh ada data ganda.'
        ]);

        $source->update($validatedData);

        return redirect()->route('sources.index')->with('success', 'Data sumber barang berhasil diperbarui!');
    }

    public function destroy(Source $source)
    {
        $source->delete();
        return redirect()->route('sources.index')->with('success', 'Data sumber barang berhasil dihapus!');
    }
}