<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class TempatKuliner extends Model
{
    public const JENIS_MAKANAN = [
        'Sate & Bakaran',
        'Bakso & Mie',
        'Nasi & Lauk',
        'Masakan Padang',
        'Soto & Sup',
        'Ayam & Bebek',
        'Seafood',
        'Kopi & Minuman',
        'Jajanan & Dessert',
    ];

    public const IKON_JENIS = [
        'Sate & Bakaran' => 'bi-fire',
        'Bakso & Mie' => 'bi-cup-hot',
        'Nasi & Lauk' => 'bi-egg-fried',
        'Masakan Padang' => 'bi-basket2',
        'Soto & Sup' => 'bi-droplet-half',
        'Ayam & Bebek' => 'bi-award',
        'Seafood' => 'bi-water',
        'Kopi & Minuman' => 'bi-cup-straw',
        'Jajanan & Dessert' => 'bi-cake2',
    ];

    protected $table = 'tempat_kuliner';

    protected $primaryKey = 'id_tempat';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_tempat',
        'gambar',
        'nama_tempat',
        'alamat',
        'jenis_makanan',
        'jam_operasional',
        'harga_mulai',
        'fasilitas',
        'deskripsi',
    ];

    protected $casts = [
        'harga_mulai' => 'integer',
    ];

    public static function generateId(): string
    {
        $angka = static::query()
            ->pluck('id_tempat')
            ->map(fn ($id) => (int) preg_replace('/\D/', '', $id))
            ->max() ?? 0;

        return 'TK'.str_pad((string) ($angka + 1), 3, '0', STR_PAD_LEFT);
    }

    public function getGambarUrlAttribute(): string
    {
        return asset('uploads/kuliner/'.$this->gambar);
    }

    public function getGambarPathAttribute(): string
    {
        return public_path('uploads/kuliner/'.$this->gambar);
    }

    public function getJamBukaAttribute(): string
    {
        return trim(explode('-', $this->jam_operasional)[0] ?? '');
    }

    public function getJamTutupAttribute(): string
    {
        return trim(explode('-', $this->jam_operasional)[1] ?? '');
    }

    public function getHargaFormatAttribute(): string
    {
        return 'Rp'.number_format($this->harga_mulai, 0, ',', '.');
    }

    public function getIkonAttribute(): string
    {
        return self::IKON_JENIS[$this->jenis_makanan] ?? 'bi-shop';
    }

    public function getSedangBukaAttribute(): bool
    {
        if ($this->jam_buka === '' || $this->jam_tutup === '') {
            return false;
        }

        $sekarang = Carbon::now()->format('H:i');

        if ($this->jam_buka <= $this->jam_tutup) {
            return $sekarang >= $this->jam_buka && $sekarang < $this->jam_tutup;
        }

        return $sekarang >= $this->jam_buka || $sekarang < $this->jam_tutup;
    }

    public function getDaftarFasilitasAttribute(): array
    {
        return collect(explode(',', (string) $this->fasilitas))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }

    public function getRingkasanAttribute(): string
    {
        return str($this->deskripsi)->limit(110)->toString();
    }
}
