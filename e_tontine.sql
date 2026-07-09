-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 24 juin 2026 à 01:41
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
-- Base de données : `e_tontine`
--

-- --------------------------------------------------------

--
-- Structure de la table `tirages`
--

CREATE TABLE `tirages` (
  `id` int(11) NOT NULL,
  `tontine_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `date_tirage` datetime NOT NULL,
  `montant_gagne` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `tontines`
--

CREATE TABLE `tontines` (
  `id` int(11) NOT NULL,
  `titre` varchar(100) NOT NULL,
  `montant_cotisation` decimal(10,2) NOT NULL,
  `frequence` enum('journalier','hebdomadaire','mensuel') NOT NULL,
  `date_debut` date NOT NULL,
  `statut` enum('actif','termine') DEFAULT 'actif',
  `created_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `tontines`
--

INSERT INTO `tontines` (`id`, `titre`, `montant_cotisation`, `frequence`, `date_debut`, `statut`, `created_by`) VALUES
(8, 'Tontine Test Alpha', 50000.00, 'mensuel', '2026-06-16', 'actif', 3);

-- --------------------------------------------------------

--
-- Structure de la table `tontine_beneficiaires`
--

CREATE TABLE `tontine_beneficiaires` (
  `id` int(11) NOT NULL,
  `tontine_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `montant_cagnotte` decimal(15,2) NOT NULL,
  `date_attribution` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `tontine_beneficiaires`
--

INSERT INTO `tontine_beneficiaires` (`id`, `tontine_id`, `user_id`, `montant_cagnotte`, `date_attribution`) VALUES
(1, 8, 8, 150000.00, '2026-06-16 11:16:51'),
(2, 8, 9, 150000.00, '2026-06-16 11:18:18'),
(3, 8, 4, 150000.00, '2026-06-16 11:18:58');

-- --------------------------------------------------------

--
-- Structure de la table `tontine_membres`
--

CREATE TABLE `tontine_membres` (
  `id` int(11) NOT NULL,
  `tontine_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `ordre_tirage` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `tontine_membres`
--

INSERT INTO `tontine_membres` (`id`, `tontine_id`, `user_id`, `ordre_tirage`) VALUES
(8, 8, 4, NULL),
(9, 8, 8, NULL),
(10, 8, 9, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `tontine_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `montant` decimal(10,2) NOT NULL,
  `type_transaction` enum('cotisation','versement') NOT NULL,
  `date_transaction` timestamp NOT NULL DEFAULT current_timestamp(),
  `statut` enum('en_attente','valide','echec') DEFAULT 'valide'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `transactions`
--

INSERT INTO `transactions` (`id`, `tontine_id`, `user_id`, `montant`, `type_transaction`, `date_transaction`, `statut`) VALUES
(9, 8, 4, 50000.00, 'versement', '2026-06-16 08:45:53', 'valide'),
(10, 8, 4, 50000.00, 'versement', '2026-06-16 08:56:00', ''),
(11, 8, 9, 50000.00, 'versement', '2026-06-16 09:43:14', 'valide'),
(12, 8, 8, 50000.00, 'versement', '2026-06-16 09:43:43', 'valide');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','membre') DEFAULT 'membre',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `nom`, `email`, `telephone`, `password`, `role`, `created_at`) VALUES
(1, 'jean dupont', 'jean@example.com', '+221 785799078', '$2y$10$rxkeC5SA3ac.u7TlbblSoON/rMxxOE4uaqly.n74HIf9uyXSFx4zy', 'membre', '2026-06-13 19:24:01'),
(3, 'mouhamed cisse', 'mouhamed130@outlook.fr', '+221 762969327', '$2y$10$UFy6TpdLAk3G0ffKCMSPFudztzddK1klABnjiEcknIHhIJ0f5v3GC', 'admin', '2026-06-14 13:02:21'),
(4, 'moussa diop', 'moussa1@gmail.com', '+221 774896547', '$2y$10$H6WirGoQ7FbqFCnilC7z0uC5/GhvMWJYtd8/FCCDcNVRRPsuYk6O.', 'membre', '2026-06-14 13:05:03'),
(6, 'mariama diallo', 'mariama@test.com', '221 774856321', '$2y$10$GxcxnxKrtvez.kbt/0IEguLZTdP13kRvQ0NojONkGhy7QEzja..w6', 'membre', '2026-06-14 15:19:23'),
(7, 'idrissa sow', 'idrissa@test.com', '+221774796523', '$2y$10$m3.Xmd14YgLS8OkhEv1BmOYei5bRF5SvAHwnYKCUPW35Dw/PWlTby', 'membre', '2026-06-14 15:21:27'),
(8, 'fatou ndiaye', 'fatou@gmail.com', '+221 754178462', '$2y$10$p6MJwG2xyM8hIQQAt.a6ueA9w9FUE1nnU0juc6A.sbDGhhgWLkKdu', 'membre', '2026-06-16 09:41:11'),
(9, 'amadou mane', 'amadou@gmail.com', '+221 785454973', '$2y$10$yakigQP7C.1kz4DxJ5.s2eJwZpPOY17ELwhw3Y9jRp5wNSlN6JOE.', 'membre', '2026-06-16 09:42:13');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `tirages`
--
ALTER TABLE `tirages`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `tontines`
--
ALTER TABLE `tontines`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Index pour la table `tontine_beneficiaires`
--
ALTER TABLE `tontine_beneficiaires`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tontine_id` (`tontine_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `tontine_membres`
--
ALTER TABLE `tontine_membres`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tontine_id` (`tontine_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tontine_id` (`tontine_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `telephone` (`telephone`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `tirages`
--
ALTER TABLE `tirages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `tontines`
--
ALTER TABLE `tontines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `tontine_beneficiaires`
--
ALTER TABLE `tontine_beneficiaires`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `tontine_membres`
--
ALTER TABLE `tontine_membres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `tontines`
--
ALTER TABLE `tontines`
  ADD CONSTRAINT `tontines_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `tontine_beneficiaires`
--
ALTER TABLE `tontine_beneficiaires`
  ADD CONSTRAINT `tontine_beneficiaires_ibfk_1` FOREIGN KEY (`tontine_id`) REFERENCES `tontines` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tontine_beneficiaires_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `tontine_membres`
--
ALTER TABLE `tontine_membres`
  ADD CONSTRAINT `tontine_membres_ibfk_1` FOREIGN KEY (`tontine_id`) REFERENCES `tontines` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tontine_membres_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`tontine_id`) REFERENCES `tontines` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
