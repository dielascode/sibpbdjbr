<?php

namespace App\Http\Controllers;

use App\Models\Source;
use Illuminate\Http\Request;

class SourceController extends Controller
{
    public function store(Request $request)
    {
        // Validasi input dari user
        $validatedData = $request->validate([
            'name' => 'required|in:BPBD Provinsi,BNPB Pusat,APBD Pemkab',
            // Validasi Regex: Hanya huruf, angka, dan spasi yang diizinkan
            'description' => ['nullable', 'string', 'regex:/^[a-zA-Z0-9\s]+$/'],
        ], [
            'name.required' => 'Sumber barang wajib dipilih.',
            'name.in' => 'Pilihan sumber barang tidak valid.',
            'description.regex' => 'Keterangan tidak boleh mengandung karakter spesial atau simbol.'
        ]);

        // Simpan ke database
        Source::create($validatedData);

        // Kembalikan user ke halaman index
        return redirect()->route('sources.index')->with('success', 'Data sumber barang berhasil ditambahkan!');
    }
// Menampilkan halaman utama (Tabel Data)
    public function index()
    {
        // Mengambil semua data sumber barang dari terbaru
        $sources = Source::latest()->get(); 
        return view('admin.logistic.masterdata.sources_item.index', compact('sources'));
    }

    // Menampilkan halaman form edit
    public function edit(Source $source)
    {
        return view('admin.logistic.masterdata.sources_item.edit', compact('source'));
    }

    // Memproses perubahan data dari form edit
    public function update(Request $request, Source $source)
    {
        // Validasi tetap sama ketatnya dengan proses Create
        $validatedData = $request->validate([
            'name' => 'required|in:BPBD Provinsi,BNPB Pusat,APBD Pemkab',
            'description' => ['nullable', 'string', 'regex:/^[a-zA-Z0-9\s]+$/'],
        ], [
            'name.required' => 'Sumber barang wajib dipilih.',
            'name.in' => 'Pilihan sumber barang tidak valid.',
            'description.regex' => 'Keterangan tidak boleh mengandung karakter spesial atau simbol.'
        ]);

        // Melakukan update data ke database
        $source->update($validatedData);

        return redirect()->route('sources.index')->with('success', 'Data sumber barang berhasil diperbarui!');
    }
}
