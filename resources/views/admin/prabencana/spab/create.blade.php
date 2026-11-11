@extends('layouts.app')

@section('content')

    <!-- Tambahkan di <head> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" type="text/css" href="https://npmcdn.com/flatpickr/dist/themes/airbnb.css">
    <!-- Tema kalender yg clean -->

    <!-- Tambahkan sebelum </body> -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script> <!-- Translate ke Bahasa Indonesia -->


    <x-common.page-breadcrumb pageTitle="Tambah SPAB" />

    <x-common.component-card title="Tambah SPAB (Satuan Pendidikan Aman Bencana)">

        {{-- ERROR UMUM --}}
        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-500 bg-red-500/10 p-4">
                <div class="font-semibold text-red-500">
                    Data belum dapat disimpan.
                </div>

                <ul class="mt-2 list-disc pl-5 text-sm text-red-500">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <form id="spabForm" action="{{ route('spab.store') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf



            @csrf

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                {{-- NAMA SPAB --}}
                <div class="md:col-span-2">

                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Nama SPAB / Sekolah
                    </label>

                    <input type="text" name="name" id="name" value="{{ old('name') }}" minlength="3"
                        maxlength="200" required placeholder="Masukkan nama satuan pendidikan"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">

                    <p id="nameError" class="mt-1 text-sm text-red-500 hidden"></p>

                    @error('name')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- 1. Input Kecamatan (Sama seperti sebelumnya) --}}
                <div class="relative mb-4" id="kecamatan-wrapper">
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Kecamatan <span class="text-red-500">*</span>
                    </label>
                    <input type="hidden" name="subdistrict_id" id="hidden_subdistrict_id"
                        value="{{ old('subdistrict_id') }}">
                    <input type="text" id="search_subdistrict" autocomplete="off"
                        placeholder="-- Ketik / Pilih Kecamatan --"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('subdistrict_id') border-red-500 @enderror">

                    <ul id="subdistrict_list"
                        class="absolute z-50 w-full bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg shadow-lg mt-1 hidden max-h-60 overflow-y-auto">
                        @foreach ($subdistricts as $subdistrict)
                            <li data-id="{{ $subdistrict->id }}" data-name="{{ $subdistrict->name }}"
                                class="px-4 py-2.5 text-sm text-gray-800 dark:text-white/90 hover:bg-gray-100 dark:hover:bg-gray-800 cursor-pointer transition-colors">
                                {{ $subdistrict->name }}
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- 2. Input Desa (Dengan data atribut 'data-subdistrict-id') --}}
                <div class="relative" id="desa-wrapper">
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Desa / Kelurahan <span class="text-red-500">*</span>
                    </label>
                    <input type="hidden" name="village_id" id="hidden_village_id" value="{{ old('village_id') }}">

                    {{-- Awalnya disabled sampai kecamatan dipilih --}}
                    <input type="text" id="search_village" autocomplete="off"
                        placeholder="-- Pilih Kecamatan Terlebih Dahulu --" disabled
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 disabled:cursor-not-allowed disabled:bg-gray-100 dark:disabled:bg-gray-800/50 transition-colors @error('village_id') border-red-500 @enderror">

                    <ul id="village_list"
                        class="absolute z-50 w-full bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg shadow-lg mt-1 hidden max-h-60 overflow-y-auto">
                        @foreach ($villages as $village)
                            {{-- PENTING: Tambahkan data-subdistrict-id untuk proses filtering di JS --}}
                            <li data-id="{{ $village->id }}" data-name="{{ $village->name }}"
                                data-subdistrict-id="{{ $village->subdistrict_id }}"
                                class="px-4 py-2.5 text-sm text-gray-800 dark:text-white/90 hover:bg-gray-100 dark:hover:bg-gray-800 cursor-pointer transition-colors hidden">
                                {{ $village->name }}
                            </li>
                        @endforeach
                    </ul>
                </div>
                {{-- INSTANSI --}}
                <div>

                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Instansi
                    </label>

                    <select name="institution" required
                        class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                        <option value="">-- Pilih Instansi --</option>

                        <option value="dispendikprov" {{ old('institution') == 'dispendikprov' ? 'selected' : '' }}>
                            Dispendik Provinsi
                        </option>

                        <option value="kemenag" {{ old('institution') == 'kemenag' ? 'selected' : '' }}>
                            Kemenag
                        </option>

                        <option value="dispendikkab" {{ old('institution') == 'dispendikkab' ? 'selected' : '' }}>
                            Dispendik Kabupaten
                        </option>

                    </select>

                    @error('institution')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- JENJANG --}}
                <div>

                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Jenjang Pendidikan
                    </label>

                    <select name="level_education" required
                        class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                        <option value="">-- Pilih Jenjang --</option>

                        @foreach (['SD', 'SMP', 'SMA', 'SMK', 'MI', 'MTS', 'MA', 'MAK'] as $level)
                            <option value="{{ $level }}" {{ old('level_education') == $level ? 'selected' : '' }}>
                                {{ $level }}
                            </option>
                        @endforeach

                    </select>

                    @error('level_education')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- STATUS --}}
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Status
                    </label>

                    <select name="status" required
                        class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="">-- Pilih Status --</option>

                        <option value="Tangguh" {{ old('status') == 'Tangguh' ? 'selected' : '' }}>
                            Tangguh
                        </option>

                        <option value="Tanggap" {{ old('status') == 'Tanggap' ? 'selected' : '' }}>
                            Tanggap
                        </option>

                        <option value="Tangkas" {{ old('status') == 'Tangkas' ? 'selected' : '' }}>
                            Tangkas
                        </option>
                    </select>


                    @error('status')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- TANGGAL PELAKSANAAN SPAB --}}
                <div class="mb-4">
                    <label for="tanggal_pelaksanaan"
                        class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Tanggal Pelaksanaan SPAB <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">
                        {{-- Kita ubah menjadi type="text" karena Flatpickr yang akan meng-handle kalendernya --}}
                        <input type="text" name="tanggal_pelaksanaan" id="tanggal_pelaksanaan"
                            value="{{ old('tanggal_pelaksanaan') }}" required placeholder="Pilih Tanggal Pelaksanaan"
                            class="datepicker-spab dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 pr-10 text-sm text-gray-800 focus:border-brand-300 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                        {{-- Ikon Kalender SVG (Gaya Google Forms) --}}
                        <div
                            class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-500 dark:text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                    </div>

                    @error('tanggal_pelaksanaan')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                {{-- JUMLAH PESERTA SPAB --}}
                <div class="md:col-span-2">

                    <label class="mb-3 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Jumlah Peserta SPAB
                    </label>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">

                        {{-- JUMLAH SISWA --}}
                        <div>
                            <label for="jumlah_siswa"
                                class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Siswa
                            </label>

                            <input type="number" name="jumlah_siswa" id="jumlah_siswa"
                                value="{{ old('jumlah_siswa', 0) }}" min="0" max="10000" step="1"
                                inputmode="numeric" required placeholder="Jumlah siswa"
                                class="jumlah-peserta dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                            <p class="jumlah-peserta-error mt-1 text-xs text-red-500 hidden"></p>

                            @error('jumlah_siswa')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- JUMLAH GURU --}}
                        <div>
                            <label for="jumlah_guru"
                                class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Guru
                            </label>

                            <input type="number" name="jumlah_guru" id="jumlah_guru"
                                value="{{ old('jumlah_guru', 0) }}" min="0" max="1000" step="1"
                                inputmode="numeric" required placeholder="Jumlah guru"
                                class="jumlah-peserta dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                            <p class="jumlah-peserta-error mt-1 text-xs text-red-500 hidden"></p>

                            @error('jumlah_guru')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- JUMLAH TENAGA KEPENDIDIKAN --}}
                        <div>
                            <label for="jumlah_tenaga_kependidikan"
                                class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Tenaga Kependidikan
                            </label>

                            <input type="number" name="jumlah_tenaga_kependidikan" id="jumlah_tenaga_kependidikan"
                                value="{{ old('jumlah_tenaga_kependidikan', 0) }}" min="0" max="1000"
                                step="1" inputmode="numeric" required placeholder="Jumlah tenaga kependidikan"
                                class="jumlah-peserta dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                            <p class="jumlah-peserta-error mt-1 text-xs text-red-500 hidden"></p>

                            @error('jumlah_tenaga_kependidikan')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                        Masukkan jumlah peserta sesuai kategori. Isi 0 jika tidak ada peserta
                        pada kategori tersebut. Jumlah harus berupa bilangan bulat dari 0
                        sampai 10000 orang untuk siswa, dan dari 0 sampai 1000 orang untuk guru dan tenaga kependidikan.
                    </p>

                </div>


                {{-- ALAMAT --}}
                <div class="md:col-span-2">

                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Alamat Lengkap
                    </label>

                    <input type="text" name="address" id="address" value="{{ old('address') }}" minlength="10"
                        maxlength="500" required placeholder="Masukkan alamat lengkap sekolah"
                        class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                    <p id="addressError" class="mt-1 text-sm text-red-500 hidden"></p>

                    @error('address')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- DESKRIPSI --}}
                <div class="md:col-span-2">

                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Deskripsi / Keterangan
                    </label>

                    <textarea name="desc" id="desc" rows="4" minlength="10" maxlength="1000" required
                        placeholder="Masukkan deskripsi mengenai SPAB ini"
                        class="dark:bg-dark-900 shadow-theme-xs w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('desc') }}</textarea>

                    <p id="descError" class="mt-1 text-sm text-red-500 hidden"></p>

                    @error('desc')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- DOKUMEN SPAB --}}

                <div class="col-span-2 w-full min-w-0">
                    <label for="dokumen_spab" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Upload Dokumen SPAB (PDF)
                        <span class="text-gray-400 font-normal">- Opsional</span>
                    </label>

                    <input type="file" name="dokumen_spab" id="dokumen_spab" accept=".pdf,application/pdf"
                        class="block h-11 w-full min-w-0 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Format yang diizinkan hanya PDF. Ukuran maksimal 20 MB.
                    </p>

                    <p id="dokumenSpabError" class="mt-1 text-sm text-red-500 hidden"></p>

                    @error('dokumen_spab')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>


                {{-- LINK VIDEO YOUTUBE --}}
                <div class="md:col-span-2">

                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Link Video YouTube (Opsional)
                    </label>

                    <input type="url" name="youtube_url" id="youtube_url"
                        value="{{ old('youtube_url', $spab->youtube_url ?? '') }}" maxlength="2048"
                        placeholder="https://www.youtube.com/watch?v=xxxxxxxxxxx"
                        class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Masukkan tautan video YouTube. Kolom ini boleh dikosongkan.
                    </p>

                    <p id="youtubeUrlError" class="mt-1 text-sm text-red-500 hidden"></p>

                    @error('youtube_url')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

            </div>


            {{-- BUTTON --}}
            <div class="flex justify-end gap-3 mt-6">

                <a href="{{ route('spab.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">
                    Batal
                </a>

                <button type="submit" id="submitButton"
                    class="rounded-lg bg-blue-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-600">
                    Simpan
                </button>

            </div>

        </form>

    </x-common.component-card>


    {{-- ========================================================= --}}
    {{-- JAVASCRIPT VALIDASI LANGSUNG --}}
    {{-- ========================================================= --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            youtubeUrl.addEventListener('input', function() {
                const error = validateYoutubeUrl(youtubeUrl.value);

                showError(
                    youtubeUrl,
                    youtubeUrlError,
                    error
                );
            });

            const inputs = document.querySelectorAll('.jumlah-peserta');
            const form = document.getElementById('spabForm');

            const dokumenSpab = document.getElementById('dokumen_spab');
            const dokumenSpabError = document.getElementById('dokumenSpabError');

            const form = document.getElementById('spabForm');

            const name = document.getElementById('name');
            const address = document.getElementById('address');
            const desc = document.getElementById('desc');
            const youtubeUrl = document.getElementById('youtube_url');

            const youtubeUrlError = document.getElementById('youtubeUrlError');
            const nameError = document.getElementById('nameError');
            const addressError = document.getElementById('addressError');
            const descError = document.getElementById('descError');

            /*
            |--------------------------------------------------------------------------
            | Fungsi validasi
            |--------------------------------------------------------------------------
            */

            function validateText(value, fieldName, minLength) {


                function validateYoutubeUrl(value) {
                    value = value.trim();

                    // Link boleh dikosongkan karena sifatnya opsional.
                    if (value === '') {
                        return '';
                    }

                    const pattern =
                        /^https?:\/\/(?:www\.)?(?:youtube\.com\/watch\?v=[A-Za-z0-9_-]{11}(?:&[^\s]*)?|youtu\.be\/[A-Za-z0-9_-]{11}(?:\?[^\s]*)?|youtube\.com\/(?:embed|shorts)\/[A-Za-z0-9_-]{11}(?:\?[^\s]*)?)$/i;

                    if (!pattern.test(value)) {
                        return 'Link tidak valid. Masukkan URL video YouTube yang benar.';
                    }

                    return '';
                }
                //validasi jumlah peserta
                if (!form || inputs.length === 0) {
                    return;
                }

                function validasiJumlah(input) {

                    const error = input.parentElement.querySelector(
                        '.jumlah-peserta-error'
                    );

                    const nilai = input.value.trim();
                    let pesan = '';

                    if (nilai === '') {
                        pesan = 'Jumlah peserta wajib diisi.';
                    } else if (!/^\d+$/.test(nilai)) {
                        pesan = 'Masukkan bilangan bulat tanpa huruf atau desimal.';
                    } else {
                        const jumlah = Number(nilai);

                        if (!Number.isSafeInteger(jumlah)) {
                            pesan = 'Jumlah peserta tidak valid.';
                        } else if (jumlah < 0) {
                            pesan = 'Jumlah peserta tidak boleh negatif.';
                        } else if (jumlah > 100000) {
                            pesan = 'Jumlah peserta maksimal 100.000 orang.';
                        }
                    }

                    error.textContent = pesan;
                    error.classList.toggle('hidden', !pesan);

                    input.classList.toggle('border-red-500', !!pesan);

                    return pesan === '';
                }

                inputs.forEach(function(input) {

                    input.addEventListener('input', function() {
                        validasiJumlah(input);
                    });

                    input.addEventListener('blur', function() {
                        validasiJumlah(input);
                    });

                });

                function validasiDokumenSpab() {
                    const file = dokumenSpab.files[0];
                    let pesan = '';

                    // Dokumen bersifat opsional.
                    if (file) {
                        const namaValid = /\.pdf$/i.test(file.name);
                        const tipeValid = file.type === 'application/pdf';
                        const ukuranValid = file.size <= 10 * 1024 * 1024;

                        if (!namaValid || !tipeValid) {
                            pesan = 'Dokumen harus berupa file PDF.';
                        } else if (!ukuranValid) {
                            pesan = 'Ukuran dokumen maksimal 20 MB.';
                        }
                    }
                    dokumenSpabError.textContent = pesan;
                    dokumenSpabError.classList.toggle('hidden', !pesan);
                    dokumenSpab.classList.toggle('border-red-500', !!pesan);

                    return pesan === '';
                }

                dokumenSpab.addEventListener('change', validasiDokumenSpab);
                if (!validasiDokumenSpab()) {
                    event.preventDefault();
                    dokumenSpab.focus();
                    return;
                }

                value = value.trim();

                if (value.length === 0) {
                    return fieldName + ' wajib diisi.';
                }

                if (value.length < minLength) {
                    return fieldName + ' minimal ' + minLength + ' karakter.';
                }

                // Harus memiliki huruf
                if (!/[a-zA-ZÀ-ÿ]/.test(value)) {
                    return fieldName + ' harus mengandung huruf.';
                }

                // Menolak karakter yang sama 3 kali atau lebih.
                // Contoh:
                // 000
                // aaa
                // ...
                // (((
                // )))

                if (/(.)\1{2,}/u.test(value)) {
                    return fieldName +
                        ' tidak boleh memiliki karakter yang sama secara berulang 3 kali atau lebih.';
                }

                // Menolak hanya simbol
                if (/^[^a-zA-ZÀ-ÿ0-9]+$/u.test(value)) {
                    return fieldName + ' tidak boleh hanya berisi simbol.';
                }

                return '';
            }


            /*
            |--------------------------------------------------------------------------
            | Tampilkan error
            |--------------------------------------------------------------------------
            */

            function showError(element, errorElement, message) {

                if (message) {

                    errorElement.textContent = message;
                    errorElement.classList.remove('hidden');

                    element.classList.add('border-red-500');
                    element.classList.remove('border-gray-300');

                    return false;

                } else {

                    errorElement.textContent = '';
                    errorElement.classList.add('hidden');

                    element.classList.remove('border-red-500');
                    element.classList.add('border-gray-300');

                    return true;
                }
            }


            /*
            |--------------------------------------------------------------------------
            | Validasi Nama
            |--------------------------------------------------------------------------
            */

            name.addEventListener('input', function() {

                const error = validateText(
                    name.value,
                    'Nama SPAB',
                    3
                );

                showError(
                    name,
                    nameError,
                    error
                );

            });


            /*
            |--------------------------------------------------------------------------
            | Validasi Alamat
            |--------------------------------------------------------------------------
            */

            address.addEventListener('input', function() {

                const error = validateText(
                    address.value,
                    'Alamat',
                    10
                );

                showError(
                    address,
                    addressError,
                    error
                );

            });


            /*
            |--------------------------------------------------------------------------
            | Validasi Deskripsi
            |--------------------------------------------------------------------------
            */

            desc.addEventListener('input', function() {

                const error = validateText(
                    desc.value,
                    'Deskripsi',
                    10
                );

                showError(
                    desc,
                    descError,
                    error
                );

            });


            /*
            |--------------------------------------------------------------------------
            | VALIDASI SAAT SUBMIT
            |--------------------------------------------------------------------------
            */

            form.addEventListener('submit', function(event) {

                const nameValid = showError(
                    name,
                    nameError,
                    validateText(name.value, 'Nama SPAB', 3)
                );

                const addressValid = showError(
                    address,
                    addressError,
                    validateText(address.value, 'Alamat', 10)
                );

                const descValid = showError(
                    desc,
                    descError,
                    validateText(desc.value, 'Deskripsi', 10)
                );
                const youtubeUrlValid = showError(
                    youtubeUrl,
                    youtubeUrlError,
                    validateYoutubeUrl(youtubeUrl.value)
                );

                if (!nameValid || !addressValid || !descValid) {

                    event.preventDefault();

                    // Scroll ke bagian error pertama
                    const firstError =
                        document.querySelector('.border-red-500');

                    if (firstError) {
                        firstError.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    }

                }

            });

        });
    </script>


    <script>
        form.addEventListener('submit', function(event) {

            let semuaValid = true;
            let inputPertamaError = null;

            inputs.forEach(function(input) {

                if (!validasiJumlah(input)) {
                    semuaValid = false;

                    if (!inputPertamaError) {
                        inputPertamaError = input;
                    }
                }

            });

            if (!semuaValid) {
                event.preventDefault();

                inputPertamaError.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });

                inputPertamaError.focus();
            }

        });

        // Javascript vanilla Search kecamatan
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchSubdistrict = document.getElementById('search_subdistrict');
            const hiddenSubdistrict = document.getElementById('hidden_subdistrict_id');
            const subdistrictWrapper = document.getElementById('kecamatan-wrapper');
            const subdistrictList = document.getElementById('subdistrict_list');
            const subdistrictItems = Array.from(subdistrictList.querySelectorAll('li'));

            const searchVillage = document.getElementById('search_village');
            const hiddenVillage = document.getElementById('hidden_village_id');
            const villageWrapper = document.getElementById('desa-wrapper');
            const villageList = document.getElementById('village_list');
            const villageItems = Array.from(villageList.querySelectorAll('li'));

            function filterVillages(subdistrictId, searchTerm = '') {
                villageItems.forEach(function(item) {
                    const belongsToSubdistrict = item.dataset.subdistrictId === subdistrictId;
                    const matchesSearch = item.dataset.name.toLowerCase().includes(searchTerm);

                    item.classList.toggle('hidden', !belongsToSubdistrict || !matchesSearch);
                });
            }

            function resetVillageSelection() {
                searchVillage.value = '';
                hiddenVillage.value = '';
            }

            function selectSubdistrict(item) {
                const hasChanged = hiddenSubdistrict.value !== item.dataset.id;

                searchSubdistrict.value = item.dataset.name;
                hiddenSubdistrict.value = item.dataset.id;
                subdistrictList.classList.add('hidden');

                if (hasChanged) {
                    resetVillageSelection();
                }

                searchVillage.disabled = false;
                searchVillage.placeholder = '-- Ketik / Pilih Desa --';
                filterVillages(item.dataset.id);
                villageList.classList.remove('hidden');
            }

            searchSubdistrict.addEventListener('focus', function() {
                subdistrictList.classList.remove('hidden');
            });

            searchSubdistrict.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();

                if (hiddenSubdistrict.value) {
                    hiddenSubdistrict.value = '';
                    resetVillageSelection();
                    searchVillage.disabled = true;
                    searchVillage.placeholder = '-- Pilih Kecamatan Terlebih Dahulu --';
                    villageList.classList.add('hidden');
                    filterVillages('');
                }

                subdistrictItems.forEach(function(item) {
                    item.classList.toggle('hidden', !item.dataset.name.toLowerCase().includes(
                        searchTerm));
                });

                subdistrictList.classList.remove('hidden');
            });

            subdistrictItems.forEach(function(item) {
                item.addEventListener('click', function() {
                    selectSubdistrict(item);
                });
            });

            searchVillage.addEventListener('focus', function() {
                if (!this.disabled) {
                    filterVillages(hiddenSubdistrict.value, this.value.toLowerCase());
                    villageList.classList.remove('hidden');
                }
            });

            searchVillage.addEventListener('input', function() {
                filterVillages(hiddenSubdistrict.value, this.value.toLowerCase());
                villageList.classList.remove('hidden');
                hiddenVillage.value = '';
            });

            villageItems.forEach(function(item) {
                item.addEventListener('click', function() {
                    searchVillage.value = item.dataset.name;
                    hiddenVillage.value = item.dataset.id;
                    villageList.classList.add('hidden');
                });
            });

            document.addEventListener('click', function(event) {
                if (!subdistrictWrapper.contains(event.target)) {
                    subdistrictList.classList.add('hidden');

                    const selectedSubdistrict = subdistrictItems.find(function(item) {
                        return item.dataset.id === hiddenSubdistrict.value;
                    });
                    searchSubdistrict.value = selectedSubdistrict ? selectedSubdistrict.dataset.name : '';
                }

                if (!villageWrapper.contains(event.target) && !subdistrictWrapper.contains(event.target)) {
                    villageList.classList.add('hidden');

                    const selectedVillage = villageItems.find(function(item) {
                        return item.dataset.id === hiddenVillage.value;
                    });
                    searchVillage.value = selectedVillage ? selectedVillage.dataset.name : '';
                }
            });

            const selectedSubdistrict = subdistrictItems.find(function(item) {
                return item.dataset.id === hiddenSubdistrict.value;
            });

            if (selectedSubdistrict) {
                searchSubdistrict.value = selectedSubdistrict.dataset.name;
                searchVillage.disabled = false;
                searchVillage.placeholder = '-- Ketik / Pilih Desa --';
                filterVillages(selectedSubdistrict.dataset.id);

                const selectedVillage = villageItems.find(function(item) {
                    return item.dataset.id === hiddenVillage.value &&
                        item.dataset.subdistrictId === selectedSubdistrict.dataset.id;
                });

                if (selectedVillage) {
                    searchVillage.value = selectedVillage.dataset.name;
                } else {
                    hiddenVillage.value = '';
                }
            } else {
                hiddenSubdistrict.value = '';
                resetVillageSelection();
                searchVillage.disabled = true;
                searchVillage.placeholder = '-- Pilih Kecamatan Terlebih Dahulu --';
                filterVillages('');
            }
        });
    </script>

    {{-- JS Input Tanggal SPAB --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            flatpickr(".datepicker-spab", {
                locale: "id",
                dateFormat: "Y-m-d",
                altInput: true,
                altFormat: "d F Y",
                disableMobile: "true",
                onChange: function(selectedDates, dateStr, instance) {
                    // (Opsional)
                }
            });
        });
    </script>
@endsection
