@extends('layouts.app')

@section('content')
    {{-- =====================================================================
         1. HEADER HALAMAN & TOMBOL NAVIGASI UTAMA
    ====================================================================== --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-800 dark:text-white">
                Detail Kejadian
            </h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Informasi lengkap mengenai kronologi kejadian, lokasi, dan rincian dampaknya.
            </p>
        </div>

        {{-- Kelompok Tombol Aksi Utama --}}
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route(auth()->user()->role === 'kepala_pusdalop' ? 'validations.index' : 'incident_reports.index') }}"
                data-nav-btn
                class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-xs transition-all duration-150 hover:bg-gray-50 active:scale-[0.98] dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/[0.05]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span>Kembali</span>
            </a>

            @canedit
                <a id="btnEditReport" href="{{ route('incident_reports.edit', $incident->id) }}"
                    data-nav-btn
                    title="Pintasan Keyboard: Alt + E"
                    class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white shadow-xs transition-all duration-150 hover:bg-blue-700 active:scale-[0.98]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                    </svg>
                    <span>Edit Laporan</span>
                    {{-- Petunjuk Shortcut Keyboard untuk Pekerja Kantor --}}
                    <kbd class="ml-1 hidden rounded bg-blue-500/70 px-1.5 py-0.5 font-sans text-[10px] font-semibold text-blue-50 sm:inline-block">
                        Alt+E
                    </kbd>
                </a>
            @endcanedit
        </div>
    </div>

    {{-- =====================================================================
         2. NOTIFIKASI ERROR SESSION (DAPAT DITUTUP DENGAN MULUS)
    ====================================================================== --}}
    @if (session('error'))
        <div id="sessionAlert"
            class="mb-6 flex items-center justify-between gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-700 transition-all duration-300 dark:border-red-800/50 dark:bg-red-900/20 dark:text-red-400">
            <div class="flex items-center gap-3">
                <svg class="h-5 w-5 shrink-0 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" onclick="dismissAlert('sessionAlert')"
                class="rounded-lg p-1 text-red-500 transition hover:bg-red-100 dark:hover:bg-red-800/40" aria-label="Tutup peringatan">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    {{-- =====================================================================
         3. STATUS VALIDASI & PANEL PERSETUJUAN (UNTUK KEPALA PUSDALOP)
    ====================================================================== --}}
    <div class="mb-6">
        <x-common.component-card title="Status Validasi">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="text-sm text-gray-500 dark:text-gray-400">Status saat ini:</span>
                    <x-validation-badge :status="$incident->validation_status" />
                </div>
            </div>

            {{-- Informasi jika masih pending untuk Admin Pusdalop --}}
            @if ($incident->validation_status === 'pending' && auth()->user()->role === 'admin_pusdalop')
                <div class="mt-4 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:border-amber-800/50 dark:bg-amber-900/20 dark:text-amber-300">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <p>Laporan sedang menunggu validasi Kepala Bidang. Rincian dampak kejadian baru dapat diisi setelah laporan disetujui.</p>
                </div>
            @endif

            {{-- Informasi jika laporan ditolak beserta catatan penolakan --}}
            @if ($incident->validation_status === 'rejected')
                <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-800/50 dark:bg-red-900/20 dark:text-red-300">
                    <p class="font-semibold">Alasan Penolakan:</p>
                    <p class="mt-1">{{ $incident->validation_note }}</p>
                    <p class="mt-2 text-xs text-red-600/80 dark:text-red-400">
                        * Silakan perbaiki data laporan lalu simpan kembali untuk mengajukan validasi ulang.
                    </p>
                </div>
            @endif

            {{-- Form Validasi Khusus Kepala Pusdalop saat status masih Pending --}}
            @if (auth()->user()->role === 'kepala_pusdalop' && $incident->validation_status === 'pending')
                <div class="mt-5 rounded-xl border border-gray-200 bg-gray-50/60 p-4 dark:border-gray-700 dark:bg-gray-800/40">
                    <p class="mb-3 text-sm font-medium text-gray-700 dark:text-gray-200">Tindakan Validasi Laporan</p>

                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                        {{-- Form Setujui --}}
                        <form method="POST" action="{{ route('validations.approve', $incident->id) }}"
                            data-loading-form data-loading-text="Menyetujui Laporan..."
                            class="flex flex-col justify-between rounded-lg border border-gray-200 bg-white p-4 transition hover:border-emerald-300 dark:border-gray-700 dark:bg-gray-900">
                            @csrf
                            <div>
                                <h4 class="text-sm font-semibold text-gray-800 dark:text-white">Setujui Laporan</h4>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                    Laporan yang disetujui dapat langsung dilengkapi data dampaknya oleh operator.
                                </p>
                            </div>
                            <button type="submit"
                                class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white transition-all duration-150 hover:bg-emerald-700 active:scale-[0.99]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                                <span>Setujui Laporan</span>
                            </button>
                        </form>

                        {{-- Form Tolak (Dilengkapi Live Character Counter) --}}
                        <form method="POST" action="{{ route('validations.reject', $incident->id) }}"
                            data-loading-form data-loading-text="Memproses Penolakan..."
                            class="rounded-lg border border-gray-200 bg-white p-4 transition hover:border-red-300 dark:border-gray-700 dark:bg-gray-900">
                            @csrf
                            <div class="flex items-center justify-between">
                                <label for="validation_note" class="block text-sm font-semibold text-gray-800 dark:text-white">
                                    Tolak Laporan
                                </label>
                                <span id="rejectCharCounter" class="text-[11px] font-medium text-gray-400">
                                    0 / min. 5 karakter
                                </span>
                            </div>
                            <textarea id="validation_note" name="validation_note" rows="2" required minlength="5"
                                class="mt-2 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm transition focus:border-red-500 focus:ring-2 focus:ring-red-500/20 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                                placeholder="Tuliskan alasan penolakan minimal 5 karakter..."></textarea>
                            <button type="submit"
                                class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition-all duration-150 hover:bg-red-700 active:scale-[0.99]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                </svg>
                                <span>Tolak Laporan</span>
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </x-common.component-card>
    </div>

 
    {{-- =====================================================================
         4. GRID UTAMA: INFORMASI & DESKRIPSI (KIRI) + LOKASI & PETA (KANAN)
    ====================================================================== --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">

        {{-- KOLOM KIRI (7 Kolom): Informasi Kejadian & Deskripsi --}}
        <div class="space-y-6 lg:col-span-7">
            <x-common.component-card title="Informasi Kejadian">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-lg bg-gray-50/70 p-3.5 dark:bg-gray-800/40">
                        <p class="text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-400">
                            Tanggal Kejadian
                        </p>
                        <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-white">
                            {{ \Carbon\Carbon::parse($incident->date)->format('d F Y') }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-gray-50/70 p-3.5 dark:bg-gray-800/40">
                        <p class="text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-400">
                            Jenis Kejadian
                        </p>
                        <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-white">
                            {{ $incident->event?->name ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-gray-50/70 p-3.5 dark:bg-gray-800/40">
                        <p class="text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-400">
                            Jenis Insiden
                        </p>
                        <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-white">
                            {{ $incident->incident?->name ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-gray-50/70 p-3.5 dark:bg-gray-800/40">
                        <p class="text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-400">
                            Titik / Objek Lokasi
                        </p>
                        <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-white">
                            {{ $incident->spot?->name ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-gray-50/70 p-3.5 sm:col-span-2 dark:bg-gray-800/40">
                        <p class="text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-400">
                            Dicatat Oleh
                        </p>
                        <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-white">
                            {{ $incident->user?->name ?? '-' }}
                        </p>
                    </div>
                </div>
            </x-common.component-card>

            {{-- Deskripsi Kronologi Kejadian --}}
            <x-common.component-card title="Deskripsi Kejadian">
                <div class="rounded-lg border border-gray-100 bg-gray-50/50 p-4 dark:border-gray-800 dark:bg-gray-800/30">
                    <p class="whitespace-pre-line text-sm leading-relaxed text-gray-700 dark:text-gray-300">
                        {{ $incident->desc ?: 'Tidak ada deskripsi tambahan untuk kejadian ini.' }}
                    </p>
                </div>
            </x-common.component-card>
        </div>

        {{-- KOLOM KANAN (5 Kolom): Detail Alamat, Salin Koordinat & Peta Interaktif --}}
        <div class="space-y-6 lg:col-span-5">
            <x-common.component-card title="Lokasi & Koordinat">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Kecamatan</p>
                        <p class="mt-0.5 text-sm font-medium text-gray-800 dark:text-white">
                            {{ $incident->subdistrict?->name ?? '-' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Desa / Kelurahan</p>
                        <p class="mt-0.5 text-sm font-medium text-gray-800 dark:text-white">
                            {{ $incident->village?->name ?? '-' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Dusun</p>
                        <p class="mt-0.5 text-sm font-medium text-gray-800 dark:text-white">
                            {{ $incident->hamlet ?: '-' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">RT / RW</p>
                        <p class="mt-0.5 text-sm font-medium text-gray-800 dark:text-white">
                            {{ ($incident->rt ?: '-') . ' / ' . ($incident->rw ?: '-') }}
                        </p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Nama Jalan</p>
                        <p class="mt-0.5 text-sm font-medium text-gray-800 dark:text-white">
                            {{ $incident->street ?: '-' }}
                        </p>
                    </div>
                </div>

                {{-- Koordinat Latitude & Longitude + Tombol Salin Cepat untuk Pekerja Kantor --}}
                <div class="mt-4 border-t border-gray-100 pt-4 dark:border-gray-800">
                    <div class="mb-2 flex items-center justify-between">
                        <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Titik Koordinat GPS</span>
                        @if ($incident->latitude && $incident->longitude)
                            <button type="button" id="btnCopyCoords"
                                onclick="copyCoordinates('{{ $incident->latitude }}, {{ $incident->longitude }}')"
                                class="inline-flex items-center gap-1.5 rounded-md bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 transition hover:bg-gray-200 active:scale-95 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                                <svg id="iconCopyDefault" class="h-3.5 w-3.5 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75" />
                                </svg>
                                <svg id="iconCopySuccess" class="hidden h-3.5 w-3.5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                                <span id="textCopyCoords">Salin Koordinat</span>
                            </button>
                        @endif
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-lg bg-gray-50 px-3 py-2 dark:bg-gray-800/60">
                            <span class="block text-[11px] text-gray-500">Latitude</span>
                            <span class="font-mono text-xs font-semibold text-gray-800 dark:text-gray-200">
                                {{ $incident->latitude ?? '-' }}
                            </span>
                        </div>
                        <div class="rounded-lg bg-gray-50 px-3 py-2 dark:bg-gray-800/60">
                            <span class="block text-[11px] text-gray-500">Longitude</span>
                            <span class="font-mono text-xs font-semibold text-gray-800 dark:text-gray-200">
                                {{ $incident->longitude ?? '-' }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Container Peta Leaflet --}}
                <div class="mt-4">
                    <div id="map" class="z-10 h-[240px] w-full rounded-xl border border-gray-200 dark:border-gray-700"></div>
                </div>
            </x-common.component-card>
        </div>
    </div>

    {{-- =====================================================================
         5. RINGKASAN DAMPAK: DAMPAK RUMAH & DATA KORBAN (2 KOLOM SEJAJAR)
    ====================================================================== --}}
    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">

        {{-- KARTU DAMPAK RUMAH --}}
        <x-common.component-card>
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Dampak Rumah</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Klasifikasi tingkat kerusakan bangunan rumah</p>
                </div>

                @candetail($incident)
                    @if ($incident->houseImpact)
                        <a href="{{ route('house_impacts.edit', ['incidentReport' => $incident->id, 'id' => $incident->houseImpact->id]) }}"
                            data-nav-btn
                            class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 px-3.5 py-2 text-xs font-medium text-white transition-all duration-150 hover:bg-blue-700 active:scale-95">
                            Edit
                        </a>
                    @else
                        <a href="{{ route('house_impacts.create', $incident->id) }}"
                            data-nav-btn
                            class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3.5 py-2 text-xs font-medium text-white transition-all duration-150 hover:bg-emerald-700 active:scale-95">
                            + Tambah
                        </a>
                    @endif
                @endcandetail
            </div>

            @if ($incident->houseImpact)
                <div class="grid grid-cols-3 gap-3">
                    <div class="rounded-xl border border-amber-200/70 bg-amber-50/50 p-3.5 dark:border-amber-800/40 dark:bg-amber-900/10">
                        <p class="text-xs font-medium text-amber-700 dark:text-amber-400">Rusak Ringan</p>
                        <p class="mt-1.5 text-2xl font-bold text-gray-800 dark:text-white">
                            {{ $incident->houseImpact->light_damaged }}
                        </p>
                    </div>
                    <div class="rounded-xl border border-orange-200/70 bg-orange-50/50 p-3.5 dark:border-orange-800/40 dark:bg-orange-900/10">
                        <p class="text-xs font-medium text-orange-700 dark:text-orange-400">Rusak Sedang</p>
                        <p class="mt-1.5 text-2xl font-bold text-gray-800 dark:text-white">
                            {{ $incident->houseImpact->medium_damaged }}
                        </p>
                    </div>
                    <div class="rounded-xl border border-red-200/70 bg-red-50/50 p-3.5 dark:border-red-800/40 dark:bg-red-900/10">
                        <p class="text-xs font-medium text-red-700 dark:text-red-400">Rusak Berat</p>
                        <p class="mt-1.5 text-2xl font-bold text-gray-800 dark:text-white">
                            {{ $incident->houseImpact->heavy_damaged }}
                        </p>
                    </div>
                </div>

                @if ($incident->houseImpact->desc)
                    <div class="mt-4 rounded-lg bg-gray-50 p-3 text-xs text-gray-600 dark:bg-gray-800/50 dark:text-gray-300">
                        <span class="font-semibold">Keterangan:</span> {{ $incident->houseImpact->desc }}
                    </div>
                @endif
            @else
                <div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-gray-300 py-8 text-center dark:border-gray-700">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada data dampak rumah.</p>
                </div>
            @endif
        </x-common.component-card>

        {{-- KARTU DATA KORBAN --}}
        <x-common.component-card>
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Data Korban</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Rekapitulasi korban jiwa akibat kejadian</p>
                </div>

                @candetail($incident)
                    @if ($incident->victim)
                        <a href="{{ route('incident_reports.victims.edit', ['incidentReport' => $incident->id, 'id' => $incident->victim->id]) }}"
                            data-nav-btn
                            class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 px-3.5 py-2 text-xs font-medium text-white transition-all duration-150 hover:bg-blue-700 active:scale-95">
                            Edit
                        </a>
                    @else
                        <a href="{{ route('incident_reports.victims.create', $incident->id) }}"
                            data-nav-btn
                            class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3.5 py-2 text-xs font-medium text-white transition-all duration-150 hover:bg-emerald-700 active:scale-95">
                            + Tambah
                        </a>
                    @endif
                @endcandetail
            </div>

            @if ($incident->victim)
                <div class="grid grid-cols-3 gap-3">
                    <div class="rounded-xl border border-amber-200/70 bg-amber-50/50 p-3.5 dark:border-amber-800/40 dark:bg-amber-900/10">
                        <p class="text-xs font-medium text-amber-700 dark:text-amber-400">Luka-luka</p>
                        <p class="mt-1.5 text-2xl font-bold text-gray-800 dark:text-white">
                            {{ $incident->victim->wound }}
                        </p>
                    </div>
                    <div class="rounded-xl border border-red-200/70 bg-red-50/50 p-3.5 dark:border-red-800/40 dark:bg-red-900/10">
                        <p class="text-xs font-medium text-red-700 dark:text-red-400">Meninggal</p>
                        <p class="mt-1.5 text-2xl font-bold text-gray-800 dark:text-white">
                            {{ $incident->victim->died }}
                        </p>
                    </div>
                    <div class="rounded-xl border border-orange-200/70 bg-orange-50/50 p-3.5 dark:border-orange-800/40 dark:bg-orange-900/10">
                        <p class="text-xs font-medium text-orange-700 dark:text-orange-400">Hilang</p>
                        <p class="mt-1.5 text-2xl font-bold text-gray-800 dark:text-white">
                            {{ $incident->victim->missing }}
                        </p>
                    </div>
                </div>
            @else
                <div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-gray-300 py-8 text-center dark:border-gray-700">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada data korban.</p>
                </div>
            @endif
        </x-common.component-card>
    </div>

    {{-- =====================================================================
         6. DAMPAK PENDUDUK (METRIK KELOMPOK RENTAN & PENGUNGSI)
    ====================================================================== --}}
    <div class="mt-6">
        <x-common.component-card>
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Dampak Penduduk</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Rincian warga terdampak, kelompok rentan, pengungsi, dan penanganan</p>
                </div>

                @candetail($incident)
                    @if ($incident->populationImpact)
                        <a href="{{ route('population_impacts.edit', ['incidentReport' => $incident->id, 'id' => $incident->populationImpact->id]) }}"
                            data-nav-btn
                            class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 px-3.5 py-2 text-xs font-medium text-white transition-all duration-150 hover:bg-blue-700 active:scale-95">
                            Edit
                        </a>
                    @else
                        <a href="{{ route('population_impacts.create', $incident->id) }}"
                            data-nav-btn
                            class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3.5 py-2 text-xs font-medium text-white transition-all duration-150 hover:bg-emerald-700 active:scale-95">
                            + Tambah
                        </a>
                    @endif
                @endcandetail
            </div>

            @if ($incident->populationImpact)
                @php
                    $populationMetrics = [
                        ['label' => 'KK Terdampak', 'value' => $incident->populationImpact->affected_kk],
                        ['label' => 'Penduduk Terdampak', 'value' => $incident->populationImpact->affected_people],
                        ['label' => 'Lansia', 'value' => $incident->populationImpact->elderly],
                        ['label' => 'Balita', 'value' => $incident->populationImpact->toddler],
                        ['label' => 'Ibu Hamil', 'value' => $incident->populationImpact->pregnant],
                        ['label' => 'KK Berisiko', 'value' => $incident->populationImpact->risk_kk],
                        ['label' => 'KK Mengungsi', 'value' => $incident->populationImpact->evacuated_kk],
                        ['label' => 'Penduduk Mengungsi', 'value' => $incident->populationImpact->evacuated_people],
                        ['label' => 'KK Tertangani', 'value' => $incident->populationImpact->handled_kk],
                        ['label' => 'Penduduk Tertangani', 'value' => $incident->populationImpact->handled_people],
                    ];
                @endphp

                <div class="grid grid-cols-2 gap-3.5 sm:grid-cols-3 md:grid-cols-5">
                    @foreach ($populationMetrics as $metric)
                        <div class="rounded-xl border border-gray-200/80 bg-gray-50/40 p-3.5 transition hover:border-gray-300 dark:border-gray-700/80 dark:bg-gray-800/30">
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $metric['label'] }}</p>
                            <p class="mt-1 text-xl font-bold text-gray-800 dark:text-white">{{ $metric['value'] }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-gray-300 py-8 text-center dark:border-gray-700">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada data dampak penduduk.</p>
                </div>
            @endif
        </x-common.component-card>
    </div>

    {{-- =====================================================================
         7. TABEL DAMPAK INFRASTRUKTUR
    ====================================================================== --}}
    <div class="mt-6">
        <x-common.component-card>
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Dampak Infrastruktur</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Kerusakan fasilitas umum dan infrastruktur vital</p>
                </div>

                @candetail($incident)
                    <a href="{{ route('incident_reports.infrastructure_impacts.create', $incident->id) }}"
                        data-nav-btn
                        class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3.5 py-2 text-xs font-medium text-white transition-all duration-150 hover:bg-emerald-700 active:scale-95">
                        + Tambah
                    </a>
                @endcandetail
            </div>

            @if ($incident->infrastructureImpacts->count())
                <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-800/60">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">Infrastruktur</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">Jumlah</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">Luas</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">Ringan</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">Sedang</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">Berat</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">Keterangan</th>
                                @candetail($incident)
                                    <th class="px-4 py-3 text-right text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">Aksi</th>
                                @endcandetail
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-transparent">
                            @foreach ($incident->infrastructureImpacts as $impact)
                                <tr class="transition hover:bg-gray-50/70 dark:hover:bg-white/[0.02]">
                                    <td class="px-4 py-3 text-sm font-medium text-gray-800 dark:text-white">
                                        {{ $impact->infrastructure?->name ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">{{ $impact->qty }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">{{ $impact->wide }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">{{ $impact->light_damaged }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">{{ $impact->medium_damaged }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">{{ $impact->heavy_damaged }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">{{ $impact->desc ?? '-' }}</td>
                                    @candetail($incident)
                                        <td class="px-4 py-3 text-right text-sm">
                                            <div class="inline-flex items-center justify-end gap-2">
                                                <a href="{{ route('incident_reports.infrastructure_impacts.edit', $incident->id) }}"
                                                    data-nav-btn
                                                    class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-medium text-white transition-all duration-150 hover:bg-blue-700 active:scale-95">
                                                    Edit
                                                </a>
                                                {{-- Menggunakan data-attribute agar aman dan rapi --}}
                                                <button type="button"
                                                    data-delete-trigger
                                                    data-delete-url="{{ route('incident_reports.infrastructure_impacts.destroy', [$incident->id, $impact->id]) }}"
                                                    data-delete-name="dampak infrastruktur {{ $impact->infrastructure?->name ?? 'ini' }}"
                                                    class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-medium text-white transition-all duration-150 hover:bg-red-700 active:scale-95">
                                                    Hapus
                                                </button>
                                            </div>
                                        </td>
                                    @endcandetail
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-gray-300 py-8 text-center dark:border-gray-700">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada data dampak infrastruktur.</p>
                </div>
            @endif
        </x-common.component-card>
    </div>

    {{-- =====================================================================
         8. TABEL DAMPAK LAINNYA
    ====================================================================== --}}
    <div class="mt-6">
        <x-common.component-card>
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Dampak Lainnya</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Kerusakan sektor pertanian, perkebunan, atau fasilitas non-infrastruktur</p>
                </div>

                @candetail($incident)
                    <a href="{{ route('other_impacts.create', $incident->id) }}"
                        data-nav-btn
                        class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3.5 py-2 text-xs font-medium text-white transition-all duration-150 hover:bg-emerald-700 active:scale-95">
                        + Tambah
                    </a>
                @endcandetail
            </div>

            @if ($incident->otherImpacts->count())
                <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-800/60">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">Nama</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">Jumlah</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">Ringan</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">Sedang</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">Berat</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">Luas</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">Keterangan</th>
                                @candetail($incident)
                                    <th class="px-4 py-3 text-right text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">Aksi</th>
                                @endcandetail
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-transparent">
                            @foreach ($incident->otherImpacts as $impact)
                                <tr class="transition hover:bg-gray-50/70 dark:hover:bg-white/[0.02]">
                                    <td class="px-4 py-3 text-sm font-medium text-gray-800 dark:text-white">{{ $impact->name }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">{{ $impact->qty }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">{{ $impact->light_damaged }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">{{ $impact->medium_damaged }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">{{ $impact->heavy_damaged }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">{{ $impact->wide }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">{{ $impact->desc ?? '-' }}</td>
                                    @candetail($incident)
                                        <td class="px-4 py-3 text-right text-sm">
                                            <div class="inline-flex items-center justify-end gap-2">
                                                <a href="{{ route('other_impacts.edit', ['incidentReport' => $incident->id, 'otherImpact' => $impact->id]) }}"
                                                    data-nav-btn
                                                    class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-medium text-white transition-all duration-150 hover:bg-blue-700 active:scale-95">
                                                    Edit
                                                </a>
                                                <button type="button"
                                                    data-delete-trigger
                                                    data-delete-url="{{ route('other_impacts.destroy', ['incidentReport' => $incident->id, 'otherImpact' => $impact->id]) }}"
                                                    data-delete-name="dampak lainnya {{ $impact->name }}"
                                                    class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-medium text-white transition-all duration-150 hover:bg-red-700 active:scale-95">
                                                    Hapus
                                                </button>
                                            </div>
                                        </td>
                                    @endcandetail
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-gray-300 py-8 text-center dark:border-gray-700">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada data dampak lainnya.</p>
                </div>
            @endif
        </x-common.component-card>
    </div>

    {{-- =====================================================================
         9. DOKUMEN KEJADIAN & RIWAYAT PENANGANAN (2 KOLOM SEJAJAR)
    ====================================================================== --}}
    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">

        {{-- DOKUMEN KEJADIAN --}}
        <x-common.component-card>
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Dokumen Kejadian</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Lampiran foto lapangan atau berita acara</p>
                </div>

                @candetail($incident)
                    <a href="{{ route('incident_docs.create', $incident->id) }}"
                        data-nav-btn
                        class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3.5 py-2 text-xs font-medium text-white transition-all duration-150 hover:bg-emerald-700 active:scale-95">
                        + Tambah
                    </a>
                @endcandetail
            </div>

            @if ($incident->incidentDocs->count())
                <div class="space-y-3">
                    @foreach ($incident->incidentDocs as $doc)
                        <div class="flex flex-col gap-3 rounded-xl border border-gray-200 p-3.5 transition hover:border-gray-300 sm:flex-row sm:items-center sm:justify-between dark:border-gray-700 dark:hover:border-gray-600">
                            <div class="flex min-w-0 items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600 dark:bg-blue-900/20 dark:text-blue-400">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-gray-800 dark:text-white">
                                        {{ basename($doc->file_path) }}
                                    </p>
                                    <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                                        Diunggah oleh: {{ $doc->user?->name ?? '-' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex shrink-0 items-center gap-2">
                                <a href="{{ route('incident_docs.show', $doc->id) }}" target="_blank" rel="noopener noreferrer"
                                    class="rounded-lg bg-brand-500 px-3 py-1.5 text-xs font-medium text-white transition-all duration-150 hover:bg-brand-600 active:scale-95">
                                    Lihat
                                </a>
                                @candetail($incident)
                                    <a href="{{ route('incident_docs.edit', $doc->id) }}"
                                        data-nav-btn
                                        class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-medium text-white transition-all duration-150 hover:bg-blue-700 active:scale-95">
                                        Edit
                                    </a>
                                    <button type="button"
                                        data-delete-trigger
                                        data-delete-url="{{ route('incident_docs.destroy', $doc->id) }}"
                                        data-delete-name="dokumen {{ basename($doc->file_path) }}"
                                        class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-medium text-white transition-all duration-150 hover:bg-red-700 active:scale-95">
                                        Hapus
                                    </button>
                                @endcandetail
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-gray-300 py-8 text-center dark:border-gray-700">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada dokumen yang diunggah.</p>
                </div>
            @endif
        </x-common.component-card>

        {{-- RIWAYAT PENANGANAN --}}
        <x-common.component-card>
            <div class="mb-5">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Riwayat Penanganan</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400">Log tindak lanjut tim di lapangan</p>
            </div>

            @php
                $handlingItems = collect();

                // Riwayat penanganan yang dicatat melalui web Pusdalops.
                foreach ($incident->handlingHistories as $history) {
                    $handlingItems->push([
                        'date' => $history->date,
                        'sort_at' => \Carbon\Carbon::parse($history->date),
                        'action' => $history->action,
                        'status_name' => $history->status?->name,
                        'description' => $history->desc,
                        'user_name' => $history->user?->name ?? '-',
                        'source' => 'Pusdalops',
                    ]);
                }

                // Riwayat aktivitas yang berasal dari aplikasi mobile TRC.
                $statusLabels = [
                    'new' => 'Tugas Baru',
                    'accepted' => 'Tugas Diterima',
                    'departed' => 'Menuju Lokasi',
                    'arrived' => 'Tiba di Lokasi',
                    'handling' => 'Asesmen dan Penanganan',
                    'final_report_submitted' => 'Laporan Akhir Diajukan',
                    'pending_verification' => 'Menunggu Verifikasi',
                    'completed' => 'Selesai',
                ];

                foreach ($incident->trcAssignments as $assignment) {
                    foreach ($assignment->statusHistories as $history) {
                        $statusName = $statusLabels[$history->new_status]
                            ?? ucfirst(str_replace('_', ' ', $history->new_status));

                        $handlingItems->push([
                            'date' => $history->created_at,
                            'sort_at' => $history->created_at,
                            'action' => 'Status TRC: ' . $statusName,
                            'status_name' => $statusName,
                            'description' => $history->note ?: 'Status penugasan TRC diperbarui.',
                            'user_name' => $history->changedBy?->name ?? '-',
                            'source' => 'TRC',
                        ]);
                    }
                }

                // Gabungkan dan urutkan berdasarkan waktu terbaru.
                $handlingItems = $handlingItems->sortByDesc('sort_at');
            @endphp

            @if ($handlingItems->isNotEmpty())
                <div class="relative ml-2 space-y-6 border-l-2 border-brand-500/40 pl-6">
                    @foreach ($handlingItems as $item)
                        <div class="relative">
                            <span class="absolute -left-[31px] top-1 flex h-3.5 w-3.5 items-center justify-center rounded-full bg-brand-500 ring-4 ring-white dark:ring-gray-900"></span>

                            <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                                <p class="text-sm font-semibold text-gray-800 dark:text-white">
                                    {{ $item['action'] }}
                                </p>
                                <span class="text-xs font-medium text-gray-500 dark:text-gray-400">
                                    {{ \Carbon\Carbon::parse($item['date'])->format('d F Y H:i') }}
                                </span>
                            </div>

                            @if (!empty($item['status_name']))
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                    Status:
                                    <span class="font-semibold text-brand-600 dark:text-brand-400">
                                        {{ $item['status_name'] }}
                                    </span>
                                </p>
                            @endif

                            <p class="mt-2 rounded-lg bg-gray-50 p-2.5 text-xs leading-relaxed text-gray-600 dark:bg-gray-800/50 dark:text-gray-300">
                                {{ $item['description'] ?: 'Tidak ada keterangan tambahan.' }}
                            </p>

                            <p class="mt-1.5 text-[11px] text-gray-400">
                                Dicatat oleh: {{ $item['user_name'] }}
                                <span class="ml-2 rounded bg-gray-100 px-2 py-0.5 text-gray-600 dark:bg-gray-700 dark:text-gray-300">
                                    {{ $item['source'] }}
                                </span>
                            </p>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-gray-300 py-8 text-center dark:border-gray-700">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada riwayat penanganan.</p>
                </div>
            @endif
        </x-common.component-card>
    </div>

    {{-- =====================================================================
         10. MODAL KONFIRMASI HAPUS KUSTOM (DENGAN ANIMASI FADE + SCALE)
    ====================================================================== --}}
    <div id="deleteModal" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/60 p-4 opacity-0 backdrop-blur-xs transition-opacity duration-200">

        {{-- Kotak Dialog Modal --}}
        <div id="deleteModalDialog"
            class="w-full max-w-md scale-95 transform overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 opacity-0 shadow-2xl transition-all duration-200 dark:border-gray-700 dark:bg-gray-900">
            <div class="flex items-start gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-400">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                </div>

                <div class="flex-1">
                    <h3 id="deleteModalTitle" class="text-lg font-bold text-gray-900 dark:text-white">
                        Konfirmasi Penghapusan
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600 dark:text-gray-300">
                        Apakah Anda yakin ingin menghapus <span id="deleteItemName" class="font-semibold text-gray-900 dark:text-white">data ini</span>? Tindakan ini bersifat permanen dan tidak dapat dibatalkan.
                    </p>
                </div>
            </div>

            {{-- Form Eksekusi DELETE --}}
            <form id="deleteModalForm" method="POST" action="" data-loading-form data-loading-text="Menghapus..."
                class="mt-6 flex items-center justify-end gap-3">
                @csrf
                @method('DELETE')

                <button type="button" id="btnCancelDelete" onclick="closeDeleteModal()"
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:ring-2 focus:ring-gray-300 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                    Batal
                </button>

                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white shadow-xs transition hover:bg-red-700 active:scale-95">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                    </svg>
                    <span>Ya, Hapus Data</span>
                </button>
            </form>
        </div>
    </div>

    {{-- =====================================================================
         11. KOMPONEN PENDUKUNG UX KANTOR: TOAST NOTIFICATION & BACK TO TOP
    ====================================================================== --}}
    {{-- Toast Notification Mengambang (Pojok Kanan Bawah) --}}
    <div id="officeToast" role="status" aria-live="polite"
        class="pointer-events-none fixed right-5 bottom-5 z-50 flex translate-y-4 items-center gap-3 rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm font-medium text-gray-800 opacity-0 shadow-lg transition-all duration-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 dark:bg-emerald-900/40 dark:text-emerald-400">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
            </svg>
        </span>
        <span id="officeToastMessage">Berhasil diproses</span>
    </div>

    {{-- Tombol Cepat Kembali ke Atas (Muncul saat halaman di-scroll) --}}
    <button type="button" id="btnBackToTop" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
        title="Kembali ke atas halaman"
        class="pointer-events-none fixed right-5 bottom-5 z-40 flex h-10 w-10 translate-y-4 items-center justify-center rounded-full border border-gray-200 bg-white/90 text-gray-700 opacity-0 shadow-md backdrop-blur-xs transition-all duration-300 hover:bg-gray-100 active:scale-90 dark:border-gray-700 dark:bg-gray-800/90 dark:text-gray-200 dark:hover:bg-gray-700">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5" />
        </svg>
    </button>

    {{-- =====================================================================
         12. STYLES & SCRIPTS (LEAFLET + OFFICE UX MICRO-INTERACTIONS)
    ====================================================================== --}}
    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    @endpush

    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {

                // =============================================================
                // 1. INISIALISASI PETA LEAFLET
                // =============================================================
                const latitude = {{ $incident->latitude ?? 'null' }};
                const longitude = {{ $incident->longitude ?? 'null' }};
                const mapContainer = document.getElementById('map');

                if (latitude === null || longitude === null) {
                    mapContainer.innerHTML = `
                        <div class="flex h-full items-center justify-center bg-gray-50 text-xs text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                            Koordinat lokasi belum tersedia.
                        </div>
                    `;
                } else {
                    const map = L.map('map').setView([latitude, longitude], 15);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap contributors'
                    }).addTo(map);

                    L.marker([latitude, longitude])
                        .addTo(map)
                        .bindPopup(`
                            <div class="text-xs">
                                <strong>Lokasi Kejadian</strong><br>
                                Lat: ${latitude}<br>
                                Lng: ${longitude}
                            </div>
                        `)
                        .openPopup();
                }

                // =============================================================
                // 2. ANTI-DOUBLE SUBMIT & LOADING STATE PADA FORM & TOMBOL NAVIGASI
                // Mencegah duplikasi data saat koneksi internet kantor lambat.
                // =============================================================
                const spinnerSvg = `
                    <svg class="h-4 w-4 animate-spin text-current" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                `;

                document.querySelectorAll('form[data-loading-form]').forEach(form => {
                    form.addEventListener('submit', function(e) {
                        // Pastikan validasi HTML5 lolos sebelum mengunci tombol
                        if (!form.checkValidity()) return;

                        const submitBtn = form.querySelector('button[type="submit"]');
                        if (submitBtn && !submitBtn.disabled) {
                            const loadingText = form.getAttribute('data-loading-text') || 'Memproses...';
                            submitBtn.disabled = true;
                            submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
                            submitBtn.innerHTML = `${spinnerSvg} <span>${loadingText}</span>`;
                        }
                    });
                });

                // Beri umpan balik visual instan saat tombol navigasi (Edit/Tambah/Kembali) diklik
                document.querySelectorAll('a[data-nav-btn]').forEach(link => {
                    link.addEventListener('click', function(e) {
                        // Abaikan jika user membuka di tab baru (Ctrl+Click / Middle Click)
                        if (e.ctrlKey || e.metaKey || e.shiftKey || e.button !== 0) return;

                        this.classList.add('opacity-80', 'pointer-events-none');
                        const textSpan = this.querySelector('span');
                        if (textSpan) {
                            textSpan.textContent = 'Membuka...';
                        } else {
                            this.innerHTML = `${spinnerSvg} Membuka...`;
                        }
                    });
                });

                // =============================================================
                // 3. LIVE CHARACTER COUNTER PADA FORM PENOLAKAN
                // =============================================================
                const rejectTextarea = document.getElementById('validation_note');
                const rejectCounter = document.getElementById('rejectCharCounter');

                if (rejectTextarea && rejectCounter) {
                    rejectTextarea.addEventListener('input', function() {
                        const length = this.value.trim().length;
                        rejectCounter.textContent = `${length} / min. 5 karakter`;

                        if (length >= 5) {
                            rejectCounter.classList.remove('text-gray-400', 'text-red-500');
                            rejectCounter.classList.add('text-emerald-600', 'dark:text-emerald-400');
                        } else {
                            rejectCounter.classList.remove('text-emerald-600', 'dark:text-emerald-400');
                            rejectCounter.classList.add('text-red-500');
                        }
                    });
                }

                // =============================================================
                // 4. EVENT DELEGATION UNTUK TOMBOL MODAL HAPUS
                // =============================================================
                document.querySelectorAll('[data-delete-trigger]').forEach(button => {
                    button.addEventListener('click', function() {
                        const url = this.getAttribute('data-delete-url');
                        const name = this.getAttribute('data-delete-name');
                        openDeleteModal(url, name);
                    });
                });

                // =============================================================
                // 5. KEYBOARD SHORTCUTS UNTUK PRODUKTIVITAS KANTOR
                // Alt + E : Langsung masuk ke halaman Edit Laporan
                // =============================================================
                document.addEventListener('keydown', function(event) {
                    // Tutup modal dengan ESC
                    if (event.key === 'Escape' && !deleteModal.classList.contains('hidden')) {
                        closeDeleteModal();
                        return;
                    }

                    // Shortcut Alt + E untuk Edit Laporan (jika tidak sedang mengetik di input)
                    const activeTag = document.activeElement.tagName.toLowerCase();
                    if (event.altKey && event.key.toLowerCase() === 'e' && activeTag !== 'input' && activeTag !== 'textarea') {
                        const editBtn = document.getElementById('btnEditReport');
                        if (editBtn) {
                            event.preventDefault();
                            editBtn.click();
                        }
                    }
                });

                // =============================================================
                // 6. TOMBOL SCROLL BACK TO TOP YANG HALUS
                // =============================================================
                const btnBackToTop = document.getElementById('btnBackToTop');
                window.addEventListener('scroll', function() {
                    if (window.scrollY > 350) {
                        btnBackToTop.classList.remove('opacity-0', 'translate-y-4', 'pointer-events-none');
                        btnBackToTop.classList.add('opacity-100', 'translate-y-0');
                    } else {
                        btnBackToTop.classList.add('opacity-0', 'translate-y-4', 'pointer-events-none');
                        btnBackToTop.classList.remove('opacity-100', 'translate-y-0');
                    }
                }, { passive: true });
            });

            // =================================================================
            // FUNGSI GLOBAL: MODAL KONFIRMASI HAPUS (ANIMASI SMOOTH)
            // =================================================================
            const deleteModal = document.getElementById('deleteModal');
            const deleteModalDialog = document.getElementById('deleteModalDialog');
            const deleteModalForm = document.getElementById('deleteModalForm');
            const deleteItemName = document.getElementById('deleteItemName');
            const btnCancelDelete = document.getElementById('btnCancelDelete');

            function openDeleteModal(actionUrl, itemName) {
                deleteModalForm.action = actionUrl;
                deleteItemName.textContent = itemName;

                deleteModal.classList.remove('hidden');
                deleteModal.classList.add('flex');
                document.body.classList.add('overflow-hidden');

                // Jalankan animasi masuk pada frame berikutnya agar transisi CSS berjalan mulus
                requestAnimationFrame(() => {
                    deleteModal.classList.remove('opacity-0');
                    deleteModalDialog.classList.remove('opacity-0', 'scale-95');
                    deleteModalDialog.classList.add('opacity-100', 'scale-100');
                });

                // Fokuskan otomatis ke tombol Batal untuk mencegah salah tekan Enter
                setTimeout(() => btnCancelDelete.focus(), 100);
            }

            function closeDeleteModal() {
                deleteModal.classList.add('opacity-0');
                deleteModalDialog.classList.remove('opacity-100', 'scale-100');
                deleteModalDialog.classList.add('opacity-0', 'scale-95');

                // Tunggu durasi transisi (200ms) selesai sebelum menyembunyikan elemen
                setTimeout(() => {
                    deleteModal.classList.add('hidden');
                    deleteModal.classList.remove('flex');
                    document.body.classList.remove('overflow-hidden');
                }, 200);
            }

            // Tutup modal jika area gelap di luar kotak diklik
            deleteModal.addEventListener('click', function(event) {
                if (event.target === deleteModal) {
                    closeDeleteModal();
                }
            });

            // =================================================================
            // FUNGSI GLOBAL: SALIN KOORDINAT & NOTIFIKASI TOAST
            // =================================================================
            let toastTimeout;
            function showOfficeToast(message) {
                const toast = document.getElementById('officeToast');
                const toastMsg = document.getElementById('officeToastMessage');
                const btnBackToTop = document.getElementById('btnBackToTop');

                toastMsg.textContent = message;
                // Geser tombol BackToTop sedikit ke atas agar tidak bertumpuk dengan Toast
                if (btnBackToTop) btnBackToTop.classList.replace('bottom-5', 'bottom-20');

                toast.classList.remove('opacity-0', 'translate-y-4');
                toast.classList.add('opacity-100', 'translate-y-0');

                clearTimeout(toastTimeout);
                toastTimeout = setTimeout(() => {
                    toast.classList.add('opacity-0', 'translate-y-4');
                    toast.classList.remove('opacity-100', 'translate-y-0');
                    if (btnBackToTop) btnBackToTop.classList.replace('bottom-20', 'bottom-5');
                }, 3000);
            }

            function copyCoordinates(coordsText) {
                navigator.clipboard.writeText(coordsText).then(() => {
                    const iconDefault = document.getElementById('iconCopyDefault');
                    const iconSuccess = document.getElementById('iconCopySuccess');
                    const textLabel = document.getElementById('textCopyCoords');

                    iconDefault.classList.add('hidden');
                    iconSuccess.classList.remove('hidden');
                    textLabel.textContent = 'Tersalin!';

                    showOfficeToast(`Koordinat (${coordsText}) disalin ke clipboard`);

                    setTimeout(() => {
                        iconDefault.classList.remove('hidden');
                        iconSuccess.classList.add('hidden');
                        textLabel.textContent = 'Salin Koordinat';
                    }, 2000);
                });
            }

            // =================================================================
            // FUNGSI GLOBAL: TUTUP ALERT ERROR DENGAN ANIMASI FADE
            // =================================================================
            function dismissAlert(alertId) {
                const alertEl = document.getElementById(alertId);
                if (!alertEl) return;
                alertEl.classList.add('opacity-0', '-translate-y-2');
                setTimeout(() => alertEl.remove(), 300);
            }
        </script>
    @endpush
@endsection
