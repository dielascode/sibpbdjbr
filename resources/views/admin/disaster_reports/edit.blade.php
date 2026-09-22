@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Edit Laporan Bencana" />

    <x-common.component-card title="Edit Laporan Bencana">

        <form action="{{ route('reports.update', $report->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Kategori Bencana
                    </label>

                    <select name="disaster_id" required
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="">Pilih Kategori Bencana</option>
                        @foreach ($disaster as $disasters)
                            <option value="{{ $disasters->id }}"
                                {{ old('disaster_id', $report->disaster_id) == $disasters->id ? 'selected' : '' }}>
                                {{ $disasters->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('disaster_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Kecamatan
                    </label>

                    <select name="subdistrict_id" required
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="">Pilih Kecamatan</option>
                        @foreach ($subdistrict as $subdistricts)
                            <option value="{{ $subdistricts->id }}"
                                {{ old('subdistrict_id', $report->subdistrict_id) == $subdistricts->id ? 'selected' : '' }}>
                                {{ $subdistricts->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('subdistrict_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Desa
                    </label>

                    <select name="village_id" required
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="">Pilih Desa</option>
                        @foreach ($village as $villages)
                            <option value="{{ $villages->id }}"
                                {{ old('village_id', $report->village_id) == $villages->id ? 'selected' : '' }}>
                                {{ $villages->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('village_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div class="md:col-span-2">

                    <label class="mb-1.5 block text-sm font-medium text-gray-700">
                        Lokasi Kejadian
                    </label>

                    <p class="mb-3 text-sm text-gray-500">
                        Klik pada peta untuk mengubah lokasi kejadian bencana.
                    </p>
                    <div id="map" class="w-full h-[400px] rounded-lg border border-gray-300">
                    </div>
                    <div class="mt-4">
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">
                            Latitude
                        </label>
                        <input type="text" id="latitude" name="latitude"
                            value="{{ old('latitude', $report->latitude) }}" readonly
                            class="h-11 w-full rounded-lg border border-gray-300 bg-gray-100 px-4 py-2.5 text-sm">
                    </div>
                    <div class="mt-4">
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">
                            Longitude
                        </label>
                        <input type="text" id="longitude" name="longitude"
                            value="{{ old('longitude', $report->longitude) }}" readonly
                            class="h-11 w-full rounded-lg border border-gray-300 bg-gray-100 px-4 py-2.5 text-sm">
                    </div>
                    @error('latitude')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                    @error('longitude')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Alamat Lengkap
                    </label>

                    <input type="text" name="address" value="{{ old('address', $report->address) }}" maxlength="255"
                        placeholder="Masukkan Alamat Lengkap"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">

                    @error('address')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">
                        Dokumentasi Bencana
                    </label>
                    @if ($report->report_files && $report->report_files->count() > 0)
                        <div class="mb-4">
                            <p class="mb-2 text-sm text-gray-500">
                                Dokumentasi saat ini:
                            </p>
                            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                                @foreach ($report->report_files as $reportFile)
                                    <div class="overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700">
                                        <img src="{{ asset('storage/' . $reportFile->file) }}" alt="Dokumentasi Bencana"
                                            class="h-32 w-full object-cover">
                                    </div>
                                @endforeach

                            </div>
                        </div>
                    @endif
                    <input type="file" name="files[]" multiple accept="image/*"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">

                    <p class="mt-1 text-xs text-gray-500">
                        Pilih gambar jika ingin menambahkan dokumentasi baru.
                    </p>

                    @error('files')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror

                    @error('files.*')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror

                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Kronologi
                    </label>

                    <input type="text" name="chronology" value="{{ old('chronology', $report->chronology) }}"
                        placeholder="Deskripsikan Kronologi Kejadian"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">

                    @error('chronology')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Tanggal Kejadian
                    </label>

                    <input type="date" name="date_time"
                        value="{{ old('date_time', $report->date_time ? \Carbon\Carbon::parse($report->date_time)->format('Y-m-d') : '') }}"
                        required
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">

                    @error('date_time')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Magnitudo
                    </label>

                    <input type="number" step="0.1" name="magnitude"
                        value="{{ old('magnitude', $report->magnitude) }}"
                        placeholder="Isi hanya jika kategori bencana adalah gempa bumi"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">

                    @error('magnitude')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Durasi
                    </label>

                    <input type="text" name="duration" value="{{ old('duration', $report->duration) }}" maxlength="100"
                        placeholder="Isi durasi kejadian"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">

                    @error('duration')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Status
                    </label>
                    <select name="status" required
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="">Pilih Status</option>
                        <option value="menunggu" {{ old('status', $report->status) == 'menunggu' ? 'selected' : '' }}>
                            Menunggu
                        </option>
                        <option value="diproses" {{ old('status', $report->status) == 'diproses' ? 'selected' : '' }}>
                            Diproses
                        </option>
                        <option value="selesai" {{ old('status', $report->status) == 'selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('reports.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/[0.03]">
                    Batal
                </a>
                <button type="submit"
                    class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </x-common.component-card>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const latitudeInput = document.getElementById('latitude');
            const longitudeInput = document.getElementById('longitude');

            const oldLatitude = parseFloat(latitudeInput.value);
            const oldLongitude = parseFloat(longitudeInput.value);
            let mapCenter = [-8.1724, 113.7009];
            let zoomLevel = 12;
            if (!isNaN(oldLatitude) && !isNaN(oldLongitude)) {

                mapCenter = [
                    oldLatitude,
                    oldLongitude
                ];

                zoomLevel = 15;
            }
            const map = L.map('map').setView(
                mapCenter,
                zoomLevel
            );
            L.tileLayer(
                'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }
            ).addTo(map);
            let marker = null;

            if (!isNaN(oldLatitude) && !isNaN(oldLongitude)) {

                marker = L.marker([
                    oldLatitude,
                    oldLongitude
                ]).addTo(map);

                marker.bindPopup(
                    `<b>Lokasi Kejadian</b><br>
                    Latitude: ${oldLatitude}<br>
                    Longitude: ${oldLongitude}`
                );
            }
            map.on('click', function(e) {

                const latitude = e.latlng.lat;
                const longitude = e.latlng.lng;
                latitudeInput.value = latitude;
                longitudeInput.value = longitude;
                if (marker) {

                    marker.setLatLng(e.latlng);

                } else {

                    marker = L.marker(e.latlng)
                        .addTo(map);

                }
                marker
                    .bindPopup(
                        `<b>Lokasi Kejadian</b><br>
                        Latitude: ${latitude}<br>
                        Longitude: ${longitude}`
                    )
                    .openPopup();

            });
            setTimeout(function() {
                map.invalidateSize();
            }, 200);

        });
    </script>

@endsection
