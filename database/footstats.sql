-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `FOOTSTATS` (données de démonstration anonymisées)
--

CREATE DATABASE IF NOT EXISTS `FOOTSTATS` DEFAULT CHARACTER SET utf8mb4;
USE `FOOTSTATS`;

-- --------------------------------------------------------

--
-- Structure de la table `A_joue_match`
--

CREATE TABLE `A_joue_match` (
  `id_match` int(11) NOT NULL,
  `id_user` varchar(50) NOT NULL,
  `est_titulaire` tinyint(1) DEFAULT 0,
  `numero` int(11) DEFAULT NULL,
  `Remplacant` tinyint(1) NOT NULL DEFAULT 0,
  `Exclu` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `A_joue_match`
--

INSERT INTO `A_joue_match` (`id_match`, `id_user`, `est_titulaire`, `numero`, `Remplacant`, `Exclu`) VALUES
(27, 'admin', 1, 1, 0, 0),
(27, 'joueur07', 1, 2, 0, 0),
(27, 'joueur01', 1, 3, 0, 0),
(27, 'But', NULL, 0, 0, 0),
(27, 'joueur11', 1, 4, 1, 0),
(27, 'joueur13', 1, 5, 1, 0),
(27, 'joueur17', 1, 6, 0, 0),
(27, 'joueur18', 1, 7, 0, 0),
(27, 'joueur19', 1, 8, 0, 0),
(27, 'joueur22', 1, 9, 0, 1),
(27, 'joueur23', 1, 10, 0, 0),
(27, 'joueur02', 1, 11, 0, 0),
(27, 'joueur25', 0, 12, 0, 0),
(27, 'joueur26', 0, 13, 0, 0),
(28, 'admin', 1, 1, 0, 0),
(28, 'joueur07', 1, 2, 0, 0),
(28, 'joueur11', 1, 3, 0, 0),
(28, 'joueur13', 1, 4, 0, 0),
(28, 'joueur17', 1, 5, 0, 0),
(28, 'joueur18', 1, 6, 0, 0),
(28, 'joueur19', 1, 7, 0, 0),
(28, 'joueur22', 1, 8, 0, 0),
(28, 'joueur23', 1, 9, 0, 0),
(28, 'joueur02', 1, 11, 0, 0),
(28, 'joueur25', 1, 10, 0, 0),
(28, 'joueur26', 0, 12, 1, 0),
(30, 'admin', 1, 8, 0, 0),
(30, 'joueur07', 1, 3, 0, 0),
(30, 'joueur03', 0, 13, 0, 0),
(30, 'joueur11', 0, 12, 1, 0),
(30, 'joueur13', 1, 11, 0, 0),
(30, 'joueur17', 1, 7, 0, 1),
(30, 'joueur18', 1, 1, 0, 0),
(30, 'joueur19', 1, 4, 0, 0),
(30, 'joueur22', 1, 6, 0, 0),
(30, 'joueur23', 1, 5, 0, 0),
(30, 'joueur02', 1, 2, 0, 0),
(30, 'joueur25', 1, 10, 0, 0),
(30, 'joueur26', 1, 9, 1, 0);

-- --------------------------------------------------------

--
-- Structure de la table `Clubs`
--

CREATE TABLE `Clubs` (
  `id_club` int(11) NOT NULL,
  `nom_club` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Clubs`
--

INSERT INTO `Clubs` (`id_club`, `nom_club`) VALUES
(1, 'Vermelles'),
(2, 'Etaples'),
(3, 'Meurchin'),
(32, 'Lille'),
(36, 'Lens'),
(37, 'Le Touquet');

-- --------------------------------------------------------

--
-- Structure de la table `Equipes`
--

CREATE TABLE `Equipes` (
  `id_equipe` int(11) NOT NULL,
  `nom_equipe` varchar(50) NOT NULL,
  `id_coach` varchar(50) DEFAULT NULL,
  `id_club` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Equipes`
--

INSERT INTO `Equipes` (`id_equipe`, `nom_equipe`, `id_coach`, `id_club`) VALUES
(1, 'Senior', 'coach1', 1),
(2, 'U18', 'coach2', 2),
(3, 'Senior', 'coach3', 2),
(4, 'U17', 'coach4', 1),
(28, 'U18', NULL, 1),
(29, 'U20', NULL, 1),
(30, 'U6', NULL, 2),
(31, 'test', NULL, 32),
(32, 'U2', NULL, 1),
(38, 'Senior', NULL, 32),
(39, 'Senior', NULL, 36),
(40, 'Senior', NULL, 37);

-- --------------------------------------------------------

--
-- Structure de la table `Evenements`
--

CREATE TABLE `Evenements` (
  `id_action` int(11) NOT NULL,
  `id_match` int(11) NOT NULL,
  `id_user` varchar(50) NOT NULL,
  `code` varchar(20) DEFAULT NULL,
  `minute_action` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Evenements`
--

INSERT INTO `Evenements` (`id_action`, `id_match`, `id_user`, `code`, `minute_action`) VALUES
(154, 27, 'joueur02', 'BM', 5),
(155, 27, 'joueur01', 'F', 6),
(156, 27, 'joueur26', 'E', 10),
(157, 27, 'joueur13', 'S', 10),
(158, 27, 'joueur11', 'CSC', 15),
(159, 27, 'joueur25', 'E', 15),
(160, 27, 'joueur11', 'S', 15),
(161, 27, 'admin', 'PD', 25),
(162, 27, 'joueur02', 'BM', 25),
(163, 27, 'But', 'BE', 30),
(164, 27, 'joueur02', 'CJ', 45),
(165, 27, 'joueur22', 'CR', 60),
(166, 27, 'joueur22', 'S', 60),
(167, 28, 'joueur25', 'F', 1),
(168, 28, 'joueur11', 'F', 3),
(169, 28, 'joueur25', 'BM', 10),
(170, 28, 'joueur07', 'CSC', 20),
(171, 28, 'joueur02', 'F', 22),
(172, 28, 'joueur25', 'F', 30),
(173, 28, 'joueur25', 'CJ', 30),
(174, 28, 'admin', 'BM', 44),
(175, 28, 'joueur25', 'PD', 44),
(178, 30, 'joueur25', 'F', 3),
(179, 30, 'joueur13', 'BM', 10),
(180, 30, 'joueur25', 'PD', 10),
(181, 30, 'joueur26', 'F', 27),
(182, 30, 'joueur26', 'CJ', 27),
(183, 30, 'joueur03', 'E', 45),
(184, 30, 'joueur26', 'S', 45),
(185, 30, 'joueur25', 'CSC', 62),
(186, 30, 'joueur02', 'BM', 70),
(187, 30, 'admin', 'PD', 70),
(188, 30, 'joueur17', 'CR', 85),
(189, 30, 'joueur17', 'S', 85);

-- --------------------------------------------------------

--
-- Structure de la table `Matchs`
--

CREATE TABLE `Matchs` (
  `id_match` int(11) NOT NULL,
  `date_match` date NOT NULL,
  `id_equipe` int(11) NOT NULL,
  `match_en_cours` tinyint(1) DEFAULT 1,
  `id_adversaire` int(11) DEFAULT NULL,
  `terminé` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Matchs`
--

INSERT INTO `Matchs` (`id_match`, `date_match`, `id_equipe`, `match_en_cours`, `id_adversaire`, `terminé`) VALUES
(27, '2025-06-01', 2, 0, 28, 1),
(28, '2025-06-06', 2, 0, 38, 1),
(29, '2025-06-05', 2, 1, 39, 0),
(30, '2025-06-06', 2, 0, 40, 1);

-- --------------------------------------------------------

--
-- Structure de la table `Users`
--

CREATE TABLE `Users` (
  `id_utilisateur` varchar(50) NOT NULL,
  `mdp` varchar(255) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `annee` int(11) DEFAULT NULL,
  `poste` enum('Defenseur','Milieu','Attaquant','Gardien','Coach') DEFAULT NULL,
  `pied_fort` enum('Droit','Gauche','Ambidextre') DEFAULT NULL,
  `numero_joueur` int(11) DEFAULT NULL,
  `est_coach` tinyint(1) DEFAULT NULL,
  `id_club` int(11) DEFAULT NULL,
  `id_equipe` int(11) DEFAULT NULL,
  `est_admin` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Users`
--

INSERT INTO `Users` (`id_utilisateur`, `mdp`, `nom`, `prenom`, `annee`, `poste`, `pied_fort`, `numero_joueur`, `est_coach`, `id_club`, `id_equipe`, `est_admin`) VALUES
('admin', 'demo123', 'ADMIN', 'Demo', 2006, 'Milieu', 'Droit', 6, 0, 2, 2, 1),
('joueur07', 'demo123', 'JOUEUR07', 'Demo', NULL, NULL, NULL, NULL, 0, 2, 2, NULL),
('joueur08', 'demo123', 'JOUEUR08', 'Demo', NULL, NULL, NULL, NULL, 0, 1, 1, NULL),
('coach2', 'demo123', 'COACH2', 'Demo', NULL, 'Coach', NULL, NULL, 1, 1, 1, NULL),
('joueur09', 'demo123', 'JOUEUR09', 'Demo', NULL, NULL, NULL, NULL, 0, 1, NULL, NULL),
('joueur01', 'demo123', 'JOUEUR01', 'Demo', 2006, 'Milieu', 'Gauche', 8, 0, 2, 2, NULL),
('joueur10', 'demo123', 'JOUEUR10', 'Demo', 2004, NULL, NULL, NULL, 0, 1, 1, NULL),
('joueur03', 'demo123', 'JOUEUR03', 'Demo', 2004, 'Attaquant', 'Gauche', 11, 0, 2, 2, NULL),
('But', '111', 'ENCAISSE', 'BUT', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
('joueur11', 'demo123', 'JOUEUR11', 'Demo', NULL, NULL, NULL, NULL, 0, 2, 2, NULL),
('coach3', 'demo123', 'COACH3', 'Demo', NULL, 'Coach', NULL, NULL, 1, NULL, NULL, NULL),
('joueur12', 'demo123', 'JOUEUR12', 'Demo', NULL, NULL, NULL, NULL, 0, 1, 1, NULL),
('joueur13', 'demo123', 'JOUEUR13', 'Demo', NULL, NULL, NULL, NULL, 0, 2, 2, NULL),
('joueur14', 'demo123', 'JOUEUR14', 'Demo', NULL, NULL, NULL, NULL, 0, 1, 1, NULL),
('joueur15', 'demo123', 'JOUEUR15', 'Demo', NULL, NULL, NULL, NULL, 0, 1, 1, NULL),
('joueur06', 'demo123', 'JOUEUR06', 'Demo', 2005, 'Attaquant', 'Droit', 11, 0, 1, 1, 0),
('joueur16', 'demo123', 'JOUEUR16', 'Demo', 2006, NULL, NULL, NULL, 0, 1, 1, NULL),
('joueur04', 'demo123', 'JOUEUR04', 'Demo', 2005, 'Defenseur', 'Droit', 4, 0, 2, 2, NULL),
('joueur17', 'demo123', 'JOUEUR17', 'Demo', 2007, NULL, NULL, NULL, 0, 2, 2, NULL),
('joueur18', 'demo123', 'JOUEUR18', 'Demo', NULL, NULL, NULL, NULL, 0, 2, 2, NULL),
('joueur19', 'demo123', 'JOUEUR19', 'Demo', NULL, NULL, NULL, NULL, 0, 2, 2, NULL),
('joueur20', 'demo123', 'JOUEUR20', 'Demo', NULL, NULL, NULL, NULL, 0, 1, 1, NULL),
('joueur21', 'demo123', 'JOUEUR21', 'Demo', NULL, NULL, NULL, NULL, 0, 1, 1, NULL),
('joueur22', 'demo123', 'JOUEUR22', 'Demo', 2007, NULL, NULL, NULL, 0, 2, 2, NULL),
('joueur23', 'demo123', 'JOUEUR23', 'Demo', NULL, NULL, NULL, NULL, 0, 2, 2, NULL),
('joueur02', 'demo123', 'JOUEUR02', 'Demo', 2006, 'Defenseur', 'Gauche', 3, 0, 2, 2, NULL),
('joueur24', 'demo123', 'JOUEUR24', 'Demo', 2006, NULL, NULL, NULL, 0, 1, 1, NULL),
('coach1', 'demo123', 'COACH1', 'Demo', NULL, 'Coach', NULL, NULL, 1, 2, 2, NULL),
('joueur25', 'demo123', 'JOUEUR25', 'Demo', NULL, NULL, NULL, NULL, 0, 2, 2, NULL),
('joueur05', 'demo123', 'JOUEUR05', 'Demo', 2007, 'Gardien', 'Droit', 1, 0, 2, 2, NULL),
('coach4', 'demo123', 'COACH4', 'Demo', NULL, 'Coach', NULL, NULL, 1, NULL, NULL, NULL),
('joueur26', 'demo123', 'JOUEUR26', 'Demo', NULL, NULL, NULL, NULL, 0, 2, 2, NULL);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `A_joue_match`
--
ALTER TABLE `A_joue_match`
  ADD PRIMARY KEY (`id_match`,`id_user`),
  ADD KEY `id_user` (`id_user`);

--
-- Index pour la table `Clubs`
--
ALTER TABLE `Clubs`
  ADD PRIMARY KEY (`id_club`);

--
-- Index pour la table `Equipes`
--
ALTER TABLE `Equipes`
  ADD PRIMARY KEY (`id_equipe`),
  ADD KEY `fk_coach_id` (`id_coach`),
  ADD KEY `fk_id_club` (`id_club`);

--
-- Index pour la table `Evenements`
--
ALTER TABLE `Evenements`
  ADD PRIMARY KEY (`id_action`),
  ADD KEY `id_match` (`id_match`),
  ADD KEY `id_user` (`id_user`);

--
-- Index pour la table `Matchs`
--
ALTER TABLE `Matchs`
  ADD PRIMARY KEY (`id_match`),
  ADD KEY `id_equipe` (`id_equipe`),
  ADD KEY `fk_id_adversaire` (`id_adversaire`);

--
-- Index pour la table `Users`
--
ALTER TABLE `Users`
  ADD PRIMARY KEY (`id_utilisateur`),
  ADD KEY `fk_equipe_id` (`id_club`),
  ADD KEY `fk_id_club2` (`id_equipe`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `Clubs`
--
ALTER TABLE `Clubs`
  MODIFY `id_club` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT pour la table `Equipes`
--
ALTER TABLE `Equipes`
  MODIFY `id_equipe` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT pour la table `Evenements`
--
ALTER TABLE `Evenements`
  MODIFY `id_action` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=190;

--
-- AUTO_INCREMENT pour la table `Matchs`
--
ALTER TABLE `Matchs`
  MODIFY `id_match` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `A_joue_match`
--
ALTER TABLE `A_joue_match`
  ADD CONSTRAINT `A_joue_match_ibfk_1` FOREIGN KEY (`id_match`) REFERENCES `Matchs` (`id_match`),
  ADD CONSTRAINT `A_joue_match_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `Users` (`id_utilisateur`);

--
-- Contraintes pour la table `Equipes`
--
ALTER TABLE `Equipes`
  ADD CONSTRAINT `fk_coach_id` FOREIGN KEY (`id_coach`) REFERENCES `Users` (`id_utilisateur`),
  ADD CONSTRAINT `fk_id_club` FOREIGN KEY (`id_club`) REFERENCES `Clubs` (`id_club`);

--
-- Contraintes pour la table `Evenements`
--
ALTER TABLE `Evenements`
  ADD CONSTRAINT `Evenements_ibfk_1` FOREIGN KEY (`id_match`) REFERENCES `Matchs` (`id_match`),
  ADD CONSTRAINT `Evenements_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `Users` (`id_utilisateur`);

--
-- Contraintes pour la table `Matchs`
--
ALTER TABLE `Matchs`
  ADD CONSTRAINT `Matchs_ibfk_2` FOREIGN KEY (`id_equipe`) REFERENCES `Equipes` (`id_equipe`),
  ADD CONSTRAINT `fk_id_adversaire` FOREIGN KEY (`id_adversaire`) REFERENCES `Equipes` (`id_equipe`);

--
-- Contraintes pour la table `Users`
--
ALTER TABLE `Users`
  ADD CONSTRAINT `fk_equipe_id` FOREIGN KEY (`id_club`) REFERENCES `Clubs` (`id_club`),
  ADD CONSTRAINT `fk_id_club2` FOREIGN KEY (`id_equipe`) REFERENCES `Equipes` (`id_equipe`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
