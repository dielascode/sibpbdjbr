@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Ekspor Laporan Pusdalops" />

    <div class="mx-auto max-w-5xl space-y-6">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">
            <div class="mb-6">
                <h1 class="text-xl font-semibold text-gray-800 dark:text-white">
                    Ekspor Laporan Kejadian Pusdalops
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Pilih filter sesuai data kejadian. Kosongkan filter untuk menyertakan seluruh data.
                    PDF memuat informasi kejadian, lokasi, dampak, korban, dan tindak lanjut yang sudah tercatat.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-400">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pusdalops.incident_reports.export.process') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <h2 class="mb-4 text-base font-semibold text-gray-800 dark:text-white">Periode</h2>
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <div class="md:col-span-2">
                            <label for="period" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Pilih periode laporan
                            </label>
                            <div class="relative">
                                <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-500 dark:text-gray-400"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z" />
                                </svg>
                                <select id="period" name="period"
                                    class="h-11 w-full appearance-none rounded-lg border border-gray-300 bg-white py-2.5 pl-11 pr-10 text-sm text-gray-800 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                    <option value="custom" @selected(old('period', 'custom') === 'custom')>
                                        Pilih tanggal sendiri
                                    </option>
                                    @foreach ($periods as $period)
                                        <option value="{{ $period['start_date'] }}|{{ $period['end_date'] }}"
                                            data-start="{{ $period['start_date'] }}" data-end="{{ $period['end_date'] }}"
                                            @selected(old('period') === $period['start_date'].'|'.$period['end_date'])>
                                            {{ $period['label'] }}
                                        </option>
                                    @endforeach
                                    <option value="all" @selected(old('period') === 'all')>Semua periode</option>
                                </select>
                                <svg class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500 dark:text-gray-400"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="m6 9 6 6 6-6" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div id="custom-date-range" class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">
                        <div>
                            <label for="start_date" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Dari tanggal
                            </label>
                            <input type="date" name="start_date" id="start_date"
                                value="{{ old('start_date') }}" required
                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            @error('start_date')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="end_date" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Sampai tanggal
                            </label>
                            <input type="date" name="end_date" id="end_date"
                                value="{{ old('end_date') }}" required
                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            @error('end_date')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div>
                    <h2 class="mb-4 text-base font-semibold text-gray-800 dark:text-white">Filter Data Kejadian</h2>
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                        <div>
                            <label for="event_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Jenis kejadian
                            </label>
                            <select name="event_id" id="event_id"
                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                <option value="">Semua jenis kejadian</option>
                                @foreach ($events as $event)
                                    <option value="{{ $event->id }}" @selected(old('event_id') == $event->id)>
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
                                Jenis insiden
                            </label>
                            <select name="incident_id" id="incident_id"
                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                <option value="">Semua jenis insiden</option>
                                @foreach ($incidents as $incident)
                                    <option value="{{ $incident->id }}" @selected(old('incident_id') == $incident->id)>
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
                                Lokasi kejadian
                            </label>
                            <select name="spot_id" id="spot_id"
                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                <option value="">Semua lokasi</option>
                                @foreach ($spots as $spot)
                                    <option value="{{ $spot->id }}" @selected(old('spot_id') == $spot->id)>
                                        {{ $spot->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('spot_id')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="subdistrict_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Kecamatan
                            </label>
                            <select name="subdistrict_id" id="subdistrict_id"
                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                <option value="">Semua kecamatan</option>
                                @foreach ($subdistricts as $subdistrict)
                                    <option value="{{ $subdistrict->id }}" @selected(old('subdistrict_id') == $subdistrict->id)>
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
                            <select name="village_id" id="village_id"
                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                <option value="">Semua desa</option>
                                @foreach ($villages as $village)
                                    <option value="{{ $village->id }}" @selected(old('village_id') == $village->id)>
                                        {{ $village->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('village_id')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="status_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Status kejadian
                            </label>
                            <select name="status_id" id="status_id"
                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                <option value="">Semua status</option>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->id }}" @selected(old('status_id') == $status->id)>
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

                <div class="flex flex-col gap-3 border-t border-gray-200 pt-5 dark:border-gray-800 sm:flex-row sm:justify-end">
                    <a href="{{ route('incident_reports.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/[0.06]">
                        Kembali ke data kejadian
                    </a>
                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-3 focus:ring-blue-500/20">
                        Buat &amp; Unduh PDF
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const periodSelect = document.getElementById('period');
            const dateRange = document.getElementById('custom-date-range');
            const startDate = document.getElementById('start_date');
            const endDate = document.getElementById('end_date');

            const updatePeriod = () => {
                const selectedOption = periodSelect.selectedOptions[0];
                const isAll = selectedOption.value === 'all';

                startDate.disabled = isAll;
                endDate.disabled = isAll;
                startDate.required = !isAll;
                endDate.required = !isAll;

                if (selectedOption.dataset.start && selectedOption.dataset.end) {
                    startDate.value = selectedOption.dataset.start;
                    endDate.value = selectedOption.dataset.end;
                } else if (isAll) {
                    startDate.value = '';
                    endDate.value = '';
                }
            };

            periodSelect.addEventListener('change', updatePeriod);
            startDate.addEventListener('change', () => {
                periodSelect.value = 'custom';
            });
            endDate.addEventListener('change', () => {
                periodSelect.value = 'custom';
            });
            updatePeriod();
        })();
    </script>
@endpush
