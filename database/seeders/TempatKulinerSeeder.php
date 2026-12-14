<?php

namespace Database\Seeders;

use App\Models\TempatKuliner;
use Illuminate\Database\Seeder;

class TempatKulinerSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'id_tempat' => 'TK001',
                'gambar' => 'sate-maranggi-abah-dadang.jpg',
                'nama_tempat' => 'Sate Maranggi Abah Dadang',
                'alamat' => 'Jl. Siliwangi No. 27, Pondok Benda, Pamulang, Tangerang Selatan',
                'jenis_makanan' => 'Sate & Bakaran',
                'jam_operasional' => '10:00 - 22:00',
                'harga_mulai' => 30000,
                'fasilitas' => 'Parkir luas, Area lesehan, Musala, Bisa reservasi',
                'deskripsi' => 'Sate maranggi khas Purwakarta dari potongan daging sapi pilihan yang dimarinasi bumbu kecap dan rempah semalaman, lalu dibakar di atas arang batok kelapa. Disajikan bersama nasi timbel, sambal oncom, dan acar tomat segar.',
            ],
            [
                'id_tempat' => 'TK002',
                'gambar' => 'sate-ayam-madura-cak-imron.jpg',
                'nama_tempat' => 'Sate Ayam Madura Cak Imron',
                'alamat' => 'Jl. Surya Kencana No. 8, Pamulang Barat, Pamulang, Tangerang Selatan',
                'jenis_makanan' => 'Sate & Bakaran',
                'jam_operasional' => '16:00 - 23:30',
                'harga_mulai' => 22000,
                'fasilitas' => 'Take away, Pesan antar online, Pembayaran QRIS',
                'deskripsi' => 'Sate ayam Madura dengan daging paha yang empuk, dibakar hingga sedikit gosong di pinggirnya, lalu disiram bumbu kacang kental yang gurih manis. Lontong dan irisan bawang merah disajikan terpisah agar tetap segar.',
            ],
            [
                'id_tempat' => 'TK003',
                'gambar' => 'bakso-urat-pak-kumis.jpg',
                'nama_tempat' => 'Bakso Urat Pak Kumis',
                'alamat' => 'Jl. Raya Puspiptek No. 45, Buaran, Serpong, Tangerang Selatan',
                'jenis_makanan' => 'Bakso & Mie',
                'jam_operasional' => '09:00 - 21:00',
                'harga_mulai' => 18000,
                'fasilitas' => 'Parkir motor, Ruangan ber-AC, Pembayaran QRIS',
                'deskripsi' => 'Bakso urat jumbo bertekstur kenyal dengan kuah kaldu sapi bening yang dimasak lebih dari delapan jam. Pelengkapnya mi kuning, bihun, sawi hijau, dan pangsit goreng renyah. Favorit mahasiswa sekitar kampus Puspiptek.',
            ],
            [
                'id_tempat' => 'TK004',
                'gambar' => 'mie-ayam-jamur-mang-ujang.jpg',
                'nama_tempat' => 'Mie Ayam Jamur Mang Ujang',
                'alamat' => 'Jl. Pajajaran No. 112, Pamulang Timur, Pamulang, Tangerang Selatan',
                'jenis_makanan' => 'Bakso & Mie',
                'jam_operasional' => '08:00 - 20:00',
                'harga_mulai' => 15000,
                'fasilitas' => 'Take away, Area parkir, Wi-Fi gratis',
                'deskripsi' => 'Mi ayam homemade dengan tekstur kenyal, topping ayam cincang berbumbu kecap dan jamur kancing, ditambah sawi rebus dan taburan daun bawang. Tersedia pilihan level pedas dan pangsit kuah sebagai pelengkap.',
            ],
            [
                'id_tempat' => 'TK005',
                'gambar' => 'nasi-goreng-seafood-bang-jali.jpg',
                'nama_tempat' => 'Nasi Goreng Seafood Bang Jali',
                'alamat' => 'Jl. WR Supratman No. 19, Pondok Ranji, Ciputat Timur, Tangerang Selatan',
                'jenis_makanan' => 'Nasi & Lauk',
                'jam_operasional' => '18:00 - 02:00',
                'harga_mulai' => 20000,
                'fasilitas' => 'Buka hingga dini hari, Take away, Pembayaran QRIS',
                'deskripsi' => 'Nasi goreng api besar dengan udang, cumi, dan bakso ikan yang dimasak di wajan besi sehingga aromanya smoky. Disajikan dengan telur dadar iris, kerupuk udang, dan acar timun. Cocok untuk santapan larut malam.',
            ],
            [
                'id_tempat' => 'TK006',
                'gambar' => 'rm-padang-saiyo-minang.jpg',
                'nama_tempat' => 'RM Padang Saiyo Minang',
                'alamat' => 'Jl. Raya Ciputat Parung No. 88, Pondok Cabe Udik, Pamulang, Tangerang Selatan',
                'jenis_makanan' => 'Masakan Padang',
                'jam_operasional' => '07:00 - 22:00',
                'harga_mulai' => 25000,
                'fasilitas' => 'Ruangan ber-AC, Parkir mobil, Musala, Pesan antar online',
                'deskripsi' => 'Rumah makan Padang dengan menu lengkap mulai dari rendang daging, ayam pop, gulai tunjang, hingga dendeng balado. Nasi disajikan di atas daun pisang dengan siraman kuah gulai dan sambal hijau khas Bukittinggi.',
            ],
            [
                'id_tempat' => 'TK007',
                'gambar' => 'soto-ayam-lamongan-cak-har.jpg',
                'nama_tempat' => 'Soto Ayam Lamongan Cak Har',
                'alamat' => 'Jl. Aria Putra No. 33, Serua Indah, Ciputat, Tangerang Selatan',
                'jenis_makanan' => 'Soto & Sup',
                'jam_operasional' => '06:00 - 15:00',
                'harga_mulai' => 17000,
                'fasilitas' => 'Menu sarapan, Parkir motor, Take away',
                'deskripsi' => 'Soto ayam Lamongan berkuah kuning bening dengan suwiran ayam kampung, soun, kol, dan telur rebus, ditaburi koya gurih khas Jawa Timur. Disajikan panas dalam mangkuk tanah liat bersama nasi putih dan perasan jeruk nipis.',
            ],
            [
                'id_tempat' => 'TK008',
                'gambar' => 'kopi-teras-pamulang.jpg',
                'nama_tempat' => 'Kopi Teras Pamulang',
                'alamat' => 'Jl. Benda Raya No. 5, Kedaung, Pamulang, Tangerang Selatan',
                'jenis_makanan' => 'Kopi & Minuman',
                'jam_operasional' => '09:00 - 23:00',
                'harga_mulai' => 18000,
                'fasilitas' => 'Wi-Fi cepat, Stopkontak, Area outdoor, Live music akhir pekan',
                'deskripsi' => 'Kedai kopi bernuansa teras rumah dengan banyak tanaman hijau. Menu andalannya es kopi susu gula aren dan americano dari biji kopi Gayo yang disangrai sendiri. Tempat favorit mahasiswa untuk mengerjakan tugas.',
            ],
            [
                'id_tempat' => 'TK009',
                'gambar' => 'martabak-mini-legit.jpg',
                'nama_tempat' => 'Martabak Mini Legit',
                'alamat' => 'Jl. Pahlawan Seribu Blok CBD No. 3, Lengkong Gudang, Serpong, Tangerang Selatan',
                'jenis_makanan' => 'Jajanan & Dessert',
                'jam_operasional' => '15:00 - 23:00',
                'harga_mulai' => 12000,
                'fasilitas' => 'Take away, Pesan antar online, Pembayaran QRIS',
                'deskripsi' => 'Martabak manis mini dengan pinggiran renyah dan bagian tengah yang lembut. Tersedia aneka topping seperti keju, cokelat, kacang, ketan hitam, hingga taro. Pas untuk camilan sore atau oleh-oleh keluarga.',
            ],
            [
                'id_tempat' => 'TK010',
                'gambar' => 'ikan-bakar-pesisir-jimbaran.jpg',
                'nama_tempat' => 'Ikan Bakar Pesisir Jimbaran',
                'alamat' => 'Jl. Ciater Raya No. 71, Ciater, Serpong, Tangerang Selatan',
                'jenis_makanan' => 'Seafood',
                'jam_operasional' => '11:00 - 22:00',
                'harga_mulai' => 35000,
                'fasilitas' => 'Parkir luas, Ruang keluarga, Bisa reservasi, Musala',
                'deskripsi' => 'Aneka ikan segar seperti kembung, baronang, dan kakap yang dibakar dengan olesan bumbu Jimbaran. Dilengkapi sambal matah, plecing kangkung, dan nasi hangat. Ikan bisa dipilih langsung dari etalase pendingin.',
            ],
            [
                'id_tempat' => 'TK011',
                'gambar' => 'ayam-kremes-mbok-sri.jpg',
                'nama_tempat' => 'Ayam Kremes Mbok Sri',
                'alamat' => 'Jl. Kertajaya No. 14, Pondok Cabe Ilir, Pamulang, Tangerang Selatan',
                'jenis_makanan' => 'Ayam & Bebek',
                'jam_operasional' => '10:00 - 21:00',
                'harga_mulai' => 23000,
                'fasilitas' => 'Area lesehan, Parkir motor, Pesan antar online',
                'deskripsi' => 'Ayam goreng ungkep bumbu kuning dengan taburan kremesan renyah yang melimpah. Disajikan bersama terong goreng, tahu, tempe, lalapan segar, dan sambal bawang yang bisa diminta ekstra pedas.',
            ],
            [
                'id_tempat' => 'TK012',
                'gambar' => 'nasi-campur-bali-bu-made.jpg',
                'nama_tempat' => 'Nasi Campur Bali Bu Made',
                'alamat' => 'Jl. Bintaro Utama 3A No. 9, Pondok Karya, Pondok Aren, Tangerang Selatan',
                'jenis_makanan' => 'Nasi & Lauk',
                'jam_operasional' => '08:00 - 16:00',
                'harga_mulai' => 28000,
                'fasilitas' => 'Ruangan ber-AC, Wi-Fi gratis, Menu halal',
                'deskripsi' => 'Nasi campur ala Bali versi halal berisi ayam betutu suwir, sate lilit ikan, lawar sayur, mi goreng, kacang tanah, dan peyek. Bumbu base genep yang kaya rempah membuat setiap suapan terasa autentik.',
            ],
        ];

        foreach ($data as $item) {
            TempatKuliner::updateOrCreate(['id_tempat' => $item['id_tempat']], $item);
        }
    }
}
