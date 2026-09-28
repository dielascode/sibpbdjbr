@extends('layouts.app')

@section('content')

    <x-common.page-breadcrumb pageTitle="Tambah Berita" />

    <x-common.component-card title="Tambah Berita">

        <form
            action="{{ route('News.store') }}"
            method="POST"
            enctype="multipart/form-data"
            id="newsForm"
        >

            @csrf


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
                        value="{{ old('title') }}"
                        required
                        maxlength="150"
                        placeholder="Masukkan judul berita"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    >

                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Judul 10-150 karakter. Gunakan judul yang jelas dan sesuai isi berita.
                    </p>

                    {{-- Peringatan judul --}}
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
                                {{ old('category_id') == $category->id ? 'selected' : '' }}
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
                    >{{ old('desc') }}</textarea>

                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Deskripsi minimal 20 karakter dan maksimal 5.000 karakter.
                    </p>

                    {{-- Peringatan deskripsi --}}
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
                {{-- FILE --}}
                {{-- ===================================================== --}}

                <div class="md:col-span-2">

                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        File Berita
                    </label>

                    <input
                        type="file"
                        name="file"
                        id="file"
                        accept=".jpg,.jpeg,.png,.webp,.gif,.bmp"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    >

                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Format gambar: JPG, JPEG, PNG, WEBP, GIF, BMP. Maksimal 20 MB.
                    </p>

                    {{-- Error file --}}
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
                    Simpan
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


                // Minimal 10 karakter
                if (value.length > 0 && value.length < 10) {

                    titleWarning.textContent =
                        'Peringatan: judul terlalu pendek. Minimal 10 karakter.';

                    titleWarning.classList.remove('hidden');

                }


                // Tidak boleh seluruhnya huruf kapital
                if (
                    value.length >= 10 &&
                    value === value.toUpperCase() &&
                    /[A-Z]/.test(value)
                ) {

                    titleWarning.textContent =
                        'Peringatan: hindari menulis seluruh judul dengan huruf kapital.';

                    titleWarning.classList.remove('hidden');

                }


                // Tidak boleh URL
                if (/https?:\/\/|www\./i.test(value)) {

                    titleWarning.textContent =
                        'Judul tidak boleh berisi URL atau alamat website.';

                    titleWarning.classList.remove('hidden');

                }


                // Tidak boleh HTML
                if (/<[^>]*>/i.test(value)) {

                    titleWarning.textContent =
                        'Judul tidak boleh berisi kode HTML atau script.';

                    titleWarning.classList.remove('hidden');

                }


                // Tidak boleh tanda baca berulang
                if (/([!?.,:;])\1{2,}/.test(value)) {

                    titleWarning.textContent =
                        'Hindari penggunaan tanda baca berulang seperti !!!! atau ????';

                    titleWarning.classList.remove('hidden');

                }


                // Tidak boleh simbol khusus berulang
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


                // Minimal 20 karakter
                if (value.length > 0 && value.length < 20) {

                    descWarning.textContent =
                        'Peringatan: deskripsi terlalu pendek. Minimal 20 karakter.';

                    descWarning.classList.remove('hidden');

                }


                // Tidak boleh HTML
                if (/<[^>]*>/i.test(value)) {

                    descWarning.textContent =
                        'Deskripsi tidak boleh berisi kode HTML atau script.';

                    descWarning.classList.remove('hidden');

                }


                // Tidak boleh URL
                if (/https?:\/\/|www\./i.test(value)) {

                    descWarning.textContent =
                        'Deskripsi tidak boleh berisi URL atau alamat website.';

                    descWarning.classList.remove('hidden');

                }


                // Tidak boleh tanda baca berulang
                if (/([!?.,:;])\1{2,}/.test(value)) {

                    descWarning.textContent =
                        'Hindari penggunaan tanda baca berulang seperti !!!! atau ????';

                    descWarning.classList.remove('hidden');

                }


                // Tidak boleh simbol khusus berulang
                if (/[_@#$^&*+=|~`{}\[\]\\]{2,}/.test(value)) {

                    descWarning.textContent =
                        'Deskripsi mengandung simbol yang tidak diperbolehkan.';

                    descWarning.classList.remove('hidden');

                }

            });


            /*
            |--------------------------------------------------------------------------
            | VALIDASI FILE
            |--------------------------------------------------------------------------
            */

            file.addEventListener('change', function () {

                fileError.classList.add('hidden');
                fileError.textContent = '';


                if (!file.files.length) {
                    return;
                }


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


                // Format file
                if (!validExtension) {

                    fileError.textContent =
                        'File tidak valid. Format yang diperbolehkan: JPG, JPEG, PNG, WEBP, GIF, dan BMP.';

                    fileError.classList.remove('hidden');

                    file.value = '';

                    return;
                }


                // Maksimal 20 MB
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
            | VALIDASI SAAT SUBMIT
            |--------------------------------------------------------------------------
            */

            newsForm.addEventListener('submit', function (event) {

                const titleValue =
                    title.value.trim();

                const descValue =
                    desc.value.trim();


                /*
                | Judul
                */

                if (titleValue.length < 10) {

                    event.preventDefault();

                    titleWarning.textContent =
                        'Judul berita minimal 10 karakter.';

                    titleWarning.classList.remove('hidden');

                    title.focus();

                    return;
                }


                if (
                    !/^[\p{L}\p{N}\s.,:;!?'"()\-\/%]+$/u.test(titleValue)
                ) {

                    event.preventDefault();

                    titleWarning.textContent =
                        'Judul berita mengandung simbol atau karakter yang tidak diperbolehkan.';

                    titleWarning.classList.remove('hidden');

                    title.focus();

                    return;
                }


                if (/https?:\/\/|www\./i.test(titleValue)) {

                    event.preventDefault();

                    titleWarning.textContent =
                        'Judul tidak boleh berisi URL atau alamat website.';

                    titleWarning.classList.remove('hidden');

                    title.focus();

                    return;
                }


                if (/<[^>]*>/i.test(titleValue)) {

                    event.preventDefault();

                    titleWarning.textContent =
                        'Judul tidak boleh berisi kode HTML atau script.';

                    titleWarning.classList.remove('hidden');

                    title.focus();

                    return;
                }


                if (/([!?.,:;])\1{2,}/.test(titleValue)) {

                    event.preventDefault();

                    titleWarning.textContent =
                        'Judul mengandung tanda baca berulang yang tidak diperbolehkan.';

                    titleWarning.classList.remove('hidden');

                    title.focus();

                    return;
                }


                /*
                | Deskripsi
                */

                if (descValue.length < 20) {

                    event.preventDefault();

                    descWarning.textContent =
                        'Deskripsi berita minimal 20 karakter.';

                    descWarning.classList.remove('hidden');

                    desc.focus();

                    return;
                }


                if (
                    !/^[\s\S]+$/u.test(descValue)
                ) {

                    event.preventDefault();

                    descWarning.textContent =
                        'Deskripsi berita harus diisi.';

                    descWarning.classList.remove('hidden');

                    desc.focus();

                    return;
                }


                if (/<[^>]*>/i.test(descValue)) {

                    event.preventDefault();

                    descWarning.textContent =
                        'Deskripsi tidak boleh berisi kode HTML atau script.';

                    descWarning.classList.remove('hidden');

                    desc.focus();

                    return;
                }


                if (/https?:\/\/|www\./i.test(descValue)) {

                    event.preventDefault();

                    descWarning.textContent =
                        'Deskripsi tidak boleh berisi URL atau alamat website.';

                    descWarning.classList.remove('hidden');

                    desc.focus();

                    return;
                }


                if (/([!?.,:;])\1{2,}/.test(descValue)) {

                    event.preventDefault();

                    descWarning.textContent =
                        'Deskripsi mengandung tanda baca berulang yang tidak diperbolehkan.';

                    descWarning.classList.remove('hidden');

                    desc.focus();

                    return;
                }


                /*
                | File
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