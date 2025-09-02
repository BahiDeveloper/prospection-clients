-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 21 mars 2025 à 11:32
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `rapport_visite`
--

-- --------------------------------------------------------

--
-- Structure de la table `clients`
--

CREATE TABLE `clients` (
  `id` int(10) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `localisation` text NOT NULL,
  `en_chantier` tinyint(1) DEFAULT 0,
  `habitation` tinyint(1) DEFAULT 0,
  `autre_type` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `clients`
--

INSERT INTO `clients` (`id`, `nom`, `telephone`, `email`, `localisation`, `en_chantier`, `habitation`, `autre_type`, `created_at`, `updated_at`) VALUES
(1, 'DURAND JEAN', '01 23 45 67 89', 'jean.durand@example.com', 'Abidjan, Côte d&#039;Ivoire', 1, 1, NULL, '2025-03-07 14:18:48', '2025-03-07 16:14:22'),
(2, 'MARTIN MARIE', '09 87 65 43 21', 'marie.martin@example.com', 'Bouaké, Côte d\'Ivoire', 0, 1, NULL, '2025-03-07 14:18:48', NULL),
(3, 'KONAN PIERRE', '07 65 43 21 09', 'pierre.konan@example.com', 'Yamoussoukro, Côte d\'Ivoire', 1, 1, NULL, '2025-03-07 14:18:48', NULL),
(4, 'JEAN NOEL', '07 67 37 69 20', 'bahii02.example@gmail.com', 'T 170, Abobo, Abidjan, Côte d’Ivoire', 1, 1, NULL, '2025-03-09 18:34:10', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `ouvrages`
--

CREATE TABLE `ouvrages` (
  `id` int(10) UNSIGNED NOT NULL,
  `rapport_id` int(10) UNSIGNED NOT NULL,
  `type_ouvrage_id` int(10) UNSIGNED NOT NULL,
  `designation` text NOT NULL,
  `nombre` int(11) DEFAULT 1,
  `longueur` decimal(10,2) DEFAULT NULL,
  `largeur` decimal(10,2) DEFAULT NULL,
  `hauteur` decimal(10,2) DEFAULT NULL,
  `observation` text DEFAULT NULL,
  `croquis_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `ouvrages`
--

INSERT INTO `ouvrages` (`id`, `rapport_id`, `type_ouvrage_id`, `designation`, `nombre`, `longueur`, `largeur`, `hauteur`, `observation`, `croquis_path`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Portail d\'entrée principale', 1, 3.50, 1.80, 2.00, 'À installer sur piliers existants', NULL, '2025-03-07 14:18:48', NULL),
(2, 1, 2, 'Portillon d\'accès jardin', 1, 1.20, 0.90, 1.80, 'Même style que le portail principal', NULL, '2025-03-07 14:18:48', NULL),
(3, 2, 3, 'Pergola terrasse', 1, 5.00, 4.00, 2.50, 'Structure aluminium avec lames orientables', NULL, '2025-03-07 14:18:48', NULL),
(4, 3, 4, 'Garde-corps escalier', 1, 4.50, 0.10, 1.00, 'Modèle avec barreaux verticaux', NULL, '2025-03-07 14:18:48', NULL),
(5, 4, 6, 'lorem', 1, 56.00, 5.00, 56.00, 'lorem', NULL, '2025-03-07 15:10:49', NULL),
(6, 5, 4, 'lorem', 1, 2.00, 4.00, 5.00, 'loremsmmer', '/assets/uploads/croquis/croquis_6_1741363135.png', '2025-03-07 15:58:55', '2025-03-07 15:58:55'),
(7, 5, 5, 'lroemoi', 1, 5.00, 7.00, 5.00, 'lroem dfe', NULL, '2025-03-07 15:58:55', NULL),
(8, 6, 5, 'lorem', 1, 5.00, 56.00, 5.00, 'lorem', NULL, '2025-03-09 18:34:10', NULL),
(9, 7, 5, 'tgyuio', 1, 0.00, 0.00, 0.00, 'rfghj', NULL, '2025-03-18 13:31:06', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `photos`
--

CREATE TABLE `photos` (
  `id` int(10) UNSIGNED NOT NULL,
  `ouvrage_id` int(10) UNSIGNED NOT NULL,
  `chemin_fichier` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `photos`
--

INSERT INTO `photos` (`id`, `ouvrage_id`, `chemin_fichier`, `description`, `created_at`) VALUES
(1, 5, '/assets/uploads/photos/photo_5_1741360249_0.jpg', NULL, '2025-03-07 15:10:49'),
(2, 5, '/assets/uploads/photos/photo_5_1741360249_1.jpg', NULL, '2025-03-07 15:10:49'),
(3, 6, '/assets/uploads/photos/photo_6_1741363135_0.jpg', NULL, '2025-03-07 15:58:55'),
(4, 6, '/assets/uploads/photos/photo_6_1741363135_1.jpg', NULL, '2025-03-07 15:58:55'),
(5, 6, '/assets/uploads/photos/photo_6_1741363135_2.jpg', NULL, '2025-03-07 15:58:55'),
(6, 6, '/assets/uploads/photos/photo_6_1741363135_3.jpg', NULL, '2025-03-07 15:58:55');

-- --------------------------------------------------------

--
-- Structure de la table `rapports`
--

CREATE TABLE `rapports` (
  `id` int(10) UNSIGNED NOT NULL,
  `code_projet` varchar(20) NOT NULL,
  `client_id` int(10) UNSIGNED NOT NULL,
  `date_visite` date NOT NULL,
  `note_generale` text DEFAULT NULL,
  `pdf_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `rapports`
--

INSERT INTO `rapports` (`id`, `code_projet`, `client_id`, `date_visite`, `note_generale`, `pdf_path`, `created_at`, `updated_at`) VALUES
(1, '202501-1234', 1, '2025-01-15', NULL, NULL, '2025-03-07 14:18:48', NULL),
(2, '202501-5678', 2, '2025-01-20', NULL, NULL, '2025-03-07 14:18:48', NULL),
(3, '202501-9012', 3, '2025-01-25', NULL, NULL, '2025-03-07 14:18:48', NULL),
(4, '202503-5681', 1, '2025-03-07', '', NULL, '2025-03-07 15:10:49', NULL),
(5, '202503-7403', 3, '2025-03-07', '', NULL, '2025-03-07 15:58:55', NULL),
(6, '202503-4290', 4, '2025-03-09', '', NULL, '2025-03-09 18:34:10', NULL),
(7, '202503-9351', 1, '2025-03-18', 'dfghj', NULL, '2025-03-18 13:31:06', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `types_ouvrages`
--

CREATE TABLE `types_ouvrages` (
  `id` int(10) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `types_ouvrages`
--

INSERT INTO `types_ouvrages` (`id`, `nom`, `created_at`) VALUES
(1, 'Portail coulissant', '2025-03-07 14:18:48'),
(2, 'Portillon', '2025-03-07 14:18:48'),
(3, 'Pergola', '2025-03-07 14:18:48'),
(4, 'Garde-corps', '2025-03-07 14:18:48'),
(5, 'Clôture', '2025-03-07 14:18:48'),
(6, 'Autre', '2025-03-07 14:18:48');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `ouvrages`
--
ALTER TABLE `ouvrages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_ouvrages_rapport` (`rapport_id`),
  ADD KEY `fk_ouvrages_type` (`type_ouvrage_id`);

--
-- Index pour la table `photos`
--
ALTER TABLE `photos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_photos_ouvrage` (`ouvrage_id`);

--
-- Index pour la table `rapports`
--
ALTER TABLE `rapports`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rapports_code_projet_unique` (`code_projet`),
  ADD KEY `fk_rapports_client` (`client_id`);

--
-- Index pour la table `types_ouvrages`
--
ALTER TABLE `types_ouvrages`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `ouvrages`
--
ALTER TABLE `ouvrages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `photos`
--
ALTER TABLE `photos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `rapports`
--
ALTER TABLE `rapports`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `types_ouvrages`
--
ALTER TABLE `types_ouvrages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `ouvrages`
--
ALTER TABLE `ouvrages`
  ADD CONSTRAINT `fk_ouvrages_rapport` FOREIGN KEY (`rapport_id`) REFERENCES `rapports` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ouvrages_type` FOREIGN KEY (`type_ouvrage_id`) REFERENCES `types_ouvrages` (`id`);

--
-- Contraintes pour la table `photos`
--
ALTER TABLE `photos`
  ADD CONSTRAINT `fk_photos_ouvrage` FOREIGN KEY (`ouvrage_id`) REFERENCES `ouvrages` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `rapports`
--
ALTER TABLE `rapports`
  ADD CONSTRAINT `fk_rapports_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
