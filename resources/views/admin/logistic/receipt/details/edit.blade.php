@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Ubah Barang Penerimaan" />

    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">
        <div class="mb-6 rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Nomor Penerimaan</p>
            <p class="mt-1 text-lg font-semibold text-gray-800 dark:text-white">
                {{ $receipt->rec_number }}
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-400">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('receipts.details.update', [$receipt->id, $detail->id]) }}" method="POST"
            class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="item_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Barang
                </label>
                <select name="item_id" id="item_id" required
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    <option value="">-- Pilih Barang --</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->id }}" @selected(old('item_id', $detail->item_id) == $item->id)>
                            {{ $item->name }}
                        </option>
                    @endforeach
                </select>
                @error('item_id')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label for="qty" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Jumlah
                    </label>
                    <input type="number" name="qty" id="qty" value="{{ old('qty', $detail->qty) }}"
                        min="1" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    @error('qty')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="unit_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Satuan
                    </label>
                    <select name="unit_id" id="unit_id" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                        <option value="">-- Pilih Satuan --</option>
                        @foreach ($units as $unit)
                            <option value="{{ $unit->id }}" @selected(old('unit_id', $detail->unit_id) == $unit->id)>
                                {{ $unit->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('unit_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="batch_number" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Nomor Batch <span class="text-xs font-normal text-gray-500">(Otomatis)</span>
                </label>
                <input type="text" name="batch_number" id="batch_number"
                    value="{{ $detail->batch_number ?? $detail->batchStock?->batch_number }}" readonly
                    class="h-11 w-full cursor-not-allowed rounded-lg border border-gray-300 bg-gray-100 px-4 py-2.5 text-sm text-gray-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400">
                @error('batch_number')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="date_exp" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Tanggal Kedaluwarsa
                </label>
                <input type="date" name="date_exp" id="date_exp"
                    value="{{ old('date_exp', $detail->expired_date ?? $detail->batchStock?->date_exp) }}"
                    min="{{ $receipt->date->format('Y-m-d') }}" max="9999-12-31"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                @error('date_exp')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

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