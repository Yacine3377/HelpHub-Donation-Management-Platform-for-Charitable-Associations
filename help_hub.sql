-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 16, 2025 at 05:36 PM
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
-- Database: `help_hub`
--

-- --------------------------------------------------------

--
-- Table structure for table `associations`
--

CREATE TABLE `associations` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `cin` varchar(8) NOT NULL,
  `email` varchar(100) NOT NULL,
  `pseudo` varchar(50) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `nom_association` varchar(100) NOT NULL,
  `adresse_association` text NOT NULL,
  `identifiant_fiscal` varchar(6) NOT NULL,
  `logo_path` varchar(255) DEFAULT NULL,
  `date_inscription` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `associations`
--

INSERT INTO `associations` (`id`, `nom`, `prenom`, `cin`, `email`, `pseudo`, `mot_de_passe`, `nom_association`, `adresse_association`, `identifiant_fiscal`, `logo_path`, `date_inscription`) VALUES
(7, 'salah', 'salah', '13037324', 'salah@gmail.com', 'saloha', '$2y$10$tFZvxHH4R/onbSv3lhTGTuvrEtys.Bdzf.FAcUVQPqHvVUUDBXHb2', 'salah ass', '12 horiya', '$KJL12', 'uploads/1746608564_istockphoto-1200668060-612x612.jpg', '2025-05-07 09:02:44');

-- --------------------------------------------------------

--
-- Table structure for table `donateurs`
--

CREATE TABLE `donateurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `cin` varchar(8) NOT NULL,
  `email` varchar(100) NOT NULL,
  `pseudo` varchar(50) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `date_inscription` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donateurs`
--

INSERT INTO `donateurs` (`id`, `nom`, `prenom`, `cin`, `email`, `pseudo`, `mot_de_passe`, `date_inscription`) VALUES
(7, 'ali', 'ali', '12057896', 'ali@gmail.com', 'aliDon', '12345678$', '2025-05-06 15:49:59');

-- --------------------------------------------------------

--
-- Table structure for table `dons`
--

CREATE TABLE `dons` (
  `id` int(11) NOT NULL,
  `donateur_id` int(11) NOT NULL,
  `projet_id` int(11) NOT NULL,
  `montant` decimal(10,2) NOT NULL,
  `date_don` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dons`
--

INSERT INTO `dons` (`id`, `donateur_id`, `projet_id`, `montant`, `date_don`) VALUES
(9, 7, 13, 1500.00, '2025-05-07 09:07:45'),
(10, 7, 12, 3000.00, '2025-05-07 09:09:08');

-- --------------------------------------------------------

--
-- Table structure for table `projets`
--

CREATE TABLE `projets` (
  `id` int(11) NOT NULL,
  `association_id` int(11) NOT NULL,
  `titre` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `montant_goal` decimal(10,2) NOT NULL,
  `montant_actuel` decimal(10,2) DEFAULT 0.00,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_limite` date NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `statut` enum('actif','complet','expire') DEFAULT 'actif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projets`
--

INSERT INTO `projets` (`id`, `association_id`, `titre`, `description`, `montant_goal`, `montant_actuel`, `date_creation`, `date_limite`, `image_path`, `statut`) VALUES
(12, 7, 'aide des aveugles', 'aide des aveugles de beja', 3000.00, 3000.00, '2025-05-07 09:04:32', '2025-06-07', 'uploads/681b22204d1d5_images.jpg', 'complet'),
(13, 7, 'aide des aveugles', 'aide des aveugles de nabel', 4000.00, 1500.00, '2025-05-07 09:06:10', '2025-06-07', 'uploads/681b22821a85e_istockphoto-1353803024-612x612.jpg', 'actif');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `associations`
--
ALTER TABLE `associations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cin` (`cin`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `pseudo` (`pseudo`),
  ADD UNIQUE KEY `identifiant_fiscal` (`identifiant_fiscal`);

--
-- Indexes for table `donateurs`
--
ALTER TABLE `donateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cin` (`cin`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `pseudo` (`pseudo`);

--
-- Indexes for table `dons`
--
ALTER TABLE `dons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `donateur_id` (`donateur_id`),
  ADD KEY `projet_id` (`projet_id`);

--
-- Indexes for table `projets`
--
ALTER TABLE `projets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `association_id` (`association_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `associations`
--
ALTER TABLE `associations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `donateurs`
--
ALTER TABLE `donateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `dons`
--
ALTER TABLE `dons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `projets`
--
ALTER TABLE `projets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `dons`
--
ALTER TABLE `dons`
  ADD CONSTRAINT `dons_ibfk_1` FOREIGN KEY (`donateur_id`) REFERENCES `donateurs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `dons_ibfk_2` FOREIGN KEY (`projet_id`) REFERENCES `projets` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `projets`
--
ALTER TABLE `projets`
  ADD CONSTRAINT `projets_ibfk_1` FOREIGN KEY (`association_id`) REFERENCES `associations` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
