@extends('layouts.app')

@section('content')

    <x-common.page-breadcrumb pageTitle="Edit Berita" />

    @if (session('error'))
        <div class="mb-4 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 dark:border-red-900/50 dark:bg-red-900/20 dark:text-red-400">
            <svg class="h-5 w-5 shrink-0 fill-current" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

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

                {{-- JUDUL --}}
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
                        Judul 10-150 karakter. Wajib mengandung huruf dan hanya menggunakan tanda baca berita yang wajar.
                    </p>

                    <p id="title-warning" class="mt-1 hidden text-sm text-red-500"></p>

                    @error('title')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- KATEGORI --}}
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

                {{-- DESKRIPSI --}}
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

                    <p id="desc-warning" class="mt-1 hidden text-sm text-red-500"></p>

                    @error('desc')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- TAMBAH FILE BARU --}}
                <div class="md:col-span-2">
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Ganti File Berita (Opsional)
                    </label>

                    <input
                        type="file"
                        name="file"
                        id="file"
                        accept=".jpg,.jpeg,.png,.webp,.gif,.bmp"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    >

                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Format gambar: JPG, JPEG, PNG, WEBP, GIF, BMP. Maksimal 20 MB. Biarkan kosong jika tidak ingin mengubah gambar tersimpan.
                    </p>

                    <p id="file-error" class="mt-1 hidden text-sm text-red-500"></p>

                    @error('file')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- FILE LAMA --}}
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
                                    <img
                                        src="{{ asset('storage/' . $file->file) }}"
                                        alt="{{ $fileName }}"
                                        class="h-16 w-16 rounded-lg object-cover border border-gray-300 dark:border-gray-600"
                                    >
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-medium text-gray-800 dark:text-white">
                                            {{ $fileName }}
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            File gambar aktif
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

            {{-- BUTTON --}}
            <div class="mt-6 flex justify-end gap-3">
                <a
                    href="{{ route('News.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/[0.03]"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700 transition"
                >
                    Perbarui
                </button>
            </div>

        </form>

    </x-common.component-card>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const title = document.getElementById('title');
            const titleWarning = document.getElementById('title-warning');
            const desc = document.getElementById('desc');
            const descWarning = document.getElementById('desc-warning');
            const file = document.getElementById('file');
            const fileError = document.getElementById('file-error');
            const newsForm = document.getElementById('newsForm');

            function validateTitle(value) {
                if (value.length > 0 && value.length < 10) {
                    return 'Judul terlalu pendek. Minimal 10 karakter.';
                }
                if (value.length >= 10 && !/[a-zA-Z]/.test(value)) {
                    return 'Judul berita wajib mengandung huruf (tidak boleh hanya angka/simbol).';
                }
                if (!/^[a-zA-Z0-9\s.,:\-\'"!?\/%()]+$/u.test(value)) {
                    return 'Judul mengandung simbol yang tidak lazim. Hanya gunakan huruf, angka, dan tanda baca umum (.,:;!?\'"()-%/).';
                }
                if (/https?:\/\/|www\./i.test(value)) {
                    return 'Judul tidak boleh berisi link atau alamat website.';
                }
                if (/<[^>]*>/i.test(value)) {
                    return 'Judul tidak boleh berisi kode HTML atau script.';
                }
                if (/([!?.,:\-])\1{2,}/.test(value)) {
                    return 'Hindari tanda baca berulang (seperti !!! atau ???).';
                }
                return '';
            }

            title.addEventListener('input', function () {
                const val = title.value.trim();
                const error = validateTitle(val);
                if (error) {
                    titleWarning.textContent = error;
                    titleWarning.classList.remove('hidden');
                } else {
                    titleWarning.classList.add('hidden');
                    titleWarning.textContent = '';
                }
            });

            file.addEventListener('change', function () {
                fileError.classList.add('hidden');
                fileError.textContent = '';
                if (!file.files.length) return;

                const selectedFile = file.files[0];
                const fileName = selectedFile.name.toLowerCase();
                const allowedExtensions = ['.jpg', '.jpeg', '.png', '.webp', '.gif', '.bmp'];
                const validExtension = allowedExtensions.some(ext => fileName.endsWith(ext));

                if (!validExtension) {
                    fileError.textContent = 'Format tidak didukung. Gunakan file JPG, JPEG, PNG, WEBP, GIF, atau BMP.';
                    fileError.classList.remove('hidden');
                    file.value = '';
                    return;
                }

                if (selectedFile.size > 20 * 1024 * 1024) {
                    fileError.textContent = 'Ukuran gambar melebihi batas 20 MB.';
                    fileError.classList.remove('hidden');
                    file.value = '';
                }
            });

            newsForm.addEventListener('submit', function (event) {
                const titleVal = title.value.trim();
                const titleErr = validateTitle(titleVal);

                if (titleErr) {
                    event.preventDefault();
                    titleWarning.textContent = titleErr;
                    titleWarning.classList.remove('hidden');
                    title.focus();
                    return;
                }

                if (desc.value.trim().length < 20) {
                    event.preventDefault();
                    descWarning.textContent = 'Deskripsi berita minimal 20 karakter.';
                    descWarning.classList.remove('hidden');
                    desc.focus();
                }
            });
        });
    </script>

@endsection