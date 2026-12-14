<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="RasaLoka - direktori tempat kuliner pilihan di Tangerang Selatan dan sekitarnya.">
    <title>@yield('title', 'Jelajah Tempat Kuliner') | RasaLoka</title>
    <link rel="icon" href="{{ asset('assets/img/favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/aos/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/public.css') }}">
</head>
<body class="public-body">
    <nav class="navbar navbar-expand-lg fixed-top site-nav" id="siteNav">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <span class="brand-mark"><i class="bi bi-fire"></i></span>
                <span class="d-flex flex-column">
                    <span class="brand-name">Rasa<span>Loka</span></span>
                    <span class="brand-tagline">Jelajah Kuliner Tangsel</span>
                </span>
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama" aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
                <i class="bi bi-list fs-2"></i>
            </button>
            <div class="collapse navbar-collapse" id="menuUtama">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#beranda">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#kategori">Kategori</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#jelajah">Jelajah</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#tentang">Tentang</a></li>
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        @auth
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-primary"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk Admin</a>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="row g-4 pb-4">
                <div class="col-lg-5">
                    <a class="d-flex align-items-center gap-2 text-decoration-none mb-3" href="{{ route('home') }}">
                        <span class="brand-mark"><i class="bi bi-fire"></i></span>
                        <span class="brand-name text-white">Rasa<span>Loka</span></span>
                    </a>
                    <p class="footer-text mb-0">Direktori tempat kuliner pilihan di Tangerang Selatan. Temukan sate, bakso, kopi, hingga hidangan laut favorit lengkap dengan alamat dan jam operasionalnya.</p>
                </div>
                <div class="col-6 col-lg-3 offset-lg-1">
                    <h6 class="footer-title">Navigasi</h6>
                    <ul class="list-unstyled footer-links">
                        <li><a href="{{ route('home') }}#beranda">Beranda</a></li>
                        <li><a href="{{ route('home') }}#kategori">Kategori</a></li>
                        <li><a href="{{ route('home') }}#jelajah">Jelajah Tempat</a></li>
                        <li><a href="{{ route('login') }}">Masuk Admin</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="footer-title">Kontak</h6>
                    <ul class="list-unstyled footer-links">
                        <li><i class="bi bi-geo-alt me-2"></i>Pamulang, Tangerang Selatan</li>
                        <li><i class="bi bi-envelope me-2"></i>halo@rasaloka.test</li>
                        <li><i class="bi bi-clock me-2"></i>Setiap hari, 08.00 - 21.00</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between gap-2">
                <span>&copy; {{ date('Y') }} RasaLoka. Seluruh hak cipta dilindungi.</span>
                <span>Dikembangkan oleh Syahril Sobirin &middot; 251011700247</span>
            </div>
        </div>
    </footer>

    <a href="#" class="back-to-top" id="backToTop" aria-label="Kembali ke atas"><i class="bi bi-arrow-up"></i></a>

    <script src="{{ asset('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('assets/js/public.js') }}"></script>
    @stack('scripts')
</body>
</html>
