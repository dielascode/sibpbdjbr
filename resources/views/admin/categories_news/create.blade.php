
@extends('layouts.app')

@section('content')

    <x-common.page-breadcrumb pageTitle="Tambah Kategori Berita" />

    @if (session('error'))
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <x-common.component-card title="Tambah Kategori Berita">

        <form action="{{ route('categories.store') }}"
              method="POST"
              id="categoryForm">
            @csrf

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label for="name"
                           class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Nama Kategori
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name') }}"
                        required
                        minlength="2"
                        maxlength="100"
                        autocomplete="off"
                        placeholder="Masukkan nama kategori"
                        class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                    >

                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Isi 2–100 karakter. Hanya huruf dan spasi.
                    </p>

                    <p id="name-warning"
                       class="mt-1 hidden rounded-md border border-red-200 bg-red-50 p-2 text-sm text-red-600"
                       role="alert"
                       aria-live="polite"></p>

                    @error('name')
                        <p class="mt-1 rounded-md border border-red-200 bg-red-50 p-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <a href="{{ route('categories.index') }}"
                   class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">
                    Batal
                </a>

                <button type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                    Simpan
                </button>
            </div>
        </form>

    </x-common.component-card>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('categoryForm');
            const input = document.getElementById('name');
            const warning = document.getElementById('name-warning');

            function validateName(value) {
                if (value.trim() === '') {
                    return 'Nama kategori wajib diisi.';
                }

                if (value.trim().length < 2) {
                    return 'Nama kategori minimal 2 karakter.';
                }

                if (value.length > 100) {
                    return 'Nama kategori maksimal 100 karakter.';
                }

                if (!/^[\p{L} ]+$/u.test(value)) {
                    return 'Nama kategori hanya boleh berisi huruf dan spasi. Angka dan simbol tidak diperbolehkan.';
                }

                return '';
            }

            function showWarning(message) {
                warning.textContent = message;
                warning.classList.toggle('hidden', message === '');
                input.setAttribute('aria-invalid', message ? 'true' : 'false');
            }

            input.addEventListener('input', function () {
                showWarning(validateName(input.value));
            });

            form.addEventListener('submit', function (event) {
                const message = validateName(input.value);

                if (message) {
                    event.preventDefault();
                    showWarning(message);
                    input.focus();
                }
            });
        });
    </script>

@endsection