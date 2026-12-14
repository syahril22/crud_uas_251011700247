@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

@section('content')
    <div class="welcome-banner mb-4">
        <div class="position-relative" style="z-index: 1;">
            <h2 class="mb-2">Halo, {{ auth()->user()->name }}!</h2>
            <p class="mb-3">Pantau ringkasan data tempat kuliner dan kelola informasi yang tampil di halaman publik RasaLoka.</p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.kuliner.create') }}" class="btn btn-light"><i class="bi bi-plus-lg me-1"></i> Tambah Data</a>
                <a href="{{ route('admin.kuliner.pdf') }}" class="btn btn-outline-light"><i class="bi bi-file-earmark-pdf me-1"></i> Export PDF</a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <span class="stat-icon orange"><i class="bi bi-shop-window"></i></span>
                <div>
                    <small>Total Tempat</small>
                    <h3>{{ $totalTempat }}</h3>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <span class="stat-icon green"><i class="bi bi-door-open"></i></span>
                <div>
                    <small>Sedang Buka</small>
                    <h3>{{ $sedangBuka }}</h3>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <span class="stat-icon blue"><i class="bi bi-tags"></i></span>
                <div>
                    <small>Jenis Makanan</small>
                    <h3>{{ $totalJenis }}</h3>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <span class="stat-icon violet"><i class="bi bi-cash-coin"></i></span>
                <div>
                    <small>Rata-rata Harga Mulai</small>
                    <h3>Rp{{ number_format($rataHarga, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            <div class="card-panel h-100">
                <div class="card-panel-header">
                    <div>
                        <h5 class="card-panel-title">Sebaran Jenis Makanan</h5>
                        <p class="card-panel-sub">Jumlah tempat kuliner per kategori</p>
                    </div>
                </div>
                <div class="card-panel-body">
                    <div style="height: 320px;">
                        <canvas id="chartJenis"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="card-panel h-100">
                <div class="card-panel-header">
                    <div>
                        <h5 class="card-panel-title">Terakhir Diperbarui</h5>
                        <p class="card-panel-sub">5 data tempat kuliner terbaru</p>
                    </div>
                    <a href="{{ route('admin.kuliner.index') }}" class="btn btn-soft btn-sm">Lihat semua</a>
                </div>
                <div class="card-panel-body py-2">
                    @forelse ($terbaru as $item)
                        <div class="latest-item">
                            <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_tempat }}">
                            <div class="flex-grow-1 min-w-0">
                                <h6 class="text-truncate">{{ $item->nama_tempat }}</h6>
                                <small><i class="bi bi-clock me-1"></i>{{ $item->jam_operasional }} &middot; {{ $item->jenis_makanan }}</small>
                            </div>
                            <a href="{{ route('admin.kuliner.edit', $item) }}" class="btn-action edit" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil-square"></i></a>
                        </div>
                    @empty
                        <p class="text-secondary text-center py-4 mb-0">Belum ada data tempat kuliner.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/vendor/chartjs/chart.umd.min.js') }}"></script>
    <script>
        (function () {
            var ctx = document.getElementById('chartJenis');
            var gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 320);
            gradient.addColorStop(0, '#f76707');
            gradient.addColorStop(1, '#f59f00');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($perJenis->keys()),
                    datasets: [{
                        label: 'Jumlah tempat',
                        data: @json($perJenis->values()),
                        backgroundColor: gradient,
                        borderRadius: 10,
                        maxBarThickness: 42
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { padding: 12, cornerRadius: 10 }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 }, grid: { color: '#f1e9e1' } },
                        x: { grid: { display: false }, ticks: { font: { size: 11 } } }
                    }
                }
            });
        })();
    </script>
@endpush
