
@extends('layouts.app')

@section('content')

<!-- BUNGKUS UTAMA -->
<div class="p-4 md:p-6 2xl:p-10 bg-gray-50 dark:bg-gray-900 min-h-screen">

    <!-- HEADER HERO SECTION -->
    <div class="rounded-2xl p-5 md:p-6 mb-6 relative overflow-hidden shadow-lg"
        style="background: linear-gradient(110deg, #1d4ed8 0%, #2563eb 35%, #4f46e5 75%, #6366f1 100%);">

        <!-- Hiasan Lingkaran -->
        <div class="absolute right-[-40px] top-[-60px] w-72 h-72 rounded-full bg-white/10 pointer-events-none"></div>
        <div class="absolute right-[80px] bottom-[-100px] w-96 h-96 rounded-full bg-white/10 pointer-events-none"></div>

        <!-- Badge Header -->
        <div class="relative z-10 flex items-center gap-2 mb-3">
            <span class="px-3 py-1 rounded-full text-xs font-semibold text-white bg-white/20 backdrop-blur-sm border border-white/20 uppercase tracking-wider">
                SISTEM KETAHANAN PRABENCANA
            </span>

            <span class="text-xs font-medium text-white/80">
                BPBD Kabupaten Jember
            </span>
        </div>

        <!-- Title -->
        <h1 class="relative z-10 font-bold text-white leading-tight mb-2 text-xl md:text-2xl">
            Pusat Data Kesiapsiagaan & Mitigasi Bencana Kabupaten Jember
        </h1>

        <!-- Subtitle -->
        <p class="relative z-10 mb-5 max-w-3xl text-sm text-white/90">
            Pantau kesiapsiagaan bencana BPBD Kabupaten Jember mulai dari daerah tangguh bencana yang adaptif, terstandarisasi, dan terpadu. Berprinsip Tanggap, Tangkas, Tangguh.
        </p>

    </div>


    <!-- 4 PILAR CARDS -->
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4 2xl:gap-6 mb-6">

        <!-- CARD 1: DESTANA -->
        <a href="{{ route('destana.index') }}"
            class="block rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-lg hover:border-[#c25828]/30">

            <div class="flex justify-between items-start mb-4">
                <div>
                    <h4 class="text-lg font-bold text-gray-900 dark:text-white">Destana</h4>
                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-[#fff3ec] text-[#c25828] dark:bg-[#c25828]/20 dark:text-[#ffb38e]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                        </path>
                    </svg>
                </div>
            </div>

            <div class="mt-4 flex items-end justify-between">
                <div>
                    <h3 class="text-4xl font-extrabold text-gray-900 dark:text-white">
                        {{ $totalDestana ?? 0 }}
                    </h3>

                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400 mt-1 block">
                        Desa / Kelurahan
                    </span>
                </div>
            </div>
        </a>


        <!-- CARD 2: PESTANA -->
        <a href="{{ route('pestana.index') }}"
            class="block rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-lg hover:border-[#d4a017]/30">

            <div class="flex justify-between items-start mb-4">
                <div>
                    <h4 class="text-lg font-bold text-gray-900 dark:text-white">Pestana</h4>
                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-[#fff8e1] text-[#d4a017] dark:bg-[#d4a017]/20 dark:text-[#fde047]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                        </path>
                    </svg>
                </div>
            </div>

            <div class="mt-4 flex items-end justify-between">
                <div>
                    <h3 class="text-4xl font-extrabold text-gray-900 dark:text-white">
                        {{ $totalPestana ?? 0 }}
                    </h3>

                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400 mt-1 block">
                        Pondok Pesantren
                    </span>
                </div>
            </div>
        </a>


        <!-- CARD 3: SPAB -->
        <a href="{{ route('spab.index') }}"
            class="block rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-lg hover:border-[#64748b]/30">

            <div class="flex justify-between items-start mb-4">
                <div>
                    <h4 class="text-lg font-bold text-gray-900 dark:text-white">SPAB</h4>
                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-[#f1f5f9] text-[#64748b] dark:bg-[#64748b]/30 dark:text-[#cbd5e1]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 14l9-5-9-5-9 5 9 5z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222">
                        </path>
                    </svg>
                </div>
            </div>

            <div class="mt-4 flex items-end justify-between">
                <div>
                    <h3 class="text-4xl font-extrabold text-gray-900 dark:text-white">
                        {{ $totalSpab ?? 0 }}
                    </h3>

                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400 mt-1 block">
                        Sekolah / Madrasah
                    </span>
                </div>
            </div>
        </a>


        <!-- CARD 4: KENCANA -->
        <a href="{{ route('kencana.index') }}"
            class="block rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-lg hover:border-[#475569]/30">

            <div class="flex justify-between items-start mb-4">
                <div>
                    <h4 class="text-lg font-bold text-gray-900 dark:text-white">Kencana</h4>
                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-[#f1f5f9] text-[#475569] dark:bg-[#475569]/30 dark:text-[#cbd5e1]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                        </path>
                    </svg>
                </div>
            </div>

            <div class="mt-4 flex items-end justify-between">
                <div>
                    <h3 class="text-4xl font-extrabold text-gray-900 dark:text-white">
                        {{ $totalKencana ?? 0 }}
                    </h3>

                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400 mt-1 block">
                        Kecamatan Aktif
                    </span>
                </div>
            </div>
        </a>

    </div>


    <!-- SECTION BAWAH -->
    <div class="mt-4 grid grid-cols-12 gap-4 md:mt-6 md:gap-6 2xl:mt-7.5 2xl:gap-7.5">


        <!-- KOLOM KIRI: DATA TERKINI PRABENCANA -->
        <div class="col-span-12 xl:col-span-8">

            <div class="rounded-xl border border-gray-200 bg-white px-5 pt-6 pb-2.5 shadow-sm dark:border-gray-700 dark:bg-gray-800 transition-colors duration-200 sm:px-7.5 xl:pb-6">

                <!-- HEADER TABEL -->
                <div class="mb-6 flex justify-between items-center">
                    <div>
                        <h4 class="text-lg font-bold text-gray-900 dark:text-white">
                            Data Prabencana Terbaru
                        </h4>
                    </div>

                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-700">
                        <svg class="fill-current w-4 h-4 text-gray-600 dark:text-gray-300"
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path
                                d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM13 12H17V14H11V7H13V12Z">
                            </path>
                        </svg>
                    </div>
                </div>


                <!-- WARNA BADGE KATEGORI -->
                @php
                    $badge = [
                        'Destana' => 'bg-blue-50 text-blue-600 dark:bg-blue-500/20 dark:text-blue-300',
                        'Pestana' => 'bg-green-50 text-green-600 dark:bg-green-500/20 dark:text-green-300',
                        'SPAB' => 'bg-purple-50 text-purple-600 dark:bg-purple-500/20 dark:text-purple-300',
                        'Kencana' => 'bg-orange-50 text-orange-600 dark:bg-orange-500/20 dark:text-orange-300',
                    ];
                @endphp


                <!-- CEK DATA TERBARU -->
                @if ($dataTerbaru->isEmpty())

                    <div class="flex h-48 items-center justify-center">
                        <p class="text-gray-500 dark:text-gray-400">
                            Belum ada data prabencana.
                        </p>
                    </div>

                @else

                    <!-- TABEL DATA -->
                    <div class="overflow-x-auto">

                        <table class="w-full text-left text-sm">

                            <thead>
                                <tr class="border-b border-gray-200 text-gray-500 dark:border-gray-700 dark:text-gray-400">
                                    <th class="py-3 px-2">No.</th>
                                    <th class="py-3 px-2">Kategori</th>
                                    <th class="py-3 px-2">Nama Data</th>
                                    <th class="py-3 px-2">Keterangan</th>
                                    <th class="py-3 px-2">Wilayah</th>
                                    <th class="py-3 px-2">Kontak</th>
                                    <th class="py-3 px-2">Status</th>
                                    <th class="py-3 px-2">Tanggal Input</th>
                                </tr>
                            </thead>


                            <tbody>

                                @foreach ($dataTerbaru as $i => $row)

                                    <tr class="border-b border-gray-100 last:border-0 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-700/40">

                                        <!-- Nomor -->
                                        <td class="py-3 px-2 text-gray-600 dark:text-gray-300">
                                            {{ $i + 1 }}
                                        </td>

                                        <!-- Kategori -->
                                        <td class="py-3 px-2">
                                            <a href="{{ $row->url }}"
                                                class="rounded-full px-3 py-1 text-xs font-semibold whitespace-nowrap {{ $badge[$row->pilar] ?? 'bg-gray-100 text-gray-600' }}">
                                                {{ $row->pilar }}
                                            </a>
                                        </td>

                                        <!-- Nama Data -->
                                        <td class="py-3 px-2">
                                            <div class="font-semibold text-gray-900 dark:text-white">
                                                {{ $row->nama }}
                                            </div>
                                        </td>

                                        <!-- Keterangan -->
                                        <td class="py-3 px-2 text-xs text-gray-500 dark:text-gray-400">
                                            {{ $row->keterangan ?: '-' }}
                                        </td>

                                        <!-- Wilayah -->
                                        <td class="py-3 px-2 text-gray-700 dark:text-gray-300">
                                            {{ $row->lokasi ?? '-' }}
                                        </td>

                                        <!-- Kontak -->
                                        <td class="py-3 px-2 text-gray-700 dark:text-gray-300 whitespace-nowrap">
                                            {{ $row->kontak ?? '-' }}
                                        </td>

                                        <!-- Status -->
                                        <td class="py-3 px-2">

                                            @if ($row->status === '-')

                                                <span class="text-gray-400">-</span>

                                            @else

                                                <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700 dark:bg-gray-700 dark:text-gray-200 whitespace-nowrap">
                                                    {{ $row->status }}
                                                </span>

                                            @endif

                                        </td>

                                        <!-- Tanggal Input -->
                                        <td class="py-3 px-2 text-gray-700 dark:text-gray-300 whitespace-nowrap">
                                            {{ $row->tanggal?->format('d-m-Y H:i') ?? '-' }}
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @endif

            </div>

        </div>


        <!-- KOLOM KANAN: INFORMASI KESIAPSIAGAAN -->
        <div class="col-span-12 xl:col-span-4">

            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800 transition-colors duration-200">

                <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-1">
                    Informasi Kesiapsiagaan
                </h4>

                <span class="text-sm text-gray-500 dark:text-gray-400 block mb-6">
                    Ringkasan detail data Prabencana
                </span>


                <div class="flex flex-col gap-6">


                    <!-- ITEM 1: DESTANA -->
                    <div class="flex items-center gap-4">

                        <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-[#fff3ec] text-[#c25828] dark:bg-[#c25828]/20 dark:text-[#ffb38e]">

                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                </path>
                            </svg>

                        </div>

                        <div>
                            <span class="block text-sm font-medium text-gray-500 dark:text-gray-400">
                                Total Destana Mandiri
                            </span>

                            <span class="block text-gray-900 dark:text-white font-bold">
                                {{ $destanaMandiri ?? 0 }} Desa
                            </span>
                        </div>

                    </div>


                    <!-- ITEM 2: PESTANA -->
                    <div class="flex items-center gap-4">

                        <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-[#fff8e1] text-[#d4a017] dark:bg-[#d4a017]/20 dark:text-[#fde047]">

                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                </path>
                            </svg>

                        </div>

                        <div>
                            <span class="block text-sm font-medium text-gray-500 dark:text-gray-400">
                                Pesantren Tahap Drill
                            </span>

                            <span class="block text-gray-900 dark:text-white font-bold">
                                {{ $tahapDrill ?? 0 }} Pondok
                            </span>
                        </div>

                    </div>


                    <!-- ITEM 3: SPAB -->
                    <div class="flex items-center gap-4">

                        <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-[#f1f5f9] text-[#64748b] dark:bg-[#64748b]/30 dark:text-[#cbd5e1]">

                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 14l9-5-9-5-9 5 9 5z">
                                </path>

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222">
                                </path>
                            </svg>

                        </div>

                        <div>
                            <span class="block text-sm font-medium text-gray-500 dark:text-gray-400">
                                SPAB SD/MI | SMP/SMA
                            </span>

                            <span class="block text-gray-900 dark:text-white font-bold">
                                {{ $spabSd ?? 0 }} Sekolah | {{ $spabSmp ?? 0 }} Sekolah
                            </span>
                        </div>

                    </div>


                    <!-- ITEM 4: KENCANA -->
                    <div class="flex items-center gap-4">

                        <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-[#f1f5f9] text-[#475569] dark:bg-[#475569]/30 dark:text-[#cbd5e1]">

                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                </path>
                            </svg>

                        </div>

                        <div>
                            <span class="block text-sm font-medium text-gray-500 dark:text-gray-400">
                                Posko Siaga Kencana
                            </span>

                            <span class="block text-gray-900 dark:text-white font-bold">
                                {{ $poskoSiaga ?? 0 }} Titik
                            </span>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
<!-- AKHIR BUNGKUS UTAMA -->

@endsection
