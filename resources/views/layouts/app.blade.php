<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lokal Merona</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Dancing+Script:wght@700&family=Cormorant+Garamond:ital,wght@1,600&display=swap" rel="stylesheet">
    <style>
        body { font-family:'Poppins', sans-serif; background:#fff7fa; }
        h1, h3 { color:#a3466c; font-weight:600; }
        .card { border:0; border-radius:16px; overflow:hidden; transition:.2s; }
        .row .card:hover { transform:translateY(-6px); box-shadow:0 12px 24px rgba(163,70,108,.25) !important; }
        .btn { border-radius:20px; }
        .btn-primary { background:#a3466c; border-color:#a3466c; }
        .btn-primary:hover { background:#7d3352; border-color:#7d3352; }
        .hero { background:linear-gradient(135deg,#f6dbe5,#fde8d8); border-radius:20px; padding:24px 20px; }
        .merona { font-family:'Dancing Script', cursive; font-size:32px; color:#ffe3ec; }
        .merona-judul { font-family:'Dancing Script', cursive; font-size:1.3em; }
        .tagline { font-family:'Cormorant Garamond', serif; font-style:italic; font-weight:600; font-size:22px; color:#7d3352; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar px-4" style="background:#a3466c">
    <a href="{{ route('home') }}" class="navbar-brand text-white fw-semibold">lokal <span class="merona">Merona</span></a>
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('home') }}" class="btn btn-light btn-sm px-3  {{ request()->routeIs('home') ? 'fw-bold border-bottom' : '' }}">Beranda</a>
        <a href="{{ route('tentang') }}" class="btn btn-light btn-sm px-3 {{ request()->routeIs('tentang') ? 'fw-bold border-bottom' : '' }}">Tentang</a>
        @guest
            <a href="{{ route('login') }}" class="btn btn-light btn-sm px-3">Administrator</a>
        @endguest
        @auth
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button class="btn btn-light btn-sm px-3">Logout</button>
            </form>
        @endauth
    </div>
</nav>
    <main class="container py-4 flex-grow-1">
        @yield('content')
    </main>
    <footer class="text-center text-white py-4 mt-5" style="background:#a3466c">
        <div class="fs-5">lokal <span class="merona">Merona</span></div>
        <small class="d-block">Made with love by Rona Fitriyani - 251011701083</small>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('script')
</body>
</html>