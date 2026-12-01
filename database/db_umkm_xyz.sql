-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 27, 2026 at 04:55 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_umkm_xyz`
--
CREATE DATABASE IF NOT EXISTS `db_umkm_xyz` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `db_umkm_xyz`;

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

DROP TABLE IF EXISTS `category`;
CREATE TABLE `category` (
  `category_id` varchar(10) NOT NULL,
  `nama_kategori` varchar(80) NOT NULL,
  `parent_category_id` varchar(10) DEFAULT NULL
) ;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`category_id`, `nama_kategori`, `parent_category_id`) VALUES
('CAT01', 'Kartu Pokémon', NULL),
('CAT02', 'Booster Pack', 'CAT01'),
('CAT03', 'Single Card', 'CAT01'),
('CAT04', 'Aksesori', NULL),
('CAT05', 'Sleeve & Deck Box', 'CAT04'),
('CAT06', 'Elite Trainer Box', 'CAT01');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

DROP TABLE IF EXISTS `customer`;
CREATE TABLE `customer` (
  `customer_id` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`customer_id`, `nama`, `alamat`, `telepon`) VALUES
('CUS001', 'Budi Santoso', 'Bogor', '081234567801'),
('CUS002', 'Sari Wulandari', 'Depok', '081234567802'),
('CUS003', 'Andi Wijaya', 'Jakarta Selatan', '081234567803'),
('CUS004', 'Lina Hartati', 'Bandung', '081234567804'),
('CUS005', 'Kevin Tanoto', 'Singapura (via eBay)', '+6581234567'),
('CUS006', 'Tomoko Hayashi', 'Osaka (via eBay)', '+819012345678');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

DROP TABLE IF EXISTS `payment`;
CREATE TABLE `payment` (
  `payment_id` varchar(15) NOT NULL,
  `sales_order_id` varchar(15) NOT NULL,
  `jumlah` decimal(14,2) NOT NULL,
  `tanggal_bayar` date NOT NULL,
  `metode` varchar(20) NOT NULL
) ;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`payment_id`, `sales_order_id`, `jumlah`, `tanggal_bayar`, `metode`) VALUES
('PAY-001', 'SO-001', 875000.00, '2026-10-02', 'Transfer'),
('PAY-002', 'SO-002', 300000.00, '2026-10-05', 'QRIS'),
('PAY-003', 'SO-002', 300000.00, '2026-10-07', 'QRIS'),
('PAY-004', 'SO-003', 1470000.00, '2026-10-12', 'Transfer'),
('PAY-005', 'SO-004', 500000.00, '2026-10-20', 'Tunai'),
('PAY-006', 'SO-005', 1520000.00, '2026-10-29', 'Transfer'),
('PAY-007', 'SO-006', 495000.00, '2026-11-03', 'Tunai'),
('PAY-008', 'SO-007', 590000.00, '2026-11-09', 'QRIS');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

DROP TABLE IF EXISTS `product`;
CREATE TABLE `product` (
  `product_id` varchar(12) NOT NULL,
  `nama_produk` varchar(120) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga_jual` decimal(14,2) NOT NULL,
  `category_id` varchar(10) NOT NULL
) ;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`product_id`, `nama_produk`, `deskripsi`, `harga_jual`, `category_id`) VALUES
('P001', 'Booster Pack Temporal Forces', 'Booster pack SV edisi Temporal Forces', 75000.00, 'CAT02'),
('P002', 'Booster Pack Paradox Rift', 'Booster pack SV edisi Paradox Rift', 70000.00, 'CAT02'),
('P003', 'Charizard ex Single Card', 'Kartu single Charizard ex, kondisi mint', 450000.00, 'CAT03'),
('P004', 'Pikachu VMAX Single Card', 'Kartu single Pikachu VMAX', 250000.00, 'CAT03'),
('P005', 'Mewtwo V Single Card', 'Kartu single Mewtwo V', 120000.00, 'CAT03'),
('P006', 'Elite Trainer Box Scarlet Violet', 'ETB lengkap dengan sleeve dan dadu', 650000.00, 'CAT06'),
('P007', 'Card Sleeve Matte 100 pcs', 'Sleeve matte ukuran standar isi 100', 35000.00, 'CAT05'),
('P008', 'Deck Box Premium', 'Deck box magnetik muat 100 kartu', 85000.00, 'CAT05'),
('P009', 'Playmat Pikachu', 'Playmat karet motif Pikachu', 150000.00, 'CAT04'),
('P010', 'Binder Album 9-Pocket', 'Album binder 9 slot, 360 kartu', 120000.00, 'CAT04');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_order`
--

DROP TABLE IF EXISTS `purchase_order`;
CREATE TABLE `purchase_order` (
  `po_number` varchar(15) NOT NULL,
  `tanggal_order` date NOT NULL,
  `status` varchar(20) NOT NULL,
  `supplier_id` varchar(10) NOT NULL,
  `staff_id` varchar(10) NOT NULL
) ;

--
-- Dumping data for table `purchase_order`
--

INSERT INTO `purchase_order` (`po_number`, `tanggal_order`, `status`, `supplier_id`, `staff_id`) VALUES
('PO-001', '2026-09-05', 'Selesai', 'S001', 'ST001'),
('PO-002', '2026-09-20', 'Selesai', 'S002', 'ST002'),
('PO-003', '2026-10-03', 'Diterima', 'S001', 'ST001'),
('PO-004', '2026-10-18', 'Dipesan', 'S003', 'ST002'),
('PO-005', '2026-11-02', 'Dipesan', 'S004', 'ST001'),
('PO-006', '2026-11-10', 'Draft', 'S005', 'ST001'),
('PO-007', '2026-11-27', 'Dipesan', 'S005', 'ST001'),
('PO-008', '2026-11-27', 'Draft', 'S003', 'ST009');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_order_detail`
--

