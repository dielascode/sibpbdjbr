@extends('layouts.app')

@section('content')

<div class="mb-6 overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">

    <div class="relative overflow-hidden bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-700 px-6 py-7 sm:px-8">

        <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-16 right-20 h-48 w-48 rounded-full bg-white/5"></div>

        <div class="relative">
            <div class="mb-2 flex items-center gap-2">
                <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-medium text-white backdrop-blur-sm">
                    SISTEM INFORMASI
                </span>

                <span class="text-xs text-blue-100">
                    BPBD Kabupaten Jember
                </span>
            </div>

            <h1 class="text-2xl font-bold text-white sm:text-3xl">
                Dashboard SI-BPBD
            </h1>

            <p class="mt-2 max-w-2xl text-sm leading-6 text-blue-100">
                Pusat informasi dan pemantauan data kebencanaan,
                laporan kejadian, serta pengelolaan logistik BPBD Kabupaten Jember.
            </p>
        </div>

    </div>

</div>


<div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

    <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-5 transition-all duration-200 hover:-translate-y-1 hover:shadow-lg dark:border-gray-800 dark:bg-white/[0.03]">

        <div class="flex items-start justify-between">

            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                    Total Kejadian
                </p>

                <h3 class="mt-2 text-3xl font-bold text-gray-800 dark:text-white">
                    {{ $totalKejadian }}
                </h3>

                <p class="mt-2 text-xs text-gray-500">
                    Data kejadian bencana
                </p>
            </div>

            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-red-600 dark:bg-red-500/10 dark:text-red-400">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M12 9v3.75m0 3.75h.008M10.29 3.86l-8.03 14A2 2 0 004 21h16a2 2 0 001.74-3.01l-8.03-14a2 2 0 00-3.42 0z" />
                </svg>
            </div>

        </div>

        <div class="absolute -bottom-8 -right-8 h-24 w-24 rounded-full bg-red-500/5 transition-all group-hover:scale-150"></div>

    </div>


    <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-5 transition-all duration-200 hover:-translate-y-1 hover:shadow-lg dark:border-gray-800 dark:bg-white/[0.03]">

        <div class="flex items-start justify-between">

            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                    Laporan Masuk
                </p>

                <h3 class="mt-2 text-3xl font-bold text-gray-800 dark:text-white">
                    {{ $laporanMasuk }}
                </h3>

                <p class="mt-2 text-xs text-gray-500">
                    Laporan yang tercatat
                </p>
            </div>

            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M8 10h8M8 14h5m-8 6h10a3 3 0 003-3V7a3 3 0 00-3-3H7a3 3 0 00-3 3v10a3 3 0 003 3z" />
                </svg>
            </div>

        </div>

        <div class="absolute -bottom-8 -right-8 h-24 w-24 rounded-full bg-blue-500/5 transition-all group-hover:scale-150"></div>

    </div>


    <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-5 transition-all duration-200 hover:-translate-y-1 hover:shadow-lg dark:border-gray-800 dark:bg-white/[0.03]">

        <div class="flex items-start justify-between">

            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                    Stok Logistik
                </p>

                <h3 class="mt-2 text-3xl font-bold text-gray-800 dark:text-white">
                    {{ number_format($totalLogistik) }}
                </h3>

                <p class="mt-2 text-xs text-gray-500">
                    Total stok tersedia
                </p>
            </div>

            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M20 7l-8-4-8 4m16 0v10l-8 4-8-4V7m16 0l-8 4m0 10V11m0 0L4 7" />
                </svg>
            </div>

        </div>

        <div class="absolute -bottom-8 -right-8 h-24 w-24 rounded-full bg-emerald-500/5 transition-all group-hover:scale-150"></div>

    </div>


    <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-5 transition-all duration-200 hover:-translate-y-1 hover:shadow-lg dark:border-gray-800 dark:bg-white/[0.03]">

        <div class="flex items-start justify-between">

            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                    Desa Tangguh
                </p>

                <h3 class="mt-2 text-3xl font-bold text-gray-800 dark:text-white">
                    {{ $totalDestana }}
                </h3>

                <p class="mt-2 text-xs text-gray-500">
                    Data Destana terdaftar
                </p>
            </div>

            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M3 21h18M5 21V9l7-4 7 4v12M9 21v-6h6v6M9 10h.01M12 10h.01M15 10h.01" />
                </svg>
            </div>

        </div>

        <div class="absolute -bottom-8 -right-8 h-24 w-24 rounded-full bg-amber-500/5 transition-all group-hover:scale-150"></div>

    </div>

</div>


