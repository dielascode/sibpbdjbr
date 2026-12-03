@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-2xl p-6">
    <div class="mb-6">
        <a href="{{ route('organization-structures.index') }}" class="text-sm font-medium text-blue-600 hover:underline">
            &larr; Kembali ke Daftar Struktur
        </a>
        <h1 class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">Edit Struktur Organisasi</h1>
    </div>

    <form action="{{ route('organization-structures.update', $organizationStructure) }}" method="POST"
          class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-700 dark:bg-slate-800">
        @csrf
        @method('PUT')

        <div>
            <label for="tier" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">Level Hierarki</label>
            <select name="tier" id="tier" required
                    class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none dark:border-slate-600 dark:bg-slate-900 dark:text-white">
                <option value="2" {{ old('tier', $organizationStructure->tier) == 2 ? 'selected' : '' }}>Tier 2 — Sekretariat / Bidang</option>
                <option value="1" {{ old('tier', $organizationStructure->tier) == 1 ? 'selected' : '' }}>Tier 1 — Pimpinan Utama (Kepala Badan)</option>
            </select>
            @error('tier') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="unit_name" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">
                Label Utama Kotak <span class="text-rose-500">*</span>
            </label>
            <input type="text" name="unit_name" id="unit_name"
                   value="{{ old('unit_name', $organizationStructure->unit_name) }}"
                   maxlength="100" required
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none dark:border-slate-600 dark:bg-slate-900 dark:text-white">
            @error('unit_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="position_title" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">
                Nama Jabatan / Sub-Bidang
            </label>
            <input type="text" name="position_title" id="position_title"
                   value="{{ old('position_title', $organizationStructure->position_title) }}"
                   maxlength="150"
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none dark:border-slate-600 dark:bg-slate-900 dark:text-white">
            @error('position_title') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="official_name" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">
                Nama Pejabat <span class="text-rose-500">*</span>
            </label>
            <input type="text" name="official_name" id="official_name"
                   value="{{ old('official_name', $organizationStructure->official_name) }}"
                   maxlength="150" required
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none dark:border-slate-600 dark:bg-slate-900 dark:text-white">
            @error('official_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="sort_order" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">Urutan Kiri ke Kanan</label>
                <input type="number" name="sort_order" id="sort_order"
                       value="{{ old('sort_order', $organizationStructure->sort_order) }}"
                       min="1" max="50" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none dark:border-slate-600 dark:bg-slate-900 dark:text-white">
                @error('sort_order') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center pt-7">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                       {{ old('is_active', $organizationStructure->is_active) ? 'checked' : '' }}
                       class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                <label for="is_active" class="ml-2 text-sm font-medium text-slate-700 dark:text-slate-200">Tampilkan di Halaman Publik</label>
            </div>
        </div>

        <div class="flex justify-end gap-3 border-t border-slate-200 pt-4 dark:border-slate-700">
            <a href="{{ route('organization-structures.index') }}"
               class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-600 dark:text-slate-200">
                Batal
            </a>
            <button type="submit"
                    class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                Perbarui Data
            </button>
        </div>
    </form>
</div>
@endsection
