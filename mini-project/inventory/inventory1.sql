-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 14 أكتوبر 2025 الساعة 07:25
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `inventory1`
--

-- --------------------------------------------------------

--
-- بنية الجدول `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `quantity` int(11) DEFAULT 0,
  `unit` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `expiry` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `quantity`, `unit`, `price`, `expiry`) VALUES
(1, 'Rice', 'Grains', 50, 'kg', 1.50, '2025-12-31'),
(2, 'Sugar', 'Sweets', 30, 'kg', 0.90, '2025-10-15'),
(3, 'Milk', 'Drinks', 20, 'L', 0.75, '2025-09-30'),
(4, 'Vegetable Oil', 'Oils', 15, 'L', 2.50, '2026-01-10'),
(5, 'Bread', 'Bakery', 0, 'piece', 0.25, '2025-09-28'),
(6, 'Salt', 'Spices', 40, 'kg', 0.30, '2027-01-01'),
(7, 'Flour', 'Grains', 60, 'kg', 1.10, '2026-06-20'),
(8, 'Tea', 'Drinks', 25, 'box', 2.80, '2026-03-15'),
(9, 'Coffee', 'Drinks', 18, 'jar', 4.50, '2026-05-10'),
(10, 'Butter', 'Dairy', 10, 'pack', 1.80, '2025-12-01'),
(11, 'Cheese', 'Dairy', 12, 'block', 3.20, '2025-11-10'),
(12, 'Eggs', 'Dairy', 100, 'dozen', 2.00, '2025-10-30'),
(13, 'Orange Juice', 'Drinks', 25, 'L', 1.75, '2025-11-15'),
(14, 'Apple', 'Fruits', 45, 'kg', 2.20, '2025-10-25'),
(15, 'Banana', 'Fruits', 35, 'kg', 1.90, '2025-10-20'),
(16, 'Tomato', 'Vegetables', 50, 'kg', 1.10, '2025-10-18'),
(17, 'Onion', 'Vegetables', 40, 'kg', 0.95, '2025-12-31'),
(18, 'Potato', 'Vegetables', 60, 'kg', 0.85, '2026-01-15'),
(19, 'Chicken Breast', 'Meat', 24, 'kg', 4.00, '2025-11-05'),
(20, 'Beef Steak', 'Meat', 14, 'kg', 8.50, '2025-11-12'),
(21, 'Toothpaste', 'Personal Care', 40, 'piece', 1.25, '2028-02-01'),
(22, 'Shampoo', 'Personal Care', 30, 'bottle', 2.90, '2027-08-01'),
(23, 'Soap', 'Personal Care', 100, 'bar', 0.75, '2028-01-10'),
(24, 'Laundry Detergent', 'Household', 20, 'bag', 5.50, '2027-12-31'),
(25, 'Dishwashing Liquid', 'Household', 25, 'bottle', 2.60, '2027-10-15');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin', 'admin123', 'admin'),
(2, 'user1', 'user123', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
