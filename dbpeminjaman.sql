-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 30, 2026 at 03:32 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbpeminjaman`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id_category` int NOT NULL,
  `nama_category` varchar(100) NOT NULL,
  `keterangan` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id_category`, `nama_category`, `keterangan`) VALUES
(1, 'Alat Berat', 'Untuk Konstruksi'),
(2, 'Alat Ringan', 'Dapat dibawa'),
(9, 'Alat Tulis', 'Yang digunakan untuk menulis dan sebagainya');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id_item` int NOT NULL,
  `kode_item` varchar(50) NOT NULL,
  `nama_item` varchar(150) NOT NULL,
  `img_path` varchar(255) NOT NULL,
  `stok` int NOT NULL,
  `id_category` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id_item`, `kode_item`, `nama_item`, `img_path`, `stok`, `id_category`) VALUES
(1, '', 'Mouse', 'item_1769502777.jpg', 6, 2),
(4, 'SU-151303', 'Sapu', '', 6, 1);

-- --------------------------------------------------------

--
-- Table structure for table `profiles`
--

CREATE TABLE `profiles` (
  `id_profile` int NOT NULL,
  `nama_instansi` varchar(150) NOT NULL,
  `alamat` text,
  `no_telp` varchar(30) DEFAULT NULL,
  `keterangan` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id_transaction` int NOT NULL,
  `id_user` int NOT NULL,
  `tanggal_pengajuan` date NOT NULL,
  `tanggal_pinjam` date DEFAULT NULL,
  `tanggal_jatuh_tempo` date DEFAULT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `status` enum('pengajuan','dipinjam','dikembalikan','selesai','ditolak') DEFAULT 'pengajuan',
  `keterangan` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id_transaction`, `id_user`, `tanggal_pengajuan`, `tanggal_pinjam`, `tanggal_jatuh_tempo`, `tanggal_kembali`, `status`, `keterangan`) VALUES
(8, 2, '2026-01-28', NULL, NULL, NULL, 'ditolak', NULL),
(9, 2, '2026-01-28', '2026-01-30', '2026-02-06', '2026-01-30', 'selesai', NULL),
(10, 2, '2026-01-30', NULL, NULL, NULL, 'ditolak', NULL),
(11, 2, '2026-01-30', '2026-01-30', '2026-02-06', '2026-01-30', 'selesai', NULL),
(12, 2, '2026-01-30', '2026-01-30', '2026-02-06', NULL, 'dipinjam', NULL);

--
-- Triggers `transactions`
--
DELIMITER $$
CREATE TRIGGER `trg_kurangi_stok` AFTER UPDATE ON `transactions` FOR EACH ROW BEGIN
    IF NEW.status = 'dipinjam' AND OLD.status <> 'dipinjam' THEN
        UPDATE items i
        JOIN transaction_details td ON i.id_item = td.id_item
        SET i.stok = i.stok - td.jumlah
        WHERE td.id_transaction = NEW.id_transaction;
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_tambah_stok` AFTER UPDATE ON `transactions` FOR EACH ROW BEGIN
    IF NEW.status = 'dikembalikan' AND OLD.status <> 'dikembalikan' THEN
        UPDATE items i
        JOIN transaction_details td ON i.id_item = td.id_item
        SET i.stok = i.stok + td.jumlah
        WHERE td.id_transaction = NEW.id_transaction;
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `transaction_details`
--

