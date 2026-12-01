@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-5xl space-y-6">
        <x-common.page-breadcrumb pageTitle="Ekspor Laporan Pusdalops" />

        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]">
            <!-- Header Banner -->
            <div class="border-b border-gray-200 bg-gradient-to-r from-brand-50/80 via-white to-white p-6 dark:border-gray-800 dark:from-brand-500/10 dark:via-gray-900 dark:to-gray-900">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-start gap-4">
                        <div class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-brand-500 text-white shadow-sm">
                            <svg class="size-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2Z" />
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-xl font-semibold text-gray-800 dark:text-white/90">
                                Ekspor Laporan Kejadian Pusdalops
                            </h1>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                Tentukan rentang tanggal dan filter wilayah/kejadian. Dokumen PDF akan terbuka di tab baru agar Anda dapat memeriksanya terlebih dahulu sebelum mengunduh.
                            </p>
                        </div>
                    </div>

                    <a href="{{ route('incident_reports.index') }}"
                        class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/[0.05]">
                        <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Kembali ke data kejadian
                    </a>
                </div>
            </div>

            <div class="p-6">
                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-400">
                        <p class="mb-1 font-semibold">Periksa kembali filter yang dimasukkan:</p>
                        <ul class="list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div id="client-date-error" class="mb-6 hidden rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-400">
                    Tanggal akhir tidak boleh lebih awal dari tanggal mulai.
                </div>

                <form action="{{ route('pusdalops.incident_reports.export.process') }}" method="GET" target="_blank" id="export-filter-form" class="space-y-8">
                    <!-- Bagian 1: Rentang Tanggal -->
                    <div class="rounded-xl border border-gray-200/80 bg-gray-50/50 p-5 dark:border-gray-800 dark:bg-white/[0.02]">
                        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5">
                                <span class="flex size-7 items-center justify-center rounded-lg bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z" />
                                    </svg>
                                </span>
                                <div>
                                    <h2 class="text-base font-semibold text-gray-800 dark:text-white/90">Rentang Tanggal Kejadian</h2>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Kosongkan kedua tanggal jika ingin menyertakan seluruh riwayat kejadian.</p>
                                </div>
                            </div>

                            <button type="button" id="clear-dates-btn"
                                class="text-xs font-medium text-brand-600 hover:text-brand-700 hover:underline dark:text-brand-400">
                                Kosongkan Tanggal
                            </button>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                            <div>
                                <label for="start_date" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Dari Tanggal
                                </label>
                                <div class="relative">
                                    <input type="date" name="start_date" id="start_date"
                                        value="{{ old('start_date') }}"
                                        class="h-11 w-full rounded-lg border border-gray-300 bg-white py-2.5 pl-4 pr-12 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-none focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 [&::-webkit-calendar-picker-indicator]:opacity-0">
                                    <button type="button" id="start-date-picker" aria-label="Pilih tanggal mulai"
                                        class="absolute inset-y-0 right-0 inline-flex w-11 items-center justify-center rounded-r-lg text-gray-500 hover:bg-gray-100 focus:outline-none dark:text-gray-400 dark:hover:bg-white/[0.06]">
                                        <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z" />
                                        </svg>
                                    </button>
                                </div>
                                @error('start_date')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="end_date" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Hingga Tanggal
                                </label>
                                <div class="relative">
                                    <input type="date" name="end_date" id="end_date"
                                        value="{{ old('end_date') }}"
                                        class="h-11 w-full rounded-lg border border-gray-300 bg-white py-2.5 pl-4 pr-12 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-none focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 [&::-webkit-calendar-picker-indicator]:opacity-0">
                                    <button type="button" id="end-date-picker" aria-label="Pilih tanggal akhir"
                                        class="absolute inset-y-0 right-0 inline-flex w-11 items-center justify-center rounded-r-lg text-gray-500 hover:bg-gray-100 focus:outline-none dark:text-gray-400 dark:hover:bg-white/[0.06]">
                                        <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z" />
                                        </svg>
                                    </button>
                                </div>
                                @error('end_date')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Bagian 2: Filter Data Kejadian -->
                    <div>
                        <div class="mb-4 flex items-center gap-2.5">
                            <span class="flex size-7 items-center justify-center rounded-lg bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-amber-400">
                                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M3 4a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v2.586a1 1 0 0 1-.293.707l-6.414 6.414a1 1 0 0 0-.293.707V17l-4 4v-6.586a1 1 0 0 0-.293-.707L3.293 7.293A1 1 0 0 1 3 6.586V4Z" />
                                </svg>
                            </span>
                            <div>
                                <h2 class="text-base font-semibold text-gray-800 dark:text-white/90">Filter Data Kejadian</h2>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Opsional — biarkan pada pilihan "Semua" untuk menyertakan seluruh kategori.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                            <div>
                                <label for="event_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Jenis Kejadian
                                </label>
                                <select name="event_id" id="event_id"
                                    class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-none focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                    <option value="">Semua jenis kejadian</option>
                                    @foreach ($events as $event)
                                        <option value="{{ $event->id }}" @selected(old('event_id') == $event->id)>
                                            {{ $event->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="incident_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Jenis Insiden
                                </label>
                                <select name="incident_id" id="incident_id"
                                    class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-none focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                    <option value="">Semua jenis insiden</option>
                                    @foreach ($incidents as $incident)
                                        <option value="{{ $incident->id }}" @selected(old('incident_id') == $incident->id)>
                                            {{ $incident->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="spot_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Lokasi Kejadian
                                </label>
                                <select name="spot_id" id="spot_id"
                                    class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-none focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                    <option value="">Semua lokasi</option>
                                    @foreach ($spots as $spot)
                                        <option value="{{ $spot->id }}" @selected(old('spot_id') == $spot->id)>
                                            {{ $spot->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="subdistrict_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Kecamatan
                                </label>
                                <select name="subdistrict_id" id="subdistrict_id"
                                    class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-none focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                    <option value="">Semua kecamatan</option>
                                    @foreach ($subdistricts as $subdistrict)
                                        <option value="{{ $subdistrict->id }}" @selected(old('subdistrict_id') == $subdistrict->id)>
                                            {{ $subdistrict->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="village_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Desa / Kelurahan
                                </label>
                                <select name="village_id" id="village_id"
                                    class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-none focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                    <option value="">Semua desa</option>
                                    @foreach ($villages as $village)
                                        <option value="{{ $village->id }}" @selected(old('village_id') == $village->id)>
                                            {{ $village->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="validation_status" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Status Validasi
                                </label>
                                <select name="validation_status" id="validation_status"
                                    class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-none focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                    <option value="">Semua status</option>
                                    @foreach ($statuses as $value => $label)
                                        <option value="{{ $value }}" @selected(old('validation_status') === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Actions -->
                    <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:items-center sm:justify-between dark:border-gray-800">
                        <button type="reset" id="reset-form-btn"
                            class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/[0.05]">
                            Reset Filter
                        </button>

                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-500 px-6 py-2.5 text-sm font-medium text-white shadow-theme-xs hover:bg-brand-600 focus:outline-none focus:ring-3 focus:ring-brand-500/20">
                            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z" />
                            </svg>
                            Buat &amp; Lihat PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('export-filter-form');
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');
            const startDatePickerButton = document.getElementById('start-date-picker');
            const endDatePickerButton = document.getElementById('end-date-picker');
            const clearDatesBtn = document.getElementById('clear-dates-btn');
            const resetFormBtn = document.getElementById('reset-form-btn');
            const clientDateError = document.getElementById('client-date-error');

            const syncDateRange = () => {
                startDateInput.max = endDateInput.value || '';
                endDateInput.min = startDateInput.value || '';
                clientDateError.classList.add('hidden');
            };

            const openDatePicker = (dateInput) => {
                if (typeof dateInput.showPicker === 'function') {
                    dateInput.showPicker();
                    return;
                }
                dateInput.focus();
                dateInput.click();
            };

            startDatePickerButton.addEventListener('click', () => openDatePicker(startDateInput));
            endDatePickerButton.addEventListener('click', () => openDatePicker(endDateInput));
            startDateInput.addEventListener('change', syncDateRange);
            endDateInput.addEventListener('change', syncDateRange);

            clearDatesBtn.addEventListener('click', () => {
                startDateInput.value = '';
                endDateInput.value = '';
                syncDateRange();
            });

            resetFormBtn.addEventListener('click', () => {
                setTimeout(syncDateRange, 0);
            });

            form.addEventListener('submit', (event) => {
                if (startDateInput.value && endDateInput.value && endDateInput.value < startDateInput.value) {
                    event.preventDefault();
                    clientDateError.classList.remove('hidden');
                }
            });

            syncDateRange();
        }, { once: true });
    </script>
@endpush