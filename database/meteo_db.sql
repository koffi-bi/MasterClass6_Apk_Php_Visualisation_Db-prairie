-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mer. 04 mars 2026 à 02:46
-- Version du serveur : 8.0.31
-- Version de PHP : 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `meteo_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `meteo`
--

DROP TABLE IF EXISTS `meteo`;
CREATE TABLE IF NOT EXISTS `meteo` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pays` varchar(100) NOT NULL,
  `ville` varchar(100) NOT NULL,
  `temperature` float NOT NULL,
  `condition_meteo` varchar(255) NOT NULL,
  `humidite` int NOT NULL,
  `vent` float NOT NULL,
  `date_enregistrement` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `meteo`
--

INSERT INTO `meteo` (`id`, `pays`, `ville`, `temperature`, `condition_meteo`, `humidite`, `vent`, `date_enregistrement`) VALUES
(1, 'BR', 'Rio de Janeiro', 24.98, 'partiellement nuageux', 83, 3.09, '2026-03-04 02:18:18'),
(2, 'BF', 'Bobo-Dioulasso', 26.25, 'poussière', 25, 1.03, '2026-03-04 02:20:27'),
(3, 'CI', 'Abidjan', 27.98, 'partiellement nuageux', 89, 4.12, '2026-03-04 02:23:43'),
(4, 'FR', 'Nancy', 5.54, 'ciel dégagé', 87, 1.54, '2026-03-04 02:37:22');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
