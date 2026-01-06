-- phpMyAdmin SQL Dump
-- version 4.5.1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2025 at 05:57 PM
-- Server version: 10.1.9-MariaDB
-- PHP Version: 5.6.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_uas`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_barang`
--

CREATE TABLE `tbl_barang` (
  `kode` varchar(5) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `jumlah` int(6) NOT NULL,
  `harga` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_barang`
--

INSERT INTO `tbl_barang` (`kode`, `nama`, `jumlah`, `harga`) VALUES
('B0001', 'PEPSODENT', 42, 5000),
('B0002', 'SUPERMI', 3, 3500),
('B0005', 'CikiBal', 30, 2000),
('B0010', 'Kopi', 12, 23000);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_customer`
--

CREATE TABLE `tbl_customer` (
  `kode` varchar(5) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `telp` varchar(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_customer`
--

INSERT INTO `tbl_customer` (`kode`, `nama`, `alamat`, `telp`) VALUES
('C01', 'PT Jaya Buana', 'Balaraja', '08922222'),
('C02', 'PT Mulia Abadi', 'Cisauk', '0838333');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_login`
--

CREATE TABLE `tbl_login` (
  `id` int(2) NOT NULL,
  `email` varchar(20) NOT NULL,
  `password` varchar(20) NOT NULL,
  `level` varchar(10) NOT NULL,
  `nama` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_login`
--

INSERT INTO `tbl_login` (`id`, `email`, `password`, `level`, `nama`) VALUES
(1, 'admin@gmail.com', 'admin', 'admin', 'Addddmmmiimnn'),
(2, 'user@gmail.com', 'user', 'user', 'UUUUsseeer aja'),
(3, 'manager@gmail.com', 'manager', 'manager', 'M Syamil');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_transaksi`
--

CREATE TABLE `tbl_transaksi` (
  `id` int(3) NOT NULL,
  `tanggal` date NOT NULL,
  `kode_barang` varchar(5) NOT NULL,
  `kode_customer` varchar(3) NOT NULL,
  `jumlah` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_transaksi`
--

INSERT INTO `tbl_transaksi` (`id`, `tanggal`, `kode_barang`, `kode_customer`, `jumlah`) VALUES
(5, '2025-12-16', 'B0001', 'C01', 2),
(6, '2025-12-16', 'B0001', 'C02', 10),
(7, '2025-11-01', 'B0001', 'C01', 3),
(8, '2025-12-03', 'B0002', 'C01', 10);

-- --------------------------------------------------------

--
-- Stand-in structure for view `vtransaksi2`
--
CREATE TABLE `vtransaksi2` (
`tanggal` date
,`kode_customer` varchar(3)
,`nama_customer` varchar(50)
,`alamat` varchar(100)
,`kode_barang` varchar(5)
,`nama_barang` varchar(50)
,`harga` double
,`jumlah` int(5)
);

-- --------------------------------------------------------

--
-- Structure for view `vtransaksi2`
--
DROP TABLE IF EXISTS `vtransaksi2`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vtransaksi2`  AS  select `tbl_transaksi`.`tanggal` AS `tanggal`,`tbl_transaksi`.`kode_customer` AS `kode_customer`,`tbl_customer`.`nama` AS `nama_customer`,`tbl_customer`.`alamat` AS `alamat`,`tbl_transaksi`.`kode_barang` AS `kode_barang`,`tbl_barang`.`nama` AS `nama_barang`,`tbl_barang`.`harga` AS `harga`,`tbl_transaksi`.`jumlah` AS `jumlah` from ((`tbl_transaksi` join `tbl_customer`) join `tbl_barang`) where ((`tbl_transaksi`.`kode_barang` = `tbl_barang`.`kode`) and (`tbl_customer`.`kode` = `tbl_transaksi`.`kode_customer`)) ;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
