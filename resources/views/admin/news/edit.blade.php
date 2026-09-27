@extends('layouts.app')

@section('content')

    <x-common.page-breadcrumb pageTitle="Edit Berita" />

    <x-common.component-card title="Edit Berita">

        <form
            action="{{ route('News.update', $news->id) }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                {{-- Judul --}}
                <div>

                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Judul Berita
                    </label>

                    <input
                        type="text"
                        name="title"
                        value="{{ old('title', $news->title) }}"
                        required
                        maxlength="255"
                        placeholder="Masukkan judul berita"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    >

                    @error('title')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- Kategori --}}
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


                {{-- Deskripsi --}}
                <div class="md:col-span-2">

                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Deskripsi Berita
                    </label>

                    <textarea
                        name="desc"
                        required
                        rows="5"
                        placeholder="Masukkan deskripsi berita"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    >{{ old('desc', $news->desc) }}</textarea>

                    @error('desc')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- File Baru --}}
                <div class="md:col-span-2">

                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        File Berita
                    </label>

                    <input
                        type="file"
                        name="file"
                        accept=".jpg,.jpeg,.png,.pdf,.doc,.docx"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                    >

                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Pilih file jika ingin menambahkan file baru. File lama tetap tersimpan.
                    </p>

                    @error('file')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

            </div>


            {{-- File Lama --}}
            <div class="mt-6">

                <label class="mb-3 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    File yang Sudah Tersimpan
                </label>

                @if ($news->files && $news->files->count() > 0)

                    <div class="space-y-3">

                        @foreach ($news->files as $file)

                            @php
                                $extension = strtolower(
                                    pathinfo($file->file, PATHINFO_EXTENSION)
                                );
                            @endphp

                            <div class="flex items-center gap-4 rounded-lg border border-gray-300 p-3 dark:border-gray-700">

                                {{-- Jika gambar --}}
                                @if (in_array($extension, ['jpg', 'jpeg', 'png']))

                                    <img
                                        src="{{ asset('storage/' . $file->file) }}"
                                        alt="{{ basename($file->file) }}"
                                        class="h-16 w-16 rounded-lg object-cover"
                                    >

                                @else

                                    {{-- Jika PDF/DOC --}}
                                    <div class="flex h-16 w-16 items-center justify-center rounded-lg bg-gray-200 text-xs font-medium text-gray-600 dark:bg-gray-700 dark:text-gray-300">
                                        {{ strtoupper($extension) }}
                                    </div>

                                @endif


                                {{-- Nama File --}}
                                <div>

                                    <p class="text-sm font-medium text-gray-800 dark:text-white">
                                        {{ basename($file->file) }}
                                    </p>

                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        File tersimpan
                                    </p>

                                </div>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="rounded-lg border border-gray-300 p-4 dark:border-gray-700">

                        <p class="text-sm text-gray-500">
                            Belum ada file yang tersimpan.
                        </p>

                    </div>

                @endif

            </div>


            {{-- Button --}}
            <div class="flex justify-end gap-3 mt-6">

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

@endsection