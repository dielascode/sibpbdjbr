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
                        
                        @canedit
                        <td class="px-6 py-4 text-center">
                            <!-- Dropdown Action (Tiga titik horizontal) -->
                            <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                                <button @click="open = !open" class="text-gray-400 hover:text-gray-700 focus:outline-none">
                                    <!-- Ikon Titik 3 Horizontal seperti digambar -->
                                    <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewBox="0 0 16 3" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M2 0a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3Zm6.041 0a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM14 0a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3Z"/>
                                    </svg>
                                </button>
                                
                                <div x-show="open" style="display: none;" class="absolute right-8 top-0 z-10 w-32 rounded-lg border border-gray-100 bg-white shadow-lg">
                                    <ul class="py-2 text-left text-sm text-gray-700">
                                        <li>
                                            <a href="{{ route('kencana.edit', $item->id) }}" class="block px-4 py-2 hover:bg-gray-50">Edit</a>
                                        </li>
                                        <li>
                                            <form action="{{ route('kencana.destroy', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="block w-full px-4 py-2 text-left text-red-600 hover:bg-gray-50" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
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