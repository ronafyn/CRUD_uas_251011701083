@extends('layouts.app')

@section('content')
<style>
    .foto { width:100%; height:200px; object-fit:cover; }
    .kat-label { position:absolute; top:12px; left:12px; background:#fff; color:#a3466c; }
    .harga { color:#a3466c; font-size:20px; font-weight:600; }
    .produk-kartu { cursor:pointer; }
</style>

<div class="text-center mb-4 hero">
    <h1 class="my-1" style="font-size:40px">Lokal <span class="merona-judul">Merona</span></h1>
    <p class="tagline mb-0 mx-auto" style="max-width:520px">Wujud cinta dalam produk lokal UMKM</p>
    @auth
        <a href="{{ route('produk.index') }}" class="btn btn-outline-secondary btn-sm px-3 mt-3">Kelola Produk</a>
    @endauth
</div>

<div class="row g-4">
    @forelse ($produks as $p)
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card h-100 shadow-sm position-relative produk-kartu"
                 data-bs-toggle="modal" data-bs-target="#modalProduk"
                 data-nama="{{ $p->nama_produk }}"
                 data-kategori="{{ $p->kategori }}"
                 data-harga="Rp{{ number_format($p->harga, 0, ',', '.') }}"
                 data-deskripsi="{{ $p->deskripsi }}"
                 data-gambar="{{ asset('storage/'.$p->gambar) }}">
                <img src="{{ asset('storage/'.$p->gambar) }}" class="foto" alt="{{ $p->nama_produk }}">
                <span class="badge rounded-pill kat-label">{{ $p->kategori }}</span>
                <div class="card-body text-center">
                    <h5>{{ $p->nama_produk }}</h5>
                    <div class="harga">Rp{{ number_format($p->harga, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    @empty
        <p class="text-center">Belum ada produk.</p>
    @endforelse
</div>

<div class="modal fade" id="modalProduk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:460px">
        <div class="modal-content" style="border:0; border-radius:20px; overflow:hidden">
            <img id="mGambar" src="" alt="" style="width:100%; height:280px; object-fit:cover">
            <div class="modal-body text-center p-4">
                <span id="mKategori" class="badge rounded-pill mb-2" style="background:#fce4ec; color:#a3466c"></span>
                <h4 id="mNama" class="mb-2"></h4>
                <p id="mDeskripsi" class="text-muted"></p>
                <div id="mHarga" class="harga mb-3"></div>
                <button type="button" class="btn btn-primary px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    document.getElementById('modalProduk').addEventListener('show.bs.modal', e => {
        const d = e.relatedTarget.dataset;
        document.getElementById('mGambar').src = d.gambar;
        document.getElementById('mNama').textContent = d.nama;
        document.getElementById('mKategori').textContent = d.kategori;
        document.getElementById('mDeskripsi').textContent = d.deskripsi;
        document.getElementById('mHarga').textContent = d.harga;
    });
</script>
@endsection