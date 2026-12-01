@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Panduan Bencana" />

    @if (session('success'))
        <div class="mb-4 rounded-lg border border-success-500 bg-success-50 px-4 py-3 text-sm text-success-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="flex items-center justify-between border-b border-gray-200 px-6 py-5 dark:border-gray-800">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Daftar Panduan Bencana</h3>
            <a href="{{ route('mitigations.create') }}"
               class="rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
                + Tambah Panduan
            </a>
        </div>

        <div class="overflow-x-auto p-4 sm:p-6">
            <table class="min-w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-gray-200 text-gray-500 dark:border-gray-800">
                        <th class="px-3 py-3 font-medium">Urutan</th>
                        <th class="px-3 py-3 font-medium">Bencana</th>
                        <th class="px-3 py-3 font-medium">Status</th>
                        <th class="px-3 py-3 font-medium">Tahap</th>
                        <th class="px-3 py-3 font-medium">Poster</th>
                        <th class="px-3 py-3 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 dark:text-gray-300">
                    @forelse ($mitigations as $m)
                        @php $soon = empty($m->stages) && empty($m->tips_groups) && ! $m->tips_title; @endphp
                        <tr class="border-b border-gray-100 dark:border-gray-800">
                            <td class="px-3 py-3">{{ $m->sort_order }}</td>
                            <td class="px-3 py-3">
                                <a href="{{ route('public.informasi', ['slug' => $m->slug]) }}" target="_blank"
                                   class="font-medium text-gray-800 hover:text-brand-500 dark:text-white/90">{{ $m->name }}</a>
                            </td>
                            <td class="px-3 py-3">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-medium
                                    {{ $soon ? 'bg-warning-50 text-warning-700' : 'bg-success-50 text-success-700' }}">
                                    {{ $soon ? 'Segera' : 'Aktif' }}
                                </span>
                            </td>
                            <td class="px-3 py-3">{{ count($m->stages ?? []) }}</td>
                            <td class="px-3 py-3">{{ $m->posterCount() }}</td>
                            <td class="px-3 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('mitigations.edit', $m) }}"
                                       class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-white/5">Edit</a>
                                    <form action="{{ route('mitigations.destroy', $m) }}" method="POST"
                                          onsubmit="return confirm('Hapus panduan {{ $m->name }}?')">
                                        @csrf @method('DELETE')
                                        <button class="rounded-lg border border-error-300 px-3 py-1.5 text-xs text-error-600 hover:bg-error-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-3 py-8 text-center text-gray-500">Belum ada panduan bencana.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">{{ $mitigations->links() }}</div>
        </div>
    </div>
@endsection