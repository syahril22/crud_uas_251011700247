<?php

namespace App\Http\Controllers;

use App\Models\TempatKuliner;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TempatKulinerController extends Controller
{
    private const FOLDER_GAMBAR = 'uploads/kuliner';

    public function index(Request $request): View
    {
        $jenis = $request->query('jenis');

        $tempatKuliner = TempatKuliner::query()
            ->when(in_array($jenis, TempatKuliner::JENIS_MAKANAN, true), fn ($q) => $q->where('jenis_makanan', $jenis))
            ->orderBy('id_tempat')
            ->get();

        return view('admin.kuliner.index', [
            'tempatKuliner' => $tempatKuliner,
            'daftarJenis' => TempatKuliner::JENIS_MAKANAN,
            'jenisAktif' => $jenis,
        ]);
    }

    public function create(): View
    {
        return view('admin.kuliner.create', [
            'tempatKuliner' => new TempatKuliner(),
            'idBaru' => TempatKuliner::generateId(),
            'daftarJenis' => TempatKuliner::JENIS_MAKANAN,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);

        $data['id_tempat'] = TempatKuliner::generateId();
        $data['gambar'] = $this->simpanGambar($request->file('gambar'), $data['nama_tempat']);

        TempatKuliner::create($data);

        return redirect()
            ->route('admin.kuliner.index')
            ->with('success', 'Data tempat kuliner "'.$data['nama_tempat'].'" berhasil ditambahkan.');
    }

    public function show(TempatKuliner $tempatKuliner): View
    {
        return view('admin.kuliner.show', compact('tempatKuliner'));
    }

    public function edit(TempatKuliner $tempatKuliner): View
    {
        return view('admin.kuliner.edit', [
            'tempatKuliner' => $tempatKuliner,
            'idBaru' => $tempatKuliner->id_tempat,
            'daftarJenis' => TempatKuliner::JENIS_MAKANAN,
        ]);
    }

    public function update(Request $request, TempatKuliner $tempatKuliner): RedirectResponse
    {
        $data = $this->validasi($request, $tempatKuliner);

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($tempatKuliner);
            $data['gambar'] = $this->simpanGambar($request->file('gambar'), $data['nama_tempat']);
        } else {
            unset($data['gambar']);
        }

        $tempatKuliner->update($data);

        return redirect()
            ->route('admin.kuliner.index')
            ->with('success', 'Data tempat kuliner "'.$tempatKuliner->nama_tempat.'" berhasil diperbarui.');
    }

    public function destroy(TempatKuliner $tempatKuliner): RedirectResponse
    {
        $nama = $tempatKuliner->nama_tempat;

        $this->hapusGambar($tempatKuliner);
        $tempatKuliner->delete();

        return redirect()
            ->route('admin.kuliner.index')
            ->with('success', 'Data tempat kuliner "'.$nama.'" berhasil dihapus.');
    }

    public function exportPdf(Request $request)
    {
        $jenis = $request->query('jenis');
        $jenisValid = in_array($jenis, TempatKuliner::JENIS_MAKANAN, true) ? $jenis : null;

        $tempatKuliner = TempatKuliner::query()
            ->when($jenisValid, fn ($q) => $q->where('jenis_makanan', $jenisValid))
            ->orderBy('id_tempat')
            ->get();

        $pdf = Pdf::loadView('pdf.kuliner', [
            'tempatKuliner' => $tempatKuliner,
            'jenis' => $jenisValid,
            'dicetakOleh' => $request->user()->name,
            'tanggalCetak' => now(),
        ])->setPaper('a4', 'landscape');

        $namaFile = 'laporan-tempat-kuliner-'.now()->format('Ymd-His').'.pdf';

        return $pdf->download($namaFile);
    }

    private function validasi(Request $request, ?TempatKuliner $tempatKuliner = null): array
    {
        $data = $request->validate(
            [
                'nama_tempat' => [
                    'required',
                    'string',
                    'min:3',
                    'max:100',
                    Rule::unique('tempat_kuliner', 'nama_tempat')->ignore($tempatKuliner?->id_tempat, 'id_tempat'),
                ],
                'alamat' => ['required', 'string', 'min:10', 'max:255'],
                'jenis_makanan' => ['required', Rule::in(TempatKuliner::JENIS_MAKANAN)],
                'jam_buka' => ['required', 'date_format:H:i'],
                'jam_tutup' => ['required', 'date_format:H:i', 'different:jam_buka'],
                'harga_mulai' => ['required', 'integer', 'min:1000', 'max:5000000'],
                'fasilitas' => ['nullable', 'string', 'max:150'],
                'deskripsi' => ['required', 'string', 'min:20', 'max:1000'],
                'gambar' => [
                    $tempatKuliner ? 'nullable' : 'required',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:2048',
                ],
            ],
            [
                'mimes' => ':attribute harus berformat JPG, JPEG, PNG, atau WEBP.',
                'jam_tutup.different' => ':attribute tidak boleh sama dengan jam buka.',
                'harga_mulai.min' => ':attribute minimal Rp1.000.',
                'harga_mulai.max' => ':attribute maksimal Rp5.000.000.',
                'gambar.max' => ':attribute maksimal berukuran 2 MB.',
                'gambar.uploaded' => ':attribute gagal diunggah, pastikan ukurannya maksimal 2 MB.',
            ],
            [
                'nama_tempat' => 'Nama tempat',
                'alamat' => 'Alamat',
                'jenis_makanan' => 'Jenis makanan',
                'jam_buka' => 'Jam buka',
                'jam_tutup' => 'Jam tutup',
                'harga_mulai' => 'Harga mulai',
                'fasilitas' => 'Fasilitas',
                'deskripsi' => 'Deskripsi',
                'gambar' => 'Gambar',
            ]
        );

        $data['jam_operasional'] = $data['jam_buka'].' - '.$data['jam_tutup'];
        unset($data['jam_buka'], $data['jam_tutup']);

        return $data;
    }

    private function simpanGambar(UploadedFile $file, string $nama): string
    {
        $folder = public_path(self::FOLDER_GAMBAR);

        if (! File::isDirectory($folder)) {
            File::makeDirectory($folder, 0755, true);
        }

        $namaFile = Str::slug($nama).'-'.now()->format('YmdHis').'.'.strtolower($file->getClientOriginalExtension());
        $file->move($folder, $namaFile);

        return $namaFile;
    }

    private function hapusGambar(TempatKuliner $tempatKuliner): void
    {
        if ($tempatKuliner->gambar && File::exists($tempatKuliner->gambar_path)) {
            File::delete($tempatKuliner->gambar_path);
        }
    }
}
