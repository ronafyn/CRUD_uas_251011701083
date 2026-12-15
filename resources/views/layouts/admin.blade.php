<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Lokal Merona</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    <style>
        body { font-family:'Poppins', sans-serif; background:#fff7fa; }
        h3 { color:#a3466c; font-weight:600; }
        .sidebar { background:#3b1f2d; width:240px; }
        .merona { font-family:'Dancing Script', cursive; font-size:30px; color:#ffd6e4; }
        .menu { display:block; color:#fff; text-decoration:none; padding:10px 14px; border-radius:10px; }
        .menu:hover, .menu.aktif { background:#a3466c; color:#fff; }
        .btn-primary { background:#a3466c; border-color:#a3466c; }
        .btn-primary:hover { background:#7d3352; border-color:#7d3352; }
        @media (max-width:767px) { .sidebar { width:100%; } }
    </style>
</head>
<body>
    <div class="d-flex flex-column flex-md-row min-vh-100">
        <aside class="sidebar p-3 d-flex flex-column gap-2 flex-shrink-0">
            <div class="text-white fw-semibold fs-5 mb-3">lokal <span class="merona">Merona</span></div>
            <a href="{{ route('produk.index') }}" class="menu {{ request()->routeIs('produk.index', 'produk.show', 'produk.edit') ? 'aktif' : '' }}">📦 Kelola Produk</a>
            <a href="{{ route('produk.create') }}" class="menu {{ request()->routeIs('produk.create') ? 'aktif' : '' }}">➕ Tambah Produk</a>
            <a href="{{ route('home') }}" class="menu">🌸 Lihat Website</a>
            <form method="POST" action="{{ route('logout') }}" class="mt-auto">
                @csrf
                <button class="btn btn-outline-light w-100">Logout</button>
            </form>
        </aside>
        <main class="flex-grow-1 p-4" style="min-width:0">
            @yield('content')
        </main>
    </div>
    @yield('script')
</body>
</html>