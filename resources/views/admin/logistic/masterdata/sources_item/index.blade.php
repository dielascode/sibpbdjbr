<div class="container mx-auto mt-5">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold">Data Sumber Barang</h2>
        <!-- Tombol mengarah ke halaman Create -->
        <a href="{{ route('sources.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Tambah Sumber</a>
    </div>

    <!-- Menampilkan pesan sukses -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="min-w-full bg-white border border-gray-300">
        <thead>
            <tr>
                <th class="py-2 px-4 border-b">No</th>
                <th class="py-2 px-4 border-b">Nama Sumber</th>
                <th class="py-2 px-4 border-b">Keterangan</th>
                <th class="py-2 px-4 border-b">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sources as $index => $source)
            <tr>
                <td class="py-2 px-4 border-b text-center">{{ $index + 1 }}</td>
                <td class="py-2 px-4 border-b">{{ $source->name }}</td>
                <td class="py-2 px-4 border-b">{{ $source->description ?? '-' }}</td>
                <td class="py-2 px-4 border-b text-center">
                    <!-- Tombol mengarah ke halaman Edit -->
                    <a href="{{ route('sources.edit', $source->id) }}" class="bg-yellow-500 text-white px-3 py-1 rounded text-sm">Edit</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>