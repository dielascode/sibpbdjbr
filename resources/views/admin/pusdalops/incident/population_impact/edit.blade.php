@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Ubah Dampak Penduduk" />

    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">

        <div class="mb-6 rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 dark:border-blue-500/30 dark:bg-blue-500/10">
            <p class="text-sm text-gray-600 dark:text-gray-300">
                Dampak penduduk untuk kejadian:
            </p>

            <p class="mt-1 font-semibold text-gray-800 dark:text-white">
                Kejadian #{{ $incidentReport->id }}
            </p>
        </div>

        @if ($errors->any())
            <div
                class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-400">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $fields = [
                'affected_kk' => 'KK Terdampak',
                'affected_people' => 'Jiwa Terdampak',
                'elderly' => 'Lansia',
                'toddler' => 'Balita',
                'pregnant' => 'Ibu Hamil',
                'risk_kk' => 'KK Berisiko',
                'evacuated_kk' => 'KK Mengungsi',
                'evacuated_people' => 'Jiwa Mengungsi',
                'handled_kk' => 'KK Tertangani',
                'handled_people' => 'Jiwa Tertangani',
            ];
        @endphp

        <form
            action="{{ route('population_impacts.update', [
                'incidentReport' => $incidentReport->id,
                'id' => $populationImpact->id,
            ]) }}"
            method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

                @foreach ($fields as $field => $label)
                    <div>
                        <label for="{{ $field }}"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            {{ $label }}
                        </label>

                        <input type="number" name="{{ $field }}" id="{{ $field }}"
                            value="{{ old($field, $populationImpact->$field) }}" min="0" required
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800">

                        @error($field)
                            <p class="mt-1 text-sm text-red-500">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                @endforeach

            </div>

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
