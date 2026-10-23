@extends('layouts.app')

@section('content')

    <x-common.page-breadcrumb pageTitle="Detail Pengeluaran Barang" />

    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Nomor Pengeluaran
                </p>

                <p class="mt-1 text-lg font-semibold text-gray-800 dark:text-white">
                    {{ $expense->expen_number }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Tanggal
                </p>

                <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white">
                    {{ $expense->date?->format('d-m-Y') ?? '-' }}
                    
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Laporan Insiden
                </p>

                <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white">
                    {{ $expense->incidentReport->title ?? 'Laporan #' . $expense->incident_reports_id }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Petugas
                </p>

                <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white">
                    {{ $expense->user->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Penerima
                </p>

                <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white">
                    {{ $expense->recipient }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Keterangan
                </p>

                <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white">
                    {{ $expense->desc ?? '-' }}
                </p>
            </div>

        </div>

    </div>


    <div class="mt-6 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">

        <div
            class="flex flex-col gap-3 border-b border-gray-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between dark:border-gray-800">

            <div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                    Barang yang Dikeluarkan
                </h3>

                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Daftar barang yang dikeluarkan pada transaksi ini.
                </p>
            </div>

            <a href="{{ route('expenses.details.create', $expense->id) }}"
                class="inline-flex items-center justify-center rounded-lg bg-blue-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-600">
                + Tambah Barang
            </a>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="border-b border-gray-200 bg-gray-50 dark:border-gray-800 dark:bg-gray-900">

                    <tr>
                    @canedit(
                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            No
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Barang
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Jumlah
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Satuan
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Batch
                        </th>
                    )@endcanedit
                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">

                    @forelse ($expense->details as $index => $detail)
                        <tr>

                            <td class="px-5 py-4 text-sm text-gray-700 dark:text-gray-300">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-5 py-4">

                                @if ($detail->item)
                                    <p class="text-sm font-medium text-gray-800 dark:text-white">
                                        {{ $detail->item->name }}
                                    </p>
                                @elseif ($detail->package)
                                    <p class="text-sm font-medium text-gray-800 dark:text-white">
                                        {{ $detail->package->name }}
                                    </p>
                                @else
                                    -
                                @endif

                            </td>

                            <td class="px-5 py-4 text-sm text-gray-700 dark:text-gray-300">
                                {{ number_format($detail->qty) }}
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-700 dark:text-gray-300">
                                {{ $detail->unit->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4">

                                @forelse ($detail->batches as $detailBatch)
                                    <div class="mb-1 text-sm text-gray-700 dark:text-gray-300">

                                        <span class="font-medium">
                                            {{ $detailBatch->batch->batch_number ?? '-' }}
                                        </span>

                                        <span class="text-gray-500">
                                            ({{ number_format($detailBatch->qty) }})
                                        </span>

                                    </div>

                                @empty

                                    <span class="text-sm text-gray-400">
                                        -
                                    </span>
                                @endforelse

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" class="px-5 py-10 text-center">

                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Belum ada barang yang dikeluarkan.
                                </p>

                            </td>

                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    <div class="mt-5">

        <a href="{{ route('expenses.index') }}"
            class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-white/[0.03] dark:text-gray-400">
            Kembali
        </a>

    </div>

@endsection
