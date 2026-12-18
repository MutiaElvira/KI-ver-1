-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 01 Jul 2024 pada 13.46
-- Versi server: 10.4.21-MariaDB
-- Versi PHP: 7.3.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_perpustakaan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_anggota`
--

CREATE TABLE `tb_anggota` (
  `nis` int(6) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `kelas` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_anggota`
--

INSERT INTO `tb_anggota` (`nis`, `nama`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `kelas`) VALUES
(130240, 'Syntia', 'Cilacap', '2012-06-04', 'Perempuan', '6'),
(160743, 'Devi', 'Cilacap', '2014-07-09', 'Laki-laki', '4'),
(170945, 'Alif Muhammad', 'Cilacap', '2014-07-27', 'Laki-laki', '4'),
(170982, 'Bagas ', 'Cilacap', '2014-06-12', 'Laki-laki', '4'),
(180645, 'Pandu Sulistyo Laksono', 'Pemalang', '2015-07-27', 'Laki-laki', '3'),
(180753, 'Safa Najwa', 'Cilacap', '2014-06-05', 'Perempuan', '4'),
(190263, 'Reza Arab', 'Cilacap', '2013-08-13', 'Laki-laki', '5'),
(190346, 'Raksi Bandu', 'Purbalingga', '2013-03-06', 'Laki-laki', '5'),
(190456, 'Tara Budiman', 'Cilacap', '2015-03-21', 'Laki-laki', '3'),
(190803, 'Lily', 'Cilacap', '2015-07-27', 'Perempuan', '3'),
(200562, 'Sifa Haju', 'Cilacap', '2014-05-23', 'Perempuan', '4'),
(206514, 'Nur Laila', 'Cilacap', '2013-03-25', 'Perempuan', '5'),
(213087, 'Daffa rafiatul', 'Cilacap', '2014-05-20', 'Laki-laki', '4'),
(240897, 'khenwin Subekti', 'Cilacap', '2014-06-08', 'Laki-laki', '4'),
(1604690, 'Syukron', 'Cilacap', '2016-09-24', 'Laki-laki', '2'),
(1905823, 'Salsabila', 'Cilacap', '2013-04-27', 'Perempuan', '5');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_buku`
--

CREATE TABLE `tb_buku` (
  `id` int(9) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `pengarang` varchar(100) NOT NULL,
  `penerbit` varchar(150) NOT NULL,
  `tahun_terbit` varchar(4) NOT NULL,
  `isbn` varchar(100) NOT NULL,
  `jumlah_buku` int(100) NOT NULL,
  `lokasi` varchar(100) NOT NULL,
  `tanggal_input` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_buku`
--

