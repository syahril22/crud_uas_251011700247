<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin | RasaLoka</title>
    <link rel="icon" href="{{ asset('assets/img/favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
</head>
<body>
    <div class="auth-wrapper" style="background-image: url('{{ asset('assets/img/login-bg.jpg') }}');">
        <div class="auth-overlay"></div>
        <div class="container position-relative">
            <div class="row align-items-center justify-content-between min-vh-100 py-5 g-5">
                <div class="col-lg-6 d-none d-lg-block text-white">
                    <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none mb-4">
                        <span class="brand-mark"><i class="bi bi-fire"></i></span>
                        <span class="brand-name text-white">Rasa<span>Loka</span></span>
                    </a>
                    <h1 class="auth-heading">Panel pengelolaan data tempat kuliner</h1>
                    <p class="auth-text">Tambah, ubah, hapus, dan cetak laporan data tempat kuliner Tangerang Selatan dalam satu dashboard yang ringkas.</p>
                    <div class="d-flex gap-4 mt-4 auth-points">
                        <span><i class="bi bi-shield-check"></i> Akses aman</span>
                        <span><i class="bi bi-table"></i> Kelola data</span>
                        <span><i class="bi bi-filetype-pdf"></i> Laporan PDF</span>
                    </div>
                </div>
                <div class="col-md-8 col-lg-5 col-xl-4 mx-auto mx-lg-0">
                    <div class="auth-card">
                        <div class="text-center mb-4">
                            <span class="brand-mark auth-mark"><i class="bi bi-person-lock"></i></span>
                            <h2 class="auth-title">Masuk Admin</h2>
                            <p class="text-secondary mb-0">Silakan masuk untuk mengelola data</p>
                        </div>

                        @if (session('success'))
                            <div class="alert alert-success d-flex align-items-center gap-2 py-2 small" role="alert">
                                <i class="bi bi-check-circle-fill"></i>{{ session('success') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login.process') }}" novalidate>
                            @csrf
                            <div class="mb-3">
                                <label for="username" class="form-label fw-semibold">Username</label>
                                <div class="input-icon">
                                    <i class="bi bi-person"></i>
                                    <input type="text" id="username" name="username" value="{{ old('username') }}" class="form-control @error('username') is-invalid @enderror" placeholder="Masukkan username" autocomplete="username" autofocus>
                                </div>
                                @error('username')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">Password</label>
                                <div class="input-icon">
                                    <i class="bi bi-lock"></i>
                                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password" autocomplete="current-password">
                                    <button type="button" class="toggle-password" data-target="password" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" @checked(old('remember'))>
                                    <label class="form-check-label small" for="remember">Ingat saya</label>
                                </div>
                                <a href="{{ route('home') }}" class="small fw-semibold text-decoration-none"><i class="bi bi-house me-1"></i>Ke beranda</a>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk</button>
                        </form>

                        <p class="text-center text-secondary small mt-4 mb-0">&copy; {{ date('Y') }} RasaLoka &middot; Syahril Sobirin</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script>
        document.querySelectorAll('.toggle-password').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById(btn.dataset.target);
                var tampil = input.type === 'password';
                input.type = tampil ? 'text' : 'password';
                btn.innerHTML = tampil ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
            });
        });
    </script>
</body>
</html>
