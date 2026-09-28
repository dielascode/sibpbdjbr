<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Infrastructure;

class InfrastructureController extends Controller
{
    public function index(Request $request)
    {
        $query = Infrastructure::query();
        if ($search = $request->query('search')) {
            $query->where('name', 'like', "%{$search}%");
        }
        $data = $query->get();
        return view('admin.pusdalops.masterdata.infrastructure.index', compact('data'));
    }

    public function create()
    {
        return view('admin.pusdalops.masterdata.infrastructure.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'category' => 'required',
        ]);

        Infrastructure::create($validated);

        return redirect()->route('infrastructures.index')->with('success', 'Infrastruktur berhasil dibuat.');
    }

    public function edit($id)
    {
        $data = Infrastructure::findOrFail($id);
        return view('admin.pusdalops.masterdata.infrastructure.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Infrastructure::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:255',
        ]);

        $data->update($validated);

        return redirect()->route('infrastructures.index')->with('success', 'Infrastruktur berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $data = Infrastructure::findOrFail($id);
        $data->delete();

        return redirect()->route('infrastructures.index')->with('success', 'Infrastruktur berhasil dihapus.');
    }
}
