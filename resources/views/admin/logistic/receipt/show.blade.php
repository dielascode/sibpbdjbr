@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Detail Penerimaan Barang" />

    <div class="space-y-5">

        {{-- Informasi Penerimaan --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">

            <div class="flex items-center justify-between mb-5">

                <div>
                    <h2 class="text-xl font-semibold text-gray-800 dark:text-white">
                        {{ $receipt->rec_number }}
                    </h2>

                    <p class="text-sm text-gray-500">
                        Detail transaksi penerimaan barang
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">

                    <a href="{{ route('receipts.index') }}"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">
                        Kembali
                    </a>

                    <a href="{{ route('receipts.edit', $receipt->id) }}"
                        class="rounded-lg bg-blue-500 px-4 py-2 text-sm font-medium text-white">
                        Edit
                    </a>

                </div>

            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-4">

                <div>
                    <p class="text-sm text-gray-500">Tanggal</p>
                    <p class="mt-1 font-medium text-gray-800 dark:text-white">
                        {{ $receipt->date->format('d/m/Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Sumber</p>
                    <p class="mt-1 font-medium text-gray-800 dark:text-white">
                        {{ $receipt->source->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Gudang</p>
                    <p class="mt-1 font-medium text-gray-800 dark:text-white">
                        {{ $receipt->storage->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Pencatat</p>
                    <p class="mt-1 font-medium text-gray-800 dark:text-white">
                        {{ $receipt->user->name ?? '-' }}
                    </p>
                </div>

            </div>

            @if ($receipt->desc)
                <div class="mt-5">

                    <p class="text-sm text-gray-500">
                        Keterangan
                    </p>

                    <p class="mt-1 text-sm text-gray-700 dark:text-gray-300">
                        {{ $receipt->desc }}
                    </p>

                </div>
            @endif

        </div>


        {{-- Detail Barang --}}
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">

            <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4 dark:border-gray-800">

                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                        Barang yang Diterima
                    </h3>

                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Daftar barang yang masuk dalam penerimaan ini.
                    </p>
                </div>

                <a href="{{ route('receipts.details.create', $receipt->id) }}"
                    class="rounded-lg bg-blue-500 px-4 py-2 text-sm font-medium text-white hover:bg-blue-600">

                    + Tambah Barang

                </a>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="border-y border-gray-200 bg-gray-50 dark:border-gray-800 dark:bg-white/[0.02]">

                        <tr>

                            <th class="px-5 py-3 text-left text-sm font-medium text-gray-500">
                                No
                            </th>

                            <th class="px-5 py-3 text-left text-sm font-medium text-gray-500">
                                Barang
                            </th>

                            <th class="px-5 py-3 text-left text-sm font-medium text-gray-500">
                                Jumlah
                            </th>

                            <th class="px-5 py-3 text-left text-sm font-medium text-gray-500">
                                Satuan
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">

                        @forelse ($receipt->details as $detail)
                            <tr>

                                <td class="px-5 py-4 text-sm">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-5 py-4 text-sm font-medium">
                                    {{ $detail->item->name ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-sm">
                                    {{ $detail->qty }}
                                </td>

                                <td class="px-5 py-4 text-sm">
                                    {{ $detail->unit->name ?? '-' }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4" class="px-5 py-10 text-center text-sm text-gray-500">
                                    Belum ada barang dalam penerimaan ini.
                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        <div>
            <a href="{{ route('receipts.index') }}" class="text-sm text-gray-500 hover:text-gray-800">
                ← Kembali ke Penerimaan
            </a>
        </div>

    </div>
@endsection