DROP TABLE IF EXISTS `purchase_order_detail`;
CREATE TABLE `purchase_order_detail` (
  `po_number` varchar(15) NOT NULL,
  `line_no` int(11) NOT NULL,
  `product_id` varchar(12) NOT NULL,
  `quantity` int(11) NOT NULL,
  `harga_satuan` decimal(14,2) NOT NULL
) ;

--
-- Dumping data for table `purchase_order_detail`
--

INSERT INTO `purchase_order_detail` (`po_number`, `line_no`, `product_id`, `quantity`, `harga_satuan`) VALUES
('PO-001', 1, 'P001', 200, 55000.00),
('PO-001', 2, 'P002', 100, 52000.00),
('PO-001', 3, 'P007', 300, 22000.00),
('PO-002', 1, 'P003', 10, 350000.00),
('PO-002', 2, 'P004', 20, 180000.00),
('PO-003', 1, 'P006', 15, 520000.00),
('PO-003', 2, 'P005', 30, 85000.00),
('PO-004', 1, 'P008', 60, 60000.00),
('PO-004', 2, 'P009', 40, 105000.00),
('PO-005', 1, 'P010', 30, 85000.00),
('PO-005', 2, 'P001', 150, 56000.00),
('PO-006', 1, 'P002', 100, 53000.00),
('PO-007', 1, 'P010', 10, 85000.00),
('PO-008', 1, 'P009', 5, 100000.00);

-- --------------------------------------------------------

--
-- Table structure for table `sales_order`
--

DROP TABLE IF EXISTS `sales_order`;
CREATE TABLE `sales_order` (
  `sales_order_id` varchar(15) NOT NULL,
  `tanggal_order` date NOT NULL,
  `status` varchar(20) NOT NULL,
  `customer_id` varchar(10) NOT NULL,
  `staff_id` varchar(10) NOT NULL
) ;

--
-- Dumping data for table `sales_order`
--

