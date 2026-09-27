<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pestana;
use App\Models\Subdistrict;
use App\Models\Village;

class PestanaController extends Controller
{
    /**
     * Menampilkan daftar data Pestana.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Mengambil data pestana beserta relasi subdistrict dan village
        $pestanas = Pestana::with(['subdistrict', 'village'])
            ->when($search, function ($query) use ($search) {
                // Logika pencarian berdasarkan nama pestana, kontak, alamat, atau nama desa/kecamatan
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('contact', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('subdistrict', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('village', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->paginate(10);

        return view('admin.prabencana.pestana.index', compact('pestanas'));
    }

    /**
     * Menampilkan form untuk menambah data Pestana baru.
     */
    public function create()
    {
        // Mengambil semua data kecamatan dan desa untuk dropdown
        $subdistricts = Subdistrict::orderBy('name', 'asc')->get();
        $villages = Village::orderBy('name', 'asc')->get();

        return view('admin.prabencana.pestana.create', compact('subdistricts', 'villages'));
    }

    /**
     * Menyimpan data Pestana baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $validated = $request->validate([
            'subdistrict_id' => 'required|exists:sub_districts,id',
            'village_id'     => 'required|exists:villages,id',
            'name'           => 'required|string|max:150',
            'address'        => 'required|string|max:500',
            'contact'        => 'required|string|max:20',
            'description'    => 'required|string',
            'status'         => 'required|string|max:30',
        ], [
            'subdistrict_id.required' => 'Kecamatan wajib dipilih.',
            'village_id.required'     => 'Desa/Kelurahan wajib dipilih.',
            'name.required'           => 'Nama Pestana wajib diisi.',
            'address.required'        => 'Alamat wajib diisi.',
            'contact.required'        => 'Kontak wajib diisi.',
            'description.required'    => 'Deskripsi wajib diisi.',
            'status.required'         => 'Status wajib dipilih.',
        ]);

        // Simpan ke database
        Pestana::create($validated);

        // Redirect kembali ke halaman index dengan pesan sukses
        return redirect()
            ->route('pestana.index')
            ->with('success', 'Data Pestana berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit data Pestana.
     */
    public function edit(string $id)
    {
        // Mengambil data pestana berdasarkan ID
        $pestana = Pestana::findOrFail($id);

        // Mengambil data kecamatan dan desa untuk dropdown
        $subdistricts = Subdistrict::orderBy('name', 'asc')->get();
        $villages = Village::orderBy('name', 'asc')->get();

        return view('admin.prabencana.pestana.edit', compact('pestana', 'subdistricts', 'villages'));
    }

    /**
     * Memperbarui data Pestana di database.
     */
    public function update(Request $request, string $id)
    {
        // Validasi input form edit
        $validated = $request->validate([
            'subdistrict_id' => 'required|exists:sub_districts,id',
            'village_id'     => 'required|exists:villages,id',
            'name'           => 'required|string|max:150',
            'address'        => 'required|string|max:500',
            'contact'        => 'required|string|max:20',
            'description'    => 'required|string',
            'status'         => 'required|string|max:30',
        ], [
            'subdistrict_id.required' => 'Kecamatan wajib dipilih.',
            'village_id.required'     => 'Desa/Kelurahan wajib dipilih.',
            'name.required'           => 'Nama Pestana wajib diisi.',
            'address.required'        => 'Alamat wajib diisi.',
            'contact.required'        => 'Kontak wajib diisi.',
            'description.required'    => 'Deskripsi wajib diisi.',
            'status.required'         => 'Status wajib dipilih.',
        ]);

        // Cari data dan lakukan update
        $pestana = Pestana::findOrFail($id);
        $pestana->update($validated);

        // Redirect kembali ke halaman index dengan pesan sukses
        return redirect()
            ->route('pestana.index')
            ->with('success', 'Data Pestana berhasil diperbarui.');
    }

    /**
     * Menghapus data Pestana dari database.
     */
    public function destroy(string $id)
    {
        // Cari data pestana berdasarkan ID
        $pestana = Pestana::findOrFail($id);

        // Hapus data
        $pestana->delete();

        // Redirect kembali ke halaman index dengan pesan sukses
        return redirect()
            ->route('pestana.index')
            ->with('success', 'Data Pestana berhasil dihapus.');
    }
}
