-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2026 at 06:46 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pasarkita`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pesanan_id` bigint(20) UNSIGNED NOT NULL,
  `produk_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama` varchar(120) NOT NULL,
  `harga` int(10) UNSIGNED NOT NULL,
  `qty` smallint(5) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(60) NOT NULL,
  `slug` varchar(80) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Elektronik', 'elektronik', '2026-12-06 04:58:35', '2026-12-06 04:58:35'),
(2, 'Fashion', 'fashion', '2026-12-06 04:58:35', '2026-12-06 04:58:35'),
(3, 'Rumah & Dapur', 'rumah-dapur', '2026-12-06 04:58:35', '2026-12-06 04:58:35'),
(4, 'Makanan & Minuman', 'makanan-minuman', '2026-12-06 04:58:35', '2026-12-06 04:58:35'),
(5, 'Olahraga', 'olahraga', '2026-12-06 04:58:35', '2026-12-06 04:58:35');

-- --------------------------------------------------------

--
-- Table structure for table `keranjang`
--

CREATE TABLE `keranjang` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `produk_id` bigint(20) UNSIGNED NOT NULL,
  `qty` smallint(5) UNSIGNED NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_01_000001_create_katalog_tables', 1),
(5, '2026_01_01_000002_create_pesanan_tables', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(20) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `total` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(25) NOT NULL DEFAULT 'Menunggu Pembayaran',
  `metode` varchar(20) NOT NULL,
  `kode_bayar` varchar(30) DEFAULT NULL,
  `penerima` varchar(100) NOT NULL,
  `telepon` varchar(20) NOT NULL,
  `alamat` text NOT NULL,
  `batas_bayar` datetime DEFAULT NULL,
  `dibayar_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kategori_id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(120) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` int(10) UNSIGNED NOT NULL,
  `diskon` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `stok` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `foto` varchar(255) DEFAULT NULL,
  `rating` decimal(2,1) NOT NULL DEFAULT 0.0,
  `terjual` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `kategori_id`, `nama`, `slug`, `deskripsi`, `harga`, `diskon`, `stok`, `foto`, `rating`, `terjual`, `created_at`, `updated_at`) VALUES
