@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Tambah Pestana" />

    <x-common.component-card title="Tambah Pestana (Pesantren Tangguh Bencana)">
        <form action="{{ route('pestana.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

<!-- Input Kecamatan (Autocomplete) -->
<div class="mb-4 relative">
    <label class="mb-2.5 block font-medium text-black dark:text-white">
        Kecamatan <span class="text-meta-1">*</span>
    </label>
    <div class="relative">
        <input type="text" id="search_kecamatan" placeholder="Ketik nama kecamatan..." autocomplete="off"
            class="w-full rounded border-[1.5px] border-stroke bg-transparent py-3 px-5 font-medium outline-none transition focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary">

        <!-- PENTING: Nama input ini disesuaikan dengan kolom di tabel kencanas/destanas Anda -->
        <input type="hidden" name="subdistrict_id" id="kecamatan_id">

        <ul id="list_kecamatan" class="absolute z-20 w-full mt-1 bg-white border border-stroke rounded shadow-default hidden max-h-48 overflow-y-auto dark:bg-boxdark dark:border-form-strokedark"></ul>
    </div>
</div>

<!-- Input Desa/Kelurahan (Autocomplete) -->
<div class="mb-4 relative">
    <label id="label_wilayah" class="mb-2.5 block font-medium text-black dark:text-white">
        Desa/Kelurahan <span class="text-meta-1">*</span>
    </label>
    <div class="relative">
        <input type="text" id="search_desa" placeholder="Pilih kecamatan terlebih dahulu..." autocomplete="off" disabled
            class="w-full rounded border-[1.5px] border-stroke bg-transparent py-3 px-5 font-medium outline-none transition focus:border-primary active:border-primary disabled:cursor-not-allowed disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary">

        <!-- PENTING: Nama input ini disesuaikan dengan kolom di tabel kencanas/destanas Anda -->
        <input type="hidden" name="village_id" id="desa_id">

        <ul id="list_desa" class="absolute z-20 w-full mt-1 bg-white border border-stroke rounded shadow-default hidden max-h-48 overflow-y-auto dark:bg-boxdark dark:border-form-strokedark"></ul>
    </div>
</div>

                {{-- Leader Name (Nama Pimpinan) --}}
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Nama Pimpinan / Kepala Pondok <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" required maxlength="100"
                        placeholder="Masukkan nama pimpinan"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                    <p class="text-gray-400 text-xs mt-1">Maksimal 100 karakter. Otomatis menjadi huruf kapital.</p>
                    @error('name')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Phone Number (Kontak) --}}
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Nomor Telepon <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="contact" value="{{ old('contact') }}" required maxlength="13"
                        placeholder="Contoh: 081234567890"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                    <p class="text-gray-400 text-xs mt-1">Maksimal 13 digit angka.</p>
                    @error('contact')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Address (Alamat Lengkap) --}}
                <div class="md:col-span-2">
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Alamat Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="address" value="{{ old('address') }}" required maxlength="255"
                        placeholder="Masukkan alamat lengkap pesantren"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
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

