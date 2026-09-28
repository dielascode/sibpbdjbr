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
                $query->where('name', 'like', '%' . $request->search . '%')
                      ->orWhere('item_code', 'like', '%' . $request->search . '%');
            })
            ->latest()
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
     */
    public function store(Request $request)
    {
        $validated = $this->validateItem($request);

        Item::create($validated);

        return redirect()
            ->route('items.index')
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
     * Update data barang.
     */
    public function update(Request $request, Item $item)
    {
        $validated = $this->validateItem($request, $item->id);

        $item->update($validated);

        return redirect()
            ->route('items.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    /**
     * Hapus barang.
     */
    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()
            ->route('items.index')
            ->with('success', 'Barang berhasil dihapus.');
    }

    /**
     * Validasi input form barang.
     */
    private function validateItem(Request $request, $itemId = null)
    {
        // Checkbox yang tidak dicentang tidak dikirim browser,
        // jadi kita paksa jadi false agar tetap konsisten.
        $request->merge(['is_active' => $request->boolean('is_active')]);

        return $request->validate([
            'item_code'   => 'required|string|max:50|unique:items,item_code,' . $itemId,
            'category_id' => 'required|exists:category_items,id',
            'unit_id'     => 'required|exists:units,id',
            'name'        => ['required', 'string', 'max:150', 'regex:/^[\pL\pN\s]+$/u'],
            'is_active'   => 'boolean',
        ], [
            'name.regex' => 'Nama barang hanya boleh berisi huruf, angka, dan spasi (tanpa simbol).',
        ]);
    }
}