<?php

namespace App\Http\Controllers;

use App\Models\Edukasi;
use App\Models\Category; // Asumsi model untuk kategori
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EducationController extends Controller
{
    public function index()
    {
        // Menggunakan Eager Loading untuk memanggil data pembuat (user) dan kategori
        $edukasis = Edukasi::with(['user', 'category'])->get();

        return view('admin.edukasi.index', compact('edukasis'));
    }

    public function create()
    {
        // Mengambil semua data kategori untuk opsi di dropdown
        $categories = Category::all();

        return view('admin.edukasi.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'category_id'  => 'required|exists:categories,id', // Pastikan tabel kategorinya bernama 'categories'
            'title'        => 'required|string|max:255',
            'desc'         => 'required|string',
            'link_youtube' => 'nullable|url', // Menggunakan validasi url agar format link valid
        ]);

        Edukasi::create([
            'user_id'      => Auth::id(), // Menyimpan ID user yang sedang login otomatis
            'category_id'  => $request->category_id,
            'title'        => $request->title,
            'desc'         => $request->desc,
            'link_youtube' => $request->link_youtube,
        ]);

        return redirect()
            ->route('edukasi.index')
            ->with('success', 'Data Edukasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $edukasi = Edukasi::findOrFail($id);
        $categories = Category::all();

        return view('admin.edukasi.edit', compact('edukasi', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'title'        => 'required|string|max:255',
            'desc'         => 'required|string',
            'link_youtube' => 'nullable|url',
        ]);

        $edukasi = Edukasi::findOrFail($id);

        $edukasi->update([
            'category_id'  => $request->category_id,
            'title'        => $request->title,
            'desc'         => $request->desc,
            'link_youtube' => $request->link_youtube,
            // user_id biasanya tidak diubah saat update
        ]);

        return redirect()
            ->route('edukasi.index')
            ->with('success', 'Data Edukasi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $edukasi = Edukasi::findOrFail($id);
        $edukasi->delete();

        return redirect()
            ->route('edukasi.index')
            ->with('success', 'Data Edukasi berhasil dihapus.');
    }
}