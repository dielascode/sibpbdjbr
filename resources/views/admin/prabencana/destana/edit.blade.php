@extends('layouts.app')

@section('content')
<x-common.page-breadcrumb pageTitle="Edit Destana" />

<x-common.component-card title="Edit Destana">
    {{-- Sesuaikan nama route dengan yang ada di web.php Anda --}}
    @if (request()->query('upload_error') === 'file_too_large')
        <p role="alert" class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700 dark:bg-red-500/10 dark:text-red-400">
            Ukuran file SK tidak boleh lebih dari 2MB. Silakan pilih file yang lebih kecil.
        </p>
    @endif

    <form action="{{ route('destana.update', $destana->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

{{-- Village ID (Desa/Kelurahan) - Standalone Searchable --}}
<div class="relative" id="desa-wrapper">
    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
        Desa / Kelurahan <span class="text-red-500">*</span>
    </label>

    {{-- Input hidden untuk dikirim ke Controller (misal: 'desa_id' atau 'village_id') --}}
    <input type="hidden"
    name="village_id"
    id="hidden_village_id"
    value="{{ old('village_id', $destana->village_id) }}">

    {{-- Input text untuk interaksi user (mengetik/mencari) --}}
    <input type="text" id="search_village" autocomplete="off" placeholder="-- Ketik / Pilih Desa --" 
        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('village_id') border-red-500 @enderror">

    {{-- Dropdown List --}}
    <ul id="village_list" class="absolute z-50 w-full bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg shadow-lg mt-1 hidden max-h-60 overflow-y-auto">
        {{-- Asumsi Controller sudah mengirimkan variabel $villages (Semua desa di Jember) --}}
        @foreach($villages as $village)
            <li data-id="{{ $village->id }}" data-name="{{ $village->name ?? 'Desa ' . $village->id }}" 
                class="px-4 py-2.5 text-sm text-gray-800 dark:text-white/90 hover:bg-gray-100 dark:hover:bg-gray-800 cursor-pointer transition-colors">
                {{ $village->name ?? 'Desa ' . $village->id }}
            </li>
        @endforeach
    </ul>

    @error('village_id')
        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
    @enderror
</div>
            {{-- Nama Kepala Desa / Ketua --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Nama Kepala Desa / Ketua
                </label>
                <input type="text" name="leader_name" value="{{ old('leader_name', $destana->leader_name) }}" required minlength="1" maxlength="50"
                    pattern="[a-zA-Z\s.,']+"
                    title="Nama hanya boleh berisi huruf, spasi, titik, koma, dan tanda kutip"
                    oninput="this.value = this.value.replace(/[^a-zA-Z\s.,']/g, '')"
                    placeholder="Masukkan nama ketua/kepala desa"
                    class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                @error('leader_name')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nomor Telepon --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Nomor Telepon
                </label>
                <input type="text" name="phone_number" value="{{ old('phone_number', $destana->phone_number) }}" required maxlength="20"
                    placeholder="Contoh: 08123456789"
                    class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                @error('phone_number')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

        </div>
{{-- File SK PRABENCANA --}}
<div class="mt-5">
    <label for="file_sk" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
        Ganti SK Prabencana (PDF, maksimal 2MB)
    </label>
    
    <div class="rounded-lg border border-gray-300 bg-gray-50 p-3 shadow-sm dark:border-gray-700 dark:bg-gray-800">
        {{-- Tampilan untuk SK yang sudah ada sebelumnya --}}
        @if ($destana->file_sk)
            <div class="mb-3 flex items-center justify-between rounded-md border border-gray-200 bg-white p-2.5 dark:border-gray-600 dark:bg-gray-700">
                <span class="text-sm text-gray-600 dark:text-gray-300">
                    File SK saat ini tersimpan
                </span>
                <a href="{{ route('destana.sk', [$destana->id, basename($destana->file_sk)]) }}" target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-700 hover:underline dark:text-blue-400 dark:hover:text-blue-300">
                    <svg class="mr-1.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    Lihat SK
                </a>
            </div>
        @endif

        {{-- Input untuk upload SK baru --}}
        <input type="file" name="file_sk" id="file_sk" accept=".pdf,application/pdf"
            class="block w-full cursor-pointer text-sm text-gray-600 focus:outline-none dark:text-gray-300 
                file:mr-4 file:rounded-md file:border-0 
                file:bg-blue-50 file:px-4 file:py-2 
                file:text-sm file:font-semibold file:text-blue-700 
                hover:file:bg-blue-100">
        
        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
            * Kosongkan jika tidak ingin mengganti SK saat ini.
        </p>
    </div>

    @error('file_sk')
        <p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>
    @enderror
    <p id="file-sk-size-error" class="mt-1.5 hidden text-sm text-red-500">
        Ukuran file SK tidak boleh lebih dari 2MB.
    </p>
</div>        </div>

        {{-- Button --}}
        <div class="flex justify-end gap-3 mt-6 px-5 pb-5">
            <a href="{{ route('destana.index') }}"
                class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/[0.03]">
                Batal
            </a>

            <button type="submit"
                class="rounded-lg bg-blue-500 px-5 py-2.5 text-sm font-medium text-white shadow-theme-xs hover:bg-blue-600 transition">
                Simpan Perubahan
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

    {{-- Logika JS Untuk Pencarian Desa --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
    const searchVillage = document.getElementById('search_village');
    const hiddenVillage = document.getElementById('hidden_village_id');
    const villageListWrapper = document.getElementById('village_list');
    const villageListItems = villageListWrapper.querySelectorAll('li');

    // 1. Inisialisasi: Jika ada old() value akibat error validasi
    const oldVillageId = hiddenVillage.value;
    if (oldVillageId) {
        const selectedItem = Array.from(villageListItems).find(item => item.dataset.id === oldVillageId);
        if (selectedItem) {
            searchVillage.value = selectedItem.dataset.name;
        }
    }

    // 2. Tampilkan dropdown saat input difokuskan
    searchVillage.addEventListener('focus', function () {
        villageListWrapper.classList.remove('hidden');
    });

    // 3. Logika Pencarian/Filtering
    searchVillage.addEventListener('input', function () {
        const filter = this.value.toLowerCase();
        villageListWrapper.classList.remove('hidden');

        villageListItems.forEach(item => {
            const textName = item.dataset.name.toLowerCase();
            if (textName.includes(filter)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });

    // 4. Aksi saat opsi desa dipilih
    villageListItems.forEach(item => {
        item.addEventListener('click', function () {
            searchVillage.value = this.dataset.name;
            hiddenVillage.value = this.dataset.id;
            villageListWrapper.classList.add('hidden');
        });
    });

    // 5. UX: Tutup dropdown jika user klik di area luar
    document.addEventListener('click', function (e) {
        const wrapper = document.getElementById('desa-wrapper');
        if (wrapper && !wrapper.contains(e.target)) {
            villageListWrapper.classList.add('hidden');
            
            // Kembalikan teks jika user tidak memilih dari list
            const currentSelected = Array.from(villageListItems).find(item => item.dataset.id === hiddenVillage.value);
            if (currentSelected) {
                searchVillage.value = currentSelected.dataset.name;
            } else {
                searchVillage.value = '';
                hiddenVillage.value = '';
            }
        }
    });
});
    </script>
@endpush
@endsection