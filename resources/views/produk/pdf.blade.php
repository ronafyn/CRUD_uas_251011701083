<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
    </style>
</head>
<body>
    <h2 style="text-align:center">Laporan Data Produk UMKM</h2>
    <table>
        <tr><th>ID</th><th>Gambar</th><th>Nama Produk</th><th>Kategori</th><th>Harga</th><th>Deskripsi</th></tr>
        @foreach ($produks as $p)
        <tr>
            <td>{{ $p->id_produk }}</td>
            <td><img src="data:{{ mime_content_type(storage_path('app/public/'.$p->gambar)) }};base64,{{ base64_encode(file_get_contents(storage_path('app/public/'.$p->gambar))) }}" width="60"></td>
            <td>{{ $p->nama_produk }}</td>
            <td>{{ $p->kategori }}</td>
            <td>Rp{{ number_format($p->harga, 0, ',', '.') }}</td>
            <td>{{ $p->deskripsi }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>