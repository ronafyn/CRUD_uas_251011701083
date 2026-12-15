@extends('layouts.app')

@section('content')
<div class="card shadow-sm p-4 mx-auto mt-4 text-center" style="max-width:420px">
    <small class="text-uppercase" style="letter-spacing:3px; color:#a3466c">✿ Di Balik Lokal Merona ✿</small>
    <img src="{{ asset('img/rona.jpg') }}" alt="Rona Fitriyani" class="rounded-circle mx-auto my-3"
         style="width:160px; height:160px; object-fit:cover; border:6px solid #f6dbe5">
    <h4 class="mb-1">Rona Fitriyani</h4>
    <p class="text-muted small mb-2">Mahasiswi Sistem Informasi, Universitas Pamulang</p>
    <p class="tagline mb-0">"For everyone, Made with Love - Rona "</p>
</div>
<div class="text-center mb-4 hero">
    <h1 class="my-1" style="font-size:40px">Tentang Lokal <span class="merona-judul">Merona</span></h1>
    <p class="tagline mb-0"> Wadah cinta untuk para penggiat UMKM</p>
</div>

<div class="card shadow-sm p-4 mx-auto mb-4 text-center" style="max-width:760px">
    <p class="mb-0"><strong>Lokal Merona</strong> adalah etalase digital untuk produk UMKM. Di sini kamu bisa menemukan makanan, minuman, fashion, dan kerajinan lokal lengkap dengan harga serta deskripsinya. Kami ingin karya pelaku usaha kecil lebih mudah dikenal dan makin dicintai.</p>
</div>

<div class="row g-3 text-center mx-auto" style="max-width:760px">
    @foreach (['✿' => ['Karya Lokal', 'Mengangkat produk buatan pelaku UMKM.'], '♡' => ['Dibuat Sepenuh Hati', 'Setiap produk punya cerita dan usaha di baliknya.'], '☀' => ['Mudah Ditemukan', 'Produk tersusun rapi sesuai kategori.']] as $simbol => [$judul, $isi])
        <div class="col-md-4">
            <div class="card h-100 shadow-sm p-3">
                <div class="fs-2" style="color:#a3466c">{{ $simbol }}</div>
                <h5>{{ $judul }}</h5>
                <small class="text-muted">{{ $isi }}</small>
            </div>
        </div>
    @endforeach
</div>

<div class="text-center mt-4">
    <a href="{{ route('home') }}" class="btn btn-primary px-4">Jelajahi Produk</a>
</div>
@endsection