@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Stok Barang" />

    @php
        $activePeriod = $periodInfo['period'] ?? 'all';
        $hasActiveFilter = $activePeriod !== 'all' || request()->filled('search') || request()->filled('status') || request()->filled('storage_id');

        $statCards = [
            [
                'label' => 'Total Barang',
                'value' => $summary['total'] ?? 0,
                'color' => 'text-gray-800 dark:text-white',
            ],
            [
                'label' => 'Barang Tersedia',
                'value' => $summary['tersedia'] ?? 0,
                'color' => 'text-green-600',
            ],
            [
                'label' => 'Stok Habis',
                'value' => $summary['habis'] ?? 0,
                'color' => 'text-red-600',
            ],
            [
                'label' => 'Hampir Expired',
                'value' => $summary['hampir'] ?? 0,
                'color' => 'text-orange-600',
            ],
        ];
    @endphp

    {{-- Kartu Ringkasan Statistik --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($statCards as $card)
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    {{ $card['label'] }}
                </p>
                <p class="mt-2 text-2xl font-semibold {{ $card['color'] }}">
                    {{ number_format($card['value']) }}
                </p>
            </div>
        @endforeach
    </div>

    {{-- Kontainer Tabel Stok --}}
    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">

        {{-- Header & Filter Berkala --}}
        <div class="border-b border-gray-200 px-5 py-4 dark:border-gray-800 sm:px-6"
            x-data="{ period: '{{ $activePeriod }}' }">

            <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                        Data Stok Barang
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Periode: <span class="font-medium text-gray-700 dark:text-gray-200">{{ $periodInfo['label'] ?? 'Semua Periode' }}</span>
                    </p>
                </div>

                {{-- Form Filter --}}
                <form method="GET" action="{{ route('stocks.index') }}" class="flex flex-wrap items-center gap-2">
                    {{-- Filter Periode --}}
                    <select name="period" x-model="period"
                        class="h-10 rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                        <option value="all">Semua Periode</option>
                        <option value="weekly">Mingguan</option>
                        <option value="monthly">Bulanan</option>
                    </select>

                    {{-- Pemilih Minggu --}}
                    <input type="week" name="week"
                        value="{{ $periodInfo['week'] ?? now()->format('o-\WW') }}"
                        x-show="period === 'weekly'"
                        :disabled="period !== 'weekly'"
                        class="h-10 rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">

                    {{-- Pemilih Bulan --}}
                    <input type="month" name="month"
                        value="{{ $periodInfo['month'] ?? now()->format('Y-m') }}"
                        x-show="period === 'monthly'"
                        :disabled="period !== 'monthly'"
                        class="h-10 rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">

                    {{-- Pencarian Nama Barang --}}
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari barang..."
                        class="h-10 rounded-lg border border-gray-300 px-3 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">

                    {{-- Filter Status Stok --}}
                    <select name="status"
                        class="h-10 rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                        <option value="">Semua Status</option>
                        <option value="tersedia" @selected(request('status') === 'tersedia')>Tersedia</option>
                        <option value="habis" @selected(request('status') === 'habis')>Habis</option>
                        <option value="expired" @selected(request('status') === 'expired')>Expired</option>
                        <option value="hampir_expired" @selected(request('status') === 'hampir_expired')>Hampir Expired</option>
                    </select>

                    <button type="submit"
                        class="h-10 rounded-lg bg-blue-500 px-4 text-sm font-medium text-white hover:bg-blue-600">
                        Cari
                    </button>

                    @if ($hasActiveFilter)
                        <a href="{{ route('stocks.index') }}"
                            class="inline-flex h-10 items-center justify-center rounded-lg border border-gray-300 px-3 text-sm font-medium text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/[0.05]">
                            Reset
                        </a>
                    @endif

                    <a href="{{ route('stocks.export-pdf', request()->query()) }}"
                        class="inline-flex h-10 items-center justify-center rounded-lg border border-gray-300 bg-white px-4 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-white/[0.03] dark:text-gray-400">
                        Export PDF
                    </a>
                </form>
            </div>
        </div>

        {{-- Tabel Data --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="border-b border-gray-200 bg-gray-50 dark:border-gray-800 dark:bg-gray-900">
                    <tr>
                        <th class="px-5 py-3 text-sm font-medium text-gray-600 dark:text-gray-300">No</th>
                        <th class="px-5 py-3 text-sm font-medium text-gray-600 dark:text-gray-300">Nama Barang</th>
                        <th class="px-5 py-3 text-sm font-medium text-gray-600 dark:text-gray-300">Jumlah Batch</th>
                        <th class="px-5 py-3 text-sm font-medium text-gray-600 dark:text-gray-300">Total Jumlah Masuk</th>
                        <th class="px-5 py-3 text-sm font-medium text-gray-600 dark:text-gray-300">Stok Tersedia</th>
                        <th class="px-5 py-3 text-sm font-medium text-gray-600 dark:text-gray-300">Expired Terdekat</th>
                        <th class="px-5 py-3 text-sm font-medium text-gray-600 dark:text-gray-300">Status</th>
                        <th class="px-5 py-3 text-sm font-medium text-gray-600 dark:text-gray-300">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse ($stocks as $index => $stock)
                        @php
                            $unitName = $stock->item?->unit?->name ?? '';
                            $expiryDate = $stock->nearest_expiry ? \Carbon\Carbon::parse($stock->nearest_expiry) : null;
                            $isExpired = $expiryDate?->isPast() ?? false;
                            $isAlmostExpired = $expiryDate && ! $isExpired && now()->diffInDays($expiryDate) <= 30;

                            if ($stock->total_stock <= 0) {
                                [$badgeLabel, $badgeClass] = ['Habis', 'bg-gray-100 text-gray-700'];
                            } elseif ($isExpired) {
                                [$badgeLabel, $badgeClass] = ['Expired', 'bg-red-100 text-red-700'];
                            } elseif ($isAlmostExpired) {
                                [$badgeLabel, $badgeClass] = ['Hampir Expired', 'bg-orange-100 text-orange-700'];
                            } else {
                                [$badgeLabel, $badgeClass] = ['Tersedia', 'bg-green-100 text-green-700'];
                            }
                        @endphp

                        <tr class="hover:bg-gray-50 dark:hover:bg-white/[0.02]">
                            <td class="px-5 py-4 text-sm text-gray-700 dark:text-gray-300">
                                {{ $stocks->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4">
                                <p class="text-sm font-medium text-gray-800 dark:text-white">
                                    {{ $stock->item->name ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-700 dark:text-gray-300">
                                {{ number_format($stock->total_batch) }}
                                <span class="text-gray-400">batch</span>
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-700 dark:text-gray-300">
                                {{ number_format($stock->total_qty_in) }}
                                @if ($unitName)
                                    <span class="text-gray-400">{{ $unitName }}</span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-sm font-semibold text-gray-800 dark:text-white">
                                {{ number_format($stock->total_stock) }}
                                @if ($unitName)
                                    <span class="font-normal text-gray-400">{{ $unitName }}</span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-700 dark:text-gray-300">
                                {{ $expiryDate ? $expiryDate->format('d-m-Y') : '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $badgeClass }}">
                                    {{ $badgeLabel }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <a href="{{ route('stocks.show', $stock->item_id) }}"
                                    class="text-sm font-medium text-blue-600 hover:text-blue-800">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-10 text-center text-sm text-gray-500 dark:text-gray-400">
                                Belum ada data stok barang pada periode ini.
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