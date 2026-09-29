@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Tambah Dampak Kerusakan Infrastruktur" />

    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="mb-5 rounded-lg bg-blue-50 px-4 py-3 text-sm text-blue-700">
            Data dampak akan ditambahkan ke
            <strong>Insiden #{{ $incidentReport->id }}</strong>.
        </div>

        <form action="{{ route('incident_reports.infrastructure_impacts.store', $incidentReport->id) }}" method="POST"
            class="space-y-5">
            @csrf
            <div>
                <label for="infrastructures_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Infrastruktur
                </label>

                <select name="infrastructures_id" id="infrastructures_id" required
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                    <option value="">-- Pilih Infrastruktur --</option>

                    @foreach ($infrastructures as $infra)
                        <option value="{{ $infra->id }}" @selected(old('infrastructures_id') == $infra->id)>
                            {{ $infra->name }}
                        </option>
                    @endforeach
                </select>

                @error('infrastructures_id')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div>
                    <label for="qty" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Jumlah
                    </label>

                    <input type="number" name="qty" id="qty" value="{{ old('qty', 0) }}" min="0" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                    @error('qty')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="wide" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Luas (m²)
                    </label>

                    <input type="number" name="wide" id="wide" value="{{ old('wide') }}" step="0.01"
                        min="0"
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                    @error('wide')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

            </div>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">

                <div>
                    <label for="light_damaged" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Rusak Ringan
                    </label>

                    <input type="number" name="light_damaged" id="light_damaged" value="{{ old('light_damaged', 0) }}"
                        min="0" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                    @error('light_damaged')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="medium_damaged" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Rusak Sedang
                    </label>

                    <input type="number" name="medium_damaged" id="medium_damaged" value="{{ old('medium_damaged', 0) }}"
                        min="0" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                    @error('medium_damaged')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="heavy_damaged" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Rusak Berat
                    </label>

                    <input type="number" name="heavy_damaged" id="heavy_damaged" value="{{ old('heavy_damaged', 0) }}"
                        min="0" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                    @error('heavy_damaged')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

            </div>
            <div>
                <label for="desc" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Keterangan
                </label>

                <textarea name="desc" id="desc" rows="4"
                    class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('desc') }}</textarea>

                @error('desc')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3 pt-2">

                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-600">
                    Simpan
                </button>

                <a href="{{ route('incident_reports.show', $incidentReport->id) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Batal
                </a>

            </div>

        </form>
    </div>
@endsection
