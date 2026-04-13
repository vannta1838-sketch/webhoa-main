-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th4 12, 2026 lúc 12:12 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `webhoa`
--

-- --------------------------------------------------------

--
-- Cấu trúc đóng vai cho view `best_selling_products`
-- (See below for the actual view)
--
CREATE TABLE `best_selling_products` (
`id` int(11)
,`name` varchar(100)
,`price` int(11)
,`total_sold` decimal(32,0)
,`total_revenue` decimal(32,0)
);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `status`, `created_at`) VALUES
(1, 'Bó Hoa', 'Các loại bó hoa đẹp và tinh tế', 'active', '2025-07-07 06:54:18'),
(2, 'Giỏ Hoa', 'Giỏ hoa tươi được sắp xếp nghệ thuật', 'active', '2025-07-07 06:54:18'),
(3, 'Hoa Khai Trương', 'Hoa chúc mừng khai trương, khánh thành', 'active', '2025-07-07 06:54:18'),
(4, 'Hoa Sinh Nhật', 'Hoa tặng sinh nhật đầy ý nghĩa', 'active', '2025-07-07 06:54:18'),
(5, 'Hoa Tốt Nghiệp', 'Hoa chúc mừng tốt nghiệp, thành công', 'active', '2025-07-07 06:54:18');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `imports`
--

