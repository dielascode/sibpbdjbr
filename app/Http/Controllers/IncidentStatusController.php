<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IncidentStatus;

class IncidentStatusController extends Controller
{
    public function index(Request $request)
    {
        $query = IncidentStatus::query();
        if ($search = $request->query('search')) {
            $query->where('name', 'like', "%{$search}%");
        }
        $data = $query->get();
        return view('admin.pusdalops.masterdata.status.index', compact('data'));
    }

    public function create()
    {
        return view('admin.pusdalops.masterdata.status.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
        ]);

        IncidentStatus::create($validated);

        return redirect()->route('statuses.index')->with('success', 'Status berhasil dibuat.');
    }

    public function edit($id)
    {
        $data = IncidentStatus::findOrFail($id);
        return view('admin.pusdalops.masterdata.status.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = IncidentStatus::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $data->update($validated);

        return redirect()->route('statuses.index')->with('success', 'Status berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $data = IncidentStatus::findOrFail($id);
        $data->delete();

        return redirect()->route('statuses.index')->with('success', 'Status berhasil dihapus.');
    }
}
