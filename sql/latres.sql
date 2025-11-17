-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 17, 2025 at 07:28 AM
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
-- Database: `latres`
--

-- --------------------------------------------------------

--
-- Table structure for table `roti`
--

CREATE TABLE `roti` (
  `id_roti` int(11) NOT NULL,
  `nama_roti` varchar(100) NOT NULL,
  `jenis_roti` varchar(100) NOT NULL,
  `harga` int(11) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Tersedia',
  `gambar_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roti`
--

INSERT INTO `roti` (`id_roti`, `nama_roti`, `jenis_roti`, `harga`, `status`, `gambar_url`) VALUES
(13, 'Roti Tawar Sehat', 'Roti Manis', 10000, 'Habis', 'https://images.unsplash.com/photo-1549931319-a545dcf3bc73'),
(14, 'Croissant', 'Roti Manis', 15000, 'Tersedia', 'https://images.unsplash.com/photo-1599940778173-e276d4acb2bb?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8Y3JvaXNzYW50fGVufDB8fDB8fHww'),
(15, 'Roti Lapis', 'Roti Tawar', 20000, 'Tersedia', 'https://media.istockphoto.com/id/1491244721/photo/kaya-toast-butter-traditional-oriental-and-vintage-kopitiam-breakfast-style.webp?a=1&b=1&s=612x612&w=0&k=20&c=AJOizLkLPziBWDkOeC8Qkqkurt8D2M5xq2PjFxBqaD8='),
(16, 'Baguette', 'Roti Tawar', 50000, 'Tersedia', 'https://images.unsplash.com/photo-1732565432338-4f212dc67c54?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NDJ8fGJhZ3VldHRlfGVufDB8fDB8fHww'),
(17, 'Roti Pandan', 'Roti Manis', 10000, 'Habis', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `created_at`) VALUES
(1, '123', '$2y$10$3k7GWhYoQ6c9Vc1VFSg39ukGiMHhxEuFMZXaj4hIk7RWINekYPuGy', '2025-11-02 16:01:23'),
(7, 'ariel', '$2y$10$pAvlsJt3XNkLE2fEI96Lk.YCVRN3QVg15jsqR72.Z9wLHh7BOrWHC', '2025-11-17 13:21:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `roti`
--
ALTER TABLE `roti`
  ADD PRIMARY KEY (`id_roti`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `roti`
--
ALTER TABLE `roti`
  MODIFY `id_roti` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
