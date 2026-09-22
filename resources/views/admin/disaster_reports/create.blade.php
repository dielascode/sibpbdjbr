@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Tambah Laporan Bencana" />

    <x-common.component-card title="Tambah Laporan Bencana">
        <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Kategori Bencana
                    </label>

                    <select name="disaster_id" required
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="">Pilih Kategori Bencana</option>
                        @foreach ($disaster as $disasters)
                            <option value="{{ $disasters->id }}">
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
                            <option value="{{ $subdistricts->id }}">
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
                            <option value="{{ $villages->id }}">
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
                        Klik pada peta untuk menentukan lokasi kejadian bencana.
                    </p>

                    <div id="map" class="w-full h-[400px] rounded-lg border border-gray-300">
                    </div>

                    <div class="mt-4">
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">
                            Latitude
                        </label>

                        <input type="text" id="latitude" name="latitude" value="{{ old('latitude') }}" readonly
                            class="h-11 w-full rounded-lg border border-gray-300 bg-gray-100 px-4 py-2.5 text-sm">
                    </div>

                    <div class="mt-4">
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">
                            Longitude
                        </label>
                        <input type="text" id="longitude" name="longitude" value="{{ old('longitude') }}" readonly
                            class="h-11 w-full rounded-lg border border-gray-300 bg-gray-100 px-4 py-2.5 text-sm">
                    </div>
                </div>


                {{-- Nama --}}
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Alamat Lengkap
                    </label>
                    <input type="text" name="address" value="{{ old('address') }}" maxlength="255"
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

                    <input type="file" name="files[]" multiple accept="image/*"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">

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
                    <input type="text" name="chronology" value="{{ old('chronology') }}"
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
                    <input type="date" name="date_time" required minlength="8"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                    @error('date_time')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Magnitudo
                    </label>
                    <input type="number" name="magnitude" value="{{ old('magnitude') }}" maxlength="255"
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
                    <input type="text" name="duration" value="{{ old('duration') }}" maxlength="255"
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
                        <option value="menunggu">
                            Menunggu
                        </option>
                        <option value="diproses">
                            Diproses
                        </option>
                        <option value="selesai">
                            Selesai
                        </option>
                    </select>

                    @error('status')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Button --}}
            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('logistik.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/[0.03]">
                    Batal
                </a>

                <button type="submit"
                    class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
                    Simpan
                </button>
            </div>
        </form>
    </x-common.component-card>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const map = L.map('map').setView([-8.1724, 113.7009], 12);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            let marker = null;

            map.on('click', function(e) {

                const latitude = e.latlng.lat;
                const longitude = e.latlng.lng;

                document.getElementById('latitude').value = latitude;
                document.getElementById('longitude').value = longitude;

                if (marker) {
                    marker.setLatLng(e.latlng);
                } else {
                    marker = L.marker(e.latlng).addTo(map);
                }

                marker.bindPopup(
                    `<b>Lokasi Kejadian</b><br>
                Latitude: ${latitude}<br>
                Longitude: ${longitude}`
                ).openPopup();
            });

            setTimeout(function() {
                map.invalidateSize();
            }, 200);

        });
    </script>
@endsection
