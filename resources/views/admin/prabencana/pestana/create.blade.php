@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Tambah Pestana" />

    <x-common.component-card title="Tambah Pestana (Pesantren Tangguh Bencana)">
        <form action="{{ route('pestana.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                {{-- Subdistrict ID (Kecamatan) --}}
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Kecamatan <span class="text-red-500">*</span>
                    </label>
                    <select name="subdistrict_id" required
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="">-- Pilih Kecamatan --</option>
                        @foreach ($subdistricts as $subdistrict)
                            <option value="{{ $subdistrict->id }}"
                                {{ old('subdistrict_id') == $subdistrict->id ? 'selected' : '' }}>
                                {{ $subdistrict->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('subdistrict_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Village ID (Desa) --}}
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Desa / Kelurahan <span class="text-red-500">*</span>
                    </label>
                    <select name="village_id" required
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="">-- Pilih Desa --</option>
                        @foreach ($villages as $village)
                            <option value="{{ $village->id }}" {{ old('village_id') == $village->id ? 'selected' : '' }}>
                                {{ $village->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('village_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Leader Name (Nama Pimpinan) -> Sesuai dengan kolom 'name' di Controller & DB --}}
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Nama Pimpinan / Kepala Pondok <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" required maxlength="100"
                        placeholder="Masukkan nama pimpinan"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                    <p class="text-gray-400 text-xs mt-1">Maksimal 100 karakter (tanpa simbol terlarang).</p>
                    @error('name')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Phone Number (Kontak) --}}
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Nomor Telepon <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="contact" value="{{ old('contact') }}" required maxlength="15"
                        placeholder="Contoh: 081234567890"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                    <p class="text-gray-400 text-xs mt-1">Maksimal 15 digit (angka, plus, atau strip).</p>
                    @error('contact')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Address (Alamat) --}}
                <div class="md:col-span-2">
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Alamat Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="address" value="{{ old('address') }}" required maxlength="255"
                        placeholder="Masukkan alamat lengkap pesantren"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                    <p class="text-gray-400 text-xs mt-1">Maksimal 255 karakter.</p>
                    @error('address')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description (Deskripsi) --}}
                <div class="md:col-span-2">
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Deskripsi / Keterangan <span class="text-red-500">*</span>
                    </label>
                    <textarea name="description" rows="4" required maxlength="255" placeholder="Masukkan deskripsi mengenai pestana ini"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">{{ old('description') }}</textarea>
                    <p class="text-gray-400 text-xs mt-1">Maksimal 255 karakter.</p>
                    @error('description')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status --}}
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Status Pestana <span class="text-red-500">*</span>
                    </label>
                    <select name="status" required
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="">-- Pilih Status --</option>
                        <option value="Pratama" {{ old('status') == 'Pratama' ? 'selected' : '' }}>Pratama</option>
                        <option value="Madya" {{ old('status') == 'Madya' ? 'selected' : '' }}>Madya</option>
                        <option value="Utama" {{ old('status') == 'Utama' ? 'selected' : '' }}>Utama</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Button --}}
            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('pestana.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/[0.03]">
                    Batal
                </a>

                <button type="submit"
                    class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
                    Simpan
                </button>
            </div>
        </form>
    </x-common.component-card>
@endsection