<?php

namespace App\Http\Controllers;

use App\Models\Destana;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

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
        $request->merge([
            'leader_name' => strtoupper((string) $request->input('leader_name', '')),
        ]);

        $validated = $request->validate([
            'village_id' => 'required|exists:villages,id',
            'leader_name' => ['required', 'string', "regex:/^[A-Z\\s.,']+$/", 'min:1', 'max:50', 'unique:destanas,leader_name'],
            'phone_number' => 'required|digits_between:10,13',
            'file_sk' => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
        ], [
            'village_id.required' => 'Desa wajib dipilih.',
            'village_id.exists' => 'Desa yang dipilih tidak valid.',

            'leader_name.required' => 'Nama Kepala Desa / Ketua wajib diisi.',
            'leader_name.regex' => 'Nama hanya boleh berisi huruf, spasi, titik, koma, dan tanda kutip.',
            'leader_name.min' => 'Nama minimal terdiri dari 1 karakter.',
            'leader_name.max' => 'Nama maksimal terdiri dari 50 karakter.',
            'leader_name.unique' => 'Nama tersebut sudah terdaftar di sistem.',

            'phone_number.required' => 'Nomor telepon wajib diisi.',
            'phone_number.digits_between' => 'Nomor telepon harus berupa angka murni dengan panjang 10 hingga 13 digit.',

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

        $request->merge([
            'leader_name' => strtoupper((string) $request->input('leader_name', '')),
        ]);

        $validated = $request->validate([
            'village_id' => 'required|exists:villages,id',
            'leader_name' => ['required', 'string', "regex:/^[A-Z\\s.,']+$/", 'min:1', 'max:50', 'unique:destanas,leader_name,'.$id],
            'phone_number' => 'required|digits_between:10,13',
            'file_sk' => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
        ], [
            'village_id.required' => 'Desa wajib dipilih.',
            'file_sk.max' => 'Ukuran file SK tidak boleh lebih dari 2MB.',
            'file_sk.mimes' => 'File SK harus berupa PDF.',
            'file_sk.uploaded' => 'Ukuran file SK tidak boleh lebih dari 2MB.',

            'leader_name.required' => 'Nama Kepala Desa / Ketua wajib diisi.',
            'leader_name.regex' => 'Nama hanya boleh berisi huruf, spasi, titik, koma, dan tanda kutip.',
            'leader_name.min' => 'Nama minimal terdiri dari 1 karakter.',
            'leader_name.max' => 'Nama maksimal terdiri dari 50 karakter.',
            'leader_name.unique' => 'Nama tersebut sudah terdaftar di sistem.',

            'phone_number.required' => 'Nomor telepon wajib diisi.',
            'phone_number.digits_between' => 'Nomor telepon harus berupa angka murni dengan panjang 10 hingga 13 digit.',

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
     * Menampilkan file SK Destana secara aman.
     */
    public function sk(Destana $destana): BinaryFileResponse
    {
        abort_if(blank($destana->file_sk), 404);

        $path = ltrim(preg_replace('#^(?:public/|storage/)#', '', (string) $destana->file_sk), '/');

        foreach (['public', 'local'] as $diskName) {
            $disk = Storage::disk($diskName);
            if ($disk->exists($path)) {
                return response()->file($disk->path($path), [
                    'Content-Disposition' => 'inline; filename="'.basename($path).'"',
                ]);
            }
        }

        abort(404);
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