INSERT INTO `sales_order` (`sales_order_id`, `tanggal_order`, `status`, `customer_id`, `staff_id`) VALUES
('SO-001', '2026-10-02', 'Selesai', 'CUS001', 'ST007'),
('SO-002', '2026-10-05', 'Selesai', 'CUS002', 'ST008'),
('SO-003', '2026-10-12', 'Selesai', 'CUS003', 'ST007'),
('SO-004', '2026-10-20', 'Dikirim', 'CUS004', 'ST009'),
('SO-005', '2026-10-28', 'Dibayar', 'CUS005', 'ST010'),
('SO-006', '2026-11-03', 'Selesai', 'CUS001', 'ST008'),
('SO-007', '2026-11-09', 'Dibayar', 'CUS006', 'ST011'),
('SO-008', '2026-11-14', 'Draft', 'CUS002', 'ST009');

-- --------------------------------------------------------

--
-- Table structure for table `sales_order_detail`
--

DROP TABLE IF EXISTS `sales_order_detail`;
CREATE TABLE `sales_order_detail` (
  `sales_order_id` varchar(15) NOT NULL,
  `line_no` int(11) NOT NULL,
  `product_id` varchar(12) NOT NULL,
  `quantity` int(11) NOT NULL,
  `harga_satuan` decimal(14,2) NOT NULL
) ;

--
-- Dumping data for table `sales_order_detail`
--

INSERT INTO `sales_order_detail` (`sales_order_id`, `line_no`, `product_id`, `quantity`, `harga_satuan`) VALUES
('SO-001', 1, 'P001', 10, 70000.00),
('SO-001', 2, 'P007', 5, 35000.00),
('SO-002', 1, 'P003', 1, 450000.00),
('SO-002', 2, 'P009', 1, 150000.00),
('SO-003', 1, 'P006', 2, 650000.00),
('SO-003', 2, 'P008', 2, 85000.00),
('SO-004', 1, 'P004', 2, 250000.00),
('SO-005', 1, 'P002', 20, 70000.00),
('SO-005', 2, 'P005', 1, 120000.00),
('SO-006', 1, 'P001', 5, 75000.00),
('SO-006', 2, 'P010', 1, 120000.00),
('SO-007', 1, 'P003', 1, 450000.00),
('SO-007', 2, 'P002', 2, 70000.00),
('SO-008', 1, 'P007', 10, 35000.00);

-- --------------------------------------------------------

--
-- Table structure for table `sales_staff`
--

DROP TABLE IF EXISTS `sales_staff`;
CREATE TABLE `sales_staff` (
  `staff_id` varchar(10) NOT NULL,
  `target_penjualan` decimal(14,2) DEFAULT NULL,
  `komisi` decimal(12,2) DEFAULT NULL
) ;

--
-- Dumping data for table `sales_staff`
--

INSERT INTO `sales_staff` (`staff_id`, `target_penjualan`, `komisi`) VALUES
('ST007', 50000000.00, 2.50),
('ST008', 40000000.00, 2.50),
('ST009', 30000000.00, 2.00),
('ST010', 30000000.00, 2.00),
('ST011', 25000000.00, 1.50);

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

DROP TABLE IF EXISTS `staff`;
CREATE TABLE `staff` (
  `staff_id` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `posisi` varchar(40) DEFAULT NULL,
  `gaji` decimal(12,2) DEFAULT NULL,
  `tanggal_masuk` date DEFAULT NULL,
  `supervisor_id` varchar(10) DEFAULT NULL
) ;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`staff_id`, `nama`, `posisi`, `gaji`, `tanggal_masuk`, `supervisor_id`) VALUES
('ST001', 'Rudi Hartono', 'Owner/Admin', 12000000.00, '2023-01-10', NULL),
('ST002', 'Dewi Lestari', 'Kepala Gudang', 7500000.00, '2023-03-15', 'ST001'),
('ST003', 'Bagas Prasetyo', 'Staf Gudang', 5000000.00, '2023-08-01', 'ST002'),
('ST004', 'Citra Anindya', 'Staf Gudang', 5000000.00, '2024-02-12', 'ST002'),
('ST005', 'Eko Saputra', 'Staf Gudang', 4800000.00, '2024-09-02', 'ST002'),
('ST006', 'Maya Sari', 'Staf Gudang', 4800000.00, '2025-03-10', 'ST002'),
('ST007', 'Rina Marlina', 'Staf Sales', 5500000.00, '2023-09-01', 'ST001'),
('ST008', 'Fajar Nugroho', 'Staf Sales', 5500000.00, '2024-01-20', 'ST001'),
('ST009', 'Salsa Kirana', 'Staf Sales', 5200000.00, '2024-11-04', 'ST007'),
('ST010', 'Dimas Aryo', 'Staf Sales', 5200000.00, '2025-01-13', 'ST007'),
('ST011', 'Nadia Putri', 'Staf Sales', 5000000.00, '2025-06-02', 'ST007');

