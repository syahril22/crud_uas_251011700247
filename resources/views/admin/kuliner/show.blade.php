@extends('layouts.admin')

@section('title', $tempatKuliner->nama_tempat)
@section('page-title', 'Detail Tempat Kuliner')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.kuliner.index') }}">Data Tempat Kuliner</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $tempatKuliner->id_tempat }}</li>
@endsection

@section('content')
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card-panel">
                <div class="card-panel-body">
                    <img src="{{ $tempatKuliner->gambar_url }}" alt="{{ $tempatKuliner->nama_tempat }}" class="detail-admin-img mb-3">
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge-jenis"><i class="bi {{ $tempatKuliner->ikon }}"></i>{{ $tempatKuliner->jenis_makanan }}</span>
                        <span class="status-pill {{ $tempatKuliner->sedang_buka ? 'buka' : 'tutup' }}">{{ $tempatKuliner->sedang_buka ? 'Sedang buka' : 'Sedang tutup' }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card-panel">
                <div class="card-panel-header">
                    <div>
                        <h5 class="card-panel-title">{{ $tempatKuliner->nama_tempat }}</h5>
                        <p class="card-panel-sub">ID Tempat {{ $tempatKuliner->id_tempat }}</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.kuliner.edit', $tempatKuliner) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil-square me-1"></i> Edit</a>
                        <form action="{{ route('admin.kuliner.destroy', $tempatKuliner) }}" method="POST" class="form-hapus" data-nama="{{ $tempatKuliner->nama_tempat }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash3 me-1"></i> Hapus</button>
                        </form>
                    </div>
                </div>
                <div class="card-panel-body">
                    <table class="table detail-table mb-0">
                        <tbody>
                            <tr>
                                <th>ID Tempat</th>
                                <td><span class="id-badge">{{ $tempatKuliner->id_tempat }}</span></td>
                            </tr>
                            <tr>
                                <th>Nama Tempat</th>
                                <td>{{ $tempatKuliner->nama_tempat }}</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td>{{ $tempatKuliner->alamat }}</td>
                            </tr>
                            <tr>
                                <th>Jenis Makanan</th>
                                <td>{{ $tempatKuliner->jenis_makanan }}</td>
                            </tr>
                            <tr>
                                <th>Jam Operasional</th>
                                <td>{{ $tempatKuliner->jam_operasional }} WIB</td>
                            </tr>
                            <tr>
                                <th>Harga Mulai</th>
                                <td>{{ $tempatKuliner->harga_format }}</td>
                            </tr>
                            <tr>
                                <th>Fasilitas</th>
                                <td>{{ $tempatKuliner->fasilitas ?: '-' }}</td>
                            </tr>
                            <tr>
                                <th>Deskripsi</th>
                                <td>{{ $tempatKuliner->deskripsi }}</td>
                            </tr>
                            <tr>
                                <th>Dibuat</th>
                                <td>{{ $tempatKuliner->created_at?->translatedFormat('d F Y, H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Terakhir Diubah</th>
                                <td>{{ $tempatKuliner->updated_at?->translatedFormat('d F Y, H:i') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <a href="{{ route('admin.kuliner.index') }}" class="btn btn-light border mt-3"><i class="bi bi-arrow-left me-1"></i> Kembali ke daftar</a>
        </div>
    </div>
@endsection
