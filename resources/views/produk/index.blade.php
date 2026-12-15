@extends('layouts.admin')

@section('content')

<h3>Kelola Produk</h3>
@if (session('sukses'))
    <div class="alert alert-success">{{ session('sukses') }}</div>
@endif
<a href="{{ route('produk.create') }}" class="btn btn-primary mb-3">+ Tambah</a>
<a href="{{ route('produk.cetak') }}" class="btn btn-danger mb-3">Export PDF</a>

<div class="table-responsive">
<table id="tabel" class="table table-bordered bg-white">
    <thead>
        <tr><th>ID</th><th>Gambar</th><th>Nama Produk</th><th>Kategori</th><th>Harga</th><th>Deskripsi</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    @foreach ($produks as $p)
        <tr>
            <td>{{ $p->id_produk }}</td>
            <td><img src="{{ asset('storage/'.$p->gambar) }}" width="70"></td>
            <td>{{ $p->nama_produk }}</td>
            <td>{{ $p->kategori }}</td>
            <td>Rp{{ number_format($p->harga, 0, ',', '.') }}</td>
            <td>{{ $p->deskripsi }}</td>
            <td>
                <a href="{{ route('produk.show', $p) }}" class="btn btn-info btn-sm">Lihat</a>
                <a href="{{ route('produk.edit', $p) }}" class="btn btn-warning btn-sm">Edit</a>
                <form method="POST" action="{{ route('produk.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection

@section('script')
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script>new DataTable('#tabel');</script>
@endsection