-- --------------------------------------------------------

--
-- Table structure for table `stock`
--

DROP TABLE IF EXISTS `stock`;
CREATE TABLE `stock` (
  `product_id` varchar(12) NOT NULL,
  `warehouse_id` varchar(10) NOT NULL,
  `quantity` int(11) NOT NULL,
  `terakhir_update` datetime NOT NULL
) ;

--
-- Dumping data for table `stock`
--

INSERT INTO `stock` (`product_id`, `warehouse_id`, `quantity`, `terakhir_update`) VALUES
('P001', 'W01', 120, '2026-10-03 10:15:00'),
('P001', 'W02', 60, '2026-09-12 09:00:00'),
('P002', 'W01', 8, '2026-10-29 14:30:00'),
('P002', 'W03', 45, '2026-09-10 11:00:00'),
('P003', 'W01', 6, '2026-10-06 13:20:00'),
('P003', 'W05', 3, '2026-10-05 16:45:00'),
('P004', 'W02', 15, '2026-10-21 10:05:00'),
('P005', 'W01', 24, '2026-10-29 14:35:00'),
('P006', 'W01', 4, '2026-10-13 15:20:00'),
('P006', 'W03', 13, '2026-10-13 15:10:00'),
('P007', 'W02', 200, '2026-10-03 10:20:00'),
('P008', 'W03', 40, '2026-10-12 09:40:00'),
('P009', 'W04', 30, '2026-09-28 08:50:00'),
('P010', 'W02', 9, '2026-11-04 11:25:00');

-- --------------------------------------------------------

--
-- Table structure for table `stock_movement`
--

DROP TABLE IF EXISTS `stock_movement`;
CREATE TABLE `stock_movement` (
  `movement_id` varchar(15) NOT NULL,
  `product_id` varchar(12) NOT NULL,
  `warehouse_id` varchar(10) NOT NULL,
  `jenis` varchar(3) NOT NULL,
  `quantity` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `referensi` varchar(30) DEFAULT NULL,
  `staff_id` varchar(10) NOT NULL
) ;

--
-- Dumping data for table `stock_movement`
--

INSERT INTO `stock_movement` (`movement_id`, `product_id`, `warehouse_id`, `jenis`, `quantity`, `tanggal`, `referensi`, `staff_id`) VALUES
('MV-001', 'P001', 'W01', 'IN', 120, '2026-09-10', 'PO-001', 'ST003'),
('MV-002', 'P002', 'W03', 'IN', 45, '2026-09-10', 'PO-001', 'ST005'),
('MV-003', 'P003', 'W01', 'IN', 10, '2026-09-25', 'PO-002', 'ST003'),
('MV-004', 'P001', 'W01', 'OUT', 10, '2026-10-03', 'SO-001', 'ST002'),
('MV-005', 'P007', 'W02', 'OUT', 5, '2026-10-03', 'SO-001', 'ST004'),
('MV-006', 'P003', 'W01', 'OUT', 1, '2026-10-06', 'SO-002', 'ST002'),
('MV-007', 'P006', 'W03', 'IN', 15, '2026-10-08', 'PO-003', 'ST005'),
('MV-008', 'P006', 'W03', 'OUT', 2, '2026-10-13', 'SO-003', 'ST005'),
('MV-009', 'P004', 'W02', 'OUT', 2, '2026-10-21', 'SO-004', 'ST006'),
('MV-010', 'P002', 'W01', 'OUT', 20, '2026-10-29', 'SO-005', 'ST003'),
('MV-011', 'P005', 'W01', 'OUT', 1, '2026-10-29', 'SO-005', 'ST002'),
('MV-012', 'P010', 'W02', 'OUT', 1, '2026-11-04', 'SO-006', 'ST004');

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

