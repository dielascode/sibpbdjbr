@extends('layouts.app')

@section('content')

    <x-common.page-breadcrumb pageTitle="Detail Penerimaan Barang" />

    @php
        $statusLabels = [
            'draft' => ['Draf', 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300'],
            'pending' => ['Menunggu Validasi', 'bg-amber-100 text-amber-800 dark:bg-amber-500/10 dark:text-amber-400'],
            'approved' => ['Disetujui', 'bg-green-100 text-green-800 dark:bg-green-500/10 dark:text-green-400'],
            'rejected' => ['Ditolak', 'bg-red-100 text-red-800 dark:bg-red-500/10 dark:text-red-400'],
        ];
        [$statusLabel, $statusClass] = $statusLabels[$receipt->status] ?? [$receipt->status, 'bg-gray-100 text-gray-700'];
       $isAdminLogistik = in_array(
        auth()->user()?->role,
        ['admin_logistik', 'super_admin'],
        true
    );

    $canEditReceipt = $isAdminLogistik
        && in_array($receipt->status, ['pending', 'rejected'], true);
    @endphp

    <div class="space-y-5">

        @if (session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 dark:border-green-500/30 dark:bg-green-500/10 dark:text-green-400">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-400">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-400">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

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

                    @if ($canEditReceipt)
                        <a href="{{ route('receipts.edit', $receipt->id) }}"
                            class="rounded-lg bg-blue-500 px-4 py-2 text-sm font-medium text-white">
                            Edit
                        </a>

                        <form action="{{ route('receipts.destroy', $receipt->id) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus data penerimaan ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="rounded-lg bg-red-500 px-4 py-2 text-sm font-medium text-white hover:bg-red-600">
                                Hapus
                            </button>
                        </form>
                    @endif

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
                    <p class="text-sm text-gray-500">Status</p>
                    <p class="mt-1">
                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $statusClass }}">
                            {{ $statusLabel }}
                        </span>
                    </p>
                    @if ($receipt->submitted_at)
                        <p class="mt-1 text-xs text-gray-500">
                            Diajukan {{ $receipt->submitted_at->format('d/m/Y H:i') }}
                        </p>
                    @endif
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

       
        {{-- Informasi hasil validasi --}}
        @if ($receipt->status === 'rejected' && $receipt->rejection_reason)
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300">
                <p class="font-semibold">Alasan penolakan</p>
                <p class="mt-1">{{ $receipt->rejection_reason }}</p>

                @if ($receipt->reviewer)
                    <p class="mt-2 text-xs">
                        Ditinjau oleh {{ $receipt->reviewer->name }}
                        pada {{ $receipt->reviewed_at?->format('d/m/Y H:i') }}.
                    </p>
                @endif
            </div>
        @elseif ($receipt->status === 'approved' && $receipt->reviewer)
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-500/30 dark:bg-green-500/10 dark:text-green-300">
                Disetujui oleh {{ $receipt->reviewer->name }}
                pada {{ $receipt->reviewed_at?->format('d/m/Y H:i') }}.
            </div>
        @endif

        
        {{-- Validasi Kepala Logistik dan Super Admin --}}
        @if (
            in_array(auth()->user()?->role, ['kepala_logistik', 'super_admin'], true)
            && $receipt->status === 'pending'
        )
            <div class="grid gap-4 rounded-2xl border border-amber-200 bg-amber-50 p-5 dark:border-amber-500/30 dark:bg-amber-500/5 md:grid-cols-2">

                {{-- Tombol Setujui hanya jika detail barang tersedia --}}
                @if ($receipt->details->isNotEmpty())
                    <form action="{{ route('receipts.approve', $receipt) }}" method="POST" class="flex items-end">
                        @csrf

                        <button type="submit"
                            class="w-full rounded-lg bg-green-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-green-700"
                            onclick="return confirm('Setujui penerimaan ini dan catat stok barang?')">
                            Setujui dan Catat Stok
                        </button>
                    </form>
                @else
                    <div class="rounded-lg border border-amber-300 bg-white p-3 text-sm text-amber-700 dark:border-amber-500/30 dark:bg-gray-900 dark:text-amber-400">
                        Belum ada detail barang. Penerimaan belum dapat disetujui.
                    </div>
                @endif

                {{-- Tombol Tolak tetap tersedia --}}
                <form action="{{ route('receipts.reject', $receipt) }}" method="POST" class="space-y-2">
                    @csrf

                    <label for="rejection_reason"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Alasan penolakan
                    </label>

                    <textarea id="rejection_reason" name="rejection_reason" rows="2"
                        required maxlength="2000"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                        placeholder="Jelaskan alasan penolakan">{{ old('rejection_reason') }}</textarea>

                    @error('rejection_reason')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <button type="submit"
                        class="w-full rounded-lg bg-red-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-red-700"
                        onclick="return confirm('Tolak penerimaan ini?')">
                        Tolak Penerimaan
                    </button>
                </form>

            </div>
        @endif

        <div class="mt-6 rounded-2xl border border-gray-200 bg-white p-6">
            <h3 class="text-lg font-semibold text-gray-800">Lampiran</h3>

            <div class="mt-4 grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <p class="mb-2 text-sm text-gray-500">Foto Bukti</p>
                    @if ($receipt->photo)
                        <a href="{{ asset('storage/' . $receipt->photo) }}" target="_blank">
                            <img src="{{ asset('storage/' . $receipt->photo) }}" alt="Foto bukti"
                                class="h-48 w-full rounded-lg border border-gray-200 object-cover md:w-auto">
                        </a>
                    @else
                        <p class="text-sm text-gray-400">Tidak ada foto.</p>
                    @endif
                </div>

                <div>
                    <p class="mb-2 text-sm text-gray-500">Dokumen Pendukung</p>
                    @if ($receipt->document)
                        <a href="{{ asset('storage/' . $receipt->document) }}" target="_blank"
                        class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                            {{ basename($receipt->document) }}
                        </a>
                    @else
                        <p class="text-sm text-gray-400">Tidak ada dokumen.</p>
                    @endif
                </div>
            </div>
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
                @if ($canEditReceipt)
                    <a href="{{ route('receipts.details.create', $receipt->id) }}"
                        class="rounded-lg bg-blue-500 px-4 py-2 text-sm font-medium text-white hover:bg-blue-600">

                        + Tambah Barang

                    </a>
                @endif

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

                            <th class="px-5 py-3 text-left text-sm font-medium text-gray-500">
                                Nomor Batch
                            </th>

                            <th class="px-5 py-3 text-left text-sm font-medium text-gray-500">
                                Kedaluwarsa
                            </th>

                            <th class="px-5 py-3 text-left text-sm font-medium text-gray-500">
                                Aksi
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

                                <td class="px-5 py-4 text-sm">
                                    {{ $detail->batch_number ?? $detail->batchStock?->batch_number ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-sm">
                                    {{ $detail->expired_date ?? $detail->batchStock?->date_exp ?? '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        @if ($canEditReceipt)
                                            <a href="{{ route('receipts.details.edit', [$receipt->id, $detail->id]) }}"
                                                class="rounded-lg bg-yellow-500 px-3 py-2 text-xs font-medium text-white hover:bg-yellow-600">
                                                Edit
                                            </a>
                                            <form
                                                action="{{ route('receipts.details.destroy', [$receipt->id, $detail->id]) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus barang ini dari penerimaan?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="rounded-lg bg-red-500 px-3 py-2 text-xs font-medium text-white hover:bg-red-600">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-gray-400">Terkunci</span>
                                        @endif
                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="px-5 py-10 text-center text-sm text-gray-500">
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
