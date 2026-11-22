@extends('layouts.app')

@section('content')


    {{-- Notifikasi berhasil --}}
    @if (session('success'))
        <div class="mb-5 flex items-start gap-3 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700 dark:border-green-800 dark:bg-green-500/10 dark:text-green-400">
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>

            <div>
                <p class="font-semibold">Berhasil</p>
                <p>{{ session('success') }}</p>
            </div>
        </div>
    @endif

    {{-- Notifikasi gagal --}}
    @if (session('error'))
        <div class="mb-5 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-800 dark:bg-red-500/10 dark:text-red-400">
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>

            <div>
                <p class="font-semibold">Gagal</p>
                <p>{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <x-common.page-breadcrumb pageTitle="Pengeluaran Barang" />

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 mb-6">

        <div
            class="rounded-2xl border border-gray-200 bg-white p-5
                    dark:border-gray-800 dark:bg-white/[0.03]">

            <p class="text-sm text-gray-500 dark:text-gray-400">
                Total Pengeluaran
            </p>

            <p class="mt-2 text-2xl font-semibold text-gray-800 dark:text-white">
                {{ $expenses->total() }}
            </p>

        </div>


        <div
            class="rounded-2xl border border-gray-200 bg-white p-5
                    dark:border-gray-800 dark:bg-white/[0.03]">

            <p class="text-sm text-gray-500 dark:text-gray-400">
                Pengeluaran Hari Ini
            </p>

            <p class="mt-2 text-2xl font-semibold text-blue-600">

                {{ \App\Models\ExpenseHistory::whereDate('date', today())->count() }}

            </p>

        </div>


        <div
            class="rounded-2xl border border-gray-200 bg-white p-5
                    dark:border-gray-800 dark:bg-white/[0.03]">

            <p class="text-sm text-gray-500 dark:text-gray-400">
                Data Penerima
            </p>

            <p class="mt-2 text-2xl font-semibold text-gray-800 dark:text-white">

                {{ \App\Models\ExpenseHistory::distinct('recipient')->count('recipient') }}

            </p>

        </div>

    </div>


    <div class="rounded-2xl border border-gray-200 bg-white
                dark:border-gray-800 dark:bg-white/[0.03]">

        <div class="border-b border-gray-200 px-5 py-4
                    dark:border-gray-800 sm:px-6">

            <div class="flex flex-col gap-4 lg:flex-row
                        lg:items-center lg:justify-between">

                <div>

                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                        Data Pengeluaran Barang
                    </h3>

                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Daftar riwayat barang yang telah dikeluarkan dari gudang.
                    </p>

                </div>


                <div class="flex flex-col gap-2 sm:flex-row">

                    <form method="GET" class="flex gap-2">

                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nomor / penerima..."
                            class="h-10 rounded-lg border border-gray-300
                                   px-3 text-sm
                                   dark:border-gray-700
                                   dark:bg-gray-900
                                   dark:text-white">

                        <button type="submit"
                            class="rounded-lg bg-blue-500 px-4 py-2
                                   text-sm font-medium text-white
                                   hover:bg-blue-600">

                            Cari

                        </button>

                    </form>
                    @canedit

                    <a href="{{ route('expenses.create') }}"
                        class="inline-flex items-center justify-center
                               rounded-lg bg-green-500 px-4 py-2
                               text-sm font-medium text-white
                               hover:bg-green-600">

                        + Pengeluaran

                    </a>
                    @endcanedit
                </div>

            </div>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead
                    class="border-b border-gray-200 bg-gray-50
                              dark:border-gray-800 dark:bg-gray-900">

                    <tr>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            No
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Nomor Pengeluaran
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Tanggal
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Laporan Insiden
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Penerima
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Petugas
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Status
                        </th>

                        <th class="px-5 py-3 text-sm font-medium text-gray-500">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-200
                              dark:divide-gray-800">

                    @forelse ($expenses as $index => $expense)
                        <tr class="hover:bg-gray-50
                                   dark:hover:bg-white/[0.02]">

                            <td
                                class="px-5 py-4 text-sm
                                       text-gray-700 dark:text-gray-300">

                                {{ $expenses->firstItem() + $index }}

                            </td>



                            <td class="px-5 py-4">

                                <p
                                    class="text-sm font-semibold
                                          text-gray-800 dark:text-white">

                                    {{ $expense->expen_number }}

                                </p>

                            </td>


                            <td
                                class="px-5 py-4 text-sm
                                       text-gray-700 dark:text-gray-300">

                                {{ $expense->date->format('d-m-Y') }}

                            </td>


                            <td class="px-5 py-4">

                                <p
                                    class="text-sm text-gray-700
                                          dark:text-gray-300">

                                    {{ $expense->incidentReport->title ?? 'Laporan #' . $expense->incident_reports_id }}

                                </p>

                            </td>


                            <td class="px-5 py-4">

                                <p
                                    class="text-sm font-medium
                                          text-gray-800 dark:text-white">

                                    {{ $expense->recipient }}

                                </p>

                            </td>


                            <td
                                class="px-5 py-4 text-sm
                                       text-gray-700 dark:text-gray-300">

                                {{ $expense->user->name ?? '-' }}

                            </td>

                            <td class="px-5 py-4 text-sm">
                                @php
                                    $expenseStatusLabels = [
                                        'pending' => ['Menunggu Validasi', 'bg-amber-100 text-amber-800'],
                                        'approved' => ['Disetujui', 'bg-green-100 text-green-800'],
                                        'rejected' => ['Ditolak', 'bg-red-100 text-red-800'],
                                    ];

                                    [$expenseStatusLabel, $expenseStatusClass] =
                                        $expenseStatusLabels[$expense->status] ?? ['Tidak diketahui', 'bg-gray-100 text-gray-700'];
                                @endphp

                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $expenseStatusClass }}">
                                    {{ $expenseStatusLabel }}
                                </span>
                            </td>


                            <td class="px-5 py-4">
                                <div class="flex flex-wrap items-center gap-2">

                                    {{-- Tombol Detail --}}
                                    <a href="{{ route('expenses.show', $expense->id) }}"
                                        class="rounded-lg bg-blue-500 px-3 py-2 text-xs font-medium text-white hover:bg-blue-600">
                                        Detail
                                    </a>

                                    {{-- Tombol validasi khusus Kepala Divisi Logistik --}}
                                    @if (auth()->user()?->role === 'kepala_logistik' && $expense->status === 'pending')

                                        <form action="{{ route('expenses.approve', $expense->id) }}" method="POST"
                                            onsubmit="return confirm('Setujui pengeluaran ini?')">
                                            @csrf

                                            <button type="submit"
                                                class="rounded-lg bg-green-600 px-3 py-2 text-xs font-medium text-white hover:bg-green-700">
                                                Setujui
                                            </button>
                                        </form>

                                       <button type="button"
                                            onclick="document.getElementById('reject-expense-{{ $expense->id }}').showModal()"
                                            class="rounded-lg bg-red-600 px-3 py-2 text-xs font-medium text-white hover:bg-red-700">
                                            Tolak
                                        </button>
                                        {{-- Pop-up alasan penolakan --}}
                                      
                                       <dialog id="reject-expense-{{ $expense->id }}"
                                            style="position: fixed; inset: 0; margin: auto;"
                                            class="w-[calc(100%-2rem)] max-w-md max-h-[90vh] overflow-y-auto rounded-xl border-0 bg-white p-0 shadow-2xl backdrop:bg-black/50 dark:bg-gray-800">

                                            <div class="p-5">
                                                <div class="mb-4">
                                                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                                                        Tolak Pengeluaran Barang
                                                    </h3>
                                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                                        Masukkan alasan penolakan pengeluaran barang.
                                                    </p>
                                                </div>

                                                {{-- Nomor pengeluaran otomatis --}}
                                                <div class="mb-4">
                                                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
                                                        Nomor Pengeluaran
                                                    </label>

                                                    <input type="text"
                                                        value="{{ $expense->expen_number }}"
                                                        readonly
                                                        class="w-full rounded-lg border border-gray-300 bg-gray-100 px-3 py-2.5 text-sm font-medium text-gray-700 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                                </div>

                                                <form action="{{ route('expenses.reject', $expense->id) }}" method="POST">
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
                                                            onclick="document.getElementById('reject-expense-{{ $expense->id }}').close()"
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

                                   
                                    {{-- Tombol Edit dan Hapus khusus Admin Logistik --}}
                                    @if (
                                        auth()->user()?->role === 'admin_logistik'
                                        && $expense->status !== 'approved'
                                    )
                                        <a href="{{ route('expenses.edit', $expense->id) }}"
                                            class="rounded-lg bg-yellow-500 px-3 py-2 text-xs font-medium text-white hover:bg-yellow-600">
                                            Edit
                                        </a>

                                        <form action="{{ route('expenses.destroy', $expense->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus permintaan pengeluaran ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="rounded-lg bg-red-500 px-3 py-2 text-xs font-medium text-white hover:bg-red-600">
                                                Hapus Permintaan
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>

                            <td colspan="8" class="px-5 py-10 text-center">

                                <p
                                    class="text-sm text-gray-500
                                          dark:text-gray-400">

                                    Belum ada data pengeluaran barang.

                                </p>

                            </td>

                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>


        @if ($expenses->hasPages())
            <div class="border-t border-gray-200 px-5 py-4
                        dark:border-gray-800">

                {{ $expenses->links() }}

            </div>
        @endif

    </div>
@endsection
