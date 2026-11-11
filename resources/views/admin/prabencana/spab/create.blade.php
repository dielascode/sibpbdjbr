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
                    <p id="subdistrictClientError" class="mt-1 text-sm text-red-500 hidden"></p>
                    @error('subdistrict_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror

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
                    <p id="villageClientError" class="mt-1 text-sm text-red-500 hidden"></p>
                    @error('village_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror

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

<!-- Input Bentuk Satuan Pendidikan (Input Utama) -->
<div class="mb-4.5">
    <label class="mb-2.5 block text-black dark:text-white">
        Bentuk Satuan Pendidikan <span class="text-meta-1">*</span>
    </label>
    <div class="relative">
        <input type="hidden" name="satuan_pendidikan" id="hidden_satuan" value="{{ old('satuan_pendidikan') }}" required>
        <input type="text" id="search_satuan" autocomplete="off" value="{{ old('satuan_pendidikan') }}" placeholder="-- Ketik / Pilih Satuan Pendidikan --"
            class="w-full rounded border-[1.5px] border-stroke bg-transparent py-3 px-5 font-medium outline-none transition focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary">
        <p id="satuanClientError" class="mt-1 text-sm text-red-500 hidden"></p>
        <ul id="list_satuan" class="absolute z-50 mt-1 hidden max-h-60 w-full overflow-y-auto rounded-md border border-stroke bg-white shadow-default dark:border-form-strokedark dark:bg-boxdark"></ul>
        @error('satuan_pendidikan')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>
</div>

<!-- Input Kementerian / Lembaga (Auto-fill / Readonly) -->
<div class="mb-4.5">
    <label class="mb-2.5 block text-black dark:text-white">
        Kementerian / Lembaga Pengaung
    </label>
    <div class="relative">
        <input type="hidden" name="instansi_pengaung" id="hidden_instansi" value="{{ old('instansi_pengaung') }}" required>
        <input type="text" id="display_instansi" value="{{ old('instansi_pengaung') }}" readonly placeholder="Otomatis terisi..."
            class="w-full rounded border-[1.5px] border-stroke bg-gray-2 py-3 px-5 font-medium outline-none cursor-not-allowed dark:border-form-strokedark dark:bg-meta-4 dark:text-white text-gray-500">
        <p id="instansiClientError" class="mt-1 text-sm text-red-500 hidden"></p>
        @error('instansi_pengaung')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>
</div>

                {{-- STATUS --}}
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Status
                    </label>

                    <select name="status" id="status" required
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

                    <p id="statusClientError" class="mt-1 text-sm text-red-500 hidden"></p>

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

                    <p id="tanggalClientError" class="mt-1 text-sm text-red-500 hidden"></p>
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
                        Format yang diizinkan hanya PDF. Ukuran maksimal 10 MB.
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
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('spabForm');

    if (!form) {
        return;
    }

    const name = document.getElementById('name');
    const address = document.getElementById('address');
    const description = document.getElementById('desc');
    const youtubeUrl = document.getElementById('youtube_url');
    const date = document.getElementById('tanggal_pelaksanaan');
    const documentInput = document.getElementById('dokumen_spab');
    const participants = Array.from(form.querySelectorAll('.jumlah-peserta'));

    function showError(input, errorElement, message) {
        if (errorElement) {
            errorElement.textContent = message;
            errorElement.classList.toggle('hidden', !message);
        }

        if (input) {
            input.classList.toggle('border-red-500', Boolean(message));
        }

        return message === '';
    }

    function validateText(input, errorElement, label, minLength, maxLength) {
        const value = input.value.trim();
        let message = '';
        const pattern = label === 'Nama SPAB'
            ? /^(?=.*\p{L})(?!.*(.)\1{2,})[\p{L}\p{N}\s.,'()&\-\/]+$/u
            : /^(?=.*\p{L})(?!.*(.)\1{2,})[\p{L}\p{N}\s.,'()\-\/]+$/u;

        if (!value) {
            message = label + ' wajib diisi.';
        } else if (value.length < minLength) {
            message = label + ' minimal ' + minLength + ' karakter.';
        } else if (value.length > maxLength) {
            message = label + ' maksimal ' + maxLength + ' karakter.';
        } else if (!pattern.test(value)) {
            message = label + ' berisi karakter yang tidak valid.';
        }

        return showError(input, errorElement, message);
    }

    function validateYoutubeUrl() {
        const value = youtubeUrl.value.trim();
        const pattern = /^https?:\/\/(www\.)?(youtube\.com\/(watch\?v=[a-zA-Z0-9_-]{11}(&[a-zA-Z0-9_=&%-]*)?|embed\/[a-zA-Z0-9_-]{11}|shorts\/[a-zA-Z0-9_-]{11}|live\/[a-zA-Z0-9_-]{11})|youtu\.be\/[a-zA-Z0-9_-]{11})([?&][a-zA-Z0-9_=&%-]*)?$/i;
        const message = value && !pattern.test(value)
            ? 'Masukkan link video YouTube yang benar.'
            : '';

        return showError(youtubeUrl, document.getElementById('youtubeUrlError'), message);
    }

    function validateParticipant(input) {
        const errorElement = input.parentElement.querySelector('.jumlah-peserta-error');
        const value = input.value.trim();
        const max = Number(input.max);
        let message = '';

        if (value === '') {
            message = 'Jumlah peserta wajib diisi.';
        } else if (!/^\d+$/.test(value)) {
            message = 'Masukkan bilangan bulat tanpa huruf atau desimal.';
        } else {
            const quantity = Number(value);
            if (!Number.isSafeInteger(quantity)) {
                message = 'Jumlah peserta tidak valid.';
            } else if (quantity < Number(input.min)) {
                message = 'Jumlah peserta tidak boleh kurang dari ' + input.min + '.';
            } else if (quantity > max) {
                message = 'Jumlah peserta tidak boleh melebihi ' + max + ' orang.';
            }
        }

        return showError(input, errorElement, message);
    }

    function validateDocument() {
        const file = documentInput.files[0];
        let message = '';

        if (file) {
            const hasPdfExtension = /\.pdf$/i.test(file.name);
            const hasPdfMimeType = !file.type || file.type === 'application/pdf';

            if (!hasPdfExtension || !hasPdfMimeType) {
                message = 'Dokumen harus berupa file PDF.';
            } else if (file.size > 10 * 1024 * 1024) {
                message = 'Ukuran dokumen maksimal 10 MB.';
            }
        }

        return showError(documentInput, document.getElementById('dokumenSpabError'), message);
    }

    function validateChoice(input, control, errorElement, label) {
        const message = input.value.trim() ? '' : label + ' wajib dipilih.';
        showError(control, errorElement, message);
        return { valid: message === '', control: control };
    }

    function validateDate() {
        const value = date.value.trim();
        const today = new Date();
        const minimumDate = [today.getFullYear(), String(today.getMonth() + 1).padStart(2, '0'), String(today.getDate()).padStart(2, '0')].join('-');
        let message = '';

        if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) {
            message = 'Tanggal pelaksanaan wajib dipilih.';
        } else if (value < minimumDate) {
            message = 'Tanggal pelaksanaan tidak boleh sebelum hari ini.';
        }

        showError(date, document.getElementById('tanggalClientError'), message);
        return { valid: message === '', control: date };
    }

    const textFields = [
        { input: name, error: document.getElementById('nameError'), label: 'Nama SPAB', min: 3, max: 200 },
        { input: address, error: document.getElementById('addressError'), label: 'Alamat', min: 10, max: 500 },
        { input: description, error: document.getElementById('descError'), label: 'Deskripsi', min: 10, max: 1000 }
    ];

    textFields.forEach(function (field) {
        field.input.addEventListener('input', function () {
            validateText(field.input, field.error, field.label, field.min, field.max);
        });
    });

    participants.forEach(function (input) {
        input.addEventListener('input', function () { validateParticipant(input); });
        input.addEventListener('blur', function () { validateParticipant(input); });
    });

    youtubeUrl.addEventListener('input', validateYoutubeUrl);
    documentInput.addEventListener('change', validateDocument);

    form.addEventListener('submit', function (event) {
        const checks = textFields.map(function (field) {
            return {
                valid: validateText(field.input, field.error, field.label, field.min, field.max),
                control: field.input
            };
        });
        const hiddenSubdistrict = document.getElementById('hidden_subdistrict_id');
        const searchSubdistrict = document.getElementById('search_subdistrict');
        const hiddenVillage = document.getElementById('hidden_village_id');
        const searchVillage = document.getElementById('search_village');
        const hiddenSatuan = document.getElementById('hidden_satuan');
        const searchSatuan = document.getElementById('search_satuan');
        const hiddenInstansi = document.getElementById('hidden_instansi');
        const displayInstansi = document.getElementById('display_instansi');
        const status = document.getElementById('status');

        checks.push(validateChoice(hiddenSubdistrict, searchSubdistrict, document.getElementById('subdistrictClientError'), 'Kecamatan'));
        checks.push(validateChoice(hiddenVillage, searchVillage, document.getElementById('villageClientError'), 'Desa/Kelurahan'));
        checks.push(validateChoice(hiddenSatuan, searchSatuan, document.getElementById('satuanClientError'), 'Bentuk satuan pendidikan'));
        checks.push(validateChoice(hiddenInstansi, displayInstansi, document.getElementById('instansiClientError'), 'Kementerian/Lembaga'));
        checks.push(validateChoice(status, status, document.getElementById('statusClientError'), 'Status'));
        checks.push(validateDate());
        checks.push({ valid: validateYoutubeUrl(), control: youtubeUrl });
        checks.push({ valid: validateDocument(), control: documentInput });
        participants.forEach(function (input) {
            checks.push({ valid: validateParticipant(input), control: input });
        });

        const firstInvalid = checks.find(function (check) { return !check.valid; });

        if (firstInvalid) {
            event.preventDefault();
            firstInvalid.control.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstInvalid.control.focus();
        }
    });
});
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


<script>
document.addEventListener('DOMContentLoaded', function () {
    const spabData = {
        "Kementrian Pendidikan dan Kebudayaan (Kemendikdasmen)": [
            "Taman Kanak-kanak (TK)", "Sekolah Dasar (SD)", "Sekolah Menengah Pertama (SMP)", "Sekolah Menengah Atas (SMA)", "Sekolah Menengah Kejuruan (SMK)"
        ],
        "Kementrian Agama (Kemenag)": [
            "Raudhatul Athfal (RA)", "Madrasah Ibtidaiyah (MI)", "Madrasah Tsanawiyah (MTs)", "Madrasah Aliyah (MA)", "Madrasah Aliyah Ketrampilan (MAK)"
        ],
        "Kementrian Sosial (Kemensos)": [
            "Sekolah Rakyat (SD Rakyat)", "Sekolah Rakyat (SMP Rakyat)", "Sekolah Rakyat (SMA Rakyat)"
        ]
    };
    const searchSatuan = document.getElementById('search_satuan');
    const hiddenSatuan = document.getElementById('hidden_satuan');
    const listSatuan = document.getElementById('list_satuan');
    const displayInstansi = document.getElementById('display_instansi');
    const hiddenInstansi = document.getElementById('hidden_instansi');
    const reverseMap = {};

    Object.entries(spabData).forEach(function ([instansi, satuanArray]) {
        satuanArray.forEach(function (satuan) {
            reverseMap[satuan] = instansi;
            const item = document.createElement('li');
            item.className = 'cursor-pointer py-2 px-4 text-black hover:bg-gray-2 dark:text-white dark:hover:bg-meta-4';
            item.dataset.value = satuan;
            item.textContent = satuan;
            listSatuan.appendChild(item);
        });
    });

    searchSatuan.addEventListener('focus', function () {
        listSatuan.classList.remove('hidden');
        listSatuan.querySelectorAll('li').forEach(function (item) {
            item.style.display = 'block';
        });
        this.select();
    });

    searchSatuan.addEventListener('input', function () {
        const filterText = this.value.toLowerCase().trim();
        hiddenSatuan.value = '';
        hiddenInstansi.value = '';
        displayInstansi.value = '';
        listSatuan.classList.remove('hidden');
        listSatuan.querySelectorAll('li').forEach(function (item) {
            item.style.display = item.textContent.toLowerCase().includes(filterText) ? 'block' : 'none';
        });
    });

    listSatuan.addEventListener('click', function (event) {
        const item = event.target.closest('li');
        if (!item) {
            return;
        }

        const satuan = item.dataset.value;
        searchSatuan.value = satuan;
        hiddenSatuan.value = satuan;
        hiddenInstansi.value = reverseMap[satuan] || '';
        displayInstansi.value = hiddenInstansi.value;
        listSatuan.classList.add('hidden');
        document.getElementById('satuanClientError').classList.add('hidden');
        document.getElementById('instansiClientError').classList.add('hidden');
        searchSatuan.classList.remove('border-red-500');
        displayInstansi.classList.remove('border-red-500');
    });

    document.addEventListener('click', function (event) {
        if (!searchSatuan.contains(event.target) && !listSatuan.contains(event.target)) {
            listSatuan.classList.add('hidden');
        }
    });
});
</script>
@endsection
