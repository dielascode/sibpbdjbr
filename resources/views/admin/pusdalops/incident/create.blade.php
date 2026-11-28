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
                    Pilih kecamatan terlebih dahulu, peta akan otomatis diarahkan ke kecamatan tersebut.
                    Lalu klik pada peta untuk menentukan lokasi kejadian.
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
    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    @endpush
    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

        {{-- ===================== SCRIPT 1: PETA ===================== --}}
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const defaultLatitude = -8.172357;
                const defaultLongitude = 113.700936;
                const defaultZoom = 10;
                const subdistrictZoom = 12;

                const latInput = document.getElementById('latitude');
                const lngInput = document.getElementById('longitude');

                const map = L.map('map').setView(
                    [defaultLatitude, defaultLongitude],
                    defaultZoom
                );
                L.tileLayer(
                    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap contributors'
                    }
                ).addTo(map);

                let marker = null;

                // Titik lama (mode edit / old input setelah gagal validasi)
                const oldLatitude = latInput.value;
                const oldLongitude = lngInput.value;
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
                    latInput.value = latitude.toFixed(7);
                    lngInput.value = longitude.toFixed(7);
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

                // API sederhana agar script dropdown bisa mengendalikan peta
                window.incidentMap = {
                    // Hapus pin dan kosongkan input koordinat kejadian
                    clearPin: function() {
                        if (marker !== null) {
                            map.removeLayer(marker);
                            marker = null;
                        }
                        map.closePopup();
                        latInput.value = '';
                        lngInput.value = '';
                    },
                    // Arahkan peta ke pusat kecamatan; fallback ke tampilan default
                    focusSubdistrict: function(lat, lng) {
                        const latitude = parseFloat(lat);
                        const longitude = parseFloat(lng);

                        if (!isNaN(latitude) && !isNaN(longitude)) {
                            map.flyTo([latitude, longitude], subdistrictZoom, {
                                duration: 1.2
                            });
                        } else {
                            map.flyTo([defaultLatitude, defaultLongitude], defaultZoom, {
                                duration: 1
                            });
                        }
                    },
                    hasPin: function() {
                        return latInput.value !== '' && lngInput.value !== '';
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

                    searchVillage.disabled = false;
                    searchVillage.placeholder = '-- Ketik / Pilih Desa --';
                    filterVillages(item.dataset.id);
                    villageList.classList.remove('hidden');
                }

                function selectVillage(item) {
                    searchVillage.value = item.dataset.name;
                    hiddenVillage.value = item.dataset.id;
                    searchVillage.setCustomValidity('');
                    villageList.classList.add('hidden');
                }

                searchSubdistrict.addEventListener('focus', function () {
                    subdistrictList.classList.remove('hidden');
                });

                searchSubdistrict.addEventListener('input', function () {
                    const searchTerm = this.value.toLowerCase().trim();

                    if (hiddenSubdistrict.value) {
                        hiddenSubdistrict.value = '';
                        resetVillageSelection();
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
                });

                villageItems.forEach(function (item) {
                    item.addEventListener('click', function () {
                        selectVillage(item);
                    });
                });

                document.addEventListener('click', function (event) {
                    if (!subdistrictWrapper.contains(event.target)) {
                        subdistrictList.classList.add('hidden');

                        const selectedSubdistrict = subdistrictItems.find(function (item) {
                            return item.dataset.id === hiddenSubdistrict.value;
                        });
                        searchSubdistrict.value = selectedSubdistrict ? selectedSubdistrict.dataset.name : '';
                        searchSubdistrict.setCustomValidity('');
                    }

                    if (!villageWrapper.contains(event.target) && !subdistrictWrapper.contains(event.target)) {
                        villageList.classList.add('hidden');

                        const selectedVillage = villageItems.find(function (item) {
                            return item.dataset.id === hiddenVillage.value;
                        });
                        searchVillage.value = selectedVillage ? selectedVillage.dataset.name : '';
                        searchVillage.setCustomValidity('');
                    }
                });

                // ===== Inisialisasi saat halaman dibuka (mode edit / old input) =====
                const selectedSubdistrict = subdistrictItems.find(function (item) {
                    return item.dataset.id === hiddenSubdistrict.value;
                });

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

                    // Jika belum ada pin (misal gagal validasi tanpa koordinat),
                    // arahkan peta ke kecamatan terpilih. Jika sudah ada pin, biarkan.
                    if (window.incidentMap && !window.incidentMap.hasPin()) {
                        window.incidentMap.focusSubdistrict(
                            selectedSubdistrict.dataset.lat,
                            selectedSubdistrict.dataset.lng
                        );
                    }
                } else {
                    hiddenSubdistrict.value = '';
                    searchSubdistrict.value = '';
                    searchSubdistrict.setCustomValidity('');
                    resetVillageSelection();
                }
            });
        </script>
    @endpush
@endsection