@extends('layouts.app')

@section('content')

    {{-- CSS khusus halaman News --}}
    <style>
        html,
        body {
            overflow-x: hidden !important;
            max-width: 100% !important;
            background-color: #101828 !important;
        }

        .news-page {
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
        }

        .news-card {
            width: 100%;
            max-width: 100%;
            overflow: hidden;
        }

        .news-table-wrapper {
            width: 100%;
            max-width: 100%;
            overflow: hidden;
        }

        .news-table {
            width: 100%;
            max-width: 100%;
            table-layout: fixed;
        }
    </style>


    <div class="news-page">

        <x-common.page-breadcrumb pageTitle="Berita" />


        <x-common.component-card
            title="News Management"
            desc="Kelola data berita sistem SIBPBD."
            class="news-card"
        >

            {{-- Tombol Tambah --}}
            <div class="mb-5 flex justify-end">

                <a
                    href="{{ route('News.create') }}"
                    class="rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600"
                >
                    + Tambah Berita
                </a>

            </div>


            {{-- Tabel --}}
            <div class="news-table-wrapper">

                <table class="news-table text-left text-sm">

                    <colgroup>

                        <col style="width: 5%;">

                        <col style="width: 13%;">

                        <col style="width: 15%;">

                        <col style="width: 18%;">

                        <col style="width: 20%;">

                        <col style="width: 12%;">

                        <col style="width: 8%;">

                        <col style="width: 15%;">

                    </colgroup>


                    {{-- Header --}}
                    <thead class="border-b border-gray-200 dark:border-gray-700">

                        <tr>

                            <th class="px-3 py-4 font-medium text-gray-500">
                                #
                            </th>

                            <th class="px-3 py-4 font-medium text-gray-500">
                                Judul
                            </th>

                            <th class="px-3 py-4 font-medium text-gray-500">
                                Kategori
                            </th>

                            <th class="px-3 py-4 font-medium text-gray-500">
                                Deskripsi
                            </th>

                            <th class="px-3 py-4 font-medium text-gray-500">
                                File
                            </th>

                            <th class="px-3 py-4 font-medium text-gray-500">
                                Tanggal Input
                            </th>

                            <th class="px-3 py-4 font-medium text-gray-500">
                                Diinput Oleh
                            </th>

                            <th class="px-3 py-4 text-center font-medium text-gray-500">
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    {{-- Data --}}
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">

                        @forelse ($news as $index => $item)

                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800">

                                {{-- No --}}
                                <td class="px-3 py-4 text-gray-700 dark:text-gray-300">
                                    {{ $index + 1 }}
                                </td>


                                {{-- Judul --}}
                                <td class="px-3 py-4">

                                    <p
                                        class="truncate font-medium text-gray-800 dark:text-white"
                                        title="{{ $item->title }}"
                                    >
                                        {{ $item->title }}
                                    </p>

                                </td>


                                {{-- Kategori --}}
                                <td class="px-3 py-4">

                                    <p
                                        class="truncate text-gray-700 dark:text-gray-300"
                                        title="{{ $item->category->name ?? '-' }}"
                                    >
                                        {{ $item->category->name ?? '-' }}
                                    </p>

                                </td>


                                {{-- Deskripsi --}}
                                <td class="px-3 py-4">

                                    <p
                                        class="truncate text-gray-600 dark:text-gray-400"
                                        title="{{ $item->desc }}"
                                    >
                                        {{ $item->desc }}
                                    </p>

                                </td>


                                {{-- File --}}
                                <td class="px-3 py-4">

                                    @forelse ($item->files as $file)

                                        @php

                                            $extension = strtolower(
                                                pathinfo(
                                                    $file->file,
                                                    PATHINFO_EXTENSION
                                                )
                                            );

                                            $fileName = basename($file->file);

                                        @endphp


                                        <div class="flex min-w-0 max-w-full items-center gap-2">

                                            {{-- Gambar --}}
                                            @if (
                                                in_array(
                                                    $extension,
                                                    [
                                                        'jpg',
                                                        'jpeg',
                                                        'png',
                                                        'gif',
                                                        'webp'
                                                    ]
                                                )
                                            )

                                                <img
                                                    src="{{ asset('storage/' . $file->file) }}"
                                                    alt="{{ $fileName }}"
                                                    class="h-9 w-9 shrink-0 rounded object-cover"
                                                >

                                            @else

                                                <div
                                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded bg-gray-200 text-[9px] font-medium text-gray-600 dark:bg-gray-700 dark:text-gray-300"
                                                >
                                                    {{ strtoupper($extension) }}
                                                </div>

                                            @endif


                                            {{-- Nama file --}}
                                            <span
                                                class="min-w-0 truncate text-xs text-gray-600 dark:text-gray-400"
                                                title="{{ $fileName }}"
                                            >
                                                {{ $fileName }}
                                            </span>

                                        </div>

                                    @empty

                                        <span class="text-xs text-gray-400">
                                            Tidak ada file
                                        </span>

                                    @endforelse

                                </td>


                                {{-- Tanggal --}}
                                <td class="px-3 py-4">

                                    <p class="truncate whitespace-nowrap text-gray-700 dark:text-gray-300">

                                        {{ $item->created_at
                                            ? $item->created_at->format('d-m-Y H:i')
                                            : '-'
                                        }}

                                    </p>

                                </td>


                                {{-- User --}}
                                <td class="px-3 py-4">

                                    <p
                                        class="truncate text-gray-700 dark:text-gray-300"
                                        title="{{ $item->user->name ?? '-' }}"
                                    >
                                        {{ $item->user->name ?? '-' }}
                                    </p>

                                </td>


                                {{-- Aksi --}}
                                <td class="px-3 py-4">

                                    <div class="flex items-center justify-center gap-1">

                                        <a
                                            href="{{ route('News.edit', $item->id) }}"
                                            class="rounded-lg bg-blue-500 px-2.5 py-2 text-xs font-medium text-white hover:bg-blue-600"
                                        >
                                            Edit
                                        </a>


                                        <form
                                            action="{{ route('News.destroy', $item->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus berita ini?')"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="rounded-lg bg-red-500 px-2.5 py-2 text-xs font-medium text-white hover:bg-red-600"
                                            >
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="8"
                                    class="px-5 py-10 text-center text-gray-500"
                                >
                                    Belum ada data berita.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </x-common.component-card>

    </div>

@endsection