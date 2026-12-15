@extends('layouts.admin')

@section('content')
<h3>Tambah Produk</h3>
@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach
    </div>
@endif
<form method="POST" action="{{ route('produk.store') }}" enctype="multipart/form-data">
    @csrf
    <label>Gambar</label>
    <input type="file" name="gambar" class="form-control mb-2">
    <label>Nama Produk</label>
    <input type="text" name="nama_produk" value="{{ old('nama_produk') }}" class="form-control mb-2">
    <label>Kategori</label>
    <select name="kategori" class="form-select mb-2">
    <option value="">-- Pilih Kategori --</option>
    @foreach (['Makanan', 'Minuman', 'Fashion', 'Kerajinan'] as $k)
        <option value="{{ $k }}" @selected(old('kategori') == $k)>{{ $k }}</option>
    @endforeach
</select>
    <label>Harga</label>
    <input type="number" name="harga" value="{{ old('harga') }}" class="form-control mb-2">
    <label>Deskripsi</label>
    <textarea name="deskripsi" class="form-control mb-3">{{ old('deskripsi') }}</textarea>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection