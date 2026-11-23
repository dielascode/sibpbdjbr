@extends('layouts.app')

@section('content')

 {{-- Notifikasi berhasil --}}
    @if (session('success'))
        <div class="mb-5 flex items-start gap-3 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700 dark:border-green-800 dark:bg-green-500/10 dark:text-green-400">
            <div>
                <p class="font-semibold">Berhasil</p>
                <p>{{ session('success') }}</p>
            </div>
        </div>
    @endif

    {{-- Notifikasi gagal dari validasi Laravel --}}
    @if ($errors->any())
        <div class="mb-5 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-800 dark:bg-red-500/10 dark:text-red-400">
            <div>
                <p class="font-semibold">Gagal</p>

                <ul class="mt-1 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Notifikasi gagal dari session --}}
    @if (session('error'))
        <div class="mb-5 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-800 dark:bg-red-500/10 dark:text-red-400">
            <div>
                <p class="font-semibold">Gagal</p>
                <p>{{ session('error') }}</p>
            </div>
        </div>
    @endif

<x-common.page-breadcrumb pageTitle="" :showHome="false" />

<div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
        <p class="text-sm text-gray-500 dark:text-gray-400">
            Total Penerimaan
        </p>
        <p class="mt-2 text-2xl font-semibold text-gray-800 dark:text-white">
            {{ $totalReceipts }}
        </p>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
        <p class="text-sm text-gray-500 dark:text-gray-400">
            Penerimaan Hari Ini
        </p>
        <p class="mt-2 text-2xl font-semibold text-blue-600">
            {{ $receiptsToday }}
        </p>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
        <p class="text-sm text-gray-500 dark:text-gray-400">
            Data Sumber
        </p>
        <p class="mt-2 text-2xl font-semibold text-gray-800 dark:text-white">
            {{ $totalSources }}
        </p>
    </div>
</div>

<div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">

    <div class="p-5 sm:p-6">

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-xl font-semibold text-gray-800 dark:text-white">
                    Penerimaan Barang
                </h2>

                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Kelola data penerimaan barang dari berbagai sumber.
                </p>
            </div>
            @canedit
            <a href="{{ route('receipts.create') }}"
                class="inline-flex items-center justify-center rounded-lg bg-blue-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-600">
                + Tambah Penerimaan
            </a>
            @endcanedit
        </div>

        {{-- Search --}}
        <form action="{{ route('receipts.index') }}" method="GET" class="mt-6">

            <div class="flex flex-col gap-2 sm:flex-row">

                <input type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nomor penerimaan, sumber, atau gudang..."
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:border-blue-500 focus:outline-none dark:border-gray-700 dark:text-white">

                <select name="status"
                    class="h-11 rounded-lg border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    <option value="">Semua status</option>
                    <option value="draft" @selected($status === 'draft')>Draf</option>
                    <option value="pending" @selected($status === 'pending')>Menunggu Validasi</option>
                    <option value="approved" @selected($status === 'approved')>Disetujui</option>
                    <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
                </select>

                <button type="submit"
                    class="rounded-lg bg-gray-800 px-5 text-sm font-medium text-white hover:bg-gray-900">
                    Cari
                </button>

            </div>

        </form>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-left">

            <thead class="border-y border-gray-200 bg-gray-50 dark:border-gray-800 dark:bg-white/[0.02]">

                <tr>
                    <th class="px-5 py-3 text-sm font-medium text-gray-500">
                        No
                    </th>

                    <th class="px-5 py-3 text-sm font-medium text-gray-500">
                        Nomor Penerimaan
                    </th>

                    <th class="px-5 py-3 text-sm font-medium text-gray-500">
                        Tanggal
                    </th>

                    <th class="px-5 py-3 text-sm font-medium text-gray-500">
                        Sumber
                    </th>

                    <th class="px-5 py-3 text-sm font-medium text-gray-500">
                        Gudang
                    </th>

                    <th class="px-5 py-3 text-sm font-medium text-gray-500">
                        Pencatat
                    </th>

                    <th class="px-5 py-3 text-sm font-medium text-gray-500">
                        Status
                    </th>

                    <th class="px-5 py-3 text-sm font-medium text-gray-500">
                        Aksi
                    </th>
                </tr>

            </thead>

            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">

                @forelse ($data as $item)

                    <tr>

                        <td class="px-5 py-4 text-sm text-gray-500">
                            {{ $data->firstItem() + $loop->index }}
                        </td>

                        <td class="px-5 py-4 text-sm font-medium text-gray-800 dark:text-white">
                            {{ $item->rec_number }}
                        </td>

                        <td class="px-5 py-4 text-sm text-gray-600 dark:text-gray-400">
                            {{ $item->date->format('d/m/Y') }}
                        </td>

                        <td class="px-5 py-4 text-sm text-gray-600 dark:text-gray-400">
                            {{ $item->source->name ?? '-' }}
                        </td>

                        <td class="px-5 py-4 text-sm text-gray-600 dark:text-gray-400">
                            {{ $item->storage->name ?? '-' }}
                        </td>

                        <td class="px-5 py-4 text-sm text-gray-600 dark:text-gray-400">
                            {{ $item->user->name ?? '-' }}
                        </td>

                        <td class="px-5 py-4 text-sm">
                            @php
                                $statusLabels = [
                                    'draft' => ['Draf', 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300'],
                                    'pending' => ['Menunggu Validasi', 'bg-amber-100 text-amber-800 dark:bg-amber-500/10 dark:text-amber-400'],
                                    'approved' => ['Disetujui', 'bg-green-100 text-green-800 dark:bg-green-500/10 dark:text-green-400'],
                                    'rejected' => ['Ditolak', 'bg-red-100 text-red-800 dark:bg-red-500/10 dark:text-red-400'],
                                ];
                                [$statusLabel, $statusClass] = $statusLabels[$item->status] ?? [$item->status, 'bg-gray-100 text-gray-700'];
                            @endphp
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>
                        </td>

                       <td class="px-5 py-4">
                            <div class="flex flex-wrap items-center gap-2">

                                <a href="{{ route('receipts.show', $item->id) }}"
                                    class="rounded-lg bg-blue-500 px-3 py-2 text-xs font-medium text-white hover:bg-blue-600">
                                    Detail
                                </a>

                                {{-- Tombol validasi khusus Kepala Divisi Logistik --}}
                                @if (auth()->user()?->role === 'kepala_logistik' && $item->status === 'pending')

                                    <form action="{{ route('receipts.approve', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Setujui penerimaan ini?')">
                                        @csrf
                                        <button type="submit"
                                            class="rounded-lg bg-green-600 px-3 py-2 text-xs font-medium text-white hover:bg-green-700">
                                            Setujui
                                        </button>
                                    </form>

                                   <button type="button"
                                        onclick="document.getElementById('reject-receipt-{{ $item->id }}').showModal()"
                                        class="rounded-lg bg-red-600 px-3 py-2 text-xs font-medium text-white hover:bg-red-700">
                                        Tolak
                                    </button>
                                  
                                   <dialog id="reject-receipt-{{ $item->id }}"
                                        style="position: fixed; inset: 0; margin: auto;"
                                        class="w-[calc(100%-2rem)] max-w-md max-h-[90vh] overflow-y-auto rounded-xl border-0 bg-white p-0 shadow-2xl backdrop:bg-black/50 dark:bg-gray-800">

                                        <div class="p-5">
                                            <div class="mb-4">
                                                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                                                    Tolak Penerimaan Barang
                                                </h3>
                                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                                    Masukkan alasan penolakan penerimaan barang.
                                                </p>
                                            </div>

                                            <div class="mb-4 rounded-lg bg-gray-100 p-3 dark:bg-gray-700">
                                                <p class="text-xs text-gray-500 dark:text-gray-300">
                                                    Nomor Penerimaan
                                                </p>
                                                <p class="mt-1 font-semibold text-gray-800 dark:text-white">
                                                    {{ $item->receipt_number ?? $item->nomor_penerimaan ?? '-' }}
                                                </p>
                                            </div>

                                            <form action="{{ route('receipts.reject', $item->id) }}" method="POST">
                                                @csrf

                                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
                                                    Alasan Penolakan <span class="text-red-500">*</span>
                                                </label>

                                               {{-- Nomor penerimaan otomatis --}}
                                                <div class="mb-4">
                                                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
                                                        Nomor Penerimaan
                                                    </label>

                                                    <input type="text"
                                                        value="{{ $item->rec_number }}"
                                                        readonly
                                                        class="w-full rounded-lg border border-gray-300 bg-gray-100 px-3 py-2.5 text-sm font-medium text-gray-700 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                                </div>

                                                <form action="{{ route('receipts.reject', $item->id) }}" method="POST">
                                                    @csrf

                                                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
                                                        Alasan Penolakan <span class="text-red-500">*</span>
                                                    </label>

                                                    <textarea
                                                        name="rejection_reason"
                                                        rows="5"
                                                        required
                                                        maxlength="2000"
                                                        placeholder="Tuliskan alasan penolakan secara jelas..."
                                                        class="w-full rounded-lg border border-gray-300 p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"></textarea>

                                                    <div class="mt-5 flex justify-end gap-2 border-t border-gray-200 pt-4 dark:border-gray-700">
                                                        <button type="button"
                                                            onclick="document.getElementById('reject-receipt-{{ $item->id }}').close()"
                                                            class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:text-gray-200">
                                                            Batal
                                                        </button>

                                                        <button type="submit"
                                                            class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
                                                            Kirim Penolakan
                                                        </button>
                                                    </div>
                                                </form>
                                        </div>
                                    </dialog>


                                @endif

                                {{-- Edit dan hapus tetap untuk Admin Logistik --}}
                                @if (auth()->user()?->role === 'admin_logistik' && in_array($item->status, ['draft', 'pending', 'rejected'], true))
                                    <a href="{{ route('receipts.edit', $item->id) }}"
                                        class="rounded-lg bg-yellow-500 px-3 py-2 text-xs font-medium text-white hover:bg-yellow-600">
                                        Edit
                                    </a>

                                    <form action="{{ route('receipts.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data penerimaan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="rounded-lg bg-red-500 px-3 py-2 text-xs font-medium text-white hover:bg-red-600">
                                            Hapus
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="8"
                            class="px-5 py-10 text-center text-sm text-gray-500">
                            Belum ada data penerimaan.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="p-5">
        {{ $data->links() }}
    </div>

</div>

@endsection