DROP TABLE IF EXISTS `supplier`;
CREATE TABLE `supplier` (
  `supplier_id` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `email` varchar(254) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`supplier_id`, `nama`, `alamat`, `telepon`, `email`) VALUES
('S001', 'PT Sumber Kartu', 'Jl. Gatot Subroto 12, Jakarta', '021-5550101', 'sales@sumberkartu.co.id'),
('S002', 'CV Kartu Nusantara', 'Jl. Darmo 45, Surabaya', '031-5550202', 'order@kartunusantara.com'),
('S003', 'Toko Hobi Jepang Import', 'Ruko BSD Blok C3, Tangerang', '081211110303', 'info@hobijepang.id'),
('S004', 'PT Global TCG Indo', 'Jl. Asia Afrika 8, Bandung', '022-5550404', 'cs@globaltcg.co.id'),
('S005', 'Poke Wholesale ID', 'Jl. Gajah Mada 21, Medan', '061-5550505', 'wholesale@pokewholesale.id');

-- --------------------------------------------------------

--
-- Table structure for table `warehouse`
--

DROP TABLE IF EXISTS `warehouse`;
CREATE TABLE `warehouse` (
  `warehouse_id` varchar(10) NOT NULL,
  `lokasi` varchar(150) NOT NULL,
  `kapasitas` int(11) NOT NULL
) ;

--
-- Dumping data for table `warehouse`
--

INSERT INTO `warehouse` (`warehouse_id`, `lokasi`, `kapasitas`) VALUES
('W01', 'Gudang Utama Bogor', 5000),
('W02', 'Gudang Depok', 3000),
('W03', 'Gudang Jakarta', 4000),
('W04', 'Gudang Bandung', 2500),
('W05', 'Etalase Direct Selling', 1000);

-- --------------------------------------------------------

--
-- Table structure for table `warehouse_staff`
--

