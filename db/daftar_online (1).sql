-- phpMyAdmin SQL Dump
-- version 4.9.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 16, 2020 at 09:32 AM
-- Server version: 10.4.8-MariaDB
-- PHP Version: 7.3.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `daftar_online`
--

-- --------------------------------------------------------

--
-- Table structure for table `data_pasien`
--

CREATE TABLE `data_pasien` (
  `no_pendaftaran` varchar(20) NOT NULL,
  `no_rm` varchar(10) NOT NULL,
  `nama_depan` varchar(50) NOT NULL,
  `tempat_lahir` varchar(20) NOT NULL,
  `tgl_lahir` varchar(10) NOT NULL,
  `jenis_kelamin` text NOT NULL,
  `goldar` varchar(5) NOT NULL,
  `agama` text NOT NULL,
  `kewarganegaraan` varchar(15) NOT NULL,
  `status` text NOT NULL,
  `tgl_menikah` varchar(10) NOT NULL,
  `id_ktp` varchar(20) NOT NULL,
  `foto_ktp` varchar(30) NOT NULL,
  `alamat` varchar(150) NOT NULL,
  `no_telp` varchar(15) NOT NULL,
  `email` varchar(40) NOT NULL,
  `nama_perusahaan` varchar(50) NOT NULL,
  `jabatan` varchar(30) NOT NULL,
  `telp_perusahaan` varchar(15) NOT NULL,
  `nama_ortu` varchar(40) NOT NULL,
  `tempat_lahir_ortu` varchar(30) NOT NULL,
  `tgl_lahir_ortu` varchar(10) NOT NULL,
  `jenkel_ortu` varchar(10) NOT NULL,
  `goldar_ortu` varchar(2) NOT NULL,
  `agama_ortu` varchar(10) NOT NULL,
  `kewarganegaraan_ortu` varchar(20) NOT NULL,
  `id_ortu` varchar(20) NOT NULL,
  `alamat_ortu` varchar(100) NOT NULL,
  `no_telp_ortu` varchar(15) NOT NULL,
  `email_ortu` varchar(50) NOT NULL,
  `nama_perusahaan_ortu` varchar(30) NOT NULL,
  `jabatan_ortu` varchar(20) NOT NULL,
  `telp_perusahaan_ortu` varchar(15) NOT NULL,
  `nama_ekon` varchar(40) NOT NULL,
  `hubungan` varchar(20) NOT NULL,
  `alamat_ekon` varchar(100) NOT NULL,
  `no_telp_ekon` varchar(15) NOT NULL,
  `email_ekon` varchar(50) NOT NULL,
  `dokter_tujuan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `data_pasien`
--

INSERT INTO `data_pasien` (`no_pendaftaran`, `no_rm`, `nama_depan`, `tempat_lahir`, `tgl_lahir`, `jenis_kelamin`, `goldar`, `agama`, `kewarganegaraan`, `status`, `tgl_menikah`, `id_ktp`, `foto_ktp`, `alamat`, `no_telp`, `email`, `nama_perusahaan`, `jabatan`, `telp_perusahaan`, `nama_ortu`, `tempat_lahir_ortu`, `tgl_lahir_ortu`, `jenkel_ortu`, `goldar_ortu`, `agama_ortu`, `kewarganegaraan_ortu`, `id_ortu`, `alamat_ortu`, `no_telp_ortu`, `email_ortu`, `nama_perusahaan_ortu`, `jabatan_ortu`, `telp_perusahaan_ortu`, `nama_ekon`, `hubungan`, `alamat_ekon`, `no_telp_ekon`, `email_ekon`, `dokter_tujuan`) VALUES
('RSIA202006220001', '', 'test', '', '', 'Laki-laki', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
('RSIA202007100002', '987654', 'Degi', 'Jakarta', '29/03/1996', 'Laki-laki', 'AB', 'Islam', 'WNI', 'Menikah', '01/02/2025', '3175032903961001', '', 'Jl Kebon Nanas Utara II RT 005/007 No.30', '089691943029', 'degick07@gmail.com', 'PT Bundamedik', 'IT', '1500900', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
('RSIA202007130002', '456789', 'teknik', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
('RSIA202007140001', '345678', 'Degi Candra Kamarullah', 'Jakarta', '29/03/96', 'Laki-laki', 'AB', 'Islam', 'Indonesia', 'Menikah', '02/07/2020', '3175032903961001', '', 'Jl Kebon Nanas Utara II RT 005/007 No.30', '089691943029', 'degick07@gmail.com', 'PT Bundamedik', 'IT', '1500900', 'Nur Ekah', 'Jakarta', '12/02/1968', 'Perempuan', 'AB', 'Islam', 'Indonesia', '1234567890111213', 'Jl Kebon Nanas Utara II Cipinang Cempedak', '02185907548', 'nurekah@gmail.com', 'pt ortu', 'jabatan ortu', '23456789', 'Andi', 'Kerabat', 'Jl Jalan Kemana RT 008/009', '0812345678', '123@yahoo.com', 'Prof. DR. dr. SOEGIHARTO SOEBAJIANTO Sp.OG(K)'),
('RSIA202007150001', '123456', 'Degi', 'Jakarta', '02/07/2020', 'Laki-laki', 'O', 'Islam', 'indonesia', 'Belum Menikah', '', '3175032903961001', '', 'Jl Kebon Nanas Utara', '089691943029', 'degick07@gmail.com', 'PT Bundamedik', 'IT', '1500900', 'Nur Ekah', 'Jakarta', '07/07/2020', 'Perempuan', 'O', 'Islam', 'Indonesia', '1234567890111213', 'Jl Kebon Nanas Utara', '02185907548', 'nurekah@gmail.com', '', '', '', 'Andi', 'Sepupu', 'Jl Jalan', '0812345678', '', 'dr. ADHI TEGUH PERMA ISKANDAR Sp A');

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `kode_user` varchar(15) NOT NULL,
  `nama_user` varchar(30) NOT NULL,
  `email` varchar(30) NOT NULL,
  `telepon` varchar(15) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(100) NOT NULL,
  `status` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`kode_user`, `nama_user`, `email`, `telepon`, `username`, `password`, `status`) VALUES
('USR002', 'admin2', 'admin', 'admin', 'admin2', 'c84258e9c39059a89ab77d846ddab909', 'Administrator'),
('USR001', 'edp', 'edp@gmail.com', '5530', 'edp', '02d68b4af41eaf46a20e76410a531651', 'Super Admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `data_pasien`
--
ALTER TABLE `data_pasien`
  ADD PRIMARY KEY (`no_pendaftaran`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`username`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
