<div class="container mx-auto mt-5 p-4 bg-white rounded shadow-md">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold text-gray-800">Master Data Gudang</h2>
        <a href="{{ route('storages.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded font-medium">
            + Tambah Gudang
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="py-3 px-4 border-b text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No</th>
                    <th class="py-3 px-4 border-b text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Gudang</th>
                    <th class="py-3 px-4 border-b text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Lokasi</th>
                    <th class="py-3 px-4 border-b text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($storages as $index => $storage)
                <tr class="hover:bg-gray-50">
                    <td class="py-3 px-4 whitespace-nowrap">{{ $index + 1 }}</td>
                    <td class="py-3 px-4 font-medium text-gray-900">{{ $storage->name }}</td>
                    <td class="py-3 px-4 text-gray-500">{{ $storage->location ?? '-' }}</td>
                    <td class="py-3 px-4 text-center whitespace-nowrap">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('storages.edit', $storage->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">Edit</a>
                            
                            <!-- Form untuk fitur Hapus (Delete) -->
                            <form action="{{ route('storages.destroy', $storage->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus gudang ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-4 text-center text-gray-500">Belum ada data gudang yang ditambahkan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>