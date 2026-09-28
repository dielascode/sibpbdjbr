<?php

namespace App\Http\Controllers;

use App\Models\CategoryItem;
use Illuminate\Http\Request;

class CategoryItemController extends Controller
{
    /**
     * Tampilkan daftar kategori barang.
     */
    public function index(Request $request)
    {
        $categoryItems = CategoryItem::when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%');
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.logistic.masterdata.category_item.index', compact('categoryItems'));
    }

    /**
     * Tampilkan form tambah kategori barang.
     */
    public function create()
    {
        return view('admin.logistic.masterdata.category_item.create');
    }

    /**
     * Simpan kategori barang baru.
     */
    public function store(Request $request)
    {
        $validated = $this->validateCategoryItem($request);

        CategoryItem::create($validated);

        return redirect()
            ->route('category_items.index')
            ->with('success', 'Kategori barang berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit kategori barang.
     */
    public function edit(CategoryItem $categoryItem)
    {
        return view('admin.logistic.masterdata.category_item.edit', compact('categoryItem'));
    }

    /**
     * Update data kategori barang.
     */
    public function update(Request $request, CategoryItem $categoryItem)
    {
        $validated = $this->validateCategoryItem($request, $categoryItem->id);

        $categoryItem->update($validated);

        return redirect()
            ->route('category_items.index')
            ->with('success', 'Kategori barang berhasil diperbarui.');
    }

    /**
     * Hapus kategori barang.
     */
    public function destroy(CategoryItem $categoryItem)
    {
        $categoryItem->delete();

        return redirect()
            ->route('category_items.index')
            ->with('success', 'Kategori barang berhasil dihapus.');
    }

    /**
     * Validasi input form kategori barang.
     */
    private function validateCategoryItem(Request $request, $categoryItemId = null)
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100', 'regex:/^[\pL\pN\s]+$/u', 'unique:category_items,name,' . $categoryItemId],
        ], [
            'name.regex' => 'Nama kategori hanya boleh berisi huruf, angka, dan spasi (tanpa simbol).',
        ]);
    }
}