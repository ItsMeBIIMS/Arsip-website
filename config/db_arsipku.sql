-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 12 Okt 2025 pada 06.45
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_arsipku`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `dokumen`
--

CREATE TABLE `dokumen` (
  `id` int(11) NOT NULL,
  `no_dokumen` varchar(50) NOT NULL,
  `namadokumen` varchar(250) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `asal_dokumen` varchar(100) NOT NULL,
  `kode_klasifikasi` varchar(50) NOT NULL,
  `lokasi_penyimpanan` text NOT NULL,
  `kurun_waktu` date NOT NULL,
  `selisih` int(4) NOT NULL,
  `file_Surat` varchar(250) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `status` enum('aktif','inaktif') DEFAULT 'aktif',
  `keterangan` varchar(250) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `Usia` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `kondisi` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `dokumen`
--

INSERT INTO `dokumen` (`id`, `no_dokumen`, `namadokumen`, `asal_dokumen`, `kode_klasifikasi`, `lokasi_penyimpanan`, `kurun_waktu`, `selisih`, `file_Surat`, `status`, `keterangan`, `Usia`, `kondisi`) VALUES
(53, 'kjhkhjkhj', 'cuman dicoba', 'Buaya', '2009/XA/dsasdas', 'bdfbfdb', '2025-10-16', 3, '582100220_Transkrip Nilai F52122015.pdf', 'aktif', 'Permanen', '4 hari', 'jhkjhk'),
(54, 'asasasa', 'asasas', 'Buaya', '2009/XA/dsasdas', 'asasasa', '2025-10-22', 3, '1607280301_Transkrip Nilai F52122015.pdf', 'aktif', 'Permanen', '10 hari', 'Hilang Lee'),
(55, 'Test ke 422', 'cuman dicoba saja 25', 'Buaya', '2009/XA/123', 'bdfbfdb', '2025-10-22', 1, '1442576124_Transkrip Nilai F52122015.pdf', 'aktif', 'Musnah', '10 hari', 'Hilang Skali'),
(56, 'percobaan ke 55', 'Permata', 'Buaya', '2009/XA/123', 'DIcoba coba saja le', '2025-10-30', 1, '1568409957_1138126729_Transkrip Nilai F52122015.pdf', 'aktif', 'Musnah', '18 hari', 'Hilang Lee');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_instansi`
--

CREATE TABLE `tb_instansi` (
  `id_instansi` int(11) NOT NULL,
  `institusi` varchar(250) NOT NULL,
  `nama` varchar(250) NOT NULL,
  `status` varchar(250) NOT NULL,
  `alamat` varchar(250) NOT NULL,
  `kepala` varchar(250) NOT NULL,
  `nip` varchar(25) NOT NULL,
  `email` varchar(50) NOT NULL,
  `notelp` varchar(50) NOT NULL,
  `logo` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_instansi`
--

INSERT INTO `tb_instansi` (`id_instansi`, `institusi`, `nama`, `status`, `alamat`, `kepala`, `nip`, `email`, `notelp`, `logo`) VALUES
(1, 'Sulawesi Tengah', 'Dinas Pendidikan Sulawesi Tengah', 'Pemerintahan', 'Jl. Setia Budi No.9, Besusu Tengah, Kec. Palu Tim., Kota Palu, Sulawesi Tengah 94118', 'YUDIAWATI V. WINDARRUSLIANA, SKM.,M.Kes', '-', 'dinaspendidikan@sulteng.go.id', '(0291) 431024', 'Logo.png');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_klasifikasi`
--

CREATE TABLE `tb_klasifikasi` (
  `id_klasifikasi` int(11) NOT NULL,
  `kode_klasifikasi` varchar(20) NOT NULL,
  `judul_klasifikasi` varchar(250) NOT NULL,
  `status_klasifikasi` varchar(250) NOT NULL,
  `selisih` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_klasifikasi`
--

INSERT INTO `tb_klasifikasi` (`id_klasifikasi`, `kode_klasifikasi`, `judul_klasifikasi`, `status_klasifikasi`, `selisih`) VALUES
(23, '2009/XA/dsasdas', 'Bima', 'Permanen', 3),
(25, '2009/XA/123', 'BOOK', 'Musnah', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_tipedokumen`
--

CREATE TABLE `tb_tipedokumen` (
  `id_tipedokumen` int(11) NOT NULL,
  `tipe_dokumen` varchar(250) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_tipedokumen`
--

INSERT INTO `tb_tipedokumen` (`id_tipedokumen`, `tipe_dokumen`) VALUES
(3, 'Buaya');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(20) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `level` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `username`, `password`, `nama`, `level`) VALUES
(1, 'admin', 'admin', 'Lya', 'supervisor'),
(7, 'bima', 'bima', 'BIIMS', 'supervisor');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `dokumen`
--
ALTER TABLE `dokumen`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_instansi`
--
ALTER TABLE `tb_instansi`
  ADD PRIMARY KEY (`id_instansi`);

--
-- Indeks untuk tabel `tb_klasifikasi`
--
ALTER TABLE `tb_klasifikasi`
  ADD PRIMARY KEY (`id_klasifikasi`);

--
-- Indeks untuk tabel `tb_tipedokumen`
--
ALTER TABLE `tb_tipedokumen`
  ADD PRIMARY KEY (`id_tipedokumen`);

--
-- Indeks untuk tabel `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `dokumen`
--
ALTER TABLE `dokumen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT untuk tabel `tb_instansi`
--
ALTER TABLE `tb_instansi`
  MODIFY `id_instansi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `tb_klasifikasi`
--
ALTER TABLE `tb_klasifikasi`
  MODIFY `id_klasifikasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `tb_tipedokumen`
--
ALTER TABLE `tb_tipedokumen`
  MODIFY `id_tipedokumen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
