<?php

namespace App\Http\Controllers;

use App\Models\CallCenter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CallCenterController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $callCenters = CallCenter::with('user')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                        ->orWhere('phone_number', 'like', '%' . $search . '%')
                        ->orWhere('address', 'like', '%' . $search . '%');
                });
            })
            ->latest()
            ->get();

        return view('admin.call_center.index', compact('callCenters'));
    }

    public function create()
    {
        return view('admin.call_center.create');
    }

    public function store(Request $request)
    {
        // Bersihkan simbol além angka dan '+' pada nomor telepon sebelum validasi
        if ($request->has('phone_number')) {
            $request->merge([
                'phone_number' => preg_replace('/[^0-9+]/', '', $request->input('phone_number'))
            ]);
        }

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:50',
                'regex:/^[a-zA-Z\s.,-]+$/'
            ],
            'phone_number' => [
                'required',
                'string',
                'min:8',
                'max:15',
                'unique:call_centers,phone_number',
                'regex:/^(?:\+62|62|0)[0-9]{7,13}$/'
            ],
            'address' => [
                'required',
                'string',
                'min:10',
                'max:255',
                'regex:/^[a-zA-Z0-9\s.,\/\-#]+$/',
                'regex:/^(?!.*[.,\/\-#]{2,}).*$/'
            ],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.min' => 'Nama minimal terdiri dari 3 karakter.',
            'name.max' => 'Nama maksimal 50 karakter.',
            'name.regex' => 'Nama hanya boleh berupa huruf, spasi, titik, koma, atau tanda hubung.',

            'phone_number.required' => 'Nomor telepon wajib diisi.',
            'phone_number.min' => 'Nomor telepon minimal 8 digit.',
            'phone_number.max' => 'Nomor telepon maksimal 15 digit.',
            'phone_number.unique' => 'Nomor telepon ini sudah terdaftar. Silakan gunakan nomor lain.',
            'phone_number.regex' => 'Format nomor telepon tidak valid (contoh: 08123456789 atau +628123456789).',

            'address.required' => 'Alamat wajib diisi.',
            'address.min' => 'Alamat minimal terdiri dari 10 karakter.',
            'address.max' => 'Alamat maksimal 255 karakter.',
            'address.regex' => 'Alamat hanya boleh berisi huruf, angka, spasi, dan tanda baca umum (. , / - #) serta tidak boleh berulang.'
        ]);

        try {
            $validated['user_id'] = Auth::id() ?? 2;
            CallCenter::create($validated);

            return redirect()
                ->route('call_centers.index')
                ->with('success', 'Data call center berhasil disimpan.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan sistem, data call center gagal disimpan.');
        }
    }

    public function edit($id)
    {
        $callCenter = CallCenter::findOrFail($id);

        return view('admin.call_center.edit', compact('callCenter'));
    }

    public function update(Request $request, $id)
    {
        $callCenter = CallCenter::findOrFail($id);

        // Bersihkan simbol selain angka dan '+' pada nomor telepon sebelum validasi
        if ($request->has('phone_number')) {
            $request->merge([
                'phone_number' => preg_replace('/[^0-9+]/', '', $request->input('phone_number'))
            ]);
        }

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:50',
                'regex:/^[a-zA-Z\s.,-]+$/'
            ],
            'phone_number' => [
                'required',
                'string',
                'min:8',
                'max:15',
                Rule::unique('call_centers', 'phone_number')->ignore($callCenter->id),
                'regex:/^(?:\+62|62|0)[0-9]{7,13}$/'
            ],
            'address' => [
                'required',
                'string',
                'min:10',
                'max:255',
                'regex:/^[a-zA-Z0-9\s.,\/\-#]+$/',
                'regex:/^(?!.*[.,\/\-#]{2,}).*$/'
            ],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.min' => 'Nama minimal terdiri dari 3 karakter.',
            'name.max' => 'Nama maksimal 50 karakter.',
            'name.regex' => 'Nama hanya boleh berupa huruf, spasi, titik, koma, atau tanda hubung.',

            'phone_number.required' => 'Nomor telepon wajib diisi.',
            'phone_number.min' => 'Nomor telepon minimal 8 digit.',
            'phone_number.max' => 'Nomor telepon maksimal 15 digit.',
            'phone_number.unique' => 'Nomor telepon ini sudah digunakan oleh data lain.',
            'phone_number.regex' => 'Format nomor telepon tidak valid (contoh: 08123456789 atau +628123456789).',

            'address.required' => 'Alamat wajib diisi.',
            'address.min' => 'Alamat minimal terdiri dari 10 karakter.',
            'address.max' => 'Alamat maksimal 255 karakter.',
            'address.regex' => 'Alamat hanya boleh berisi huruf, angka, spasi, dan tanda baca umum (. , / - #) serta tidak boleh berulang.'
        ]);

        try {
            $callCenter->update($validated);

            return redirect()
                ->route('call_centers.index')
                ->with('success', 'Data call center berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan sistem, data call center gagal diperbarui.');
        }
    }

    public function destroy($id)
    {
        try {
            $callCenter = CallCenter::findOrFail($id);
            $callCenter->delete();

            return redirect()
                ->route('call_centers.index')
                ->with('success', 'Data call center berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()
                ->route('call_centers.index')
                ->with('error', 'Data call center gagal dihapus.');
        }
    }
}