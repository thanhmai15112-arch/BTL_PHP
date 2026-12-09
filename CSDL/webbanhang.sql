-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2026 at 03:53 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `webbanhang`
--

-- --------------------------------------------------------

--
-- Table structure for table `chudegopy`
--

CREATE TABLE `chudegopy` (
  `ma_cdgy` int(11) NOT NULL,
  `ten_cdgy` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chudegopy`
--

INSERT INTO `chudegopy` (`ma_cdgy`, `ten_cdgy`) VALUES
(1, 'Sản phẩm'),
(2, 'Dịch vụ'),
(3, 'Giao hàng'),
(4, 'Thanh toán'),
(5, 'Khác');

-- --------------------------------------------------------

--
-- Table structure for table `donhang`
--

CREATE TABLE `donhang` (
  `ma_dh` int(11) NOT NULL,
  `ngaylap_dh` datetime NOT NULL,
  `ngaygiao_dh` datetime DEFAULT NULL,
  `noigiao_dh` varchar(100) DEFAULT NULL,
  `trangthai_tt` varchar(100) DEFAULT NULL,
  `ma_httt` int(11) NOT NULL,
  `tendangnhap` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donhang`
--

INSERT INTO `donhang` (`ma_dh`, `ngaylap_dh`, `ngaygiao_dh`, `noigiao_dh`, `trangthai_tt`, `ma_httt`, `tendangnhap`) VALUES
(1, '2020-01-28 10:42:08', '2020-01-30 07:16:00', 'Vĩnh Long', 'Đã giao hàng và thanh toán xong', 4, 'dnpcuong'),
(2, '2022-07-15 08:02:22', NULL, NULL, 'Mới đặt hàng', 2, 'dnpcuong'),
(3, '2022-07-22 10:00:22', '2022-07-23 13:30:22', 'Cần Thơ', 'Đã giao hàng', 4, 'trb');

-- --------------------------------------------------------

--
-- Table structure for table `gopy`
--

CREATE TABLE `gopy` (
  `ma_gy` int(11) NOT NULL,
  `hoten_gy` varchar(50) NOT NULL,
  `email_gy` varchar(50) DEFAULT NULL,
  `diachi_gy` varchar(100) DEFAULT NULL,
  `dienthoai_gy` varchar(50) DEFAULT NULL,
  `tieude_gy` varchar(100) DEFAULT NULL,
  `noidung_gy` text DEFAULT NULL,
  `ngay_gy` date NOT NULL,
  `ma_cdgy` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hinhansanpham`
--

CREATE TABLE `hinhansanpham` (
  `ma_hsp` int(11) NOT NULL,
  `tentaptin_hsp` varchar(255) NOT NULL,
  `ma_sp` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hinhansanpham`
--

INSERT INTO `hinhansanpham` (`ma_hsp`, `tentaptin_hsp`, `ma_sp`) VALUES
(22, 'quack.jpg', 2),
(30, 'samsung_s3_web.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `hinhthucthanhtoan`
--

CREATE TABLE `hinhthucthanhtoan` (
  `ma_httt` int(11) NOT NULL,
  `ten_httt` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hinhthucthanhtoan`
--

INSERT INTO `hinhthucthanhtoan` (`ma_httt`, `ten_httt`) VALUES
(1, 'Tiền mặt'),
(2, 'Thẻ ATM ngân hàng'),
(3, 'Thẻ VISA, MASTER CARD'),
(4, 'Shipcod'),
(5, 'Ví Momo');

-- --------------------------------------------------------

--
-- Table structure for table `khachhang`
--

CREATE TABLE `khachhang` (
  `tendangnhap` varchar(50) NOT NULL,
  `matkhau` varchar(50) NOT NULL,
  `ten_kh` varchar(50) NOT NULL,
  `gioitinh_kh` int(11) NOT NULL,
  `diachi_kh` varchar(100) NOT NULL,
  `dienthoai_kh` varchar(50) NOT NULL,
  `email_kh` varchar(50) NOT NULL,
  `ngaysinh_kh` date DEFAULT NULL,
  `thangsinh_kh` int(11) DEFAULT NULL,
  `namsinh_kh` int(11) DEFAULT NULL,
  `cmnd_kh` varchar(50) DEFAULT NULL,
  `makichhoat_kh` varchar(50) DEFAULT NULL,
  `trangthai_kh` int(11) NOT NULL,
  `quantri_kh` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `khachhang`
--

INSERT INTO `khachhang` (`tendangnhap`, `matkhau`, `ten_kh`, `gioitinh_kh`, `diachi_kh`, `dienthoai_kh`, `email_kh`, `ngaysinh_kh`, `thangsinh_kh`, `namsinh_kh`, `cmnd_kh`, `makichhoat_kh`, `trangthai_kh`, `quantri_kh`) VALUES
('dnpcuong', '123@c', 'Nguyễn Phạ Trung', 1, 'Nam Định', '0916593223', 'cuong@gmail.com', NULL, 1, 2000, '562212345678', '14978', 1, 1),
('trb', '@pe456', 'Trần Thị Nở', 0, 'Hà Nội', '097654321', 'trb@gmail.com', NULL, 7, 2001, '368844779988', '14300', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `khuyenmai`
--

CREATE TABLE `khuyenmai` (
  `ma_km` int(11) NOT NULL,
  `ten_km` varchar(255) DEFAULT NULL,
  `noidung_km` text DEFAULT NULL,
  `thoigian` datetime DEFAULT NULL,
  `denngay` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `khuyenmai`
--

INSERT INTO `khuyenmai` (`ma_km`, `ten_km`, `noidung_km`, `thoigian`, `denngay`) VALUES
(1, 'Khuyến mãi Quốc khánh 2/9', 'Nhân dịp Quốc khánh 2/9, giảm giá tất cả sản phẩm 5%', '2024-09-01 00:00:00', '2024-09-10'),
(2, 'Khuyến mãi Trung thu', 'Nhân dịp Trung thu, tặng voucher 50k cho tất cả sản phẩm', '2024-08-15 00:00:00', '2024-08-30');

-- --------------------------------------------------------

--
-- Table structure for table `loaisanpham`
--

CREATE TABLE `loaisanpham` (
  `ma_lsp` int(11) NOT NULL,
  `ten_lsp` varchar(100) NOT NULL,
  `mota_lsp` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `loaisanpham`
--

INSERT INTO `loaisanpham` (`ma_lsp`, `ten_lsp`, `mota_lsp`) VALUES
(1, 'Điện thoại', 'Các dòng sản phẩm về điện thoại'),
(2, 'Laptop', 'Các dòng sản phẩm về laptop'),
(3, 'Linh phụ kiện', 'Các dòng sản phẩm về linh phụ kiện như Củ sạc, Pin dự phòng, Ốp lưng...'),
(4, 'Máy tính bảng', 'Các dòng sản phẩm về Máy tính bảng');

-- --------------------------------------------------------

--
-- Table structure for table `nhasanxuat`
--

CREATE TABLE `nhasanxuat` (
  `ma_nsx` int(11) NOT NULL,
  `ten_nsx` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nhasanxuat`
--

INSERT INTO `nhasanxuat` (`ma_nsx`, `ten_nsx`) VALUES
(1, 'Apple'),
(2, 'Microsoft'),
(3, 'Nokia'),
(4, 'Xiaomi'),
(5, 'Oppo');

-- --------------------------------------------------------

--
-- Table structure for table `sanpham`
--

CREATE TABLE `sanpham` (
  `ma_sp` int(11) NOT NULL,
  `ten_sp` varchar(100) NOT NULL,
  `gia_sp` decimal(12,2) DEFAULT NULL,
  `giacu_sp` decimal(12,2) DEFAULT NULL,
  `mota_ngan_sp` varchar(1000) DEFAULT NULL,
  `mota_chitiet_sp` text DEFAULT NULL,
  `ngaycapnhat_sp` datetime NOT NULL,
  `soluong_sp` int(11) DEFAULT NULL,
  `ma_lsp` int(11) NOT NULL,
  `ma_nsx` int(11) NOT NULL,
  `ma_km` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sanpham`
--

INSERT INTO `sanpham` (`ma_sp`, `ten_sp`, `gia_sp`, `giacu_sp`, `mota_ngan_sp`, `mota_chitiet_sp`, `ngaycapnhat_sp`, `soluong_sp`, `ma_lsp`, `ma_nsx`, `ma_km`) VALUES
(1, 'Tai nghe Samsung Galaxy', 220000.00, NULL, 'Tai nghe chính hãng của Samsung', 'Âm thanh chất lượng', '2021-12-17 13:40:48', 12, 1, 2, 1),
(2, 'Apple tai nghe Bluetooth', 250000.00, NULL, 'Tai nghe Bluetooth của Apple', 'Âm thanh rõ nét', '2021-12-17 13:40:48', 7, 2, 1, 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `chudegopy`
--
ALTER TABLE `chudegopy`
  ADD PRIMARY KEY (`ma_cdgy`);

--
-- Indexes for table `donhang`
--
ALTER TABLE `donhang`
  ADD PRIMARY KEY (`ma_dh`);

--
-- Indexes for table `gopy`
--
ALTER TABLE `gopy`
  ADD PRIMARY KEY (`ma_gy`);

--
-- Indexes for table `hinhansanpham`
--
ALTER TABLE `hinhansanpham`
  ADD PRIMARY KEY (`ma_hsp`);

--
-- Indexes for table `hinhthucthanhtoan`
--
ALTER TABLE `hinhthucthanhtoan`
  ADD PRIMARY KEY (`ma_httt`);

--
-- Indexes for table `khachhang`
--
ALTER TABLE `khachhang`
  ADD PRIMARY KEY (`tendangnhap`);

--
-- Indexes for table `khuyenmai`
--
ALTER TABLE `khuyenmai`
  ADD PRIMARY KEY (`ma_km`);

--
-- Indexes for table `loaisanpham`
--
ALTER TABLE `loaisanpham`
  ADD PRIMARY KEY (`ma_lsp`);

--
-- Indexes for table `nhasanxuat`
--
ALTER TABLE `nhasanxuat`
  ADD PRIMARY KEY (`ma_nsx`);

--
-- Indexes for table `sanpham`
--
ALTER TABLE `sanpham`
  ADD PRIMARY KEY (`ma_sp`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `donhang`
--
ALTER TABLE `donhang`
  MODIFY `ma_dh` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `hinhansanpham`
--
ALTER TABLE `hinhansanpham`
  MODIFY `ma_hsp` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `hinhthucthanhtoan`
--
ALTER TABLE `hinhthucthanhtoan`
  MODIFY `ma_httt` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `loaisanpham`
--
ALTER TABLE `loaisanpham`
  MODIFY `ma_lsp` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `nhasanxuat`
--
ALTER TABLE `nhasanxuat`
  MODIFY `ma_nsx` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sanpham`
--
ALTER TABLE `sanpham`
  MODIFY `ma_sp` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
