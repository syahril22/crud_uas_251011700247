@extends('layouts.admin')

@section('title', 'Data Tempat Kuliner')
@section('page-title', 'Data Tempat Kuliner')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Data Tempat Kuliner</li>
@endsection

@section('content')
    <div class="card-panel">
        <div class="card-panel-header">
            <div>
                <h5 class="card-panel-title">Daftar Tempat Kuliner</h5>
                <p class="card-panel-sub">Kelola seluruh data tempat kuliner yang tampil di website</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.kuliner.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Data</a>
                <a href="{{ route('admin.kuliner.pdf', array_filter(['jenis' => $jenisAktif])) }}" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf me-1"></i> Export PDF</a>
            </div>
        </div>
        <div class="card-panel-body">
            <form method="GET" action="{{ route('admin.kuliner.index') }}" class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <label for="filterJenis" class="small fw-semibold text-secondary me-1"><i class="bi bi-funnel me-1"></i>Filter jenis:</label>
                <select id="filterJenis" name="jenis" class="form-select form-select-sm filter-select" onchange="this.form.submit()">
                    <option value="">Semua jenis makanan</option>
                    @foreach ($daftarJenis as $jenis)
                        <option value="{{ $jenis }}" @selected($jenisAktif === $jenis)>{{ $jenis }}</option>
                    @endforeach
                </select>
                @if ($jenisAktif)
                    <a href="{{ route('admin.kuliner.index') }}" class="btn btn-sm btn-soft"><i class="bi bi-x-lg"></i> Reset</a>
                @endif
            </form>

            <table id="tabelKuliner" class="table table-kuliner w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Tempat</th>
                        <th>Gambar</th>
                        <th>Nama Tempat</th>
                        <th>Alamat</th>
                        <th>Jenis Makanan</th>
                        <th>Jam Operasional</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tempatKuliner as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span class="id-badge">{{ $item->id_tempat }}</span></td>
                            <td><img src="{{ $item->gambar_url }}" alt="{{ $item->nama_tempat }}" class="table-thumb"></td>
                            <td>
                                <div class="nama-tempat">{{ $item->nama_tempat }}</div>
                                <small class="text-secondary">Mulai {{ $item->harga_format }}</small>
                            </td>
                            <td><div class="alamat-cell">{{ $item->alamat }}</div></td>
                            <td><span class="badge-jenis"><i class="bi {{ $item->ikon }}"></i>{{ $item->jenis_makanan }}</span></td>
                            <td>
                                <div class="fw-semibold text-nowrap">{{ $item->jam_operasional }}</div>
                                <span class="status-pill {{ $item->sedang_buka ? 'buka' : 'tutup' }} mt-1">{{ $item->sedang_buka ? 'Buka' : 'Tutup' }}</span>
                            </td>
                            <td class="text-center">
                                <div class="action-group">
                                    <a href="{{ route('admin.kuliner.show', $item) }}" class="btn-action view" data-bs-toggle="tooltip" title="Detail"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('admin.kuliner.edit', $item) }}" class="btn-action edit" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                    <form action="{{ route('admin.kuliner.destroy', $item) }}" method="POST" class="form-hapus d-inline" data-nama="{{ $item->nama_tempat }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action delete" data-bs-toggle="tooltip" title="Hapus"><i class="bi bi-trash3"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function () {
            $('#tabelKuliner').DataTable({
                responsive: true,
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50],
                order: [[1, 'asc']],
                columnDefs: [
                    { targets: [0, 2, 7], orderable: false, searchable: false },
                    { targets: 0, width: '40px' },
                    { responsivePriority: 1, targets: 3 },
                    { responsivePriority: 2, targets: 7 }
                ],
                language: {
                    search: '',
                    searchPlaceholder: 'Cari data tempat kuliner...',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data',
                    infoFiltered: '(disaring dari _MAX_ data)',
                    zeroRecords: 'Data tidak ditemukan',
                    emptyTable: 'Belum ada data tempat kuliner',
                    paginate: { first: '&laquo;', last: '&raquo;', next: '&rsaquo;', previous: '&lsaquo;' }
                }
            }).on('order.dt search.dt', function () {
                var api = $(this).DataTable();
                api.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
                    cell.innerHTML = i + 1;
                });
            });
        });
    </script>
@endpush
