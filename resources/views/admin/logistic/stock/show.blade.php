@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Detail Stok Barang" />

    {{-- Header Barang --}}
    <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Barang
                </p>

                <h2 class="mt-1 text-2xl font-semibold text-gray-800 dark:text-white">
                    {{ $item->name }}
                </h2>
            </div>

            <a href="{{ route('stocks.index') }}"
                class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-white/[0.03] dark:text-gray-400 dark:hover:bg-white/[0.06]">
                Kembali
            </a>

        </div>

    </div>


    {{-- Statistik --}}
    @php
        $totalQtyIn = $batches->sum('qty_in');
        $totalAvailable = $batches->sum('qty_avb');
        $totalBatch = $batches->count();

        $expiredCount = $batches
            ->filter(function ($batch) {
                return $batch->date_exp && \Carbon\Carbon::parse($batch->date_exp)->isPast();
            })
            ->count();
    @endphp

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

        {{-- Total Batch --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Total Batch
            </p>

            <p class="mt-2 text-2xl font-semibold text-gray-800 dark:text-white">
                {{ $totalBatch }}
            </p>
        </div>


        {{-- Qty Masuk --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Total Qty Masuk
            </p>

            <p class="mt-2 text-2xl font-semibold text-gray-800 dark:text-white">
                {{ number_format($totalQtyIn) }}
            </p>
        </div>


        {{-- Tersedia --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Stok Tersedia
            </p>

            <p class="mt-2 text-2xl font-semibold text-green-600">
                {{ number_format($totalAvailable) }}
            </p>
        </div>


        {{-- Expired --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Batch Expired
            </p>

            <p class="mt-2 text-2xl font-semibold text-red-600">
                {{ $expiredCount }}
            </p>
        </div>

    </div>


    {{-- Daftar Batch --}}
    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">

        <div class="border-b border-gray-200 px-5 py-4 dark:border-gray-800 sm:px-6">

            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                Rincian Batch
            </h3>

            <p class="text-sm text-gray-500 dark:text-gray-400">
                Daftar batch stok {{ $item->name }}.
            </p>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="border-b border-gray-200 bg-gray-50 dark:border-gray-800 dark:bg-gray-900">

                    <tr>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            No
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Batch
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Nomor Penerimaan
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Gudang
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Tanggal Masuk
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Expired
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Qty Masuk
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Tersedia
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Status
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">

                    @foreach ($batches as $index => $batch)
                        @php

                            $expired = $batch->date_exp && \Carbon\Carbon::parse($batch->date_exp)->isPast();

                            $almostExpired =
                                $batch->date_exp &&
                                !$expired &&
                                \Carbon\Carbon::parse($batch->date_exp)->diffInDays(now()) <= 30;

                        @endphp


                        <tr class="hover:bg-gray-50 dark:hover:bg-white/[0.02]">

                            {{-- No --}}
                            <td class="px-5 py-4 text-sm text-gray-700 dark:text-gray-300">
                                {{ $index + 1 }}
                            </td>


                            {{-- Batch --}}
                            <td class="px-5 py-4">

                                <span class="text-sm font-medium text-gray-800 dark:text-white">
                                    {{ $batch->batch_number }}
                                </span>

                            </td>


                            {{-- Penerimaan --}}
                            <td class="px-5 py-4">

                                <span class="text-sm text-gray-700 dark:text-gray-300">

                                    {{ $batch->receiptDetail?->receiptHistory?->rec_number ?? '-' }}

                                </span>

                            </td>


                            {{-- Gudang --}}
                            <td class="px-5 py-4">

                                <span class="text-sm text-gray-700 dark:text-gray-300">

                                    {{ $batch->receiptDetail?->receiptHistory?->storage?->name ?? '-' }}

                                </span>

                            </td>


                            {{-- Tanggal Masuk --}}
                            <td class="px-5 py-4 text-sm text-gray-700 dark:text-gray-300">

                                {{ \Carbon\Carbon::parse($batch->date_in)->format('d-m-Y') }}

                            </td>


                            {{-- Expired --}}
                            <td class="px-5 py-4 text-sm text-gray-700 dark:text-gray-300">

                                @if ($batch->date_exp)
                                    {{ \Carbon\Carbon::parse($batch->date_exp)->format('d-m-Y') }}
                                @else
                                    -
                                @endif

                            </td>


                            {{-- Qty Masuk --}}
                            <td class="px-5 py-4 text-sm text-gray-700 dark:text-gray-300">

                                {{ number_format($batch->qty_in) }}

                            </td>


                            {{-- Tersedia --}}
                            <td class="px-5 py-4">

                                <span class="text-sm font-semibold text-gray-800 dark:text-white">
                                    {{ number_format($batch->qty_avb) }}
                                </span>

                            </td>


                            {{-- Status --}}
                            <td class="px-5 py-4">

                                @if ($expired)
                                    <span
                                        class="inline-flex rounded-full bg-red-100 px-2.5 py-1 text-xs font-medium text-red-700">
                                        Expired
                                    </span>
                                @elseif ($batch->qty_avb <= 0)
                                    <span
                                        class="inline-flex rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700">
                                        Habis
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

                        </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

    </div>
@endsection
