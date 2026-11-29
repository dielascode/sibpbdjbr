@extends('layouts.app')

@section('content')

    <x-common.page-breadcrumb pageTitle="Ubah Penerimaan Barang" />

    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">

        @if ($errors->any())
            <div
                class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-400">

                <ul class="list-disc pl-5 space-y-1">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>[[]]
        @endif

        <form action="{{ route('receipts.update', $receipt->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">

            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                <div>

                    <label for="rec_number" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Nomor Penerimaan
                    </label>

                    <input type="text" name="rec_number" id="rec_number"
                        value="{{ old('rec_number', $receipt->rec_number) }}" maxlength="50" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                    @error('rec_number')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror

                </div>

                <div>

                    <label for="date" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Tanggal Penerimaan
                    </label>

                    <input type="date" name="date" id="date"
                        value="{{ old('date', $receipt->date?->format('Y-m-d')) }}" required max="{{ now()->format('Y-m-d') }}"
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                    @error('date')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror

                </div>

                <div>

                    <label for="source_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Sumber Barang
                    </label>

                    <select name="source_id" id="source_id" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="">-- Pilih Sumber --</option>
                        @foreach ($sources as $source)
                            <option value="{{ $source->id }}" @selected(old('source_id', $receipt->source_id) == $source->id)>
                                {{ $source->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('source_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror

                </div>

                <div>

                    <label for="storage_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Gudang Tujuan
                    </label>

                    <select name="storage_id" id="storage_id" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="">-- Pilih Gudang --</option>
                        @foreach ($storages as $storage)
                            <option value="{{ $storage->id }}" @selected(old('storage_id', $receipt->storage_id) == $storage->id)>
                                {{ $storage->name }} | Rak: {{ $storage->position }}
                            </option>
                        @endforeach
                    </select>

                    @error('storage_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror

                </div>

            </div>

            <div>

                <label for="desc" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Keterangan
                </label>

                <textarea name="desc" id="desc" rows="4"
                    class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('desc', $receipt->desc) }}</textarea>

                @error('desc')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror

            </div>

            @if ($receipt->photo)
                <div class="mb-3 flex items-start gap-4">
                    <a href="{{ route('receipts.attachment', [$receipt->id, 'photo']) }}" target="_blank" rel="noopener">
                        <img src="{{ route('receipts.attachment', [$receipt->id, 'photo']) }}" alt="Foto saat ini"
                            class="h-28 rounded-lg border border-gray-200 object-cover">
                    </a>
                    <label class="mt-1 flex cursor-pointer items-center gap-2 text-sm text-red-600">
                        <input type="checkbox" name="remove_photo" value="1" class="h-4 w-4 rounded border-gray-300">
                        Hapus foto ini
                    </label>
                </div>
            @endif

            @if ($receipt->document)
                <div class="mb-3 flex flex-wrap items-center gap-4">
                    <a href="{{ route('receipts.attachment', [$receipt->id, 'document']) }}" target="_blank" rel="noopener"
                    class="text-sm font-medium text-blue-600 hover:underline">
                        {{ basename($receipt->document) }}
                    </a>
                    <label class="flex cursor-pointer items-center gap-2 text-sm text-red-600">
                        <input type="checkbox" name="remove_document" value="1" class="h-4 w-4 rounded border-gray-300">
                        Hapus dokumen ini
                    </label>
                </div>
            @endif

            <div class="flex justify-end gap-3">

                <a href="{{ route('receipts.show', $receipt->id) }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 dark:border-gray-700 dark:text-gray-300">
                    Batal
                </a>

                <button type="submit"
                    class="rounded-lg bg-blue-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-600">
                    Perbarui
                </button>

            </div>

        </form>

    </div>

@endsection
