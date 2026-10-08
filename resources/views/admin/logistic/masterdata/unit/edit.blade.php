@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Ubah Satuan Barang" />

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

        <form action="{{ route('units.update', $unit->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name"
                    class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Nama Satuan
                </label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name', $unit->name) }}"
                    maxlength="20"
                    required
                    placeholder="Contoh: Kg, Liter, Dus, Paket"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800"
                />

                <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                    Satuan yang diperbolehkan:
                    Kg, Gram, Liter, Ml, Karung, Sak, Dus, Karton, Box,
                    Paket, Bungkus, Sachet, Botol, Kaleng, Pack, Pcs,
                    Buah, Unit, Set, Pasang.
                </p>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs hover:bg-blue-600">
                    Perbarui
                </button>

                <a href="{{ route('units.index') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-white/[0.03] dark:text-gray-400 dark:hover:bg-white/[0.06]">
                    Batal
                </a>
            </div>
        </form>

    </div>
@endsection