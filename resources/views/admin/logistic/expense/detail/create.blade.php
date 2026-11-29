@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Tambah Barang Pengeluaran" />

    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">

        <div class="mb-6 rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-900">

            <p class="text-sm text-gray-500 dark:text-gray-400">
                Nomor Pengeluaran
            </p>

            <p class="mt-1 text-lg font-semibold text-gray-800 dark:text-white">
                {{ $expense->expen_number }}
            </p>

        </div>

        @if (session('error'))
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('expenses.details.store', $expense->id) }}" method="POST" class="space-y-5">

            @csrf

            <div>
                <label for="item_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Barang
                </label>

                <select name="item_id" id="item_id" required
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    <option value="">
                        -- Pilih Barang --
                    </option>

                    @foreach ($items as $item)
                        <option value="{{ $item->id }}" data-unit-id="{{ $item->unit_id }}" @selected(old('item_id') == $item->id)>
                            {{ $item->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div>
                <label for="qty" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Jumlah
                </label>

                <input type="number" name="qty" id="qty" value="{{ old('qty', 1) }}" min="1" required
                    class="h-11 w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white">
            </div>

            <div>
                <label for="unit_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Satuan
                </label>

                <select name="unit_id" id="unit_id"
                    class="h-11 w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    <option value="">
                        -- Pilih Satuan --
                    </option>

                    @foreach ($units as $unit)
                        <option value="{{ $unit->id }}" @selected(old('unit_id') == $unit->id)>
                            {{ $unit->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="flex items-center gap-3 pt-2">

                <button type="submit"
                    class="rounded-lg bg-blue-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-600">
                    Simpan
                </button>

                <a href="{{ route('expenses.show', $expense->id) }}"
                    class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Batal
                </a>

            </div>

        </form>

    </div>

@push('scripts')
<script>
    const itemSelect = document.getElementById('item_id');
    const unitSelect = document.getElementById('unit_id');

    function syncUnit() {
        const selected = itemSelect.options[itemSelect.selectedIndex];
        const unitId = selected ? selected.dataset.unitId : '';
        if (unitId) {
            unitSelect.value = unitId;
        } else {
            unitSelect.value = '';
        }
    }

    itemSelect.addEventListener('change', syncUnit);

    // Auto-fill on page load if item is already selected (e.g. after validation error)
    if (itemSelect.value) {
        syncUnit();
    }
</script>
@endpush
@endsection
