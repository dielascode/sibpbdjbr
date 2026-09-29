@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Tambah Dampak Lainnya" />

    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">

        <div class="mb-6 rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 dark:border-blue-500/30 dark:bg-blue-500/10">
            <p class="text-sm text-gray-600 dark:text-gray-300">
                Dampak lainnya untuk kejadian:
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

        <form action="{{ route('other_impacts.store', $incidentReport->id) }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Nama Dampak
                </label>

                <input type="text" name="name" id="name" value="{{ old('name') }}" maxlength="100" required
                    placeholder="Contoh: Jalan, Jembatan, Fasilitas Umum"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800">

                @error('name')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">

                <div>
                    <label for="unit" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Satuan
                    </label>

                    <input type="text" name="unit" id="unit" value="{{ old('unit') }}" maxlength="30" required
                        placeholder="Contoh: unit, m², orang"
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800">

                    @error('unit')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="qty" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Jumlah
                    </label>

                    <input type="number" name="qty" id="qty" value="{{ old('qty', 0) }}" min="0" max="4294967295" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800">

                    @error('qty')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Luas --}}
                <div>
                    <label for="wide" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Luas (m²)
                    </label>

                    <input type="number" name="wide" id="wide" value="{{ old('wide') }}" step="0.01"
                        min="0" max="9999999999.99" placeholder="Opsional"
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800">

                    @error('wide')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">

                <div>
                    <label for="light_damaged" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Rusak Ringan
                    </label>

                    <input type="number" name="light_damaged" id="light_damaged" value="{{ old('light_damaged', 0) }}"
                        min="0" max="4294967295" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800">

                    @error('light_damaged')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="medium_damaged" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Rusak Sedang
                    </label>

                    <input type="number" name="medium_damaged" id="medium_damaged" value="{{ old('medium_damaged', 0) }}"
                        min="0" max="4294967295" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800">

                    @error('medium_damaged')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="heavy_damaged" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Rusak Berat
                    </label>

                    <input type="number" name="heavy_damaged" id="heavy_damaged" value="{{ old('heavy_damaged', 0) }}"
                        min="0" max="4294967295" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800">

                    @error('heavy_damaged')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

            </div>

            {{-- Keterangan --}}
            <div>
                <label for="desc" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Keterangan
                </label>

                <textarea name="desc" id="desc" rows="4" maxlength="1000"
                    placeholder="Masukkan keterangan jika diperlukan..."
                    class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800">{{ old('desc') }}</textarea>

                @error('desc')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="flex items-center gap-3 pt-2">

                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs hover:bg-blue-600">
                    Simpan
                </button>

                <a href="{{ route('incident_reports.show', $incidentReport->id) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-white/[0.03] dark:text-gray-400 dark:hover:bg-white/[0.06]">
                    Batal
                </a>

            </div>

        </form>
    </div>
@endsection
