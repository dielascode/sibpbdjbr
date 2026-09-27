<form action="{{ route('sources.store') }}" method="POST">
    @csrf
    
    <!-- Bagian Dropdown -->
    <div class="mb-4">
        <label class="block font-medium text-gray-700">Pilih Sumber Barang *</label>
        <select name="name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
            <option value="" disabled {{ old('name') ? '' : 'selected' }}>-- Silakan Pilih --</option>
            <option value="BPBD Provinsi" {{ old('name') == 'BPBD Provinsi' ? 'selected' : '' }}>1. BPBD Provinsi</option>
            <option value="BNPB Pusat" {{ old('name') == 'BNPB Pusat' ? 'selected' : '' }}>2. BNPB Pusat</option>
            <option value="APBD Pemkab" {{ old('name') == 'APBD Pemkab' ? 'selected' : '' }}>3. APBD Pemkab</option>
        </select>
        @error('name')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Bagian Input Keterangan (Tanpa Simbol) -->
    <div class="mb-4">
        <label class="block font-medium text-gray-700">Keterangan (Opsional)</label>
        <input type="text" name="description" value="{{ old('description') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        <small class="text-gray-500">Hanya huruf dan angka, tanpa simbol.</small>
        
        @error('description')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan Data</button>
</form>