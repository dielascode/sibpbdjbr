@extends('layouts.app')

@section('content')
<x-common.page-breadcrumb pageTitle="Tambah Destana" />

<x-common.component-card title="Tambah Destana (Desa Tangguh Bencana)">
    @if (request()->query('upload_error') === 'file_too_large')
        <p role="alert" class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700 dark:bg-red-500/10 dark:text-red-400">
            Ukuran file SK tidak boleh lebih dari 2MB. Silakan pilih file yang lebih kecil.
        </p>
    @endif

    <form action="{{ route('destana.store') }}" method="POST" enctype="multipart/form-data">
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

<div class="mt-5">
    <label for="file_sk" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
        Upload SK Prabencana (PDF, maksimal 2MB)
    </label>
    
    <!-- Tambahan wrapper kotak (shade/border) di sini -->
    <div class="rounded-lg border border-gray-300 bg-gray-50 p-2.5 dark:border-gray-700 dark:bg-gray-800 shadow-sm">
        <input type="file" name="file_sk" id="file_sk" accept=".pdf,application/pdf"
            class="block w-full text-sm text-gray-600 dark:text-gray-300 
                file:mr-4 file:rounded-md file:border-0 
            file:bg-blue-50 file:px-4 file:py-2 
                file:text-sm file:font-semibold file:text-blue-700 
                hover:file:bg-blue-100 cursor-pointer focus:outline-none">
    </div>

    @error('file_sk')
        <p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>
    @enderror
    <p id="file-sk-size-error" class="mt-1.5 hidden text-sm text-red-500">
        Ukuran file SK tidak boleh lebih dari 2MB.
    </p>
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

@push('scripts')
    <script>
        const fileSkInput = document.getElementById('file_sk');
        const fileSkSizeError = document.getElementById('file-sk-size-error');

        fileSkInput?.addEventListener('change', () => {
            const file = fileSkInput.files[0];
            const exceedsSizeLimit = file && file.size > 2 * 1024 * 1024;

            fileSkSizeError.classList.toggle('hidden', !exceedsSizeLimit);

            if (exceedsSizeLimit) {
                fileSkInput.value = '';
            }
        });
    </script>
@endpush
@endsection