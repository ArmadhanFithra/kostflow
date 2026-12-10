-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 06 Des 2026 pada 15.22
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
-- Database: `kostflow_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `akun`
--

CREATE TABLE `akun` (
  `id_akun` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('pemilik','penghuni') NOT NULL DEFAULT 'penghuni',
  `no_whatsapp` varchar(20) NOT NULL,
  `jumlah_gagal_login` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `durasi_blokir_menit` int(10) UNSIGNED NOT NULL DEFAULT 15,
  `blokir_sampai` datetime DEFAULT NULL,
  `gagal_ubah_sandi` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status_blokir` enum('normal','terblokir') NOT NULL DEFAULT 'normal',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `akun`
--

INSERT INTO `akun` (`id_akun`, `username`, `password`, `role`, `no_whatsapp`, `jumlah_gagal_login`, `durasi_blokir_menit`, `blokir_sampai`, `gagal_ubah_sandi`, `status_blokir`, `created_at`, `updated_at`) VALUES
(1, 'pemilik_kost', 'AdminKost#2026', 'pemilik', '0811-0000-0000', 0, 15, NULL, 0, 'normal', '2026-12-06 14:12:46', '2026-12-06 14:12:46'),
(2, 'budi_01', 'BudiKost#2026', 'penghuni', '0812-3456-7890', 0, 15, NULL, 0, 'normal', '2026-12-06 14:12:46', '2026-12-06 14:12:46'),
(3, 'andi_06', 'AndiKost#2026', 'penghuni', '0813-9876-5432', 0, 15, NULL, 0, 'normal', '2026-12-06 14:12:46', '2026-12-06 14:12:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kamar`
--

CREATE TABLE `kamar` (
  `id_kamar` int(10) UNSIGNED NOT NULL,
  `nomor_kamar` varchar(20) NOT NULL,
  `tipe_kamar` varchar(50) NOT NULL DEFAULT 'Sendiri',
  `tarif_kamar` decimal(12,2) NOT NULL,
  `kapasitas` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `status_kamar` enum('kosong','terisi','nonaktif') NOT NULL DEFAULT 'kosong',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kamar`
--

INSERT INTO `kamar` (`id_kamar`, `nomor_kamar`, `tipe_kamar`, `tarif_kamar`, `kapasitas`, `status_kamar`, `created_at`, `updated_at`) VALUES
(1, '01', 'Sendiri', 550000.00, 1, 'terisi', '2026-12-06 14:12:46', '2026-12-06 14:12:46'),
(2, '03', 'Sendiri', 550000.00, 1, 'kosong', '2026-12-06 14:12:46', '2026-12-06 14:12:46'),
(3, '04', 'Sendiri', 550000.00, 1, 'kosong', '2026-12-06 14:12:46', '2026-12-06 14:12:46'),
(4, '05', 'Sendiri', 550000.00, 1, 'nonaktif', '2026-12-06 14:12:46', '2026-12-06 14:12:46'),
(5, '06', 'Berdua', 650000.00, 2, 'terisi', '2026-12-06 14:12:46', '2026-12-06 14:12:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `keluhan`
--

CREATE TABLE `keluhan` (
  `id_keluhan` int(10) UNSIGNED NOT NULL,
  `id_penghuni` int(10) UNSIGNED NOT NULL,
  `id_kamar` int(10) UNSIGNED NOT NULL,
  `deskripsi` text NOT NULL,
  `file_foto` varchar(255) DEFAULT NULL,
  `status_keluhan` enum('menunggu','sedang_diproses','selesai') NOT NULL DEFAULT 'menunggu',
  `catatan_respon` text DEFAULT NULL,
  `tanggal_dibuat` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `keluhan`
--

INSERT INTO `keluhan` (`id_keluhan`, `id_penghuni`, `id_kamar`, `deskripsi`, `file_foto`, `status_keluhan`, `catatan_respon`, `tanggal_dibuat`, `updated_at`) VALUES
(1, 1, 1, 'Keran air di kamar mandi Kamar 01 mengalami kebocoran terus-menerus sejak pagi hari.', NULL, 'menunggu', NULL, '2026-12-06 21:12:46', '2026-12-06 14:12:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(10) UNSIGNED NOT NULL,
  `id_tagihan` int(10) UNSIGNED NOT NULL,
  `metode_pembayaran` enum('transfer','tunai','cicilan') NOT NULL,
  `nominal` decimal(12,2) NOT NULL,
  `nominal_cicilan` decimal(12,2) DEFAULT 0.00,
  `sisa_tagihan` decimal(12,2) NOT NULL DEFAULT 0.00,
  `file_bukti` varchar(255) DEFAULT NULL COMMENT 'Path/nama file JPG, PNG, atau PDF maks 5MB',
  `catatan_transfer` text DEFAULT NULL,
  `status_verifikasi` enum('menunggu_verifikasi','disetujui','ditolak') NOT NULL DEFAULT 'menunggu_verifikasi',
  `alasan_penolakan` text DEFAULT NULL,
  `tanggal_bayar` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_tagihan`, `metode_pembayaran`, `nominal`, `nominal_cicilan`, `sisa_tagihan`, `file_bukti`, `catatan_transfer`, `status_verifikasi`, `alasan_penolakan`, `tanggal_bayar`, `created_at`, `updated_at`) VALUES
(1, 2, 'cicilan', 350000.00, 350000.00, 350000.00, NULL, 'Cicilan pertama Oktober 2026', 'disetujui', NULL, '2026-12-06 21:12:46', '2026-12-06 14:12:46', '2026-12-06 14:12:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penghuni`
--

CREATE TABLE `penghuni` (
  `id_penghuni` int(10) UNSIGNED NOT NULL,
  `id_akun` int(10) UNSIGNED DEFAULT NULL,
  `id_kamar` int(10) UNSIGNED DEFAULT NULL,
  `nama_penghuni` varchar(100) NOT NULL,
  `no_whatsapp` varchar(20) NOT NULL,
  `status_penghuni` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `tanggal_masuk` date DEFAULT NULL,
  `tanggal_keluar` date DEFAULT NULL,
  `deposit_dikembalikan` decimal(12,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `penghuni`
--

INSERT INTO `penghuni` (`id_penghuni`, `id_akun`, `id_kamar`, `nama_penghuni`, `no_whatsapp`, `status_penghuni`, `tanggal_masuk`, `tanggal_keluar`, `deposit_dikembalikan`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'Budi Santoso', '0812-3456-7890', 'aktif', '2026-08-01', NULL, 0.00, '2026-12-06 14:12:46', '2026-12-06 14:12:46'),
(2, 3, 5, 'Andi Pratama', '0813-9876-5432', 'aktif', '2026-09-01', NULL, 0.00, '2026-12-06 14:12:46', '2026-12-06 14:12:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id_pengumuman` int(10) UNSIGNED NOT NULL,
  `judul` varchar(150) NOT NULL,
  `isi_pengumuman` varchar(1000) NOT NULL,
  `tanggal_publikasi` datetime NOT NULL DEFAULT current_timestamp(),
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pengumuman`
--

INSERT INTO `pengumuman` (`id_pengumuman`, `judul`, `isi_pengumuman`, `tanggal_publikasi`, `status_aktif`, `created_at`, `updated_at`) VALUES
(1, 'Jadwal Kerja Bakti & Pembersihan Toren Air', 'Kegiatan kerja bakti dan pembersihan toren air bersama akan dilaksanakan akhir pekan ini. Mohon kerja sama seluruh penghuni kos.', '2026-12-06 21:12:46', 1, '2026-12-06 14:12:46', '2026-12-06 14:12:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tagihan`
--

CREATE TABLE `tagihan` (
  `id_tagihan` int(10) UNSIGNED NOT NULL,
  `kode_tagihan` varchar(30) NOT NULL,
  `id_penghuni` int(10) UNSIGNED NOT NULL,
  `id_kamar` int(10) UNSIGNED NOT NULL,
  `periode` char(7) NOT NULL COMMENT 'Format YYYY-MM, contoh: 2026-10',
  `nominal_tagihan` decimal(12,2) NOT NULL,
  `biaya_utility` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_tagihan` decimal(12,2) NOT NULL,
  `sisa_tagihan` decimal(12,2) NOT NULL,
  `tanggal_jatuh_tempo` date DEFAULT NULL,
  `status_tagihan` enum('belum_bayar','menunggu_verifikasi','cicilan','ditolak','tertunggak','lunas') NOT NULL DEFAULT 'belum_bayar',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tagihan`
--

INSERT INTO `tagihan` (`id_tagihan`, `kode_tagihan`, `id_penghuni`, `id_kamar`, `periode`, `nominal_tagihan`, `biaya_utility`, `total_tagihan`, `sisa_tagihan`, `tanggal_jatuh_tempo`, `status_tagihan`, `created_at`, `updated_at`) VALUES
(1, 'INV-KF-2026-01', 1, 1, '2026-10', 550000.00, 0.00, 550000.00, 550000.00, '2026-10-10', 'belum_bayar', '2026-12-06 14:12:46', '2026-12-06 14:12:46'),
(2, 'INV-KF-2026-06', 2, 5, '2026-10', 650000.00, 50000.00, 700000.00, 350000.00, '2026-10-10', 'cicilan', '2026-12-06 14:12:46', '2026-12-06 14:12:46');

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_laporan_bulanan`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `v_laporan_bulanan` (
`periode` char(7)
,`jumlah_tagihan` bigint(21)
,`total_nilai_tagihan` decimal(34,2)
,`total_sisa_tagihan` decimal(34,2)
,`total_pemasukan_terverifikasi` decimal(34,2)
);

-- --------------------------------------------------------

--
-- Struktur untuk view `v_laporan_bulanan`
--
DROP TABLE IF EXISTS `v_laporan_bulanan`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_laporan_bulanan`  AS SELECT `t`.`periode` AS `periode`, count(`t`.`id_tagihan`) AS `jumlah_tagihan`, sum(`t`.`total_tagihan`) AS `total_nilai_tagihan`, sum(`t`.`sisa_tagihan`) AS `total_sisa_tagihan`, coalesce(sum(case when `p`.`status_verifikasi` = 'disetujui' then `p`.`nominal` else 0 end),0) AS `total_pemasukan_terverifikasi` FROM (`tagihan` `t` left join `pembayaran` `p` on(`p`.`id_tagihan` = `t`.`id_tagihan`)) GROUP BY `t`.`periode` ;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `akun`
--
ALTER TABLE `akun`
  ADD PRIMARY KEY (`id_akun`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `kamar`
--
ALTER TABLE `kamar`
  ADD PRIMARY KEY (`id_kamar`),
  ADD UNIQUE KEY `nomor_kamar` (`nomor_kamar`);

--
-- Indeks untuk tabel `keluhan`
--
ALTER TABLE `keluhan`
  ADD PRIMARY KEY (`id_keluhan`),
  ADD KEY `fk_keluhan_penghuni` (`id_penghuni`),
  ADD KEY `fk_keluhan_kamar` (`id_kamar`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `fk_pembayaran_tagihan` (`id_tagihan`);

--
-- Indeks untuk tabel `penghuni`
--
ALTER TABLE `penghuni`
  ADD PRIMARY KEY (`id_penghuni`),
  ADD UNIQUE KEY `id_akun` (`id_akun`),
  ADD KEY `fk_penghuni_kamar` (`id_kamar`);

--
-- Indeks untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id_pengumuman`);

--
-- Indeks untuk tabel `tagihan`
--
ALTER TABLE `tagihan`
  ADD PRIMARY KEY (`id_tagihan`),
  ADD UNIQUE KEY `kode_tagihan` (`kode_tagihan`),
  ADD UNIQUE KEY `uq_tagihan_penghuni_periode` (`id_penghuni`,`periode`),
  ADD KEY `fk_tagihan_kamar` (`id_kamar`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `akun`
--
ALTER TABLE `akun`
  MODIFY `id_akun` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `kamar`
--
ALTER TABLE `kamar`
  MODIFY `id_kamar` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `keluhan`
--
ALTER TABLE `keluhan`
  MODIFY `id_keluhan` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `penghuni`
--
ALTER TABLE `penghuni`
  MODIFY `id_penghuni` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id_pengumuman` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `tagihan`
--
ALTER TABLE `tagihan`
  MODIFY `id_tagihan` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `keluhan`
--
ALTER TABLE `keluhan`
  ADD CONSTRAINT `fk_keluhan_kamar` FOREIGN KEY (`id_kamar`) REFERENCES `kamar` (`id_kamar`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_keluhan_penghuni` FOREIGN KEY (`id_penghuni`) REFERENCES `penghuni` (`id_penghuni`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_tagihan` FOREIGN KEY (`id_tagihan`) REFERENCES `tagihan` (`id_tagihan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `penghuni`
--
ALTER TABLE `penghuni`
  ADD CONSTRAINT `fk_penghuni_akun` FOREIGN KEY (`id_akun`) REFERENCES `akun` (`id_akun`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_penghuni_kamar` FOREIGN KEY (`id_kamar`) REFERENCES `kamar` (`id_kamar`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tagihan`
--
ALTER TABLE `tagihan`
  ADD CONSTRAINT `fk_tagihan_kamar` FOREIGN KEY (`id_kamar`) REFERENCES `kamar` (`id_kamar`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_tagihan_penghuni` FOREIGN KEY (`id_penghuni`) REFERENCES `penghuni` (`id_penghuni`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
