<?php

namespace App\Http\Controllers;

use App\Models\Tools;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ToolsController extends Controller
{
    public function index()
    {
        $tools = Tools::latest()->get();

        return view('admin.tools.index', compact('tools'));
    }

    public function create()
    {
        return view('admin.tools.create');
    }

    public function store(Request $request)
    {
        $messages = [
            'name.required'  => 'Nama peralatan wajib diisi.',
            'name.regex'     => 'Nama peralatan hanya boleh berisi huruf dan spasi (tidak boleh angka atau simbol).',
            'name.unique'    => 'Nama peralatan sudah terdaftar di sistem (duplikat).',
            'qty.required'   => 'Jumlah unit wajib diisi.',
            'qty.integer'    => 'Jumlah unit harus berupa bilangan bulat.',
            'qty.min'        => 'Jumlah unit minimal 0.',
            'qty.max'        => 'Jumlah unit maksimal 1000.',
            'status.in'      => 'Status yang dipilih tidak valid.',
            'condition.in'   => 'Kondisi yang dipilih tidak valid.',
        ];

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z\s]+$/',
                'unique:tools,name',
            ],
            'qty' => [
                'required',
                'integer',
                'min:0',
                'max:1000',
            ],
            'status' => [
                'required',
                'in:tersedia,kosong',
            ],
            'condition' => [
                'required',
                'in:baik,rusak',
            ],
        ], $messages);

        try {
            Tools::create($validated);

            return redirect()
                ->route('tools.index')
                ->with('success', 'Data peralatan berhasil disimpan.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan data peralatan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $tools = Tools::findOrFail($id);

        return view('admin.tools.edit', compact('tools'));
    }

    public function update(Request $request, $id)
    {
        $messages = [
            'name.required'  => 'Nama peralatan wajib diisi.',
            'name.regex'     => 'Nama peralatan hanya boleh berisi huruf dan spasi (tidak boleh angka atau simbol).',
            'name.unique'    => 'Nama peralatan sudah digunakan oleh data lain.',
            'qty.required'   => 'Jumlah unit wajib diisi.',
            'qty.integer'    => 'Jumlah unit harus berupa bilangan bulat.',
            'qty.min'        => 'Jumlah unit minimal 0.',
            'qty.max'        => 'Jumlah unit maksimal 1000.',
            'status.in'      => 'Status yang dipilih tidak valid.',
            'condition.in'   => 'Kondisi yang dipilih tidak valid.',
        ];

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z\s]+$/',
                Rule::unique('tools', 'name')->ignore($id),
            ],
            'qty' => [
                'required',
                'integer',
                'min:0',
                'max:1000',
            ],
            'status' => [
                'required',
                'in:tersedia,kosong',
            ],
            'condition' => [
                'required',
                'in:baik,rusak',
            ],
        ], $messages);

        try {
            $tools = Tools::findOrFail($id);
            $tools->update($validated);

            return redirect()
                ->route('tools.index')
                ->with('success', 'Data peralatan berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui data peralatan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $tools = Tools::findOrFail($id);
            $tools->delete();

            return redirect()
                ->route('tools.index')
                ->with('success', 'Data peralatan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()
                ->route('tools.index')
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}