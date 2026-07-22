-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 18, 2026 at 03:00 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `handicraft_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender` varchar(255) NOT NULL,
  `receiver` varchar(255) NOT NULL,
  `message_text` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender`, `receiver`, `message_text`, `is_read`, `created_at`) VALUES
(1, 'manahil', 'admin', 'Parcel is Delievred.', 0, '2026-06-22 19:26:26'),
(2, 'ali', 'admin', '.....', 0, '2026-07-04 08:29:13'),
(3, 'ali', 'Manahil', 'details', 0, '2026-07-09 16:42:34'),
(4, 'ali', 'Manahil', 'details', 0, '2026-07-09 16:52:15'),
(5, 'Manahil', 'admin', '....', 0, '2026-07-14 13:35:03');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('ordered','To ship','delivered','cancelled') NOT NULL DEFAULT 'ordered',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `username`, `payment_method`, `total_amount`, `status`, `created_at`) VALUES
(1, 'manahil', 'cod', 11330.00, 'cancelled', '2026-06-20 16:50:50'),
(2, 'manahil', 'cod', 5830.00, 'cancelled', '2026-06-22 19:52:00'),
(3, 'manahil', 'cod', 15400.00, '', '2026-06-23 12:36:31'),
(4, 'ali', 'cod', 8600.00, 'ordered', '2026-07-04 08:27:35'),
(5, 'Manahil', '', 9830.00, '', '2026-07-04 13:29:32'),
(6, 'Manahil', 'cod', 11730.00, '', '2026-07-09 11:21:05'),
(7, 'Manahil', 'cod', 6530.00, 'ordered', '2026-07-14 13:28:00');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 11, 2, 5500.00),
(2, 2, 11, 1, 5500.00),
(3, 3, 9, 4, 3800.00),
(4, 4, 7, 2, 4200.00),
(5, 5, 10, 2, 4800.00),
(6, 6, 9, 3, 3800.00),
(7, 7, 12, 1, 6200.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `category` enum('Wall Decor','Lamps','Tableware','Resin Art') NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 15,
  `status` enum('Active','Scheduled','Draft') NOT NULL DEFAULT 'Active',
  `description` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `username` varchar(50) NOT NULL DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `price`, `stock`, `status`, `description`, `image`, `username`, `created_at`) VALUES
(1, 'A ginkgo leaf metal wall art', 'Wall Decor', 4500.00, 15, 'Active', 'This is a custom-made epoxy resin wall clock. It features a beautiful, glossy marbled background in shades of emerald green, deep brown, and gold, accented with embedded gold glitter streaks and metallic Roman numeral hour markers.This is a ginkgo leaf metal wall art installation designed for contemporary interiors. It features a dark, sculpted tree branch blooming with fan-shaped ginkgo leaves finished in alternating vibrant teal and shimmering gold tones. The entire botanical structure is beautifully framed by an elegant, multi-layered golden crescent hoop.', 'img1.jpeg', 'admin', '2026-06-15 19:14:14'),
(2, 'A hexagon wooden floating shelves', 'Wall Decor', 5200.00, 15, 'Active', 'This image showcases a set of interlocking hexagon wooden floating shelves, commonly referred to as honeycomb shelving. The rich, warm-toned wood frames are mounted to create a geometric grid on a white wall, serving as a creative vertical display for various potted indoor plants, trailing vines, and small succulents.', 'img2.jpg', 'admin', '2026-06-15 19:14:14'),
(3, 'A backlit tree-of-life metal wall sculpture', 'Wall Decor', 2800.00, 15, 'Active', 'This item is a backlit tree of life metal wall sculpture that doubles as an ambient light fixture. The central metallic tree trunk spreads out into an expansive canopy of vibrant magenta and purple leaves, highlighted from behind by a soft, warm LED glow. A delicate silhouette of a vintage bicycle sits gracefully at the base of the trunk.', 'img3.jpeg', 'admin', '2026-06-15 19:14:14'),
(4, 'A honeycomb mirror wall sticker set', 'Wall Decor', 3900.00, 15, 'Active', 'This features a modern honeycomb/hexagon mirror wall sticker set arranged above a sideboard. The individual geometric acrylic or glass tiles are placed close together to form a seamless, honeycomb-patterned reflective surface. The layout acts as an elegant accent piece, reflecting the surrounding room decor and nearby decorative vases.', 'img4.jpeg', 'admin', '2026-06-15 19:14:14'),
(5, 'A set of three metal cutout floral wall sconce', 'Wall Decor', 3200.00, 15, 'Active', 'This is a three-piece set of metal cutout floral wall sconces functioning as decorative candle holders. Each rectangular black iron frame features a delicate, hollowed-out tropical flower silhouette. Small built-in shelves hold warm white LED candles that cast a cozy, ambient glow against the wall.', 'img5.jpeg', 'admin', '2026-06-15 19:14:14'),
(6, 'A metal disc wall art ', 'Wall Decor', 2800.00, 15, 'Active', 'This showcases a large abstract metal disc wall art piece mounted above a tufted sofa. The focal point relies on a series of overlapping circular plates textured with fine sunburst radial lines, finished in a mix of turquoise, bright gold, and tarnished silver. The entire composition is anchored together by a background of looping golden wire hoops.', 'img6.avif', 'admin', '2026-06-15 19:14:14'),
(7, 'A round epoxy resin wall clock', 'Resin Art', 4200.00, 15, 'Active', 'This is a custom-made epoxy resin wall clock. It features a beautiful, glossy marbled background in shades of emerald green, deep brown, and gold, accented with embedded gold glitter streaks and metallic Roman numeral hour markers.', 'img1.png', 'admin', '2026-06-15 19:14:14'),
(8, 'A rectangular epoxy resin serving tray', 'Resin Art', 2500.00, 15, 'Active', 'This item is an epoxy resin serving tray. It showcases a striking, high-gloss geode or fluid art design utilizing a color palette of black, white, and grey cells mixed with rich metallic gold veins, completed with two sleek, gold-toned handles on either side.', 'img2.png', 'admin', '2026-06-15 19:14:14'),
(9, 'A decorative resin Nikah plaque', 'Resin Art', 3800.00, 15, 'Active', 'This item is an epoxy resin serving tray. It showcases a striking, high-gloss geode or fluid art design utilizing a color palette of black, white, and grey cells mixed with rich metallic gold veins, completed with two sleek, gold-toned handles on either side.', 'img3.png', 'admin', '2026-06-15 19:14:14'),
(10, 'A prayer set made of resin', 'Resin Art', 4800.00, 15, 'Active', 'This image displays an epoxy resin Islamic gift or prayer set. It includes a small round decorative tray or coaster with gold Islamic calligraphy, a matching rectangular resin bookmark with a gold tassel, a small circular resin pendant or charm, and a beaded Tasbih (prayer loop), all styled with embedded red petals and gold flakes.', 'img4.png', 'admin', '2026-06-15 19:14:14'),
(11, 'A resin bookmark', 'Resin Art', 5500.00, 15, 'Active', 'This shows a pair of elegant epoxy resin bookmarks. They are crafted inside slender gold metallic frames, filled with crystal-clear resin that encapsulates delicate, real dried pink flower petals, shimmering gold leaf foil pieces, and finished with matching gold tassels.', 'img5.png', 'admin', '2026-06-15 19:14:14'),
(12, 'A matching resin jewelry set ', 'Resin Art', 6200.00, 15, 'Active', 'This is a matching epoxy resin jewelry set held in a hand. The set includes two gold-chained necklaces (one with a round pendant, one with a butterfly shape), a matching ring, a delicate bracelet, and small stud earrings, all featuring a unified design of embedded deep red rose petals and gold foil flakes.', 'img6.png', 'admin', '2026-06-15 19:14:14'),
(13, 'table ware', 'Tableware', 24000.00, 15, 'Active', 'handmade table ware', 'table.jpeg', 'Manahil', '2026-07-04 15:28:02');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `first_name`, `last_name`, `email`, `password`, `phone`, `address`, `created_at`) VALUES
(0, 'manahil', 'Manahil', 'Ali', 'manahila964@gmail.com', '$2y$10$8s4hANRzq30IBH2fnFEJ6uDWsO.NO2QTeCaH4Ah2pXuCOIubD8WTC', '03331234567', 'anywhere street house number 0', '2026-06-19 16:55:18'),
(0, 'ali', 'Ali', 'Ahmed', 'ali@gmail.com', '$2y$10$b7WbeIE24YqeL6HckSVWG.TKF3fuHpfp40wVlTZU5itF5RkuRwy0.', '03000000000', 'anywhere street house number 1', '2026-07-04 08:26:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
