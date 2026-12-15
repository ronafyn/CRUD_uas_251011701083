@extends('layouts.admin')

@section('content')
<h3>Edit Produk</h3>
@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach
    </div>
@endif
<form method="POST" action="{{ route('produk.update', $produk) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <label>Gambar (kosongkan kalau tidak diganti)</label><br>
    <img src="{{ asset('storage/'.$produk->gambar) }}" width="100" class="mb-2">
    <input type="file" name="gambar" class="form-control mb-2">
    <label>Nama Produk</label>
    <input type="text" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}" class="form-control mb-2">
    <label>Kategori</label>
    <select name="kategori" class="form-select mb-2">
    @foreach (['Makanan', 'Minuman', 'Fashion', 'Kerajinan'] as $k)
        <option value="{{ $k }}" @selected(old('kategori', $produk->kategori) == $k)>{{ $k }}</option>
    @endforeach
</select>
    <label>Harga</label>
    <input type="number" name="harga" value="{{ old('harga', $produk->harga) }}" class="form-control mb-2">
    <label>Deskripsi</label>
    <textarea name="deskripsi" class="form-control mb-3">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
    <button class="btn btn-primary">Update</button>
    <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection