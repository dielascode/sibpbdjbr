<?php

namespace App\Http\Controllers;

use App\Models\LogCategory;
use App\Models\Logistic;
use App\Models\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogisticController extends Controller
{
    public function index()
    {
        $logistic = Logistic::with(['category', 'storage', 'user'])->get();

        return view('admin.logistic.index', compact('logistic'));
    }

    public function create()
    {
        $categories = LogCategory::all();
        $storages = Storage::all();

        return view('admin.logistic.create', compact('categories', 'storages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:log_categories,id',
            'storage_id' => 'required|exists:storages,id',
            'stock' => 'required|integer|min:1',
            'expired_date' => 'nullable|date',
        ]);

        Logistic::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'user_id' => Auth::user()->id,
            'storage_id' => $request->storage_id,
            'stock' => $request->stock,
            'expired_date' => $request->expired_date,
        ]);

        return redirect()
            ->route('logistik.index')
            ->with('success', 'Data logistik berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $logistic = Logistic::findOrFail($id);

        $categories = LogCategory::all();
        $storages = Storage::all();

        return view('admin.logistic.edit', compact(
            'logistic',
            'categories',
            'storages'
        ));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'storage_id' => 'required',
            'stock' => 'required|integer',
            'expired_date' => 'required|date',
        ]);

        $logistic = Logistic::findOrFail($id);

        $logistic->update([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'storage_id' => $request->storage_id,
            'stock' => $request->stock,
            'expired_date' => $request->expired_date,
        ]);

        return redirect()
            ->route('logistik.index')
            ->with('success', 'Data logistik berhasil diperbarui.');
    }
    public function destroy($id)
    {
        $logistic = Logistic::findOrFail($id);

        $logistic->delete();

        return redirect()
            ->route('logistik.index')
            ->with('success', 'Data logistik berhasil dihapus.');
    }
}
