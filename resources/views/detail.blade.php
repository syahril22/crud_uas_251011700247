@extends('layouts.public')

@section('title', $tempatKuliner->nama_tempat)

@section('content')
    <section class="detail-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('home', ['jenis' => $tempatKuliner->jenis_makanan]) }}#jelajah">{{ $tempatKuliner->jenis_makanan }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $tempatKuliner->nama_tempat }}</li>
                </ol>
            </nav>

            <div class="row g-4 g-lg-5">
                <div class="col-lg-7" data-aos="fade-up">
                    <div class="detail-media">
                        <img src="{{ $tempatKuliner->gambar_url }}" alt="{{ $tempatKuliner->nama_tempat }}">
                        <span class="status-pill {{ $tempatKuliner->sedang_buka ? 'buka' : 'tutup' }}">{{ $tempatKuliner->sedang_buka ? 'Sedang buka' : 'Sedang tutup' }}</span>
                    </div>
                </div>
                <div class="col-lg-5" data-aos="fade-up" data-aos-delay="100">
                    <div class="detail-card">
                        <span class="badge-jenis mb-3"><i class="bi {{ $tempatKuliner->ikon }}"></i>{{ $tempatKuliner->jenis_makanan }}</span>
                        <h1 class="detail-title">{{ $tempatKuliner->nama_tempat }}</h1>
                        <p class="detail-desc">{{ $tempatKuliner->deskripsi }}</p>

                        <ul class="info-list">
                            <li>
                                <span class="info-icon"><i class="bi bi-geo-alt"></i></span>
                                <div>
                                    <small>Alamat</small>
                                    <strong>{{ $tempatKuliner->alamat }}</strong>
                                </div>
                            </li>
                            <li>
                                <span class="info-icon"><i class="bi bi-clock"></i></span>
                                <div>
                                    <small>Jam operasional</small>
                                    <strong>{{ $tempatKuliner->jam_operasional }} WIB</strong>
                                </div>
                            </li>
                            <li>
                                <span class="info-icon"><i class="bi bi-wallet2"></i></span>
                                <div>
                                    <small>Harga mulai</small>
                                    <strong>{{ $tempatKuliner->harga_format }} / porsi</strong>
                                </div>
                            </li>
                        </ul>

                        @if (count($tempatKuliner->daftar_fasilitas))
                            <h6 class="fw-bold mt-4 mb-2">Fasilitas</h6>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($tempatKuliner->daftar_fasilitas as $fasilitas)
                                    <span class="facility-chip"><i class="bi bi-check2-circle"></i>{{ $fasilitas }}</span>
                                @endforeach
                            </div>
                        @endif

                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($tempatKuliner->nama_tempat.' '.$tempatKuliner->alamat) }}" target="_blank" rel="noopener" class="btn btn-primary"><i class="bi bi-map me-1"></i> Buka di Peta</a>
                            <a href="{{ route('home') }}#jelajah" class="btn btn-soft"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($terkait->isNotEmpty())
        <section class="section section-alt">
            <div class="container">
                <div class="d-flex justify-content-between align-items-end mb-4" data-aos="fade-up">
                    <div>
                        <span class="section-kicker">Rekomendasi lain</span>
                        <h2 class="section-title mb-0">Kamu mungkin juga suka</h2>
                    </div>
                    <a href="{{ route('home') }}#jelajah" class="btn btn-soft d-none d-md-inline-flex">Lihat semua</a>
                </div>
                <div class="row g-4">
                    @foreach ($terkait as $tempat)
                        <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 70 }}">
                            @include('partials.place-card', ['tempat' => $tempat])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
