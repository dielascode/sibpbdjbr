@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Edit Kencana" />

    <x-common.component-card title="Edit Data Kencana (Kecamatan Tangguh Bencana)">
        <form action="{{ route('kencana.update', $kencana->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                {{-- Subdistrict ID (Kecamatan) - Searchable --}}
                <div class="relative" id="kecamatan-wrapper">
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Kecamatan <span class="text-red-500">*</span>
                    </label>

                    {{-- Input hidden ini yang akan dikirim ke Controller saat form disubmit --}}
                    <input type="hidden"
                        name="subdistrict_id"
                        id="hidden_subdistrict_id"
                        value="{{ old('subdistrict_id', $kencana->subdistrict_id) }}">

                    {{-- Input text untuk interaksi user (mengetik/mencari) --}}
                    <input type="text" id="search_subdistrict" autocomplete="off"
                        placeholder="-- Ketik / Pilih Kecamatan --"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('subdistrict_id') border-red-500 @enderror">

                    {{-- Dropdown List yang muncul saat input di-klik atau diketik --}}
                    <ul id="subdistrict_list"
                        class="absolute z-50 w-full bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg shadow-lg mt-1 hidden max-h-60 overflow-y-auto">
                        @foreach ($subdistricts as $subdistrict)
                            <li data-id="{{ $subdistrict->id }}"
                                data-name="{{ $subdistrict->name ?? 'Kecamatan ' . $subdistrict->id }}"
                                class="px-4 py-2.5 text-sm text-gray-800 dark:text-white/90 hover:bg-gray-100 dark:hover:bg-gray-800 cursor-pointer transition-colors">
                                {{ $subdistrict->name ?? 'Kecamatan ' . $subdistrict->id }}
                            </li>
                        @endforeach
                    </ul>

                    @error('subdistrict_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Activity Name --}}
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Nama Aktivitas <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="activity_name" value="{{ old('activity_name', $kencana->activity_name) }}"
                        required maxlength="100" placeholder="Contoh: Simulasi Evakuasi Banjir"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                    <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-500">Hanya huruf, angka, spasi, titik, koma, dan
                        strip (Maksimal 100 Karakter).</p>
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
                        <option value="Perencanaan"
                            {{ old('status', $kencana->status) == 'Perencanaan' ? 'selected' : '' }}>Perencanaan</option>
                        <option value="Sedang Berjalan"
                            {{ old('status', $kencana->status) == 'Sedang Berjalan' ? 'selected' : '' }}>Sedang Berjalan
                        </option>
                        <option value="Selesai" {{ old('status', $kencana->status) == 'Selesai' ? 'selected' : '' }}>
                            Selesai</option>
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
                    <textarea name="desc" rows="4" maxlength="255" placeholder="Jelaskan detail aktivitas..."
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">{{ old('desc', $kencana->desc) }}</textarea>
                    <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-500">Hanya huruf, angka, spasi, titik, koma, dan
                        strip (Maksimal 255 Karakter).</p>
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
                    class="rounded-lg bg-blue-500 px-5 py-2.5 text-sm font-medium text-white shadow-theme-xs hover:bg-blue-600 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </x-common.component-card>

    {{-- JavaScript for Searchable Dropdown --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('search_subdistrict');
            const hiddenInput = document.getElementById('hidden_subdistrict_id');
            const listWrapper = document.getElementById('subdistrict_list');
            const listItems = listWrapper.querySelectorAll('li');

            // 1. Inisialisasi: Jika ada old() value akibat error validasi form
            const oldId = hiddenInput.value;
            if (oldId) {
                const selectedItem = Array.from(listItems).find(item => item.dataset.id === oldId);
                if (selectedItem) {
                    searchInput.value = selectedItem.dataset.name;
                }
            }

            // 2. Tampilkan dropdown saat input di-klik/difokuskan
            searchInput.addEventListener('focus', function() {
                listWrapper.classList.remove('hidden');
            });

            // 3. Logika Pencarian/Filtering saat mengetik
            searchInput.addEventListener('input', function() {
                const filter = this.value.toLowerCase();
                listWrapper.classList.remove('hidden');

                listItems.forEach(item => {
                    const textName = item.dataset.name.toLowerCase();
                    // Tampilkan list yang sesuai dengan huruf yang diketik (misal: "aju" untuk Ajung)
                    if (textName.includes(filter)) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });

            // 4. Aksi saat salah satu opsi kecamatan dipilih
            listItems.forEach(item => {
                item.addEventListener('click', function() {
                    // Set value yang tampil ke user
                    searchInput.value = this.dataset.name;
                    // Set value ID sebenarnya ke hidden input
                    hiddenInput.value = this.dataset.id;
                    // Sembunyikan daftar dropdown
                    listWrapper.classList.add('hidden');

                    // PENTING: Trigger event 'change' pada hidden input agar script dependent dropdown 
                    // (yang memanggil data Desa/Kelurahan) menyadari ada perubahan kecamatan
                    hiddenInput.dispatchEvent(new Event('change'));
                });
            });

            // 5. UX: Tutup dropdown jika user klik di area luar form
            document.addEventListener('click', function(e) {
                const wrapper = document.getElementById('kecamatan-wrapper');
                if (!wrapper.contains(e.target)) {
                    listWrapper.classList.add('hidden');

                    // Validasi: Jika user mengetik sembarangan tapi tidak memilih dari list,
                    // kembalikan teks ke pilihan terakhir yang valid
                    const currentSelected = Array.from(listItems).find(item => item.dataset.id ===
                        hiddenInput.value);
                    if (currentSelected) {
                        searchInput.value = currentSelected.dataset.name;
                    } else {
                        searchInput.value = '';
                        hiddenInput.value = '';
                    }
                }
            });
        });
    </script>
@endsection
