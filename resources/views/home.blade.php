@extends('layouts.public')

@section('title', 'Jelajah Tempat Kuliner')

@section('content')
    <section class="hero" id="beranda">
        <div class="hero-glow"></div>
        <div class="container position-relative">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <span class="hero-badge"><i class="bi bi-stars"></i> {{ $statistik['tempat'] }} tempat kuliner terkurasi</span>
                    <h1 class="hero-title">Temukan rasa terbaik di setiap sudut <span>Tangerang Selatan</span></h1>
                    <p class="hero-lead">Dari sate arang yang mengepul hingga kopi susu gula aren di teras rumah. Cari tempat makan favoritmu lengkap dengan alamat, jam buka, dan kisaran harganya.</p>

                    <form action="{{ route('home') }}#jelajah" method="GET" class="search-box">
                        <div class="search-field">
                            <i class="bi bi-search"></i>
                            <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama tempat atau lokasi..." aria-label="Cari tempat kuliner">
                        </div>
                        <div class="search-field search-select">
                            <i class="bi bi-grid"></i>
                            <select name="jenis" aria-label="Pilih jenis makanan">
                                <option value="">Semua jenis</option>
                                @foreach ($daftarJenis as $jenis)
                                    <option value="{{ $jenis['nama'] }}" @selected($jenisAktif === $jenis['nama'])>{{ $jenis['nama'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1 d-md-none"></i><span>Cari</span></button>
                    </form>

                    <div class="hero-stats">
                        <div>
                            <strong>{{ $statistik['tempat'] }}+</strong>
                            <span>Tempat kuliner</span>
                        </div>
                        <div>
                            <strong>{{ $statistik['jenis'] }}</strong>
                            <span>Jenis makanan</span>
                        </div>
                        <div>
                            <strong>Rp{{ number_format($statistik['harga'] / 1000, 0) }}rb</strong>
                            <span>Harga mulai</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left" data-aos-delay="100">
                    <div class="hero-visual">
                        <img src="{{ asset('assets/img/hero.jpg') }}" alt="Aneka hidangan khas Indonesia" class="hero-img">
                        <div class="floating-card fc-top">
                            <span class="fc-icon bg-success-subtle text-success"><i class="bi bi-shop"></i></span>
                            <div>
                                <small>Sedang buka</small>
                                <strong>{{ $statistik['buka'] }} tempat</strong>
                            </div>
                        </div>
                        <div class="floating-card fc-bottom">
                            <span class="fc-icon"><i class="bi bi-geo-alt-fill"></i></span>
                            <div>
                                <small>Area jelajah</small>
                                <strong>Pamulang &middot; Serpong &middot; Ciputat</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="kategori">
        <div class="container">
            <div class="section-head text-center" data-aos="fade-up">
                <span class="section-kicker">Kategori</span>
                <h2 class="section-title">Mau makan apa hari ini?</h2>
                <p class="section-sub">Pilih jenis makanan untuk melihat tempat-tempat yang sesuai dengan seleramu.</p>
            </div>
            <div class="category-grid">
                @foreach ($daftarJenis as $jenis)
                    <a href="{{ route('home', ['jenis' => $jenis['nama']]) }}#jelajah" class="category-card {{ $jenisAktif === $jenis['nama'] ? 'active' : '' }}" data-aos="fade-up" data-aos-delay="{{ $loop->index * 40 }}">
                        <span class="category-icon"><i class="bi {{ $jenis['ikon'] }}"></i></span>
                        <span class="category-name">{{ $jenis['nama'] }}</span>
                        <span class="category-count">{{ $jenis['jumlah'] }} tempat</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section-alt" id="jelajah">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4" data-aos="fade-up">
                <div>
                    <span class="section-kicker">Jelajah</span>
                    <h2 class="section-title mb-1">
                        @if ($jenisAktif || $cari !== '')
                            Hasil pencarian
                        @else
                            Semua tempat kuliner
                        @endif
                    </h2>
                    <p class="section-sub mb-0">
                        Menampilkan <strong>{{ $hasil->count() }}</strong> tempat
                        @if ($jenisAktif) kategori <strong>{{ $jenisAktif }}</strong>@endif
                        @if ($cari !== '') dengan kata kunci <strong>"{{ $cari }}"</strong>@endif
                    </p>
                </div>
                @if ($jenisAktif || $cari !== '')
                    <a href="{{ route('home') }}#jelajah" class="btn btn-soft"><i class="bi bi-x-circle me-1"></i> Hapus filter</a>
                @endif
            </div>

            @if ($hasil->isEmpty())
                <div class="empty-state" data-aos="fade-up">
                    <span class="empty-icon"><i class="bi bi-emoji-frown"></i></span>
                    <h5>Tempat kuliner tidak ditemukan</h5>
                    <p>Coba gunakan kata kunci lain atau pilih kategori yang berbeda.</p>
                    <a href="{{ route('home') }}#jelajah" class="btn btn-primary">Lihat semua tempat</a>
                </div>
            @else
                <div class="row g-4">
                    @foreach ($hasil as $tempat)
                        <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 70 }}">
                            @include('partials.place-card', ['tempat' => $tempat])
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="section" id="tentang">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5" data-aos="zoom-in">
                    <div class="about-visual">
                        <img src="{{ asset('assets/img/about.jpg') }}" alt="Hidangan rumahan di atas meja kayu">
                        <div class="about-chip"><i class="bi bi-patch-check-fill"></i> Data diperbarui oleh admin</div>
                    </div>
                </div>
                <div class="col-lg-7" data-aos="fade-left">
                    <span class="section-kicker">Tentang RasaLoka</span>
                    <h2 class="section-title">Satu tempat untuk menemukan kuliner lokal favoritmu</h2>
                    <p class="section-sub">RasaLoka merangkum informasi tempat kuliner di Tangerang Selatan agar kamu tidak perlu menebak-nebak lagi. Setiap tempat dilengkapi foto, alamat lengkap, jenis makanan, jam operasional, serta fasilitas yang tersedia.</p>
                    <div class="row g-3 mt-2">
                        <div class="col-sm-4">
                            <div class="feature-box">
                                <i class="bi bi-geo-alt"></i>
                                <h6>Alamat jelas</h6>
                                <p>Lokasi lengkap dan tautan peta.</p>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="feature-box">
                                <i class="bi bi-clock-history"></i>
                                <h6>Jam buka</h6>
                                <p>Status buka atau tutup otomatis.</p>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="feature-box">
                                <i class="bi bi-wallet2"></i>
                                <h6>Harga ramah</h6>
                                <p>Kisaran harga sebelum datang.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section" style="background-image: linear-gradient(100deg, rgba(31, 26, 23, .92) 0%, rgba(31, 26, 23, .7) 55%, rgba(232, 89, 12, .55) 100%), url('{{ asset('assets/img/cta.jpg') }}');">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-8" data-aos="fade-up">
                    <h2>Kelola data tempat kuliner dengan mudah</h2>
                    <p class="mb-0">Admin dapat menambah, memperbarui, menghapus, dan mencetak laporan data tempat kuliner melalui panel pengelolaan.</p>
                </div>
                <div class="col-lg-4 text-lg-end" data-aos="fade-up" data-aos-delay="100">
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg"><i class="bi bi-shield-lock me-1"></i> Masuk Panel Admin</a>
                </div>
            </div>
        </div>
    </section>
@endsection
