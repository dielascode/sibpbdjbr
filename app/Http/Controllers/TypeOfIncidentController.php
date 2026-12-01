<?php

namespace App\Http\Controllers;

use App\Models\TypeOfIncident;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

use App\Models\TypeOfEvent;

class TypeOfIncidentController extends Controller
{
    public function index()
    {
        $data = TypeOfIncident::with('events')->get();
        return view('admin.pusdalops.masterdata.incident.index', compact('data'));
    }
    public function create()
    {
        $kategori = TypeOfEvent::all();
        return view('admin.pusdalops.masterdata.incident.create', compact('kategori'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => ['required', 'integer', 'exists:type_of_events,id',],
            'name' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z\s]+$/', 'unique:type_of_incidents,name',],
            'is_active' => ['required', 'boolean',],
            ],
            [
                'event_id.required' => 'Jenis event wajib dipilih.',
                'event_id.integer' => 'Jenis event tidak valid.',
                'event_id.exists' => 'Jenis event yang dipilih tidak tersedia.',
                'name.required' => 'Nama jenis kejadian wajib diisi.',
                'name.string' => 'Nama jenis kejadian harus berupa teks.',
                'name.max' => 'Nama jenis kejadian maksimal 100 karakter.',
                'name.regex' => 'Nama jenis kejadian hanya boleh berisi huruf dan spasi.',
                'name.unique' => 'Nama jenis kejadian sudah tersedia.',
                'is_active.required' => 'Status jenis kejadian wajib dipilih.',
                'is_active.boolean' => 'Status jenis kejadian tidak valid.',
                ]
            );
        TypeOfIncident::create($validated);
        return redirect()->route('incidents.index')->with('success', 'Jenis kejadian berhasil ditambahkan.');
    }
    public function edit($id)
    {
        $data = TypeOfIncident::findOrFail($id);
        $kategori = TypeOfEvent::all();
        return view('admin.pusdalops.masterdata.incident.edit', compact('data', 'kategori'));
    }
    public function update(Request $request, $id)
    {
        $data = TypeOfIncident::findOrFail($id);
        $validated = $request->validate(
            [
                'event_id' => ['required', 'integer', 'exists:type_of_events,id',],
                'name' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z\s]+$/', Rule::unique('type_of_incidents', 'name')->ignore($data->id),],
                'is_active' => ['required', 'boolean',],
            ],
            [
                'event_id.required' => 'Jenis event wajib dipilih.',
                'event_id.integer' => 'Jenis event tidak valid.',
                'event_id.exists' => 'Jenis event yang dipilih tidak tersedia.',
                'name.required' => 'Nama jenis kejadian wajib diisi.',
                'name.string' => 'Nama jenis kejadian harus berupa teks.',
                'name.max' => 'Nama jenis kejadian maksimal 100 karakter.',
                'name.regex' => 'Nama jenis kejadian hanya boleh berisi huruf dan spasi.',
                'name.unique' => 'Nama jenis kejadian sudah digunakan.',
                'is_active.required' => 'Status jenis kejadian wajib dipilih.',
                'is_active.boolean' => 'Status jenis kejadian tidak valid.',
            ]);
        $data->update($validated);
        return redirect()->route('incidents.index')->with('success', 'Jenis kejadian berhasil diperbarui.');
    }
    public function destroy($id)
    {
        $data = TypeOfIncident::findOrFail($id);
        $newStatus = ! $data->is_active;
        $data->update(['is_active' => $newStatus]);

        return redirect()
            ->route('incidents.index')
            ->with('success', $newStatus
                ? 'Jenis kejadian berhasil diaktifkan.'
                : 'Jenis kejadian berhasil dinonaktifkan.');
    }
}
