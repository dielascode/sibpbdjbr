
@extends('layouts.app')

@section('content')
<x-common.page-breadcrumb pageTitle="Dashboard Logistik" />

<div class="space-y-6">

    {{-- Banner utama --}}
    <div class="flex flex-col gap-5 rounded-2xl bg-navy-900 p-6
                sm:flex-row sm:items-center sm:justify-between">

        <div>
            <span class="mb-3 inline-block rounded-full border
                         border-brand-500 px-3 py-1 text-xs
                         font-medium text-brand-500">
                Panel Admin Logistik BPBD Jember
            </span>

            <h2 class="text-2xl font-semibold leading-tight
                       text-white sm:text-3xl">
                Kelola Logistik,<br>
                <span class="text-brand-500">
                    Lebih Cepat dan Teratur
                </span>
            </h2>

            <p class="mt-2 max-w-xl text-sm text-slate-300">
                Pantau persediaan, penerimaan, pengeluaran,
                dan master data logistik dalam satu tempat.
            </p>
        </div>

        <a href="{{ route('items.index') }}"
           class="inline-flex shrink-0 items-center justify-center gap-2
                  rounded-lg bg-brand-500 px-5 py-3 text-sm
                  font-semibold text-navy-900 transition
                  hover:bg-brand-400">
            Lihat Data Barang
            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                 stroke-width="2" viewBox="0 0 24 24">
                <path d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>


{{-- Statistik logistik --}}
@php
    $statistics = [
        [
            'label' => 'Total Jenis Barang',
            'value' => $totalItems ?? 0,
            'icon' => 'M21 8l-9-5-9 5 9 5 9-5z M3 8v8l9 5 9-5V8',
            'color' => 'amber',
        ],
        [
            'label' => 'Penerimaan Barang',
            'value' => $totalReceipts ?? 0,
            'icon' => 'M12 5v14 M5 12l7 7 7-7',
            'color' => 'green',
        ],
        [
            'label' => 'Pengeluaran Barang',
            'value' => $totalExpenses ?? 0,
            'icon' => 'M12 19V5 M5 12l7-7 7 7',
            'color' => 'red',
        ],
        [
            'label' => 'Data Gudang',
            'value' => $totalStorages ?? 0,
            'icon' => 'M3 10l9-7 9 7 M5 9v11h14V9',
            'color' => 'indigo',
        ],
    ];

    $quickLinks = [
        [
            'title' => 'Data Barang',
            'description' => 'Periksa persediaan barang logistik',
            'url' => route('stocks.index'),
            'icon' => 'M21 8l-9-5-9 5 9 5 9-5z M3 8v8l9 5 9-5V8',
            'color' => 'blue',
        ],
        [
            'title' => 'Penerimaan Barang',
            'description' => 'Catat barang masuk ke gudang',
            'url' => route('receipts.index'),
            'icon' => 'M12 5v14 M5 12l7 7 7-7',
            'color' => 'green',
        ],
        [
            'title' => 'Pengeluaran Barang',
            'description' => 'Kelola barang yang keluar',
            'url' => route('expenses.index'),
            'icon' => 'M12 19V5 M5 12l7-7 7 7',
            'color' => 'red',
        ],
        [
            'title' => 'Master Data',
            'description' => 'Kategori, barang, sumber, satuan, dan gudang',
            'url' => route('category_items.index'),
            'icon' => 'M4 6h16 M4 12h16 M4 18h16',
            'color' => 'indigo',
        ],
    ];

    // Diisi oleh controller jika data aktivitas sudah tersedia.
    $recentActivities = $recentActivities ?? collect();
