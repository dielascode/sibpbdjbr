@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-6xl p-6">
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Manajemen Struktur Organisasi</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Kelola jabatan dan nama pejabat yang tampil pada bagan halaman publik.</p>
        </div>
        <a href="{{ route('organization-structures.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">
            + Tambah Unit / Pejabat
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
            {{ session('error') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-700 dark:border-slate-700 dark:bg-slate-900/50 dark:text-slate-300">
                    <tr>
                        <th class="px-4 py-3.5">Urutan</th>
                        <th class="px-4 py-3.5">Level</th>
                        <th class="px-4 py-3.5">Unit / Label Utama</th>
                        <th class="px-4 py-3.5">Jabatan / Bidang</th>
                        <th class="px-4 py-3.5">Nama Pejabat</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse ($structures as $item)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/40">
                            <td class="px-4 py-3.5 font-medium">{{ $item->sort_order }}</td>
                            <td class="px-4 py-3.5">
                                @if ($item->tier === 1)
                                    <span class="rounded-full bg-slate-900 px-2.5 py-1 text-xs font-semibold text-amber-400">
                                        Pimpinan (Tier 1)
                                    </span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700 dark:bg-slate-700 dark:text-slate-200">
                                        Bidang / Staf (Tier 2)
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 font-semibold text-slate-900 dark:text-white">{{ $item->unit_name }}</td>
                            <td class="px-4 py-3.5">{{ $item->position_title ?? '-' }}</td>
                            <td class="px-4 py-3.5 font-medium text-slate-800 dark:text-slate-200">{{ $item->official_name }}</td>
                            <td class="px-4 py-3.5">
                                @if ($item->is_active)
                                    <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-800">Aktif</span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-slate-200 px-2.5 py-0.5 text-xs font-medium text-slate-700">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('organization-structures.edit', $item) }}"
                                       class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-600 dark:text-slate-200 dark:hover:bg-slate-700">
                                        Edit
                                    </a>

                                    @if ($item->tier !== 1)
                                        <form action="{{ route('organization-structures.destroy', $item) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus unit {{ addslashes($item->unit_name) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-rose-700">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-slate-500">
                                Belum ada data struktur organisasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
