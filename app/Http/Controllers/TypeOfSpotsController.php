<?php

namespace App\Http\Controllers;

use App\Models\TypeOfIncident;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

use App\Models\TypeOfSpots;

class TypeOfSpotsController extends Controller
{

    public function index()
    {
        $data = TypeOfSpots::with('incident')->get();

        return view(
            'admin.pusdalops.masterdata.spot.index',
            compact('data')
        );
    }

    public function create()
    {
        $incidents = TypeOfIncident::where('is_active', true)->get();

        return view(
            'admin.pusdalops.masterdata.spot.create',
            compact('incidents')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'incident_id' => [
                'required',
                'integer',
                'exists:type_of_incidents,id',
            ],

            'name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[A-Za-z\s]+$/',
                'unique:type_of_spots,name',
            ],
        ], [
            'incident_id.required' => 'Jenis kejadian wajib dipilih.',
            'incident_id.integer' => 'Jenis kejadian tidak valid.',
            'incident_id.exists' => 'Jenis kejadian yang dipilih tidak tersedia.',

            'name.required' => 'Nama jenis lokasi wajib diisi.',
            'name.string' => 'Nama jenis lokasi harus berupa teks.',
            'name.max' => 'Nama jenis lokasi maksimal 100 karakter.',
            'name.regex' => 'Nama jenis lokasi hanya boleh berisi huruf dan spasi.',
            'name.unique' => 'Nama jenis lokasi sudah tersedia.',
        ]);

        TypeOfSpots::create($validated);

        return redirect()
            ->route('spots.index')
            ->with('success', 'Jenis lokasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = TypeOfSpots::findOrFail($id);

        $incidents = TypeOfIncident::where('is_active', true)->get();

        return view(
            'admin.pusdalops.masterdata.spot.edit',
            compact('data', 'incidents')
        );
    }

    /**
     * Memperbarui jenis lokasi.
     */
    public function update(Request $request, $id)
    {
        $data = TypeOfSpots::findOrFail($id);

        $validated = $request->validate([
            'incident_id' => [
                'required',
                'integer',
                'exists:type_of_incidents,id',
            ],

            'name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[A-Za-z\s]+$/',
                Rule::unique('type_of_spots', 'name')
                    ->ignore($data->id),
            ],
        ], [
            'incident_id.required' => 'Jenis kejadian wajib dipilih.',
            'incident_id.integer' => 'Jenis kejadian tidak valid.',
            'incident_id.exists' => 'Jenis kejadian yang dipilih tidak tersedia.',

            'name.required' => 'Nama jenis lokasi wajib diisi.',
            'name.string' => 'Nama jenis lokasi harus berupa teks.',
            'name.max' => 'Nama jenis lokasi maksimal 100 karakter.',
            'name.regex' => 'Nama jenis lokasi hanya boleh berisi huruf dan spasi.',
            'name.unique' => 'Nama jenis lokasi sudah digunakan.',
        ]);

        $data->update($validated);

        return redirect()
            ->route('spots.index')
            ->with('success', 'Jenis lokasi berhasil diperbarui.');
    }

    /**
     * Menghapus jenis lokasi.
     */
    public function destroy($id)
    {
        $data = TypeOfSpots::findOrFail($id);

        $data->delete();

        return redirect()
            ->route('spots.index')
            ->with('success', 'Jenis lokasi berhasil dihapus.');
    }
}

