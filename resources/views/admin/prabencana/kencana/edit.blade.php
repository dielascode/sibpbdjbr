@extends('layouts.app')

@section('content')
<x-common.page-breadcrumb pageTitle="Edit Kencana" />

<x-common.component-card title="Edit Data Kencana (Kecamatan Tangguh Bencana)">
    <form action="{{ route('kencana.update', $kencana->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            {{-- Subdistrict ID (Kecamatan) --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Kecamatan <span class="text-red-500">*</span>
                </label>
                <select name="subdistrict_id" required
                    class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                    <option value="">-- Pilih Kecamatan --</option>
                    @foreach($subdistricts as $subdistrict)
                        <option value="{{ $subdistrict->id }}" {{ old('subdistrict_id', $kencana->subdistrict_id) == $subdistrict->id ? 'selected' : '' }}>
                            {{ $subdistrict->name ?? 'Kecamatan ' . $subdistrict->id }}
                        </option>
                    @endforeach
                </select>
                @error('subdistrict_id')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Activity Name --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Nama Aktivitas <span class="text-red-500">*</span>
                </label>
                <input type="text" name="activity_name" value="{{ old('activity_name', $kencana->activity_name) }}" required 
                    maxlength="100" 
                    placeholder="Contoh: Simulasi Evakuasi Banjir"
                    class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-500">Hanya huruf, angka, spasi, titik, koma, dan strip (Maksimal 100 Karakter).</p>
                @error('activity_name')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Status --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Status <span class="text-red-500">*</span>
                </label>
                <select name="status" required
                    class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                    <option value="Perencanaan" {{ old('status', $kencana->status) == 'Perencanaan' ? 'selected' : '' }}>Perencanaan</option>
                    <option value="Sedang Berjalan" {{ old('status', $kencana->status) == 'Sedang Berjalan' ? 'selected' : '' }}>Sedang Berjalan</option>
                    <option value="Selesai" {{ old('status', $kencana->status) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
                @error('status')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description --}}
            <div class="col-span-1 md:col-span-2">
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Deskripsi (Opsional)
                </label>
                <textarea name="desc" rows="4" maxlength="255" 
                    placeholder="Jelaskan detail aktivitas..."
                    class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">{{ old('desc', $kencana->desc) }}</textarea>
                <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-500">Hanya huruf, angka, spasi, titik, koma, dan strip (Maksimal 255 Karakter).</p>
                @error('desc')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- Buttons --}}
        <div class="flex justify-end gap-3 mt-6">
            <a href="{{ route('kencana.index') }}"
                class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/[0.03] transition">
                Batal
            </a>

            <button type="submit"
                class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600 transition">
                Simpan Perubahan
            </button>
        </div>
    </form>
</x-common.component-card>
@endsection