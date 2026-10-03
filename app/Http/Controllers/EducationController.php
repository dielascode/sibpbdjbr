<?php

namespace App\Http\Controllers;

use App\Models\Edukasi;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class EducationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | CRUD MASTER KATEGORI EDUKASI
    |--------------------------------------------------------------------------
    */

    // Menampilkan kategori Edukasi
    public function categoryIndex()
    {
        $categories = Category::where('type', 'edukasi')
            ->latest()
            ->get();

        return view(
            'admin.edukasi.categories.index',
            compact('categories')
        );
    }

    // Menyimpan kategori Edukasi baru
    public function categoryStore(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:100',
                'regex:/^[a-zA-Z0-9\s]+$/',
                Rule::unique('categories', 'name')
                    ->where('type', 'edukasi'),
            ],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.min' => 'Nama kategori minimal 3 karakter.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
            'name.regex' => 'Nama kategori hanya boleh berisi huruf, angka, dan spasi.',
            'name.unique' => 'Kategori Edukasi tersebut sudah tersedia.',
        ]);

        Category::create([
            'name' => trim($request->name),
            'type' => 'edukasi',
        ]);

        return redirect()
            ->route('edukasi.categories.index')
            ->with('success', 'Kategori Edukasi berhasil ditambahkan.');
    }

    // Memperbarui kategori Edukasi
    public function categoryUpdate(Request $request, $id)
    {
        $category = Category::where('type', 'edukasi')
            ->findOrFail($id);

        $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:100',
                'regex:/^[a-zA-Z0-9\s]+$/',
                Rule::unique('categories', 'name')
                    ->where('type', 'edukasi')
                    ->ignore($category->id),
            ],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.min' => 'Nama kategori minimal 3 karakter.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
            'name.regex' => 'Nama kategori hanya boleh berisi huruf, angka, dan spasi.',
            'name.unique' => 'Kategori Edukasi tersebut sudah tersedia.',
        ]);

        $category->update([
            'name' => trim($request->name),
        ]);

        return redirect()
            ->route('edukasi.categories.index')
            ->with('success', 'Kategori Edukasi berhasil diperbarui.');
    }

    // Menghapus kategori Edukasi
    public function categoryDestroy($id)
    {
        $category = Category::where('type', 'edukasi')
            ->findOrFail($id);

        // Cegah kategori dihapus jika masih digunakan konten
        if (Edukasi::where('category_id', $category->id)->exists()) {
            return redirect()
                ->route('edukasi.categories.index')
                ->with(
                    'error',
                    'Kategori tidak dapat dihapus karena masih digunakan oleh data Edukasi.'
                );
        }

        $category->delete();

        return redirect()
            ->route('edukasi.categories.index')
            ->with('success', 'Kategori Edukasi berhasil dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | CRUD KONTEN EDUKASI
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $edukasis = Edukasi::with(['user', 'category'])->get();

        return view('admin.edukasi.index', compact('edukasis'));
    }

    public function create()
    {
        $categories = Category::where('type', 'edukasi')->get();

        return view('admin.edukasi.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $messages = [
            'category_id.required' =>
                'Kategori Edukasi wajib dipilih.',
            'category_id.exists' =>
                'Kategori yang dipilih bukan kategori Edukasi yang valid.',
            'title.regex' =>
                'Judul hanya boleh berisi huruf, angka, dan spasi.',
            'desc.regex' =>
                'Deskripsi hanya boleh berisi huruf, angka, dan tanda baca dasar.',
            'link_youtube.url' =>
                'Format tautan YouTube tidak valid.',
        ];

        $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')
                    ->where('type', 'edukasi'),
            ],
            'title' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z0-9\s]+$/',
            ],
            'desc' => [
                'required',
                'string',
                'regex:/^[a-zA-Z0-9\s\.,\?!\-\n\r]+$/',
            ],
            'link_youtube' => [
                'nullable',
                'url',
            ],
        ], $messages);

        Edukasi::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'title' => trim($request->title),
            'desc' => trim($request->desc),
            'link_youtube' => $request->link_youtube,
        ]);

        return redirect()
            ->route('edukasi.index')
            ->with('success', 'Data Edukasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $edukasi = Edukasi::findOrFail($id);

        $categories = Category::where('type', 'edukasi')->get();

        return view(
            'admin.edukasi.edit',
            compact('edukasi', 'categories')
        );
    }

    public function update(Request $request, $id)
    {
        $messages = [
            'category_id.required' =>
                'Kategori Edukasi wajib dipilih.',
            'category_id.exists' =>
                'Kategori yang dipilih bukan kategori Edukasi yang valid.',
            'title.regex' =>
                'Judul hanya boleh berisi huruf, angka, dan spasi.',
            'desc.regex' =>
                'Deskripsi hanya boleh berisi huruf, angka, dan tanda baca dasar.',
            'link_youtube.url' =>
                'Format tautan YouTube tidak valid.',
        ];

        $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')
                    ->where('type', 'edukasi'),
            ],
            'title' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z0-9\s]+$/',
            ],
            'desc' => [
                'required',
                'string',
                'regex:/^[a-zA-Z0-9\s\.,\?!\-\n\r]+$/',
            ],
            'link_youtube' => [
                'nullable',
                'url',
            ],
        ], $messages);

        $edukasi = Edukasi::findOrFail($id);

        $edukasi->update([
            'category_id' => $request->category_id,
            'title' => trim($request->title),
            'desc' => trim($request->desc),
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