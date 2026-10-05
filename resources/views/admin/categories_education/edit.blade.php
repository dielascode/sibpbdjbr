
@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Edit Kategori Edukasi" />

    <div class="space-y-6">
        <x-common.component-card title="Form Edit Kategori Edukasi">

            {{-- Pesan validasi --}}
            @if ($errors->any())
                <div class="mb-5 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                action="{{ route('edukasi.categories.update', $category->id) }}"
                method="POST">
                @csrf
                @method('PUT')

                <div class="mb-5">
                    <label for="name"
                        class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Nama Kategori Edukasi
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $category->name) }}"
                        placeholder="Masukkan nama kategori"
                        maxlength="100"
                        required
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                    >

                    <p class="mt-2 text-xs text-gray-500">
                        Nama kategori hanya boleh berisi huruf dan spasi.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <button
                        type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                        Simpan Perubahan
                    </button>

                    <a
                        href="{{ route('edukasi.categories.index') }}"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300">
                        Batal
                    </a>
                </div>
            </form>

        </x-common.component-card>
    </div>
@endsection