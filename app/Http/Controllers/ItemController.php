<?php

namespace App\Http\Controllers;

use App\Models\CategoryItem;
use App\Models\Item;
use App\Models\Unit;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Tampilkan daftar barang.
     */
    public function index(Request $request)
    {
        $items = Item::with(['category', 'unit'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search . '%')
                      ->orWhere('item_code', 'like', '%' . $request->search . '%');
                });
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();
        return view('admin.logistic.masterdata.item.index', compact('items'));
    }

    /**
     * Tampilkan form tambah barang.
     */
    public function create()
    {
        $categories = CategoryItem::orderBy('name')->get();
        $units = Unit::orderBy('name')->get();

        return view('admin.logistic.masterdata.item.create', compact('categories', 'units'));
    }

    /**
     * Simpan barang baru.
     * Kode barang (BR + angka acak) dibuat otomatis oleh model Item,
     * dan status langsung aktif.
     */
    public function store(Request $request)
    {
        $validated = $this->validateItem($request);

        $validated['is_active'] = true;

        Item::create($validated);

        $lastPage = max(1, (int) ceil(Item::count() / 10));

        return redirect()
            ->route('items.index', $lastPage > 1 ? ['page' => $lastPage] : [])
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit barang.
     */
    public function edit(Item $item)
    {
        $categories = CategoryItem::orderBy('name')->get();
        $units = Unit::orderBy('name')->get();

        return view('admin.logistic.masterdata.item.edit', compact('item', 'categories', 'units'));
    }

    /**
     * Update data barang (kode barang dan status tidak diubah lewat form ini).
     */
    public function update(Request $request, Item $item)
    {
        $validated = $this->validateItem($request);

        $item->update($validated);

        return redirect()
            ->route('items.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    /**
     * Aktifkan / nonaktifkan barang (pengganti hapus).
     */
    public function toggleStatus(Item $item)
    {
        $item->update(['is_active' => ! $item->is_active]);

        return redirect()
            ->route('items.index')
            ->with('success', $item->is_active
                ? 'Barang berhasil diaktifkan.'
                : 'Barang berhasil dinonaktifkan.');
    }

    /**
     * Validasi input form barang.
     */
    private function validateItem(Request $request)
    {
        return $request->validate([
            'category_id' => 'required|exists:category_items,id',
            'unit_id'     => 'required|exists:units,id',
            'name'        => ['required', 'string', 'max:150', 'regex:/^[\pL\pN\s]+$/u'],
        ], [
            'name.regex' => 'Nama barang hanya boleh berisi huruf, angka, dan spasi (tanpa simbol).',
        ]);
    }
}