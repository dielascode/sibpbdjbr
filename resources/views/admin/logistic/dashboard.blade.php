
@extends('layouts.app')

@section('content')


<style>
    /* =========================================
       MODE TERANG
    ========================================= */

    .logistic-card {
        background-color: #ffffff !important;
        color: #1e293b !important;
        border-color: #dbe3ee !important;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }

    .logistic-card .logistic-heading {
        color: #172554 !important;
    }

    .logistic-card .logistic-description {
        color: #64748b !important;
    }

    .logistic-card .text-slate-900,
    .logistic-card .text-slate-800 {
        color: #1e293b !important;
    }

    .logistic-card .text-slate-700 {
        color: #334155 !important;
    }

    .logistic-card .text-slate-600 {
        color: #475569 !important;
    }

    .logistic-card .text-slate-500 {
        color: #64748b !important;
    }

    .logistic-table-head {
        background-color: #f1f5f9 !important;
        color: #334155 !important;
    }

    .logistic-table-row {
        border-color: #e2e8f0 !important;
    }

    /* =========================================
       MODE GELAP
       Kartu lebih terang dari latar halaman
    ========================================= */

    html.dark .logistic-card,
    body.dark .logistic-card,
    .dark .logistic-card {
        background-color: #172338 !important;
        color: #f1f5f9 !important;
        border-color: #35465f !important;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.12);
    }

    html.dark .logistic-card .logistic-heading,
    body.dark .logistic-card .logistic-heading,
    .dark .logistic-card .logistic-heading {
        color: #f8fafc !important;
    }

    html.dark .logistic-card .logistic-description,
    body.dark .logistic-card .logistic-description,
    .dark .logistic-card .logistic-description {
        color: #cbd5e1 !important;
    }

    html.dark .logistic-card .text-slate-900,
    html.dark .logistic-card .text-slate-800,
    body.dark .logistic-card .text-slate-900,
    body.dark .logistic-card .text-slate-800,
    .dark .logistic-card .text-slate-900,
    .dark .logistic-card .text-slate-800 {
        color: #f1f5f9 !important;
    }

    html.dark .logistic-card .text-slate-700,
    body.dark .logistic-card .text-slate-700,
    .dark .logistic-card .text-slate-700 {
        color: #e2e8f0 !important;
    }

    html.dark .logistic-card .text-slate-600,
    body.dark .logistic-card .text-slate-600,
    .dark .logistic-card .text-slate-600 {
        color: #cbd5e1 !important;
    }

    html.dark .logistic-card .text-slate-500,
    body.dark .logistic-card .text-slate-500,
    .dark .logistic-card .text-slate-500 {
        color: #b6c5d9 !important;
    }

    html.dark .logistic-table-head,
    body.dark .logistic-table-head,
    .dark .logistic-table-head {
        background-color: #24334a !important;
        color: #eaf1fb !important;
    }

    html.dark .logistic-table-row,
    body.dark .logistic-table-row,
    .dark .logistic-table-row {
        border-color: #35465f !important;
    }

    /* Baris tabel saat diarahkan */
    html.dark .logistic-card tbody tr:hover,
    body.dark .logistic-card tbody tr:hover,
    .dark .logistic-card tbody tr:hover {
        background-color: #22324a !important;
    }

    /* Pemisah antar menu akses cepat */
    html.dark .logistic-card .divide-y > a,
    body.dark .logistic-card .divide-y > a,
    .dark .logistic-card .divide-y > a {
        border-color: #35465f !important;
    }

    /* =========================================
       TOMBOL ORANYE
       Tetap sama di kedua mode
    ========================================= */

    a.logistic-orange-button,
    a.logistic-orange-button:visited {
        background-color: #f59e0b !important;
        border-color: #f59e0b !important;
        color: #111827 !important;
    }

    a.logistic-orange-button:hover {
        background-color: #fbbf24 !important;
        border-color: #fbbf24 !important;
        color: #111827 !important;
    }

    a.logistic-orange-button svg {
        color: #111827 !important;
    }

    /* =========================================
       PANEL INFORMASI PENGELOLAAN
    ========================================= */

    .logistic-info {
        background-color: #eff6ff !important;
        border-color: #bfdbfe !important;
    }

    .logistic-info-heading {
        color: #1e3a8a !important;
    }

    .logistic-info-description {
        color: #1e40af !important;
    }

    html.dark .logistic-info,
    body.dark .logistic-info,
    .dark .logistic-info {
        background-color: #172338 !important;
        border-color: #354f78 !important;
    }

    html.dark .logistic-info-heading,
    body.dark .logistic-info-heading,
    .dark .logistic-info-heading {
        color: #dbeafe !important;
    }

    html.dark .logistic-info-description,
    body.dark .logistic-info-description,
    .dark .logistic-info-description {
        color: #cbd5e1 !important;
    }
</style>

<x-common.page-breadcrumb pageTitle="Dashboard Logistik" />

<div class="space-y-5 text-slate-900 dark:text-slate-100">

    {{-- Banner utama --}}
    <section class="relative isolate overflow-hidden rounded-2xl
                    bg-gradient-to-r from-blue-600 via-blue-700 to-violet-700
                    px-6 py-7 text-white shadow-sm sm:px-8">

        <div class="pointer-events-none absolute -right-8 -top-16
                    -z-10 h-48 w-48 rounded-full bg-white/10"></div>

        <div class="pointer-events-none absolute -bottom-24 right-24
                    -z-10 h-48 w-48 rounded-full bg-white/10"></div>

        <div class="relative flex flex-col gap-5 sm:flex-row
                    sm:items-center sm:justify-between">

            <div class="max-w-2xl">
                <span class="inline-flex rounded-full bg-white/15
                             px-3 py-1 text-xs font-semibold tracking-wide
                             text-white">
                    PANEL ADMIN LOGISTIK BPBD JEMBER
                </span>

                <h1 class="mt-3 text-2xl font-bold tracking-tight
                           text-white sm:text-3xl">
                    Dashboard Logistik
                </h1>

                <p class="mt-2 max-w-xl text-sm leading-6 text-blue-50">
                    Pantau persediaan, penerimaan, pengeluaran, dan
                    master data logistik dalam satu tempat.
                </p>
            </div>

            {{-- Tombol oranye --}}
            <a href="{{ route('items.index') }}"
               class="logistic-orange-button inline-flex shrink-0 items-center
                      justify-center gap-3 rounded-xl px-5 py-3
                      text-sm font-semibold shadow-md transition">

                Lihat Data Barang

                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                     stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M5 12h14m-7-7 7 7-7 7"/>
                </svg>
            </a>
        </div>
    </section>

    {{-- Statistik logistik --}}
    @php
        $statistics = [
            [
                'label' => 'Total Jenis Barang',
                'value' => $totalItems ?? 0,
                'description' => 'Data jenis barang yang tersedia',
                'icon' => 'M21 8l-9-5-9 5 9 5 9-5z M3 8v8l9 5 9-5V8',
                'color' => 'blue',
            ],
            [
                'label' => 'Penerimaan Bulan Ini',
                'value' => $totalReceipts ?? 0,
                'description' => 'Total barang yang masuk',
                'icon' => 'M12 5v14 M5 12l7 7 7-7',
                'color' => 'green',
            ],
            [
                'label' => 'Pengeluaran Bulan Ini',
                'value' => $totalExpenses ?? 0,
                'description' => 'Total barang yang keluar',
                'icon' => 'M12 19V5 M5 12l7-7 7 7',
                'color' => 'red',
            ],
            [
                'label' => 'Gudang Aktif',
                'value' => $totalStorages ?? 0,
                'description' => 'Data lokasi penyimpanan',
                'icon' => 'M3 10l9-7 9 7 M5 9v11h14V9',
                'color' => 'violet',
            ],
        ];
    @endphp

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        @foreach ($statistics as $stat)
            <div class="logistic-card flex items-start justify-between gap-3
                        rounded-2xl border p-5 shadow-sm transition hover:shadow-md">

                <div class="min-w-0">
                    <p class="text-sm font-medium text-slate-500
                              dark:text-slate-300">
                        {{ $stat['label'] }}
                    </p>

                    <p class="mt-2 text-3xl font-bold tracking-tight
                              text-slate-900 dark:text-white">
                        {{ number_format($stat['value'], 0, ',', '.') }}
                    </p>

                    <p class="mt-2 text-xs leading-5 text-slate-500
                              dark:text-slate-400">
                        {{ $stat['description'] }}
                    </p>
                </div>

                <div @class([
                    'flex h-12 w-12 shrink-0 items-center justify-center rounded-full',
                    'bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-300' => $stat['color'] === 'blue',
                    'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-300' => $stat['color'] === 'green',
                    'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-300' => $stat['color'] === 'red',
                    'bg-violet-100 text-violet-700 dark:bg-violet-500/20 dark:text-violet-300' => $stat['color'] === 'violet',
                ])>

                    <svg class="h-6 w-6" fill="none" stroke="currentColor"
                         stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="{{ $stat['icon'] }}"/>
                    </svg>
                </div>
            </div>
        @endforeach

    </section>

    {{-- Data aktivitas dan akses cepat --}}
    @php
        $recentActivities = $recentActivities ?? collect();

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
                'color' => 'violet',
            ],
        ];
        // Sembunyikan akses Master Data dari Kepala Divisi Logistik
            if (auth()->user()?->role === 'kepala_logistik') {
                $quickLinks = array_values(array_filter(
                    $quickLinks,
                    fn (array $link): bool => $link['title'] !== 'Master Data'
                ));
            }
    @endphp

    <section class="grid grid-cols-1 items-start gap-5 xl:grid-cols-3">

        {{-- Aktivitas terbaru --}}
        <div class="logistic-card overflow-hidden rounded-2xl border
                    shadow-sm xl:col-span-2">

            <div class="flex items-center justify-between gap-3 border-b
                        border-slate-200 px-5 py-5
                        dark:border-slate-700 sm:px-6">

                <div>
                    <h2 class="logistic-heading font-bold">
                        Aktivitas Logistik Terbaru
                    </h2>

                    <p class="logistic-description mt-1 text-sm">
                        Ringkasan aktivitas transaksi logistik
                    </p>
                </div>

                <span class="inline-flex shrink-0 items-center gap-2
                             rounded-full bg-blue-50 px-3 py-1.5
                             text-xs font-semibold text-blue-700
                             dark:bg-blue-500/20 dark:text-blue-300">

                    <span class="h-2 w-2 rounded-full bg-blue-500"></span>
                    Terbaru
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[620px] text-left text-sm">

                    <thead class="logistic-table-head text-xs font-semibold
                                  uppercase tracking-wide">
                        <tr>
                            <th class="px-5 py-3 sm:px-6">Aktivitas</th>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3">Petugas</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">

                        @forelse ($recentActivities as $activity)
                            @php
                                $activityName = data_get($activity, 'activity', 'Aktivitas logistik');
                                $activityDate = data_get($activity, 'date', '-');
                                $activityOfficer = data_get($activity, 'officer', '-');
                                $activityStatus = data_get($activity, 'status', 'Tercatat');
                            @endphp

                            <tr class="logistic-table-row border-b transition
                                       hover:bg-slate-50 dark:hover:bg-slate-800/70">

                                <td class="px-5 py-4 font-medium text-slate-800
                                           dark:text-slate-100 sm:px-6">
                                    {{ $activityName }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4
                                           text-slate-600 dark:text-slate-300">
                                    {{ $activityDate }}
                                </td>

                                <td class="px-5 py-4 text-slate-600
                                           dark:text-slate-300">
                                    {{ $activityOfficer }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-flex whitespace-nowrap
                                                 rounded-full bg-emerald-50
                                                 px-2.5 py-1 text-xs font-semibold
                                                 text-emerald-700
                                                 dark:bg-emerald-500/20
                                                 dark:text-emerald-300">
                                        {{ $activityStatus }}
                                    </span>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-14 text-center">

                                    <div class="mx-auto flex h-12 w-12
                                                items-center justify-center
                                                rounded-full bg-slate-100
                                                text-slate-600
                                                dark:bg-slate-800
                                                dark:text-slate-200">

                                        <svg class="h-6 w-6" fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.7"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M8 7h8M8 12h8M8 17h5 M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                                        </svg>
                                    </div>

                                    <p class="mt-3 font-semibold text-slate-700
                                              dark:text-slate-100">
                                        Belum ada aktivitas untuk ditampilkan
                                    </p>

                                    <p class="mt-1 text-xs leading-5
                                              text-slate-500 dark:text-slate-300">
                                        Aktivitas akan muncul setelah data
                                        transaksi logistik tersedia.
                                    </p>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

        {{-- Akses cepat --}}
        <div class="logistic-card overflow-hidden rounded-2xl border shadow-sm">

            <div class="border-b border-slate-200 px-5 py-5
                        dark:border-slate-700">

                <h2 class="logistic-heading font-bold">
                    Akses Cepat
                </h2>

                <p class="logistic-description mt-1 text-sm">
                    Menu yang sering digunakan
                </p>
            </div>

            <div class="divide-y divide-slate-200 px-4
                        dark:divide-slate-700">

                @foreach ($quickLinks as $link)
                    <a href="{{ $link['url'] }}"
                       class="group flex items-center gap-3 rounded-lg py-4
                              transition hover:bg-slate-50
                              dark:hover:bg-slate-800/70">

                        <div @class([
                            'flex h-11 w-11 shrink-0 items-center justify-center rounded-full transition',
                            'bg-blue-100 text-blue-700 group-hover:bg-blue-200 dark:bg-blue-500/20 dark:text-blue-300 dark:group-hover:bg-blue-500/30' => $link['color'] === 'blue',
                            'bg-green-100 text-green-700 group-hover:bg-green-200 dark:bg-green-500/20 dark:text-green-300 dark:group-hover:bg-green-500/30' => $link['color'] === 'green',
                            'bg-red-100 text-red-700 group-hover:bg-red-200 dark:bg-red-500/20 dark:text-red-300 dark:group-hover:bg-red-500/30' => $link['color'] === 'red',
                            'bg-violet-100 text-violet-700 group-hover:bg-violet-200 dark:bg-violet-500/20 dark:text-violet-300 dark:group-hover:bg-violet-500/30' => $link['color'] === 'violet',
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
                            <p class="logistic-heading text-sm font-semibold
                                      transition group-hover:text-blue-600
                                      dark:group-hover:text-blue-300">
                                {{ $link['title'] }}
                            </p>

                            <p class="logistic-description mt-1 text-xs leading-5">
                                {{ $link['description'] }}
                            </p>
                        </div>

                        <svg class="h-4 w-4 shrink-0 text-slate-400
                                    transition group-hover:translate-x-1
                                    group-hover:text-blue-600
                                    dark:text-slate-300
                                    dark:group-hover:text-blue-300"
                             fill="none" stroke="currentColor"
                             stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                @endforeach

            </div>
        </div>
    </section>

    {{-- Informasi pengelolaan --}}
    <div class="logistic-info flex items-start gap-3 rounded-xl border
                border-blue-200 bg-blue-50 px-4 py-4
                dark:border-blue-800 dark:bg-slate-900">

        <div class="flex h-9 w-9 shrink-0 items-center justify-center
                    rounded-full bg-blue-100 text-blue-700
                    dark:bg-blue-500/20 dark:text-blue-300">

            <svg class="h-5 w-5" fill="none" stroke="currentColor"
                 stroke-width="1.8" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9"/>
                <path stroke-linecap="round" d="M12 11v5 M12 8h.01"/>
            </svg>
        </div>

        <div>
            <h3 class="logistic-info-heading text-sm font-semibold">
                Informasi Pengelolaan Logistik
            </h3>

            <p class="logistic-info-description mt-1 text-sm leading-6">
                Pastikan data barang, kategori, sumber, satuan, dan gudang
                selalu diperbarui agar pencatatan persediaan serta transaksi
                penerimaan dan pengeluaran berjalan dengan baik.
            </p>
        </div>
    </div>

</div>
@endsection
