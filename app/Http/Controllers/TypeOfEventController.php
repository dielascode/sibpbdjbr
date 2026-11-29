<?php

namespace App\Http\Controllers;

use App\Models\TypeOfEvent;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TypeOfEventController extends Controller
{
    public function index(Request $request)
    {
        $query = TypeOfEvent::query()->withCount('incidents');

        if ($search = $request->query('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $data = $query->get();

        return view('admin.pusdalops.masterdata.type_event.index', compact('data'));
    }

    public function create()
    {
        return view('admin.pusdalops.masterdata.type_event.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'name' => [
                    'required',
                    'string',
                    'max:100',
                    'regex:/^[A-Za-z\s]+$/',
                    'unique:type_of_events,name',
                ],
            ],
            [
                'name.required' => 'Nama jenis event wajib diisi.',
                'name.string' => 'Nama jenis event harus berupa teks.',
                'name.max' => 'Nama jenis event maksimal 100 karakter.',
                'name.regex' => 'Nama jenis event hanya boleh berisi huruf dan spasi.',
                'name.unique' => 'Nama jenis event sudah tersedia.',
            ]
        );

        TypeOfEvent::create($validated);

        return redirect()
            ->route('events.index')
            ->with('success', 'Kategori kejadian berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $events = TypeOfEvent::findOrFail($id);

        return view('admin.pusdalops.masterdata.type_event.edit', compact('events'));
    }

    public function update(Request $request, $id)
    {
        $data = TypeOfEvent::findOrFail($id);

        $validated = $request->validate(
            [
                'name' => [
                    'required',
                    'string',
                    'max:100',
                    'regex:/^[A-Za-z\s]+$/',
                    Rule::unique('type_of_events', 'name')->ignore($data->id),
                ],
            ],
            [
                'name.required' => 'Nama jenis event wajib diisi.',
                'name.string' => 'Nama jenis event harus berupa teks.',
                'name.max' => 'Nama jenis event maksimal 100 karakter.',
                'name.regex' => 'Nama jenis event hanya boleh berisi huruf dan spasi.',
                'name.unique' => 'Nama jenis event sudah digunakan.',
            ]
        );

        $data->update($validated);

        return redirect()
            ->route('events.index')
            ->with('success', 'Kategori kejadian berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $data = TypeOfEvent::withCount('incidents')->findOrFail($id);

        // Lapisan 1: Cek apakah kategori kejadian sudah dipakai pada data jenis kejadian / Pusdalops
        if ($data->incidents_count > 0) {
            return redirect()
                ->route('events.index')
                ->with('locked_delete', [
                    'name' => $data->name,
                    'count' => $data->incidents_count,
                ]);
        }

        // Lapisan 2: Penanganan aman jika terjadi foreign key constraint violation (MySQL 1451)
        try {
            $data->delete();

            return redirect()
                ->route('events.index')
                ->with('success', 'Kategori kejadian berhasil dihapus.');
        } catch (QueryException $e) {
            if (($e->errorInfo[1] ?? null) === 1451) {
                return redirect()
                    ->route('events.index')
                    ->with('locked_delete', [
                        'name' => $data->name,
                        'count' => 1,
                    ]);
            }

            throw $e;
        }
    }
}