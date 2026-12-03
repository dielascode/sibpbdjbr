<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // Menampilkan semua kategori
    public function index()
    {
        $categories = Category::latest()->get();

        return view('admin.categories_news.index', compact('categories'));
    }

    // Menampilkan form tambah kategori
    public function create()
    {
        return view('admin.categories_news.create');
    }

    // Menyimpan kategori baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
                'regex:/^[\p{L} ]+$/u',
                Rule::unique('categories', 'name'),
            ],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.min' => 'Nama kategori minimal 2 karakter.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
            'name.regex' => 'Nama kategori hanya boleh berisi huruf dan spasi. Angka dan simbol tidak diperbolehkan.',
            'name.unique' => 'Nama kategori sudah terdaftar. Silakan gunakan nama kategori lain.',
        ]);

        // Merapikan spasi sebelum disimpan
        $validated['name'] = preg_replace(
            '/\s+/u',
            ' ',
            trim($validated['name'])
        );

        // Cek ulang setelah spasi dirapikan
        $exists = Category::whereRaw(
            'LOWER(name) = LOWER(?)',
            [$validated['name']]
        )->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'name' => 'Nama kategori tersebut sudah terdaftar.',
                ]);
        }

        Category::create($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berita berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit(Category $category)
    {
        return view('admin.categories_news.edit', compact('category'));
    }

    // Memperbarui kategori
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
                'regex:/^[\p{L} ]+$/u',
                Rule::unique('categories', 'name')
                    ->ignore($category->id),
            ],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.min' => 'Nama kategori minimal 2 karakter.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
            'name.regex' => 'Nama kategori hanya boleh berisi huruf dan spasi. Angka dan simbol tidak diperbolehkan.',
            'name.unique' => 'Nama kategori sudah digunakan oleh kategori lain.',
        ]);

        $validated['name'] = preg_replace(
            '/\s+/u',
            ' ',
            trim($validated['name'])
        );

        // Cegah nama yang sama dengan kategori lain
        $exists = Category::whereRaw(
            'LOWER(name) = LOWER(?)',
            [$validated['name']]
        )
        ->where('id', '!=', $category->id)
        ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'name' => 'Nama kategori sudah digunakan oleh kategori lain.',
                ]);
        }

        $category->update($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berita berhasil diperbarui.');
    }

    // Menghapus kategori
    public function destroy(Category $category)
    {
        if ($category->news()->exists()) {
            return redirect()
                ->route('categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh berita.');
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berita berhasil dihapus.');
    }
}