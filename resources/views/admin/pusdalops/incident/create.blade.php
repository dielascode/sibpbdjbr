@extends('layouts.app')
@section('content')
    <x-common.page-breadcrumb pageTitle="{{ isset($incidentReport) ? 'Edit Kejadian' : 'Tambah Kejadian' }}" />
    <x-common.component-card title="{{ isset($incidentReport) ? 'Edit Data Kejadian' : 'Tambah Data Kejadian' }}">
        <form
            action="{{ isset($incidentReport) ? route('incident_reports.update', $incidentReport->id) : route('incident_reports.store') }}"
            method="POST">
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
                        <input type="date" name="date" id="date"
                            value="{{ old('date', $incidentReport->date ?? date('Y-m-d')) }}" required
                            max="{{ date('Y-m-d') }}"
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
                                <option value="{{ $event->id }}"
                                    {{ old('event_id', $incidentReport->event_id ?? null) == $event->id ? 'selected' : '' }}>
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
                            Jenis Bencana Per Titik
                        </label>
                        <select name="spot_id" id="spot_id" required
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            <option value="">-- Pilih Jenis Bencana Per Titik --</option>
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
                    <div class="relative" id="kecamatan-wrapper">
                        <label for="search_subdistrict"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Kecamatan
                        </label>
                        <input type="hidden" name="subdistrict_id" id="hidden_subdistrict_id"
                            value="{{ old('subdistrict_id', $incidentReport->subdistrict_id ?? '') }}">
                        <input type="text" id="search_subdistrict" autocomplete="off" required
                            placeholder="-- Ketik / Pilih Kecamatan --"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('subdistrict_id') border-red-500 @enderror">
                        @error('subdistrict_id')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                        <ul id="subdistrict_list"
                            class="absolute z-50 mt-1 hidden max-h-60 w-full overflow-y-auto rounded-lg border border-gray-300 bg-white shadow-lg dark:border-gray-700 dark:bg-gray-900">
                            @foreach ($subdistricts as $subdistrict)
                                <li data-id="{{ $subdistrict->id }}" data-name="{{ $subdistrict->name }}"
                                    data-lat="{{ $subdistrict->center_latitude }}"
                                    data-lng="{{ $subdistrict->center_longitude }}"
                                    class="cursor-pointer px-4 py-2.5 text-sm text-gray-800 transition-colors hover:bg-gray-100 dark:text-white/90 dark:hover:bg-gray-800">
                                    {{ $subdistrict->name }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="relative" id="desa-wrapper">
                        <label for="search_village"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Desa
                        </label>
                        <input type="hidden" name="village_id" id="hidden_village_id"
                            value="{{ old('village_id', $incidentReport->village_id ?? '') }}">
                        <input type="text" id="search_village" autocomplete="off" required
                            placeholder="-- Pilih Kecamatan Terlebih Dahulu --" disabled
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 disabled:cursor-not-allowed disabled:bg-gray-100 dark:disabled:bg-gray-800/50 @error('village_id') border-red-500 @enderror">
                        @error('village_id')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                        <ul id="village_list"
                            class="absolute z-50 mt-1 hidden max-h-60 w-full overflow-y-auto rounded-lg border border-gray-300 bg-white shadow-lg dark:border-gray-700 dark:bg-gray-900">
                            @foreach ($villages as $village)
                                <li data-id="{{ $village->id }}" data-name="{{ $village->name }}"
                                    data-subdistrict-id="{{ $village->subdistrict_id }}"
                                    data-lat="{{ $village->center_latitude }}" data-lng="{{ $village->center_longitude }}"
                                    class="hidden cursor-pointer px-4 py-2.5 text-sm text-gray-800 transition-colors hover:bg-gray-100 dark:text-white/90 dark:hover:bg-gray-800">
                                    {{ $village->name }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        <label for="hamlet" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Dusun
                        </label>
                        <input type="text" name="hamlet" id="hamlet"
                            value="{{ old('hamlet', $incidentReport->hamlet ?? '') }}" maxlength="100" required
                            placeholder="Contoh: Krajan"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        @error('hamlet')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="street" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Jalan
                        </label>
                        <input type="text" name="street" id="street"
                            value="{{ old('street', $incidentReport->street ?? '') }}" maxlength="255" required
                            placeholder="Contoh: Jl. Raya Jember"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        @error('street')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="rt" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            RT
                        </label>
                        <input type="text" name="rt" id="rt"
                            value="{{ old('rt', $incidentReport->rt ?? '') }}" maxlength="5" required
                            placeholder="Contoh: 001"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        @error('rt')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="rw" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            RW
                        </label>
                        <input type="text" name="rw" id="rw"
                            value="{{ old('rw', $incidentReport->rw ?? '') }}" maxlength="5" required
                            placeholder="Contoh: 002"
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
                <p class="mb-3 text-sm text-gray-500 dark:text-gray-400">
                    Pilih kecamatan lalu desa, peta akan otomatis diarahkan ke wilayah tersebut.
                    Setelah itu klik pada peta untuk menentukan titik kejadian.
                </p>
                <div id="map-context"
                    class="mb-3 hidden items-center gap-2 rounded-lg bg-blue-50 px-4 py-2 text-sm font-medium text-blue-700 dark:bg-blue-500/10 dark:text-blue-300">
                    <span>📍</span>
                    <span id="map-context-text"></span>
                </div>
                <div id="map" class="h-[450px] w-full rounded-lg border border-gray-300 dark:border-gray-700"></div>
                <div id="map-warning"
                    class="mt-3 hidden rounded-lg border border-yellow-300 bg-yellow-50 px-4 py-2 text-sm text-yellow-800 dark:border-yellow-500/30 dark:bg-yellow-500/10 dark:text-yellow-300">
                </div>
                <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label for="latitude" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Latitude
                        </label>
                        <input type="text" name="latitude" id="latitude"
                            value="{{ old('latitude', $incidentReport->latitude ?? '') }}" readonly required
                            placeholder="Klik lokasi pada peta"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-gray-100 px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-white/90">
                        @error('latitude')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="longitude" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Longitude
                        </label>
                        <input type="text" name="longitude" id="longitude"
                            value="{{ old('longitude', $incidentReport->longitude ?? '') }}" readonly required
                            placeholder="Klik lokasi pada peta"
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
                </div>
            </div>
            <div class="flex justify-end gap-3 border-t border-gray-200 pt-5 dark:border-gray-700">
                <a href="{{ route('incident_reports.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/[0.03]">
                    Batal
                </a>
                <button type="submit"
                    class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg">
                    {{ isset($incidentReport) ? 'Perbarui Kejadian' : 'Simpan Kejadian' }}
                </button>
            </div>
        </form>
    </x-common.component-card>
       @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

        {{-- ===================== SCRIPT 1: PETA ===================== --}}
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const defaultLatitude = -8.172357;
                const defaultLongitude = 113.700936;
                const defaultZoom = 10;
                const subdistrictZoom = 12;
                const villageZoom = 15;
                const fallbackVillageZoom = 13;

                const latInput = document.getElementById('latitude');
                const lngInput = document.getElementById('longitude');
                const contextBox = document.getElementById('map-context');
                const contextText = document.getElementById('map-context-text');
                const warningBox = document.getElementById('map-warning');

                const map = L.map('map').setView([defaultLatitude, defaultLongitude], defaultZoom);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);

                let marker = null;
                let reference = null; // {lat, lng, radiusKm, label}

                function toNumber(v) {
                    const n = parseFloat(v);
                    return isNaN(n) ? null : n;
                }

                function distanceKm(lat1, lng1, lat2, lng2) {
                    const R = 6371;
                    const rad = Math.PI / 180;
                    const dLat = (lat2 - lat1) * rad;
                    const dLng = (lng2 - lng1) * rad;
                    const a = Math.sin(dLat / 2) ** 2 +
                        Math.cos(lat1 * rad) * Math.cos(lat2 * rad) * Math.sin(dLng / 2) ** 2;
                    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                }

                function hideWarning() {
                    warningBox.classList.add('hidden');
                    warningBox.textContent = '';
                }

                function checkDistance(lat, lng) {
                    hideWarning();
                    if (!reference) return;

                    const d = distanceKm(reference.lat, reference.lng, lat, lng);
                    if (d > reference.radiusKm) {
                        warningBox.textContent =
                            'Perhatian: titik yang dipilih berjarak ±' + d.toFixed(1) +
                            ' km dari pusat ' + reference.label +
                            '. Pastikan lokasi sudah benar.';
                        warningBox.classList.remove('hidden');
                    }
                }

                // Titik lama (mode edit / old input setelah gagal validasi)
                if (latInput.value && lngInput.value) {
                    const oldLat = parseFloat(latInput.value);
                    const oldLng = parseFloat(lngInput.value);
                    marker = L.marker([oldLat, oldLng]).addTo(map);
                    map.setView([oldLat, oldLng], 15);
                }

                map.on('click', function (e) {
                    const latitude = e.latlng.lat;
                    const longitude = e.latlng.lng;
                    latInput.value = latitude.toFixed(7);
                    lngInput.value = longitude.toFixed(7);

                    if (marker !== null) {
                        map.removeLayer(marker);
                    }
                    marker = L.marker([latitude, longitude]).addTo(map);
                    marker.bindPopup(
                        '<b>Lokasi Kejadian</b><br>' +
                        'Latitude: ' + latitude.toFixed(7) + '<br>' +
                        'Longitude: ' + longitude.toFixed(7)
                    ).openPopup();

                    checkDistance(latitude, longitude);
                });

                // API agar script dropdown bisa mengendalikan peta
                window.incidentMap = {
                    clearPin: function () {
                        if (marker !== null) {
                            map.removeLayer(marker);
                            marker = null;
                        }
                        map.closePopup();
                        latInput.value = '';
                        lngInput.value = '';
                        hideWarning();
                    },

                    hasPin: function () {
                        return latInput.value !== '' && lngInput.value !== '';
                    },

                    // Zoom ke pusat kecamatan; fallback ke tampilan default Jember
                    focusSubdistrict: function (lat, lng) {
                        const la = toNumber(lat);
                        const lo = toNumber(lng);
                        if (la !== null && lo !== null) {
                            map.flyTo([la, lo], subdistrictZoom, { duration: 1.2 });
                        } else {
                            map.flyTo([defaultLatitude, defaultLongitude], defaultZoom, { duration: 1 });
                        }
                    },

                    // Zoom ke desa; jika koordinat desa kosong, fallback ke kecamatan
                    focusVillage: function (lat, lng, subLat, subLng) {
                        const la = toNumber(lat);
                        const lo = toNumber(lng);
                        if (la !== null && lo !== null) {
                            map.flyTo([la, lo], villageZoom, { duration: 1.2 });
                            return;
                        }
                        const sLa = toNumber(subLat);
                        const sLo = toNumber(subLng);
                        if (sLa !== null && sLo !== null) {
                            map.flyTo([sLa, sLo], fallbackVillageZoom, { duration: 1 });
                        }
                    },

                    // Label "Kec. X › Desa Y" di atas peta
                    setContext: function (text) {
                        if (text) {
                            contextText.textContent = text;
                            contextBox.classList.remove('hidden');
                            contextBox.classList.add('flex');
                        } else {
                            contextBox.classList.add('hidden');
                            contextBox.classList.remove('flex');
                            contextText.textContent = '';
                        }
                    },

                    // Titik acuan untuk peringatan jarak (null = nonaktif)
                    setReference: function (lat, lng, radiusKm, label) {
                        const la = toNumber(lat);
                        const lo = toNumber(lng);
                        reference = (la !== null && lo !== null)
                            ? { lat: la, lng: lo, radiusKm: radiusKm, label: label }
                            : null;
                        hideWarning();
                    }
                };
            });
        </script>
    @endpush
    @push('scripts')
        {{-- ===================== SCRIPT 2: DROPDOWN KECAMATAN & DESA ===================== --}}
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const subdistrictWrapper = document.getElementById('kecamatan-wrapper');
                const searchSubdistrict = document.getElementById('search_subdistrict');
                const hiddenSubdistrict = document.getElementById('hidden_subdistrict_id');
                const subdistrictList = document.getElementById('subdistrict_list');
                const subdistrictItems = Array.from(subdistrictList.querySelectorAll('li'));

                const villageWrapper = document.getElementById('desa-wrapper');
                const searchVillage = document.getElementById('search_village');
                const hiddenVillage = document.getElementById('hidden_village_id');
                const villageList = document.getElementById('village_list');
                const villageItems = Array.from(villageList.querySelectorAll('li'));

                const SUBDISTRICT_RADIUS_KM = 15;
                const VILLAGE_RADIUS_KM = 5;

                function findSubdistrictItem(id) {
                    return subdistrictItems.find(function (item) { return item.dataset.id === id; });
                }

                function findVillageItem(id) {
                    return villageItems.find(function (item) { return item.dataset.id === id; });
                }

                // Perbarui label konteks + titik acuan peringatan jarak
                // (tidak menggerakkan peta)
                function updateMapContext() {
                    if (!window.incidentMap) return;

                    const sub = findSubdistrictItem(hiddenSubdistrict.value);
                    const vil = hiddenVillage.value ? findVillageItem(hiddenVillage.value) : null;

                    if (!sub) {
                        window.incidentMap.setContext('');
                        window.incidentMap.setReference(null, null, 0, '');
                        return;
                    }

                    let label = 'Kec. ' + sub.dataset.name;
                    if (vil) {
                        label += ' › Desa ' + vil.dataset.name;
                    }
                    window.incidentMap.setContext(label);

                    if (vil && vil.dataset.lat && vil.dataset.lng) {
                        window.incidentMap.setReference(
                            vil.dataset.lat, vil.dataset.lng, VILLAGE_RADIUS_KM, 'Desa ' + vil.dataset.name
                        );
                    } else {
                        window.incidentMap.setReference(
                            sub.dataset.lat, sub.dataset.lng, SUBDISTRICT_RADIUS_KM, 'Kecamatan ' + sub.dataset.name
                        );
                    }
                }

                function filterSubdistricts(searchTerm = '') {
                    subdistrictItems.forEach(function (item) {
                        item.classList.toggle(
                            'hidden',
                            !item.dataset.name.toLowerCase().includes(searchTerm)
                        );
                    });
                }

                function filterVillages(subdistrictId, searchTerm = '') {
                    villageItems.forEach(function (item) {
                        const belongsToSubdistrict = item.dataset.subdistrictId === subdistrictId;
                        const matchesSearch = item.dataset.name.toLowerCase().includes(searchTerm);

                        item.classList.toggle('hidden', !belongsToSubdistrict || !matchesSearch);
                    });
                }

                function resetVillageSelection() {
                    searchVillage.value = '';
                    hiddenVillage.value = '';
                    searchVillage.disabled = true;
                    searchVillage.placeholder = '-- Pilih Kecamatan Terlebih Dahulu --';
                    searchVillage.setCustomValidity('');
                    villageList.classList.add('hidden');
                    filterVillages('');
                }

                function selectSubdistrict(item) {
                    const hasChanged = hiddenSubdistrict.value !== item.dataset.id;

                    searchSubdistrict.value = item.dataset.name;
                    hiddenSubdistrict.value = item.dataset.id;
                    searchSubdistrict.setCustomValidity('');
                    subdistrictList.classList.add('hidden');

                    if (hasChanged) {
                        resetVillageSelection();

                        // Kecamatan berubah: buang pin lama, arahkan peta ke kecamatan baru
                        if (window.incidentMap) {
                            window.incidentMap.clearPin();
                            window.incidentMap.focusSubdistrict(item.dataset.lat, item.dataset.lng);
                        }
                    }

                    updateMapContext();

                    searchVillage.disabled = false;
                    searchVillage.placeholder = '-- Ketik / Pilih Desa --';
                    filterVillages(item.dataset.id);
                    villageList.classList.remove('hidden');
                }

                function selectVillage(item) {
                    const hasChanged = hiddenVillage.value !== item.dataset.id;

                    searchVillage.value = item.dataset.name;
                    hiddenVillage.value = item.dataset.id;
                    searchVillage.setCustomValidity('');
                    villageList.classList.add('hidden');

                    if (hasChanged && window.incidentMap) {
                        // Desa berubah: buang pin lama, zoom ke desa (fallback ke kecamatan)
                        const sub = findSubdistrictItem(hiddenSubdistrict.value);
                        window.incidentMap.clearPin();
                        window.incidentMap.focusVillage(
                            item.dataset.lat,
                            item.dataset.lng,
                            sub ? sub.dataset.lat : null,
                            sub ? sub.dataset.lng : null
                        );
                    }

                    updateMapContext();
                }

                searchSubdistrict.addEventListener('focus', function () {
                    subdistrictList.classList.remove('hidden');
                });

                searchSubdistrict.addEventListener('input', function () {
                    const searchTerm = this.value.toLowerCase().trim();

                    if (hiddenSubdistrict.value) {
                        hiddenSubdistrict.value = '';
                        resetVillageSelection();
                        updateMapContext();
                    }

                    searchSubdistrict.setCustomValidity(
                        searchTerm ? 'Pilih kecamatan dari daftar.' : ''
                    );
                    filterSubdistricts(searchTerm);
                    subdistrictList.classList.remove('hidden');
                });

                subdistrictItems.forEach(function (item) {
                    item.addEventListener('click', function () {
                        selectSubdistrict(item);
                    });
                });

                searchVillage.addEventListener('focus', function () {
                    if (!this.disabled) {
                        filterVillages(hiddenSubdistrict.value, this.value.toLowerCase().trim());
                        villageList.classList.remove('hidden');
                    }
                });

                searchVillage.addEventListener('input', function () {
                    hiddenVillage.value = '';
                    this.setCustomValidity(this.value ? 'Pilih desa dari daftar.' : '');
                    filterVillages(hiddenSubdistrict.value, this.value.toLowerCase().trim());
                    villageList.classList.remove('hidden');
                    updateMapContext();
                });

                villageItems.forEach(function (item) {
                    item.addEventListener('click', function () {
                        selectVillage(item);
                    });
                });

                document.addEventListener('click', function (event) {
                    if (!subdistrictWrapper.contains(event.target)) {
                        subdistrictList.classList.add('hidden');

                        const selectedSubdistrict = findSubdistrictItem(hiddenSubdistrict.value);
                        searchSubdistrict.value = selectedSubdistrict ? selectedSubdistrict.dataset.name : '';
                        searchSubdistrict.setCustomValidity('');
                    }

                    if (!villageWrapper.contains(event.target) && !subdistrictWrapper.contains(event.target)) {
                        villageList.classList.add('hidden');

                        const selectedVillage = findVillageItem(hiddenVillage.value);
                        searchVillage.value = selectedVillage ? selectedVillage.dataset.name : '';
                        searchVillage.setCustomValidity('');
                    }
                });

                // ===== Inisialisasi saat halaman dibuka (mode edit / old input) =====
                const selectedSubdistrict = findSubdistrictItem(hiddenSubdistrict.value);

                if (selectedSubdistrict) {
                    searchSubdistrict.value = selectedSubdistrict.dataset.name;
                    searchSubdistrict.setCustomValidity('');
                    searchVillage.disabled = false;
                    searchVillage.placeholder = '-- Ketik / Pilih Desa --';
                    filterVillages(selectedSubdistrict.dataset.id);

                    const selectedVillage = villageItems.find(function (item) {
                        return item.dataset.id === hiddenVillage.value &&
                            item.dataset.subdistrictId === selectedSubdistrict.dataset.id;
                    });

                    if (selectedVillage) {
                        searchVillage.value = selectedVillage.dataset.name;
                        searchVillage.setCustomValidity('');
                    } else {
                        hiddenVillage.value = '';
                    }

                    updateMapContext();

                    // Jika belum ada pin, arahkan peta ke desa/kecamatan terpilih.
                    // Jika sudah ada pin (mode edit), biarkan peta fokus ke pin.
                    if (window.incidentMap && !window.incidentMap.hasPin()) {
                        if (selectedVillage) {
                            window.incidentMap.focusVillage(
                                selectedVillage.dataset.lat,
                                selectedVillage.dataset.lng,
                                selectedSubdistrict.dataset.lat,
                                selectedSubdistrict.dataset.lng
                            );
                        } else {
                            window.incidentMap.focusSubdistrict(
                                selectedSubdistrict.dataset.lat,
                                selectedSubdistrict.dataset.lng
                            );
                        }
                    }
                } else {
                    hiddenSubdistrict.value = '';
                    searchSubdistrict.value = '';
                    searchSubdistrict.setCustomValidity('');
                    resetVillageSelection();
                    updateMapContext();
                }
            });
        </script>
    @endpush
    @endsection