CREATE TABLE `imports` (
  `id` int(11) NOT NULL,
  `import_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `imports`
--

INSERT INTO `imports` (`id`, `import_date`, `notes`, `created_by`) VALUES
(1, '2024-01-10 01:00:00', 'Nhập kho đầu tháng', 1),
(2, '2024-01-20 02:00:00', 'Nhập bổ sung hàng bán chạy', 2),
(3, '2026-04-04 03:37:26', NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `import_details`
--

CREATE TABLE `import_details` (
  `id` int(11) NOT NULL,
  `import_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `import_details`
--

INSERT INTO `import_details` (`id`, `import_id`, `product_id`, `quantity`) VALUES
(1, 1, 1, 10),
(2, 1, 2, 15),
(3, 1, 3, 12),
(4, 1, 4, 8),
(5, 1, 5, 20),
(6, 2, 17, 25),
(7, 2, 18, 20),
(8, 2, 19, 15),
(9, 2, 25, 18),
(10, 2, 26, 22),
(11, 3, 1, 12);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `import_orders`
--

CREATE TABLE `import_orders` (
  `id` int(11) NOT NULL,
  `import_code` varchar(50) NOT NULL,
  `supplier_name` varchar(100) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','completed','cancelled') DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `import_orders`
--

INSERT INTO `import_orders` (`id`, `import_code`, `supplier_name`, `total_amount`, `status`, `notes`, `created_by`, `created_at`) VALUES
(1, 'PN001', 'Vườn Hoa Đà Lạt', 5000000.00, 'completed', 'Nhập hoa tươi từ Đà Lạt', 1, '2025-07-07 06:54:18'),
(2, 'PN002', 'Hoa Tươi Sài Gòn', 3500000.00, 'completed', 'Nhập hoa địa phương', 2, '2025-07-07 06:54:18'),
(3, 'PN003', 'Vườn Hoa Mỹ Tho', 2800000.00, 'pending', 'Đang chờ giao hàng', 1, '2025-07-07 06:54:18');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `import_order_details`
--

CREATE TABLE `import_order_details` (
  `id` int(11) NOT NULL,
  `import_order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `import_order_details`
--

INSERT INTO `import_order_details` (`id`, `import_order_id`, `product_id`, `quantity`, `unit_price`, `total_price`) VALUES
(1, 1, 1, 50, 80000.00, 4000000.00),
(2, 1, 2, 30, 85000.00, 2550000.00),
(3, 1, 3, 25, 90000.00, 2250000.00),
(4, 2, 17, 40, 85000.00, 3400000.00),
(5, 2, 18, 35, 90000.00, 3150000.00),
(6, 2, 19, 30, 95000.00, 2850000.00),
(7, 3, 25, 45, 95000.00, 4275000.00),
(8, 3, 26, 40, 80000.00, 3200000.00);

-- --------------------------------------------------------

--
-- Cấu trúc đóng vai cho view `low_stock_alert`
-- (See below for the actual view)
--
CREATE TABLE `low_stock_alert` (
`id` int(11)
,`name` varchar(100)
,`stock_quantity` int(11)
,`min_stock` int(11)
,`difference` bigint(12)
);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `total` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) DEFAULT NULL,
  `status` enum('Chờ duyệt','Đang giao','Đã giao','Đã hủy') DEFAULT 'Chờ duyệt',
  `notes` text DEFAULT NULL,
  `payment_method` varchar(20) DEFAULT 'cod',
  `payment_status` enum('pending','paid','failed') DEFAULT 'pending',
  `vnpay_txn` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `fullname`, `phone`, `address`, `total`, `created_at`, `user_id`, `status`, `notes`, `payment_method`, `payment_status`, `vnpay_txn`) VALUES
(1, 'Nguyễn Thị Lan', '0901234567', '123 Đường Lê Lợi, Quận 1, TP.HCM', 340000, '2024-01-15 03:30:00', 3, 'Đã giao', NULL, 'cod', 'pending', NULL),
(2, 'Trần Văn Minh', '0912345678', '456 Đường Nguyễn Huệ, Quận 3, TP.HCM', 190000, '2024-01-16 07:20:00', 4, 'Đang giao', NULL, 'cod', 'pending', NULL),
(3, 'Lê Thị Hoa', '0923456789', '789 Đường Pasteur, Quận 1, TP.HCM', 500000, '2024-01-17 02:15:00', NULL, 'Chờ duyệt', NULL, 'cod', 'pending', NULL),
(4, 'Phạm Văn Đức', '0934567890', '321 Đường Hai Bà Trưng, Quận 1, TP.HCM', 320000, '2024-01-18 09:45:00', 3, 'Đã giao', NULL, 'cod', 'pending', NULL),
(5, 'Vũ Thị Mai', '0945678901', '654 Đường Cách Mạng Tháng 8, Quận 10, TP.HCM', 180000, '2024-01-19 04:30:00', 4, 'Đã hủy', NULL, 'cod', 'pending', NULL),
(8, 'Thanh Hân', '0991234567', '132 Nguyễn Văn Đậu, Bình Thạnh', 310000, '2025-07-09 03:10:36', 9, 'Đã giao', NULL, 'cod', 'pending', NULL),
(16, 'Nguyễn Văn An', '0991234567', '223 Nguyên Kiệm, Bình Thạnh', 150000, '2025-07-10 05:59:10', NULL, 'Chờ duyệt', NULL, 'cod', 'pending', NULL),
(17, 'Nguyễn Văn An', '0991234567', '223 Nguyên Kiệm, Bình Thạnh', 150000, '2025-07-10 05:59:48', NULL, 'Chờ duyệt', NULL, 'cod', 'pending', NULL),
(18, 'Nguyễn Văn An', '0991234567', '223 Nguyên Kiệm, Bình Thạnh', 160000, '2025-07-10 06:05:59', NULL, 'Chờ duyệt', NULL, 'cod', 'pending', NULL),
(19, 'Nguyễn Văn An', '0991234567', '223 Nguyên Kiệm, Bình Thạnh', 310000, '2025-07-10 06:06:35', 11, 'Đã giao', NULL, 'cod', 'pending', NULL),
(20, 'Hân Phan Thị Thanh', '0991234567', '123 Nguyễn Văn Đậu, Bình Thạnh', 150000, '2026-04-11 03:20:51', NULL, 'Chờ duyệt', NULL, 'cod', 'pending', NULL),
(21, 'Hân Phan Thị Thanh', '0991234567', '11', 160000, '2026-04-11 03:21:42', NULL, 'Chờ duyệt', NULL, 'cod', 'pending', NULL),
(22, 'Hân Phan Thị Thanh', '0991234567', '123', 310000, '2026-04-12 05:11:01', NULL, 'Đã hủy', NULL, 'vnpay', 'failed', NULL),
(23, 'Nguyên Văn An', '0991234567', '123 Hoàng Hoa Thám, Bình Thạnh', 380000, '2026-04-12 05:12:46', 11, 'Đã giao', NULL, 'vnpay', 'failed', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_details`
--

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `product_id`, `quantity`, `price`, `subtotal`) VALUES
(1, 1, 1, 1, 150000, 150000),
(2, 1, 2, 1, 160000, 160000),
(3, 1, 3, 1, 170000, 170000),
(4, 2, 5, 1, 190000, 190000),
(5, 3, 17, 1, 160000, 160000),
(6, 3, 18, 1, 170000, 170000),
(7, 3, 19, 1, 180000, 180000),
(8, 4, 25, 1, 190000, 190000),
(9, 4, 26, 1, 150000, 150000),
(10, 5, 4, 1, 180000, 180000),
(13, 8, 1, 1, 150000, 150000),
(14, 8, 2, 1, 160000, 160000),
(24, 16, 1, 1, 150000, 150000),
(25, 17, 1, 1, 150000, 150000),
(26, 18, 2, 1, 160000, 160000),
(27, 19, 1, 1, 150000, 150000),
(28, 19, 2, 1, 160000, 160000),
(29, 20, 1, 1, 150000, 150000),
(30, 21, 2, 1, 160000, 160000),
(31, 22, 1, 1, 150000, 150000),
(32, 22, 2, 1, 160000, 160000),
(33, 23, 10, 1, 190000, 190000),
(34, 23, 15, 1, 190000, 190000);

--
-- Bẫy `order_details`
--
DELIMITER $$
CREATE TRIGGER `restore_stock_after_cancel` AFTER DELETE ON `order_details` FOR EACH ROW BEGIN
    UPDATE products 
    SET stock_quantity = stock_quantity + OLD.quantity 
    WHERE id = OLD.product_id;
    
    INSERT INTO stock_movements (product_id, movement_type, quantity, note, created_at)
    VALUES (OLD.product_id, 'import', OLD.quantity, CONCAT('Hoàn trả từ đơn hàng #', OLD.order_id), NOW());
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `update_stock_after_order` AFTER INSERT ON `order_details` FOR EACH ROW BEGIN
    UPDATE products 
    SET stock_quantity = stock_quantity - NEW.quantity 
    WHERE id = NEW.product_id;
    
    INSERT INTO stock_movements (product_id, movement_type, quantity, note, created_at)
    VALUES (NEW.product_id, 'export', -NEW.quantity, CONCAT('Bán cho đơn hàng #', NEW.order_id), NOW());
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Cấu trúc đóng vai cho view `order_statistics`
-- (See below for the actual view)
--
CREATE TABLE `order_statistics` (
`order_date` date
,`total_orders` bigint(21)
,`total_revenue` decimal(32,0)
,`avg_order_value` decimal(14,4)
,`status` enum('Chờ duyệt','Đang giao','Đã giao','Đã hủy')
);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int(11) NOT NULL,
  `image` varchar(100) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `stock_quantity` int(11) DEFAULT 0,
  `min_stock` int(11) DEFAULT 5,
  `status` enum('active','inactive') DEFAULT 'active',
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image`, `category_id`, `stock_quantity`, `min_stock`, `status`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Bó Hoa Hạ An', 150000, 'sp1.jpg', 1, 4, 5, 'active', 'Bó hoa tươi mát với sắc màu dịu dàng', '2025-07-07 06:54:18', '2026-04-12 05:11:02'),
(2, 'Bó Hoa An Nhiên', 160000, 'sp2.jpg', 1, 7, 5, 'active', 'Bó hoa thanh thoát, tỏa hương thơm nhẹ', '2025-07-07 06:54:18', '2026-04-12 05:11:02'),
(3, 'Bó Hoa Nắng Nhẹ', 170000, 'sp3.jpg', 1, 13, 5, 'active', 'Bó hoa màu vàng rực rỡ như nắng mai', '2025-07-07 06:54:18', '2025-07-10 10:30:12'),
(4, 'Bó Hoa Mộng Mơ', 180000, 'sp4.jpg', 1, 15, 5, 'active', 'Bó hoa tím mộng mơ, đầy lãng mạn', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(5, 'Bó Hoa Mùa Hạ', 190000, 'sp5.jpg', 1, 18, 5, 'active', 'Bó hoa nhẹ nhàng với sắc hồng pastel', '2025-07-07 06:54:18', '2026-04-04 04:22:30'),
(6, 'Bó Hoa Tím Thơ', 150000, 'sp6.jpg', 1, 22, 5, 'active', 'Bó hoa tím đậm, toát lên vẻ quý phái', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(7, 'Bó Hoa Tháng Năm', 160000, 'sp7.jpg', 1, 28, 5, 'active', 'Bó hoa tươi mới như tháng năm rực rỡ', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(8, 'Bó Hoa Gió Hạ', 170000, 'sp8.jpg', 1, 16, 5, 'active', 'Bó hoa với thiết kế độc đáo, lạ mắt', '2025-07-07 06:54:18', '2026-04-04 04:18:28'),
(9, 'Giỏ Hoa Mùa Xuân', 185000, 'sp9.jpg', 2, 12, 5, 'active', 'Giỏ hoa đầy màu sắc của mùa xuân', '2025-07-07 06:54:18', '2026-04-04 09:12:03'),
(10, 'Giỏ Hoa Sáng Mai', 190000, 'sp10.jpg', 2, 13, 5, 'active', 'Giỏ hoa tươi sáng như buổi sáng mai', '2025-07-07 06:54:18', '2026-04-12 05:12:46'),
(11, 'Giỏ Hoa Trầm Lặng', 150000, 'sp11.jpg', 2, 20, 5, 'active', 'Giỏ hoa với tone màu trầm, sang trọng', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(12, 'Giỏ Hoa Dịu Êm', 160000, 'sp12.jpg', 2, 18, 5, 'active', 'Giỏ hoa nhẹ nhàng, dịu êm', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(13, 'Giỏ Hoa Nồng Nàn', 170000, 'sp13.jpg', 2, 25, 5, 'active', 'Giỏ hoa với hương thơm nồng nàn', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(14, 'Giỏ Hoa Ban Sớm', 180000, 'sp14.jpg', 2, 16, 5, 'active', 'Giỏ hoa trắng tinh khôi như hoa ban', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(15, 'Giỏ Hoa An Nhiên', 190000, 'sp15.jpg', 2, 21, 5, 'active', 'Giỏ hoa với hương thơm nhẹ nhàng', '2025-07-07 06:54:18', '2026-04-12 05:12:46'),
(16, 'Giỏ Hoa Thanh Thoát', 150000, 'sp16.jpg', 2, 19, 5, 'active', 'Giỏ hoa thiết kế thanh thoát, tinh tế', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(17, 'Hoa Đại Cát', 160000, 'sp17.jpg', 3, 30, 5, 'active', 'Hoa khai trương mang ý nghĩa đại cát', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(18, 'Hoa Vạn Lộc', 170000, 'sp18.jpg', 3, 25, 5, 'active', 'Hoa chúc mừng vạn sự như ý, phát lộc', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(19, 'Hoa Phát Đạt', 180000, 'sp19.jpg', 3, 20, 5, 'active', 'Hoa khai trương chúc kinh doanh phát đạt', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(20, 'Hoa Vinh Hoa', 190000, 'sp20.jpg', 3, 15, 5, 'active', 'Hoa chúc mừng vinh hoa phú quý', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(21, 'Hoa Khai Lộc', 150000, 'sp21.jpg', 3, 28, 5, 'active', 'Hoa khai trương mở ra vận may mới', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(22, 'Hoa Hồng Phát', 160000, 'sp22.jpg', 3, 24, 5, 'active', 'Hoa chúc mừng hồng phát, thịnh vượng', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(23, 'Hoa Cát Tường', 170000, 'sp23.jpg', 3, 18, 5, 'active', 'Hoa mang lại điềm lành, cát tường', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(24, 'Hoa Tài Lộc', 180000, 'sp24.jpg', 3, 22, 5, 'active', 'Hoa chúc mừng tài lộc dồi dào', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(25, 'Hoa Tuổi Mới', 190000, 'sp25.jpg', 4, 20, 5, 'active', 'Hoa sinh nhật chúc tuổi mới tràn đầy năng lượng', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(26, 'Hoa Dịu Ngọt', 150000, 'sp26.jpg', 4, 26, 5, 'active', 'Hoa sinh nhật ngọt ngào, dịu dàng', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(27, 'Hoa Tháng Tư', 160000, 'sp27.jpg', 4, 17, 5, 'active', 'Hoa sinh nhật tươi mới như tháng tư', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(28, 'Hoa Nhớ Thương', 170000, 'sp28.jpg', 4, 21, 5, 'active', 'Hoa sinh nhật gửi gắm tình cảm', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(29, 'Hoa Nhẹ Nhàng', 180000, 'sp29.jpg', 4, 15, 5, 'active', 'Hoa sinh nhật nhẹ nhàng, tinh tế', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(30, 'Hoa Hồng Nhỏ', 190000, 'sp30.jpg', 4, 23, 5, 'active', 'Hoa sinh nhật với những bông hồng nhỏ xinh', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(31, 'Hoa Yêu Dấu', 150000, 'sp31.jpg', 4, 19, 5, 'active', 'Hoa sinh nhật dành cho người yêu dấu', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(32, 'Hoa Lời Chúc', 160000, 'sp32.jpg', 4, 27, 5, 'active', 'Hoa sinh nhật cùng lời chúc tốt đẹp', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(33, 'Hoa Tự Hào', 170000, 'sp33.jpg', 5, 18, 5, 'active', 'Hoa tốt nghiệp thể hiện niềm tự hào', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(34, 'Hoa Ước Mơ', 180000, 'sp34.jpg', 5, 16, 5, 'active', 'Hoa tốt nghiệp mở ra ước mơ tương lai', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(35, 'Hoa Gửi Bạn', 190000, 'sp35.jpg', 5, 24, 5, 'active', 'Hoa tốt nghiệp gửi đến bạn bè thân yêu', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(36, 'Hoa Tạm Biệt', 150000, 'sp36.jpg', 5, 20, 5, 'active', 'Hoa tốt nghiệp tạm biệt tuổi học trò', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(37, 'Hoa Thành Công', 160000, 'sp37.jpg', 5, 22, 5, 'active', 'Hoa chúc mừng thành công rực rỡ', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(38, 'Hoa Kỷ Niệm', 170000, 'sp38.jpg', 5, 14, 5, 'active', 'Hoa lưu giữ kỷ niệm đẹp', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(39, 'Hoa Thanh Xuân', 180000, 'sp39.jpg', 5, 25, 5, 'active', 'Hoa tốt nghiệp rạng rỡ tuổi thanh xuân', '2025-07-07 06:54:18', '2026-04-04 04:18:46'),
(40, 'Hoa Khởi Đầu', 190000, 'sp40.jpg', 5, 17, 5, 'active', 'Hoa tốt nghiệp khởi đầu hành trình mới', '2025-07-07 06:54:18', '2025-07-07 06:54:18'),
(41, 'Bó Hoa Bình Yên', 170000, 'sp41.jpg', 1, 30, 5, 'active', '', '2025-07-09 20:05:32', '2026-04-04 04:21:12');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `order_id` int(11) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `product_id`, `order_id`, `rating`, `comment`, `created_at`) VALUES
(1, 11, 1, 19, 5, 'Hoa đẹp, giao hàng nhanh', '2026-04-12 10:04:59'),
(2, 11, 2, 19, 5, 'Hoa xinh lắm, bạn mình rất thích', '2026-04-12 10:05:45'),
(3, 11, 10, 23, 5, '', '2026-04-12 10:09:08');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `stock_movements`
--

CREATE TABLE `stock_movements` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `movement_type` enum('import','export','adjustment') NOT NULL,
  `quantity` int(11) NOT NULL,
  `note` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `stock_movements`
--

INSERT INTO `stock_movements` (`id`, `product_id`, `movement_type`, `quantity`, `note`, `created_by`, `created_at`) VALUES
(1, 1, 'export', -1, 'Bán cho đơn hàng #1', 1, '2024-01-15 03:35:00'),
(2, 2, 'export', -1, 'Bán cho đơn hàng #1', 1, '2024-01-15 03:35:00'),
(3, 3, 'export', -1, 'Bán cho đơn hàng #1', 1, '2024-01-15 03:35:00'),
(4, 5, 'export', -1, 'Bán cho đơn hàng #2', 1, '2024-01-16 07:25:00'),
(5, 17, 'export', -1, 'Bán cho đơn hàng #3', 1, '2024-01-17 02:20:00'),
(6, 18, 'export', -1, 'Bán cho đơn hàng #3', 1, '2024-01-17 02:20:00'),
(7, 19, 'export', -1, 'Bán cho đơn hàng #3', 1, '2024-01-17 02:20:00'),
(8, 25, 'export', -1, 'Bán cho đơn hàng #4', 1, '2024-01-18 09:50:00'),
(9, 26, 'export', -1, 'Bán cho đơn hàng #4', 1, '2024-01-18 09:50:00'),
(10, 4, 'export', -1, 'Bán cho đơn hàng #5 (đã hủy)', 1, '2024-01-19 04:35:00'),
(11, 1, 'export', -2, 'Bán cho đơn hàng #6', NULL, '2025-07-09 03:10:21'),
(12, 3, 'export', -2, 'Bán cho đơn hàng #7', NULL, '2025-07-09 03:11:32'),
(13, 1, 'export', -1, 'Bán cho đơn hàng #8', NULL, '2025-07-09 08:10:36'),
(14, 2, 'export', -1, 'Bán cho đơn hàng #8', NULL, '2025-07-09 08:10:36'),
(15, 3, 'export', -1, 'Bán cho đơn hàng #9', NULL, '2025-07-09 08:10:59'),
(16, 3, 'import', 1, 'Hoàn trả từ đơn hàng #9', NULL, '2025-07-09 08:14:31'),
(17, 2, 'export', -2, 'Bán cho đơn hàng #10', NULL, '2025-07-10 10:28:00'),
(18, 1, 'export', -1, 'Bán cho đơn hàng #11', NULL, '2025-07-10 10:30:12'),
(19, 3, 'export', -1, 'Bán cho đơn hàng #11', NULL, '2025-07-10 10:30:12'),
(20, 2, 'export', -1, 'Bán cho đơn hàng #12', NULL, '2025-07-10 10:41:04'),
(21, 2, 'export', -2, 'Bán cho đơn hàng #13', NULL, '2025-07-10 10:49:36'),
(22, 1, 'export', -1, 'Bán cho đơn hàng #14', NULL, '2025-07-10 10:50:35'),
(23, 2, 'export', -1, 'Bán cho đơn hàng #14', NULL, '2025-07-10 10:50:35'),
(24, 2, 'export', -1, 'Bán cho đơn hàng #15', NULL, '2025-07-10 10:52:52'),
(25, 1, 'export', -1, 'Bán cho đơn hàng #16', NULL, '2025-07-10 10:59:10'),
(26, 1, 'export', -1, 'Bán cho đơn hàng #17', NULL, '2025-07-10 10:59:48'),
(27, 2, 'export', -1, 'Bán cho đơn hàng #18', NULL, '2025-07-10 11:05:59'),
(28, 1, 'export', -1, 'Bán cho đơn hàng #19', NULL, '2025-07-10 11:06:35'),
(29, 2, 'export', -1, 'Bán cho đơn hàng #19', NULL, '2025-07-10 11:06:35'),
(30, 1, 'export', -1, 'Bán cho đơn hàng #20', NULL, '2026-04-11 08:20:51'),
(31, 2, 'export', -1, 'Bán cho đơn hàng #21', NULL, '2026-04-11 08:21:42'),
(32, 1, 'export', -1, 'Bán cho đơn hàng #22', NULL, '2026-04-12 05:11:02'),
(33, 2, 'export', -1, 'Bán cho đơn hàng #22', NULL, '2026-04-12 05:11:02'),
(34, 10, 'export', -1, 'Bán cho đơn hàng #23', NULL, '2026-04-12 05:12:46'),
(35, 15, 'export', -1, 'Bán cho đơn hàng #23', NULL, '2026-04-12 05:12:46');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `fullname`, `username`, `email`, `password`, `role`, `status`, `created_at`) VALUES
(1, 'Quản trị viên', 'admin', 'admin@daisyflower.com', 'admin123', 'admin', 'active', '2025-07-07 06:54:18'),
(2, 'Admin Demo', 'admin1', 'admin1@demo.com', '123456', 'admin', 'active', '2025-07-07 06:54:18'),
(3, 'Nguyễn Văn An', 'user1', 'user1@demo.com', '123456', 'user', 'active', '2025-07-07 06:54:18'),
(4, 'Trần Thị Bình', 'user2', 'user2@demo.com', '123456', 'user', 'active', '2025-07-07 06:54:18'),
(8, 'anh sang', 'anhsang123', 'as@gmail.com', '$2y$10$lA2acDTe45XyIwPiKmNahuJJGn7YXrfwRdauV/t8lfSaV3deXYz92', 'user', 'active', '2025-07-09 03:14:30'),
(9, 'Thanh Hân', 'han11', 'han@gmail.com', '$2y$10$utiPzgVBGpzO1V31Azp.RugOo04E6uR8jW7hc/j3rvkQ7xhQsWo..', 'user', 'active', '2025-07-09 03:30:51'),
(11, 'Nguyễn Văn An', 'an123', 'an@gmail.com', '$2y$10$72xAtxJmd/ffFkQQmIioVeLLPlCJMowfY2TSWq.61x.MChSGvLtnm', 'user', 'active', '2025-07-10 11:06:14');

-- --------------------------------------------------------

--
-- Cấu trúc cho view `best_selling_products`
--
DROP TABLE IF EXISTS `best_selling_products`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `best_selling_products`  AS SELECT `p`.`id` AS `id`, `p`.`name` AS `name`, `p`.`price` AS `price`, sum(`od`.`quantity`) AS `total_sold`, sum(`od`.`subtotal`) AS `total_revenue` FROM ((`products` `p` join `order_details` `od` on(`p`.`id` = `od`.`product_id`)) join `orders` `o` on(`od`.`order_id` = `o`.`id`)) WHERE `o`.`status` <> 'Đã hủy' GROUP BY `p`.`id`, `p`.`name`, `p`.`price` ORDER BY sum(`od`.`quantity`) DESC ;

-- --------------------------------------------------------

--
-- Cấu trúc cho view `low_stock_alert`
--
DROP TABLE IF EXISTS `low_stock_alert`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `low_stock_alert`  AS SELECT `products`.`id` AS `id`, `products`.`name` AS `name`, `products`.`stock_quantity` AS `stock_quantity`, `products`.`min_stock` AS `min_stock`, `products`.`stock_quantity`- `products`.`min_stock` AS `difference` FROM `products` WHERE `products`.`stock_quantity` <= `products`.`min_stock` AND `products`.`status` = 'active' ;

-- --------------------------------------------------------

--
-- Cấu trúc cho view `order_statistics`
--
DROP TABLE IF EXISTS `order_statistics`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `order_statistics`  AS SELECT cast(`orders`.`created_at` as date) AS `order_date`, count(0) AS `total_orders`, sum(`orders`.`total`) AS `total_revenue`, avg(`orders`.`total`) AS `avg_order_value`, `orders`.`status` AS `status` FROM `orders` GROUP BY cast(`orders`.`created_at` as date), `orders`.`status` ;

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `imports`
--
ALTER TABLE `imports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Chỉ mục cho bảng `import_details`
--
ALTER TABLE `import_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `import_id` (`import_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Chỉ mục cho bảng `import_orders`
--
ALTER TABLE `import_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `import_code` (`import_code`),
  ADD KEY `created_by` (`created_by`);

--
-- Chỉ mục cho bảng `import_order_details`
--
ALTER TABLE `import_order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `import_order_id` (`import_order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_orders_status` (`status`),
  ADD KEY `idx_orders_date` (`created_at`),
  ADD KEY `idx_orders_user` (`user_id`);

--
-- Chỉ mục cho bảng `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order_details_order` (`order_id`),
  ADD KEY `idx_order_details_product` (`product_id`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_products_category` (`category_id`),
  ADD KEY `idx_products_status` (`status`);

--
-- Chỉ mục cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_stock_movements_product` (`product_id`),
  ADD KEY `idx_stock_movements_date` (`created_at`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `imports`
--
ALTER TABLE `imports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `import_details`
--
ALTER TABLE `import_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT cho bảng `import_orders`
--
ALTER TABLE `import_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `import_order_details`
--
ALTER TABLE `import_order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT cho bảng `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT cho bảng `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `imports`
--
ALTER TABLE `imports`
  ADD CONSTRAINT `imports_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `import_details`
--
ALTER TABLE `import_details`
  ADD CONSTRAINT `import_details_ibfk_1` FOREIGN KEY (`import_id`) REFERENCES `imports` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `import_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `import_orders`
--
ALTER TABLE `import_orders`
  ADD CONSTRAINT `import_orders_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `import_order_details`
--
ALTER TABLE `import_order_details`
  ADD CONSTRAINT `import_order_details_ibfk_1` FOREIGN KEY (`import_order_id`) REFERENCES `import_orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `import_order_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD CONSTRAINT `stock_movements_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stock_movements_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
