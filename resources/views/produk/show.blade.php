@extends('layouts.admin')

@section('content')
<div class="card mx-auto" style="max-width:420px">
    <img src="{{ asset('storage/'.$produk->gambar) }}" class="card-img-top">
    <div class="card-body">
        <h4>{{ $produk->nama_produk }}</h4>
        <p>ID: {{ $produk->id_produk }} | Kategori: {{ $produk->kategori }}</p>
        <h5>Rp{{ number_format($produk->harga, 0, ',', '.') }}</h5>
        <p>{{ $produk->deskripsi }}</p>
        <a href="{{ route('produk.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection