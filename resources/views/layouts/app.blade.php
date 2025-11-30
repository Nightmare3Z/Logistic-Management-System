<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Judul dinamis -->
    <title>@yield('title', 'FITKOM JAYA')</title>

    <!-- Bootstrap CSS (via CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons (Sangat direkomendasikan untuk ikon) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">

    <!-- ======== HEADER (NAVBAR) ======== -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('home') }}">PT FITKOM JAYA</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    
                    <!-- Menu Navigasi Sesuai Soal -->
                    <li class="nav-item">
                        <!-- Kita gunakan request()->routeIs() untuk menandai menu aktif -->
                        <a class="nav-link {{ request()->routeIs('pengiriman.*') ? 'active' : '' }}" href="{{ route('pengiriman.index') }}">Pengiriman</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('produk.*') ? 'active' : '' }}" href="{{ route('produk.index') }}">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('gudang.*') ? 'active' : '' }}" href="{{ route('gudang.index') }}">Gudang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('kendaraan.*') ? 'active' : '' }}" href="{{ route('kendaraan.index') }}">Kendaraan</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
    <!-- ======== AKHIR HEADER ======== -->


    <!-- ======== KONTEN DINAMIS ======== -->
    <main class="container-fluid py-4">
        @yield('content')
    </main>
    <!-- ======== AKHIR KONTEN ======== -->
    

    <!-- Bootstrap JS (via CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script tambahan jika ada -->
    @stack('scripts')
</body>
</html>