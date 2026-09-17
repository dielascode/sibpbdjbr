@extends('admin.index')
@section('title', 'Edit Logistik')

@section('style')
    <style>
        * {
            font-family: 'Poppins', serif;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .card {
            width: 500px;
        }

        .card-header {
            background-color: #0d6efd;
            color: white;
            text-align: center;
        }

        .card-header h5 {
            margin: 0;
        }
    </style>
@endsection

@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h5>Edit Logistik</h5>
            </div>

            <div class="card-body">

                <form action="{{ route('logistik.update', $logistic->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Barang</label>
                        <input type="text" name="name" id="name" class="form-control"
                            value="{{ old('name', $logistic->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="category_id" class="form-label">
                            Kategori
                        </label>

                        <select name="category_id" id="category_id" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $logistic->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="storage_id" class="form-label">
                            Posisi Gudang
                        </label>

                        <select name="storage_id" id="storage_id" class="form-control" required>
                            <option value="">-- Pilih Gudang --</option>

                            @foreach ($storages as $storage)
                                <option value="{{ $storage->id }}"
                                    {{ old('storage_id', $logistic->storage_id) == $storage->id ? 'selected' : '' }}>
                                    {{ $storage->location_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="stock" class="form-label">
                            Stok
                        </label>

                        <input type="number" name="stock" id="stock" class="form-control"
                            value="{{ old('stock', $logistic->stock) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="expired_date" class="form-label">
                            Tanggal Kadaluarsa
                        </label>

                        <input type="date" name="expired_date" id="expired_date" class="form-control"
                            value="{{ old('expired_date', $logistic->expired_date) }}" required>
                    </div>

                    <button type="submit" class="btn btn-primary mt-3">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('logistik.index') }}" class="btn btn-secondary mt-3">
                        Batal
                    </a>

                </form>

            </div>
        </div>
    </div>
@endsection
```
