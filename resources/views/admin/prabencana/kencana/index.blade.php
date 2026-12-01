@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    
    <!-- Alert Notifikasi Keberhasilan -->
    @if(session('success'))
        <div class="mb-6 rounded-lg bg-green-50 p-4 text-sm text-green-700 border border-green-200" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <!-- Card Container (Persis seperti gambar) -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
        
        <!-- Header: Judul, Search, & Tombol -->
        <div class="p-6 flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-gray-100">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Kencana (Kecamatan Tangguh Bencana)</h2>
                <p class="text-sm text-gray-500 mt-1">Kelola data Kecamatan Tangguh Bencana sistem SIBPBD.</p>
            </div>
            
            <div class="flex flex-col sm:flex-row items-center gap-3">
                <!-- Search Box -->
                <form action="{{ route('kencana.index') }}" method="GET" class="relative w-full sm:w-64">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" 
                        class="block w-full rounded-lg border border-gray-300 py-2.5 pl-10 pr-4 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 outline-none" 
                        placeholder="Cari kecamatan...">
                </form>

                <!-- Tombol Tambah -->
                @canedit
                <a href="{{ route('kencana.create') }}" class="flex w-full sm:w-auto items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Tambah Kencana
                </a>
                @endcanedit
            </div>
        </div>

        <!-- Tabel Data -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-700">
                <thead class="bg-white text-gray-500 border-b border-gray-100">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-medium">Nomor</th>
                        <th scope="col" class="px-6 py-4 font-medium">Kecamatan</th>
                        <th scope="col" class="px-6 py-4 font-medium">Nama Aktivitas</th>
                        <th scope="col" class="px-6 py-4 font-medium">Status</th>
                        <th scope="col" class="px-6 py-4 font-medium">Tanggal Dibuat</th>
                        @canedit
                        <th scope="col" class="px-6 py-4 font-medium text-center"></th>
                        @endcanedit
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($kencanas as $index => $item)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="px-6 py-4 text-gray-500">
                            {{ $kencanas->firstItem() + $index }}
                        </td>
                        
                        <td class="px-6 py-4 font-medium text-gray-900">
                            {{ $item->subdistrict->name ?? '-' }}
                        </td>
                        
                        <td class="px-6 py-4">
                            {{ $item->activity_name }}
                        </td>
                        
                        <td class="px-6 py-4">
                            <!-- Badge Status sesuai referensi Destana -->
                            @if($item->status == 'Perencanaan')
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-gray-300 bg-white px-3 py-1 text-xs font-medium text-gray-600">
                                    <span class="h-1.5 w-1.5 rounded-full bg-gray-500"></span>
                                    Perencanaan
                                </span>
                            @elseif($item->status == 'Sedang Berjalan')
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-yellow-300 bg-white px-3 py-1 text-xs font-medium text-yellow-600">
                                    <span class="h-1.5 w-1.5 rounded-full bg-yellow-500"></span>
                                    Sedang Berjalan
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-green-300 bg-white px-3 py-1 text-xs font-medium text-green-600">
                                    <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                    Selesai
                                </span>
                            @endif
                        </td>
                        
                        <td class="px-6 py-4 text-gray-500">
                            {{ $item->created_at->format('d-m-Y H:i') }}
                        </td>
                        
                       {{-- Actions --}}
                        @canedit
                        <td class="px-4 py-4 text-sm font-medium text-right whitespace-nowrap">
                            <div class="flex justify-center relative">
                                <x-common.table-dropdown>
                                    <x-slot name="button">
                                        <button type="button"
                                            aria-haspopup="true"
                                            aria-expanded="false"
                                            class="text-gray-500 dark:text-gray-400">
                                            <svg class="fill-current" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M5.99902 10.245C6.96552 10.245 7.74902 11.0285 7.74902 11.995V12.005C7.74902 12.9715 6.96552 13.755 5.99902 13.755C5.03253 13.755 4.24902 12.9715 4.24902 12.005V11.995C4.24902 11.0285 5.03253 10.245 5.99902 10.245ZM17.999 10.245C18.9655 10.245 19.749 11.0285 19.749 11.995V12.005C19.749 12.9715 18.9655 13.755 17.999 13.755C17.0325 13.755 16.249 12.9715 16.249 12.005V11.995C16.249 11.0285 17.0325 10.245 17.999 10.245ZM13.749 11.995C13.749 11.0285 12.9655 10.245 11.999 10.245C11.0325 10.245 10.249 11.0285 10.249 11.995V12.005C10.249 12.9715 11.0325 13.755 11.999 13.755C12.9655 13.755 13.749 12.9715 13.749 12.005V11.995Z"
                                                    fill="currentColor" />
                                            </svg>
                                        </button>
                                    </x-slot>

                                    <x-slot name="content">
                                        <a href="{{ route('kencana.edit', $item->id) }}"
                                            class="flex w-full px-3 py-2 font-medium text-start text-gray-500 rounded-lg text-theme-xs hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300">
                                            Edit
                                        </a>

                                        <form action="{{ route('kencana.destroy', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                onclick="return confirm('Yakin ingin menghapus data kencana ini?')"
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
                        <td colspan="{{ auth()->user()?->role === 'admin_praben' ? 6 : 5 }}" class="px-6 py-8 text-center text-gray-500">
                            Tidak ada data Kencana yang ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination Section -->
        @if($kencanas->hasPages())
        <div class="border-t border-gray-100 p-4">
            {{ $kencanas->withQueryString()->links() }}
        </div>
        @endif

    </div>
</div>
@endsection