@extends('layouts.app')

@section('content')
<!-- BUNGKUS UTAMA -->
<div class="p-4 md:p-6 2xl:p-10 bg-gray-50 dark:bg-gray-900 min-h-screen">
    
    <!-- HEADER HERO SECTION -->
    <div class="rounded-xl p-8 mb-8 relative overflow-hidden" style="background: linear-gradient(to bottom right, #0e6296, #09669c);">
        <!-- Badge -->
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border text-sm font-medium text-white mb-6" style="background-color: rgba(255,255,255,0.15); border-color: rgba(255,255,255,0.2);">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            SISTEM KETAHANAN PRABENCANA TERPADU
        </div>

        <!-- Title -->
        <h1 class="font-extrabold text-white leading-tight mb-4" style="font-size: 2.25rem;">
            Pusat Data Kesiapsiagaan & Mitigasi Bencana Kabupaten Jember
        </h1>
        
        <!-- Subtitle -->
        <p class="mb-8 max-w-2xl text-lg text-white" style="opacity: 0.9;">
            Pantau kesiapsiagaan bencana BPBD Kabupaten Jember mulai dari daerah tangguh bencana yang adaptif, terstandarisasi, dan terpadu. Berprinsip Tanggap, Tangkas, Tangguh.
        </p>

        <!-- Filter Buttons -->
        <div class="flex flex-wrap gap-3">
            <button class="px-5 py-2.5 bg-white rounded-lg font-bold text-sm shadow-sm" style="color: #c95a1e;">Semua Pilar (4)</button>
            <button class="px-5 py-2.5 text-white rounded-lg font-medium text-sm border transition" style="background-color: rgba(0,0,0,0.15); border-color: rgba(255,255,255,0.2);">DESTANA (Desa)</button>
            <button class="px-5 py-2.5 text-white rounded-lg font-medium text-sm border transition" style="background-color: rgba(0,0,0,0.15); border-color: rgba(255,255,255,0.2);">PESTANA (Pesantren)</button>
            <button class="px-5 py-2.5 text-white rounded-lg font-medium text-sm border transition" style="background-color: rgba(0,0,0,0.15); border-color: rgba(255,255,255,0.2);">SPAB (Sekolah)</button>
        </div>
    </div>

    <!-- 4 PILAR CARDS (GRID UTAMA) -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-10">
        
        <!-- CARD 1: DESTANA -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden relative flex flex-col">
            <div class="absolute left-0 top-0 bottom-0 w-2" style="background-color: #c25828;"></div>
            <div class="p-6 pl-8 flex-1 flex flex-col">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background-color: #fff3ec; color: #c25828;">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 font-bold uppercase tracking-wider mb-0.5">Pilar 01</p>
                        <h3 class="text-lg font-extrabold text-gray-900 dark:text-white leading-none">DESTANA</h3>
                    </div>
                </div>
                
                <div class="flex items-end gap-3 mb-5">
                    <span class="font-extrabold leading-none" style="font-size: 3.5rem; color: #c25828;">{{ $totalDestana ?? 1 }}</span>
                    <span class="text-sm font-semibold text-gray-600 dark:text-gray-300 mb-2">Desa /<br>Kelurahan</span>
                </div>

                <div class="flex gap-2 mb-6">
                    <div class="bg-gray-100 dark:bg-gray-700 px-2 py-1.5 rounded text-xs font-medium text-gray-600 dark:text-gray-300 w-full text-center border border-gray-200 dark:border-gray-600">
                        <span class="font-bold text-gray-900 dark:text-white mr-1">{{ $destanaMandiri ?? '-' }}</span>Mandiri
                    </div>
                    <div class="bg-gray-100 dark:bg-gray-700 px-2 py-1.5 rounded text-xs font-medium text-gray-600 dark:text-gray-300 w-full text-center border border-gray-200 dark:border-gray-600">
                        <span class="font-bold text-gray-900 dark:text-white mr-1">{{ $destanaMadya ?? '-' }}</span>Madya
                    </div>
                </div>

                <p class="text-sm text-gray-600 dark:text-gray-400 mb-6 flex-1">Program peningkatan kapasitas dan kemandirian masyarakat desa dalam menghadapi bencana.</p>

                <div class="grid grid-cols-2 gap-3 bg-gray-50 dark:bg-gray-700 rounded-lg p-3 border border-gray-200 dark:border-gray-600 mt-auto">
                    <div>
                        <div class="flex items-center gap-1.5 mb-1 text-gray-600 dark:text-gray-400">
                            <p class="text-[10px] font-bold uppercase">Relawan<br>Tanggap</p>
                        </div>
                        <p class="font-bold text-gray-900 dark:text-white text-base">0</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Personel</p>
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5 mb-1 text-gray-600 dark:text-gray-400">
                            <p class="text-[10px] font-bold uppercase">Warga<br>Terlatih</p>
                        </div>
                        <p class="font-bold text-gray-900 dark:text-white text-base">0</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Warga</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- CARD 2: PESTANA -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden relative flex flex-col">
            <div class="absolute left-0 top-0 bottom-0 w-2" style="background-color: #d4a017;"></div>
            <div class="p-6 pl-8 flex-1 flex flex-col">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background-color: #fff8e1; color: #d4a017;">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 font-bold uppercase tracking-wider mb-0.5">Pilar 02</p>
                        <h3 class="text-lg font-extrabold text-gray-900 dark:text-white leading-none">PESTANA</h3>
                    </div>
                </div>
                
                <div class="flex items-end gap-3 mb-5">
                    <span class="font-extrabold leading-none" style="font-size: 3.5rem; color: #d4a017;">{{ $totalPestana ?? 1 }}</span>
                    <span class="text-sm font-semibold text-gray-600 dark:text-gray-300 mb-2">Pondok<br>Pesantren</span>
                </div>

                <div class="flex gap-2 mb-6">
                    <div class="bg-gray-100 dark:bg-gray-700 px-2 py-1.5 rounded text-xs font-medium text-gray-600 dark:text-gray-300 w-full text-center border border-gray-200 dark:border-gray-600">
                        <span class="font-bold text-gray-900 dark:text-white mr-1">{{ $santriSiaga ?? '-' }}</span>Santri Siaga
                    </div>
                    <div class="bg-gray-100 dark:bg-gray-700 px-2 py-1.5 rounded text-xs font-medium text-gray-600 dark:text-gray-300 w-full text-center border border-gray-200 dark:border-gray-600">
                        <span class="font-bold text-gray-900 dark:text-white mr-1">{{ $tahapDrill ?? '-' }}</span>Tahap Drill
                    </div>
                </div>

                <p class="text-sm text-gray-600 dark:text-gray-400 mb-6 flex-1">Kesiapsiagaan lingkungan pesantren melalui kurikulum kebencanaan dan pembentukan santri siaga.</p>

                <div class="grid grid-cols-2 gap-3 bg-gray-50 dark:bg-gray-700 rounded-lg p-3 border border-gray-200 dark:border-gray-600 mt-auto">
                    <div>
                        <div class="flex items-center gap-1.5 mb-1 text-gray-600 dark:text-gray-400">
                            <p class="text-[10px] font-bold uppercase">Santri &<br>Ustadz</p>
                        </div>
                        <p class="font-bold text-gray-900 dark:text-white text-base">0</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Orang</p>
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5 mb-1 text-gray-600 dark:text-gray-400">
                            <p class="text-[10px] font-bold uppercase">Fasilitator<br>Ponpes</p>
                        </div>
                        <p class="font-bold text-gray-900 dark:text-white text-base">0</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Orang</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- CARD 3: SPAB -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden relative flex flex-col">
            <div class="absolute left-0 top-0 bottom-0 w-2" style="background-color: #64748b;"></div>
            <div class="p-6 pl-8 flex-1 flex flex-col">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background-color: #f1f5f9; color: #64748b;">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 font-bold uppercase tracking-wider mb-0.5">Pilar 03</p>
                        <h3 class="text-lg font-extrabold text-gray-900 dark:text-white leading-none">SPAB</h3>
                    </div>
                </div>
                
                <div class="flex items-end gap-3 mb-5">
                    <span class="font-extrabold leading-none" style="font-size: 3.5rem; color: #64748b;">{{ $totalSpab ?? 1 }}</span>
                    <span class="text-sm font-semibold text-gray-600 dark:text-gray-300 mb-2">Sekolah /<br>Madrasah</span>
                </div>

                <div class="flex gap-2 mb-6">
                    <div class="bg-gray-100 dark:bg-gray-700 px-2 py-1.5 rounded text-xs font-medium text-gray-600 dark:text-gray-300 w-full text-center border border-gray-200 dark:border-gray-600">
                        SD/MI: <span class="font-bold text-gray-900 dark:text-white">{{ $spabSd ?? '-' }}</span>
                    </div>
                    <div class="bg-gray-100 dark:bg-gray-700 px-2 py-1.5 rounded text-xs font-medium text-gray-600 dark:text-gray-300 w-full text-center border border-gray-200 dark:border-gray-600">
                        SMP/SMA: <span class="font-bold text-gray-900 dark:text-white">{{ $spabSmp ?? '-' }}</span>
                    </div>
                </div>

                <p class="text-sm text-gray-600 dark:text-gray-400 mb-6 flex-1">Pemberdayaan sekolah ramah anak dan tanggap bencana, melindungi hak pendidikan.</p>

                <div class="grid grid-cols-2 gap-3 bg-gray-50 dark:bg-gray-700 rounded-lg p-3 border border-gray-200 dark:border-gray-600 mt-auto">
                    <div>
                        <div class="flex items-center gap-1.5 mb-1 text-gray-600 dark:text-gray-400">
                            <p class="text-[10px] font-bold uppercase">Guru<br>Terlatih</p>
                        </div>
                        <p class="font-bold text-gray-900 dark:text-white text-base">0</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Pengajar</p>
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5 mb-1 text-gray-600 dark:text-gray-400">
                            <p class="text-[10px] font-bold uppercase">Siswa<br>Terlibat</p>
                        </div>
                        <p class="font-bold text-gray-900 dark:text-white text-base">0</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Siswa</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- CARD 4: KENCANA -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden relative flex flex-col">
            <div class="absolute left-0 top-0 bottom-0 w-2" style="background-color: #475569;"></div>
            <div class="p-6 pl-8 flex-1 flex flex-col">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background-color: #f1f5f9; color: #475569;">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 font-bold uppercase tracking-wider mb-0.5">Pilar 04</p>
                        <h3 class="text-lg font-extrabold text-gray-900 dark:text-white leading-none">KENCANA</h3>
                    </div>
                </div>
                
                <div class="flex items-end gap-3 mb-5">
                    <span class="font-extrabold leading-none" style="font-size: 3.5rem; color: #475569;">{{ $totalKencana ?? 1 }}</span>
                    <span class="text-sm font-semibold text-gray-600 dark:text-gray-300 mb-2">Kecamatan<br>Aktif</span>
                </div>

                <div class="flex gap-2 mb-6">
                    <div class="bg-gray-100 dark:bg-gray-700 px-2 py-1.5 rounded text-xs font-medium text-gray-600 dark:text-gray-300 w-full text-center border border-gray-200 dark:border-gray-600">
                        <span class="font-bold text-gray-900 dark:text-white mr-1">{{ $poskoSiaga ?? '-' }}</span>Posko Siaga
                    </div>
                    <div class="bg-gray-100 dark:bg-gray-700 px-2 py-1.5 rounded text-xs font-medium text-gray-600 dark:text-gray-300 w-full text-center border border-gray-200 dark:border-gray-600">
                        SK Muspika Valid
                    </div>
                </div>

                <p class="text-sm text-gray-600 dark:text-gray-400 mb-6 flex-1">Koordinasi lintas sektor tingkat muspika, sinkronisasi kebijakan dan sumber daya mitigasi.</p>

                <div class="grid grid-cols-2 gap-3 bg-gray-50 dark:bg-gray-700 rounded-lg p-3 border border-gray-200 dark:border-gray-600 mt-auto">
                    <div>
                        <div class="flex items-center gap-1.5 mb-1 text-gray-600 dark:text-gray-400">
                            <p class="text-[10px] font-bold uppercase">Posko<br>Siaga</p>
                        </div>
                        <p class="font-bold text-gray-900 dark:text-white text-base">0</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Titik</p>
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5 mb-1 text-gray-600 dark:text-gray-400">
                            <p class="text-[10px] font-bold uppercase">Relawan<br>Muspika</p>
                        </div>
                        <p class="font-bold text-gray-900 dark:text-white text-base">0</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Personel</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!-- AKHIR BUNGKUS UTAMA -->
</div>
@endsection