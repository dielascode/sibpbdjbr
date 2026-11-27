@extends('layouts.app')

@section('content')

<!-- BUNGKUS UTAMA -->
<div class="p-4 md:p-6 2xl:p-10 bg-gray-50 dark:bg-gray-900 min-h-screen">

    <!-- HEADER HERO SECTION -->
    <div class="rounded-2xl p-6 md:p-7 mb-7 relative overflow-hidden shadow-lg shadow-blue-900/10"
        style="background: linear-gradient(115deg, #1e3a8a 0%, #2563eb 45%, #4f46e5 85%, #6366f1 100%);">

        <!-- Hiasan Lingkaran -->
        <div class="absolute right-[-40px] top-[-60px] w-72 h-72 rounded-full bg-white/10 blur-sm pointer-events-none"></div>
        <div class="absolute right-[90px] bottom-[-110px] w-96 h-96 rounded-full bg-indigo-300/10 pointer-events-none"></div>

        <!-- Badge Header -->
        <div class="relative z-10 flex flex-wrap items-center gap-2.5 mb-3">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold text-white bg-white/15 backdrop-blur-md border border-white/25 uppercase tracking-wider">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-300 animate-pulse"></span>
                SISTEM KETAHANAN PRABENCANA
            </span>

            <span class="text-xs font-medium text-blue-100">
                BPBD Kabupaten Jember
            </span>
        </div>

        <!-- Title -->
        <h1 class="relative z-10 font-bold text-white leading-tight mb-2 text-xl md:text-2xl tracking-tight">
            Pusat Data Kesiapsiagaan &amp; Mitigasi Bencana Kabupaten Jember
        </h1>

        <!-- Subtitle -->
        <p class="relative z-10 max-w-3xl text-sm text-blue-100/90 leading-relaxed">
            Pantau kesiapsiagaan bencana BPBD Kabupaten Jember mulai dari daerah tangguh bencana yang adaptif, terstandarisasi, dan terpadu. Berprinsip Tanggap, Tangkas, Tangguh.
        </p>

    </div>


    <!-- 4 KATEGORI CARDS -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4 mb-7">

        <!-- CARD 1: DESTANA -->
        <a href="{{ route('destana.index') }}"
            class="group relative overflow-hidden rounded-2xl border border-gray-200/90 bg-white p-6 shadow-sm dark:border-gray-700/80 dark:bg-gray-800 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:shadow-blue-500/10 hover:border-blue-400/60 dark:hover:border-blue-500/50">

            <!-- Top Accent Bar -->
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-blue-500 via-sky-500 to-cyan-400"></div>

            <!-- Ambient Glow -->
            <div class="absolute -right-6 -bottom-6 h-28 w-28 rounded-full bg-blue-500/5 dark:bg-blue-400/10 transition-transform duration-500 group-hover:scale-125 pointer-events-none"></div>

            <div class="relative z-10 flex justify-between items-start">
                <div>
                    <span class="inline-block text-[11px] font-semibold uppercase tracking-wider text-blue-600 dark:text-blue-400 mb-1">
                        Kategori Wilayah
                    </span>
                    <h4 class="text-lg font-bold text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                        Destana
                    </h4>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 text-white shadow-md shadow-blue-500/25 transition-transform duration-300 group-hover:scale-110">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                        </path>
                    </svg>
                </div>
            </div>

            <div class="relative z-10 mt-5 flex items-end justify-between">
                <div>
                    <h3 class="text-4xl font-extrabold tracking-tight tabular-nums text-gray-900 dark:text-white">
                        {{ $totalDestana ?? 0 }}
                    </h3>
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400 mt-1 block">
                        Desa / Kelurahan
                    </span>
                </div>

                <span class="inline-flex items-center gap-1 text-xs font-semibold text-blue-600 dark:text-blue-400 opacity-80 group-hover:opacity-100">
                    Detail
                    <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </span>
            </div>
        </a>


        <!-- CARD 2: PESTANA -->
        <a href="{{ route('pestana.index') }}"
            class="group relative overflow-hidden rounded-2xl border border-gray-200/90 bg-white p-6 shadow-sm dark:border-gray-700/80 dark:bg-gray-800 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:shadow-emerald-500/10 hover:border-emerald-400/60 dark:hover:border-emerald-500/50">

            <!-- Top Accent Bar -->
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-emerald-500 via-teal-500 to-green-400"></div>

            <!-- Ambient Glow -->
            <div class="absolute -right-6 -bottom-6 h-28 w-28 rounded-full bg-emerald-500/5 dark:bg-emerald-400/10 transition-transform duration-500 group-hover:scale-125 pointer-events-none"></div>

            <div class="relative z-10 flex justify-between items-start">
                <div>
                    <span class="inline-block text-[11px] font-semibold uppercase tracking-wider text-emerald-600 dark:text-emerald-400 mb-1">
                        Kategori Pesantren
                    </span>
                    <h4 class="text-lg font-bold text-gray-900 dark:text-white group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">
                        Pestana
                    </h4>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white shadow-md shadow-emerald-500/25 transition-transform duration-300 group-hover:scale-110">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                        </path>
                    </svg>
                </div>
            </div>

            <div class="relative z-10 mt-5 flex items-end justify-between">
                <div>
                    <h3 class="text-4xl font-extrabold tracking-tight tabular-nums text-gray-900 dark:text-white">
                        {{ $totalPestana ?? 0 }}
                    </h3>
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400 mt-1 block">
                        Pondok Pesantren
                    </span>
                </div>

                <span class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-600 dark:text-emerald-400 opacity-80 group-hover:opacity-100">
                    Detail
                    <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </span>
            </div>
        </a>


        <!-- CARD 3: SPAB -->
        <a href="{{ route('spab.index') }}"
            class="group relative overflow-hidden rounded-2xl border border-gray-200/90 bg-white p-6 shadow-sm dark:border-gray-700/80 dark:bg-gray-800 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:shadow-violet-500/10 hover:border-violet-400/60 dark:hover:border-violet-500/50">

            <!-- Top Accent Bar -->
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-violet-500 via-purple-500 to-indigo-400"></div>

            <!-- Ambient Glow -->
            <div class="absolute -right-6 -bottom-6 h-28 w-28 rounded-full bg-violet-500/5 dark:bg-violet-400/10 transition-transform duration-500 group-hover:scale-125 pointer-events-none"></div>

            <div class="relative z-10 flex justify-between items-start">
                <div>
                    <span class="inline-block text-[11px] font-semibold uppercase tracking-wider text-violet-600 dark:text-violet-400 mb-1">
                        Kategori Pendidikan
                    </span>
                    <h4 class="text-lg font-bold text-gray-900 dark:text-white group-hover:text-violet-600 dark:group-hover:text-violet-400 transition-colors">
                        SPAB
                    </h4>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 to-purple-600 text-white shadow-md shadow-violet-500/25 transition-transform duration-300 group-hover:scale-110">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 14l9-5-9-5-9 5 9 5z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222">
                        </path>
                    </svg>
                </div>
            </div>

            <div class="relative z-10 mt-5 flex items-end justify-between">
                <div>
                    <h3 class="text-4xl font-extrabold tracking-tight tabular-nums text-gray-900 dark:text-white">
                        {{ $totalSpab ?? 0 }}
                    </h3>
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400 mt-1 block">
                        Sekolah / Madrasah
                    </span>
                </div>

                <span class="inline-flex items-center gap-1 text-xs font-semibold text-violet-600 dark:text-violet-400 opacity-80 group-hover:opacity-100">
                    Detail
                    <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </span>
            </div>
        </a>


        <!-- CARD 4: KENCANA -->
        <a href="{{ route('kencana.index') }}"
            class="group relative overflow-hidden rounded-2xl border border-gray-200/90 bg-white p-6 shadow-sm dark:border-gray-700/80 dark:bg-gray-800 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:shadow-amber-500/10 hover:border-amber-400/60 dark:hover:border-amber-500/50">

            <!-- Top Accent Bar -->
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-amber-500 via-orange-500 to-yellow-400"></div>

            <!-- Ambient Glow -->
            <div class="absolute -right-6 -bottom-6 h-28 w-28 rounded-full bg-amber-500/5 dark:bg-amber-400/10 transition-transform duration-500 group-hover:scale-125 pointer-events-none"></div>

            <div class="relative z-10 flex justify-between items-start">
                <div>
                    <span class="inline-block text-[11px] font-semibold uppercase tracking-wider text-amber-600 dark:text-amber-400 mb-1">
                        Kategori Kecamatan
                    </span>
                    <h4 class="text-lg font-bold text-gray-900 dark:text-white group-hover:text-amber-600 dark:group-hover:text-amber-400 transition-colors">
                        Kencana
                    </h4>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 text-white shadow-md shadow-amber-500/25 transition-transform duration-300 group-hover:scale-110">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                        </path>
                    </svg>
                </div>
            </div>

            <div class="relative z-10 mt-5 flex items-end justify-between">
                <div>
                    <h3 class="text-4xl font-extrabold tracking-tight tabular-nums text-gray-900 dark:text-white">
                        {{ $totalKencana ?? 0 }}
                    </h3>
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400 mt-1 block">
                        Kecamatan Aktif
                    </span>
                </div>

                <span class="inline-flex items-center gap-1 text-xs font-semibold text-amber-600 dark:text-amber-400 opacity-80 group-hover:opacity-100">
                    Detail
                    <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </span>
            </div>
        </a>

    </div>


    <!-- SECTION BAWAH: FULL-WIDTH DATA TERKINI PRABENCANA -->
    @php
        $listDataTerbaru = collect($dataTerbaru ?? []);

        $badge = [
            'Destana' => 'bg-blue-50 text-blue-700 ring-blue-600/20 hover:bg-blue-100 dark:bg-blue-500/15 dark:text-blue-300 dark:ring-blue-400/30',
            'Pestana' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 hover:bg-emerald-100 dark:bg-emerald-500/15 dark:text-emerald-300 dark:ring-emerald-400/30',
            'SPAB'    => 'bg-violet-50 text-violet-700 ring-violet-600/20 hover:bg-violet-100 dark:bg-violet-500/15 dark:text-violet-300 dark:ring-violet-400/30',
            'Kencana' => 'bg-amber-50 text-amber-700 ring-amber-600/20 hover:bg-amber-100 dark:bg-amber-500/15 dark:text-amber-300 dark:ring-amber-400/30',
        ];

        $badgeDot = [
            'Destana' => 'bg-blue-500',
            'Pestana' => 'bg-emerald-500',
            'SPAB'    => 'bg-violet-500',
            'Kencana' => 'bg-amber-500',
        ];
    @endphp

    <div class="mt-6">

        <div class="rounded-2xl border border-gray-200/90 bg-white shadow-sm dark:border-gray-700/80 dark:bg-gray-800 overflow-hidden transition-colors duration-200">

            <!-- HEADER TABEL -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-gray-100 dark:border-gray-700/80 px-6 py-5 bg-gradient-to-r from-white via-white to-gray-50/80 dark:from-gray-800 dark:via-gray-800 dark:to-gray-800/60">
                <div class="flex items-center gap-3.5">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600 ring-1 ring-inset ring-blue-500/20 dark:bg-blue-500/15 dark:text-blue-400 dark:ring-blue-400/25">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold text-gray-900 dark:text-white">
                            Data Prabencana Terbaru
                        </h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            Pembaruan aktivitas &amp; pendataan terkini dari seluruh kategori kesiapsiagaan
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 self-start sm:self-auto">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-700 dark:bg-gray-700/80 dark:text-gray-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>
                        {{ $listDataTerbaru->count() }} Entri Terbaru
                    </span>
                </div>
            </div>


            <!-- CEK DATA TERBARU -->
            @if ($listDataTerbaru->isEmpty())

                <div class="flex flex-col items-center justify-center py-16 px-4 text-center">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-700/60 dark:text-gray-500 mb-3">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                        </svg>
                    </div>
                    <p class="text-sm font-semibold text-gray-700 dark:text-gray-300">
                        Belum ada data prabencana
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        Data terbaru dari kategori Destana, Pestana, SPAB, dan Kencana akan otomatis muncul di sini.
                    </p>
                </div>

            @else

                <!-- TABEL DATA -->
                <div class="overflow-x-auto">

                    <table class="w-full text-left text-sm">

                        <thead>
                            <tr class="border-b border-gray-200/80 bg-gray-50/80 text-xs font-semibold uppercase tracking-wider text-gray-500 dark:border-gray-700/80 dark:bg-gray-900/40 dark:text-gray-400">
                                <th class="py-3.5 pl-6 pr-3 w-12">No.</th>
                                <th class="py-3.5 px-3">Kategori</th>
                                <th class="py-3.5 px-3">Nama Data</th>
                                <th class="py-3.5 px-3">Keterangan</th>
                                <th class="py-3.5 px-3">Wilayah</th>
                                <th class="py-3.5 px-3">Kontak</th>
                                <th class="py-3.5 px-3">Status</th>
                                <th class="py-3.5 pl-3 pr-6 text-right">Tanggal Input</th>
                            </tr>
                        </thead>


                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700/70">

                            @foreach ($listDataTerbaru as $i => $row)

                                @php
                                    $kategori = $row->kategori ?? $row->pilar ?? '-';
                                    $statusRaw = trim($row->status ?? '-');
                                    $statusLower = strtolower($statusRaw);
                                    $statusStyle = match (true) {
                                        str_contains($statusLower, 'berjalan') || str_contains($statusLower, 'proses') || str_contains($statusLower, 'drill')
                                            => 'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/15 dark:text-amber-300 dark:ring-amber-400/30',
                                        str_contains($statusLower, 'mandiri') || str_contains($statusLower, 'selesai') || str_contains($statusLower, 'aktif')
                                            => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/15 dark:text-emerald-300 dark:ring-emerald-400/30',
                                        str_contains($statusLower, 'madya') || str_contains($statusLower, 'pratama') || str_contains($statusLower, 'utama')
                                            => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20 dark:bg-indigo-500/15 dark:text-indigo-300 dark:ring-indigo-400/30',
                                        default
                                            => 'bg-gray-100 text-gray-700 ring-gray-500/20 dark:bg-gray-700 dark:text-gray-200 dark:ring-gray-500/30',
                                    };
                                    $tanggalFormatted = filled($row->tanggal ?? null)
                                        ? \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y H:i')
                                        : '-';
                                @endphp

                                <tr class="group/row transition-colors duration-150 hover:bg-blue-50/40 dark:hover:bg-gray-700/40">

                                    <!-- Nomor -->
                                    <td class="py-4 pl-6 pr-3 font-medium tabular-nums text-gray-500 dark:text-gray-400">
                                        {{ $i + 1 }}
                                    </td>

                                    <!-- Kategori -->
                                    <td class="py-4 px-3">
                                        <a href="{{ $row->url ?? '#' }}"
                                            class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset whitespace-nowrap transition-colors {{ $badge[$kategori] ?? 'bg-gray-100 text-gray-600 ring-gray-500/20' }}">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $badgeDot[$kategori] ?? 'bg-gray-500' }}"></span>
                                            {{ $kategori }}
                                        </a>
                                    </td>

                                    <!-- Nama Data -->
                                    <td class="py-4 px-3">
                                        <div class="font-semibold text-gray-900 dark:text-white group-hover/row:text-blue-600 dark:group-hover/row:text-blue-400 transition-colors">
                                            {{ $row->nama ?? '-' }}
                                        </div>
                                    </td>

                                    <!-- Keterangan -->
                                    <td class="py-4 px-3 text-xs text-gray-600 dark:text-gray-300 max-w-xs">
                                        {{ $row->keterangan ?: '-' }}
                                    </td>

                                    <!-- Wilayah -->
                                    <td class="py-4 px-3 text-gray-700 dark:text-gray-300">
                                        {{ $row->lokasi ?? '-' }}
                                    </td>

                                    <!-- Kontak -->
                                    <td class="py-4 px-3 tabular-nums text-gray-700 dark:text-gray-300 whitespace-nowrap">
                                        {{ $row->kontak ?? '-' }}
                                    </td>

                                    <!-- Status -->
                                    <td class="py-4 px-3">
                                        @if ($statusRaw === '-' || $statusRaw === '')
                                            <span class="text-gray-400 dark:text-gray-500">-</span>
                                        @else
                                            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset whitespace-nowrap {{ $statusStyle }}">
                                                {{ $statusRaw }}
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Tanggal Input -->
                                    <td class="py-4 pl-3 pr-6 text-right tabular-nums text-xs text-gray-600 dark:text-gray-300 whitespace-nowrap">
                                        {{ $tanggalFormatted }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </div>

    </div>

</div>
<!-- AKHIR BUNGKUS UTAMA -->

@endsection