<div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

    <div class="xl:col-span-2 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">

        <div class="flex items-center justify-between border-b border-gray-100 px-6 py-5 dark:border-gray-800">

            <div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                    Kejadian Terbaru
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Lima kejadian terakhir yang tercatat
                </p>
            </div>

            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

        </div>


        <div class="divide-y divide-gray-100 dark:divide-gray-800">

            @forelse ($kejadianTerbaru as $kejadian)

                <div class="flex items-center gap-4 px-6 py-4 transition-colors hover:bg-gray-50 dark:hover:bg-white/[0.02]">

                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-50 text-red-600 dark:bg-red-500/10 dark:text-red-400">

                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 9v3m0 3h.01M10.29 3.86l-7.03 12.2A2 2 0 005 19h14a2 2 0 001.74-2.94l-7.03-12.2a2 2 0 00-3.42 0z" />
                        </svg>

                    </div>


                    <div class="min-w-0 flex-1">

                        <p class="truncate font-semibold text-gray-800 dark:text-white">
                            {{ $kejadian->incident->name ?? '-' }}
                        </p>

                        <p class="mt-1 text-sm text-gray-500">
                            Kecamatan {{ $kejadian->subdistrict->name ?? '-' }}
                        </p>

                    </div>


                    <div class="shrink-0 text-right">

                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                            {{ $kejadian->created_at?->format('d M Y') }}
                        </span>

                    </div>

                </div>

            @empty

                <div class="px-6 py-12 text-center">

                    <p class="text-sm text-gray-500">
                        Belum ada data kejadian.
                    </p>

                </div>

            @endforelse

        </div>

    </div>


    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">

        <div class="border-b border-gray-100 px-6 py-5 dark:border-gray-800">

            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                Informasi SI-BPBD
            </h3>

            <p class="mt-1 text-sm text-gray-500">
                Ringkasan data sistem
            </p>

        </div>


        <div class="p-6">

            <div class="space-y-5">

                <div class="flex items-center gap-4">

                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-red-50 text-red-600 dark:bg-red-500/10 dark:text-red-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 9v3m0 3h.01M10.29 3.86l-7.03 12.2A2 2 0 005 19h14a2 2 0 001.74-2.94l-7.03-12.2a2 2 0 00-3.42 0z" />
                        </svg>
                    </div>

                    <div class="flex-1">
                        <p class="text-sm text-gray-500">
                            Data Kejadian
                        </p>

                        <p class="font-semibold text-gray-800 dark:text-white">
                            {{ $totalKejadian }} Data
                        </p>
                    </div>

                </div>


                <div class="flex items-center gap-4">

                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M8 10h8M8 14h5m-8 6h10a3 3 0 003-3V7a3 3 0 00-3-3H7a3 3 0 00-3 3v10a3 3 0 003 3z" />
                        </svg>
                    </div>

                    <div class="flex-1">
                        <p class="text-sm text-gray-500">
                            Laporan
                        </p>

                        <p class="font-semibold text-gray-800 dark:text-white">
                            {{ $laporanMasuk }} Laporan
                        </p>
                    </div>

                </div>


                <div class="flex items-center gap-4">

                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M20 7l-8-4-8 4m16 0v10l-8 4-8-4V7m16 0l-8 4m0 10V11m0 0L4 7" />
                        </svg>
                    </div>

                    <div class="flex-1">
                        <p class="text-sm text-gray-500">
                            Stok Logistik
                        </p>

                        <p class="font-semibold text-gray-800 dark:text-white">
                            {{ number_format($totalLogistik) }} Unit
                        </p>
                    </div>

                </div>


                <div class="flex items-center gap-4">

                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M3 21h18M5 21V9l7-4 7 4v12M9 21v-6h6v6M9 10h.01M12 10h.01M15 10h.01" />
                        </svg>
                    </div>

                    <div class="flex-1">
                        <p class="text-sm text-gray-500">
                            Desa Tangguh
                        </p>

                        <p class="font-semibold text-gray-800 dark:text-white">
                            {{ $totalDestana }} Desa
                        </p>
                    </div>

                </div>

            </div>


            <div class="mt-7 rounded-xl bg-gray-50 p-4 dark:bg-white/[0.03]">

                <div class="flex items-center gap-3">

                    <span class="relative flex h-3 w-3">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex h-3 w-3 rounded-full bg-emerald-500"></span>
                    </span>

                    <div>
                        <p class="text-sm font-medium text-gray-800 dark:text-white">
                            Sistem Aktif
                        </p>

                        <p class="text-xs text-gray-500">
                            SI-BPBD berjalan dengan normal
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


@endsection
