-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 15 Des 2026 pada 13.58
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_uas_251011701083`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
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
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_14_115406_create_produks_table', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `produks`
--

CREATE TABLE `produks` (
  `id_produk` bigint(20) UNSIGNED NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `harga` int(10) UNSIGNED NOT NULL,
  `deskripsi` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `produks`
--

INSERT INTO `produks` (`id_produk`, `gambar`, `nama_produk`, `kategori`, `harga`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'produk/zEOfDJsOHYhYxXnojc3D83pHS1YSwP0lr8BGt4pZ.jpg', 'Keripik singkong', 'Makanan', 15000, 'Keripik renyah dengan bumbu balado pedas manis.', '2026-12-15 04:05:16', '2026-12-15 04:08:38'),
(2, 'produk/b3wiR0OrOmLEdRBsqyevb23kP1Lu39x1AuNBPc8t.jpg', 'Brownies kukus cokelat', 'Makanan', 28000, 'Brownies kukus lembut dengan cokelat pekat.', '2026-12-15 04:11:39', '2026-12-15 04:11:39'),
(3, 'produk/tZ5MZVfvavGbkduexNcgAbfWMZdQBn3OfbzInFVA.jpg', 'Kopi susu gula aren', 'Minuman', 18000, 'Kopi susu segar dengan gula aren asli.', '2026-12-15 04:12:52', '2026-12-15 04:12:52'),
(4, 'produk/DVzhP7SeceVpc2085IGSuF2GMGfg3gwFowe2iVmv.jpg', 'Kemeja batik tulis', 'Kerajinan', 180000, 'Kemeja batik motif tulis tangan, bahan adem.', '2026-12-15 04:14:32', '2026-12-15 04:14:32'),
(5, 'produk/DsjVowRO9WYDhWbABD4BkPuCwAnu9YYGG3mu80p7.jpg', 'Lilin aromaterapi', 'Kerajinan', 40000, 'Lilin wangi dari soy wax, tahan sekitar 20 jam.', '2026-12-15 04:17:09', '2026-12-15 04:17:09'),
(6, 'produk/tJsTRGZih3M7H4TlTIVVMNZw7mSb1WmRDI5mtAHV.jpg', 'Dompet kulit handmade', 'Fashion', 95000, 'Dompet kulit jahitan tangan, awet dan muat banyak kartu', '2026-12-15 04:43:57', '2026-12-15 04:43:57'),
(7, 'produk/aO2JjD4dtNsJ3xm1btGWKxeVGCfmzgwRUAiDwznA.jpg', 'Boneka Rajut', 'Kerajinan', 120000, 'Boneka rajut lucu yang dibuat tangan, cocok untuk hadiah.', '2026-12-15 04:45:24', '2026-12-15 04:45:24'),
(8, 'produk/IxSbPYFiP0jxHuV1a3H0XZip1e3MtJVY0STuQXGj.jpg', 'Bros bunga rajut', 'Kerajinan', 25000, 'Bros bunga rajut warna-warni, mempercantik jilbab atau tas.', '2026-12-15 04:46:30', '2026-12-15 04:46:30'),
(9, 'produk/oVFY0GKfI1YwFutDPB9qflAAZmcnosatRwP5UkUq.jpg', 'Emping melinjo', 'Makanan', 28000, 'Emping tipis renyah dengan rasa manis gurih.', '2026-12-15 04:47:45', '2026-12-15 04:47:45'),
(10, 'produk/68rORbzAnrFxoEgX21HtIRBgq3rtkMosQeTUgvzJ.jpg', 'Gelang manik handmade', 'Fashion', 23000, 'Gelang manik warna-warni, bisa dipesan sesuai ukuran.', '2026-12-15 04:49:17', '2026-12-15 04:49:17'),
(11, 'produk/d4J9Q3Hc9jMG3TrkaIuQ17IbGgGHUS5hh4XDzsEr.jpg', 'Sabun tangan handmade', 'Kerajinan', 35000, 'Sabun buatan tangan dengan minyak esensial', '2026-12-15 04:50:18', '2026-12-15 04:50:18'),
(12, 'produk/FkCM8eL9XcxoAx6EajzGrx5M9akgzwAWZlLsBXRN.jpg', 'Sandal batik', 'Fashion', 65000, 'Sandal rumah dengan motif batik, empuk dan nyaman.', '2026-12-15 05:23:53', '2026-12-15 05:23:53'),
(13, 'produk/6fm5JQdOSBhEaKF6QBImMHASquQDyOlUicpa4ZuC.jpg', 'Lampu tidur bambu', 'Kerajinan', 95000, 'Lampu tidur dari anyaman bambu dengan cahaya hangat.', '2026-12-15 05:25:00', '2026-12-15 05:25:00'),
(14, 'produk/11xzQXQzaOqSvFp93lyLJNNf9kbPrcEklOIkSseq.jpg', 'Keranjang serbaguna rotan', 'Kerajinan', 68000, 'Keranjang kepang untuk menyimpan mainan, handuk, atau buku.', '2026-12-15 05:26:10', '2026-12-15 05:26:10'),
(15, 'produk/VQZ9PTj3vbEFsdLe2tiQCcOf94KfeClh1gagMGL6.jpg', 'Teh tarik rempah', 'Minuman', 24000, 'Teh tarik dengan jahe dan kayu manis, hangat dan wangi.', '2026-12-15 05:27:08', '2026-12-15 05:27:08'),
(16, 'produk/9cRzU26bPGg5hty1ko1gKIUNds67vDW6QJGUI1DQ.jpg', 'Topi anyaman pandan', 'Fashion', 53000, 'Topi anyaman pandan ringan, cocok untuk liburan dan jalan santai.', '2026-12-15 05:28:16', '2026-12-15 05:28:16'),
(17, 'produk/Owhe76Za3p05wTAhWH0X8EMVs4rgdkZwbpg3dM1n.jpg', 'Gelas keramik', 'Kerajinan', 55000, 'Gelas keramik dengan glasir warna lembut, buatan pengrajin lokal.', '2026-12-15 05:30:36', '2026-12-15 05:30:36'),
(18, 'produk/J8pifOp99ao9eWPNU36tjJuCpwiHy7SHnI4ygLXq.jpg', 'Papan nama meja  kayu', 'Kerajinan', 50000, 'Papan nama dari kayu dengan ukiran huruf, bisa dipesan sesuai nama.', '2026-12-15 05:31:42', '2026-12-15 05:31:42'),
(19, 'produk/cWCpjZnmpB7U4LrJ4uzXpacKKJuG3clghZnHFx2H.jpg', 'Ikat rambut kain batik', 'Fashion', 20000, 'Scrunchie dari kain batik, lembut dan tidak merusak rambut.', '2026-12-15 05:33:26', '2026-12-15 05:33:26'),
(20, 'produk/IGhiT3B1nQi8EbIoF9DIWSzQpx3opFKNswN9whUA.jpg', 'Selai nanas rumahan', 'Makanan', 35000, 'Selai nanas kental buatan rumah, cocok untuk roti dan nastar.', '2026-12-15 05:34:22', '2026-12-15 05:34:22'),
(21, 'produk/EQWIuG0P03ma03Kl5gUfwMRCpk2e812vBGU55QwD.jpg', 'Lemon tea botol', 'Minuman', 15000, 'Teh dengan lemon segar, manis pas dan menyegarkan', '2026-12-15 05:36:04', '2026-12-15 05:36:04'),
(22, 'produk/rC2IgT8Ymzh2Qw8NpCUrLQcdanCwySLLS9b7x2Oi.jpg', 'Hiasan dinding anyaman', 'Kerajinan', 55000, 'Hiasan dinding anyaman tangan bergaya natural untuk mempercantik ruangan.', '2026-12-15 05:38:19', '2026-12-15 05:38:19'),
(23, 'produk/J80s9gNeiMPOL6LMnHbIYC8YzNF9LHkZvaT7IE3S.jpg', 'Es cendol dawet', 'Minuman', 17000, 'Cendol hijau dengan santan dan gula merah cair, segar dan legit.', '2026-12-15 05:39:21', '2026-12-15 05:39:21'),
(24, 'produk/eE3PIp7O9WBafxitsIyEXYd2JBFwxZbhkD0nLGYe.jpg', 'Sambal homemade', 'Makanan', 35000, 'Berbagai varian sambal rumahan yang lezat cocok untuk melengkapi sajian makanan dirumah.', '2026-12-15 05:41:49', '2026-12-15 05:41:49');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('vYLBeQsrg1my1RfgVID3PEssPRPJMnPQpdcJ4Hp4', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 'eyJfdG9rZW4iOiJmdVRXZ0txc0FyQkVMRHhYTHhUNFBQNW9IODN1bkNQWmtYZjFIWHBLIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwODBcL3Byb2R1ayIsInJvdXRlIjoicHJvZHVrLmluZGV4In0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6ImU3NTFmNWY2YzU3MjRlYjcwYTMzNTliZGIwOTFjNWE2OTE4M2JlY2NhYmNlYzY4ZmU4OTJiMjM2ZGI3OTgwMTYifQ==', 1797339187);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$12$wVy2eHW0JVejLJYgbhIMCOur8OsZ66K7Aj3JmbUjfmexpUptBiBLe', NULL, '2026-12-14 04:52:46', '2026-12-14 04:52:46');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `produks`
--
ALTER TABLE `produks`
  ADD PRIMARY KEY (`id_produk`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `produks`
--
ALTER TABLE `produks`
  MODIFY `id_produk` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
