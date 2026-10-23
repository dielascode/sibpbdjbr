
@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Master Kategori Edukasi" />

    <div class="space-y-6">
        <x-common.component-card title="Master Data Kategori Edukasi">

            {{-- Notifikasi berhasil --}}
            @if (session('success'))
                <div class="mb-4 rounded-lg border border-green-300 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Notifikasi gagal --}}
            @if (session('error'))
                <div class="mb-4 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Pesan validasi --}}
            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Tombol tambah kategori --}}
            <div class="mb-5 flex justify-end">
                @canedit
                <a href="{{ route('edukasi.categories.create') }}"
                   class="inline-flex items-center rounded-lg bg-blue-600 px-5 py-3 text-sm font-medium text-white hover:bg-blue-700">
                    + Tambah Kategori
                </a>
                @endcanedit
            </div>

            {{-- Tabel kategori edukasi --}}
            <div class="w-full overflow-x-auto">
                <table class="w-full min-w-[700px] border-collapse text-left text-sm">

                    <thead>
                        <tr class="border-b border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-800">
                            <th class="w-16 px-4 py-3 font-semibold text-gray-700 dark:text-gray-200">
                                No.
                            </th>

                            <th class="px-4 py-3 font-semibold text-gray-700 dark:text-gray-200">
                                Nama Kategori
                            </th>

                            <th class="w-40 px-4 py-3 font-semibold text-gray-700 dark:text-gray-200">
                                Dibuat
                            </th>

                            <th class="w-48 px-4 py-3 text-center font-semibold text-gray-700 dark:text-gray-200">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($categories as $category)
                            <tr class="border-b border-gray-100 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800">

                                {{-- Nomor --}}
                                <td class="px-4 py-3 text-gray-700 dark:text-gray-300">
                                    {{ $loop->iteration }}
                                </td>

                                {{-- Nama kategori --}}
                                <td class="px-4 py-3 font-medium text-gray-800 dark:text-white">
                                    {{ $category->name }}
                                </td>

                                {{-- Tanggal dibuat --}}
                                <td class="px-4 py-3 text-gray-600 dark:text-gray-400">
                                    {{ $category->created_at?->format('d-m-Y') ?? '-' }}
                                </td>

                                
                                
                                {{-- Kolom aksi --}}
                                <td class="px-4 py-3">
                                    <div style="display: flex; flex-direction: column; align-items: center; gap: 8px;">

                                        {{-- Tombol Edit --}}
                                        <a
                                            href="{{ route('edukasi.categories.edit', $category->id) }}"
                                            style="display: inline-block; width: 80px; padding: 8px 12px; text-align: center; background-color: #eab308; color: #ffffff; border-radius: 8px; font-size: 12px; font-weight: 600;">
                                            Edit
                                        </a>

                                        {{-- Tombol Hapus --}}
                                        <form
                                            action="{{ route('edukasi.categories.destroy', $category->id) }}"
                                            method="POST"
                                            style="display: block; margin: 0;"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                style="display: block !important; visibility: visible !important; opacity: 1 !important; position: relative; z-index: 10; width: 80px; padding: 8px 12px; text-align: center; background-color: #dc2626 !important; color: #ffffff !important; border: none; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer;">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="4"
                                    class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                    Belum ada kategori edukasi. Silakan tambahkan kategori terlebih dahulu.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </x-common.component-card>
    </div>
@endsection