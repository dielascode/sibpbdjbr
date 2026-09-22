<?php

namespace App\Http\Controllers\Admin\Prabencana;

use App\Http\Controllers\Controller;
use App\Models\Destana;
use App\Models\Village;
use Illuminate\Http\Request;

class DestanaController extends Controller
{
    /**
     * Menampilkan daftar data Destana.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Mengambil data destana beserta relasi village (desa)
        $destana = Destana::with('village')
            ->when($search, function ($query) use ($search) {
                // Logika pencarian berdasarkan nama ketua, nomor telepon, atau nama desa
                $query->where('leader_name', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%")
                      ->orWhereHas('village', function ($q) use ($search) {
                          $q->where('name', 'like', "%{$search}%");
                      });
            })
            ->latest()
            ->paginate(10);

        return view('admin.prabencana.destana.index', compact('destana'));
    }

    /**
     * Menampilkan form untuk menambah data Destana baru.
     */
    public function create()
    {
        // Mengambil semua data desa untuk ditampilkan di dropdown form
        $villages = Village::orderBy('name', 'asc')->get();

        return view('admin.prabencana.destana.create', compact('villages'));
    }

    /**
     * Menyimpan data Destana baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $validated = $request->validate([
            'village_id' => 'required|exists:villages,id', 
            'leader_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:13',
            'status' => 'required|in:Pratama,Madya,Utama',
        ], [
            'village_id.required' => 'Desa wajib dipilih.',
            'leader_name.required' => 'Nama Kepala Desa / Ketua wajib diisi.',
            'phone_number.required' => 'Nomor telepon wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
        ]);

        // Simpan ke database
        Destana::create($validated);

        // Redirect kembali ke halaman index dengan pesan sukses
        return redirect()
            ->route('destana.index')
            ->with('success', 'Data Destana berhasil ditambahkan.');
    }
    
    /**
     * Menampilkan form untuk mengedit data Destana.
     */
    public function edit(string $id)
    {
        // Mengambil data destana berdasarkan ID, akan error 404 jika tidak ditemukan
        $destana = Destana::findOrFail($id);
        
        // Mengambil semua data desa untuk dropdown
        $villages = Village::orderBy('name', 'asc')->get();

        return view('admin.prabencana.destana.edit', compact('destana', 'villages'));
    }

    /**
     * Memperbarui data Destana di database.
     */
    public function update(Request $request, string $id)
    {
        // Validasi input form edit
        $validated = $request->validate([
            'village_id' => 'required|exists:villages,id', 
            'leader_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:13',
            'status' => 'required|in:Pratama,Madya,Utama',
        ], [
            'village_id.required' => 'Desa wajib dipilih.',
            'leader_name.required' => 'Nama Kepala Desa / Ketua wajib diisi.',
            'phone_number.required' => 'Nomor telepon wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
        ]);

        // Cari data dan lakukan update
        $destana = Destana::findOrFail($id);
        $destana->update($validated);

        // Redirect kembali ke halaman index dengan pesan sukses
        return redirect()
            ->route('destana.index')
            ->with('success', 'Data Destana berhasil diperbarui.');
    }

    /**
     * Menghapus data Destana dari database.
     */
    public function destroy(string $id)
    {
        // Cari data destana berdasarkan ID
        $destana = Destana::findOrFail($id);
        
        // Hapus data
        $destana->delete();

        // Redirect kembali ke halaman index dengan pesan sukses
        return redirect()
            ->route('destana.index')
            ->with('success', 'Data Destana berhasil dihapus.');
    }
}