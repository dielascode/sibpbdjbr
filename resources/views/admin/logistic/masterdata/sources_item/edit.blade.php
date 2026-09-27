<form action="{{ route('sources.update', $source->id) }}" method="POST">
    @csrf
    @method('PUT') <!-- Wajib ditambahkan untuk proses Update di Laravel -->
    
    <div class="mb-4">
        <label class="block font-medium text-gray-700">Pilih Sumber Barang *</label>
        <select name="name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
            <!-- Logika untuk menyeleksi otomatis pilihan yang ada di database -->
            <option value="BPBD Provinsi" {{ (old('name', $source->name) == 'BPBD Provinsi') ? 'selected' : '' }}>1. BPBD Provinsi</option>
            <option value="BNPB Pusat" {{ (old('name', $source->name) == 'BNPB Pusat') ? 'selected' : '' }}>2. BNPB Pusat</option>
            <option value="APBD Pemkab" {{ (old('name', $source->name) == 'APBD Pemkab') ? 'selected' : '' }}>3. APBD Pemkab</option>
        </select>
        @error('name')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-4">
        <label class="block font-medium text-gray-700">Keterangan (Opsional)</label>
        <input type="text" name="description" value="{{ old('description', $source->description) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        <small class="text-gray-500">Hanya huruf dan angka, tanpa simbol.</small>
        
        @error('description')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update Data</button>
</form>