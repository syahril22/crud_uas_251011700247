<?php

namespace App\Http\Controllers;

use App\Models\TempatKuliner;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));
        $jenis = $request->query('jenis');
        $jenisValid = in_array($jenis, TempatKuliner::JENIS_MAKANAN, true) ? $jenis : null;

        $semua = TempatKuliner::query()->orderBy('id_tempat')->get();

        $hasil = $semua
            ->when($jenisValid, fn ($c) => $c->where('jenis_makanan', $jenisValid))
            ->when($cari !== '', fn ($c) => $c->filter(
                fn ($item) => str_contains(mb_strtolower($item->nama_tempat.' '.$item->alamat.' '.$item->jenis_makanan), mb_strtolower($cari))
            ))
            ->values();

        $jumlahPerJenis = $semua->countBy('jenis_makanan');

        return view('home', [
            'hasil' => $hasil,
            'unggulan' => $semua->take(3),
            'cari' => $cari,
            'jenisAktif' => $jenisValid,
            'daftarJenis' => collect(TempatKuliner::JENIS_MAKANAN)->map(fn ($j) => [
                'nama' => $j,
                'ikon' => TempatKuliner::IKON_JENIS[$j],
                'jumlah' => $jumlahPerJenis[$j] ?? 0,
            ]),
            'statistik' => [
                'tempat' => $semua->count(),
                'jenis' => $jumlahPerJenis->count(),
                'buka' => $semua->filter(fn ($item) => $item->sedang_buka)->count(),
                'harga' => $semua->min('harga_mulai') ?? 0,
            ],
        ]);
    }

    public function show(TempatKuliner $tempatKuliner): View
    {
        $terkait = TempatKuliner::query()
            ->where('id_tempat', '!=', $tempatKuliner->id_tempat)
            ->orderByRaw('CASE WHEN jenis_makanan = ? THEN 0 ELSE 1 END', [$tempatKuliner->jenis_makanan])
            ->orderBy('id_tempat')
            ->take(3)
            ->get();

        return view('detail', compact('tempatKuliner', 'terkait'));
    }
}