INSERT INTO `tb_buku` (`id`, `judul`, `pengarang`, `penerbit`, `tahun_terbit`, `isbn`, `jumlah_buku`, `lokasi`, `tanggal_input`) VALUES
(16, 'Pendidikan Pancasila untuk SD/MI Kelas III', 'Dede Kurniawan, Dwi Nanta Priharto, Yusnawan Lubis', 'Pusat Perbukuan', '2023', '9786231946546', 0, 'Rak 5', '2024-05-30'),
(17, 'Seni Musik untuk SD/MI Kelas VI', 'Maylan Sofian, Rohadi Sukton Nurjamal', 'Pusat Perbukuan', '2022', ' 9786022446057', 20, 'Rak 1', '2024-05-30'),
(18, 'Matematika untuk SD/MI Kelas VI', 'Dicky Susanto, Savitri Sihombing, Ambarsari Kusuma Wardani, Ummy Salmah, Eunice Salim', 'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi', '2022', '9786024279004', 19, 'Rak 1', '2024-05-30'),
(19, 'Pendidikan Jasmani, Olahraga, dan Kesehatan untuk SD/MI Kelas III', 'Muhajir, Umi Hariyani', 'Pusat Perbukuan', '2022', '9786024279370', 20, 'Rak 1', '2024-05-30'),
(20, 'lmu Pengetahuan Alam dan Sosial untuk SD/MI Kelas III', 'Amalia Fitri', 'Pusat Perbukuan', '2016', '9786022447917', 20, 'Rak 1', '2024-05-30'),
(21, 'My Next Words Grade 4', 'EYLC Team', 'Pusat Kurikulum dan Perbukuan', '2021', '9786022445104', 20, 'Rak 1', '2024-05-30'),
(22, 'Buku Sakti Pemrograman Web Seri PHP', 'Mundzir MF', 'Jasakom', '1994', '9789792960297', 9, 'Rak 1', '2019-12-09'),
(23, 'Matematika', 'Yusmadi', 'StartUp', '1994', '9789791090872', 19, 'Rak 2', '2019-12-09'),
(24, 'Catatan Ayah Tentang Cintanya Ibu', 'Sandy Firly', 'Gagas Media', '2015', '-', 1, 'Rak 1', '2022-04-01'),
(25, 'Allah', 'Vanny Chisma W WO Aini', 'Buku  Kita', '2014', '-', 1, 'Rak 1', '2022-04-01'),
(26, 'Aku Memilih Bahasa', 'Feri Tjahyono', 'Istana Medika', '2015', '-', 5, 'Rak 1', '2024-04-01'),
(27, 'Misteri Lemari Berhantu', 'Abel', 'Yanita', '2018', '-', 1, 'Rak 1', '2022-04-01'),
(28, 'Para Musuh Allah', 'Rizem Aizid', 'Saufa', '2017', '-', 10, 'Rak 1', '2024-04-01'),
(29, 'Fatmawati dan Sukarno Kisah Cinta Penuh Pengorbanan', 'Burkan Fanani', 'Araska', '2017', '-', 1, 'Rak 2', '2022-04-01'),
(30, 'Bagian Tersulit Saat Mencintaimu', 'Windry Ramadhina Orange', 'Gagas Media', '2015', '-', 5, 'Rak 1', '2022-04-01'),
(31, 'This Name is you', 'Karina Ayu Pradita', 'Buku Seru', '2013', '-', 9, 'Rak 1', '2024-04-01'),
(32, 'Pesantren Impian Cinta Teka Teki dan Kematian', 'Asma Nadia', 'Asma Nadia', '2014', '-', 1, 'Rak 3', '2022-04-01'),
(33, 'Dalam Manisnya Terselip Sebutir Pait Seperti Cinta', 'Lunaly Tiramisu', 'Bentang', '2016', '-', 1, 'Rak 3', '2022-04-01'),
(34, 'Kematian Sebuah Bangsa', 'Khalil Gibran', 'Buku Seru', '2015', '-', 6, 'Rak 1', '2022-04-01'),
(35, 'Diare Hantu Jail Di Kampus', 'Ardi Laksana', 'Araska', '2017', '-', 1, 'Rak 3', '2022-04-01'),
(36, 'Quntum Di Paris', 'Ilama Tan', 'Gramedia', '2012', '-', 1, 'Rak 3', '2022-04-01'),
(37, 'The II Kickers', 'Ahmad Arsyad', 'Media Persindo', '2010', '-', 1, 'Rak 4', '2022-04-01'),
(38, 'Muhammad Nabi Untuk Semua', 'Maulana Wahidudin', 'Khan Alvabet', '2016', '-', 1, 'Rak 4', '2022-04-01'),
(39, 'Cintaku Bersemi di Padang Arafah', 'Rofianti Dony', 'Cakrawala', '2008', '-', 1, 'Rak 4', '2022-04-01'),
(40, 'Surat Untuk Allah', 'Rampung Samuddin', 'Mutiara Media', '2013', '-', 7, 'Rak 1', '2024-04-05'),
(41, 'Perempuan Pencari Tuhan', 'Rindu', 'Niaga Swadaya', '2016', '-', 1, 'Rak 4', '2022-04-01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_denda`
--

CREATE TABLE `tb_denda` (
  `id` int(11) NOT NULL,
  `denda` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_denda`
--

INSERT INTO `tb_denda` (`id`, `denda`) VALUES
(1, '2000');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_lokasibuku`
--

CREATE TABLE `tb_lokasibuku` (
  `id` int(11) NOT NULL,
  `lokasi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_lokasibuku`
--

INSERT INTO `tb_lokasibuku` (`id`, `lokasi`) VALUES
(1, 'Rak 1'),
(2, 'Rak 2'),
(3, 'Rak 3'),
(4, 'Rak 4'),
(5, 'Rak 5'),
(6, 'Rak 6');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_pengguna`
--

CREATE TABLE `tb_pengguna` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` enum('admin','petugas') NOT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `foto` varchar(255) NOT NULL DEFAULT 'user_default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tb_pengguna`
-- Akun awal harus mengganti password pada login pertama
--

INSERT INTO `tb_pengguna` (`id`, `nama`, `username`, `email`, `password`, `level`, `status`, `foto`) VALUES
(1, 'Administrator', 'admin', 'admin@epustaka.local', '$2y$10$ijb68SuYYprHMYGaY1yuZuhkFj4pLScqe3XfWr8/RhlEfZvtlejbS', 'admin', 'aktif', 'teacher4.png'),
(2, 'Petugas', 'petugas', 'petugas@epustaka.local', '$2y$10$zkT4r5giIW2hciSAGdcRcO07gsCdmXS.uR0ikFJWLklnuY/k4iANS', 'petugas', 'aktif', 'teacher4.png');

CREATE TABLE IF NOT EXISTS `tb_login_attempt` (
  `attempt_key` varchar(64) NOT NULL,
  `account_id` int(11) DEFAULT NULL,
  `username` varchar(100) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `failed_attempt` int(11) NOT NULL DEFAULT 0,
  `lock_until` datetime DEFAULT NULL,
  `last_attempt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`attempt_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `tb_audit_log` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `user_level` varchar(20) NOT NULL DEFAULT 'guest',
  `action` varchar(50) NOT NULL,
  `description` text,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` varchar(255) NOT NULL DEFAULT '',
  `url` varchar(255) NOT NULL DEFAULT '',
  `referrer` varchar(255) NOT NULL DEFAULT '',
  `status` varchar(20) NOT NULL DEFAULT 'SUCCESS',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_audit_user` (`user_id`),
  KEY `idx_audit_action` (`action`),
  KEY `idx_audit_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_transaksi`
--

CREATE TABLE `tb_transaksi` (
  `id` int(9) NOT NULL,
  `judul` varchar(200) DEFAULT NULL,
  `nis` varchar(10) DEFAULT NULL,
  `nama` varchar(200) DEFAULT NULL,
  `tanggal_pinjam` date DEFAULT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `lambat` varchar(100) DEFAULT NULL,
  `denda` varchar(100) DEFAULT NULL,
  `status` enum('Pinjam','Kembali','Hilang','Lunas') DEFAULT NULL,
  `ganti_rugi` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_transaksi`
--

INSERT INTO `tb_transaksi` (`id`, `judul`, `nis`, `nama`, `tanggal_pinjam`, `tanggal_kembali`, `lambat`, `denda`, `status`) VALUES
(236, 'Matematika untuk SD/MI Kelas VI', '170945', 'Alif Muhammad', '2024-05-30', '2024-06-06', '0 ', '0', 'Lunas'),
(237, 'lmu Pengetahuan Alam dan Sosial untuk SD/MI Kelas III', '180753', 'Safa Najwa', '2024-05-31', '2024-06-07', '8 ', '16000', 'Kembali'),
(238, 'Pendidikan Pancasila untuk SD/MI Kelas IV', '206514', 'Nur Laila', '2024-05-31', '2024-06-07', '8 ', '16000', 'Kembali'),
(239, 'Para Musuh Allah', '1905823', 'Salsabila', '2024-05-31', '2024-06-07', '8 ', '16000', 'Lunas'),
(240, 'Aku Memilih Bahasa', '130240', 'Syntia', '2024-05-31', '2024-06-07', '8 ', '16000', 'Hilang'),
(241, 'Bagian Tersulit Saat Mencintaimu', '160743', 'Devi', '2024-05-31', '2024-06-07', NULL, NULL, 'Pinjam'),
(242, 'Seni Musik untuk SD/MI Kelas VI', '180645', 'Pandu Sulistyo Laksono', '2024-05-31', '2024-06-07', '18 ', '36000', 'Hilang'),
(243, 'Kematian Sebuah Bangsa', '190346', 'Raksi Bandu', '2024-05-31', '2024-06-07', '18 ', '36000', 'Hilang'),
(244, 'Matematika', '213087', 'Daffa rafiatul', '2024-05-31', '2024-06-07', NULL, NULL, 'Pinjam'),
(245, 'Surat Untuk Allah', '240897', 'khenwin Subekti', '2024-05-31', '2024-06-07', NULL, NULL, 'Pinjam'),
(246, 'This Name is you', '1604690', 'Syukron', '2024-05-31', '2024-06-07', NULL, NULL, 'Pinjam'),
(247, 'Aku Memilih Bahasa', '190803', 'Lily', '2024-06-15', '2024-06-22', '3 ', '6000', 'Kembali'),
(248, 'Pendidikan Pancasila untuk SD/MI Kelas III', '160743', 'Devi', '2024-06-25', '2024-07-02', '0 ', '0', 'Kembali'),
(249, 'Pendidikan Pancasila untuk SD/MI Kelas III', '213087', 'Daffa rafiatul', '2024-06-25', '2024-07-02', NULL, NULL, 'Pinjam');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tb_anggota`
--
ALTER TABLE `tb_anggota`
  ADD PRIMARY KEY (`nis`);

--
-- Indeks untuk tabel `tb_buku`
--
ALTER TABLE `tb_buku`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_denda`
--
ALTER TABLE `tb_denda`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_lokasibuku`
--
ALTER TABLE `tb_lokasibuku`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_pengguna`
--
ALTER TABLE `tb_pengguna`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tb_buku`
--
ALTER TABLE `tb_buku`
  MODIFY `id` int(9) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT untuk tabel `tb_denda`
--
ALTER TABLE `tb_denda`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `tb_lokasibuku`
--
ALTER TABLE `tb_lokasibuku`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `tb_pengguna`
--
ALTER TABLE `tb_pengguna`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  MODIFY `id` int(9) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=250;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
