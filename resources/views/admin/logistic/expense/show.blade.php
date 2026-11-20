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
                <p class="text-sm text-gray-500">Laporan Insiden</p>
                <p class="mt-1 text-sm font-medium text-gray-800">
                    {{ $expense->incidentReport?->label ?? '-' }}
                </p>
            </div>

            {{-- ...Penerima dan Keterangan tetap... --}}

            <div class="md:col-span-2">
                <p class="text-sm text-gray-500">Alamat Kejadian</p>
                <p class="mt-1 text-sm font-medium text-gray-800">
                    {{ $expense->address ?: '-' }}
                </p>
                @if ($expense->incidentReport?->latitude && $expense->incidentReport?->longitude)
                    <a href="https://www.google.com/maps?q={{ $expense->incidentReport->latitude }},{{ $expense->incidentReport->longitude }}"
                    target="_blank" rel="noopener"
                    class="mt-1 inline-block text-sm font-medium text-blue-600 hover:underline">
                        Lihat di Google Maps
                    </a>
                @endif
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

        <div class="mt-6 rounded-2xl border border-gray-200 bg-white p-6">
        <h3 class="text-lg font-semibold text-gray-800">Lampiran</h3>

        <div class="mt-4 grid grid-cols-1 gap-6 md:grid-cols-2">
            {{-- Foto --}}
            <div>
                <p class="mb-2 text-sm text-gray-500">Foto Bukti</p>
                @if ($expense->photo)
                    <a href="{{ asset('storage/' . $expense->photo) }}" target="_blank">
                        <img src="{{ asset('storage/' . $expense->photo) }}" alt="Foto bukti"
                            class="h-48 w-full rounded-lg border border-gray-200 object-cover md:w-auto">
                    </a>
                @else
                    <p class="text-sm text-gray-400">Tidak ada foto.</p>
                @endif
            </div>

            {{-- Dokumen --}}
            <div>
                <p class="mb-2 text-sm text-gray-500">Dokumen Pendukung</p>
                @if ($expense->document)
                    <a href="{{ asset('storage/' . $expense->document) }}" target="_blank"
                    class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        <svg class="h-5 w-5 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/>
                        </svg>
                        {{ basename($expense->document) }}
                    </a>
                @else
                    <p class="text-sm text-gray-400">Tidak ada dokumen.</p>
                @endif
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
            @canedit
            <a href="{{ route('expenses.details.create', $expense->id) }}"
                class="inline-flex items-center justify-center rounded-lg bg-blue-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-600">
                + Tambah Barang
            </a>
            @endcanedit

        </div>


        {{-- Persetujuan Kepala Divisi Logistik --}}
        @if (auth()->user()->role === 'kepala_logistik')

            <div class="mt-6 rounded-2xl border border-gray-200 bg-white p-5">

                <h3 class="text-lg font-semibold text-gray-800">
                    Persetujuan Pengeluaran
                </h3>

                <div class="mt-3">
                    <span class="text-sm font-medium">Status: </span>

                    @if ($expense->status === 'pending')
                        <span class="rounded-full bg-yellow-100 px-3 py-1 text-sm text-yellow-700">
                            Menunggu Persetujuan
                        </span>
                    @elseif ($expense->status === 'approved')
                        <span class="rounded-full bg-green-100 px-3 py-1 text-sm text-green-700">
                            Diterima
                        </span>
                    @elseif ($expense->status === 'rejected')
                        <span class="rounded-full bg-red-100 px-3 py-1 text-sm text-red-700">
                            Ditolak
                        </span>
                    @endif
                </div>

                @if ($expense->status === 'pending')

                    <div class="mt-5 flex flex-wrap gap-3">

                        {{-- Tombol Terima --}}
                        <form action="{{ route('expenses.approve', $expense->id) }}"
                            method="POST"
                            onsubmit="return confirm('Apakah kamu yakin ingin menerima pengeluaran ini?')">
                            @csrf

                            <button type="submit"
                                class="rounded-lg bg-green-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-green-700">
                                Terima
                            </button>
                        </form>

                        {{-- Tombol Tolak --}}
                        <button type="button"
                            onclick="document.getElementById('rejectExpenseForm').classList.toggle('hidden')"
                            class="rounded-lg bg-red-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-red-700">
                            Tolak
                        </button>

                    </div>

                    {{-- Form alasan penolakan --}}
                    <form id="rejectExpenseForm"
                        action="{{ route('expenses.reject', $expense->id) }}"
                        method="POST"
                        class="mt-4 hidden">

                        @csrf

                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Alasan Penolakan
                        </label>

                        <textarea name="rejection_reason"
                            rows="3"
                            required
                            maxlength="1000"
                            class="w-full rounded-lg border border-gray-300 p-3 text-sm"
                            placeholder="Masukkan alasan penolakan...">{{ old('rejection_reason') }}</textarea>

                        @error('rejection_reason')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <button type="submit"
                            onclick="return confirm('Apakah kamu yakin ingin menolak pengeluaran ini?')"
                            class="mt-3 rounded-lg bg-red-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-red-700">
                            Konfirmasi Tolak
                        </button>

                    </form>

                @elseif ($expense->status === 'rejected')

                    <div class="mt-4 rounded-lg bg-red-50 p-3">
                        <p class="text-sm font-medium text-red-700">
                            Alasan Penolakan:
                        </p>
                        <p class="mt-1 text-sm text-red-600">
                            {{ $expense->rejection_reason }}
                        </p>
                    </div>

                @endif

            </div>

        @endif



        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="border-b border-gray-200 bg-gray-50 dark:border-gray-800 dark:bg-gray-900">
                <th class="px-5 py-3 text-sm font-medium text-gray-500">
                    Lampiran
                </th>
                    <tr>
                    @canedit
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
                    @endcanedit
                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">

                    @forelse ($expense->details as $index => $detail)
                        <tr>
                            <td class="px-5 py-3 text-sm">
                                <div class="flex items-center gap-3">
                                    @if ($expense->photo)
                                        <a href="{{ asset('storage/' . $expense->photo) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $expense->photo) }}"
                                                class="h-12 w-12 rounded-lg object-cover" alt="Foto bukti">
                                        </a>
                                    @endif

                                    @if ($expense->document)
                                        <a href="{{ asset('storage/' . $expense->document) }}" target="_blank"
                                        class="text-blue-600 hover:underline">
                                            Dokumen
                                        </a>
                                    @endif

                                    @if (! $expense->photo && ! $expense->document)
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </div>
                            </td>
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
