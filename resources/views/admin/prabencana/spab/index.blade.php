@extends('layouts.app')

@section('content')
        {{-- PESAN BERHASIL --}}
        @if (session('success'))
            <div class="mb-5 rounded-lg border border-green-500 bg-green-500/10 px-4 py-3 text-green-500">
                <div class="flex items-center gap-2">
                    <span class="font-semibold">
                        Berhasil!
                    </span>

                    <span>
                        {{ session('success') }}
                    </span>
                </div>
            </div>
        @endif


        {{-- PESAN ERROR --}}
        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-red-500 bg-red-500/10 px-4 py-3 text-red-500">

                <div class="font-semibold">
                    Data tidak dapat diproses.
                </div>

                <ul class="mt-2 list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

    @if (isset($spab))

        @php
            $institutionName = match ($spab->institution) {
                'dispendikprov' => 'Dispendik Provinsi',
                'kemenag' => 'Kementerian Agama',
                'dispendikkab' => 'Dispendik Kabupaten',
                default => $spab->institution,
            };
        @endphp

        <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Profil Satuan Pendidikan Aman Bencana</p>
                    <h2 class="mt-1 text-2xl font-semibold text-gray-800 dark:text-white">{{ $spab->name }}</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        {{ $spab->level_education }} &middot; {{ $spab->village->name ?? '-' }}, {{ $spab->subdistrict->name ?? '-' }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('spab.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-white/[0.03] dark:text-gray-400 dark:hover:bg-white/[0.06]">
                        Kembali
                    </a>
                    @canedit
                    <a href="{{ route('spab.edit', $spab->id) }}"
                        class="inline-flex items-center justify-center rounded-lg bg-blue-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-600">
                        Edit SPAB
                    </a>
                    @endcanedit
                </div>
            </div>
        </div>

        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
                <p class="text-sm text-gray-500 dark:text-gray-400">Jumlah Siswa</p>
                <p class="mt-2 text-2xl font-semibold text-gray-800 dark:text-white">{{ number_format($spab->jumlah_siswa ?? 0, 0, ',', '.') }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">orang</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
                <p class="text-sm text-gray-500 dark:text-gray-400">Jumlah Guru</p>
                <p class="mt-2 text-2xl font-semibold text-gray-800 dark:text-white">{{ number_format($spab->jumlah_guru ?? 0, 0, ',', '.') }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">orang</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
                <p class="text-sm text-gray-500 dark:text-gray-400">Jumlah Tenaga Kependidikan</p>
                <p class="mt-2 text-2xl font-semibold text-gray-800 dark:text-white">{{ number_format($spab->jumlah_tenaga_kependidikan ?? 0, 0, ',', '.') }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">orang</p>
            </div>
        </div>

        <div class="mb-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Informasi Sekolah</h3>
                <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Instansi</dt>
                        <dd class="mt-1 text-sm font-medium text-gray-800 dark:text-white">{{ $institutionName }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Status</dt>
                        <dd class="mt-1 text-sm font-medium text-gray-800 dark:text-white">{{ $spab->status }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Tanggal Pelaksanaan</dt>
                        <dd class="mt-1 text-sm font-medium text-gray-800 dark:text-white">
                            {{ $spab->tanggal_pelaksanaan ? \Carbon\Carbon::parse($spab->tanggal_pelaksanaan)->format('d-m-Y') : '-' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Tanggal Dibuat</dt>
                        <dd class="mt-1 text-sm font-medium text-gray-800 dark:text-white">{{ $spab->created_at?->format('d-m-Y H:i') ?? '-' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Alamat</dt>
                        <dd class="mt-1 text-sm font-medium text-gray-800 dark:text-white">{{ $spab->address }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Deskripsi</dt>
                        <dd class="mt-1 whitespace-pre-line text-sm text-gray-800 dark:text-white">{{ $spab->desc }}</dd>
                    </div>
                </dl>
            </div>

            <div class="grid grid-cols-1 gap-6">
                <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Video YouTube</h3>
                    @if ($spab->youtube_url)
                        <a href="{{ $spab->youtube_url }}" target="_blank" rel="noopener noreferrer"
                            class="mt-4 inline-flex items-center rounded-lg bg-red-50 px-4 py-2.5 text-sm font-medium text-red-600 hover:bg-red-100 dark:bg-red-500/10 dark:text-red-400 dark:hover:bg-red-500/20">
                            Tonton Video
                        </a>
                    @else
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Belum ada video YouTube.</p>
                    @endif
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Dokumen SPAB</h3>
                    @if ($spab->dokumen_spab)
                        <a href="{{ route('spab.document', [$spab->id, basename($spab->dokumen_spab)]) }}" target="_blank" rel="noopener noreferrer"
                            class="mt-4 inline-flex items-center rounded-lg bg-blue-50 px-4 py-2.5 text-sm font-medium text-blue-600 hover:bg-blue-100 dark:bg-blue-500/10 dark:text-blue-400 dark:hover:bg-blue-500/20">
                            Lihat / Unduh Dokumen PDF
                        </a>
                    @else
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Belum ada dokumen SPAB.</p>
                    @endif
                </div>
            </div>
        </div>
    @else

    <div class="rounded-2xl border border-gray-200 bg-white pt-4 dark:border-gray-800 dark:bg-white/[0.03]">

        <!-- Header -->
        <div class="flex flex-col gap-2 px-5 mb-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                    SPAB (Satuan Pendidikan Aman Bencana)
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Kelola data Satuan Pendidikan Aman Bencana sistem SIBPBD.
                </p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">

                <!-- Search -->
                <form method="GET" action="{{ route('spab.index') }}">
                    <div class="relative">
                        <button type="submit" class="absolute -translate-y-1/2 ltr:left-4 rtl:right-4 top-1/2">
                            <svg class="fill-gray-500 dark:fill-gray-400" width="20" height="20" viewBox="0 0 20 20"
                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M3.04199 9.37381C3.04199 5.87712 5.87735 3.04218 9.37533 3.04218C12.8733 3.04218 15.7087 5.87712 15.7087 9.37381C15.7087 12.8705 12.8733 15.7055 9.37533 15.7055C5.87735 15.7055 3.04199 12.8705 3.04199 9.37381ZM9.37533 1.54218C5.04926 1.54218 1.54199 5.04835 1.54199 9.37381C1.54199 13.6993 5.04926 17.2055 9.37533 17.2055C11.2676 17.2055 13.0032 16.5346 14.3572 15.4178L17.1773 18.2381C17.4702 18.531 17.945 18.5311 18.2379 18.2382C18.5308 17.9453 18.5309 17.4704 18.2379 17.1775L15.4182 14.3575C16.5367 13.0035 17.2087 11.2671 17.2087 15.7055C16.5346 16.5346 17.2087 11.2671 17.2087 9.37381C17.2087 5.04835 13.7014 1.54218 9.37533 1.54218Z"
                                    fill="" />
                            </svg>
                        </button>

                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama sekolah / desa..."
                            class="h-[42px] w-full rounded-lg border border-gray-300 bg-transparent py-2.5 ltr:pl-[42px] ltr:pr-4 rtl:pr-[42px] rtl:pl-4 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-blue-800 xl:w-[250px]" />
                    </div>
                </form>

                <!-- Add Button -->
                @canedit
                <a href="{{ route('spab.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs hover:bg-blue-600">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M10 4.16669V15.8334M4.16667 10H15.8333" stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Tambah SPAB
                </a>
                @endcanedit

            </div>
        </div>

        <!-- Table -->
        <div class="overflow-hidden">
            <div class="max-w-full px-5 overflow-x-auto">
                <table class="w-full min-w-full">

                    <thead>
                        <tr class="border-gray-200 border-y dark:border-gray-700">
                            <th class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">Nomor</th>
                            <th class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">Nama Sekolah / SPAB</th>
                            <th class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">Jenjang</th>
                            <th class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">Kecamatan / Desa</th>
                            <th class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">Status</th>
                            <th class="px-4 py-3 font-normal text-gray-500 text-start text-theme-sm dark:text-gray-400">Detail</th>
                            @canedit
                            <th class="relative px-4 py-3"><span class="sr-only">Actions</span></th>
                            @endcanedit
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($spabs as $item)
                            <tr>
                                <!-- No -->
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ $loop->iteration }}
                                    </div>
                                </td>

                                <!-- Nama Sekolah -->
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">
                                        {{ $item->name }}
                                    </div>
                                </td>

                                <!-- Level Education -->
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-blue-100 text-blue-800 dark:bg-blue-500/10 dark:text-blue-400">
                                        {{ $item->level_education }}
                                    </span>
                                </td>

                                <!-- Kecamatan / Desa -->
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 dark:text-white">
                                        {{ $item->subdistrict->name ?? '-' }}
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $item->village->name ?? 'Desa ID: ' . $item->village_id }}
                                    </div>
                                </td>

                                <!-- Status Badge -->
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="text-sm">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-500/10 dark:text-green-400">
                                            {{ $item->status }}
                                        </span>
                                    </div>
                                </td>

                                <td class="px-4 py-4 whitespace-nowrap">
                                    <a href="{{ route('spab.show', $item->id) }}"
                                        class="inline-flex items-center rounded-lg bg-blue-50 px-3 py-2 text-sm font-medium text-blue-600 hover:bg-blue-100 dark:bg-blue-500/10 dark:text-blue-400 dark:hover:bg-blue-500/20">
                                        Detail
                                    </a>
                                </td>

                                {{-- Actions --}}
                                @canedit
                                <td class="px-4 py-4 text-sm font-medium text-right whitespace-nowrap">
                                    <div class="flex justify-center relative">
                                        <x-common.table-dropdown>
                                            <x-slot name="button">
                                                <button type="button" aria-haspopup="true" aria-expanded="false"
                                                    class="text-gray-500 dark:text-gray-400">
                                                    <svg class="fill-current" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M5.99902 10.245C6.96552 10.245 7.74902 11.0285 7.74902 11.995V12.005C7.74902 12.9715 6.96552 13.755 5.99902 13.755C5.03253 13.755 4.24902 12.9715 4.24902 12.005V11.995C4.24902 11.0285 5.03253 10.245 5.99902 10.245ZM17.999 10.245C18.9655 10.245 19.749 11.0285 19.749 11.995V12.005C19.749 12.9715 18.9655 13.755 17.999 13.755C17.0325 13.755 16.249 12.9715 16.249 12.005V11.995C16.249 11.0285 17.0325 10.245 17.999 10.245ZM13.749 11.995C13.749 11.0285 12.9655 10.245 11.999 10.245C11.0325 10.245 10.249 10.245 10.249 11.995V12.005C10.249 12.9655 11.0325 13.755 11.999 13.755C12.9655 13.755 13.749 12.9655 13.749 12.005V11.995Z"
                                                            fill="currentColor" />
                                                    </svg>
                                                </button>
                                            </x-slot>

                                            <x-slot name="content">
                                                <a href="{{ route('spab.edit', $item->id) }}"
                                                    class="flex w-full px-3 py-2 font-medium text-start text-gray-500 rounded-lg text-theme-xs hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300">
                                                    Edit
                                                </a>

                                                <form action="{{ route('spab.destroy', $item->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        onclick="return confirm('Yakin ingin menghapus data SPAB ini?')"
                                                        class="flex w-full px-3 py-2 font-medium text-start text-red-500 rounded-lg text-theme-xs hover:bg-gray-100 hover:text-red-500 dark:text-white-400 dark:hover:bg-white/5 dark:hover:text-gray-300">
                                                        Delete
                                                    </button>
                                                </form>
                                            </x-slot>
                                        </x-common.table-dropdown>
                                    </div>
                                </td>
                                @endcanedit
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()?->role === 'admin_praben' ? 7 : 6 }}" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Belum ada data SPAB.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if (isset($spabs) && method_exists($spabs, 'hasPages') && $spabs->hasPages())
        <div class="px-6 py-4 border-t border-gray-200 dark:border-white/[0.05]">
            {{ $spabs->withQueryString()->links() }}
        </div>
        @endif

    </div>
    @endif
@endsection