(1, 1, 'Earbuds Nirkabel Kalama X2', 'earbuds-nirkabel-kalama-x2', 'Earbuds Bluetooth 5.3 dengan peredam bising aktif. Baterai 7 jam per pengisian, total 28 jam dengan case. Tahan percikan air IPX4.', 349000, 20, 42, NULL, 4.7, 1280, '2026-12-06 04:58:35', '2026-12-06 04:58:35'),
(2, 1, 'Power Bank 20.000 mAh Slim', 'power-bank-20000-mah-slim', 'Kapasitas 20.000 mAh dengan dua port USB-C dan satu USB-A. Mendukung pengisian cepat 22,5 W. Bodi aluminium, tebal 1,8 cm.', 289000, 0, 65, NULL, 4.8, 2410, '2026-12-06 04:58:35', '2026-12-06 04:58:35'),
(3, 1, 'Keyboard Mekanik 75% Hot-swap', 'keyboard-mekanik-75-hot-swap', 'Layout 75% dengan switch linear yang bisa dilepas pasang. Koneksi kabel, Bluetooth, dan 2,4 GHz. Keycap PBT double-shot.', 689000, 15, 18, NULL, 4.6, 420, '2026-12-06 04:58:35', '2026-12-06 04:58:35'),
(4, 1, 'Lampu Meja LED Dimmer', 'lampu-meja-led-dimmer', 'Tiga warna cahaya dan lima tingkat kecerahan. Lengan lipat, pengisi daya nirkabel di dasar lampu.', 159000, 0, 90, NULL, 4.5, 860, '2026-12-06 04:58:35', '2026-12-06 04:58:35'),
(5, 2, 'Kemeja Linen Lengan Panjang', 'kemeja-linen-lengan-panjang', 'Linen campuran katun, adem dipakai seharian. Tersedia ukuran S sampai XL, warna biru tua dan abu-abu muda.', 229000, 10, 55, NULL, 4.6, 940, '2026-12-06 04:58:35', '2026-12-06 04:58:35'),
(6, 2, 'Sneakers Kanvas Lowtop', 'sneakers-kanvas-lowtop', 'Sol karet vulkanisir, bagian dalam berbantalan. Cocok untuk harian. Ukuran 38 sampai 44.', 399000, 25, 33, NULL, 4.7, 1620, '2026-12-06 04:58:35', '2026-12-06 04:58:35'),
(7, 2, 'Tas Selempang Waterproof', 'tas-selempang-waterproof', 'Bahan nilon tebal anti air dengan resleting YKK. Muat ponsel, dompet, dan botol minum kecil.', 185000, 0, 70, NULL, 4.5, 1750, '2026-12-06 04:58:35', '2026-12-06 04:58:35'),
(8, 2, 'Jaket Bomber Ringan', 'jaket-bomber-ringan', 'Bomber tipis berlapis dalam jaring, nyaman untuk cuaca panas Jakarta di sore hari. Dua saku zip.', 349000, 30, 24, NULL, 4.4, 530, '2026-12-06 04:58:35', '2026-12-06 04:58:35'),
(9, 3, 'Teko Listrik Stainless 1,7 L', 'teko-listrik-stainless-17-l', 'Pemanas cepat, mati otomatis saat air mendidih. Bodi stainless food grade, tanpa BPA.', 199000, 12, 48, NULL, 4.7, 1100, '2026-12-06 04:58:35', '2026-12-06 04:58:35'),
(10, 3, 'Set Pisau Dapur 5 Pcs', 'set-pisau-dapur-5-pcs', 'Baja karbon tinggi dengan gagang kayu. Termasuk pisau chef, roti, santoku, serbaguna, dan kupas.', 259000, 0, 37, NULL, 4.8, 640, '2026-12-06 04:58:35', '2026-12-06 04:58:35'),
(11, 3, 'Rak Sepatu Bambu 4 Tingkat', 'rak-sepatu-bambu-4-tingkat', 'Rangka bambu laminasi, muat delapan pasang sepatu. Perakitan tanpa alat khusus.', 175000, 0, 29, NULL, 4.3, 380, '2026-12-06 04:58:35', '2026-12-06 04:58:35'),
(12, 3, 'Diffuser Aroma Ultrasonik', 'diffuser-aroma-ultrasonik', 'Tangki 300 ml, lampu malam tiga warna. Mati otomatis saat air habis.', 139000, 20, 60, NULL, 4.5, 970, '2026-12-06 04:58:35', '2026-12-06 04:58:35'),
(13, 4, 'Kopi Arabika Gayo 250 g', 'kopi-arabika-gayo-250-g', 'Biji sangrai medium dari dataran tinggi Gayo. Rasa cokelat dan karamel, asam lembut. Dikirim maksimal 3 hari setelah sangrai.', 89000, 0, 120, NULL, 4.9, 3200, '2026-12-06 04:58:35', '2026-12-06 04:58:35'),
(14, 4, 'Madu Hutan Sumbawa 500 ml', 'madu-hutan-sumbawa-500-ml', 'Madu hutan murni tanpa campuran gula. Disaring sederhana, kemasan botol kaca.', 115000, 10, 75, NULL, 4.8, 1480, '2026-12-06 04:58:35', '2026-12-06 04:58:35'),
(15, 4, 'Keripik Tempe Sagu 200 g', 'keripik-tempe-sagu-200-g', 'Tempe tipis berbalut tepung sagu, digoreng renyah dengan bumbu bawang. Tanpa pengawet.', 28000, 0, 200, NULL, 4.6, 4100, '2026-12-06 04:58:35', '2026-12-06 04:58:35'),
(16, 4, 'Teh Hitam Daun Utuh 100 g', 'teh-hitam-daun-utuh-100-g', 'Daun teh hitam utuh dari kebun Subang. Seduhan pekat dengan aroma bunga ringan.', 59000, 0, 85, NULL, 4.7, 760, '2026-12-06 04:58:35', '2026-12-06 04:58:35'),
(17, 5, 'Matras Yoga TPE 6 mm', 'matras-yoga-tpe-6-mm', 'Dua lapis TPE anti slip, bebas PVC. Dilengkapi tali pengikat. Ukuran 183 x 61 cm.', 149000, 15, 52, NULL, 4.6, 890, '2026-12-06 04:58:35', '2026-12-06 04:58:35'),
(18, 5, 'Botol Minum Termos 750 ml', 'botol-minum-termos-750-ml', 'Stainless dua dinding, menjaga dingin 24 jam dan panas 12 jam. Tutup anti bocor.', 129000, 0, 110, NULL, 4.8, 2630, '2026-12-06 04:58:35', '2026-12-06 04:58:35'),
(19, 5, 'Resistance Band Set 5 Level', 'resistance-band-set-5-level', 'Lima tingkat tahanan dari 5 sampai 40 kg, berbahan lateks alami. Dilengkapi tas jinjing.', 99000, 20, 80, NULL, 4.5, 1340, '2026-12-06 04:58:35', '2026-12-06 04:58:35'),
(20, 5, 'Sepatu Lari Ringan Rakit', 'sepatu-lari-ringan-rakit', 'Bobot 240 g dengan midsole busa responsif. Bagian atas rajut elastis yang bernapas.', 549000, 18, 21, NULL, 4.4, 310, '2026-12-06 04:58:35', '2026-12-06 04:58:35');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(10) NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin', '$2y$10$/5qBgnHwvKL6NVfvph/e9OYfir9d./vA1E14jDMr2KZQWnMF8FaLS', 'admin', NULL, '2026-12-06 04:58:35', '2026-12-06 04:58:35'),
(2, 'Dina Maharani', 'demo', '$2y$10$y/w6Y50VVpKJwcHgvVov9eaItYQym0.CWFq8WWSu/gRssUBbdd0H6', 'user', NULL, '2026-12-06 04:58:35', '2026-12-06 04:58:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detail_pesanan_pesanan_id_foreign` (`pesanan_id`),
  ADD KEY `detail_pesanan_produk_id_foreign` (`produk_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kategori_slug_unique` (`slug`);

--
-- Indexes for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `keranjang_user_id_produk_id_unique` (`user_id`,`produk_id`),
  ADD KEY `keranjang_produk_id_foreign` (`produk_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pesanan_kode_unique` (`kode`),
  ADD KEY `pesanan_status_index` (`status`),
  ADD KEY `pesanan_user_id_foreign` (`user_id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `produk_slug_unique` (`slug`),
  ADD KEY `produk_terjual_index` (`terjual`),
  ADD KEY `produk_kategori_id_foreign` (`kategori_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `detail_pesanan_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_pesanan_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD CONSTRAINT `keranjang_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `keranjang_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `pesanan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
