@extends('admin.index')
@section('title', 'List Logistic')
@section('content')
<div class="container mt-5">
    <h3>Daftar Logistik</h3>
    <button class="btn btn-primary mb-3">Tambah Logistik</button>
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
            </tr>
        </thead>
        <tbody>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
        </tbody>
    </table>
</div>

@endsection
