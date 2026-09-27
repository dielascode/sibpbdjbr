<div class="container mx-auto mt-5">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded shadow-md">
        <h2 class="text-xl font-bold mb-4">Tambah Data Gudang</h2>

        <form action="{{ route('storages.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label for="name" class="block font-medium text-gray-700">Nama Gudang <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm @error('name') border-red-500 @enderror" placeholder="Contoh: Gudang Utama" required>
                <small class="text-gray-500">Hanya huruf dan angka (tanpa simbol).</small>
                
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="location" class="block font-medium text-gray-700">Lokasi / Keterangan Alamat (Opsional)</label>
                <input type="text" name="location" id="location" value="{{ old('location') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm @error('location') border-red-500 @enderror" placeholder="Contoh: Jl. Sudirman No. 12, Lantai 1">
                <small class="text-gray-500">Boleh menggunakan huruf, angka, spasi, titik, koma, dan strip.</small>
                
                @error('location')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('storages.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan Data</button>
            </div>
        </form>
    </div>
</div>