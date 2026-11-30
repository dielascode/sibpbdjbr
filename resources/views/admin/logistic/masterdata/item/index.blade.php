@extends('layouts.app')

@section('content')

@if(session('success'))
    <div id="successAlert"
         class="group mb-4 flex items-center justify-between gap-3 overflow-hidden rounded-xl border border-emerald-200 bg-emerald-50/90 px-4 py-3 text-sm text-emerald-800 shadow-sm backdrop-blur-sm dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300">
        <div class="flex items-center gap-2.5">
            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600 ring-1 ring-inset ring-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:ring-emerald-500/30">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <span class="font-semibold">{{ session('success') }}</span>
        </div>
        <button type="button"
                onclick="dismissSuccessAlert()"
                class="shrink-0 rounded-lg p-1.5 text-emerald-600 transition hover:bg-emerald-200/50 dark:text-emerald-400 dark:hover:bg-emerald-500/20">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
        <span class="success-progress-bar absolute bottom-0 left-0 h-0.5 w-full bg-emerald-600/40 dark:bg-emerald-300/50"></span>
    </div>
@endif

<div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900/50 dark:shadow-none">
    {{-- Header & Search Bar --}}
    <div class="mb-2 flex flex-col gap-4 border-b border-gray-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6 dark:border-gray-800">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-50 text-teal-600 dark:bg-teal-500/10 dark:text-teal-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">
                    Barang
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Kelola data barang logistik sistem SIBPBD.
                </p>
            </div>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <form method="GET" action="{{ route('items.index') }}" class="relative w-full sm:w-auto">
                <div class="relative">
                    <button type="submit" class="absolute top-1/2 -translate-y-1/2 ltr:left-3 rtl:right-3 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                    <input type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari kode / nama barang..."
                        class="h-[42px] w-full rounded-xl border border-gray-200 bg-gray-50 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-500/10 ltr:pl-10 ltr:pr-10 rtl:pl-10 rtl:pr-10 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-500 dark:focus:border-blue-500 dark:focus:bg-gray-900 sm:w-[260px]" />

                    @if(request('search'))
                        <a href="{{ route('items.index') }}" class="absolute top-1/2 -translate-y-1/2 ltr:right-3 rtl:left-3 text-gray-400 hover:text-red-500 transition-colors">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </a>
                    @endif
                </div>
            </form>

            @canedit
            <a href="{{ route('items.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-500/20 transition-all hover:bg-blue-700 hover:shadow-blue-500/30 active:scale-[0.98] dark:shadow-none">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Barang
            </a>
            @endcanedit
        </div>
    </div>

    {{-- Table Wrapper --}}
    <div class="overflow-hidden">
        <div class="max-w-full overflow-x-auto custom-scrollbar">
            <table class="w-full min-w-full divide-y divide-gray-100 dark:divide-gray-800">
                <thead class="bg-gray-50/50 dark:bg-gray-800/30">
                    <tr>
                        <th class="w-16 px-4 py-3.5 text-start text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">No</th>
                        <th class="px-4 py-3.5 text-start text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Kode Barang</th>
                        <th class="px-4 py-3.5 text-start text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Nama Barang</th>
                        <th class="px-4 py-3.5 text-start text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Kategori</th>
                        <th class="px-4 py-3.5 text-start text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Satuan</th>
                        <th class="px-4 py-3.5 text-start text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Keterkaitan Data</th>
                        <th class="px-4 py-3.5 text-start text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Status</th>
                        <th class="w-40 px-4 py-3.5 text-center text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($items as $item)
                        @php
                            $usageCount = (int) ($item->logistic_usage_count ?? 0);
                            $hasUsage = $usageCount > 0;
                            $rowNumber = $items->firstItem()
                                ? $items->firstItem() + $loop->index
                                : $loop->iteration;
                        @endphp
                        <tr class="group transition-colors hover:bg-blue-50/40 dark:hover:bg-blue-500/5 {{ ! $item->is_active ? 'bg-gray-50/60 dark:bg-gray-900/40' : '' }}">
                            {{-- Nomor --}}
                            <td class="whitespace-nowrap px-4 py-4">
                                <span class="text-xs font-medium text-gray-400 dark:text-gray-500">{{ $rowNumber }}</span>
                            </td>

                            {{-- Kode Barang --}}
                            <td class="whitespace-nowrap px-4 py-4">
                                <span class="inline-flex items-center rounded-lg bg-slate-100 px-2.5 py-1 font-mono text-xs font-bold tracking-wide text-slate-800 ring-1 ring-inset ring-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:ring-slate-700">
                                    {{ $item->item_code }}
                                </span>
                            </td>

                            {{-- Nama Barang --}}
                            <td class="whitespace-nowrap px-4 py-4">
                                <div class="flex items-center gap-2">
                                    <svg class="h-4 w-4 shrink-0 {{ $item->is_active ? 'text-teal-500 dark:text-teal-400' : 'text-gray-400 dark:text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                    <span class="text-sm font-semibold {{ $item->is_active ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400' }}">
                                        {{ $item->name }}
                                    </span>
                                </div>
                            </td>

                            {{-- Kategori --}}
                            <td class="whitespace-nowrap px-4 py-4">
                                <span class="text-xs font-medium text-gray-700 dark:text-gray-300">
                                    {{ $item->category->name ?? '-' }}
                                </span>
                            </td>

                            {{-- Satuan --}}
                            <td class="whitespace-nowrap px-4 py-4">
                                <span class="inline-flex items-center rounded-lg bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                    {{ $item->unit->name ?? '-' }}
                                </span>
                            </td>

                            {{-- Keterkaitan Data Logistik --}}
                            <td class="whitespace-nowrap px-4 py-4">
                                @if($hasUsage)
                                    <span data-usage-hover
                                          data-item-name="{{ $item->name }} ({{ $item->item_code }})"
                                          data-usage-count="{{ $usageCount }}"
                                          class="inline-flex cursor-default items-center gap-1.5 rounded-full bg-indigo-50 px-3 py-1 text-[11px] font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-200 dark:bg-indigo-500/10 dark:text-indigo-300 dark:ring-indigo-500/30">
                                        <span class="h-2 w-2 rounded-full bg-indigo-500"></span>
                                        <span>Terhubung Logistik</span>
                                        <span class="rounded-md bg-indigo-200/80 px-1.5 py-0.5 text-[10px] font-bold text-indigo-800 dark:bg-indigo-500/25 dark:text-indigo-200">
                                            {{ $usageCount }}
                                        </span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-3 py-1 text-[11px] font-medium text-gray-600 ring-1 ring-inset ring-gray-200 dark:bg-gray-800 dark:text-gray-400 dark:ring-gray-700">
                                        <span class="h-2 w-2 rounded-full bg-gray-400"></span>
                                        <span>Belum Ada Transaksi</span>
                                    </span>
                                @endif
                            </td>

                            {{-- Status Aktif / Nonaktif --}}
                            <td class="whitespace-nowrap px-4 py-4">
                                @if($item->is_active)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:ring-emerald-500/20">
                                        <span class="relative flex h-2 w-2">
                                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                                            <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
                                        </span>
                                        <span>Aktif</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-3 py-1 text-[11px] font-semibold text-rose-700 ring-1 ring-inset ring-rose-200 dark:bg-rose-500/10 dark:text-rose-400 dark:ring-rose-500/20">
                                        <span class="h-2 w-2 rounded-full bg-rose-500"></span>
                                        <span>Nonaktif</span>
                                    </span>
                                @endif
                            </td>

                            {{-- Aksi (Edit & Nonaktifkan / Aktifkan via Modal Kustom) --}}
                            <td class="whitespace-nowrap px-4 py-4 text-center">
                                <div class="inline-flex items-center justify-center gap-2">
                                    @canedit
                                    <a href="{{ route('items.edit', $item->id) }}"
                                        class="inline-flex items-center justify-center rounded-xl bg-amber-500 px-4 py-2 text-xs font-semibold text-white whitespace-nowrap transition hover:bg-amber-600 active:scale-[0.98]">
                                        Edit
                                    </a>

                                    <button type="button"
                                        data-toggle-trigger
                                        data-toggle-url="{{ route('items.toggle-status', $item->id) }}"
                                        data-item-name="{{ $item->name }}"
                                        data-item-code="{{ $item->item_code }}"
                                        data-is-active="{{ $item->is_active ? '1' : '0' }}"
                                        data-usage-count="{{ $usageCount }}"
                                        class="inline-flex cursor-pointer items-center justify-center rounded-xl px-4 py-2 text-xs font-semibold text-white whitespace-nowrap transition active:scale-[0.98] {{ $item->is_active ? 'bg-red-500 hover:bg-red-600' : 'bg-emerald-600 hover:bg-emerald-700' }}">
                                        {{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                    @endcanedit
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-20 text-center">
                                <div class="mx-auto flex max-w-sm flex-col items-center">
                                    <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-800 dark:text-gray-500">
                                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                        </svg>
                                    </div>
                                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">Belum Ada Data Barang</h3>
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Mulai tambahkan master data barang logistik beserta kategori dan satuannya.</p>

                                    @canedit
                                    <a href="{{ route('items.create') }}" class="mt-5 inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                                        </svg>
                                        Tambah Barang Pertama
                                    </a>
                                    @endcanedit
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    @if ($items->hasPages())
        <div class="border-t border-gray-100 px-6 py-4 dark:border-gray-800">
            {{ $items->withQueryString()->links() }}
        </div>
    @endif
</div>

{{-- =======================================================================
     MODALS & POPOVERS
     ======================================================================= --}}

{{-- 1. Hover Popover Keterkaitan Logistik --}}
<div id="floatingUsagePopover" role="tooltip" aria-hidden="true"
     class="sibpbd-popover pointer-events-none fixed left-0 top-0 z-[99998] w-72 rounded-2xl border border-indigo-200/90 bg-white/95 p-4 shadow-2xl shadow-indigo-950/15 backdrop-blur-xl dark:border-indigo-500/40 dark:bg-gray-900/95 dark:shadow-indigo-950/60">
    <div class="flex items-start gap-3">
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-sm shadow-indigo-600/30 dark:bg-indigo-500/20 dark:text-indigo-300 dark:ring-1 dark:ring-inset dark:ring-indigo-500/30">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
        </div>
        <div class="min-w-0 flex-1">
            <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-bold text-gray-900 dark:text-white">Riwayat Logistik Aktif</p>
                <span id="popoverUsageBadge" class="rounded-full bg-indigo-100 px-2 py-0.5 text-[10px] font-bold text-indigo-800 ring-1 ring-inset ring-indigo-300/70 dark:bg-indigo-500/20 dark:text-indigo-300 dark:ring-indigo-500/30">0 Data</span>
            </div>
            <p class="mt-1 text-[11px] leading-relaxed text-gray-600 dark:text-gray-300">
                Barang <span id="popoverItemName" class="font-semibold text-gray-900 dark:text-white">ini</span> tercatat pada stok/transaksi. Gunakan tombol <span class="font-semibold text-red-600 dark:text-red-400">Nonaktifkan</span> agar data historis tetap terjaga.
            </p>
        </div>
    </div>
</div>

{{-- 2. Modal Konfirmasi Nonaktifkan / Aktifkan Barang --}}
<div id="confirmToggleModal" role="dialog" aria-modal="true" aria-labelledby="confirmToggleTitle"
     class="fixed inset-0 z-[99999] hidden items-center justify-center bg-gray-950/60 p-4 backdrop-blur-sm transition-opacity duration-200">
    <div id="confirmToggleCard" class="relative w-full max-w-md scale-95 overflow-hidden rounded-3xl border border-gray-200 bg-white p-8 opacity-0 shadow-2xl transition-all duration-300 dark:border-gray-800 dark:bg-gray-900">
        <div class="flex flex-col items-center text-center">
            {{-- Icon Dinamis (Merah saat Nonaktifkan, Hijau saat Aktifkan) --}}
            <div id="toggleModalIconWrapper" class="mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-red-50 text-red-600 ring-8 ring-red-500/10 dark:bg-red-500/15 dark:text-red-400">
                <svg id="toggleModalIconDeactivate" class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                </svg>
                <svg id="toggleModalIconActivate" class="hidden h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

            <h3 id="confirmToggleTitle" class="text-xl font-bold text-gray-900 dark:text-white">
                Nonaktifkan Barang?
            </h3>

            <p id="confirmToggleDesc" class="mt-3 text-sm leading-relaxed text-gray-600 dark:text-gray-300">
                Anda akan menonaktifkan barang <span id="toggleModalItemName" class="font-bold text-gray-900 dark:text-white"></span> (<span id="toggleModalItemCode" class="font-mono font-semibold text-gray-800 dark:text-gray-200"></span>).
            </p>

            {{-- Info Box Keterkaitan Logistik --}}
            <div id="toggleModalUsageNotice" class="mt-4 hidden w-full rounded-xl border border-amber-200 bg-amber-50/80 p-3.5 text-left text-xs leading-relaxed text-gray-700 dark:border-amber-500/25 dark:bg-amber-500/10 dark:text-gray-300">
                <div class="flex gap-2">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p><strong class="text-amber-900 dark:text-amber-200">Catatan Riwayat:</strong> Barang ini terhubung dengan <span id="toggleModalUsageCount" class="font-bold text-amber-800 dark:text-amber-300"></span> data stok/transaksi. Menonaktifkan barang akan menyembunyikannya dari form input baru tanpa menghapus riwayat laporan yang sudah ada.</p>
                </div>
            </div>

            <form id="confirmToggleForm" method="POST" action="" class="mt-6 grid w-full grid-cols-2 gap-3">
                @csrf
                @method('PATCH')
                <button type="button" data-close-modal="confirmToggleModal"
                    class="rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                    Batal
                </button>
                <button id="confirmToggleSubmitBtn" type="submit"
                    class="rounded-xl bg-red-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus:ring-4 focus:ring-red-500/20">
                    Ya, Nonaktifkan
                </button>
            </form>
        </div>
    </div>
</div>

<style>
    .sibpbd-popover {
        opacity: 0;
        visibility: hidden;
        transform: translate3d(0, 8px, 0) scale(0.96);
        transition:
            opacity 0.2s ease,
            transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1),
            visibility 0.2s ease;
    }
    .sibpbd-popover.is-visible {
        opacity: 1;
        visibility: visible;
        transform: translate3d(0, 0, 0) scale(1);
    }
    .custom-scrollbar::-webkit-scrollbar { height: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background-color: rgba(156, 163, 175, 0.5); border-radius: 20px; }
    .dark .custom-scrollbar::-webkit-scrollbar-thumb { background-color: rgba(75, 85, 99, 0.5); }

    /* Success Alert Auto-Dismiss */
    #successAlert {
        position: relative;
        animation: slideInDown 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    #successAlert.is-dismissing {
        animation: slideOutUp 0.3s ease-out forwards;
    }
    .success-progress-bar {
        animation: progressShrink 5s linear forwards;
        transform-origin: left;
    }
    @keyframes slideInDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes slideOutUp {
        to { opacity: 0; transform: translateY(-10px); max-height: 0; padding: 0; margin: 0; overflow: hidden; }
    }
    @keyframes progressShrink {
        from { transform: scaleX(1); }
        to { transform: scaleX(0); }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const popover = document.getElementById('floatingUsagePopover');
        const popoverItemName = document.getElementById('popoverItemName');
        const popoverUsageBadge = document.getElementById('popoverUsageBadge');
        let activeHoverTrigger = null;
        const isTouchDevice = ('ontouchstart' in window) || (navigator.maxTouchPoints > 0);

        function positionPopover(trigger) {
            if (!popover || !trigger) return;
            const rect = trigger.getBoundingClientRect();
            const popWidth = popover.offsetWidth || 288;
            const popHeight = popover.offsetHeight || 110;
            const gap = 12;

            let left = rect.left + (rect.width / 2) - (popWidth / 2);
            let top = rect.top - popHeight - gap;
            if (top < 12) top = rect.bottom + gap;
            left = Math.max(12, Math.min(left, window.innerWidth - popWidth - 12));

            popover.style.left = `${left}px`;
            popover.style.top = `${top}px`;
        }

        function showPopover(trigger) {
            activeHoverTrigger = trigger;
            popoverItemName.textContent = `"${trigger.dataset.itemName || 'Barang'}"`;
            popoverUsageBadge.textContent = `${trigger.dataset.usageCount || '1'} Data`;
            positionPopover(trigger);
            popover.classList.add('is-visible');
            popover.setAttribute('aria-hidden', 'false');
        }

        function hidePopover() {
            activeHoverTrigger = null;
            if (!popover) return;
            popover.classList.remove('is-visible');
            popover.setAttribute('aria-hidden', 'true');
        }

        document.querySelectorAll('[data-usage-hover]').forEach(function (el) {
            if (!isTouchDevice) {
                el.addEventListener('mouseenter', function () { showPopover(el); });
                el.addEventListener('mouseleave', hidePopover);
            }
        });

        window.addEventListener('scroll', function () { if (activeHoverTrigger) hidePopover(); }, true);
        window.addEventListener('resize', function () { if (activeHoverTrigger) positionPopover(activeHoverTrigger); });

        function openModal(modalId, cardId) {
            hidePopover();
            const modal = document.getElementById(modalId);
            const card = document.getElementById(cardId);
            if (!modal || !card) return;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';

            requestAnimationFrame(function () {
                card.classList.remove('scale-95', 'opacity-0');
                card.classList.add('scale-100', 'opacity-100');
            });
        }

        function closeModal(modalId, cardId) {
            const modal = document.getElementById(modalId);
            const card = document.getElementById(cardId);
            if (!modal || !card) return;

            card.classList.remove('scale-100', 'opacity-100');
            card.classList.add('scale-95', 'opacity-0');

            setTimeout(function () {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.style.overflow = '';
            }, 200);
        }

        document.querySelectorAll('[data-toggle-trigger]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const isActive = btn.dataset.isActive === '1';
                const usageCount = parseInt(btn.dataset.usageCount || '0', 10);
                const form = document.getElementById('confirmToggleForm');
                const title = document.getElementById('confirmToggleTitle');
                const desc = document.getElementById('confirmToggleDesc');
                const iconWrapper = document.getElementById('toggleModalIconWrapper');
                const iconDeactivate = document.getElementById('toggleModalIconDeactivate');
                const iconActivate = document.getElementById('toggleModalIconActivate');
                const usageNotice = document.getElementById('toggleModalUsageNotice');
                const submitBtn = document.getElementById('confirmToggleSubmitBtn');

                form.action = btn.dataset.toggleUrl;

                if (isActive) {
                    title.textContent = 'Nonaktifkan Barang?';
                    desc.innerHTML = `Anda akan menonaktifkan barang <span class="font-bold text-gray-900 dark:text-white">"${btn.dataset.itemName}"</span> (<span class="font-mono font-semibold text-gray-800 dark:text-gray-200">${btn.dataset.itemCode}</span>). Barang nonaktif tidak akan muncul pada pilihan input transaksi baru.`;

                    iconWrapper.className = 'mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-red-50 text-red-600 ring-8 ring-red-500/10 dark:bg-red-500/15 dark:text-red-400';
                    iconDeactivate.classList.remove('hidden');
                    iconActivate.classList.add('hidden');

                    submitBtn.textContent = 'Ya, Nonaktifkan';
                    submitBtn.className = 'rounded-xl bg-red-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus:ring-4 focus:ring-red-500/20';

                    if (usageCount > 0) {
                        document.getElementById('toggleModalUsageCount').textContent = `${usageCount} data`;
                        usageNotice.classList.remove('hidden');
                    } else {
                        usageNotice.classList.add('hidden');
                    }
                } else {
                    title.textContent = 'Aktifkan Kembali Barang?';
                    desc.innerHTML = `Anda akan mengaktifkan kembali barang <span class="font-bold text-gray-900 dark:text-white">"${btn.dataset.itemName}"</span> (<span class="font-mono font-semibold text-gray-800 dark:text-gray-200">${btn.dataset.itemCode}</span>) agar dapat dipilih kembali pada penerimaan dan pengelolaan stok logistik.`;

                    iconWrapper.className = 'mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 ring-8 ring-emerald-500/10 dark:bg-emerald-500/15 dark:text-emerald-400';
                    iconDeactivate.classList.add('hidden');
                    iconActivate.classList.remove('hidden');
                    usageNotice.classList.add('hidden');

                    submitBtn.textContent = 'Ya, Aktifkan';
                    submitBtn.className = 'rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-500/20';
                }

                openModal('confirmToggleModal', 'confirmToggleCard');
            });
        });

        document.querySelectorAll('[data-close-modal]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const targetId = btn.dataset.closeModal;
                closeModal(targetId, 'confirmToggleCard');
            });
        });

        const toggleModal = document.getElementById('confirmToggleModal');
        toggleModal?.addEventListener('click', function (e) {
            if (e.target === toggleModal) closeModal('confirmToggleModal', 'confirmToggleCard');
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeModal('confirmToggleModal', 'confirmToggleCard');
            }
        });
    });

    // Success Alert Auto-Dismiss (5 detik)
    function dismissSuccessAlert() {
        const alert = document.getElementById('successAlert');
        if (!alert || alert.classList.contains('is-dismissing')) return;
        alert.classList.add('is-dismissing');
        setTimeout(() => alert.remove(), 300);
    }

    const successAlert = document.getElementById('successAlert');
    if (successAlert) {
        successAlert.addEventListener('mouseenter', function () {
            const bar = successAlert.querySelector('.success-progress-bar');
            if (bar) bar.style.animationPlayState = 'paused';
        });
        successAlert.addEventListener('mouseleave', function () {
            const bar = successAlert.querySelector('.success-progress-bar');
            if (bar) bar.style.animationPlayState = 'running';
        });
        setTimeout(dismissSuccessAlert, 5000);
    }
</script>

@endsection
