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

        <form action="{{ route('incident_reports.infrastructure_impacts.update', $incidentReport->id) }}" method="POST"
            class="space-y-5">
            @csrf
            @method('PUT')

            <div class="mb-5 rounded-lg bg-blue-50 px-4 py-3 text-sm text-blue-700">
                Data dampak infrastruktur untuk <strong>Insiden #{{ $incidentReport->id }}</strong>.
            </div>

            @foreach ($infrastructureImpacts as $impact)
                <div class="space-y-5 border-b border-gray-200 pb-6 dark:border-gray-700">
                    <h2 class="text-base font-semibold text-gray-800 dark:text-white">
                        {{ $impact->infrastructure?->name ?? 'Infrastruktur #' . $impact->infrastructures_id }}
                    </h2>

                    <div>
                    <label for="infrastructures_id_{{ $impact->id }}"
                    class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Infrastruktur
                </label>
                        <select name="impacts[{{ $impact->id }}][infrastructures_id]"
                            id="infrastructures_id_{{ $impact->id }}" required
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-blue-800">
                    <option value="">-- Pilih Infrastruktur --</option>
                    @foreach ($infrastructures as $infrastructure)
                        <option value="{{ $infrastructure->id }}"
                            @selected(old('impacts.' . $impact->id . '.infrastructures_id', $impact->infrastructures_id) == $infrastructure->id)>
                            {{ $infrastructure->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="qty_{{ $impact->id }}" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Jumlah
                    </label>
                    <input type="number" name="impacts[{{ $impact->id }}][qty]" id="qty_{{ $impact->id }}"
                        value="{{ old('impacts.' . $impact->id . '.qty', $impact->qty) }}"
                        min="0" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800" />
                </div>

                <div>
                    <label for="wide_{{ $impact->id }}" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Luas (m²)
                    </label>
                    <input type="number" name="impacts[{{ $impact->id }}][wide]" id="wide_{{ $impact->id }}"
                        value="{{ old('impacts.' . $impact->id . '.wide', $impact->wide) }}"
                        step="0.01" min="0"
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800" />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                <div>
                    <label for="light_damaged_{{ $impact->id }}"
                        class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Rusak Ringan
                    </label>
                    <input type="number" name="impacts[{{ $impact->id }}][light_damaged]"
                        id="light_damaged_{{ $impact->id }}"
                        value="{{ old('impacts.' . $impact->id . '.light_damaged', $impact->light_damaged) }}" min="0" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800" />
                </div>

                <div>
                    <label for="medium_damaged_{{ $impact->id }}"
                        class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Rusak Sedang
                    </label>
                    <input type="number" name="impacts[{{ $impact->id }}][medium_damaged]"
                        id="medium_damaged_{{ $impact->id }}"
                        value="{{ old('impacts.' . $impact->id . '.medium_damaged', $impact->medium_damaged) }}" min="0" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800" />
                </div>

                <div>
                    <label for="heavy_damaged_{{ $impact->id }}"
                        class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Rusak Berat
                    </label>
                    <input type="number" name="impacts[{{ $impact->id }}][heavy_damaged]"
                        id="heavy_damaged_{{ $impact->id }}"
                        value="{{ old('impacts.' . $impact->id . '.heavy_damaged', $impact->heavy_damaged) }}" min="0" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800" />
                </div>
            </div>

            <div>
                <label for="desc_{{ $impact->id }}" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Keterangan
                </label>
                <textarea name="impacts[{{ $impact->id }}][desc]" id="desc_{{ $impact->id }}" rows="3"
                    class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('impacts.' . $impact->id . '.desc', $impact->desc) }}</textarea>
            </div>

                </div>
            @endforeach

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs hover:bg-blue-600">
                    Perbarui
                </button>
                <a href="{{ route('incident_reports.show', $incidentReport->id) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-white/[0.03] dark:text-gray-400 dark:hover:bg-white/[0.06]">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
