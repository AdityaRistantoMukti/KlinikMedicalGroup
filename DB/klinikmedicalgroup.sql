-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 17 Des 2025 pada 04.43
-- Versi server: 10.1.38-MariaDB
-- Versi PHP: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `klinik`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `boutiques`
--

CREATE TABLE `boutiques` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `certificates`
--

CREATE TABLE `certificates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image_path` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `certificates`
--

INSERT INTO `certificates` (`id`, `title`, `description`, `image_path`, `order`, `created_at`, `updated_at`) VALUES
(1, 'BPJS - FKTP Unggul 2019 ', 'Sertifikat dari BPJS Kesehatan untuk layanan kesehatan berkualitas tinggi', 'FKTPUnggul2019.png', 1, '2025-12-16 20:56:07', '2025-12-16 20:56:07'),
(2, 'Mandiri - Top 10 Provider', 'Penghargaan dari Mandiri Inhealth untuk pelayanan kesehatan terbaik di daerah', 'Top10_Provider', 2, '2025-12-16 20:56:07', '2025-12-16 20:56:07'),
(3, 'Mandiri - Top 10 Provider', 'Penghargaan dari Mandiri Inhealth untuk pelayanan kesehatan terbaik di daerah', 'Top10_Provider', 2, '2025-12-16 20:56:07', '2025-12-16 20:56:07'),
(4, 'Mandiri - Top 10 Provider', 'Penghargaan dari Mandiri Inhealth untuk pelayanan kesehatan terbaik di daerah', 'Top10_Provider', 2, '2025-12-16 20:56:07', '2025-12-16 20:56:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `doctors`
--

CREATE TABLE `doctors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `spesialisasi` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jadwal` text COLLATE utf8mb4_unicode_ci,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `foto` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `gambar` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `operating_hours` text COLLATE utf8mb4_unicode_ci,
  `no_telepon` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `doctors`
--

INSERT INTO `doctors` (`id`, `nama`, `spesialisasi`, `jadwal`, `deskripsi`, `foto`, `created_at`, `updated_at`, `gambar`, `operating_hours`, `no_telepon`) VALUES
(1, 'Dr. Ahmad Santoso', 'Spesialis Jantung', 'Senin - Jumat: 08:00 - 16:00', 'Dokter spesialis jantung dengan pengalaman 10 tahun.', NULL, '2025-12-16 21:12:32', '2025-12-16 21:12:32', NULL, NULL, NULL),
(2, 'Dr. Siti Nurhaliza', 'Spesialis Anak', 'Selasa - Sabtu: 09:00 - 17:00', 'Dokter spesialis anak yang ramah dan berpengalaman.', NULL, '2025-12-16 21:12:32', '2025-12-16 21:12:32', NULL, NULL, NULL),
(3, 'Dr. Budi Prasetyo', 'Spesialis Umum', 'Senin - Sabtu: 07:00 - 15:00', 'Dokter umum yang siap membantu kesehatan keluarga Anda.', NULL, '2025-12-16 21:12:32', '2025-12-16 21:12:32', NULL, NULL, NULL),
(4, 'Dr. Maya Sari', 'Spesialis Kulit', 'Rabu - Jumat: 13:00 - 19:00', 'Dokter spesialis kulit dengan keahlian dermatologi.', NULL, '2025-12-16 21:12:32', '2025-12-16 21:12:32', NULL, NULL, NULL),
(5, 'Dr. Rudi Hartono', 'Spesialis Mata', 'Selasa - Kamis: 11:00 - 17:00', 'Dokter spesialis mata dengan keahlian oftalmologi.', NULL, '2025-12-16 21:12:32', '2025-12-16 21:12:32', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `facilities`
--

CREATE TABLE `facilities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_path` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `facilities`
--

INSERT INTO `facilities` (`id`, `title`, `description`, `image_path`, `order`, `created_at`, `updated_at`) VALUES
(1, 'Ruang Tunggu AC', 'Ruang tunggu nyaman dengan AC full, WiFi gratis, dan hiburan TV', 'RuangTungguAC2.jpg', 1, '2025-12-16 20:56:07', '2025-12-16 20:56:07'),
(2, 'Ruang Pemeriksaan 1', 'Ruang tunggu nyaman dengan AC full, WiFi gratis, dan hiburan TV', 'RuangPeriksa1.jpg', 2, '2025-12-16 20:56:07', '2025-12-16 20:56:07'),
(3, 'Ruang Pemeriksaan 2', 'Ruang pemeriksaan lengkap dengan peralatan medis modern dan steril', 'RuangPeriksa3.jpg', 3, '2025-12-16 20:56:07', '2025-12-16 20:56:07'),
(4, 'Ruang Periksa Gigi', 'Fasilitas dental care modern dengan teknologi terkini', 'Ruang periksa gigi.jpg', 4, '2025-12-16 20:56:07', '2025-12-16 20:56:07'),
(5, 'Apotek Modern', 'Apotek lengkap dengan obat-obatan berkualitas dan pelayanan farmasi profesional', 'Ruang obat dan ruang.jpg', 5, '2025-12-16 20:56:07', '2025-12-16 20:56:07'),
(6, 'Ruang Pendaftaran', 'Pendaftaran pasien yang mudah dan cepat dengan sistem modern', 'RuangPendaftaran1.jpg', 6, '2025-12-16 20:56:07', '2025-12-16 20:56:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `landing_page_settings`
--

CREATE TABLE `landing_page_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `navbar` text COLLATE utf8mb4_unicode_ci,
  `hero` text COLLATE utf8mb4_unicode_ci,
  `stats` text COLLATE utf8mb4_unicode_ci,
  `profile` text COLLATE utf8mb4_unicode_ci,
  `facilities_header` text COLLATE utf8mb4_unicode_ci,
  `certificates_header` text COLLATE utf8mb4_unicode_ci,
  `services` text COLLATE utf8mb4_unicode_ci,
  `footer` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `landing_page_settings`
--

INSERT INTO `landing_page_settings` (`id`, `navbar`, `hero`, `stats`, `profile`, `facilities_header`, `certificates_header`, `services`, `footer`, `created_at`, `updated_at`) VALUES
(2, '{\"brand_text\":\"Klinik Medical Group\",\"logo_path\":\"storage\\/assets\\/fasilitas\\/LOGO.jpg\",\"menu_items\":[{\"text\":\"Profile\",\"href\":\"profile\"},{\"text\":\"Fasilitas\",\"href\":\"fasilitas\"},{\"text\":\"Sertifikat\",\"href\":\"sertifikat\"},{\"text\":\"Pelayanan\",\"href\":\"services\"},{\"text\":\"Dokter\",\"href\":\"doctors\"},{\"text\":\"Obat\",\"href\":\"medicines\"},{\"text\":\"Butik\",\"href\":\"boutique\"}]}', '{\"badge\":\"Pusat Kesehatan Modern\",\"title\":\"Klinik Medical Group\",\"subtitle\":\"Kesehatan Anda Prioritas Kami\",\"description\":\"Pusat kesehatan modern dengan layanan medis berkualitas tinggi, tim dokter profesional, dan pendekatan holistik untuk kesejahteraan Anda.\",\"buttons\":[{\"text\":\"Jelajahi Layanan\",\"href\":\"services\",\"type\":\"active\"},{\"text\":\"Tim Dokter Kami\",\"href\":\"doctors\",\"type\":\"hover\"}],\"image_path\":\"https:\\/\\/images.unsplash.com\\/photo-1612349317150-e413f6a5b16d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80\",\"floating_elements\":[{\"text\":\"24\\/7 Available\",\"subtext\":\"Emergency Care\"},{\"text\":\"100%\",\"subtext\":\"Profesional Dokter\"}]}', '[{\"number\":\"500+\",\"text\":\"Pasien Puas\",\"icon\":\"users\"},{\"number\":\"15+\",\"text\":\"Dokter Ahli\",\"icon\":\"user\"},{\"number\":\"24\\/7\",\"text\":\"Layanan 24 Jam\",\"icon\":\"clock\"}]', '{\"text\":\"Klinik Sehat adalah pusat kesehatan modern yang berkomitmen untuk memberikan layanan medis berkualitas tinggi dengan pendekatan holistik. Kami memiliki tim dokter profesional dan fasilitas terkini untuk memastikan kesejahteraan pasien kami.\",\"image_path\":\"storage\\/assets\\/fasilitas\\/TAMPAK LUAR.jpg\",\"description\":\"Dengan pengalaman bertahun-tahun, Klinik Sehat telah menjadi pilihan utama masyarakat dalam menjaga kesehatan dan mengatasi berbagai masalah kesehatan dengan solusi yang efektif dan efisien.\"}', '{\"badge\":\"Fasilitas Terkini\",\"title\":\"Fasilitas Kami\",\"description\":\"Jelajahi fasilitas modern dan lengkap yang dirancang khusus untuk kenyamanan dan kesehatan Anda\"}', '{\"badge\":\"\\ud83c\\udfc6 Sertifikat & Akreditasi\",\"title\":\"Penghargaan & Sertifikasi\",\"description\":\"Berbagai sertifikat dan penghargaan yang membuktikan komitmen kami terhadap kualitas layanan kesehatan terbaik\"}', '[{\"title\":\"Konsultasi Umum\",\"description\":\"Layanan konsultasi kesehatan umum untuk semua keluarga.\",\"icon\":\"stethoscope\",\"color\":\"primary\"},{\"title\":\"Pemeriksaan Khusus\",\"description\":\"Pemeriksaan kesehatan spesialis sesuai kebutuhan.\",\"icon\":\"clipboard-list\",\"color\":\"secondary\"},{\"title\":\"Vaksinasi\",\"description\":\"Layanan vaksinasi untuk mencegah berbagai penyakit.\",\"icon\":\"syringe\",\"color\":\"green\"}]', '{\"profile_title\":\"Klinik Sehat\",\"profile_desc\":\"Pusat kesehatan modern dengan layanan medis berkualitas dan pendekatan holistik untuk kesejahteraan Anda.\",\"social_media\":[{\"platform\":\"twitter\",\"url\":\"#\"},{\"platform\":\"facebook\",\"url\":\"#\"},{\"platform\":\"linkedin\",\"url\":\"#\"}],\"services_list\":[\"Konsultasi Umum\",\"Pemeriksaan Khusus\",\"Vaksinasi\",\"Terapi Holistik\"],\"contacts\":[{\"type\":\"address\",\"value\":\"Jl. Kesehatan No. 123, Jakarta Selatan\"},{\"type\":\"phone\",\"value\":\"021-1234-5678\"},{\"type\":\"email\",\"value\":\"info@kliniksehat.com\"},{\"type\":\"time\",\"value\":\"24 Jam\"}]}', '2025-12-16 21:02:38', '2025-12-16 21:02:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_12_14_042836_create_clinic_profiles_table', 1),
(5, '2025_12_14_042841_create_services_table', 1),
(6, '2025_12_14_042846_create_doctor_schedules_table', 1),
(7, '2025_12_14_042852_create_medicines_table', 1),
(8, '2025_12_14_042901_create_boutiques_table', 1),
(9, '2025_12_14_050611_create_doctors_table', 1),
(10, '2025_12_14_085015_add_operating_hours_to_clinic_profiles_table', 1),
(11, '2025_12_14_091733_add_operating_hours_to_doctors_table', 1),
(12, '2025_12_14_114322_add_no_telepon_to_doctors_table', 1),
(13, '2025_12_14_115519_modify_no_telepon_column_in_doctors_table', 1),
(14, '2025_12_15_013130_drop_cache_table', 1),
(15, '2025_12_15_013159_drop_cache_locks_table', 1),
(16, '2025_12_15_013214_drop_clinic_profiles_table', 1),
(17, '2025_12_15_013234_drop_doctor_schedules_table', 1),
(18, '2025_12_15_013252_drop_failed_jobs_table', 1),
(19, '2025_12_15_013312_drop_jobs_table', 1),
(20, '2025_12_15_013334_drop_job_batches_table', 1),
(21, '2025_12_15_013350_drop_medicines_table', 1),
(22, '2025_12_15_013404_drop_password_reset_tokens_table', 1),
(23, '2025_12_15_013422_drop_services_table', 1),
(24, '2025_12_15_013440_drop_sessions_table', 1),
(25, '2025_12_15_013505_create_obat_table', 1),
(26, '2025_12_16_000000_create_facilities_table', 1),
(27, '2025_12_16_000001_create_certificates_table', 1),
(28, '2025_12_17_000000_create_landing_page_settings_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `obat`
--

CREATE TABLE `obat` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `boutiques`
--
ALTER TABLE `boutiques`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `facilities`
--
ALTER TABLE `facilities`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `landing_page_settings`
--
ALTER TABLE `landing_page_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `obat`
--
ALTER TABLE `obat`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `boutiques`
--
ALTER TABLE `boutiques`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `certificates`
--
ALTER TABLE `certificates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `facilities`
--
ALTER TABLE `facilities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `landing_page_settings`
--
ALTER TABLE `landing_page_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT untuk tabel `obat`
--
ALTER TABLE `obat`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
