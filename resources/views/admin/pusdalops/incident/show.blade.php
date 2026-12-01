@extends('layouts.app')
@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">
                Detail Kejadian
            </h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Informasi lengkap mengenai kejadian dan dampaknya.
            </p>
        </div>

    <div class="flex gap-3">
        <a href="{{ route(auth()->user()->role === 'kepala_pusdalop' ? 'validations.index' : 'incident_reports.index') }}"
            class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/[0.03]">
            Kembali
        </a>
        @canedit
            <a href="{{ route('incident_reports.edit', $incident->id) }}"
                class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg">
                Edit
            </a>
        @endcanedit
    </div>
    </div>

    <x-common.component-card title="Informasi Kejadian">
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Tanggal Kejadian
                </p>
                <p class="mt-1 font-medium text-gray-800 dark:text-white">
                    {{ \Carbon\Carbon::parse($incident->date)->format('d F Y') }}
                </p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Jenis Kejadian
                </p>
                <p class="mt-1 font-medium text-gray-800 dark:text-white">
                    {{ $incident->event?->name ?? '-' }}
                </p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Jenis Insiden
                </p>
                <p class="mt-1 font-medium text-gray-800 dark:text-white">
                    {{ $incident->incident?->name ?? '-' }}
                </p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Lokasi Kejadian
                </p>
                <p class="mt-1 font-medium text-gray-800 dark:text-white">
                    {{ $incident->spot?->name ?? '-' }}
                </p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Dicatat Oleh
                </p>
                <p class="mt-1 font-medium text-gray-800 dark:text-white">
                    {{ $incident->user?->name ?? '-' }}
                </p>
            </div>
        </div>
        </x-common.component-card>

@if (session('error'))
    <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
@endif

    <div class="mt-6">
<x-common.component-card title="Status Validasi">
    <div class="mb-4 flex items-center gap-3">
        <x-validation-badge :status="$incident->validation_status" />
    </div>

@if ($incident->validation_status === 'pending' && auth()->user()->role === 'admin_pusdalop')
    <div class="mb-4 rounded-lg bg-yellow-50 px-4 py-3 text-base text-yellow-700">
        Laporan menunggu validasi kepala bidang. Detail kejadian bisa diisi setelah laporan disetujui.
    </div>
@endif

@if ($incident->validation_status === 'rejected')
    <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">
        <b>Alasan penolakan:</b> {{ $incident->validation_note }}
        <div class="mt-1 text-xs">Perbaiki data lalu simpan untuk mengajukan ulang.</div>
    </div>
@endif

@if (auth()->user()->role === 'kepala_pusdalop' && $incident->validation_status === 'pending')
    <div class="mb-6 rounded-2xl border border-gray-200 p-4 dark:border-gray-700">
        <form method="POST" action="{{ route('validations.approve', $incident->id) }}" class="mb-4">
            @csrf
            <button class="rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">
                Setujui Laporan
            </button>
        </form>

        <form method="POST" action="{{ route('validations.reject', $incident->id) }}">
            @csrf
            <textarea name="validation_note" rows="3" required minlength="5"
                class="w-full rounded-lg border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-transparent dark:text-white"
                placeholder="Alasan penolakan"></textarea>
            <button class="mt-2 rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
                Tolak Laporan
            </button>
        </form>
    </div>
