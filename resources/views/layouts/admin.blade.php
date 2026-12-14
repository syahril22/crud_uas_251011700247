<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | Admin RasaLoka</title>
    <link rel="icon" href="{{ asset('assets/img/favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/datatables/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/datatables/responsive.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    @stack('styles')
</head>
<body class="admin-body">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <span class="brand-mark"><i class="bi bi-fire"></i></span>
                <span class="d-flex flex-column">
                    <span class="brand-name text-white">Rasa<span>Loka</span></span>
                    <span class="brand-tagline">Panel Admin</span>
                </span>
            </a>
            <button class="sidebar-close d-lg-none" type="button" data-sidebar-toggle aria-label="Tutup menu"><i class="bi bi-x-lg"></i></button>
        </div>

        <div class="sidebar-section">Menu Utama</div>
        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i><span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.kuliner.index') }}" class="{{ request()->routeIs('admin.kuliner.index', 'admin.kuliner.show', 'admin.kuliner.edit') ? 'active' : '' }}">
                    <i class="bi bi-shop-window"></i><span>Data Tempat Kuliner</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.kuliner.create') }}" class="{{ request()->routeIs('admin.kuliner.create') ? 'active' : '' }}">
                    <i class="bi bi-plus-square"></i><span>Tambah Data</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-section">Laporan</div>
        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('admin.kuliner.pdf') }}">
                    <i class="bi bi-file-earmark-pdf"></i><span>Export PDF</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-section">Lainnya</div>
        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('home') }}" target="_blank" rel="noopener">
                    <i class="bi bi-globe2"></i><span>Lihat Website</span>
                </a>
            </li>
            <li>
                <form action="{{ route('logout') }}" method="POST" class="form-logout">
                    @csrf
                    <button type="submit"><i class="bi bi-box-arrow-left"></i><span>Keluar</span></button>
                </form>
            </li>
        </ul>

        <div class="sidebar-card">
            <i class="bi bi-lightning-charge-fill"></i>
            <strong>{{ $jumlahTempat }} tempat kuliner</strong>
            <span>tersimpan di database</span>
        </div>
    </aside>
    <div class="sidebar-backdrop" data-sidebar-toggle></div>

    <div class="main-wrapper">
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn-icon d-lg-none" type="button" data-sidebar-toggle aria-label="Buka menu"><i class="bi bi-list"></i></button>
                <div>
                    <h1 class="topbar-title">@yield('page-title', 'Dashboard')</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            @yield('breadcrumb')
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="topbar-date d-none d-md-inline-flex"><i class="bi bi-calendar3"></i>{{ now()->translatedFormat('l, d F Y') }}</span>
                <div class="dropdown">
                    <button class="user-chip" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="avatar">{{ auth()->user()->inisial }}</span>
                        <span class="d-none d-sm-flex flex-column text-start">
                            <strong>{{ auth()->user()->name }}</strong>
                            <small>{{ '@'.auth()->user()->username }}</small>
                        </span>
                        <i class="bi bi-chevron-down small d-none d-sm-inline"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                        <li><a class="dropdown-item" href="{{ route('home') }}" target="_blank" rel="noopener"><i class="bi bi-globe2 me-2"></i>Lihat Website</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="form-logout">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-left me-2"></i>Keluar</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="content">
            @yield('content')
        </main>

        <footer class="admin-footer">
            <span>&copy; {{ date('Y') }} RasaLoka &middot; Sistem Informasi Data Tempat Kuliner</span>
            <span>Syahril Sobirin &middot; 251011700247 &middot; Universitas Pamulang</span>
        </footer>
    </div>

    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables/dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables/responsive.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('assets/js/admin.js') }}"></script>
    @if (session('success'))
        <script>
            RasaLoka.toast('success', @json(session('success')));
        </script>
    @endif
    @if (session('error'))
        <script>
            RasaLoka.toast('error', @json(session('error')));
        </script>
    @endif
    @stack('scripts')
</body>
</html>
