@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Ubah Dampak Kerusakan Infrastruktur" />

    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-400">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('\', $infrastructureImpact->id) }}" method="POST"
            class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="incident_reports_id"
                    class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Laporan Insiden
                </label>
                <select name="incident_reports_id" id="incident_reports_id" required
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-blue-800">
                    <option value="">-- Pilih Laporan Insiden --</option>
                    {{--  @foreach ($incidentReports ?? [] as $report)
                        <option value="{{ $report->id }}"
                            @selected(old('incident_reports_id', $infrastructureImpact->incident_reports_id) == $report->id)>
                            {{ $report->title ?? ('Laporan #' . $report->id) }}
                        </option>
                    @endforeach--}}
                </select>
            </div>

            <div>
                <label for="infrastructures_id"
                    class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Infrastruktur
                </label>
                <select name="infrastructures_id" id="infrastructures_id" required
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-blue-800">
                    <option value="">-- Pilih Infrastruktur --</option>
                    @foreach ($infrastructures ?? [] as $infra)
                        <option value="{{ $infra->id }}"
                            @selected(old('infrastructures_id', $infrastructureImpact->infrastructures_id) == $infra->id)>
                            {{ $infra->name ?? ('Infrastruktur #' . $infra->id) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="qty" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Jumlah
                    </label>
                    <input type="number" name="qty" id="qty" value="{{ old('qty', $infrastructureImpact->qty) }}"
                        min="0" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800" />
                </div>

                <div>
                    <label for="wide" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Luas (m²)
                    </label>
                    <input type="number" name="wide" id="wide" value="{{ old('wide', $infrastructureImpact->wide) }}"
                        step="0.01" min="0"
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800" />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                <div>
                    <label for="light_damaged"
                        class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Rusak Ringan
                    </label>
                    <input type="number" name="light_damaged" id="light_damaged"
                        value="{{ old('light_damaged', $infrastructureImpact->light_damaged) }}" min="0" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800" />
                </div>

                <div>
                    <label for="medium_damaged"
                        class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Rusak Sedang
                    </label>
                    <input type="number" name="medium_damaged" id="medium_damaged"
                        value="{{ old('medium_damaged', $infrastructureImpact->medium_damaged) }}" min="0" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800" />
                </div>

                <div>
                    <label for="heavy_damaged"
                        class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Rusak Berat
                    </label>
                    <input type="number" name="heavy_damaged" id="heavy_damaged"
                        value="{{ old('heavy_damaged', $infrastructureImpact->heavy_damaged) }}" min="0" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800" />
                </div>
            </div>

            <div>
                <label for="desc" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Keterangan
                </label>
                <textarea name="desc" id="desc" rows="4"
                    class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800">{{ old('desc', $infrastructureImpact->desc) }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs hover:bg-blue-600">
                    Perbarui
                </button>
                <a href="{{ route('infrastructure_impacts.index') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-white/[0.03] dark:text-gray-400 dark:hover:bg-white/[0.06]">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection