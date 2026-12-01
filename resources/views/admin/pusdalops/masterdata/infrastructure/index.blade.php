@extends('layouts.app')

@section('content')

<div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900/50 dark:shadow-none">
    {{-- Header & Search Bar --}}
    <div class="mb-2 flex flex-col gap-4 border-b border-gray-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6 dark:border-gray-800">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">
                    Master Data Infrastruktur
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Kelola aset dan jenis infrastruktur sistem SIBPBD.
                </p>
            </div>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <form method="GET" action="{{ route('infrastructures.index') }}" class="relative w-full sm:w-auto">
                <div class="relative">
                    <button type="submit" class="absolute top-1/2 -translate-y-1/2 ltr:left-3 rtl:right-3 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                    <input type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama infrastruktur..."
                        class="h-[42px] w-full rounded-xl border border-gray-200 bg-gray-50 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-500/10 ltr:pl-10 ltr:pr-10 rtl:pl-10 rtl:pr-10 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-500 dark:focus:border-blue-500 dark:focus:bg-gray-900 sm:w-[260px]" />
                    
                    @if(request('search'))
                        <a href="{{ route('infrastructures.index') }}" class="absolute top-1/2 -translate-y-1/2 ltr:right-3 rtl:left-3 text-gray-400 hover:text-red-500 transition-colors">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </a>
                    @endif
                </div>
            </form>

            @canedit
            <a href="{{ route('infrastructures.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-500/20 transition-all hover:bg-blue-700 hover:shadow-blue-500/30 active:scale-[0.98] dark:shadow-none">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Data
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
                        <th class="px-4 py-3.5 text-start text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Nama Infrastruktur</th>
                        <th class="px-4 py-3.5 text-start text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Kategori</th>
                        <th class="px-4 py-3.5 text-start text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Status Penggunaan</th>
                        <th class="w-24 px-4 py-3.5 text-center text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse($data as $item)
                        @php
                            $usageCount = (int) ($item->pusdalops_usage_count ?? 0);
                            $isLocked = $usageCount > 0;
                        @endphp
                        <tr class="group transition-colors hover:bg-blue-50/40 dark:hover:bg-blue-500/5">
                            <td class="whitespace-nowrap px-4 py-4">
                                <span class="text-xs font-medium text-gray-400 dark:text-gray-500">{{ $loop->iteration }}</span>
                            </td>

                            <td class="whitespace-nowrap px-4 py-4">
                                <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ $item->name }}</span>
                            </td>

                            <td class="whitespace-nowrap px-4 py-4">
                                <span class="inline-flex items-center rounded-lg bg-gray-100 px-2.5 py-1 text-[11px] font-semibold text-gray-600 ring-1 ring-inset ring-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:ring-gray-700">
                                    {{ $item->category }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-4 py-4">
                                @if($isLocked)
                                    <button type="button"
                                        data-lock-hover
                                        data-lock-modal-trigger
                                        data-item-name="{{ $item->name }}"
                                        data-usage-count="{{ $usageCount }}"
                                        class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-3 py-1 text-[11px] font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-200 transition-all hover:ring-indigo-300 hover:bg-indigo-100/60 dark:bg-indigo-500/10 dark:text-indigo-300 dark:ring-indigo-500/30 dark:hover:bg-indigo-500/15">
                                        <span class="relative flex h-2 w-2">
                                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-indigo-400 opacity-75"></span>
                                            <span class="relative inline-flex h-2 w-2 rounded-full bg-indigo-500"></span>
                                        </span>
                                        <span>Dipakai Pusdalops</span>
                                        <span class="rounded-md bg-indigo-200/80 px-1.5 py-0.5 text-[10px] font-bold text-indigo-800 dark:bg-indigo-500/25 dark:text-indigo-200">
                                            {{ $usageCount }}
                                        </span>
                                    </button>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:ring-emerald-500/20">
                                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                        <span>Tersedia / Belum Dipakai</span>
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-4 py-4 text-center text-sm font-medium">
                                <div class="relative flex justify-center opacity-50 group-hover:opacity-100 transition-opacity">
                                    <x-common.table-dropdown>
                                        <x-slot name="button">
                                            <button type="button" aria-haspopup="true" aria-expanded="false"
                                                class="rounded-lg p-1.5 text-gray-500 transition hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200">
                                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z" />
                                                </svg>
                                            </button>
                                        </x-slot>

                                        <x-slot name="content">
                                            @canedit
                                            <a href="{{ route('infrastructures.edit', $item->id) }}"
                                                class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-blue-50 hover:text-blue-600 dark:text-gray-200 dark:hover:bg-blue-500/10 dark:hover:text-blue-400">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                                <span>Edit Data</span>
                                            </a>

                                            @if($isLocked)
                                                <button type="button"
                                                    data-lock-hover
                                                    data-lock-modal-trigger
                                                    data-item-name="{{ $item->name }}"
                                                    data-usage-count="{{ $usageCount }}"
                                                    class="group flex w-full cursor-not-allowed items-center justify-between gap-2 rounded-lg px-3 py-2.5 text-sm font-medium text-gray-400 transition-colors hover:bg-indigo-50 hover:text-indigo-600 dark:text-gray-500 dark:hover:bg-indigo-500/10 dark:hover:text-indigo-300">
                                                    <span class="flex items-center gap-2.5">
                                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                        </svg>
                                                        <span>Hapus</span>
                                                    </span>
                                                    <span class="rounded bg-indigo-100 px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-indigo-700 dark:bg-indigo-500/20 dark:text-indigo-300">
                                                        Locked
                                                    </span>
                                                </button>
                                            @else
                                                <button type="button"
                                                    data-delete-trigger
                                                    data-delete-url="{{ route('infrastructures.destroy', $item->id) }}"
                                                    data-item-name="{{ $item->name }}"
                                                    data-item-category="{{ $item->category }}"
                                                    class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-red-600 transition hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-500/10">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                    <span>Hapus</span>
                                                </button>
                                            @endif
                                            @endcanedit
                                        </x-slot>
                                    </x-common.table-dropdown>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-20 text-center">
                                <div class="mx-auto flex max-w-sm flex-col items-center">
                                    <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-800 dark:text-gray-500">
                                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                        </svg>
                                    </div>
                                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">Belum Ada Data Infrastruktur</h3>
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Mulai tambahkan data infrastruktur agar dapat digunakan dalam pelaporan kejadian Pusdalops.</p>
                                    
                                    @canedit
                                    <a href="{{ route('infrastructures.create') }}" class="mt-5 inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                                        </svg>
                                        Tambah Infrastruktur Pertama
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
</div>

{{-- =======================================================================
     MODALS (Dengan Inovasi Tombol "The Gratitude Morph")
     ======================================================================= --}}

{{-- 1. Hover Popover --}}
<div id="floatingLockPopover" role="tooltip" aria-hidden="true"
     class="sibpbd-popover pointer-events-none fixed left-0 top-0 z-[99998] w-72 rounded-2xl border border-indigo-200/80 bg-white/95 p-4 shadow-2xl shadow-indigo-900/10 backdrop-blur-xl dark:border-indigo-500/30 dark:bg-gray-900/95 dark:shadow-indigo-950/50">
    <div class="flex items-start gap-3">
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-inset ring-indigo-500/20 dark:bg-indigo-500/15 dark:text-indigo-300">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
        </div>
        <div class="min-w-0 flex-1">
            <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-bold text-gray-900 dark:text-white">Data Terlindungi</p>
                <span id="popoverUsageBadge" class="rounded-full bg-indigo-100 px-2 py-0.5 text-[10px] font-bold text-indigo-800 dark:bg-indigo-500/20 dark:text-indigo-300">0 Laporan</span>
            </div>
            <p class="mt-1 text-[11px] leading-relaxed text-gray-600 dark:text-gray-300">
                <span id="popoverItemName" class="font-semibold text-gray-900 dark:text-white">Item ini</span> sedang aktif digunakan pada <span class="font-medium text-indigo-700 dark:text-indigo-300">laporan Pusdalops</span>.
            </p>
        </div>
    </div>
</div>

{{-- 2. Modal Proteksi Data Terkunci --}}
<div id="lockedDeleteModal" role="dialog" aria-modal="true" aria-labelledby="lockedModalTitle"
     class="fixed inset-0 z-[99999] hidden items-center justify-center bg-gray-950/60 p-4 backdrop-blur-sm transition-opacity duration-200">
    <div id="lockedDeleteCard" class="relative w-full max-w-md scale-95 overflow-hidden rounded-3xl border border-gray-200 bg-white p-8 opacity-0 shadow-2xl transition-all duration-300 dark:border-gray-800 dark:bg-gray-900">
        <div class="flex flex-col items-center text-center">
            <div class="mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 ring-8 ring-indigo-500/10 dark:bg-indigo-500/15 dark:text-indigo-300">
                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>

            <span class="rounded-full bg-indigo-100 px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-indigo-800 dark:bg-indigo-500/20 dark:text-indigo-300">
                Integritas Data Terjaga
            </span>

            <h3 id="lockedModalTitle" class="mt-3 text-xl font-bold text-gray-900 dark:text-white">
                Infrastruktur Sedang Aktif Digunakan
            </h3>

            <p class="mt-3 text-sm leading-relaxed text-gray-600 dark:text-gray-300">
                Data <span id="modalLockedItemName" class="font-bold text-gray-900 dark:text-white"></span> saat ini terhubung dengan
                <span id="modalLockedUsageCount" class="font-bold text-indigo-700 dark:text-indigo-300"></span> laporan kejadian Pusdalops.
            </p>

            <div class="mt-5 w-full rounded-xl border border-indigo-100 bg-indigo-50/50 p-4 text-left text-xs leading-relaxed text-gray-700 dark:border-indigo-500/20 dark:bg-indigo-500/5 dark:text-gray-300">
                <div class="flex gap-2">
                    <svg class="h-4 w-4 shrink-0 text-indigo-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p><strong class="text-indigo-900 dark:text-indigo-200">Catatan Sistem:</strong> Penghapusan otomatis dinonaktifkan untuk menjaga akurasi dan kesinambungan riwayat data bencana.</p>
                </div>
            </div>

            {{-- 🔥 TOMBOL DENGAN INOVASI "THE GRATITUDE MORPH" 🔥 --}}
            <button type="button" 
                data-understand-btn
                data-close-modal="lockedDeleteModal" 
                autofocus
                class="understand-btn mt-6 w-full rounded-xl bg-gray-900 px-4 py-3 text-sm font-semibold text-white transition-all duration-300 hover:bg-gray-800 focus:outline-none focus:ring-4 focus:ring-gray-900/20 active:scale-[0.98] dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100">
                <span class="btn-text flex items-center justify-center gap-2">
                    <span>Saya Mengerti</span>
                </span>
                <span class="btn-progress absolute bottom-0 left-0 h-0.5 w-0 bg-white/60 transition-none"></span>
            </button>
        </div>
    </div>
</div>

{{-- 3. Modal Konfirmasi Hapus --}}
<div id="confirmDeleteModal" role="dialog" aria-modal="true" aria-labelledby="confirmDeleteTitle"
     class="fixed inset-0 z-[99999] hidden items-center justify-center bg-gray-950/60 p-4 backdrop-blur-sm transition-opacity duration-200">
    <div id="confirmDeleteCard" class="relative w-full max-w-md scale-95 overflow-hidden rounded-3xl border border-gray-200 bg-white p-8 opacity-0 shadow-2xl transition-all duration-300 dark:border-gray-800 dark:bg-gray-900">
        <div class="flex flex-col items-center text-center">
            <div class="mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-red-50 text-red-600 ring-8 ring-red-500/10 dark:bg-red-500/15 dark:text-red-400">
                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            </div>

            <h3 id="confirmDeleteTitle" class="text-xl font-bold text-gray-900 dark:text-white">
                Hapus Data Infrastruktur?
            </h3>

            <p class="mt-3 text-sm leading-relaxed text-gray-600 dark:text-gray-300">
                Anda akan menghapus <span id="deleteModalItemName" class="font-bold text-gray-900 dark:text-white"></span>
                <span id="deleteModalItemCategory" class="text-gray-500 dark:text-gray-400"></span>. Tindakan ini permanen dan tidak dapat dibatalkan.
            </p>

            <form id="confirmDeleteForm" method="POST" action="" class="mt-6 grid w-full grid-cols-2 gap-3">
                @csrf
                @method('DELETE')
                <button type="button" data-close-modal="confirmDeleteModal"
                    class="rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                    Batal
                </button>
                <button type="submit"
                    class="rounded-xl bg-red-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus:ring-4 focus:ring-red-500/20">
                    Ya, Hapus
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

    /* ==========================================
       INOVASI TOMBOL "THE GRATITUDE MORPH"
       ========================================== */
    .understand-btn {
        position: relative;
        overflow: hidden;
        isolation: isolate;
    }

    .understand-btn.is-processing {
        background: linear-gradient(
            90deg, 
            #4f46e5 0%, 
            #6366f1 25%, 
            #818cf8 50%, 
            #6366f1 75%, 
            #4f46e5 100%
        ) !important;
        background-size: 300% 100% !important;
        color: white !important;
        animation: gradientShift 2s ease infinite, buttonBounce 0.4s ease;
        box-shadow: 
            0 10px 25px -5px rgba(99, 102, 241, 0.5),
            0 8px 10px -6px rgba(99, 102, 241, 0.4),
            inset 0 1px 0 rgba(255, 255, 255, 0.2) !important;
        transform: translateY(-1px);
        border: none !important;
    }

    /* Kilau cahaya yang menyapu tombol */
    .understand-btn.is-processing::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(
            90deg, 
            transparent, 
            rgba(255, 255, 255, 0.4), 
            transparent
        );
        animation: glossSweep 1s ease-out;
        z-index: 1;
    }

    /* Progress bar kecil di bawah tombol */
    .understand-btn.is-processing .btn-progress {
        animation: progressFill 0.9s cubic-bezier(0.4, 0, 0.2, 1) forwards;
    }

    /* Animasi ikon centang yang "muncul" */
    .understand-btn.is-processing .check-icon {
        animation: checkPop 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) 0.1s both;
    }

    .understand-btn .btn-text,
    .understand-btn .btn-progress {
        position: relative;
        z-index: 2;
    }

    @keyframes gradientShift {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }

    @keyframes glossSweep {
        0% { left: -100%; }
        100% { left: 100%; }
    }

    @keyframes progressFill {
        0% { width: 0%; }
        100% { width: 100%; }
    }

    @keyframes buttonBounce {
        0% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-2px) scale(1.01); }
        100% { transform: translateY(-1px) scale(1); }
    }

    @keyframes checkPop {
        0% { 
            opacity: 0; 
            transform: scale(0.3) rotate(-90deg);
        }
        60% {
            opacity: 1;
            transform: scale(1.15) rotate(5deg);
        }
        100% { 
            opacity: 1; 
            transform: scale(1) rotate(0deg);
        }
    }

    /* Dark mode variant untuk tombol processing */
    .dark .understand-btn.is-processing {
        box-shadow: 
            0 10px 25px -5px rgba(99, 102, 241, 0.6),
            0 8px 10px -6px rgba(99, 102, 241, 0.5),
            inset 0 1px 0 rgba(255, 255, 255, 0.3) !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const popover = document.getElementById('floatingLockPopover');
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
            popoverItemName.textContent = `"${trigger.dataset.itemName || 'Infrastruktur'}"`;
            popoverUsageBadge.textContent = `${trigger.dataset.usageCount || '1'} Laporan`;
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

        document.querySelectorAll('[data-lock-hover]').forEach(function (el) {
            if (!isTouchDevice) {
                el.addEventListener('mouseenter', function () { showPopover(el); });
                el.addEventListener('mouseleave', hidePopover);
            }
            el.addEventListener('focus', function () { showPopover(el); });
            el.addEventListener('blur', hidePopover);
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

        function openLockedDeleteModal(itemName, usageCount) {
            document.getElementById('modalLockedItemName').textContent = `"${itemName}"`;
            document.getElementById('modalLockedUsageCount').textContent = `${usageCount} data`;
            openModal('lockedDeleteModal', 'lockedDeleteCard');
        }

        document.querySelectorAll('[data-lock-modal-trigger]').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                if (isTouchDevice) e.stopPropagation();
                openLockedDeleteModal(btn.dataset.itemName || 'Infrastruktur', btn.dataset.usageCount || '1');
            });
        });

        document.querySelectorAll('[data-delete-trigger]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const form = document.getElementById('confirmDeleteForm');
                form.action = btn.dataset.deleteUrl;
                document.getElementById('deleteModalItemName').textContent = `"${btn.dataset.itemName}"`;
                document.getElementById('deleteModalItemCategory').textContent = btn.dataset.itemCategory ? `(${btn.dataset.itemCategory})` : '';
                openModal('confirmDeleteModal', 'confirmDeleteCard');
            });
        });

        // ==========================================
        // 🔥 INOVASI: HANDLER TOMBOL "SAYA MENGERTI"
        // ==========================================
        document.querySelectorAll('[data-understand-btn]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                // Prevent double-click
                if (btn.classList.contains('is-processing')) return;
                
                const targetId = btn.dataset.closeModal;
                const cardId = targetId === 'lockedDeleteModal' ? 'lockedDeleteCard' : 'confirmDeleteCard';
                const textEl = btn.querySelector('.btn-text');
                const originalHTML = textEl.innerHTML;
                
                // 1. Aktifkan state "processing" - tombol berubah warna & efek
                btn.classList.add('is-processing');
                btn.disabled = true;
                
                // 2. Ubah konten tombol dengan ikon centang yang beranimasi
                textEl.innerHTML = `
                    <svg class="check-icon h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Dimengerti, Menutup...</span>
                `;
                
                // 3. Tutup modal setelah animasi selesai (900ms)
                setTimeout(function() {
                    closeModal(targetId, cardId);
                    
                    // 4. Reset tombol setelah modal tersembunyi (untuk penggunaan berikutnya)
                    setTimeout(function() {
                        btn.classList.remove('is-processing');
                        btn.disabled = false;
                        textEl.innerHTML = originalHTML;
                    }, 300);
                }, 900);
            });
        });

        // Handler untuk tombol close modal lain (tombol Batal di delete modal)
        document.querySelectorAll('[data-close-modal]:not([data-understand-btn])').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const targetId = btn.dataset.closeModal;
                const cardId = targetId === 'lockedDeleteModal' ? 'lockedDeleteCard' : 'confirmDeleteCard';
                closeModal(targetId, cardId);
            });
        });

        ['lockedDeleteModal', 'confirmDeleteModal'].forEach(function (modalId) {
            const modal = document.getElementById(modalId);
            const cardId = modalId === 'lockedDeleteModal' ? 'lockedDeleteCard' : 'confirmDeleteCard';
            modal?.addEventListener('click', function (e) {
                if (e.target === modal) closeModal(modalId, cardId);
            });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeModal('lockedDeleteModal', 'lockedDeleteCard');
                closeModal('confirmDeleteModal', 'confirmDeleteCard');
            }
        });

        @if(session('locked_delete'))
            openLockedDeleteModal(
                @json(session('locked_delete')['name']),
                @json(session('locked_delete')['count'])
            );
        @endif
    });
</script>

@endsection