<script>
    document.addEventListener('DOMContentLoaded', function () {
        let dataKecamatan = [];
        let dataDesa = [];

        const kecamatanKotaJember = ['Sumbersari', 'Kaliwates', 'Patrang'];

        const searchKec = document.getElementById('search_kecamatan');
        const hiddenKec = document.getElementById('kecamatan_id');
        const listKec = document.getElementById('list_kecamatan');

        const searchDesa = document.getElementById('search_desa');
        const hiddenDesa = document.getElementById('desa_id');
        const listDesa = document.getElementById('list_desa');
        const labelWilayah = document.getElementById('label_wilayah');

        // 1. Fetch semua Kecamatan dari route lokal
        fetch('/get-subdistricts')
            .then(response => response.json())
            .then(data => dataKecamatan = data)
            .catch(error => console.error('Gagal mengambil data kecamatan:', error));

        // 2. Event Ketik di Input Kecamatan
        searchKec.addEventListener('input', function() {
            const val = this.value.toLowerCase();
            listKec.innerHTML = '';
            hiddenKec.value = '';

            searchDesa.value = '';
            searchDesa.disabled = true;
            hiddenDesa.value = '';
            searchDesa.placeholder = 'Pilih kecamatan terlebih dahulu...';
            listDesa.innerHTML = '';

            if (!val) {
                listKec.classList.add('hidden');
                return;
            }

            const filtered = dataKecamatan.filter(item => item.name.toLowerCase().includes(val));

            if (filtered.length > 0) {
                filtered.forEach(item => {
                    const li = document.createElement('li');
                    li.className = 'cursor-pointer py-2.5 px-5 hover:bg-primary hover:text-white dark:hover:bg-primary transition-colors text-black dark:text-white border-b border-stroke dark:border-form-strokedark last:border-0';
                    li.textContent = item.name;

                    li.addEventListener('click', () => selectKecamatan(item));
                    listKec.appendChild(li);
                });
                listKec.classList.remove('hidden');
            } else {
                listKec.classList.add('hidden');
            }
        });

        searchKec.addEventListener('click', function() {
            if (this.value === '' && dataKecamatan.length > 0) {
                this.dispatchEvent(new Event('input'));
            }
        });

        // 3. Fungsi Saat Kecamatan Dipilih
        function selectKecamatan(item) {
            searchKec.value = item.name;
            hiddenKec.value = item.id; // Menyimpan ID ke hidden input
            listKec.classList.add('hidden');

            // Logika Deteksi Kelurahan vs Desa
            let jenisWilayah = 'Desa';
            if (kecamatanKotaJember.some(k => k.toLowerCase() === item.name.toLowerCase())) {
                jenisWilayah = 'Kelurahan';
            }
            labelWilayah.innerHTML = `${jenisWilayah} <span class="text-meta-1">*</span>`;

            searchDesa.disabled = true;
            searchDesa.placeholder = 'Memuat data...';
            searchDesa.value = '';
            hiddenDesa.value = '';

            // Fetch desa berdasarkan ID kecamatan yang dipilih
            fetch(`/get-villages/${item.id}`)
                .then(response => response.json())
                .then(data => {
                    dataDesa = data;
                    searchDesa.disabled = false;
                    searchDesa.placeholder = `Pilih atau ketik ${jenisWilayah.toLowerCase()}...`;

                    renderListDesa(dataDesa);
                    listDesa.classList.remove('hidden');
                    searchDesa.focus();
                })
                .catch(error => {
                    console.error('Gagal mengambil data desa:', error);
                    searchDesa.placeholder = 'Gagal memuat data';
                });
        }

        function renderListDesa(dataArray) {
            listDesa.innerHTML = '';
            dataArray.forEach(item => {
                const li = document.createElement('li');
                li.className = 'cursor-pointer py-2.5 px-5 hover:bg-primary hover:text-white dark:hover:bg-primary transition-colors text-black dark:text-white border-b border-stroke dark:border-form-strokedark last:border-0';
                li.textContent = item.name;

                li.addEventListener('click', () => {
                    searchDesa.value = item.name;
                    hiddenDesa.value = item.id; // Menyimpan ID ke hidden input
                    listDesa.classList.add('hidden');
                });
                listDesa.appendChild(li);
            });
        }

        // 4. Event Ketik di Input Desa
        searchDesa.addEventListener('input', function() {
            const val = this.value.toLowerCase();
            
            if (!val) {
                renderListDesa(dataDesa);
                listDesa.classList.remove('hidden');
                return;
            }

            const filtered = dataDesa.filter(item => item.name.toLowerCase().includes(val));

            if (filtered.length > 0) {
                renderListDesa(filtered);
                listDesa.classList.remove('hidden');
            } else {
                listDesa.innerHTML = '<li class="py-2.5 px-5 text-gray-500">Data tidak ditemukan</li>';
                listDesa.classList.remove('hidden');
            }
        });

        searchDesa.addEventListener('click', function() {
            if (!this.disabled && dataDesa.length > 0) {
                const val = this.value.toLowerCase();
                const filtered = val ? dataDesa.filter(item => item.name.toLowerCase().includes(val)) : dataDesa;
                renderListDesa(filtered);
                listDesa.classList.remove('hidden');
            }
        });

        // Tutup dropdown jika klik di luar elemen
        document.addEventListener('click', function(e) {
            if (e.target !== searchKec && e.target !== listKec) {
                listKec.classList.add('hidden');
            }
            if (e.target !== searchDesa && e.target !== listDesa) {
                listDesa.classList.add('hidden');
            }
        });
    });
</script>