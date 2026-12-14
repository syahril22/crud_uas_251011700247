<?php

namespace App\Http\Controllers;

use App\Models\TempatKuliner;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $semua = TempatKuliner::query()->orderByDesc('updated_at')->get();

        $perJenis = collect(TempatKuliner::JENIS_MAKANAN)
            ->mapWithKeys(fn ($jenis) => [$jenis => $semua->where('jenis_makanan', $jenis)->count()]);

        return view('admin.dashboard', [
            'totalTempat' => $semua->count(),
            'totalJenis' => $perJenis->filter()->count(),
            'sedangBuka' => $semua->filter(fn ($item) => $item->sedang_buka)->count(),
            'rataHarga' => (int) round($semua->avg('harga_mulai') ?? 0),
            'perJenis' => $perJenis,
            'terbaru' => $semua->take(5),
        ]);
    }
}
