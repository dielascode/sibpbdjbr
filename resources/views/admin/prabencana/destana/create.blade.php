@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Tambah Destana" />

    <x-common.component-card title="Tambah Destana (Desa Tangguh Bencana)">
        @if (request()->query('upload_error') === 'file_too_large')
            <p role="alert"
                class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700 dark:bg-red-500/10 dark:text-red-400">
                Ukuran file SK tidak boleh lebih dari 2MB. Silakan pilih file yang lebih kecil.
            </p>
        @endif

        <form action="{{ route('destana.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- BUNGKUS GRID DIBUKA -->
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                {{-- Village ID (Desa/Kelurahan) - Standalone Searchable --}}
                <div class="relative" id="desa-wrapper">
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Desa / Kelurahan <span class="text-red-500">*</span>
                    </label>

                    {{-- Input hidden untuk dikirim ke Controller (misal: 'desa_id' atau 'village_id') --}}
                    <input type="hidden" name="village_id" id="hidden_village_id" value="{{ old('village_id') }}">

                    {{-- Input text untuk interaksi user (mengetik/mencari) --}}
                    <input type="text" id="search_village" autocomplete="off" placeholder="-- Ketik / Pilih Desa --"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('village_id') border-red-500 @enderror">

                    {{-- Dropdown List --}}
                    <ul id="village_list"
                        class="absolute z-50 w-full bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg shadow-lg mt-1 hidden max-h-60 overflow-y-auto">
                        {{-- Asumsi Controller sudah mengirimkan variabel $villages (Semua desa di Jember) --}}
                        @foreach ($villages as $village)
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
                {{-- Leader Name --}}
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Nama Pimpinan / Kepala Desa
                    </label>
                    <!-- Maxlength diperlebar ke 50, dan regex disesuaikan agar menerima titik/koma -->
                    <input type="text" name="leader_name" value="{{ old('leader_name') }}" required minlength="1"
                        maxlength="50" pattern="[a-zA-Z\s.,']+"
                        title="Nama hanya boleh berisi huruf, spasi, titik, koma, dan tanda kutip"
                        oninput="this.value = this.value.replace(/[^a-zA-Z\s.,']/g, '')"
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
                    <input type="text" name="phone_number" value="{{ old('phone_number') }}" required inputmode="numeric"
                        minlength="10" maxlength="13" pattern="[0-9]{10,13}"
                        title="Nomor telepon harus berupa angka (10-13 digit)"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="Contoh: 081234567890"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                    @error('phone_number')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Upload SK --}}
                <div>
                    <label for="file_sk" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Upload SK Prabencana (PDF, maksimal 2MB)
                    </label>

                    <div
                        class="rounded-lg border border-gray-300 bg-gray-50 p-2.5 dark:border-gray-700 dark:bg-gray-800 shadow-sm">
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

            </div>
            <!-- BUNGKUS GRID DITUTUP DI SINI -->

            {{-- Button Container (Berada di luar grid agar bisa sejajar memanjang di bawah dan menempel ke kanan) --}}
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

        {{-- Logika Js Pencarian Desa --}}
        <script>
            document.addEventListener('DOMContentLoaded', function() {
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
                searchVillage.addEventListener('focus', function() {
                    villageListWrapper.classList.remove('hidden');
                });

                // 3. Logika Pencarian/Filtering
                searchVillage.addEventListener('input', function() {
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
                    item.addEventListener('click', function() {
                        searchVillage.value = this.dataset.name;
                        hiddenVillage.value = this.dataset.id;
                        villageListWrapper.classList.add('hidden');
                    });
                });

                // 5. UX: Tutup dropdown jika user klik di area luar
                document.addEventListener('click', function(e) {
                    const wrapper = document.getElementById('desa-wrapper');
                    if (wrapper && !wrapper.contains(e.target)) {
                        villageListWrapper.classList.add('hidden');

                        // Kembalikan teks jika user tidak memilih dari list
                        const currentSelected = Array.from(villageListItems).find(item => item.dataset.id ===
                            hiddenVillage.value);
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
