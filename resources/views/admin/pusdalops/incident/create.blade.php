@extends('layouts.app')
@section('content')
    <x-common.page-breadcrumb pageTitle="{{ isset($incidentReport) ? 'Edit Kejadian' : 'Tambah Kejadian' }}" />
    <x-common.component-card title="{{ isset($incidentReport) ? 'Edit Data Kejadian' : 'Tambah Data Kejadian' }}">
        <form action="{{ isset($incidentReport) ? route('incident_reports.update', $incidentReport->id) : route('incident_reports.store') }}" method="POST">
            @csrf
            @isset($incidentReport)
                @method('PUT')
            @endisset
            <div class="mb-6">
                <h2 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white">
                    Informasi Kejadian
                </h2>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label for="date" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Tanggal Kejadian
                        </label>
                        <input type="date" name="date" id="date" value="{{ old('date', $incidentReport->date ?? date('Y-m-d')) }}" required max="{{ date('Y-m-d') }}"
                            oninvalid="this.setCustomValidity('Tanggal tidak boleh lebih dari hari ini!')"
                            oninput="this.setCustomValidity('')"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        @error('date')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="event_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Jenis Kejadian
                        </label>
                        <select name="event_id" id="event_id" required
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            <option value="">-- Pilih Jenis Kejadian --</option>
                            @foreach ($events as $event)
                                <option value="{{ $event->id }}" {{ old('event_id', $incidentReport->event_id ?? null) == $event->id ? 'selected' : '' }}>
                                    {{ $event->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('event_id')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="incident_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Jenis Insiden
                        </label>
                        <select name="incident_id" id="incident_id" required
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            <option value="">-- Pilih Jenis Insiden --</option>
                            @foreach ($incidents as $incident)
                                <option value="{{ $incident->id }}" data-event="{{ $incident->event_id }}"
                                    {{ old('incident_id', $incidentReport->incident_id ?? null) == $incident->id ? 'selected' : '' }}>
                                    {{ $incident->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('incident_id')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="spot_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Lokasi Kejadian
                        </label>
                        <select name="spot_id" id="spot_id" required
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            <option value="">-- Pilih Lokasi Kejadian --</option>
                            @foreach ($spots as $spot)
                                <option value="{{ $spot->id }}" data-incident="{{ $spot->incident_id }}"
                                    {{ old('spot_id', $incidentReport->spot_id ?? null) == $spot->id ? 'selected' : '' }}>
                                    {{ $spot->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('spot_id')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="mb-6">
                <h2 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white">
                    Alamat Kejadian
                </h2>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label for="subdistrict_id"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Kecamatan
                        </label>
                        <select name="subdistrict_id" id="subdistrict_id" required
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            <option value="">-- Pilih Kecamatan --</option>
                            @foreach ($subdistricts as $subdistrict)
                                <option value="{{ $subdistrict->id }}"
                                    {{ old('subdistrict_id', $incidentReport->subdistrict_id ?? null) == $subdistrict->id ? 'selected' : '' }}>
                                    {{ $subdistrict->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('subdistrict_id')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="village_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Desa
                        </label>
                        <select name="village_id" id="village_id" required
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            <option value="">-- Pilih Desa --</option>
                            @foreach ($villages as $village)
                                <option value="{{ $village->id }}" data-subdistrict="{{ $village->subdistrict_id }}"
                                    {{ old('village_id', $incidentReport->village_id ?? null) == $village->id ? 'selected' : '' }}>
                                    {{ $village->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('village_id')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="hamlet" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Dusun
                        </label>
                        <input type="text" name="hamlet" id="hamlet" value="{{ old('hamlet', $incidentReport->hamlet ?? '') }}" maxlength="100"
                            required placeholder="Contoh: Krajan"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        @error('hamlet')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="street" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Jalan
                        </label>
                        <input type="text" name="street" id="street" value="{{ old('street', $incidentReport->street ?? '') }}" maxlength="255"
                            required placeholder="Contoh: Jl. Raya Jember"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        @error('street')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="rt" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            RT
                        </label>
                        <input type="text" name="rt" id="rt" value="{{ old('rt', $incidentReport->rt ?? '') }}" maxlength="5"
                            required placeholder="Contoh: 001"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        @error('rt')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="rw" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            RW
                        </label>
                        <input type="text" name="rw" id="rw" value="{{ old('rw', $incidentReport->rw ?? '') }}" maxlength="5"
                            required placeholder="Contoh: 002"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        @error('rw')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="mb-6">
                <h2 class="mb-2 text-lg font-semibold text-gray-800 dark:text-white">
                    Titik Lokasi Kejadian
                </h2>
                <p class="mb-4 text-sm text-gray-500 dark:text-gray-400">
                    Klik pada peta untuk menentukan lokasi kejadian.
                </p>
                <div id="map" class="h-[450px] w-full rounded-lg border border-gray-300 dark:border-gray-700"></div>
                <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label for="latitude" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Latitude
                        </label>
                        <input type="text" name="latitude" id="latitude" value="{{ old('latitude', $incidentReport->latitude ?? '') }}" readonly
                            required placeholder="Klik lokasi pada peta"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-gray-100 px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-white/90">
                        @error('latitude')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="longitude" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Longitude
                        </label>
                        <input type="text" name="longitude" id="longitude" value="{{ old('longitude', $incidentReport->longitude ?? '') }}" readonly
                            required placeholder="Klik lokasi pada peta"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-gray-100 px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-white/90">
                        @error('longitude')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="mb-6">
                <h2 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white">
                    Keterangan
                </h2>
                <div class="grid grid-cols-1 gap-5">
                    <div>
                        <label for="desc" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Deskripsi Kejadian
                        </label>
                        <textarea name="desc" id="desc" rows="5" maxlength="1000"
                            placeholder="Masukkan keterangan atau deskripsi kejadian..."
                            class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('desc', $incidentReport->desc ?? '') }}</textarea>
                        @error('desc')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="status_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Status Kejadian
                        </label>

                        <select name="status_id" id="status_id" required
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            <option value="">-- Pilih Status --</option>

                            @foreach ($statuses as $status)
                                <option value="{{ $status->id }}"
                                    {{ old('status_id', $incidentReport->status_id ?? null) == $status->id ? 'selected' : '' }}>
                                    {{ $status->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('status_id')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="flex justify-end gap-3 border-t border-gray-200 pt-5 dark:border-gray-700">
                <a href="{{ route('incident_reports.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/[0.03]">
                    Batal
                </a>
                <button type="submit"
                    class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
                    {{ isset($incidentReport) ? 'Perbarui Kejadian' : 'Simpan Kejadian' }}
                </button>
            </div>
        </form>
    </x-common.component-card>
    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    @endpush
    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const defaultLatitude = -8.172357;
                const defaultLongitude = 113.700936;
                const map = L.map('map').setView(
                    [defaultLatitude, defaultLongitude],
                    10
                );
                L.tileLayer(
                    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap contributors'
                    }
                ).addTo(map);
                let marker = null;
                const oldLatitude =
                    document.getElementById('latitude').value;
                const oldLongitude =
                    document.getElementById('longitude').value;
                if (oldLatitude && oldLongitude) {
                    marker = L.marker([
                        parseFloat(oldLatitude),
                        parseFloat(oldLongitude)
                    ]).addTo(map);
                    map.setView([
                        parseFloat(oldLatitude),
                        parseFloat(oldLongitude)
                    ], 15);
                }
                map.on('click', function(e) {
                    const latitude = e.latlng.lat;
                    const longitude = e.latlng.lng;
                    document.getElementById('latitude').value =
                        latitude.toFixed(7);
                    document.getElementById('longitude').value =
                        longitude.toFixed(7);
                    if (marker !== null) {
                        map.removeLayer(marker);
                    }
                    marker = L.marker([
                        latitude,
                        longitude
                    ]).addTo(map);
                    marker.bindPopup(
                        '<b>Lokasi Kejadian</b><br>' +
                        'Latitude: ' + latitude.toFixed(7) +
                        '<br>' +
                        'Longitude: ' + longitude.toFixed(7)
                    ).openPopup();
                });
            });
        </script>
    @endpush
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const eventSelect = document.getElementById('event_id');
                const incidentSelect = document.getElementById('incident_id');
                const spotSelect = document.getElementById('spot_id');
                const incidentOptions = Array.from(
                    incidentSelect.querySelectorAll('option[data-event]')
                );
                const spotOptions = Array.from(
                    spotSelect.querySelectorAll('option[data-incident]')
                );
                eventSelect.addEventListener('change', function() {
                    const eventId = this.value;
                    incidentSelect.value = '';
                    incidentOptions.forEach(function(option) {
                        if (option.dataset.event === eventId) {
                            option.style.display = '';
                        } else {
                            option.style.display = 'none';
                        }
                    });
                    spotSelect.value = '';
                    spotOptions.forEach(function(option) {
                        option.style.display = 'none';
                    });
                });
                incidentSelect.addEventListener('change', function() {
                    const incidentId = this.value;
                    spotSelect.value = '';
                    spotOptions.forEach(function(option) {
                        if (option.dataset.incident === incidentId) {
                            option.style.display = '';
                        } else {
                            option.style.display = 'none';
                        }
                    });
                });
                if (eventSelect.value) {
                    const eventId = eventSelect.value;
                    incidentOptions.forEach(function(option) {
                        if (option.dataset.event === eventId) {
                            option.style.display = '';
                        } else {
                            option.style.display = 'none';
                        }
                    });
                }
                if (incidentSelect.value) {
                    const incidentId = incidentSelect.value;
                    spotOptions.forEach(function(option) {
                        if (option.dataset.incident === incidentId) {
                            option.style.display = '';
                        } else {
                            option.style.display = 'none';
                        }
                    });
                }
            });
        </script>
    @endpush
@endsection
