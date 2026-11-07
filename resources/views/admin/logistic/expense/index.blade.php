@extends('layouts.app')

@section('content')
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


                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3">

                                    <a href="{{ route('expenses.show', $expense->id) }}"
                                        class="text-sm font-medium text-blue-600
                                               hover:text-blue-800">

                                        Detail

                                    </a>
                                    @canedit
                                    <a href="{{ route('expenses.edit', $expense->id) }}"
                                        class="rounded-lg bg-blue-500 px-4 py-2 text-sm font-medium text-white hover:bg-blue-600">
                                        Edit
                                    </a>
                                    @endcanedit`

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="px-5 py-10 text-center">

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