DROP TABLE IF EXISTS `warehouse_staff`;
CREATE TABLE `warehouse_staff` (
  `staff_id` varchar(10) NOT NULL,
  `warehouse_id` varchar(10) NOT NULL,
  `jadwal_shift` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `warehouse_staff`
--

INSERT INTO `warehouse_staff` (`staff_id`, `warehouse_id`, `jadwal_shift`) VALUES
('ST002', 'W01', 'Pagi'),
('ST003', 'W01', 'Siang'),
('ST004', 'W02', 'Pagi'),
('ST005', 'W03', 'Pagi'),
('ST006', 'W02', 'Siang');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`category_id`),
  ADD KEY `fk_category_parent` (`parent_category_id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `uq_customer_telepon` (`telepon`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `fk_payment_so` (`sales_order_id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `fk_product_category` (`category_id`);

--
-- Indexes for table `purchase_order`
--
ALTER TABLE `purchase_order`
  ADD PRIMARY KEY (`po_number`),
  ADD KEY `fk_po_supplier` (`supplier_id`),
  ADD KEY `fk_po_staff` (`staff_id`);

--
-- Indexes for table `purchase_order_detail`
--
ALTER TABLE `purchase_order_detail`
  ADD PRIMARY KEY (`po_number`,`line_no`),
  ADD UNIQUE KEY `uq_pod_product` (`po_number`,`product_id`),
  ADD KEY `fk_pod_product` (`product_id`);

--
-- Indexes for table `sales_order`
--
ALTER TABLE `sales_order`
  ADD PRIMARY KEY (`sales_order_id`),
  ADD KEY `fk_so_customer` (`customer_id`),
  ADD KEY `fk_so_staff` (`staff_id`);

--
-- Indexes for table `sales_order_detail`
--
ALTER TABLE `sales_order_detail`
  ADD PRIMARY KEY (`sales_order_id`,`line_no`),
  ADD UNIQUE KEY `uq_sod_product` (`sales_order_id`,`product_id`),
  ADD KEY `fk_sod_product` (`product_id`);

--
-- Indexes for table `sales_staff`
--
ALTER TABLE `sales_staff`
  ADD PRIMARY KEY (`staff_id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`staff_id`),
  ADD KEY `fk_staff_supervisor` (`supervisor_id`);

--
-- Indexes for table `stock`
--
ALTER TABLE `stock`
  ADD PRIMARY KEY (`product_id`,`warehouse_id`),
  ADD KEY `fk_stock_warehouse` (`warehouse_id`);

--
-- Indexes for table `stock_movement`
--
ALTER TABLE `stock_movement`
  ADD PRIMARY KEY (`movement_id`),
  ADD KEY `fk_sm_stock` (`product_id`,`warehouse_id`),
  ADD KEY `fk_sm_staff` (`staff_id`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`supplier_id`),
  ADD UNIQUE KEY `uq_supplier_email` (`email`);

--
-- Indexes for table `warehouse`
--
ALTER TABLE `warehouse`
  ADD PRIMARY KEY (`warehouse_id`);

--
-- Indexes for table `warehouse_staff`
--
ALTER TABLE `warehouse_staff`
  ADD PRIMARY KEY (`staff_id`),
  ADD KEY `fk_ws_warehouse` (`warehouse_id`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `category`
--
ALTER TABLE `category`
  ADD CONSTRAINT `fk_category_parent` FOREIGN KEY (`parent_category_id`) REFERENCES `category` (`category_id`);

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `fk_payment_so` FOREIGN KEY (`sales_order_id`) REFERENCES `sales_order` (`sales_order_id`) ON UPDATE CASCADE;

--
-- Constraints for table `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `fk_product_category` FOREIGN KEY (`category_id`) REFERENCES `category` (`category_id`) ON UPDATE CASCADE;

--
-- Constraints for table `purchase_order`
--
ALTER TABLE `purchase_order`
  ADD CONSTRAINT `fk_po_staff` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`staff_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_po_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `supplier` (`supplier_id`) ON UPDATE CASCADE;

--
-- Constraints for table `purchase_order_detail`
--
ALTER TABLE `purchase_order_detail`
  ADD CONSTRAINT `fk_pod_po` FOREIGN KEY (`po_number`) REFERENCES `purchase_order` (`po_number`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pod_product` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`) ON UPDATE CASCADE;

--
-- Constraints for table `sales_order`
--
ALTER TABLE `sales_order`
  ADD CONSTRAINT `fk_so_customer` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`customer_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_so_staff` FOREIGN KEY (`staff_id`) REFERENCES `sales_staff` (`staff_id`) ON UPDATE CASCADE;

--
-- Constraints for table `sales_order_detail`
--
ALTER TABLE `sales_order_detail`
  ADD CONSTRAINT `fk_sod_product` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_sod_so` FOREIGN KEY (`sales_order_id`) REFERENCES `sales_order` (`sales_order_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `sales_staff`
--
ALTER TABLE `sales_staff`
  ADD CONSTRAINT `fk_ss_staff` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`staff_id`) ON UPDATE CASCADE;

--
-- Constraints for table `staff`
--
ALTER TABLE `staff`
  ADD CONSTRAINT `fk_staff_supervisor` FOREIGN KEY (`supervisor_id`) REFERENCES `staff` (`staff_id`);

--
-- Constraints for table `stock`
--
ALTER TABLE `stock`
  ADD CONSTRAINT `fk_stock_product` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_stock_warehouse` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouse` (`warehouse_id`) ON UPDATE CASCADE;

--
-- Constraints for table `stock_movement`
--
ALTER TABLE `stock_movement`
  ADD CONSTRAINT `fk_sm_staff` FOREIGN KEY (`staff_id`) REFERENCES `warehouse_staff` (`staff_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_sm_stock` FOREIGN KEY (`product_id`,`warehouse_id`) REFERENCES `stock` (`product_id`, `warehouse_id`) ON UPDATE CASCADE;

--
-- Constraints for table `warehouse_staff`
--
ALTER TABLE `warehouse_staff`
  ADD CONSTRAINT `fk_ws_staff` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`staff_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ws_warehouse` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouse` (`warehouse_id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
