@extends('admin.index')
@section('title', 'List Logistic')
@section('style')
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        .logistic-container {
            padding: 30px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .page-header h3 {
            font-weight: 600;
            margin: 0;
            color: #212529;
        }

        .page-header p {
            margin: 5px 0 0;
            color: #6c757d;
            font-size: 14px;
        }

        .table-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
            overflow: hidden;
        }

        .table-card-header {
            padding: 20px 25px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-card-header h5 {
            margin: 0;
            font-weight: 600;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .table {
            margin-bottom: 0;
            vertical-align: middle;
        }

        .table thead th {
            background-color: #f8f9fa;
            color: #495057;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            padding: 15px;
        }

        .table tbody td {
            padding: 14px 15px;
            font-size: 13px;
            white-space: nowrap;
        }

        .table tbody tr {
            transition: 0.2s;
        }

        .table tbody tr:hover {
            background-color: #f8fbff;
        }

        .product-name {
            font-weight: 600;
            color: #212529;
        }

        .stock-number {
            font-weight: 600;
        }

        .badge-status {
            background-color: #d1e7dd;
            color: #146c43;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
        }

        .btn-add {
            border-radius: 8px;
            padding: 9px 16px;
            font-size: 13px;
            font-weight: 500;
        }

        .btn-action {
            border-radius: 7px;
            font-size: 12px;
            padding: 6px 10px;
        }

        .empty-data {
            text-align: center;
            padding: 40px;
            color: #6c757d;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid logistic-container">
        <div class="page-header">
            <div>
                <h3>Daftar Logistik</h3>
                <p>Kelola data persediaan dan logistik gudang BPBD Jember.</p>
            </div>
            <div class="">
                <a href="{{ route('logistik.create') }}" class="btn btn-primary btn-add">+ Tambah Logistik</a>
            <a href="" class="btn btn-success btn-add">Logistik Keluar</a>
            </div>
        </div>
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        <div class="table-card">
            <div class="table-card-header">
                <h5>Data Logistik</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Posisi Gudang</th>
                            <th>Stok</th>
                            <th>Expired</th>
                            <th>Status</th>
                            <th>Tanggal Input Terakhir</th>
                            <th>Diinput Oleh</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logistic as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td><span class="product-name">{{ $item->name }}</span></td>
                                <td>{{ $item->category->name ?? '-' }}</td>
                                <td>{{ $item->storage->location_name ?? '-' }}</td>
                                <td><span class="stock-number">{{ $item->stock }}</span></td>
                                <td>{{ $item->expired_date }}</td><td>
                                    @if ($item->stock > 0)
                                        <span class="badge-status">Tersedia</span>
                                    @else
                                        <span class="badge bg-danger">Habis</span>
                                    @endif
                                </td>
                                <td>{{ $item->updated_at->format('d-m-Y H:i') }}</td>
                                <td>{{ $item->user->name ?? '-' }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('logistik.edit', $item->id) }}" class="btn btn-warning btn-action">Edit</a>
                                        <form action="{{ route('logistik.destroy', $item->id) }}" method="POST"
                                            style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-action" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="empty-data">Belum ada data logistik.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
