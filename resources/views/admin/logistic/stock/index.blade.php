@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Stok Barang" />

    {{-- Statistik --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

        {{-- Total Barang --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Total Barang
            </p>

            <p class="mt-2 text-2xl font-semibold text-gray-800 dark:text-white">
                {{ $stocks->total() }}
            </p>
        </div>


        {{-- Barang Tersedia --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Barang Tersedia
            </p>

            <p class="mt-2 text-2xl font-semibold text-green-600">
                {{ $stocks->where('total_stock', '>', 0)->count() }}
            </p>
        </div>


        {{-- Barang Habis --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Stok Habis
            </p>

            <p class="mt-2 text-2xl font-semibold text-red-600">
                {{ $stocks->where('total_stock', 0)->count() }}
            </p>
        </div>


        {{-- Hampir Expired --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Hampir Expired
            </p>

            <p class="mt-2 text-2xl font-semibold text-orange-600">
                {{ $stocks->filter(function ($stock) {
                        if (!$stock->nearest_expiry) {
                            return false;
                        }

                        $expiry = \Carbon\Carbon::parse($stock->nearest_expiry);

                        return $expiry->isFuture() && now()->diffInDays($expiry) <= 30;
                    })->count() }}
            </p>
        </div>

    </div>


    {{-- Tabel --}}
    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">

        {{-- Header --}}
        <div class="border-b border-gray-200 px-5 py-4 dark:border-gray-800 sm:px-6">

            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                        Data Stok Barang
                    </h3>

                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Daftar stok barang berdasarkan seluruh batch penerimaan.
                    </p>
                </div>


                {{-- Search --}}
                <form method="GET" class="flex flex-col gap-2 sm:flex-row">

                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari barang..."
                        class="h-10 rounded-lg border border-gray-300 px-3 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white">


                    <select name="status"
                        class="h-10 rounded-lg border border-gray-300 px-3 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white">

                        <option value="">
                            Semua Status
                        </option>

                        <option value="tersedia" @selected(request('status') == 'tersedia')}>
                            Tersedia
                        </option>

                        <option value="habis" @selected(request('status') == 'habis')}>
                            Habis
                        </option>

                        <option value="expired" @selected(request('status') == 'expired')}>
                            Expired
                        </option>

                        <option value="hampir_expired" @selected(request('status') == 'hampir_expired')}>
                            Hampir Expired
                        </option>

                    </select>


                    <button type="submit"
                        class="rounded-lg bg-blue-500 px-4 py-2 text-sm font-medium text-white hover:bg-blue-600">
                        Cari
                    </button>
                    
                    <a href="{{ route('stocks.export-pdf', request()->query()) }}"
                        class="inline-flex h-10 items-center justify-center rounded-lg border border-gray-300 bg-white px-4 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-white/[0.03] dark:text-gray-400">
                        Export PDF
                    </a>
                    

                </form>

            </div>

        </div>


        {{-- Table --}}
        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="border-b border-gray-200 bg-gray-50 dark:border-gray-800 dark:bg-gray-900">

                    <tr>
                        @canedit
                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            No
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Barang
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Total Batch
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Total Qty Masuk
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Stok Tersedia
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Expired Terdekat
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Status
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Aksi
                        </th>
                        @endcanedit
                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">

                    @forelse ($stocks as $index => $stock)
                        @php

                            $expired = false;
                            $almostExpired = false;

                            if ($stock->nearest_expiry) {
                                $expiry = \Carbon\Carbon::parse($stock->nearest_expiry);

                                $expired = $expiry->isPast();

                                $almostExpired = !$expired && now()->diffInDays($expiry) <= 30;
                            }

                        @endphp


                        <tr class="hover:bg-gray-50 dark:hover:bg-white/[0.02]">


                            {{-- No --}}
                            <td class="px-5 py-4 text-sm text-gray-700 dark:text-gray-300">

                                {{ $stocks->firstItem() + $index }}

                            </td>


                            {{-- Barang --}}
                            <td class="px-5 py-4">

                                <p class="text-sm font-medium text-gray-800 dark:text-white">

                                    {{ $stock->item->name ?? '-' }}

                                </p>

                            </td>


                            {{-- Total Batch --}}
                            <td class="px-5 py-4">

                                <span class="text-sm text-gray-700 dark:text-gray-300">

                                    {{ number_format($stock->total_batch) }}

                                    <span class="text-gray-400">
                                        batch
                                    </span>

                                </span>

                            </td>


                            {{-- Total Qty Masuk --}}
                            <td class="px-5 py-4 text-sm text-gray-700 dark:text-gray-300">

                                {{ number_format($stock->total_qty_in) }}

                            </td>


                            {{-- Stok Tersedia --}}
                            <td class="px-5 py-4">

                                <span class="text-sm font-semibold text-gray-800 dark:text-white">

                                    {{ number_format($stock->total_stock) }}

                                </span>

                            </td>


                            {{-- Expired Terdekat --}}
                            <td class="px-5 py-4 text-sm text-gray-700 dark:text-gray-300">

                                @if ($stock->nearest_expiry)
                                    {{ \Carbon\Carbon::parse($stock->nearest_expiry)->format('d-m-Y') }}
                                @else
                                    -
                                @endif

                            </td>


                            {{-- Status --}}
                            <td class="px-5 py-4">

                                @if ($stock->total_stock <= 0)
                                    <span
                                        class="inline-flex rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700">
                                        Habis
                                    </span>
                                @elseif ($expired)
                                    <span
                                        class="inline-flex rounded-full bg-red-100 px-2.5 py-1 text-xs font-medium text-red-700">
                                        Expired
                                    </span>
                                @elseif ($almostExpired)
                                    <span
                                        class="inline-flex rounded-full bg-orange-100 px-2.5 py-1 text-xs font-medium text-orange-700">
                                        Hampir Expired
                                    </span>
                                @else
                                    <span
                                        class="inline-flex rounded-full bg-green-100 px-2.5 py-1 text-xs font-medium text-green-700">
                                        Tersedia
                                    </span>
                                @endif

                            </td>


                            {{-- Aksi --}}
                            <td class="px-5 py-4">

                                <a href="{{ route('stocks.show', $stock->item_id) }}"
                                    class="text-sm font-medium text-blue-600 hover:text-blue-800">
                                    Detail
                                </a>

                            </td>

                        </tr>


                    @empty

                        <tr>

                            <td colspan="8" class="px-5 py-10 text-center">

                                <p class="text-sm text-gray-500 dark:text-gray-400">

                                    Belum ada data stok barang.

                                </p>

                            </td>

                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}
        @if ($stocks->hasPages())
            <div class="border-t border-gray-200 px-5 py-4 dark:border-gray-800">

                {{ $stocks->links() }}

            </div>
        @endif

    </div>
@endsection
