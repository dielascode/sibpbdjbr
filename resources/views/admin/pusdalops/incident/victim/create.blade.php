@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Tambah Data Korban" />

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
            Data korban akan ditambahkan ke
            <strong>Insiden #{{ $incidentReport->id }}</strong>.
        </div>

        <form action="{{ route('incident_reports.victims.store', $incidentReport->id) }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">

                <div>
                    <label for="wound" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Luka-luka
                    </label>

                    <input type="number" name="wound" id="wound" value="{{ old('wound', 0) }}" min="0"
                        required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                    @error('wound')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="died" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Meninggal
                    </label>

                    <input type="number" name="died" id="died" value="{{ old('died', 0) }}" min="0" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                    @error('died')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="missing" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Hilang
                    </label>

                    <input type="number" name="missing" id="missing" value="{{ old('missing', 0) }}" min="0"
                        required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                    @error('missing')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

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
