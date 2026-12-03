@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Ubah Kategori Barang" />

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

        <form action="{{ route('category_items.update', $categoryItem->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Nama Kategori
                </label>
                <input type="text" name="name" id="name" value="{{ old('name', $categoryItem->name) }}"
                    maxlength="100" required
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800" />
            </div>

            <div>
                <label for="trc_category" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Kelompok TRC
                </label>

                <select name="trc_category" id="trc_category" required
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-blue-300 focus:outline-none focus:ring-3 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-blue-800">
                    <option value="">-- Pilih Kelompok TRC --</option>
                    <option value="Logistik"
                        {{ old('trc_category', $categoryItem->trc_category) === 'Logistik' ? 'selected' : '' }}>
                        Logistik
                    </option>
                    <option value="Peralatan"
                        {{ old('trc_category', $categoryItem->trc_category) === 'Peralatan' ? 'selected' : '' }}>
                        Peralatan
                    </option>
                </select>

                <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                    Menentukan kelompok barang yang akan ditampilkan pada pengajuan kebutuhan TRC.
                </p>
            </div>


            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs hover:bg-blue-600">
                    Perbarui
                </button>
                <a href="{{ route('category_items.index') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-white/[0.03] dark:text-gray-400 dark:hover:bg-white/[0.06]">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection