@extends('admin.index')
@section('title', 'Tambah Logistik')
@section('style')
    <style>
        * {
            font-family: 'Poppins', serif;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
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
                <h5>Tambah Logistik</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('logistik.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Barang</label>
                        <input type="text" name="name" id="name" class="form-control">
                    </div>
                    <div class="mb-3" class="form-label">
                        <label for="">Kategori</label>
                        <select name="category_id" id="category_id" class="form-control">
                            <option value="">-- Pilih Kategori --</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3" class="form-label">
                        <label for="">Posisi Gudang</label>
                        <select name="storage_id" id="storage_id" class="form-control">
                            <option value="">-- Pilih Gudang --</option>

                            @foreach ($storages as $storage)
                                <option value="{{ $storage->id }}">
                                    {{ $storage->location_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3" class="form-label">
                        <label for="">Stok</label>
                        <input type="number" name="stock" id="stock" class="form-control">
                    </div>
                    <div class="mb-3" class="form-label">
                        <label for="">Tanggal Kadaluarsa</label>
                        <input type="date" name="expired_date" id="expired_date" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">+ Tambah Logistik</button>
                </form>
            </div>
        </div>
    </div>
@endsection
