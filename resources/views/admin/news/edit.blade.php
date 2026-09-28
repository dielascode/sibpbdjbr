@extends('layouts.app')

@section('content')

    <x-common.page-breadcrumb pageTitle="Edit Berita" />

    <x-common.component-card title="Edit Berita">

        <form
            action="{{ route('News.update', $news->id) }}"
            method="POST"
            enctype="multipart/form-data"
            id="newsForm"
        >

            @csrf

            @method('PUT')


            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">


                {{-- ===================================================== --}}
                {{-- JUDUL --}}
                {{-- ===================================================== --}}

                <div>

                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Judul Berita
                    </label>

                    <input
                        type="text"
                        name="title"
                        id="title"
                        value="{{ old('title', $news->title) }}"
                        required
                        maxlength="150"
                        placeholder="Masukkan judul berita"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    >

                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Judul 10-150 karakter. Gunakan judul yang jelas dan sesuai isi berita.
                    </p>

                    <p
                        id="title-warning"
                        class="mt-1 hidden text-sm text-yellow-500"
                    ></p>

                    @error('title')

                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- ===================================================== --}}
                {{-- KATEGORI --}}
                {{-- ===================================================== --}}

                <div>

                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Kategori Berita
                    </label>

                    <select
                        name="category_id"
                        required
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                    >

                        <option value="">
                            Pilih Kategori Berita
                        </option>

                        @foreach ($categories as $category)

                            <option
                                value="{{ $category->id }}"
                                {{ old('category_id', $news->category_id) == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>

                        @endforeach

                    </select>

                    @error('category_id')

                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- ===================================================== --}}
                {{-- DESKRIPSI --}}
                {{-- ===================================================== --}}

                <div class="md:col-span-2">

                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Deskripsi Berita
                    </label>

                    <textarea
                        name="desc"
                        id="desc"
                        required
                        rows="5"
                        maxlength="5000"
                        placeholder="Masukkan deskripsi berita"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    >{{ old('desc', $news->desc) }}</textarea>

                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Deskripsi minimal 20 karakter dan maksimal 5.000 karakter.
                    </p>

                    <p
                        id="desc-warning"
                        class="mt-1 hidden text-sm text-yellow-500"
                    ></p>

                    @error('desc')

                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- ===================================================== --}}
                {{-- FILE BARU --}}
                {{-- ===================================================== --}}

                <div class="md:col-span-2">

                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Tambah File Berita
                    </label>

                    <input
                        type="file"
                        name="file"
                        id="file"
                        accept=".jpg,.jpeg,.png,.webp,.gif,.bmp"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    >

                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Format gambar: JPG, JPEG, PNG, WEBP, GIF, BMP. Maksimal 20 MB. Jika tidak memilih file baru, gambar lama tetap tersimpan.
                    </p>

                    <p
                        id="file-error"
                        class="mt-1 hidden text-sm text-red-500"
                    ></p>

                    @error('file')

                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- ===================================================== --}}
                {{-- FILE LAMA --}}
                {{-- ===================================================== --}}

                <div class="md:col-span-2">

                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        File Gambar yang Sudah Tersimpan
                    </label>


                    @if ($news->files->count() > 0)

                        <div class="space-y-3">

                            @foreach ($news->files as $file)

                                @php

                                    $fileName = basename($file->file);

                                @endphp


                                <div class="flex items-center gap-4 rounded-lg border border-gray-200 p-3 dark:border-gray-700">

                                    {{-- Preview --}}
                                    <img
                                        src="{{ asset('storage/' . $file->file) }}"
                                        alt="{{ $fileName }}"
                                        class="h-16 w-16 rounded-lg object-cover"
                                    >


                                    {{-- Nama File --}}
                                    <div class="min-w-0">

                                        <p class="truncate text-sm font-medium text-gray-800 dark:text-white">
                                            {{ $fileName }}
                                        </p>

                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            File gambar tersimpan
                                        </p>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    @else

                        <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">

                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Belum ada gambar yang tersimpan.
                            </p>

                        </div>

                    @endif

                </div>

            </div>


            {{-- ===================================================== --}}
            {{-- BUTTON --}}
            {{-- ===================================================== --}}

            <div class="mt-6 flex justify-end gap-3">

                <a
                    href="{{ route('News.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/[0.03]"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600"
                >
                    Update
                </button>

            </div>

        </form>

    </x-common.component-card>


    {{-- ============================================================= --}}
    {{-- JAVASCRIPT VALIDASI --}}
    {{-- ============================================================= --}}

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const title = document.getElementById('title');
            const titleWarning = document.getElementById('title-warning');

            const desc = document.getElementById('desc');
            const descWarning = document.getElementById('desc-warning');

            const file = document.getElementById('file');
            const fileError = document.getElementById('file-error');

            const newsForm = document.getElementById('newsForm');


            /*
            |--------------------------------------------------------------------------
            | VALIDASI JUDUL
            |--------------------------------------------------------------------------
            */

            title.addEventListener('input', function () {

                const value = title.value.trim();

                titleWarning.classList.add('hidden');
                titleWarning.textContent = '';


                /*
                | Judul terlalu pendek
                */

                if (value.length > 0 && value.length < 10) {

                    titleWarning.textContent =
                        'Peringatan: judul terlalu pendek. Minimal 10 karakter.';

                    titleWarning.classList.remove('hidden');

                }


                /*
                | Judul menggunakan huruf kapital semua
                */

                if (
                    value.length >= 10 &&
                    value === value.toUpperCase() &&
                    /[A-Z]/.test(value)
                ) {

                    titleWarning.textContent =
                        'Peringatan: hindari menulis seluruh judul dengan huruf kapital.';

                    titleWarning.classList.remove('hidden');

                }


                /*
                | URL
                */

                if (/https?:\/\/|www\./i.test(value)) {

                    titleWarning.textContent =
                        'Judul tidak boleh berisi URL atau alamat website.';

                    titleWarning.classList.remove('hidden');

                }


                /*
                | HTML / Script
                */

                if (/<[^>]*>/i.test(value)) {

                    titleWarning.textContent =
                        'Judul tidak boleh berisi kode HTML atau script.';

                    titleWarning.classList.remove('hidden');

                }


                /*
                | Tanda baca berulang
                */

                if (/([!?.,:;])\1{2,}/.test(value)) {

                    titleWarning.textContent =
                        'Hindari penggunaan tanda baca berulang seperti !!!! atau ????';

                    titleWarning.classList.remove('hidden');

                }


                /*
                | Simbol yang tidak diperbolehkan
                */

                if (/[_@#$^&*+=|~`{}\[\]\\]{2,}/.test(value)) {

                    titleWarning.textContent =
                        'Judul mengandung simbol yang tidak diperbolehkan.';

                    titleWarning.classList.remove('hidden');

                }

            });


            /*
            |--------------------------------------------------------------------------
            | VALIDASI DESKRIPSI
            |--------------------------------------------------------------------------
            */

            desc.addEventListener('input', function () {

                const value = desc.value.trim();

                descWarning.classList.add('hidden');
                descWarning.textContent = '';


                /*
                | Deskripsi terlalu pendek
                */

                if (value.length > 0 && value.length < 20) {

                    descWarning.textContent =
                        'Peringatan: deskripsi terlalu pendek. Minimal 20 karakter.';

                    descWarning.classList.remove('hidden');

                }


                /*
                | HTML / Script
                */

                if (/<[^>]*>/i.test(value)) {

                    descWarning.textContent =
                        'Deskripsi tidak boleh berisi kode HTML atau script.';

                    descWarning.classList.remove('hidden');

                }


                /*
                | URL
                */

                if (/https?:\/\/|www\./i.test(value)) {

                    descWarning.textContent =
                        'Deskripsi tidak boleh berisi URL atau alamat website.';

                    descWarning.classList.remove('hidden');

                }


                /*
                | Tanda baca berulang
                */

                if (/([!?.,:;])\1{2,}/.test(value)) {

                    descWarning.textContent =
                        'Hindari penggunaan tanda baca berulang seperti !!!! atau ????';

                    descWarning.classList.remove('hidden');

                }


                /*
                | Simbol yang tidak diperbolehkan
                */

                if (/[_@#$^&*+=|~`{}\[\]\\]{2,}/.test(value)) {

                    descWarning.textContent =
                        'Deskripsi mengandung simbol yang tidak diperbolehkan.';

                    descWarning.classList.remove('hidden');

                }

            });


            /*
            |--------------------------------------------------------------------------
            | VALIDASI FILE GAMBAR
            |--------------------------------------------------------------------------
            */

            file.addEventListener('change', function () {

                fileError.classList.add('hidden');
                fileError.textContent = '';


                /*
                | Tidak memilih file
                */

                if (!file.files.length) {
                    return;
                }


                const selectedFile = file.files[0];

                const fileName =
                    selectedFile.name.toLowerCase();

                const fileSize =
                    selectedFile.size;


                /*
                |--------------------------------------------------------------------------
                | FORMAT YANG DIPERBOLEHKAN
                |--------------------------------------------------------------------------
                */

                const allowedExtensions = [
                    '.jpg',
                    '.jpeg',
                    '.png',
                    '.webp',
                    '.gif',
                    '.bmp'
                ];


                const validExtension =
                    allowedExtensions.some(
                        extension => fileName.endsWith(extension)
                    );


                /*
                |--------------------------------------------------------------------------
                | CEK FORMAT FILE
                |--------------------------------------------------------------------------
                */

                if (!validExtension) {

                    fileError.textContent =
                        'File tidak valid. Format yang diperbolehkan: JPG, JPEG, PNG, WEBP, GIF, dan BMP.';

                    fileError.classList.remove('hidden');

                    file.value = '';

                    return;
                }


                /*
                |--------------------------------------------------------------------------
                | CEK UKURAN FILE
                |--------------------------------------------------------------------------
                */

                if (fileSize > 20 * 1024 * 1024) {

                    fileError.textContent =
                        'Ukuran gambar terlalu besar. Maksimal 20 MB.';

                    fileError.classList.remove('hidden');

                    file.value = '';

                    return;
                }

            });


            /*
            |--------------------------------------------------------------------------
            | VALIDASI SEBELUM FORM DIKIRIM
            |--------------------------------------------------------------------------
            |
            | JavaScript memberikan peringatan kepada user.
            | Validasi utama tetap dilakukan oleh Laravel.
            |--------------------------------------------------------------------------
            */

            newsForm.addEventListener('submit', function (event) {

                const titleValue =
                    title.value.trim();

                const descValue =
                    desc.value.trim();


                /*
                | Cek judul
                */

                if (titleValue.length < 10) {

                    event.preventDefault();

                    titleWarning.textContent =
                        'Judul berita minimal 10 karakter.';

                    titleWarning.classList.remove('hidden');

                    title.focus();

                    return;
                }


                /*
                | Cek karakter judul
                */

                if (!/^[\p{L}\p{N}\s.,:;!?'"()\-\/%]+$/u.test(titleValue)) {

                    event.preventDefault();

                    titleWarning.textContent =
                        'Judul berita mengandung simbol atau karakter yang tidak diperbolehkan.';

                    titleWarning.classList.remove('hidden');

                    title.focus();

                    return;
                }


                /*
                | Cek URL judul
                */

                if (/https?:\/\/|www\./i.test(titleValue)) {

                    event.preventDefault();

                    titleWarning.textContent =
                        'Judul tidak boleh berisi URL atau alamat website.';

                    titleWarning.classList.remove('hidden');

                    title.focus();

                    return;
                }


                /*
                | Cek HTML judul
                */

                if (/<[^>]*>/i.test(titleValue)) {

                    event.preventDefault();

                    titleWarning.textContent =
                        'Judul tidak boleh berisi kode HTML atau script.';

                    titleWarning.classList.remove('hidden');

                    title.focus();

                    return;
                }


                /*
                | Cek tanda baca berulang pada judul
                */

                if (/([!?.,:;])\1{2,}/.test(titleValue)) {

                    event.preventDefault();

                    titleWarning.textContent =
                        'Judul mengandung tanda baca berulang yang tidak diperbolehkan.';

                    titleWarning.classList.remove('hidden');

                    title.focus();

                    return;
                }


                /*
                | Cek deskripsi
                */

                if (descValue.length < 20) {

                    event.preventDefault();

                    descWarning.textContent =
                        'Deskripsi berita minimal 20 karakter.';

                    descWarning.classList.remove('hidden');

                    desc.focus();

                    return;
                }


                /*
                | Cek HTML deskripsi
                */

                if (/<[^>]*>/i.test(descValue)) {

                    event.preventDefault();

                    descWarning.textContent =
                        'Deskripsi tidak boleh berisi kode HTML atau script.';

                    descWarning.classList.remove('hidden');

                    desc.focus();

                    return;
                }


                /*
                | Cek URL deskripsi
                */

                if (/https?:\/\/|www\./i.test(descValue)) {

                    event.preventDefault();

                    descWarning.textContent =
                        'Deskripsi tidak boleh berisi URL atau alamat website.';

                    descWarning.classList.remove('hidden');

                    desc.focus();

                    return;
                }


                /*
                | Cek tanda baca berulang pada deskripsi
                */

                if (/([!?.,:;])\1{2,}/.test(descValue)) {

                    event.preventDefault();

                    descWarning.textContent =
                        'Deskripsi mengandung tanda baca berulang yang tidak diperbolehkan.';

                    descWarning.classList.remove('hidden');

                    desc.focus();

                    return;
                }


                /*
                | Cek file jika user memilih file baru
                */

                if (file.files.length) {

                    const selectedFile = file.files[0];

                    const fileName =
                        selectedFile.name.toLowerCase();

                    const fileSize =
                        selectedFile.size;


                    const allowedExtensions = [
                        '.jpg',
                        '.jpeg',
                        '.png',
                        '.webp',
                        '.gif',
                        '.bmp'
                    ];


                    const validExtension =
                        allowedExtensions.some(
                            extension => fileName.endsWith(extension)
                        );


                    if (!validExtension) {

                        event.preventDefault();

                        fileError.textContent =
                            'File tidak valid. Format yang diperbolehkan: JPG, JPEG, PNG, WEBP, GIF, dan BMP.';

                        fileError.classList.remove('hidden');

                        file.focus();

                        return;
                    }


                    if (fileSize > 20 * 1024 * 1024) {

                        event.preventDefault();

                        fileError.textContent =
                            'Ukuran gambar terlalu besar. Maksimal 20 MB.';

                        fileError.classList.remove('hidden');

                        file.focus();

                        return;
                    }

                }

            });

        });

    </script>

@endsection