@endphp

    {{-- Statistik ringkas --}}
    <div class="grid grid-cols-2 gap-4 xl:grid-cols-4">
        @foreach ($statistics as $stat)
            <div class="flex min-w-0 items-center gap-3 rounded-xl
                        border border-gray-200 bg-white p-4
                        dark:border-gray-800 dark:bg-white/[0.03]">

                <div @class([
                    'flex h-11 w-11 shrink-0 items-center justify-center rounded-xl',
                    'bg-amber-100 text-amber-700' => $stat['color'] === 'amber',
                    'bg-green-100 text-green-700' => $stat['color'] === 'green',
                    'bg-red-100 text-red-700' => $stat['color'] === 'red',
                    'bg-indigo-100 text-indigo-700' => $stat['color'] === 'indigo',
                ])>
                    <svg class="h-5 w-5" fill="none" stroke="currentColor"
                        stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="{{ $stat['icon'] }}"/>
                    </svg>
                </div>

                <div class="min-w-0">
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        {{ $stat['label'] }}
                    </p>
                    <p class="mt-1 text-2xl font-bold text-navy-900 dark:text-white">
                        {{ number_format($stat['value'], 0, ',', '.') }}
                    </p>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Konten utama --}}
    <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-3">

        {{-- Aktivitas terbaru --}}
        <section class="overflow-hidden rounded-xl border border-gray-200
                        bg-white xl:col-span-2
                        dark:border-gray-800 dark:bg-white/[0.03]">

            <div class="flex items-center justify-between gap-3 border-b
                        border-gray-200 px-5 py-4 dark:border-gray-800">
                <div>
                    <h3 class="font-semibold text-gray-800 dark:text-white">
                        Aktivitas Logistik Terbaru
                    </h3>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Ringkasan transaksi logistik
                    </p>
                </div>

                <span class="rounded-full bg-gray-100 px-3 py-1 text-xs
                            text-gray-600 dark:bg-white/10 dark:text-gray-300">
                    Terbaru
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[560px] text-left text-sm">
                    <thead class="bg-gray-50 text-xs text-gray-500
                                dark:bg-white/[0.03] dark:text-gray-400">
                        <tr>
                            <th class="px-5 py-3 font-medium">Aktivitas</th>
                            <th class="px-5 py-3 font-medium">Tanggal</th>
                            <th class="px-5 py-3 font-medium">Petugas</th>
                            <th class="px-5 py-3 font-medium">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($recentActivities as $activity)
                            <tr class="transition hover:bg-gray-50
                                    dark:hover:bg-white/[0.03]">
                                <td class="px-5 py-4 font-medium text-gray-800
                                        dark:text-gray-200">
                                    {{ $activity['activity'] ?? $activity->activity ?? 'Aktivitas logistik' }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-gray-500
                                        dark:text-gray-400">
                                    {{ $activity['date'] ?? $activity->date ?? '-' }}
                                </td>
                                <td class="px-5 py-4 text-gray-600 dark:text-gray-300">
                                    {{ $activity['officer'] ?? $activity->officer ?? '-' }}
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full bg-blue-50
                                                px-2.5 py-1 text-xs font-medium
                                                text-blue-700 dark:bg-blue-500/10
                                                dark:text-blue-300">
                                        {{ $activity['status'] ?? $activity->status ?? 'Tercatat' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-12 text-center">
                                    <div class="mx-auto flex h-12 w-12 items-center
                                                justify-center rounded-full
                                                bg-gray-100 text-gray-500
                                                dark:bg-white/10 dark:text-gray-300">
                                        <svg class="h-6 w-6" fill="none"
                                            stroke="currentColor" stroke-width="1.7"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M8 7h8M8 12h8M8 17h5 M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                                        </svg>
                                    </div>
                                    <p class="mt-3 font-medium text-gray-700
                                            dark:text-gray-200">
                                        Belum ada aktivitas untuk ditampilkan
                                    </p>
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                        Aktivitas akan muncul setelah data transaksi
                                        dihubungkan ke dashboard.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Akses cepat --}}
        <section class="overflow-hidden rounded-xl border border-gray-200
                        bg-white dark:border-gray-800
                        dark:bg-white/[0.03]">

            <div class="border-b border-gray-200 px-5 py-4 dark:border-gray-800">
                <h3 class="font-semibold text-gray-800 dark:text-white">
                    Akses Cepat
                </h3>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    Menu yang sering digunakan
                </p>
            </div>

            <div class="divide-y divide-gray-100 px-4 dark:divide-gray-800">
                @foreach ($quickLinks as $link)
                    <a href="{{ $link['url'] }}"
                    class="group flex items-center gap-3 py-4">

                        <div @class([
                            'flex h-10 w-10 shrink-0 items-center justify-center rounded-xl',
                            'bg-blue-100 text-blue-700' => $link['color'] === 'blue',
                            'bg-green-100 text-green-700' => $link['color'] === 'green',
                            'bg-red-100 text-red-700' => $link['color'] === 'red',
                            'bg-indigo-100 text-indigo-700' => $link['color'] === 'indigo',
                        ])>
                            <svg class="h-5 w-5" fill="none"
                                stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="{{ $link['icon'] }}"/>
                            </svg>
                        </div>

                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-gray-800
                                    group-hover:text-brand-500
                                    dark:text-gray-100">
                                {{ $link['title'] }}
                            </p>
                            <p class="mt-1 text-xs leading-5 text-gray-500
                                    dark:text-gray-400">
                                {{ $link['description'] }}
                            </p>
                        </div>

                        <svg class="h-4 w-4 shrink-0 text-gray-400
                                    transition group-hover:translate-x-1
                                    group-hover:text-brand-500"
                            fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
    {{-- Informasi pengelolaan logistik --}}

<div class="flex items-start gap-3 rounded-xl border border-blue-200
            bg-blue-50 px-4 py-4
            dark:border-blue-900 dark:bg-blue-950/30">

<div class="flex h-10 w-10 shrink-0 items-center justify-center
            rounded-lg bg-blue-100 text-blue-700
            dark:bg-blue-900 dark:text-blue-300">
    <svg class="h-5 w-5" fill="none" stroke="currentColor"
         stroke-width="1.8" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round"
              d="M12 8v4l3 2 M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
    </svg>
</div>

<div>
    <h3 class="font-semibold text-gray-800 dark:text-white">
        Informasi Pengelolaan Logistik
    </h3>

    <p class="mt-1 text-sm leading-6 text-gray-600
              dark:text-gray-300">
        Pastikan data barang, kategori, sumber, satuan, dan gudang
        selalu diperbarui agar pencatatan persediaan serta transaksi
        penerimaan dan pengeluaran berjalan dengan baik.
    </p>
</div>

</div>
@endsection
