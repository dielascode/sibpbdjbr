@extends('layouts.app')

@section('content')

    <x-common.page-breadcrumb pageTitle="Detail Laporan Bencana" />

    <x-common.component-card title="Detail Laporan Bencana">
        <div class="flex flex-col gap-4 border-b border-gray-200 pb-5 dark:border-gray-700 md:flex-row md:items-center md:justify-between">

            <div>
                <h2 class="text-xl font-semibold text-gray-800 dark:text-white">
                    Detail Laporan Bencana
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Informasi lengkap mengenai laporan kejadian bencana.
                </p>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('reports.edit', $report->id) }}"
                    class="rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
                    Edit
                </a>
                <a href="{{ route('reports.index') }}"
                    class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/[0.03]">
                    Kembali
                </a>

            </div>

        </div>
        <div class="mt-6">

            <h3 class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                Informasi Kejadian
            </h3>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                <div>
                    <p class="mb-1 text-sm text-gray-500">
                        Kategori Bencana
                    </p>

                    <p class="text-sm font-medium text-gray-800 dark:text-white">
                        {{ $report->disaster->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="mb-1 text-sm text-gray-500">
                        Status
                    </p>

                    @if ($report->status === 'menunggu')

                        <span class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-700">
                            Menunggu
                        </span>

                    @elseif ($report->status === 'diproses')

                        <span class="inline-flex rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-700">
                            Diproses
                        </span>

                    @elseif ($report->status === 'selesai')

                        <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                            Selesai
                        </span>

                    @else

                        <span class="text-sm text-gray-800 dark:text-white">
                            {{ $report->status ?? '-' }}
                        </span>

                    @endif
                </div>
                <div>
                    <p class="mb-1 text-sm text-gray-500">
                        Kecamatan
                    </p>

                    <p class="text-sm font-medium text-gray-800 dark:text-white">
                        {{ $report->sub_district->name ?? '-' }}
                    </p>
                </div>
                <div>
                    <p class="mb-1 text-sm text-gray-500">
                        Desa
                    </p>

                    <p class="text-sm font-medium text-gray-800 dark:text-white">
                        {{ $report->village->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="mb-1 text-sm text-gray-500">
                        Tanggal Kejadian
                    </p>

                    <p class="text-sm font-medium text-gray-800 dark:text-white">
                        {{ $report->date_time ? \Carbon\Carbon::parse($report->date_time)->format('d-m-Y') : '-' }}
                    </p>
                </div>
                <div>
                    <p class="mb-1 text-sm text-gray-500">
                        Dilaporkan Oleh
                    </p>

                    <p class="text-sm font-medium text-gray-800 dark:text-white">
                        {{ $report->user->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="mb-1 text-sm text-gray-500">
                        Magnitudo
                    </p>

                    <p class="text-sm font-medium text-gray-800 dark:text-white">
                        {{ $report->magnitude ?? '-' }}
                    </p>
                </div>
                <div>
                    <p class="mb-1 text-sm text-gray-500">
                        Durasi
                    </p>

                    <p class="text-sm font-medium text-gray-800 dark:text-white">
                        {{ $report->duration ?? '-' }}
                    </p>
                </div>

            </div>

        </div>

        <div class="mt-8 border-t border-gray-200 pt-6 dark:border-gray-700">

            <h3 class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                Lokasi Kejadian
            </h3>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                <div>
                    <p class="mb-1 text-sm text-gray-500">
                        Alamat Lengkap
                    </p>

                    <p class="text-sm font-medium text-gray-800 dark:text-white">
                        {{ $report->address ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="mb-1 text-sm text-gray-500">
                        Koordinat
                    </p>

                    <p class="text-sm font-medium text-gray-800 dark:text-white">
                        {{ $report->latitude ?? '-' }},
                        {{ $report->longitude ?? '-' }}
                    </p>
                </div>

            </div>


            @if ($report->latitude && $report->longitude)

                <div class="mt-5">

                    <div id="map"
                        class="h-[400px] w-full rounded-lg border border-gray-300">
                    </div>

                </div>

            @endif

        </div>

        <div class="mt-8 border-t border-gray-200 pt-6 dark:border-gray-700">

            <h3 class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                Kronologi Kejadian
            </h3>

            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-800">

                <p class="text-sm leading-6 text-gray-700 dark:text-gray-300">
                    {{ $report->chronology ?? '-' }}
                </p>

            </div>

        </div>

        <div class="mt-8 border-t border-gray-200 pt-6 dark:border-gray-700">

            <h3 class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                Dokumentasi Bencana
            </h3>


            @if ($report->report_files && $report->report_files->count() > 0)

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">

                    @foreach ($report->report_files as $reportFile)

                        <div class="overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700">

                            <img
                                src="{{ asset('storage/' . $reportFile->file) }}"
                                alt="Dokumentasi Bencana"
                                class="h-48 w-full object-cover">

                        </div>

                    @endforeach

                </div>

            @else

                <div class="rounded-lg bg-gray-50 p-5 text-center dark:bg-gray-800">

                    <p class="text-sm text-gray-500">
                        Belum ada dokumentasi untuk laporan ini.
                    </p>

                </div>

            @endif

        </div>

        <div class="mt-8 flex justify-between border-t border-gray-200 pt-6 dark:border-gray-700">

            <a href="{{ route('reports.index') }}"
                class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/[0.03]">
                Kembali
            </a>


            <div class="flex gap-3">

                <a href="{{ route('reports.edit', $report->id) }}"
                    class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
                    Edit Laporan
                </a>
                <form
                    action="{{ route('reports.destroy', $report->id) }}"
                    method="POST"
                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus laporan ini? Data dan dokumentasi laporan juga akan dihapus.')">

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="rounded-lg bg-red-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-red-600">
                        Hapus
                    </button>

                </form>

            </div>

        </div>

    </x-common.component-card>

    @if ($report->latitude && $report->longitude)

        <script>
            document.addEventListener('DOMContentLoaded', function() {

                const latitude = {{ $report->latitude }};
                const longitude = {{ $report->longitude }};

                const map = L.map('map').setView(
                    [latitude, longitude],
                    15
                );

                L.tileLayer(
                    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
                    {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap contributors'
                    }
                ).addTo(map);


                const marker = L.marker([
                    latitude,
                    longitude
                ]).addTo(map);


                marker.bindPopup(
                    `<b>Lokasi Kejadian</b><br>
                    Latitude: ${latitude}<br>
                    Longitude: ${longitude}`
                ).openPopup();


                setTimeout(function() {
                    map.invalidateSize();
                }, 200);

            });
        </script>

    @endif

@endsection