@endif
</x-common.component-card>
    </div>

    <div class="mt-6">
        <x-common.component-card title="Lokasi Kejadian">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Kecamatan
                    </p>
                    <p class="mt-1 font-medium text-gray-800 dark:text-white">
                        {{ $incident->subdistrict?->name ?? '-' }}
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Desa
                    </p>
                    <p class="mt-1 font-medium text-gray-800 dark:text-white">
                        {{ $incident->village?->name ?? '-' }}
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Dusun
                    </p>
                    <p class="mt-1 font-medium text-gray-800 dark:text-white">
                        {{ $incident->hamlet ?: '-' }}
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Jalan
                    </p>
                    <p class="mt-1 font-medium text-gray-800 dark:text-white">
                        {{ $incident->street ?: '-' }}
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        RT
                    </p>
                    <p class="mt-1 font-medium text-gray-800 dark:text-white">
                        {{ $incident->rt ?: '-' }}
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        RW
                    </p>
                    <p class="mt-1 font-medium text-gray-800 dark:text-white">
                        {{ $incident->rw ?: '-' }}
                    </p>
                </div>
            </div>
            <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Latitude
                    </p>
                    <p class="mt-1 font-medium text-gray-800 dark:text-white">
                        {{ $incident->latitude }}
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Longitude
                    </p>
                    <p class="mt-1 font-medium text-gray-800 dark:text-white">
                        {{ $incident->longitude }}
                    </p>
                </div>
            </div>
        </x-common.component-card>
    </div>
    <div class="mt-6">
        <x-common.component-card title="Titik Lokasi">
            <div id="map" class="h-[400px] w-full rounded-lg border border-gray-300 dark:border-gray-700"></div>
        </x-common.component-card>
    </div>
    <div class="mt-6">
        <x-common.component-card title="Deskripsi Kejadian">
            <p class="whitespace-pre-line text-sm leading-6 text-gray-700 dark:text-gray-300">
                {{ $incident->desc ?: 'Tidak ada deskripsi.' }}
            </p>
        </x-common.component-card>
    </div>
    <div class="mt-6">
        <x-common.component-card>

            <div class="mb-5 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                    Dampak Rumah
                </h3>
                @candetail($incident)
                    @if ($incident->houseImpact)
                        <a href="{{ route('house_impacts.edit', [
                            'incidentReport' => $incident->id,
                            'id' => $incident->houseImpact->id,
                        ]) }}"
                            class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg">
                            Edit
                        </a>
                    @else
                        <a href="{{ route('house_impacts.create', $incident->id) }}"
                            class="rounded-lg bg-green-500 px-4 py-2 text-sm font-medium text-white hover:bg-green-600">
                            Tambah
                        </a>
                    @endif
                @endcandetail
            </div>

            @if ($incident->houseImpact)
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                    <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                        <p class="text-sm text-gray-500">
                            Rusak Ringan
                        </p>
                        <p class="mt-2 text-2xl font-semibold text-gray-800 dark:text-white">
                            {{ $incident->houseImpact->light_damaged }}
                        </p>
                    </div>
                    <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                        <p class="text-sm text-gray-500">
                            Rusak Sedang
                        </p>
                        <p class="mt-2 text-2xl font-semibold text-gray-800 dark:text-white">
                            {{ $incident->houseImpact->medium_damaged }}
                        </p>
                    </div>
                    <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                        <p class="text-sm text-gray-500">
                            Rusak Berat
                        </p>
                        <p class="mt-2 text-2xl font-semibold text-gray-800 dark:text-white">
                            {{ $incident->houseImpact->heavy_damaged }}
                        </p>
                    </div>
                </div>
                @if ($incident->houseImpact->desc)
                    <div class="mt-5">
                        <p class="text-sm text-gray-500">
                            Keterangan
                        </p>
                        <p class="mt-1 text-sm text-gray-700 dark:text-gray-300">
                            {{ $incident->houseImpact->desc }}
                        </p>
                    </div>
                @endif
            @else
                <p class="text-sm text-gray-500">
                    Belum ada data dampak rumah.
                </p>
            @endif

        </x-common.component-card>
    </div>
    <div class="mt-6">
        <x-common.component-card>
            <div class="mb-5 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                    Dampak Penduduk
                </h3>
                @candetail($incident)
                    @if ($incident->populationImpact)
                        <a href="{{ route('population_impacts.edit', ['incidentReport' => $incident->id, 'id' => $incident->populationImpact->id]) }}"
                            class="rounded-lg bg-blue-500 px-4 py-2 text-sm font-medium text-white hover:bg-blue-600">
                            Edit
                        </a>
                    @else
                        <a href="{{ route('population_impacts.create', $incident->id) }}"
                            class="rounded-lg bg-green-500 px-4 py-2 text-sm font-medium text-white hover:bg-green-600">
                            Tambah
                        </a>
                    @endif
                @endcandetail
            </div>
            @if ($incident->populationImpact)
                <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                    <div>
                        <p class="text-sm text-gray-500">KK Terdampak</p>
                        <p class="mt-1 text-xl font-semibold dark:text-white">
                            {{ $incident->populationImpact->affected_kk }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Penduduk Terdampak</p>
                        <p class="mt-1 text-xl font-semibold dark:text-white">
                            {{ $incident->populationImpact->affected_people }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Lansia</p>
                        <p class="mt-1 text-xl font-semibold dark:text-white">
                            {{ $incident->populationImpact->elderly }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Balita</p>
                        <p class="mt-1 text-xl font-semibold dark:text-white">
                            {{ $incident->populationImpact->toddler }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Ibu Hamil</p>
                        <p class="mt-1 text-xl font-semibold dark:text-white">
                            {{ $incident->populationImpact->pregnant }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">KK Berisiko</p>
                        <p class="mt-1 text-xl font-semibold dark:text-white">
                            {{ $incident->populationImpact->risk_kk }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">KK Mengungsi</p>
                        <p class="mt-1 text-xl font-semibold dark:text-white">
                            {{ $incident->populationImpact->evacuated_kk }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Penduduk Mengungsi</p>
                        <p class="mt-1 text-xl font-semibold dark:text-white">
                            {{ $incident->populationImpact->evacuated_people }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">KK Tertangani</p>
                        <p class="mt-1 text-xl font-semibold dark:text-white">
                            {{ $incident->populationImpact->handled_kk }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Penduduk Tertangani</p>
                        <p class="mt-1 text-xl font-semibold dark:text-white">
                            {{ $incident->populationImpact->handled_people }}
                        </p>
                    </div>
                </div>
            @else
                <p class="text-sm text-gray-500">
                    Belum ada data dampak penduduk.
                </p>
            @endif
        </x-common.component-card>
    </div>
    <div class="mt-6">
        <x-common.component-card>
            <div class="mb-5 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                    Data Korban
                </h3>
                @candetail($incident)
                    @if ($incident->victim)
                        <a href="{{ route('incident_reports.victims.edit', ['incidentReport' => $incident->id, 'id' => $incident->victim->id]) }}"
                            class="rounded-lg bg-blue-500 px-4 py-2 text-sm font-medium text-white hover:bg-blue-600">
                            Edit
                        </a>
                    @else
                        <a href="{{ route('incident_reports.victims.create', $incident->id) }}"
                            class="rounded-lg bg-green-500 px-4 py-2 text-sm font-medium text-white hover:bg-green-600">
                            Tambah
                        </a>
                    @endif
                @endcandetail
            </div>
            @if ($incident->victim)
                <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                    <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                        <p class="text-sm text-gray-500">
                            Luka-luka
                        </p>
                        <p class="mt-2 text-2xl font-semibold dark:text-white">
                            {{ $incident->victim->wound }}
                        </p>
                    </div>
                    <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                        <p class="text-sm text-gray-500">
                            Meninggal
                        </p>
                        <p class="mt-2 text-2xl font-semibold dark:text-white">
                            {{ $incident->victim->died }}
                        </p>
                    </div>
                    <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                        <p class="text-sm text-gray-500">
                            Hilang
                        </p>
                        <p class="mt-2 text-2xl font-semibold dark:text-white">
                            {{ $incident->victim->missing }}
                        </p>
                    </div>
                </div>
            @else
                <p class="text-sm text-gray-500">
                    Belum ada data korban.
                </p>
            @endif
        </x-common.component-card>
    </div>
    <div class="mt-6">
        <x-common.component-card>
            <div class="mb-5 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                    Dampak Infrastruktur
                </h3>
                @candetail($incident)
                    @if ($incident->infrastructureImpacts->count())
                        <a href="{{ route('incident_reports.infrastructure_impacts.edit', $incident->id) }}" class="rounded-lg bg-blue-500 px-4 py-2 text-sm font-medium text-white hover:bg-blue-600">Edit</a>
                    @else
                        <a href="{{ route('incident_reports.infrastructure_impacts.create', $incident->id) }}" class="rounded-lg bg-green-500 px-4 py-2 text-sm font-medium text-white hover:bg-green-600">Tambah</a>
                    @endif
                @endcandetail
            </div>
            @if ($incident->infrastructureImpacts->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">
                                    Infrastruktur
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">
                                    Jumlah
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">
                                    Luas
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">
                                    Ringan
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">
                                    Sedang
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">
                                    Berat
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">
                                    Keterangan
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($incident->infrastructureImpacts as $impact)
                                <tr class="border-b border-gray-100 dark:border-gray-800">
                                    <td class="px-4 py-3 text-sm dark:text-white">
                                        {{ $impact->infrastructure?->name ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm dark:text-white">
                                        {{ $impact->qty }}
                                    </td>
                                    <td class="px-4 py-3 text-sm dark:text-white">
                                        {{ $impact->wide }}
                                    </td>
                                    <td class="px-4 py-3 text-sm dark:text-white">
                                        {{ $impact->light_damaged }}
                                    </td>
                                    <td class="px-4 py-3 text-sm dark:text-white">
                                        {{ $impact->medium_damaged }}
                                    </td>
                                    <td class="px-4 py-3 text-sm dark:text-white">
                                        {{ $impact->heavy_damaged }}
                                    </td>
                                    <td class="px-4 py-3 text-sm dark:text-white">
                                        {{ $impact->desc ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-sm text-gray-500">
                    Belum ada data dampak infrastruktur.
                </p>
            @endif
        </x-common.component-card>
    </div>
    <div class="mt-6">
        <x-common.component-card>
            <div class="mb-5 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                    Dampak Lainnya
                </h3>
            @candetail($incident)
                <a href="{{ route('other_impacts.create', $incident->id) }}" class="rounded-lg bg-green-500 px-4 py-2 text-sm font-medium text-white hover:bg-green-600">Tambah</a>
            @endcandetail
            </div>
            @if ($incident->otherImpacts->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">
                                    Nama
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">
                                    Jumlah
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">
                                    Ringan
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">
                                    Sedang
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">
                                    Berat
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">
                                    Luas
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">
                                    Keterangan
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($incident->otherImpacts as $impact)
                                <tr class="border-b border-gray-100 dark:border-gray-800">
                                    <td class="px-4 py-3 text-sm dark:text-white">
                                        {{ $impact->name }}
                                    </td>
                                    <td class="px-4 py-3 text-sm dark:text-white">
                                        {{ $impact->qty }}
                                    </td>
                                    <td class="px-4 py-3 text-sm dark:text-white">
                                        {{ $impact->light_damaged }}
                                    </td>
                                    <td class="px-4 py-3 text-sm dark:text-white">
                                        {{ $impact->medium_damaged }}
                                    </td>
                                    <td class="px-4 py-3 text-sm dark:text-white">
                                        {{ $impact->heavy_damaged }}
                                    </td>
                                    <td class="px-4 py-3 text-sm dark:text-white">
                                        {{ $impact->wide }}
                                    </td>
                                    <td class="px-4 py-3 text-sm dark:text-white">
                                        {{ $impact->desc ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        @candetail($incident)
                                            <a href="{{ route('other_impacts.edit', ['incidentReport' => $incident->id, 'otherImpact' => $impact->id]) }}"
                                                class="rounded-lg bg-blue-500 px-4 py-2 text-sm font-medium text-white hover:bg-blue-600">
                                                Edit
                                            </a>
                                        @endcandetail
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-sm text-gray-500">
                    Belum ada data dampak lainnya.
                </p>
            @endif
        </x-common.component-card>
    </div>
    <div class="mt-6">
        <x-common.component-card>
            <div class="mb-5 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                    Dokumen Kejadian
                </h3>
                @candetail($incident)
                    <a href="{{ route('incident_docs.create', $incident->id) }}" class="rounded-lg bg-green-500 px-4 py-2 text-sm font-medium text-white hover:bg-green-600">
                        Tambah
                    </a>
                @endcandetail
            </div>
            @if ($incident->incidentDocs->count())
                <div class="space-y-3">
                    @foreach ($incident->incidentDocs as $doc)
                        <div
                            class="flex flex-col gap-3 rounded-lg border border-gray-200 p-4 dark:border-gray-700 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-gray-800 dark:text-white">
                                    {{ basename($doc->file_path) }}
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    Diunggah oleh:
                                    {{ $doc->user?->name ?? '-' }}
                                </p>
                            </div>
                            <div class="flex shrink-0 flex-wrap items-center gap-2">
                                <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600">
                                    Lihat
                                </a>
                                @candetail($incident)
                                    <a href="{{ route('incident_docs.edit', $doc->id) }}"
                                        class="inline-flex items-center justify-center rounded-lg bg-blue-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-600">
                                        Edit
                                    </a>
                                    <form action="{{ route('incident_docs.destroy', $doc->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus dokumen ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center justify-center rounded-lg bg-red-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-600">
                                            Hapus
                                        </button>
                                    </form>
                                @endcandetail
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500">
                    Belum ada dokumen.
                </p>
            @endif
        </x-common.component-card>
    </div>
    <div class="mt-6">
        <x-common.component-card>
            <div class="mb-5 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                    Riwayat Penanganan
                </h3>
                {{-- @if ($incident->handlingHistories->count())
                    <a href="#"
                        class="rounded-lg bg-blue-500 px-4 py-2 text-sm font-medium text-white hover:bg-blue-600">
                        Edit
                    </a>
                @else
                @canedetail($incident)
                    <a href="#"
                        class="rounded-lg bg-green-500 px-4 py-2 text-sm font-medium text-white hover:bg-green-600">
                        Tambah
                    </a>
                    @endcanedetail
                @endif --}}
            </div>
            @if ($incident->handlingHistories->count())
                <div class="space-y-5">
                    @foreach ($incident->handlingHistories->sortByDesc('date') as $history)
                        <div class="border-l-2 border-brand-500 pl-5">
                            <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                                <p class="font-medium text-gray-800 dark:text-white">
                                    {{ $history->action }}
                                </p>
                                <span class="text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($history->date)->format('d F Y') }}
                                </span>
                            </div>
                            <p class="mt-1 text-sm text-gray-500">
                                Status:
                                <span class="font-medium">
                                    {{ $history->status?->name ?? '-' }}
                                </span>
                            </p>
                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                                {{ $history->desc ?: '-' }}
                            </p>
                            <p class="mt-2 text-xs text-gray-400">
                                Dicatat oleh:
                                {{ $history->user?->name ?? '-' }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500">
                    Belum ada riwayat penanganan.
                </p>
            @endif
        </x-common.component-card>
    </div>
    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    @endpush
    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const latitude = {{ $incident->latitude ?? 'null' }};
                const longitude = {{ $incident->longitude ?? 'null' }};
                if (latitude === null || longitude === null) {
                    return;
                }
                const map = L.map('map').setView(
                    [latitude, longitude],
                    15
                );
                L.tileLayer(
                    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap contributors'
                    }
                ).addTo(map);
                L.marker([
                        latitude,
                        longitude
                    ])
                    .addTo(map)
                    .bindPopup(`
                        <strong>Lokasi Kejadian</strong><br>
                        Latitude: ${latitude}<br>
                        Longitude: ${longitude}
                    `)
                    .openPopup();
            });
        </script>
    @endpush
@endsection