@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Data Kejadian" />
    
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-800 dark:text-white/90">
                    Data Kejadian
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Pencatatan dan pemantauan kejadian bencana.
                </p>
            </div>
            <a href="{{ route('incident_reports.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 4.16669V15.8334M4.16667 10H15.8333" stroke="currentColor" stroke-width="1.5"
                        stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Tambah Kejadian
            </a>
        </div>

        <!-- Banner Card Pusdalops (Sesuai Referensi Warna Biru & Ukuran Full) -->
        <div class="relative w-full overflow-hidden rounded-2xl bg-[#3056D3] p-8 shadow-sm">
            <!-- Ornamen Latar Belakang (Lingkaran di Kanan) -->
            <div class="absolute -right-16 -top-24 h-96 w-96 rounded-full bg-white opacity-10"></div>
            <div class="absolute -bottom-24 right-24 h-80 w-80 rounded-full bg-white opacity-10"></div>

            <div class="relative z-0">
                <!-- Badge Status (Meniru layout "SISTEM INFORMASI" -> "BPBD Kabupaten Jember") -->
                <div class="mb-4 flex items-center gap-3">
                    <span class="inline-flex items-center rounded-full bg-white/20 px-3 py-1 text-xs font-semibold text-white backdrop-blur-sm">
                        <span class="mr-4 h-2 w-2 rounded-full bg-green-400"></span>
                        AKTIF 24 JAM
                    </span>
                    <span class="text-sm font-medium text-white/90">BPBD Kabupaten Jember</span>
                </div>

                <!-- Judul & Deskripsi -->
                <h2 class="ps-3 text-5xl font-bold text-white sm:text-4xl">Pusdalop PB Jember</h2>
                <p class="ps-3.5 max-w-12xl text-sm leading-relaxed text-white/90 md:text-base">
                    Pusat komando komunikasi, pemantauan wilayah tanggap darurat bencana 24/7 di Kabupaten Jember.
                </p>

                <!-- Informasi Tim Reaksi (Disesuaikan agar elegan di dalam banner biru) -->
            </div>
        </div>

        <!-- Tabel Daftar Kejadian -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex flex-col gap-4 border-b border-gray-200 px-5 py-5 sm:flex-row sm:items-center sm:justify-between dark:border-gray-800">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                        Daftar Kejadian
                    </h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Data kejadian bencana yang telah dicatat.
                    </p>
                </div>
                <form method="GET" action="{{ route('incident_reports.index') }}" class="w-full sm:w-auto">
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kejadian..."
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-none focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 sm:w-64" />
                    </div>
                </form>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px]">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-800">
                            <th class="px-5 py-4 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">No</th>
                            <th class="px-5 py-4 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">Tanggal</th>
                            <th class="px-5 py-4 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">Jenis Kejadian</th>
                            <th class="px-5 py-4 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">Lokasi</th>
                            <th class="px-5 py-4 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">Status</th>
                            <th class="px-5 py-4 text-center text-xs font-medium uppercase text-gray-500 dark:text-gray-400">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @forelse ($data as $item)
                            <tr class="hover:bg-gray-50 dark:hover:bg-white/[0.02]">
                                <td class="px-5 py-4 text-sm text-gray-700 dark:text-gray-300">
                                    {{ $data->firstItem() + $loop->index }}
                                </td>
                                <td class="px-5 py-4 text-sm text-gray-700 dark:text-gray-300">
                                    {{ \Carbon\Carbon::parse($item->date)->format('d/m/Y') }}
                                </td>
                                <td class="px-5 py-4">
                                    <div class="text-sm font-medium text-gray-800 dark:text-white/90">
                                        {{ $item->incident->name ?? '-' }}
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $item->event->name ?? '-' }}
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="text-sm text-gray-800 dark:text-white/90">
                                        {{ $item->village->name ?? '-' }},
                                        {{ $item->subdistrict->name ?? '-' }}
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $item->hamlet ?? '-' }}
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    @php
                                        $status = strtolower($item->status->name ?? '');
                                    @endphp
                                    @if ($status === 'selesai')
                                        <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700 dark:bg-green-500/10 dark:text-green-400">
                                            {{ $item->status->name }}
                                        </span>
                                    @elseif ($status === 'proses')
                                        <span class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-700 dark:bg-yellow-500/10 dark:text-yellow-400">
                                            {{ $item->status->name }}
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700 dark:bg-gray-500/10 dark:text-gray-400">
                                            {{ $item->status->name ?? '-' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('incident_reports.show', $item->id) }}"
                                            class="rounded-lg border border-gray-300 px-3 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/[0.03]">
                                            Detail
                                        </a>
                                        <a href="{{ route('incident_reports.edit', $item->id) }}"
                                            class="rounded-lg border border-blue-300 px-3 py-2 text-xs font-medium text-blue-600 hover:bg-blue-50">
                                            Edit
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-800">
                                            <svg class="h-7 w-7 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h7l5 5v11a2 2 0 01-2 2z" />
                                            </svg>
                                        </div>
                                        <p class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                            Belum ada data kejadian
                                        </p>
                                        <p class="mt-1 text-sm text-gray-400">
                                            Data kejadian yang telah dicatat akan muncul di sini.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                @if ($data->hasPages())
                    <div class="border-t border-gray-200 px-5 py-4 dark:border-gray-800">
                        {{ $data->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection