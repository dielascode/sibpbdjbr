
@extends('layouts.app')

@section('content')

    <div class="w-full max-w-full overflow-hidden">

        <x-common.page-breadcrumb pageTitle="Kategori Berita" />

        @if (session('success'))
            <div class="mb-4 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif

        <div class="rounded-2xl border border-gray-200 bg-white pt-4 dark:border-gray-800 dark:bg-white/[0.03]">

            <div class="mb-4 flex flex-col gap-2 px-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                        Category Management
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Kelola kategori berita sistem SIBPBD.
                    </p>
                </div>
                @canedit
                <a href="{{ route('categories.create') }}"
                   class="inline-flex items-center justify-center rounded-lg bg-blue-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-600">
                    + Tambah Kategori
                </a>
                @endcanedit
            </div>

            <div class="w-full overflow-x-auto px-5 pb-5">
                <table class="w-full min-w-[600px] divide-y divide-gray-200 dark:divide-gray-700">

                    <thead>
                        <tr>
                            <th class="px-3 py-3 text-left text-xs font-medium uppercase text-gray-500">No</th>
                            <th class="px-3 py-3 text-left text-xs font-medium uppercase text-gray-500">Nama Kategori</th>
                            <th class="px-3 py-3 text-left text-xs font-medium uppercase text-gray-500">Tanggal Input</th>
                            <th class="px-3 py-3 text-center text-xs font-medium uppercase text-gray-500">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($categories as $index => $category)
                            <tr class="transition hover:bg-gray-50/60 dark:hover:bg-white/[0.02]">

                                <td class="px-3 py-4 text-sm text-gray-500">
                                    {{ $index + 1 }}
                                </td>

                                <td class="px-3 py-4 text-sm font-medium text-gray-800 dark:text-white">
                                    {{ $category->name }}
                                </td>

                                <td class="px-3 py-4 text-sm text-gray-500 dark:text-gray-400">
                                    {{ $category->created_at?->format('d-m-Y H:i') ?? '-' }}
                                </td>

                                <td class="px-3 py-4">
                                    <div class="flex justify-center gap-2">

                                        <a href="{{ route('categories.edit', $category->id) }}"
                                           class="rounded-lg border border-blue-200 px-3 py-1.5 text-sm text-blue-600 hover:bg-blue-50">
                                            Edit
                                        </a>

                                        <form action="{{ route('categories.destroy', $category->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="rounded-lg border border-red-200 px-3 py-1.5 text-sm text-red-600 hover:bg-red-50">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-sm text-gray-500">
                                    Belum ada data kategori berita.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

@endsection