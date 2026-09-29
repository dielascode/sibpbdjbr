<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pestana;
use App\Models\Subdistrict;
use App\Models\Village;

class PestanaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $pestanas = Pestana::with(['subdistrict', 'village'])
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('contact', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('subdistrict', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('village', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->paginate(10);

        return view('admin.prabencana.pestana.index', compact('pestanas'));
    }

    public function create()
    {
        $subdistricts = Subdistrict::orderBy('name', 'asc')->get();
        $villages = Village::orderBy('name', 'asc')->get();

        return view('admin.prabencana.pestana.create', compact('subdistricts', 'villages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subdistrict_id' => 'required|exists:sub_districts,id',
            'village_id'     => 'required|exists:villages,id',
            // Nama unik, anti-simbol, max 100
            'name'           => ['required', 'string', 'max:100', 'regex:/^[a-zA-Z0-9\s\.\,\']+$/', 'unique:pestanas,name'],
            'address'        => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z0-9\s\.\,\-\/]+$/'],
            // Kontak unik, anti-simbol huruf, max 13
            'contact'        => ['required', 'string', 'max:13', 'regex:/^[0-9\+\-\s]+$/', 'unique:pestanas,contact'],
            'description'    => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z0-9\s\.\,\-]+$/'],
            'status'         => 'required|string|max:30',
        ], [
            'subdistrict_id.required' => 'Kecamatan wajib dipilih.',
            'village_id.required'     => 'Desa/Kelurahan wajib dipilih.',
            'name.required'           => 'Nama Pimpinan/Kepala Pondok wajib diisi.',
            'name.max'                => 'Nama maksimal 100 karakter.',
            'name.regex'              => 'Nama hanya boleh berisi huruf, angka, titik, koma, dan tanda petik.',
            'name.unique'             => 'Nama Pimpinan ini sudah terdaftar. Hindari data ganda.',
            'address.required'        => 'Alamat lengkap wajib diisi.',
            'address.max'             => 'Alamat maksimal 255 karakter.',
            'address.regex'           => 'Alamat mengandung simbol yang tidak diizinkan.',
            'contact.required'        => 'Nomor telepon wajib diisi.',
            'contact.max'             => 'Nomor telepon maksimal 13 digit.',
            'contact.regex'           => 'Nomor telepon hanya boleh berisi angka, spasi, plus (+), atau strip (-).',
            'contact.unique'          => 'Nomor telepon ini sudah terdaftar pada pesantren lain.',
            'description.required'    => 'Deskripsi/Keterangan wajib diisi.',
            'description.max'         => 'Deskripsi maksimal 255 karakter.',
            'description.regex'       => 'Deskripsi hanya boleh berisi huruf, angka, spasi, titik, koma, dan strip.',
            'status.required'         => 'Status Pestana wajib dipilih.',
        ]);

        // Otomatisasi Uppercase untuk Nama Pimpinan
        $validated['name'] = strtoupper($validated['name']);

        Pestana::create($validated);

        return redirect()
            ->route('pestana.index')
            ->with('success', 'Data Pestana berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $pestana = Pestana::findOrFail($id);
        $subdistricts = Subdistrict::orderBy('name', 'asc')->get();
        $villages = Village::orderBy('name', 'asc')->get();

        return view('admin.prabencana.pestana.edit', compact('pestana', 'subdistricts', 'villages'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'subdistrict_id' => 'required|exists:sub_districts,id',
            'village_id'     => 'required|exists:villages,id',
            // Pengecualian ID saat update agar tidak bentrok unique name
            'name'           => ['required', 'string', 'max:100', 'regex:/^[a-zA-Z0-9\s\.\,\']+$/', 'unique:pestanas,name,' . $id],
            'address'        => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z0-9\s\.\,\-\/]+$/'],
            // Pengecualian ID saat update agar tidak bentrok unique contact
            'contact'        => ['required', 'string', 'max:13', 'regex:/^[0-9\+\-\s]+$/', 'unique:pestanas,contact,' . $id],
            'description'    => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z0-9\s\.\,\-]+$/'],
            'status'         => 'required|string|max:30',
        ], [
            'subdistrict_id.required' => 'Kecamatan wajib dipilih.',
            'village_id.required'     => 'Desa/Kelurahan wajib dipilih.',
            'name.required'           => 'Nama Pimpinan/Kepala Pondok wajib diisi.',
            'name.max'                => 'Nama maksimal 100 karakter.',
            'name.regex'              => 'Nama hanya boleh berisi huruf, angka, titik, koma, dan tanda petik.',
            'name.unique'             => 'Nama Pimpinan ini sudah terdaftar. Hindari data ganda.',
            'address.required'        => 'Alamat lengkap wajib diisi.',
            'address.max'             => 'Alamat maksimal 255 karakter.',
            'address.regex'           => 'Alamat mengandung simbol yang tidak diizinkan.',
            'contact.required'        => 'Nomor telepon wajib diisi.',
            'contact.max'             => 'Nomor telepon maksimal 13 digit.',
            'contact.regex'           => 'Nomor telepon hanya boleh berisi angka, spasi, plus (+), atau strip (-).',
            'contact.unique'          => 'Nomor telepon ini sudah terdaftar pada pesantren lain.',
            'description.required'    => 'Deskripsi/Keterangan wajib diisi.',
            'description.max'         => 'Deskripsi maksimal 255 karakter.',
            'description.regex'       => 'Deskripsi hanya boleh berisi huruf, angka, spasi, titik, koma, dan strip.',
            'status.required'         => 'Status Pestana wajib dipilih.',
        ]);

        // Otomatisasi Uppercase untuk Nama Pimpinan
        $validated['name'] = strtoupper($validated['name']);

        $pestana = Pestana::findOrFail($id);
        $pestana->update($validated);

        return redirect()
            ->route('pestana.index')
            ->with('success', 'Data Pestana berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $pestana = Pestana::findOrFail($id);
        $pestana->delete();

        return redirect()
            ->route('pestana.index')
            ->with('success', 'Data Pestana berhasil dihapus.');
    }
}