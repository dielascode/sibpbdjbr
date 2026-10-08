@extends('layouts.app') {{-- Sesuaikan dengan nama file master layout TailAdmin Anda --}}

@section('content')
<div class="p-4 md:p-6 2xl:p-10">
    
    <!-- Title -->
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-title-md2 font-bold text-black dark:text-white uppercase">
            Prabencana
        </h2>
    </div>

    <!-- Banner Informasi Alert -->
    <div class="flex items-center justify-between bg-[#d95c27] rounded-xl p-5 mb-8 shadow-sm text-white">
        <div class="flex items-start gap-4">
            <div class="mt-1">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <h3 class="font-bold text-lg flex items-center gap-2">
                    Informasi <span class="bg-white/20 text-xs py-0.5 px-2 rounded font-semibold tracking-wider">PORTAL WEB RESMI</span>
                </h3>
                <p class="text-sm text-white/90 mt-1">Data master wilayah, indikator ketahanan, dan kelembagaan binaan tetap dikelola serta disinkronisasi melalui sistem komputasi PUSDALOPS BPBD Kab. Jember.</p>
            </div>
        </div>
        <div class="hidden md:flex items-center gap-2 bg-white/20 py-1.5 px-3 rounded-full text-xs font-semibold">
            <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span> Otomatisasi Server: Aktif
        </div>
    </div>

    <!-- 3 Card Statistik Utama -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Card 1 -->
        <div class="bg-white dark:bg-boxdark border border-stroke dark:border-strokedark rounded-xl p-6 shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <h2 class="text-4xl font-bold text-black dark:text-white">{{ $stats['unit_terbina']['total'] }}</h2>
                <div class="bg-blue-50 p-2 rounded-lg text-blue-500">
                   <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
            </div>
            <p class="font-bold text-sm text-slate-500 uppercase mb-3">Unit Terbina</p>
            <div class="flex justify-between items-center text-xs bg-slate-50 p-2 rounded-lg dark:bg-meta-4">
                <span class="text-slate-500">Target capaian 2026: {{ $stats['unit_terbina']['target'] }}</span>
                <span class="font-bold text-blue-600">{{ $stats['unit_terbina']['persentase'] }}</span>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white dark:bg-boxdark border border-stroke dark:border-strokedark rounded-xl p-6 shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <h2 class="text-4xl font-bold text-[#d95c27]">{{ $stats['perlu_pembaruan']['total'] }}</h2>
                <div class="bg-orange-50 p-2 rounded-lg text-orange-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                </div>
            </div>
            <p class="font-bold text-sm text-slate-500 uppercase mb-3">Perlu Pembaruan</p>
            <div class="flex justify-between items-center text-xs bg-orange-50/50 p-2 rounded-lg text-orange-600 dark:bg-meta-4">
                <span>{{ $stats['perlu_pembaruan']['keterangan'] }}</span>
                <span class="font-bold bg-orange-100 px-2 py-1 rounded">Tinjau Sekarang</span>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white dark:bg-boxdark border border-stroke dark:border-strokedark rounded-xl p-6 shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <h2 class="text-4xl font-bold text-black dark:text-white">{{ $stats['kegiatan']['total'] }}</h2>
                <div class="bg-indigo-50 p-2 rounded-lg text-indigo-500">
                   <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
            </div>
            <p class="font-bold text-sm text-slate-500 uppercase mb-3">Kegiatan 2026</p>
            <div class="flex justify-between items-center text-xs bg-slate-50 p-2 rounded-lg dark:bg-meta-4">
                <span class="text-slate-500">{{ $stats['kegiatan']['keterangan'] }}</span>
            </div>
        </div>
    </div>

    <!-- Section Program Prabencana -->
    <div class="mb-8">
        <div class="flex justify-between items-end mb-4">
            <div>
                <h3 class="text-xl font-bold text-black dark:text-white">Program Prabencana</h3>
                <p class="text-sm text-slate-500">Kerangka penguatan ketangguhan multisektor berbasis kemandirian komunitas</p>
            </div>
            <a href="#" class="text-sm font-semibold text-[#d95c27] hover:underline">Lihat semua (4 Program) &rarr;</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($programs as $program)
            <div class="bg-white dark:bg-boxdark border border-stroke dark:border-strokedark rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start mb-5">
                    <div class="bg-blue-50 text-blue-600 p-3 rounded-xl">
                        <!-- Placeholder Icon, bisa diganti pakai Phosphor / FontAwesome / Heroicons -->
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
                    </div>
                    <span class="bg-blue-50 text-blue-600 text-xs font-semibold px-3 py-1.5 rounded-full">{{ $program['target'] }}</span>
                </div>
                <h4 class="text-lg font-bold text-black dark:text-white">{{ $program['singkatan'] }}</h4>
                <p class="text-xs font-semibold text-slate-500 mb-3">{{ $program['kepanjangan'] }}</p>
                <p class="text-sm text-slate-600 dark:text-slate-400 line-clamp-3">{{ $program['deskripsi'] }}</p>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Section Agenda Terdekat -->
    <div>
        <div class="flex items-center gap-4 mb-4">
            <h3 class="text-xl font-bold text-black dark:text-white">Agenda terdekat</h3>
            <div class="bg-slate-100 rounded-lg p-1 flex text-xs font-semibold">
                <button class="px-3 py-1 bg-white shadow-sm rounded text-black">Semua</button>
                <button class="px-3 py-1 text-slate-500">Simulasi</button>
            </div>
        </div>
        <p class="text-sm text-slate-500 mb-4">Rangkaian gladi lapang, asistensi, dan pengesahan SK Desa/Sekolah</p>

        <div class="flex flex-col gap-4">
            @foreach($agendas as $agenda)
            <div class="bg-white dark:bg-boxdark border border-stroke dark:border-strokedark rounded-xl p-5 shadow-sm flex items-center justify-between hover:border-blue-400 transition-colors cursor-pointer">
                <div class="flex items-start gap-5">
                    <!-- Ikon Kiri -->
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-100 text-slate-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    
                    <!-- Konten Agenda -->
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <h4 class="text-base font-bold text-black dark:text-white">{{ $agenda['judul'] }}</h4>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded {{ $agenda['is_simulasi'] ? 'bg-orange-100 text-orange-600' : 'bg-blue-100 text-blue-600' }}">{{ $agenda['waktu_hari'] }}</span>
                        </div>
                        
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-slate-500 mt-2">
                            <div class="flex flex-col">
                                <span class="font-semibold text-black dark:text-white">{{ $agenda['tanggal'] }}</span>
                                <span>{{ $agenda['jam'] }}</span>
                            </div>
                            <div class="w-px h-6 bg-slate-200"></div>
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                {{ $agenda['lokasi'] }}
                            </div>
                        </div>

                        <div class="flex items-center gap-4 text-xs mt-3 text-slate-500">
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                {{ $agenda['peserta'] }}
                            </div>
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                {{ $agenda['fasilitator'] }}
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Panah Kanan -->
                <div class="bg-blue-50 text-blue-500 p-2 rounded-full hidden sm:block">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>
@endsection