@extends('layouts.app')

@section('content')

<x-common.page-breadcrumb pageTitle="Edit Penerimaan Barang" />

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

    <form action="{{ route('receipts.update', $receipt->id) }}" method="POST" class="space-y-5">

        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            <div>

                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Nomor Penerimaan
                </label>

                <input
                    type="text"
                    name="rec_number"
                    value="{{ old('rec_number', $receipt->rec_number) }}"
                    maxlength="50"
                    required
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm">

                @error('rec_number')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror

            </div>

            <div>

                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Tanggal Penerimaan
                </label>

                <input
                    type="date"
                    name="date"
                    value="{{ old('date', $receipt->date->format('Y-m-d')) }}"
                    required
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm">

                @error('date')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror

            </div>

            <div>

                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Sumber Barang
                </label>

                <select
                    name="source_id"
                    required
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm">

                    @foreach ($sources as $source)

                        <option
                            value="{{ $source->id }}"
                            @selected(old('source_id', $receipt->source_id) == $source->id)>
                            {{ $source->name }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div>

                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Gudang Tujuan
                </label>

                <select
                    name="storage_id"
                    required
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm">

                    @foreach ($storages as $storage)

                        <option
                            value="{{ $storage->id }}"
                            @selected(old('storage_id', $receipt->storage_id) == $storage->id)>
                            {{ $storage->name }}
                        </option>

                    @endforeach

                </select>

            </div>

        </div>

        <div>

            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                Keterangan
            </label>

            <textarea
                name="desc"
                rows="4"
                class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm">{{ old('desc', $receipt->desc) }}</textarea>

        </div>

        <div class="flex justify-end gap-3">

            <a href="{{ route('receipts.show', $receipt->id) }}"
                class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700">
                Batal
            </a>

            <button type="submit"
                class="rounded-lg bg-blue-500 px-5 py-2.5 text-sm font-medium text-white">
                Perbarui
            </button>

        </div>

    </form>

</div>

@endsection
