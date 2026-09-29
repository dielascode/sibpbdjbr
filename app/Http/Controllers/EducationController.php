<?php

namespace App\Http\Controllers;

use App\Models\Edukasi;
use App\Models\Category; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EducationController extends Controller
{
    public function index()
    {
        $edukasis = Edukasi::with(['user', 'category'])->get();
        return view('admin.edukasi.index', compact('edukasis'));
    }

    public function create()
    {

        $categories = Category::all();
        return view('admin.edukasi.create', compact('categories'));
    }

    public function store(Request $request)
    {

        $messages = [
            'category_id.in'   => 'Kategori yang dipilih tidak valid, pilih antara Video atau Infografis.',
            'title.regex'      => 'Judul tidak boleh mengandung simbol. Hanya gunakan huruf dan angka.',
            'desc.regex'       => 'Deskripsi mengandung simbol berbahaya. Hanya gunakan huruf, angka, dan tanda baca dasar (titik, koma).',
            'link_youtube.url' => 'Format Link YouTube tidak valid.',
        ];

        $request->validate([
            'category_id'  => ['required', 'exists:categories,id', 'in:1,2'], 
            'title'        => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z0-9\s]+$/'],
            'desc'         => ['required', 'string', 'regex:/^[a-zA-Z0-9\s\.,\?!\-\n\r]+$/'],
            'link_youtube' => ['nullable', 'url'],
        ], $messages);

        Edukasi::create([
            'user_id'      => Auth::id(),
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
        $messages = [
            'category_id.in'   => 'Kategori yang dipilih tidak valid, pilih antara Video atau Infografis.',
            'title.regex'      => 'Judul tidak boleh mengandung simbol. Hanya gunakan huruf dan angka.',
            'desc.regex'       => 'Deskripsi mengandung simbol berbahaya. Hanya gunakan huruf, angka, dan tanda baca dasar (titik, koma).',
            'link_youtube.url' => 'Format Link YouTube tidak valid.',
        ];

        $request->validate([
            'category_id'  => ['required', 'exists:categories,id', 'in:1,2'],
            'title'        => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z0-9\s]+$/'],
            'desc'         => ['required', 'string', 'regex:/^[a-zA-Z0-9\s\.,\?!\-\n\r]+$/'],
            'link_youtube' => ['nullable', 'url'],
        ], $messages);

        $edukasi = Edukasi::findOrFail($id);

        $edukasi->update([
            'category_id'  => $request->category_id,
            'title'        => $request->title,
            'desc'         => $request->desc,
            'link_youtube' => $request->link_youtube,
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