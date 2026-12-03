<?php

namespace App\Http\Controllers;

use App\Models\CategoryItem;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class CategoryItemController extends Controller
{
    /**
     * Tampilkan daftar kategori barang beserta jumlah pemakaiannya di master barang.
     */
    public function index(Request $request)
    {
        $categoryItems = CategoryItem::query()
            ->withCount('items')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . trim($request->search) . '%');
            })
            ->orderBy('id')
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

        $lastPage = max(1, (int) ceil(CategoryItem::count() / 10));

        return redirect()
            ->route('category_items.index', $lastPage > 1 ? ['page' => $lastPage] : [])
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
     * Hapus kategori barang dengan proteksi relasi tabel items.
     */
    public function destroy(CategoryItem $categoryItem)
    {
        $categoryItem->loadCount('items');

        // Lapisan 1: Cek apakah kategori sudah dipakai oleh master data barang
        if ($categoryItem->items_count > 0) {
            return redirect()
                ->route('category_items.index')
                ->with('locked_delete', [
                    'name' => $categoryItem->name,
                    'count' => $categoryItem->items_count,
                ]);
        }

        // Lapisan 2: Penanganan aman jika terjadi foreign key constraint violation (MySQL 1451)
        try {
            $categoryItem->delete();

            return redirect()
                ->route('category_items.index')
                ->with('success', 'Kategori barang berhasil dihapus.');
        } catch (QueryException $e) {
            if (($e->errorInfo[1] ?? null) === 1451) {
                return redirect()
                    ->route('category_items.index')
                    ->with('locked_delete', [
                        'name' => $categoryItem->name,
                        'count' => 1,
                    ]);
            }

            throw $e;
        }
    }

    /**
     * Validasi input form kategori barang.
     */
    private function validateCategoryItem(Request $request, $categoryItemId = null)
    {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[\pL\pN\s]+$/u',
                'unique:category_items,name,' . $categoryItemId,
            ],
            'trc_category' => [
                'required',
                'in:Logistik,Peralatan',
            ],
        ], [
            'name.regex' => 'Nama kategori hanya boleh berisi huruf, angka, dan spasi (tanpa simbol).',
            'trc_category.required' => 'Kelompok TRC wajib dipilih.',
            'trc_category.in' => 'Kelompok TRC hanya boleh Logistik atau Peralatan.',
        ]);
    }
}
