
@extends('layouts.app')

@section('content')
<div class="w-full space-y-6">

    {{-- Header halaman --}}
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Permintaan Logistik TRC
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Daftar kebutuhan logistik yang diajukan oleh Tim TRC.
            </p>
        </div>

        <div class="text-sm text-gray-500">
            Total permintaan:
            <span class="font-semibold text-gray-800">
                {{ $requests->total() }}
            </span>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <strong>Proses gagal:</strong>
            <ul class="mt-2 list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tabel permintaan --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 px-5 py-4">
            <h3 class="font-semibold text-gray-800">
                Daftar Permintaan TRC
            </h3>
            <p class="mt-1 text-xs text-gray-500">
                Informasi pengajuan dan tindakan pengelolaan kebutuhan barang.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1150px] table-auto text-left text-sm">

                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="w-14 whitespace-nowrap px-5 py-4 font-semibold">
                            No.
                        </th>
                        <th class="min-w-[190px] px-5 py-4 font-semibold">
                            Nomor Permintaan
                        </th>
                        <th class="min-w-[140px] px-5 py-4 font-semibold">
                            Pengaju
                        </th>
                        <th class="min-w-[160px] px-5 py-4 font-semibold">
                            Barang
                        </th>
                        <th class="min-w-[110px] px-5 py-4 font-semibold">
                            Jumlah
                        </th>
                        <th class="min-w-[110px] px-5 py-4 font-semibold">
                            Prioritas
                        </th>
                        <th class="min-w-[160px] px-5 py-4 font-semibold">
                            Status
                        </th>
                        <th class="min-w-[280px] px-5 py-4 font-semibold">
                            Tindakan
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 text-gray-700">

                    @forelse($requests as $requestItem)

                        @php
                            $statusColors = [
                                'submitted' => 'bg-yellow-100 text-yellow-800',
                                'approved' => 'bg-green-100 text-green-800',
                                'rejected' => 'bg-red-100 text-red-800',
                                'prepared' => 'bg-blue-100 text-blue-800',
                                'distributed' => 'bg-indigo-100 text-indigo-800',
                                'received' => 'bg-emerald-100 text-emerald-800',
                            ];

                            $statusLabels = [
                                'submitted' => 'Menunggu Persetujuan',
                                'approved' => 'Disetujui',
                                'rejected' => 'Ditolak',
                                'prepared' => 'Disiapkan',
                                'distributed' => 'Didistribusikan',
                                'received' => 'Diterima TRC',
                            ];
                        @endphp

                        <tr class="transition hover:bg-gray-50">

                            <td class="whitespace-nowrap px-5 py-4 text-gray-500">
                                {{ $requests->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-gray-800">
                                    {{ $requestItem->request_number }}
                                </p>
                                <p class="mt-1 max-w-[220px] text-xs leading-5 text-gray-500">
                                    {{ $requestItem->purpose }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <span class="font-medium text-gray-700">
                                    {{ $requestItem->requestedBy?->name ?? '-' }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-gray-800">
                                    {{ $requestItem->item_name }}
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $requestItem->category ?? '-' }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="font-semibold text-gray-800">
                                    {{ $requestItem->quantity }}
                                </span>
                                <span class="text-gray-500">
                                    {{ $requestItem->unit }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                {{ ucfirst($requestItem->priority ?? '-') }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold {{ $statusColors[$requestItem->status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ $statusLabels[$requestItem->status] ?? ucfirst($requestItem->status) }}
                                </span>
                            </td>

                            <td class="px-5 py-4">

                                @if(auth()->user()->role === 'kepala_logistik'
                                    && $requestItem->status === 'submitted')

                                    <form
                                        action="{{ route('logistic.trc-requests.review', $requestItem->id) }}"
                                        method="POST"
                                        class="w-full space-y-2"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <textarea
                                            name="review_note"
                                            rows="2"
                                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                                            placeholder="Catatan persetujuan atau penolakan"
                                        ></textarea>

                                        <div class="flex flex-wrap gap-2">
                                            <button
                                                type="submit"
                                                name="decision"
                                                value="approved"
                                                class="rounded-lg bg-green-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-green-700"
                                                onclick="return confirm('Setujui permintaan ini?')"
                                            >
                                                Setujui
                                            </button>

                                            <button
                                                type="submit"
                                                name="decision"
                                                value="rejected"
                                                class="rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-red-700"
                                                onclick="return confirm('Tolak permintaan ini?')"
                                            >
                                                Tolak
                                            </button>
                                        </div>
                                    </form>

                                @elseif(in_array(auth()->user()->role, ['admin_logistik', 'super_admin'])
                                    && $requestItem->status === 'approved')

                                    <form
                                        action="{{ route('logistic.trc-requests.prepare', $requestItem->id) }}"
                                        method="POST"
                                        class="w-full space-y-2"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <label class="block text-xs font-medium text-gray-600">
                                            Jumlah disiapkan
                                        </label>

                                        <input
                                            type="number"
                                            name="prepared_quantity"
                                            min="1"
                                            step="1"
                                            max="{{ $requestItem->approved_quantity }}"
                                            required
                                            placeholder="Jumlah barang"
                                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                                        >

                                        <button
                                            type="submit"
                                            class="rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-blue-700"
                                            onclick="return confirm('Simpan jumlah persiapan barang?')"
                                        >
                                            Simpan Persiapan
                                        </button>
                                    </form>

                                @elseif(in_array(auth()->user()->role, ['admin_logistik', 'super_admin'])
                                    && $requestItem->status === 'prepared')

                                    <form
                                        action="{{ route('logistic.trc-requests.distribute', $requestItem->id) }}"
                                        method="POST"
                                        class="w-full space-y-2"
                                    >
                                        @csrf

                                        <label class="block text-xs font-medium text-gray-600">
                                            Barang master
                                        </label>

                                        <select
                                            name="item_id"
                                            required
                                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                                        >
                                            <option value="">Pilih barang</option>

                                            @foreach($items as $item)
                                                @if(mb_strtolower(trim($item->name)) === mb_strtolower(trim($requestItem->item_name)))
                                                    <option value="{{ $item->id }}">
                                                        {{ $item->name }}
                                                        ({{ $item->unit?->name ?? 'Tanpa satuan' }})
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>

                                        <label class="block text-xs font-medium text-gray-600">
                                            Tanggal distribusi
                                        </label>

                                        <input
                                            type="date"
                                            name="date"
                                            value="{{ now()->toDateString() }}"
                                            max="{{ now()->toDateString() }}"
                                            required
                                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                                        >

                                        <button
                                            type="submit"
                                            class="rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-indigo-700"
                                            onclick="return confirm('Distribusikan barang dan perbarui stok?')"
                                        >
                                            Distribusikan
                                        </button>
                                    </form>

                                @elseif($requestItem->status === 'rejected')

                                    <span class="text-sm text-red-600">
                                        {{ $requestItem->review_note ?: 'Permintaan ditolak.' }}
                                    </span>

                                @elseif($requestItem->status === 'distributed')

                                    <span class="text-sm text-indigo-600">
                                        Barang sudah didistribusikan.
                                    </span>

                                @elseif($requestItem->status === 'received')

                                    <span class="text-sm text-green-600">
                                        Barang sudah diterima Tim TRC.
                                    </span>

                                @else

                                    <span class="text-sm text-gray-400">-</span>

                                @endif

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="px-5 py-14 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-gray-100">
                                        <svg
                                            class="h-7 w-7 text-gray-400"
                                            xmlns="http://www.w3.org/2000/svg"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="1.5"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M20.25 7.5l-8.25-4.5L3.75 7.5m16.5 0L12 12m8.25-4.5v9L12 21l-8.25-4.5v-9m16.5 0L12 12m0 0L3.75 7.5m8.25 4.5v9"
                                            />
                                        </svg>
                                    </div>

                                    <p class="font-semibold text-gray-700">
                                        Belum ada permintaan logistik TRC
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        Pengajuan kebutuhan dari Tim TRC akan muncul di sini.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($requests->hasPages())
            <div class="border-t border-gray-200 px-5 py-4">
                {{ $requests->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
