@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Berita" />

    @if (session('success'))
        <div class="mb-4 rounded-lg border border-success-500 bg-success-50 px-4 py-3 text-sm text-success-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-6 py-5 dark:border-gray-800">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Daftar Berita</h3>
            <div class="flex gap-3">
                <form method="GET" action="{{ route('News.index') }}">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul..."
                           class="h-10 rounded-lg border border-gray-300 bg-transparent px-4 text-sm dark:border-gray-700 dark:text-white/90">
                </form>
                <a href="{{ route('News.create') }}" class="rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">+ Tambah Berita</a>
            </div>
        </div>

        <div class="overflow-x-auto p-4 sm:p-6">
            <table class="min-w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-gray-200 text-gray-500 dark:border-gray-800">
                        <th class="px-3 py-3 font-medium">Gambar</th>
                        <th class="px-3 py-3 font-medium">Judul</th>
                        <th class="px-3 py-3 font-medium">Kategori</th>
                        <th class="px-3 py-3 font-medium">Tanggal Terbit</th>
                        <th class="px-3 py-3 font-medium">Status</th>
                        <th class="px-3 py-3 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 dark:text-gray-300">
                    @forelse ($news as $item)
                        <tr class="border-b border-gray-100 dark:border-gray-800">
                            <td class="px-3 py-3">
                                @if ($item->cover())
                                    <img src="{{ asset($item->cover()) }}" class="h-12 w-20 rounded-md object-cover" alt="">
                                @endif
                            </td>
                            <td class="px-3 py-3 font-medium text-gray-800 dark:text-white/90">
                                @if ($item->status === 'terbit')
                                    <a href="{{ route('berita.show', $item->slug) }}" target="_blank" class="hover:text-brand-500">{{ $item->title }}</a>
                                @else
                                    {{ $item->title }}
                                @endif
                            </td>
                            <td class="px-3 py-3">{{ $item->category?->name ?? '-' }}</td>
                            <td class="px-3 py-3">{{ $item->published_at?->format('d-m-Y') ?? '-' }}</td>
                            <td class="px-3 py-3">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-medium
                                    {{ $item->status === 'terbit' ? 'bg-success-50 text-success-700' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $item->status === 'terbit' ? 'Terbit' : 'Draf' }}
                                </span>
                            </td>
                            <td class="px-3 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('News.edit', $item->id) }}" class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-white/5">Edit</a>
                                    <form action="{{ route('News.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus berita ini?')">
                                        @csrf @method('DELETE')
                                        <button class="rounded-lg border border-error-300 px-3 py-1.5 text-xs text-error-600 hover:bg-error-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-3 py-8 text-center text-gray-500">Belum ada berita.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">{{ $news->links() }}</div>
        </div>
    </div>
@endsection