CREATE TABLE `transaction_details` (
  `id_detail` int NOT NULL,
  `id_transaction` int NOT NULL,
  `id_item` int NOT NULL,
  `jumlah` int DEFAULT '1',
  `kondisi_kembali` enum('baik','rusak ringan','rusak berat') DEFAULT NULL,
  `catatan` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `transaction_details`
--

INSERT INTO `transaction_details` (`id_detail`, `id_transaction`, `id_item`, `jumlah`, `kondisi_kembali`, `catatan`) VALUES
(1, 9, 1, 2, NULL, NULL),
(2, 10, 4, 3, NULL, NULL),
(3, 11, 4, 1, NULL, NULL),
(4, 12, 1, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `status` enum('aktif','tidak_aktif') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `nama`, `role`, `status`) VALUES
(1, 'admin', '$2y$10$Vq9dgvUAixkYDsw0avPA7ewz3YYw.aorFx6Dzo9LreP.Qu6/mO4pC', 'Admin Oke 1', 'admin', 'aktif'),
(2, 'user1', '$2y$10$/Rs3AWp..WKcFdw0Tlv/XuU7s/iVRzNu.eM.uPnCt6N8/JeRzV7ue', 'User Pertama', 'user', 'aktif'),
(4, 'jock', '$2y$10$ObsrTSegLYRTOsNm0lP.DOv44OEmB2egkrgPj68Q7GggSWVM/CZuK', 'Joko', 'user', 'aktif');

-- --------------------------------------------------------

--
-- Stand-in structure for view `vdetail_transactions`
-- (See below for the actual view)
--
CREATE TABLE `vdetail_transactions` (
`id_transaction` int
,`id_user` int
,`username` varchar(50)
,`nama_user` varchar(100)
,`role` enum('admin','user')
,`tanggal_pengajuan` date
,`tanggal_pinjam` date
,`tanggal_jatuh_tempo` date
,`tanggal_kembali` date
,`status` enum('pengajuan','dipinjam','dikembalikan','selesai','ditolak')
,`keterangan` text
,`id_item` int
,`kode_item` varchar(50)
,`nama_item` varchar(150)
,`img_path` varchar(255)
,`nama_category` varchar(100)
,`jumlah` int
,`kondisi_kembali` enum('baik','rusak ringan','rusak berat')
,`catatan` text
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `vitems`
-- (See below for the actual view)
--
CREATE TABLE `vitems` (
`id_item` int
,`kode_item` varchar(50)
,`nama_item` varchar(150)
,`stok` int
,`img_path` varchar(255)
,`nama_category` varchar(100)
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id_category`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id_item`),
  ADD UNIQUE KEY `kode_item` (`kode_item`) USING BTREE,
  ADD KEY `id_category` (`id_category`);

--
-- Indexes for table `profiles`
--
ALTER TABLE `profiles`
  ADD PRIMARY KEY (`id_profile`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id_transaction`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `transaction_details`
--
ALTER TABLE `transaction_details`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_transaction` (`id_transaction`),
  ADD KEY `id_item` (`id_item`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id_category` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id_item` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `profiles`
--
ALTER TABLE `profiles`
  MODIFY `id_profile` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id_transaction` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `transaction_details`
--
ALTER TABLE `transaction_details`
  MODIFY `id_detail` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

-- --------------------------------------------------------

--
-- Structure for view `vdetail_transactions`
--
DROP TABLE IF EXISTS `vdetail_transactions`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vdetail_transactions`  AS SELECT `t`.`id_transaction` AS `id_transaction`, `u`.`id_user` AS `id_user`, `u`.`username` AS `username`, `u`.`nama` AS `nama_user`, `u`.`role` AS `role`, `t`.`tanggal_pengajuan` AS `tanggal_pengajuan`, `t`.`tanggal_pinjam` AS `tanggal_pinjam`, `t`.`tanggal_jatuh_tempo` AS `tanggal_jatuh_tempo`, `t`.`tanggal_kembali` AS `tanggal_kembali`, `t`.`status` AS `status`, `t`.`keterangan` AS `keterangan`, `i`.`id_item` AS `id_item`, `i`.`kode_item` AS `kode_item`, `i`.`nama_item` AS `nama_item`, `i`.`img_path` AS `img_path`, `c`.`nama_category` AS `nama_category`, `td`.`jumlah` AS `jumlah`, `td`.`kondisi_kembali` AS `kondisi_kembali`, `td`.`catatan` AS `catatan` FROM ((((`transactions` `t` join `users` `u` on((`t`.`id_user` = `u`.`id_user`))) join `transaction_details` `td` on((`t`.`id_transaction` = `td`.`id_transaction`))) join `items` `i` on((`td`.`id_item` = `i`.`id_item`))) left join `categories` `c` on((`i`.`id_category` = `c`.`id_category`))) ;

-- --------------------------------------------------------

--
-- Structure for view `vitems`
--
DROP TABLE IF EXISTS `vitems`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vitems`  AS SELECT `i`.`id_item` AS `id_item`, `i`.`kode_item` AS `kode_item`, `i`.`nama_item` AS `nama_item`, `i`.`stok` AS `stok`, `i`.`img_path` AS `img_path`, `c`.`nama_category` AS `nama_category` FROM (`items` `i` left join `categories` `c` on((`i`.`id_category` = `c`.`id_category`))) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_ibfk_1` FOREIGN KEY (`id_category`) REFERENCES `categories` (`id_category`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `transaction_details`
--
ALTER TABLE `transaction_details`
  ADD CONSTRAINT `transaction_details_ibfk_1` FOREIGN KEY (`id_transaction`) REFERENCES `transactions` (`id_transaction`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `transaction_details_ibfk_2` FOREIGN KEY (`id_item`) REFERENCES `items` (`id_item`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
