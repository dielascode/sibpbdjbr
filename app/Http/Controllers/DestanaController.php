<?php

namespace App\Http\Controllers;

use App\Models\Destana;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DestanaController extends Controller
{
    /**
     * Menampilkan daftar data Destana.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $destana = Destana::with('village')
            ->when($search, function ($query) use ($search) {
                $query->where('leader_name', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%")
                    ->orWhereHas('village', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->paginate(10);

        return view('admin.prabencana.destana.index', compact('destana'));
    }

    /**
     * Menampilkan form untuk menambah data Destana baru.
     */
    public function create()
    {
        $villages = Village::orderBy('name', 'asc')->get();

        return view('admin.prabencana.destana.create', compact('villages'));
    }

    /**
     * Menyimpan data Destana baru ke database.
     */
    public function store(Request $request)
    {
        // Ubah input leader_name menjadi UPPERCASE sebelum di validasi
        $request->merge([
            'leader_name' => strtoupper($request->leader_name),
        ]);

        $validated = $request->validate([
            'village_id' => 'required|exists:villages,id',
            // Update: min:1 dan max:15
            'leader_name' => 'required|string|regex:/^[A-Z\s]+$/|min:1|max:15|unique:destanas,leader_name',
            'phone_number' => 'required|digits_between:10,13',
            'status' => 'required|in:Tanggap,Tangkas,Tangguh',
            'file_sk' => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
        ], [
            'village_id.required' => 'Desa wajib dipilih.',
            'village_id.exists' => 'Desa yang dipilih tidak valid.',

            'leader_name.required' => 'Nama Kepala Desa / Ketua wajib diisi.',
            'leader_name.regex' => 'Nama hanya boleh berisi huruf dan spasi (tanpa simbol/angka).',
            'leader_name.min' => 'Nama minimal terdiri dari 1 karakter.',
            'leader_name.max' => 'Nama maksimal terdiri dari 15 karakter.',
            'leader_name.unique' => 'Nama tersebut sudah terdaftar di sistem.',

            'phone_number.required' => 'Nomor telepon wajib diisi.',
            'phone_number.digits_between' => 'Nomor telepon harus berupa angka murni dengan panjang 10 hingga 13 digit.',

            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Pilihan status tidak valid.',
            'file_sk.mimes' => 'File SK harus berupa PDF.',
            'file_sk.max' => 'Ukuran file SK tidak boleh lebih dari 2MB.',
            'file_sk.uploaded' => 'Ukuran file SK tidak boleh lebih dari 2MB.',
        ]);

        if ($request->hasFile('file_sk')) {
            $filePath = $request->file('file_sk')->store('destana/sk', 'public');

            if ($filePath === false) {
                throw new RuntimeException('File SK Destana gagal disimpan.');
            }

            $validated['file_sk'] = $filePath;
        }

        Destana::create($validated);

        return redirect()
            ->route('destana.index')
            ->with('success', 'Data Destana berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit data Destana.
     */
    public function edit(string $id)
    {
        $destana = Destana::findOrFail($id);
        $villages = Village::orderBy('name', 'asc')->get();

        return view('admin.prabencana.destana.edit', compact('destana', 'villages'));
    }

    /**
     * Memperbarui data Destana di database.
     */
    public function update(Request $request, string $id)
    {
        $destana = Destana::findOrFail($id);

        // Ubah input leader_name menjadi UPPERCASE sebelum di validasi
        $request->merge([
            'leader_name' => strtoupper($request->leader_name),
        ]);

        $validated = $request->validate([
            'village_id' => 'required|exists:villages,id',
            'leader_name' => 'required|string|regex:/^[A-Z\s]+$/|min:1|max:15|unique:destanas,leader_name,'.$id,
            'phone_number' => 'required|digits_between:10,13',
            'status' => 'required|in:Tanggap,Tangkas,Tangguh',
            'file_sk' => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
        ], [
            'village_id.required' => 'Desa wajib dipilih.',
            'file_sk.max' => 'Ukuran file SK tidak boleh lebih dari 2MB.',
            'file_sk.mimes' => 'File SK harus berupa PDF.',
            'file_sk.uploaded' => 'Ukuran file SK tidak boleh lebih dari 2MB.',

            'leader_name.required' => 'Nama Kepala Desa / Ketua wajib diisi.',
            'leader_name.regex' => 'Nama hanya boleh berisi huruf dan spasi (tanpa simbol/angka).',
            'leader_name.min' => 'Nama minimal terdiri dari 1 karakter.',
            'leader_name.max' => 'Nama maksimal terdiri dari 15 karakter.',
            'leader_name.unique' => 'Nama tersebut sudah terdaftar di sistem.',

            'phone_number.required' => 'Nomor telepon wajib diisi.',
            'phone_number.digits_between' => 'Nomor telepon harus berupa angka murni dengan panjang 10 hingga 13 digit.',

            'status.required' => 'Status wajib dipilih.',
        ]);

        $oldFilePath = $destana->file_sk;

        if ($request->hasFile('file_sk')) {
            $filePath = $request->file('file_sk')->store('destana/sk', 'public');

            if ($filePath === false) {
                throw new RuntimeException('File SK Destana gagal disimpan.');
            }

            $validated['file_sk'] = $filePath;
        }

        $destana->update($validated);

        if (isset($validated['file_sk']) && $oldFilePath && $oldFilePath !== $validated['file_sk']) {
            Storage::disk('public')->delete($oldFilePath);
        }

        return redirect()
            ->route('destana.index')
            ->with('success', 'Data Destana berhasil diperbarui.');
    }

    /**
     * Menghapus data Destana dari database.
     */
    public function destroy(string $id)
    {
        $destana = Destana::findOrFail($id);
        $destana->delete();

        return redirect()
            ->route('destana.index')
            ->with('success', 'Data Destana berhasil dihapus.');
    }
}
