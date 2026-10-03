@extends('layouts.app')

@section('content')

    <x-common.page-breadcrumb pageTitle="Tambah Penerimaan Barang" />

    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">

        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">

                <ul class="list-disc pl-5 space-y-1">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>
        @endif

        <form action="{{ route('receipts.store') }}" method="POST" class="space-y-5">

            @csrf

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                {{-- Tanggal --}}
                <div>

                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Tanggal Penerimaan
                    </label>

                    <input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required max="{{ date('Y-m-d') }}"
                        oninvalid="this.setCustomValidity('Tanggal tidak boleh lebih dari hari ini!')"
                        oninput="this.setCustomValidity('')"
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm">

                    @error('date')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror

                </div>

                {{-- Sumber --}}
                <div>

                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Sumber Barang
                    </label>

                    <select name="source_id" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm">

                        <option value="">-- Pilih Sumber --</option>

                        @foreach ($sources as $source)
                            <option value="{{ $source->id }}" @selected(old('source_id') == $source->id)>
                                {{ $source->name }}
                            </option>
                        @endforeach

                    </select>

                    @error('source_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror

                </div>

                {{-- Gudang --}}
                <div>

                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Gudang Tujuan
                    </label>

                    <select name="storage_id" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm">

                        <option value="">-- Pilih Gudang --</option>

                        @foreach ($storages as $storage)
                            <option value="{{ $storage->id }}" @selected(old('storage_id') == $storage->id)>
                                {{ $storage->name }} | Rak: {{ $storage->position }}
                            </option>
                        @endforeach

                    </select>

                    @error('storage_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror

                </div>

            </div>

            {{-- Keterangan --}}
            <div>

                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Keterangan
                </label>

                <textarea name="desc" rows="4"
                    class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm">{{ old('desc') }}</textarea>

            </div>

            <div class="flex justify-end gap-3">

                <a href="{{ route('receipts.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700">
                    Batal
                </a>

                <button type="submit"
                    class="rounded-lg bg-blue-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-600">
                    Simpan & Lanjutkan
                </button>

            </div>

        </form>

    </div>

@endsection
