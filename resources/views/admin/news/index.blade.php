@extends('layouts.app')

@section('content')

{{-- Container Utama: Menjaga layout tetap presisi tanpa ada bagian yang tembus/jebol --}}
<div class="w-full max-w-full overflow-hidden">

    <x-common.page-breadcrumb pageTitle="Berita" />

    {{-- Alert Notifikasi Sukses --}}
    @if (session('success'))
        <div class="mb-4 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800 dark:border-green-900/50 dark:bg-green-900/20 dark:text-green-400">
            <svg class="h-5 w-5 shrink-0 fill-current" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Alert Notifikasi Gagal --}}
    @if (session('error'))
        <div class="mb-4 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 dark:border-red-900/50 dark:bg-red-900/20 dark:text-red-400">
            <svg class="h-5 w-5 shrink-0 fill-current" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
            </svg>
            <span class="font-medium">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Card Container --}}
    <div class="rounded-2xl border border-gray-200 bg-white pt-4 dark:border-gray-800 dark:bg-white/[0.03]">

        <!-- Header Card -->
        <div class="flex flex-col gap-2 px-5 mb-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                    News Management
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Kelola data berita sistem SIBPBD.
                </p>
            </div>

            <div>
                @canedit
                <a
                    href="{{ route('News.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs hover:bg-blue-600 transition"
                >
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10 4.16669V15.8334M4.16667 10H15.8333" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Tambah Berita
                </a>
                @endcanedit
            </div>
        </div>

        <!-- Tabel Container -->
        <div class="w-full overflow-x-auto px-5 pb-5">
            <table class="w-full table-fixed divide-y divide-gray-200 dark:divide-gray-700 min-w-[720px]">

                {{-- Kolom Tabel --}}
                <colgroup>
                    <col style="width: 44px;">                 {{-- # --}}
                    <col style="width: 18%;">                   {{-- Judul --}}
                    <col style="width: 20%;">                   {{-- Kategori --}}
                    <col style="width: 22%;">                   {{-- Deskripsi --}}
                    <col style="width: 140px;">                 {{-- File --}}
                    <col style="width: 110px;">                 {{-- Tanggal --}}
                    <col style="width: 95px;">                  {{-- User --}}
                    <col style="width: 60px;">                  {{-- Aksi --}}
                </colgroup>

                {{-- Header Tabel --}}
                <thead>
                    <tr class="border-y border-gray-200 dark:border-gray-700 bg-transparent">
                        <th class="px-2 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">#</th>
                        <th class="px-3 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">Judul</th>
                        <th class="px-3 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">Kategori</th>
                        <th class="px-3 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">Deskripsi</th>
                        <th class="px-3 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">File</th>
                        <th class="px-3 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400 whitespace-nowrap">Tanggal Input</th>
                        <th class="px-3 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400 whitespace-nowrap">Diinput Oleh</th>
                        <th class="px-2 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">Aksi</th>
                    </tr>
                </thead>

                {{-- Body Tabel --}}
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($news as $index => $item)
                        <tr class="hover:bg-gray-50/60 dark:hover:bg-white/[0.02] transition">

                            {{-- No --}}
                            <td class="px-2 py-4 whitespace-nowrap text-center text-sm text-gray-500 dark:text-gray-400">
                                {{ $index + 1 }}
                            </td>

                            {{-- Judul --}}
                            <td class="px-3 py-4 text-sm font-medium text-gray-900 dark:text-white">
                                <p class="truncate" title="{{ $item->title }}">
                                    {{ $item->title }}
                                </p>
                            </td>

                            {{-- Kategori (Tampilan Elegan & Nyaman di Mode Gelap/Terang) --}}
                            <td class="px-3 py-4">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium border border-blue-200/70 bg-blue-50/90 text-blue-700 shadow-xs dark:border-blue-500/20 dark:bg-blue-500/10 dark:text-blue-400">
                                    <span class="h-1.5 w-1.5 rounded-full bg-blue-600 dark:bg-blue-400 shrink-0"></span>
                                    <span class="truncate" title="{{ $item->category->name ?? '-' }}">
                                        {{ $item->category->name ?? '-' }}
                                    </span>
                                </span>
                            </td>

                            {{-- Deskripsi --}}
                            <td class="px-3 py-4 text-sm text-gray-500 dark:text-gray-400">
                                <p class="truncate break-all" title="{{ $item->desc }}">
                                    {{ $item->desc }}
                                </p>
                            </td>

                            {{-- File --}}
                            <td class="px-3 py-4 whitespace-nowrap">
                                @forelse ($item->files as $file)
                                    @php
                                        $extension = strtolower(pathinfo($file->file, PATHINFO_EXTENSION));
                                        $fileName = basename($file->file);
                                        $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp']);
                                    @endphp

                                    <div class="flex items-center gap-2 overflow-hidden max-w-full">
                                        @if ($isImage)
                                            <img
                                                src="{{ asset('storage/' . $file->file) }}"
                                                alt="{{ $fileName }}"
                                                class="h-7 w-7 shrink-0 rounded object-cover border border-gray-200 dark:border-gray-700"
                                            >
                                        @else
                                            <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded bg-gray-100 text-[9px] font-bold text-gray-700 dark:bg-gray-800 dark:text-gray-300 border border-gray-200 dark:border-gray-700">
                                                {{ strtoupper($extension) }}
                                            </div>
                                        @endif

                                        <span class="truncate text-xs text-gray-600 dark:text-gray-400" title="{{ $fileName }}">
                                            {{ Str::limit($fileName, 10, '...' . $extension) }}
                                        </span>
                                    </div>
                                @empty
                                    <span class="text-xs text-gray-400 italic">
                                        -
                                    </span>
                                @endforelse
                            </td>

                            {{-- Tanggal Input --}}
                            <td class="px-3 py-4 whitespace-nowrap text-xs text-gray-500 dark:text-gray-400">
                                {{ $item->created_at ? $item->created_at->format('d-m-Y H:i') : '-' }}
                            </td>

                            {{-- Diinput Oleh --}}
                            <td class="px-3 py-4 whitespace-nowrap text-xs text-gray-700 dark:text-gray-300">
                                <p class="truncate" title="{{ $item->user->name ?? '-' }}">
                                    {{ $item->user->name ?? '-' }}
                                </p>
                            </td>

                            {{-- Aksi Dropdown --}}
                            <td class="px-2 py-4 whitespace-nowrap text-center">
                                <div class="flex justify-center relative">
                                    <x-common.table-dropdown>
                                        <x-slot name="button">
                                            <button type="button" aria-haspopup="true" aria-expanded="false" class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                                                <svg class="fill-current" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M5.99902 10.245C6.96552 10.245 7.74902 11.0285 7.74902 11.995V12.005C7.74902 12.9715 6.96552 13.755 5.99902 13.755C5.03253 13.755 4.24902 12.9715 4.24902 12.005V11.995C4.24902 11.0285 5.03253 10.245 5.99902 10.245ZM17.999 10.245C18.9655 10.245 19.749 11.0285 19.749 11.995V12.005C19.749 12.9715 18.9655 13.755 17.999 13.755C17.0325 13.755 16.249 12.9715 16.249 12.005V11.995C16.249 11.0285 17.0325 10.245 17.999 10.245ZM13.749 11.995C13.749 11.0285 12.9655 10.245 11.999 10.245C11.0325 10.245 10.249 11.0285 10.249 11.995V12.005C10.249 12.9715 11.0325 13.755 11.999 13.755C12.9655 13.755 13.749 12.9715 13.749 12.005V11.995Z" fill="currentColor" />
                                                </svg>
                                            </button>
                                        </x-slot>

                                        <x-slot name="content">
                                            <a href="{{ route('News.edit', $item->id) }}"
                                                class="flex w-full px-3 py-2 font-medium text-start text-gray-500 rounded-lg text-theme-xs hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300">
                                                Edit
                                            </a>

                                            <form action="{{ route('News.destroy', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    onclick="return confirm('Yakin ingin menghapus berita ini?')"
                                                    class="flex w-full px-3 py-2 font-medium text-start text-red-500 rounded-lg text-theme-xs hover:bg-red-50 hover:text-red-700 dark:text-red-400 dark:hover:bg-red-900/20">
                                                    Hapus
                                                </button>
                                            </form>
                                        </x-slot>
                                    </x-common.table-dropdown>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                Belum ada data berita.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection