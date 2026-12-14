# RasaLoka - Sistem Informasi Data Tempat Kuliner

Aplikasi web berbasis **Laravel 12** untuk mengelola dan menampilkan data tempat kuliner di Tangerang Selatan.
Dibuat untuk memenuhi Ujian Akhir Semester mata kuliah **Rekayasa Web** Program Studi Sistem Informasi, Universitas Pamulang.

| Keterangan | Isi |
| --- | --- |
| Nama | Syahril Sobirin |
| NIM | 251011700247 |
| Kelas | 03SIFE003 |
| Kategori Data | Data Tempat Kuliner (digit akhir NIM 7) |

## Fitur

- Halaman publik tanpa login: beranda, pencarian, filter kategori, daftar dan detail tempat kuliner
- Login admin menggunakan tabel `users` dengan kolom `username` dan `password`
- Dashboard admin dengan ringkasan statistik dan grafik jenis makanan
- CRUD lengkap data tempat kuliner (tambah, lihat, ubah, hapus) dengan unggah gambar
- Tabel data menggunakan DataTables (pencarian, pengurutan, paginasi)
- Validasi input di controller dengan pesan berbahasa Indonesia
- Export laporan PDF (DomPDF) dengan filter jenis makanan
- Tampilan responsif menggunakan Bootstrap 5, seluruh aset tersimpan lokal

## Teknologi

- PHP 8.2 atau lebih baru (disarankan 8.3)
- Laravel 12
- MySQL / MariaDB
- Bootstrap 5, Bootstrap Icons, jQuery, DataTables, SweetAlert2, Chart.js
- barryvdh/laravel-dompdf

## Struktur Tabel `tempat_kuliner`

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| id_tempat | varchar(10), primary key | ID Tempat, dibuat otomatis (TK001, TK002, ...) |
| gambar | varchar | Nama file gambar di `public/uploads/kuliner` |
| nama_tempat | varchar(100), unik | Nama Tempat |
| alamat | varchar(255) | Alamat |
| jenis_makanan | varchar(50) | Jenis Makanan |
| jam_operasional | varchar(20) | Jam Operasional, format `HH:MM - HH:MM` |
| harga_mulai | int | Kolom pendukung |
| fasilitas | varchar(150) | Kolom pendukung |
| deskripsi | text | Kolom pendukung |

## Cara Menjalankan

1. Clone repository

   ```bash
   git clone https://github.com/syahril22/crud_uas_251011700247.git
   cd crud_uas_251011700247
   ```

2. Install dependensi

   ```bash
   composer install
   ```

3. Salin file environment dan buat application key

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Buat database MySQL bernama `db_uas_251011700247`, lalu sesuaikan `DB_USERNAME` dan `DB_PASSWORD` di file `.env` bila perlu.

5. Jalankan migrasi dan seeder

   ```bash
   php artisan migrate --seed
   ```

   Sebagai alternatif, impor file `database/db_uas_251011700247.sql` melalui phpMyAdmin.

6. Jalankan aplikasi

   ```bash
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000` di browser.

## Akun Login

| Username | Password |
| --- | --- |
| admin | admin123 |

Halaman login: `/login`
