@extends('layouts.app')

@section('content')
<x-common.page-breadcrumb pageTitle="Tambah Destana" />

<x-common.component-card title="Tambah Destana (Desa Tangguh Bencana)">
    <form action="{{ route('destana.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            {{-- Village ID (Desa) --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Desa
                </label>
                <select name="village_id" required
                    class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                    <option value="">-- Pilih Desa --</option>
                    {{-- Asumsi data $villages dikirim dari DestanaController --}}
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

            {{-- Leader Name --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Nama Pimpinan / Kepala Desa
                </label>
                {{-- Ditambahkan: maxlength="15", class "uppercase", pattern, dan filter oninput --}}
                <input type="text" name="leader_name" value="{{ old('leader_name') }}" required 
                    minlength="1" maxlength="15" 
                    pattern="[a-zA-Z\s]+" 
                    title="Nama hanya boleh berisi huruf dan spasi"
                    oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')"
                    placeholder="Masukkan nama pimpinan"
                    class="uppercase dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                @error('leader_name')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Phone Number --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Nomor Telepon
                </label>
                {{-- Ditambahkan: inputmode, minlength, maxlength, pattern, dan filter oninput --}}
                <input type="text" name="phone_number" value="{{ old('phone_number') }}" required 
                    inputmode="numeric" 
                    minlength="10" maxlength="13" 
                    pattern="[0-9]{10,13}" 
                    title="Nomor telepon harus berupa angka (10-13 digit)"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                    placeholder="Contoh: 081234567890"
                    class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                @error('phone_number')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
                        {{-- Status --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Status Destana
                </label>
                <select name="status" required
                    class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                    <option value="">-- Pilih Status --</option>
                    <option value="Tanggap" {{ old('status') == 'Tanggap' ? 'selected' : '' }}>Tanggap</option>
                    <option value="Tangkas" {{ old('status') == 'Tangkas' ? 'selected' : '' }}>Tangkas</option>
                    <option value="Tangguh" {{ old('status') == 'Tangguh' ? 'selected' : '' }}>Tangguh</option>
                </select>
                @error('status')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- Button --}}
        <div class="flex justify-end gap-3 mt-6">
            <a href="{{ route('destana.index') }}"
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