<?php

namespace App\Http\Controllers;

use App\Models\OrganizationStructure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrganizationStructureController extends Controller
{
    public function index(): View
    {
        $structures = OrganizationStructure::ordered()->get();

        return view('admin.organization-structures.index', compact('structures'));
    }

    public function create(): View
    {
        $nextOrder = (OrganizationStructure::where('tier', OrganizationStructure::TIER_DIVISION)->max('sort_order') ?? 0) + 1;

        return view('admin.organization-structures.create', compact('nextOrder'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateAndSanitize($request);

        DB::transaction(function () use ($validated) {
            // Pastikan hanya ada 1 Pimpinan Utama (Tier 1) yang aktif pada satu waktu
            if ((int) $validated['tier'] === OrganizationStructure::TIER_HEAD && $validated['is_active']) {
                OrganizationStructure::where('tier', OrganizationStructure::TIER_HEAD)
                    ->update(['is_active' => false]);
            }

            OrganizationStructure::create($validated);
        });

        return redirect()
            ->route('organization-structures.index')
            ->with('success', 'Data struktur organisasi berhasil ditambahkan.');
    }

    public function edit(OrganizationStructure $organizationStructure): View
    {
        return view('admin.organization-structures.edit', compact('organizationStructure'));
    }

    public function update(Request $request, OrganizationStructure $organizationStructure): RedirectResponse
    {
        $validated = $this->validateAndSanitize($request);

        DB::transaction(function () use ($validated, $organizationStructure) {
            if ((int) $validated['tier'] === OrganizationStructure::TIER_HEAD && $validated['is_active']) {
                OrganizationStructure::where('tier', OrganizationStructure::TIER_HEAD)
                    ->where('id', '!=', $organizationStructure->id)
                    ->update(['is_active' => false]);
            }

            $organizationStructure->update($validated);
        });

        return redirect()
            ->route('organization-structures.index')
            ->with('success', 'Data struktur organisasi berhasil diperbarui.');
    }

    public function destroy(OrganizationStructure $organizationStructure): RedirectResponse
    {
        // Cegah penghapusan simpul utama agar bagan publik tidak kehilangan puncak hierarki
        if ($organizationStructure->tier === OrganizationStructure::TIER_HEAD) {
            return redirect()
                ->route('organization-structures.index')
                ->with('error', 'Data pimpinan utama (Kepala Badan) tidak boleh dihapus, silakan ubah datanya saja.');
        }

        $organizationStructure->delete();

        return redirect()
            ->route('organization-structures.index')
            ->with('success', 'Unit struktur organisasi berhasil dihapus.');
    }

    /**
     * Membersihkan tag HTML dan memvalidasi seluruh input form secara ketat.
     */
    private function validateAndSanitize(Request $request): array
    {
        // 1. Bersihkan spasi berlebih dan hapus seluruh tag HTML/script berbahaya
        $request->merge([
            'unit_name' => $request->filled('unit_name')
                ? trim(strip_tags((string) $request->input('unit_name')))
                : null,
            'position_title' => $request->filled('position_title')
                ? trim(strip_tags((string) $request->input('position_title')))
                : null,
            'official_name' => $request->filled('official_name')
                ? trim(strip_tags((string) $request->input('official_name')))
                : null,
            'is_active' => $request->boolean('is_active'),
        ]);

        // 2. Validasi tipe data, panjang karakter, dan whitelist regex
        return $request->validate(
            [
                'tier' => ['required', 'integer', Rule::in([OrganizationStructure::TIER_HEAD, OrganizationStructure::TIER_DIVISION])],
                'unit_name' => [
                    'required',
                    'string',
                    'max:100',
                    'regex:/^[a-zA-Z0-9\s\-\&\(\)\.\,\/]+$/u',
                ],
                'position_title' => [
                    'nullable',
                    'string',
                    'max:150',
                    'regex:/^[a-zA-Z0-9\s\-\&\(\)\.\,\/]+$/u',
                ],
                'official_name' => [
                    'required',
                    'string',
                    'max:150',
                    // Mendukung huruf, spasi, titik, koma, tanda hubung, dan apostrof untuk nama & gelar
                    'regex:/^[a-zA-Z\s\.\,\-\'\`]+$/u',
                ],
                'sort_order' => ['required', 'integer', 'min:1', 'max:50'],
                'is_active' => ['required', 'boolean'],
            ],
            [
                'tier.in' => 'Level struktur tidak valid.',
                'unit_name.required' => 'Label utama kotak wajib diisi.',
                'unit_name.regex' => 'Label utama hanya boleh berisi huruf, angka, spasi, dan tanda baca standar.',
                'position_title.regex' => 'Nama jabatan/bidang mengandung karakter yang tidak diizinkan.',
                'official_name.required' => 'Nama pejabat wajib diisi.',
                'official_name.regex' => 'Nama pejabat hanya boleh berisi huruf, spasi, titik, koma, tanda hubung, atau apostrof.',
                'sort_order.min' => 'Urutan tampil minimal bernilai 1.',
                'sort_order.max' => 'Urutan tampil maksimal bernilai 50.',
            ]
        );
    }
}
