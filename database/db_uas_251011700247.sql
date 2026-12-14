DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(191) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(191) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(191) NOT NULL,
  `owner` varchar(191) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` varchar(191) NOT NULL,
  `name` varchar(191) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `migrations` WRITE;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1);
INSERT INTO `migrations` VALUES (2,'0001_01_01_000001_create_cache_table',1);
INSERT INTO `migrations` VALUES (3,'0001_01_01_000002_create_jobs_table',1);
INSERT INTO `migrations` VALUES (4,'2026_12_14_000001_create_tempat_kuliner_table',1);
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(191) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `users` WRITE;
INSERT INTO `users` VALUES (1,'Syahril Sobirin','admin','$2y$12$G1Vxkox7E3MpV5NOFjET.uv41qqENekO3R1zAKHj9jhir5BGyhgLO',NULL,'2026-12-14 12:04:42','2026-12-14 12:04:42');
UNLOCK TABLES;
DROP TABLE IF EXISTS `tempat_kuliner`;
CREATE TABLE `tempat_kuliner` (
  `id_tempat` varchar(10) NOT NULL,
  `gambar` varchar(191) NOT NULL,
  `nama_tempat` varchar(100) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `jenis_makanan` varchar(50) NOT NULL,
  `jam_operasional` varchar(20) NOT NULL,
  `harga_mulai` int(10) unsigned NOT NULL DEFAULT 0,
  `fasilitas` varchar(150) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_tempat`),
  UNIQUE KEY `tempat_kuliner_nama_tempat_unique` (`nama_tempat`),
  KEY `tempat_kuliner_jenis_makanan_index` (`jenis_makanan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `tempat_kuliner` WRITE;
INSERT INTO `tempat_kuliner` VALUES ('TK001','sate-maranggi-abah-dadang.jpg','Sate Maranggi Abah Dadang','Jl. Siliwangi No. 27, Pondok Benda, Pamulang, Tangerang Selatan','Sate & Bakaran','10:00 - 22:00',30000,'Parkir luas, Area lesehan, Musala, Bisa reservasi','Sate maranggi khas Purwakarta dari potongan daging sapi pilihan yang dimarinasi bumbu kecap dan rempah semalaman, lalu dibakar di atas arang batok kelapa. Disajikan bersama nasi timbel, sambal oncom, dan acar tomat segar.','2026-12-14 12:04:42','2026-12-14 12:04:42');
INSERT INTO `tempat_kuliner` VALUES ('TK002','sate-ayam-madura-cak-imron.jpg','Sate Ayam Madura Cak Imron','Jl. Surya Kencana No. 8, Pamulang Barat, Pamulang, Tangerang Selatan','Sate & Bakaran','16:00 - 23:30',22000,'Take away, Pesan antar online, Pembayaran QRIS','Sate ayam Madura dengan daging paha yang empuk, dibakar hingga sedikit gosong di pinggirnya, lalu disiram bumbu kacang kental yang gurih manis. Lontong dan irisan bawang merah disajikan terpisah agar tetap segar.','2026-12-14 12:04:42','2026-12-14 12:04:42');
INSERT INTO `tempat_kuliner` VALUES ('TK003','bakso-urat-pak-kumis.jpg','Bakso Urat Pak Kumis','Jl. Raya Puspiptek No. 45, Buaran, Serpong, Tangerang Selatan','Bakso & Mie','09:00 - 21:00',18000,'Parkir motor, Ruangan ber-AC, Pembayaran QRIS','Bakso urat jumbo bertekstur kenyal dengan kuah kaldu sapi bening yang dimasak lebih dari delapan jam. Pelengkapnya mi kuning, bihun, sawi hijau, dan pangsit goreng renyah. Favorit mahasiswa sekitar kampus Puspiptek.','2026-12-14 12:04:42','2026-12-14 12:04:42');
INSERT INTO `tempat_kuliner` VALUES ('TK004','mie-ayam-jamur-mang-ujang.jpg','Mie Ayam Jamur Mang Ujang','Jl. Pajajaran No. 112, Pamulang Timur, Pamulang, Tangerang Selatan','Bakso & Mie','08:00 - 20:00',15000,'Take away, Area parkir, Wi-Fi gratis','Mi ayam homemade dengan tekstur kenyal, topping ayam cincang berbumbu kecap dan jamur kancing, ditambah sawi rebus dan taburan daun bawang. Tersedia pilihan level pedas dan pangsit kuah sebagai pelengkap.','2026-12-14 12:04:42','2026-12-14 12:04:42');
INSERT INTO `tempat_kuliner` VALUES ('TK005','nasi-goreng-seafood-bang-jali.jpg','Nasi Goreng Seafood Bang Jali','Jl. WR Supratman No. 19, Pondok Ranji, Ciputat Timur, Tangerang Selatan','Nasi & Lauk','18:00 - 02:00',20000,'Buka hingga dini hari, Take away, Pembayaran QRIS','Nasi goreng api besar dengan udang, cumi, dan bakso ikan yang dimasak di wajan besi sehingga aromanya smoky. Disajikan dengan telur dadar iris, kerupuk udang, dan acar timun. Cocok untuk santapan larut malam.','2026-12-14 12:04:42','2026-12-14 12:04:42');
INSERT INTO `tempat_kuliner` VALUES ('TK006','rm-padang-saiyo-minang.jpg','RM Padang Saiyo Minang','Jl. Raya Ciputat Parung No. 88, Pondok Cabe Udik, Pamulang, Tangerang Selatan','Masakan Padang','07:00 - 22:00',25000,'Ruangan ber-AC, Parkir mobil, Musala, Pesan antar online','Rumah makan Padang dengan menu lengkap mulai dari rendang daging, ayam pop, gulai tunjang, hingga dendeng balado. Nasi disajikan di atas daun pisang dengan siraman kuah gulai dan sambal hijau khas Bukittinggi.','2026-12-14 12:04:42','2026-12-14 12:04:42');
INSERT INTO `tempat_kuliner` VALUES ('TK007','soto-ayam-lamongan-cak-har.jpg','Soto Ayam Lamongan Cak Har','Jl. Aria Putra No. 33, Serua Indah, Ciputat, Tangerang Selatan','Soto & Sup','06:00 - 15:00',17000,'Menu sarapan, Parkir motor, Take away','Soto ayam Lamongan berkuah kuning bening dengan suwiran ayam kampung, soun, kol, dan telur rebus, ditaburi koya gurih khas Jawa Timur. Disajikan panas dalam mangkuk tanah liat bersama nasi putih dan perasan jeruk nipis.','2026-12-14 12:04:42','2026-12-14 12:04:42');
INSERT INTO `tempat_kuliner` VALUES ('TK008','kopi-teras-pamulang.jpg','Kopi Teras Pamulang','Jl. Benda Raya No. 5, Kedaung, Pamulang, Tangerang Selatan','Kopi & Minuman','09:00 - 23:00',18000,'Wi-Fi cepat, Stopkontak, Area outdoor, Live music akhir pekan','Kedai kopi bernuansa teras rumah dengan banyak tanaman hijau. Menu andalannya es kopi susu gula aren dan americano dari biji kopi Gayo yang disangrai sendiri. Tempat favorit mahasiswa untuk mengerjakan tugas.','2026-12-14 12:04:42','2026-12-14 12:04:42');
INSERT INTO `tempat_kuliner` VALUES ('TK009','martabak-mini-legit.jpg','Martabak Mini Legit','Jl. Pahlawan Seribu Blok CBD No. 3, Lengkong Gudang, Serpong, Tangerang Selatan','Jajanan & Dessert','15:00 - 23:00',12000,'Take away, Pesan antar online, Pembayaran QRIS','Martabak manis mini dengan pinggiran renyah dan bagian tengah yang lembut. Tersedia aneka topping seperti keju, cokelat, kacang, ketan hitam, hingga taro. Pas untuk camilan sore atau oleh-oleh keluarga.','2026-12-14 12:04:42','2026-12-14 12:04:42');
INSERT INTO `tempat_kuliner` VALUES ('TK010','ikan-bakar-pesisir-jimbaran.jpg','Ikan Bakar Pesisir Jimbaran','Jl. Ciater Raya No. 71, Ciater, Serpong, Tangerang Selatan','Seafood','11:00 - 22:00',35000,'Parkir luas, Ruang keluarga, Bisa reservasi, Musala','Aneka ikan segar seperti kembung, baronang, dan kakap yang dibakar dengan olesan bumbu Jimbaran. Dilengkapi sambal matah, plecing kangkung, dan nasi hangat. Ikan bisa dipilih langsung dari etalase pendingin.','2026-12-14 12:04:42','2026-12-14 12:04:42');
INSERT INTO `tempat_kuliner` VALUES ('TK011','ayam-kremes-mbok-sri.jpg','Ayam Kremes Mbok Sri','Jl. Kertajaya No. 14, Pondok Cabe Ilir, Pamulang, Tangerang Selatan','Ayam & Bebek','10:00 - 21:00',23000,'Area lesehan, Parkir motor, Pesan antar online','Ayam goreng ungkep bumbu kuning dengan taburan kremesan renyah yang melimpah. Disajikan bersama terong goreng, tahu, tempe, lalapan segar, dan sambal bawang yang bisa diminta ekstra pedas.','2026-12-14 12:04:42','2026-12-14 12:04:42');
INSERT INTO `tempat_kuliner` VALUES ('TK012','nasi-campur-bali-bu-made.jpg','Nasi Campur Bali Bu Made','Jl. Bintaro Utama 3A No. 9, Pondok Karya, Pondok Aren, Tangerang Selatan','Nasi & Lauk','08:00 - 16:00',28000,'Ruangan ber-AC, Wi-Fi gratis, Menu halal','Nasi campur ala Bali versi halal berisi ayam betutu suwir, sate lilit ikan, lawar sayur, mi goreng, kacang tanah, dan peyek. Bumbu base genep yang kaya rempah membuat setiap suapan terasa autentik.','2026-12-14 12:04:42','2026-12-14 12:04:42');
UNLOCK TABLES;


