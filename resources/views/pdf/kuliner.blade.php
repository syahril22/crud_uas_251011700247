<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Tempat Kuliner</title>
    <style>
        @page {
            margin: 28px 32px 40px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9.5px;
            color: #1f1a17;
        }

        .kop {
            width: 100%;
            border-bottom: 3px solid #e8590c;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }

        .kop td {
            vertical-align: middle;
        }

        .logo {
            width: 44px;
            height: 44px;
            background: #e8590c;
            color: #fff;
            border-radius: 10px;
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            line-height: 1;
        }

        .logo span {
            display: block;
            padding-top: 10px;
        }

        .judul {
            font-size: 17px;
            font-weight: bold;
            margin: 0;
        }

        .judul span {
            color: #e8590c;
        }

        .sub {
            color: #6b625b;
            margin: 2px 0 0;
            font-size: 9.5px;
        }

        .meta {
            text-align: right;
            color: #6b625b;
            font-size: 9px;
            line-height: 1.6;
        }

        h2 {
            text-align: center;
            font-size: 13px;
            margin: 0 0 4px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .keterangan {
            text-align: center;
            color: #6b625b;
            margin-bottom: 12px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th {
            background: #1f1a17;
            color: #fff;
            padding: 7px 6px;
            font-size: 9px;
            text-align: left;
        }

        table.data td {
            padding: 6px;
            border-bottom: 1px solid #ece3da;
            vertical-align: middle;
        }

        table.data tr:nth-child(even) td {
            background: #fff7f0;
        }

        .thumb {
            width: 62px;
            height: 46px;
            border-radius: 6px;
        }

        .id {
            font-weight: bold;
            color: #c2410c;
        }

        .nama {
            font-weight: bold;
            font-size: 10px;
        }

        .text-center {
            text-align: center;
        }

        .ringkasan {
            margin-top: 12px;
            width: 100%;
        }

        .ringkasan td {
            color: #6b625b;
        }

        .ttd {
            width: 220px;
            float: right;
            text-align: center;
            margin-top: 26px;
        }

        .ttd .nama-ttd {
            margin-top: 52px;
            font-weight: bold;
            text-decoration: underline;
        }

        footer {
            position: fixed;
            bottom: -24px;
            left: 0;
            right: 0;
            font-size: 8px;
            color: #8a817a;
            border-top: 1px solid #ece3da;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <footer>
        RasaLoka &middot; Sistem Informasi Data Tempat Kuliner &middot; Dicetak {{ $tanggalCetak->translatedFormat('d F Y H:i') }} WIB
    </footer>

    <table class="kop">
        <tr>
            <td style="width: 54px;"><div class="logo"><span>R</span></div></td>
            <td>
                <p class="judul">Rasa<span>Loka</span></p>
                <p class="sub">Direktori Tempat Kuliner Tangerang Selatan</p>
            </td>
            <td class="meta">
                Tanggal cetak: {{ $tanggalCetak->translatedFormat('d F Y') }}<br>
                Dicetak oleh: {{ $dicetakOleh }}<br>
                Jumlah data: {{ $tempatKuliner->count() }} tempat
            </td>
        </tr>
    </table>

    <h2>Laporan Data Tempat Kuliner</h2>
    <div class="keterangan">
        {{ $jenis ? 'Kategori jenis makanan: '.$jenis : 'Seluruh kategori jenis makanan' }}
    </div>

    <table class="data">
        <thead>
            <tr>
                <th class="text-center" style="width: 22px;">No</th>
                <th style="width: 48px;">ID Tempat</th>
                <th style="width: 70px;">Gambar</th>
                <th style="width: 150px;">Nama Tempat</th>
                <th>Alamat</th>
                <th style="width: 92px;">Jenis Makanan</th>
                <th style="width: 80px;">Jam Operasional</th>
                <th style="width: 60px;">Harga Mulai</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tempatKuliner as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="id">{{ $item->id_tempat }}</td>
                    <td>
                        @if (file_exists($item->gambar_path))
                            <img src="{{ $item->gambar_path }}" class="thumb" alt="">
                        @endif
                    </td>
                    <td class="nama">{{ $item->nama_tempat }}</td>
                    <td>{{ $item->alamat }}</td>
                    <td>{{ $item->jenis_makanan }}</td>
                    <td>{{ $item->jam_operasional }}</td>
                    <td>{{ $item->harga_format }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Belum ada data tempat kuliner.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="ttd">
        Tangerang Selatan, {{ $tanggalCetak->translatedFormat('d F Y') }}<br>
        Administrator
        <div class="nama-ttd">{{ $dicetakOleh }}</div>
    </div>
</body>
</html>
