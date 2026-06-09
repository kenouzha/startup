-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : dim. 24 mai 2026 à 02:23
-- Version du serveur : 8.0.31
-- Version de PHP : 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `syanatech_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `abonnement`
--

DROP TABLE IF EXISTS `abonnement`;
CREATE TABLE IF NOT EXISTS `abonnement` (
  `id_abonnement` bigint NOT NULL AUTO_INCREMENT,
  `technicien_abonnement` bigint DEFAULT NULL,
  `reference_abonnement` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `montant_abonnement` bigint DEFAULT NULL,
  `date_debut_abonnement` date DEFAULT NULL,
  `duree_abonnement` tinyint DEFAULT NULL,
  `talent_ccp_abonnement` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mode_paiement_abonnement` tinyint DEFAULT NULL,
  `etat_abonnement` tinyint DEFAULT '0',
  PRIMARY KEY (`id_abonnement`),
  KEY `FK_technicien_ayant_des_abonnements` (`technicien_abonnement`)
) ENGINE=MyISAM AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `abonnement`
--

INSERT INTO `abonnement` (`id_abonnement`, `technicien_abonnement`, `reference_abonnement`, `montant_abonnement`, `date_debut_abonnement`, `duree_abonnement`, `talent_ccp_abonnement`, `mode_paiement_abonnement`, `etat_abonnement`) VALUES
(1, 1, 'ABO-001', 150000, '2025-01-01', 12, 'ccp_tech001.pdf', 4, 0),
(2, 2, 'ABO-002', 150000, '2025-01-15', 12, 'ccp_tech002.pdf', 4, 0),
(3, 3, 'ABO-003', 75000, '2025-02-01', 6, 'ccp_tech003.pdf', 4, 0),
(4, 4, 'ABO-004', 150000, '2025-01-10', 12, 'ccp_tech004.pdf', 3, 0),
(5, 5, 'ABO-005', 300000, '2024-12-01', 24, 'ccp_tech005.pdf', 4, 0),
(6, 6, 'ABO-006', 75000, '2025-02-15', 6, 'ccp_tech006.pdf', 4, 0),
(7, 7, 'ABO-007', 150000, '2025-01-20', 12, 'ccp_tech007.pdf', 1, 0),
(8, 8, 'ABO-008', 150000, '2025-01-05', 12, 'ccp_tech008.pdf', 4, 0),
(9, 9, 'ABO-009', 75000, '2025-03-01', 6, 'ccp_tech009.pdf', 2, 0),
(10, 10, 'ABO-010', 300000, '2024-11-15', 24, 'ccp_tech010.pdf', 4, 0),
(11, 11, 'ABO-011', 150000, '2025-01-25', 12, 'ccp_tech011.pdf', 4, 0),
(12, 12, 'ABO-012', 150000, '2025-02-10', 12, 'ccp_tech012.pdf', 3, 0),
(13, 13, 'ABO-013', 75000, '2025-02-20', 6, 'ccp_tech013.pdf', 4, 0),
(14, 14, 'ABO-014', 150000, '2025-01-18', 12, 'ccp_tech014.pdf', 1, 0),
(15, 15, 'ABO-015', 300000, '2024-12-10', 24, 'ccp_tech015.pdf', 4, 0),
(16, 16, 'ABO-016', 75000, '2025-03-05', 6, 'ccp_tech016.pdf', 4, 0),
(17, 17, 'ABO-017', 150000, '2025-01-30', 12, 'ccp_tech017.pdf', 2, 0),
(18, 18, 'ABO-018', 150000, '2025-02-05', 12, 'ccp_tech018.pdf', 4, 0),
(19, 19, 'ABO-019', 75000, '2025-03-10', 6, 'ccp_tech019.pdf', 4, 0),
(20, 20, 'ABO-020', 150000, '2025-01-12', 12, 'ccp_tech020.pdf', 3, 0),
(21, 21, 'ABO-021', 150000, '2025-02-25', 12, 'ccp_tech021.pdf', 4, 0),
(22, 22, 'ABO-022', 75000, '2025-03-15', 6, 'ccp_tech022.pdf', 4, 0),
(23, 23, 'ABO-023', 150000, '2025-01-22', 12, 'ccp_tech023.pdf', 1, 0),
(24, 24, 'ABO-024', 300000, '2024-11-20', 24, 'ccp_tech024.pdf', 4, 0),
(25, 25, 'ABO-025', 150000, '2025-02-18', 12, 'ccp_tech025.pdf', 4, 0),
(26, 26, 'ABO-026', 75000, '2025-03-20', 6, 'ccp_tech026.pdf', 2, 0),
(27, 27, 'ABO-027', 150000, '2025-01-28', 12, 'ccp_tech027.pdf', 4, 0),
(28, 28, 'ABO-028', 150000, '2025-02-28', 12, 'ccp_tech028.pdf', 4, 0),
(29, 29, 'ABO-029', 75000, '2025-03-25', 6, 'ccp_tech029.pdf', 3, 0),
(30, 30, 'ABO-030', 150000, '2025-01-08', 12, 'ccp_tech030.pdf', 4, 0),
(31, 77, 'ABO-20260523-5761', 20000, '2026-05-23', 1, 'uploads/abonnements/E04C5CF60A2C.pdf', 4, 1);

-- --------------------------------------------------------

--
-- Structure de la table `commande`
--

DROP TABLE IF EXISTS `commande`;
CREATE TABLE IF NOT EXISTS `commande` (
  `id_commande` bigint NOT NULL AUTO_INCREMENT,
  `client_commande` bigint DEFAULT NULL,
  `technicien_commande` bigint DEFAULT NULL,
  `reference_commande` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero_commande` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `service_commande` longtext COLLATE utf8mb4_unicode_ci,
  `type_intervention_commande` tinyint DEFAULT NULL,
  `date_saisie_commande` datetime DEFAULT NULL,
  `date_soumission_commande` datetime DEFAULT NULL,
  `date_acception_commande` datetime DEFAULT NULL,
  `date_debut_intervention_commande` datetime DEFAULT NULL,
  `date_fin_intervention_commande` datetime DEFAULT NULL,
  `evaluation_client_commande` tinyint DEFAULT NULL,
  `date_reclamation_commande` datetime DEFAULT NULL,
  `texte_reclamation` longtext COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id_commande`),
  KEY `FK_client_ayant_des_commandes` (`client_commande`),
  KEY `FK_technicien_traitant_des_commandes` (`technicien_commande`)
) ENGINE=MyISAM AUTO_INCREMENT=101 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `commande`
--

INSERT INTO `commande` (`id_commande`, `client_commande`, `technicien_commande`, `reference_commande`, `numero_commande`, `service_commande`, `type_intervention_commande`, `date_saisie_commande`, `date_soumission_commande`, `date_acception_commande`, `date_debut_intervention_commande`, `date_fin_intervention_commande`, `evaluation_client_commande`, `date_reclamation_commande`, `texte_reclamation`) VALUES
(1, 1, 77, 'CMD-001', 'CMD-20250301-1001', 'Lave-linge ne s\'allume plus', 1, '2025-02-01 09:00:00', '2025-02-01 09:00:00', '2025-02-01 14:00:00', '2025-02-02 09:00:00', '2025-02-02 15:30:00', 5, NULL, NULL),
(2, 2, 77, 'CMD-002', 'CMD-20250301-1002', 'PC portable ne démarre pas', 1, '2025-02-02 10:00:00', '2025-02-02 10:00:00', '2025-02-02 16:00:00', '2025-02-03 10:00:00', '2025-02-03 14:00:00', 4, NULL, NULL),
(3, 3, 3, 'CMD-003', 'CMD-20250301-1003', 'Climatisation qui ne refroidit plus', 2, '2025-02-03 11:00:00', '2025-02-03 11:00:00', '2025-02-04 09:00:00', '2025-02-05 09:00:00', '2025-02-05 16:00:00', 5, NULL, NULL),
(4, 4, 4, 'CMD-004', 'CMD-20250301-1004', 'Fuite d\'eau sous l\'évier', 1, '2025-02-05 14:00:00', '2025-02-05 14:00:00', '2025-02-05 17:00:00', '2025-02-06 09:00:00', '2025-02-06 11:30:00', 3, NULL, NULL),
(5, 5, 5, 'CMD-005', 'CMD-20250301-1005', 'Prises électriques qui sautent', 1, '2025-02-06 09:30:00', '2025-02-06 09:30:00', '2025-02-06 15:00:00', '2025-02-07 09:00:00', '2025-02-07 13:00:00', 4, NULL, NULL),
(6, 6, 6, 'CMD-006', 'CMD-20250301-1006', 'Tondeuse ne démarre plus', 2, '2025-02-07 08:00:00', '2025-02-07 08:00:00', '2025-02-07 12:00:00', '2025-02-08 09:00:00', '2025-02-08 11:00:00', 5, NULL, NULL),
(7, 7, 7, 'CMD-007', 'CMD-20250301-1007', 'Moto qui cale au ralenti', 2, '2025-02-08 10:00:00', '2025-02-08 10:00:00', '2025-02-08 16:00:00', '2025-02-09 09:00:00', '2025-02-09 17:00:00', 4, NULL, NULL),
(8, 8, 8, 'CMD-008', 'CMD-20250301-1008', 'iPhone écran cassé', 1, '2025-02-09 12:00:00', '2025-02-09 12:00:00', '2025-02-09 14:00:00', '2025-02-10 10:00:00', '2025-02-10 12:00:00', 5, NULL, NULL),
(9, 9, 9, 'CMD-009', 'CMD-20250301-1009', 'Porte d\'entrée qui ferme mal', 1, '2025-02-10 15:00:00', '2025-02-10 15:00:00', '2025-02-11 09:00:00', '2025-02-11 14:00:00', '2025-02-11 16:00:00', 4, NULL, NULL),
(10, 10, 10, 'CMD-010', 'CMD-20250301-1010', 'Meuble de cuisine à monter', 1, '2025-02-11 09:00:00', '2025-02-11 09:00:00', '2025-02-11 13:00:00', '2025-02-12 09:00:00', '2025-02-12 12:00:00', 5, NULL, NULL),
(11, 11, 11, 'CMD-011', 'CMD-20250301-1011', 'Lave-vaisselle fuit', 1, '2025-02-12 10:00:00', '2025-02-12 10:00:00', '2025-02-12 16:00:00', '2025-02-13 09:00:00', '2025-02-13 14:30:00', 3, NULL, NULL),
(12, 12, 12, 'CMD-012', 'CMD-20250301-1012', 'Réseau internet instable', 1, '2025-02-13 11:00:00', '2025-02-13 11:00:00', '2025-02-13 15:00:00', '2025-02-14 09:00:00', '2025-02-14 11:00:00', 4, NULL, NULL),
(13, 13, 13, 'CMD-013', 'CMD-20250301-1013', 'Pompe à chaleur en erreur', 2, '2025-02-14 13:00:00', '2025-02-14 13:00:00', '2025-02-15 09:00:00', '2025-02-15 10:00:00', '2025-02-15 16:00:00', 5, NULL, NULL),
(14, 14, 14, 'CMD-014', 'CMD-20250301-1014', 'WC bouché', 1, '2025-02-15 08:30:00', '2025-02-15 08:30:00', '2025-02-15 11:00:00', '2025-02-15 13:00:00', '2025-02-15 14:00:00', 4, NULL, NULL),
(15, 15, 15, 'CMD-015', 'CMD-20250301-1015', 'Changer tableau électrique', 1, '2025-02-16 09:00:00', '2025-02-16 09:00:00', '2025-02-16 14:00:00', '2025-02-17 09:00:00', '2025-02-17 17:00:00', 5, NULL, NULL),
(16, 16, 16, 'CMD-016', 'CMD-20250301-1016', 'Tronçonneuse ne coupe plus', 2, '2025-02-17 10:00:00', '2025-02-17 10:00:00', '2025-02-17 15:00:00', '2025-02-18 09:00:00', '2025-02-18 10:30:00', 4, NULL, NULL),
(17, 17, 17, 'CMD-017', 'CMD-20250301-1017', 'Vidange et révision moto', 2, '2025-02-18 11:00:00', '2025-02-18 11:00:00', '2025-02-18 16:00:00', '2025-02-19 09:00:00', '2025-02-19 15:00:00', 5, NULL, NULL),
(18, 18, 18, 'CMD-018', 'CMD-20250301-1018', 'iPad batterie qui gonfle', 1, '2025-02-19 14:00:00', '2025-02-19 14:00:00', '2025-02-19 17:00:00', '2025-02-20 10:00:00', '2025-02-20 12:00:00', 3, NULL, NULL),
(19, 19, 19, 'CMD-019', 'CMD-20250301-1019', 'Perte de clés - ouverture porte', 1, '2025-02-20 08:00:00', '2025-02-20 08:00:00', '2025-02-20 09:00:00', '2025-02-20 09:30:00', '2025-02-20 10:00:00', 5, NULL, NULL),
(20, 20, 20, 'CMD-020', 'CMD-20250301-1020', 'Porte coulissante dérayée', 1, '2025-02-21 09:00:00', '2025-02-21 09:00:00', '2025-02-21 14:00:00', '2025-02-22 09:00:00', '2025-02-22 12:00:00', 4, NULL, NULL),
(21, 21, 1, 'CMD-021', 'CMD-20250301-1021', 'Réfrigérateur ne produit plus de froid', 1, '2025-03-01 09:00:00', '2025-03-01 09:00:00', '2025-03-01 14:00:00', '2025-03-02 09:00:00', NULL, NULL, NULL, NULL),
(22, 22, 2, 'CMD-022', 'CMD-20250301-1022', 'Ordinateur lent après mise à jour', 1, '2025-03-02 10:00:00', '2025-03-02 10:00:00', '2025-03-02 15:00:00', '2025-03-03 10:00:00', NULL, NULL, NULL, NULL),
(23, 23, 3, 'CMD-023', 'CMD-20250301-1023', 'Climatisation qui fait du bruit', 2, '2025-03-03 11:00:00', '2025-03-03 11:00:00', '2025-03-04 09:00:00', '2025-03-05 09:00:00', NULL, NULL, NULL, NULL),
(24, 24, 4, 'CMD-024', 'CMD-20250301-1024', 'Chauffe-eau en panne', 1, '2025-03-04 14:00:00', '2025-03-04 14:00:00', '2025-03-04 17:00:00', '2025-03-05 09:00:00', NULL, NULL, NULL, NULL),
(25, 25, 5, 'CMD-025', 'CMD-20250301-1025', 'Disjoncteur principal qui saute', 1, '2025-03-05 09:30:00', '2025-03-05 09:30:00', '2025-03-05 15:00:00', '2025-03-06 09:00:00', NULL, NULL, NULL, NULL),
(26, 26, 6, 'CMD-026', 'CMD-20250301-1026', 'Robot tondeuse ne se charge plus', 2, '2025-03-06 08:00:00', '2025-03-06 08:00:00', '2025-03-06 12:00:00', '2025-03-07 09:00:00', NULL, NULL, NULL, NULL),
(27, 27, 7, 'CMD-027', 'CMD-20250301-1027', 'Freins moto qui couinent', 2, '2025-03-07 10:00:00', '2025-03-07 10:00:00', '2025-03-07 16:00:00', '2025-03-08 09:00:00', NULL, NULL, NULL, NULL),
(28, 28, 8, 'CMD-028', 'CMD-20250301-1028', 'Samsung Galaxy ne charge plus', 1, '2025-03-08 12:00:00', '2025-03-08 12:00:00', '2025-03-08 14:00:00', '2025-03-09 10:00:00', NULL, NULL, NULL, NULL),
(29, 29, 9, 'CMD-029', 'CMD-20250301-1029', 'Changement serrure 3 points', 1, '2025-03-09 15:00:00', '2025-03-09 15:00:00', '2025-03-10 09:00:00', '2025-03-10 14:00:00', NULL, NULL, NULL, NULL),
(30, 30, 10, 'CMD-030', 'CMD-20250301-1030', 'Pose étagères sur mesure', 1, '2025-03-10 09:00:00', '2025-03-10 09:00:00', '2025-03-10 13:00:00', '2025-03-11 09:00:00', NULL, NULL, NULL, NULL),
(31, 31, 11, 'CMD-031', 'CMD-20250301-1031', 'Four qui ne chauffe plus', 1, '2025-03-11 10:00:00', '2025-03-11 10:00:00', '2025-03-11 16:00:00', '2025-03-12 09:00:00', NULL, NULL, NULL, NULL),
(32, 32, 12, 'CMD-032', 'CMD-20250301-1032', 'Imprimante ne reconnaît plus les cartouches', 1, '2025-03-12 11:00:00', '2025-03-12 11:00:00', '2025-03-12 15:00:00', '2025-03-13 09:00:00', NULL, NULL, NULL, NULL),
(33, 33, 13, 'CMD-033', 'CMD-20250301-1033', 'VMC qui ne fonctionne plus', 2, '2025-03-13 13:00:00', '2025-03-13 13:00:00', '2025-03-14 09:00:00', '2025-03-14 10:00:00', NULL, NULL, NULL, NULL),
(34, 34, 14, 'CMD-034', 'CMD-20250301-1034', 'Chasse d\'eau qui fuit', 1, '2025-03-14 08:30:00', '2025-03-14 08:30:00', '2025-03-14 11:00:00', '2025-03-14 13:00:00', NULL, NULL, NULL, NULL),
(35, 35, 15, 'CMD-035', 'CMD-20250301-1035', 'Installation prise extérieure', 1, '2025-03-15 09:00:00', '2025-03-15 09:00:00', '2025-03-15 14:00:00', '2025-03-16 09:00:00', NULL, NULL, NULL, NULL),
(36, 36, 16, 'CMD-036', 'CMD-20250301-1036', 'Débroussailleuse ne tient pas le ralenti', 2, '2025-03-16 10:00:00', '2025-03-16 10:00:00', '2025-03-16 15:00:00', '2025-03-17 09:00:00', NULL, NULL, NULL, NULL),
(37, 37, 17, 'CMD-037', 'CMD-20250301-1037', 'Changement pneu moto', 2, '2025-03-17 11:00:00', '2025-03-17 11:00:00', '2025-03-17 16:00:00', '2025-03-18 09:00:00', NULL, NULL, NULL, NULL),
(38, 38, 18, 'CMD-038', 'CMD-20250301-1038', 'Huawei écran noir', 1, '2025-03-18 14:00:00', '2025-03-18 14:00:00', '2025-03-18 17:00:00', '2025-03-19 10:00:00', NULL, NULL, NULL, NULL),
(39, 39, 19, 'CMD-039', 'CMD-20250301-1039', 'Blindage porte d\'entrée', 1, '2025-03-19 08:00:00', '2025-03-19 08:00:00', '2025-03-19 09:00:00', '2025-03-19 09:30:00', NULL, NULL, NULL, NULL),
(40, 40, 20, 'CMD-040', 'CMD-20250301-1040', 'Réparation fenêtre en bois', 1, '2025-03-20 09:00:00', '2025-03-20 09:00:00', '2025-03-20 14:00:00', '2025-03-21 09:00:00', NULL, NULL, NULL, NULL),
(41, 41, 21, 'CMD-041', 'CMD-20250301-1041', 'Micro-ondes ne chauffe plus', 1, '2025-03-21 09:00:00', '2025-03-21 09:00:00', NULL, NULL, NULL, NULL, NULL, NULL),
(42, 42, 22, 'CMD-042', 'CMD-20250301-1042', 'Disque dur externe non reconnu', 1, '2025-03-22 10:00:00', '2025-03-22 10:00:00', NULL, NULL, NULL, NULL, NULL, NULL),
(43, 43, 23, 'CMD-043', 'CMD-20250301-1043', 'Nettoyage gaines clim', 2, '2025-03-23 11:00:00', '2025-03-23 11:00:00', NULL, NULL, NULL, NULL, NULL, NULL),
(44, 44, 24, 'CMD-044', 'CMD-20250301-1044', 'Pose radiateur électrique', 1, '2025-03-24 14:00:00', '2025-03-24 14:00:00', NULL, NULL, NULL, NULL, NULL, NULL),
(45, 45, 25, 'CMD-045', 'CMD-20250301-1045', 'Câblage RJ45 maison', 1, '2025-03-25 09:30:00', '2025-03-25 09:30:00', NULL, NULL, NULL, NULL, NULL, NULL),
(46, 46, 26, 'CMD-046', 'CMD-20250301-1046', 'Souffleur thermique en panne', 2, '2025-03-26 08:00:00', '2025-03-26 08:00:00', NULL, NULL, NULL, NULL, NULL, NULL),
(47, 47, 27, 'CMD-047', 'CMD-20250301-1047', 'Moto neufreins bloqués', 2, '2025-03-27 10:00:00', '2025-03-27 10:00:00', NULL, NULL, NULL, NULL, NULL, NULL),
(48, 48, 28, 'CMD-048', 'CMD-20250301-1048', 'OnePlus ne s\'allume plus', 1, '2025-03-28 12:00:00', '2025-03-28 12:00:00', NULL, NULL, NULL, NULL, NULL, NULL),
(49, 49, 29, 'CMD-049', 'CMD-20250301-1049', 'Remplacement cylindre serrure', 1, '2025-03-29 15:00:00', '2025-03-29 15:00:00', NULL, NULL, NULL, NULL, NULL, NULL),
(50, 50, 30, 'CMD-050', 'CMD-20250301-1050', 'Pose plan de travail cuisine', 1, '2025-03-30 09:00:00', '2025-03-30 09:00:00', NULL, NULL, NULL, NULL, NULL, NULL),
(51, 1, 1, 'CMD-001', 'CMD-20250301-1001', 'Lave-linge ne s\'allume plus', 1, '2025-02-01 09:00:00', '2025-02-01 09:00:00', '2025-02-01 14:00:00', '2025-02-02 09:00:00', '2025-02-02 15:30:00', 5, NULL, NULL),
(52, 2, 2, 'CMD-002', 'CMD-20250301-1002', 'PC portable ne démarre pas', 1, '2025-02-02 10:00:00', '2025-02-02 10:00:00', '2025-02-02 16:00:00', '2025-02-03 10:00:00', '2025-02-03 14:00:00', 4, NULL, NULL),
(53, 3, 3, 'CMD-003', 'CMD-20250301-1003', 'Climatisation qui ne refroidit plus', 2, '2025-02-03 11:00:00', '2025-02-03 11:00:00', '2025-02-04 09:00:00', '2025-02-05 09:00:00', '2025-02-05 16:00:00', 5, NULL, NULL),
(54, 4, 4, 'CMD-004', 'CMD-20250301-1004', 'Fuite d\'eau sous l\'évier', 1, '2025-02-05 14:00:00', '2025-02-05 14:00:00', '2025-02-05 17:00:00', '2025-02-06 09:00:00', '2025-02-06 11:30:00', 3, NULL, NULL),
(55, 5, 5, 'CMD-005', 'CMD-20250301-1005', 'Prises électriques qui sautent', 1, '2025-02-06 09:30:00', '2025-02-06 09:30:00', '2025-02-06 15:00:00', '2025-02-07 09:00:00', '2025-02-07 13:00:00', 4, NULL, NULL),
(56, 6, 6, 'CMD-006', 'CMD-20250301-1006', 'Tondeuse ne démarre plus', 2, '2025-02-07 08:00:00', '2025-02-07 08:00:00', '2025-02-07 12:00:00', '2025-02-08 09:00:00', '2025-02-08 11:00:00', 5, NULL, NULL),
(57, 7, 7, 'CMD-007', 'CMD-20250301-1007', 'Moto qui cale au ralenti', 2, '2025-02-08 10:00:00', '2025-02-08 10:00:00', '2025-02-08 16:00:00', '2025-02-09 09:00:00', '2025-02-09 17:00:00', 4, NULL, NULL),
(58, 8, 8, 'CMD-008', 'CMD-20250301-1008', 'iPhone écran cassé', 1, '2025-02-09 12:00:00', '2025-02-09 12:00:00', '2025-02-09 14:00:00', '2025-02-10 10:00:00', '2025-02-10 12:00:00', 5, NULL, NULL),
(59, 9, 9, 'CMD-009', 'CMD-20250301-1009', 'Porte d\'entrée qui ferme mal', 1, '2025-02-10 15:00:00', '2025-02-10 15:00:00', '2025-02-11 09:00:00', '2025-02-11 14:00:00', '2025-02-11 16:00:00', 4, NULL, NULL),
(60, 10, 10, 'CMD-010', 'CMD-20250301-1010', 'Meuble de cuisine à monter', 1, '2025-02-11 09:00:00', '2025-02-11 09:00:00', '2025-02-11 13:00:00', '2025-02-12 09:00:00', '2025-02-12 12:00:00', 5, NULL, NULL),
(61, 11, 11, 'CMD-011', 'CMD-20250301-1011', 'Lave-vaisselle fuit', 1, '2025-02-12 10:00:00', '2025-02-12 10:00:00', '2025-02-12 16:00:00', '2025-02-13 09:00:00', '2025-02-13 14:30:00', 3, NULL, NULL),
(62, 12, 12, 'CMD-012', 'CMD-20250301-1012', 'Réseau internet instable', 1, '2025-02-13 11:00:00', '2025-02-13 11:00:00', '2025-02-13 15:00:00', '2025-02-14 09:00:00', '2025-02-14 11:00:00', 4, NULL, NULL),
(63, 13, 13, 'CMD-013', 'CMD-20250301-1013', 'Pompe à chaleur en erreur', 2, '2025-02-14 13:00:00', '2025-02-14 13:00:00', '2025-02-15 09:00:00', '2025-02-15 10:00:00', '2025-02-15 16:00:00', 5, NULL, NULL),
(64, 14, 14, 'CMD-014', 'CMD-20250301-1014', 'WC bouché', 1, '2025-02-15 08:30:00', '2025-02-15 08:30:00', '2025-02-15 11:00:00', '2025-02-15 13:00:00', '2025-02-15 14:00:00', 4, NULL, NULL),
(65, 15, 15, 'CMD-015', 'CMD-20250301-1015', 'Changer tableau électrique', 1, '2025-02-16 09:00:00', '2025-02-16 09:00:00', '2025-02-16 14:00:00', '2025-02-17 09:00:00', '2025-02-17 17:00:00', 5, NULL, NULL),
(66, 16, 16, 'CMD-016', 'CMD-20250301-1016', 'Tronçonneuse ne coupe plus', 2, '2025-02-17 10:00:00', '2025-02-17 10:00:00', '2025-02-17 15:00:00', '2025-02-18 09:00:00', '2025-02-18 10:30:00', 4, NULL, NULL),
(67, 17, 17, 'CMD-017', 'CMD-20250301-1017', 'Vidange et révision moto', 2, '2025-02-18 11:00:00', '2025-02-18 11:00:00', '2025-02-18 16:00:00', '2025-02-19 09:00:00', '2025-02-19 15:00:00', 5, NULL, NULL),
(68, 18, 18, 'CMD-018', 'CMD-20250301-1018', 'iPad batterie qui gonfle', 1, '2025-02-19 14:00:00', '2025-02-19 14:00:00', '2025-02-19 17:00:00', '2025-02-20 10:00:00', '2025-02-20 12:00:00', 3, NULL, NULL),
(69, 19, 19, 'CMD-019', 'CMD-20250301-1019', 'Perte de clés - ouverture porte', 1, '2025-02-20 08:00:00', '2025-02-20 08:00:00', '2025-02-20 09:00:00', '2025-02-20 09:30:00', '2025-02-20 10:00:00', 5, NULL, NULL),
(70, 20, 20, 'CMD-020', 'CMD-20250301-1020', 'Porte coulissante dérayée', 1, '2025-02-21 09:00:00', '2025-02-21 09:00:00', '2025-02-21 14:00:00', '2025-02-22 09:00:00', '2025-02-22 12:00:00', 4, NULL, NULL),
(71, 21, 1, 'CMD-021', 'CMD-20250301-1021', 'Réfrigérateur ne produit plus de froid', 1, '2025-03-01 09:00:00', '2025-03-01 09:00:00', '2025-03-01 14:00:00', '2025-03-02 09:00:00', NULL, NULL, NULL, NULL),
(72, 22, 2, 'CMD-022', 'CMD-20250301-1022', 'Ordinateur lent après mise à jour', 1, '2025-03-02 10:00:00', '2025-03-02 10:00:00', '2025-03-02 15:00:00', '2025-03-03 10:00:00', NULL, NULL, NULL, NULL),
(73, 23, 3, 'CMD-023', 'CMD-20250301-1023', 'Climatisation qui fait du bruit', 2, '2025-03-03 11:00:00', '2025-03-03 11:00:00', '2025-03-04 09:00:00', '2025-03-05 09:00:00', NULL, NULL, NULL, NULL),
(74, 24, 4, 'CMD-024', 'CMD-20250301-1024', 'Chauffe-eau en panne', 1, '2025-03-04 14:00:00', '2025-03-04 14:00:00', '2025-03-04 17:00:00', '2025-03-05 09:00:00', NULL, NULL, NULL, NULL),
(75, 25, 5, 'CMD-025', 'CMD-20250301-1025', 'Disjoncteur principal qui saute', 1, '2025-03-05 09:30:00', '2025-03-05 09:30:00', '2025-03-05 15:00:00', '2025-03-06 09:00:00', NULL, NULL, NULL, NULL),
(76, 26, 6, 'CMD-026', 'CMD-20250301-1026', 'Robot tondeuse ne se charge plus', 2, '2025-03-06 08:00:00', '2025-03-06 08:00:00', '2025-03-06 12:00:00', '2025-03-07 09:00:00', NULL, NULL, NULL, NULL),
(77, 27, 7, 'CMD-027', 'CMD-20250301-1027', 'Freins moto qui couinent', 2, '2025-03-07 10:00:00', '2025-03-07 10:00:00', '2025-03-07 16:00:00', '2025-03-08 09:00:00', NULL, NULL, NULL, NULL),
(78, 28, 8, 'CMD-028', 'CMD-20250301-1028', 'Samsung Galaxy ne charge plus', 1, '2025-03-08 12:00:00', '2025-03-08 12:00:00', '2025-03-08 14:00:00', '2025-03-09 10:00:00', NULL, NULL, NULL, NULL),
(79, 29, 9, 'CMD-029', 'CMD-20250301-1029', 'Changement serrure 3 points', 1, '2025-03-09 15:00:00', '2025-03-09 15:00:00', '2025-03-10 09:00:00', '2025-03-10 14:00:00', NULL, NULL, NULL, NULL),
(80, 30, 10, 'CMD-030', 'CMD-20250301-1030', 'Pose étagères sur mesure', 1, '2025-03-10 09:00:00', '2025-03-10 09:00:00', '2025-03-10 13:00:00', '2025-03-11 09:00:00', NULL, NULL, NULL, NULL),
(81, 31, 11, 'CMD-031', 'CMD-20250301-1031', 'Four qui ne chauffe plus', 1, '2025-03-11 10:00:00', '2025-03-11 10:00:00', '2025-03-11 16:00:00', '2025-03-12 09:00:00', NULL, NULL, NULL, NULL),
(82, 32, 12, 'CMD-032', 'CMD-20250301-1032', 'Imprimante ne reconnaît plus les cartouches', 1, '2025-03-12 11:00:00', '2025-03-12 11:00:00', '2025-03-12 15:00:00', '2025-03-13 09:00:00', NULL, NULL, NULL, NULL),
(83, 33, 13, 'CMD-033', 'CMD-20250301-1033', 'VMC qui ne fonctionne plus', 2, '2025-03-13 13:00:00', '2025-03-13 13:00:00', '2025-03-14 09:00:00', '2025-03-14 10:00:00', NULL, NULL, NULL, NULL),
(84, 34, 14, 'CMD-034', 'CMD-20250301-1034', 'Chasse d\'eau qui fuit', 1, '2025-03-14 08:30:00', '2025-03-14 08:30:00', '2025-03-14 11:00:00', '2025-03-14 13:00:00', NULL, NULL, NULL, NULL),
(85, 35, 15, 'CMD-035', 'CMD-20250301-1035', 'Installation prise extérieure', 1, '2025-03-15 09:00:00', '2025-03-15 09:00:00', '2025-03-15 14:00:00', '2025-03-16 09:00:00', NULL, NULL, NULL, NULL),
(86, 36, 16, 'CMD-036', 'CMD-20250301-1036', 'Débroussailleuse ne tient pas le ralenti', 2, '2025-03-16 10:00:00', '2025-03-16 10:00:00', '2025-03-16 15:00:00', '2025-03-17 09:00:00', NULL, NULL, NULL, NULL),
(87, 37, 17, 'CMD-037', 'CMD-20250301-1037', 'Changement pneu moto', 2, '2025-03-17 11:00:00', '2025-03-17 11:00:00', '2025-03-17 16:00:00', '2025-03-18 09:00:00', NULL, NULL, NULL, NULL),
(88, 38, 18, 'CMD-038', 'CMD-20250301-1038', 'Huawei écran noir', 1, '2025-03-18 14:00:00', '2025-03-18 14:00:00', '2025-03-18 17:00:00', '2025-03-19 10:00:00', NULL, NULL, NULL, NULL),
(89, 39, 19, 'CMD-039', 'CMD-20250301-1039', 'Blindage porte d\'entrée', 1, '2025-03-19 08:00:00', '2025-03-19 08:00:00', '2025-03-19 09:00:00', '2025-03-19 09:30:00', NULL, NULL, NULL, NULL),
(90, 40, 20, 'CMD-040', 'CMD-20250301-1040', 'Réparation fenêtre en bois', 1, '2025-03-20 09:00:00', '2025-03-20 09:00:00', '2025-03-20 14:00:00', '2025-03-21 09:00:00', NULL, NULL, NULL, NULL),
(91, 41, 21, 'CMD-041', 'CMD-20250301-1041', 'Micro-ondes ne chauffe plus', 1, '2025-03-21 09:00:00', '2025-03-21 09:00:00', NULL, NULL, NULL, NULL, NULL, NULL),
(92, 42, 22, 'CMD-042', 'CMD-20250301-1042', 'Disque dur externe non reconnu', 1, '2025-03-22 10:00:00', '2025-03-22 10:00:00', NULL, NULL, NULL, NULL, NULL, NULL),
(93, 43, 23, 'CMD-043', 'CMD-20250301-1043', 'Nettoyage gaines clim', 2, '2025-03-23 11:00:00', '2025-03-23 11:00:00', NULL, NULL, NULL, NULL, NULL, NULL),
(94, 44, 24, 'CMD-044', 'CMD-20250301-1044', 'Pose radiateur électrique', 1, '2025-03-24 14:00:00', '2025-03-24 14:00:00', NULL, NULL, NULL, NULL, NULL, NULL),
(95, 45, 25, 'CMD-045', 'CMD-20250301-1045', 'Câblage RJ45 maison', 1, '2025-03-25 09:30:00', '2025-03-25 09:30:00', NULL, NULL, NULL, NULL, NULL, NULL),
(96, 46, 26, 'CMD-046', 'CMD-20250301-1046', 'Souffleur thermique en panne', 2, '2025-03-26 08:00:00', '2025-03-26 08:00:00', NULL, NULL, NULL, NULL, NULL, NULL),
(97, 47, 27, 'CMD-047', 'CMD-20250301-1047', 'Moto neufreins bloqués', 2, '2025-03-27 10:00:00', '2025-03-27 10:00:00', NULL, NULL, NULL, NULL, NULL, NULL),
(98, 48, 28, 'CMD-048', 'CMD-20250301-1048', 'OnePlus ne s\'allume plus', 1, '2025-03-28 12:00:00', '2025-03-28 12:00:00', NULL, NULL, NULL, NULL, NULL, NULL),
(99, 49, 29, 'CMD-049', 'CMD-20250301-1049', 'Remplacement cylindre serrure', 1, '2025-03-29 15:00:00', '2025-03-29 15:00:00', NULL, NULL, NULL, NULL, NULL, NULL),
(100, 50, 30, 'CMD-050', 'CMD-20250301-1050', 'Pose plan de travail cuisine', 1, '2025-03-30 09:00:00', '2025-03-30 09:00:00', NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `engin`
--

DROP TABLE IF EXISTS `engin`;
CREATE TABLE IF NOT EXISTS `engin` (
  `id_engin` bigint NOT NULL AUTO_INCREMENT,
  `commande_engin` bigint DEFAULT NULL,
  `reference_engin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `marque_engin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `modele_engin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `serie_engin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero_serie_engin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observation_client_engin` longtext COLLATE utf8mb4_unicode_ci,
  `diagnostiqueTechnicienEngin` longtext COLLATE utf8mb4_unicode_ci,
  `rapport_intervention_engin` longtext COLLATE utf8mb4_unicode_ci,
  `date_recuperation_engin` datetime DEFAULT NULL,
  `statut_engin` tinyint DEFAULT NULL,
  `etat_engin` tinyint DEFAULT NULL,
  PRIMARY KEY (`id_engin`),
  KEY `FK_commande_ayant_des_engins` (`commande_engin`)
) ENGINE=MyISAM AUTO_INCREMENT=65 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `engin`
--

INSERT INTO `engin` (`id_engin`, `commande_engin`, `reference_engin`, `marque_engin`, `modele_engin`, `serie_engin`, `numero_serie_engin`, `observation_client_engin`, `diagnostiqueTechnicienEngin`, `rapport_intervention_engin`, `date_recuperation_engin`, `statut_engin`, `etat_engin`) VALUES
(1, 1, 'ENG-001', 'Bosch', 'WAW28440FF', NULL, NULL, 'Ne s\'allume plus, pas de voyant', 'Carte mère défectueuse', 'Remplacement carte mère, test OK', NULL, 1, 3),
(2, 1, 'ENG-002', 'Bosch', 'WAW28440FF', NULL, NULL, 'Fuite par le joint', 'Joint de hublot usé', 'Remplacement joint, test étanchéité', NULL, 1, 3),
(3, 2, 'ENG-003', 'Dell', 'XPS 15', NULL, NULL, 'Ne démarre pas, voyant batterie clignote', 'Carte mère HS', 'Remplacement carte mère, réinstallation OS', NULL, 1, 3),
(4, 2, 'ENG-004', 'Dell', 'XPS 15', NULL, NULL, 'Batterie ne tient pas la charge', 'Batterie usée', 'Remplacement batterie', NULL, 1, 3),
(5, 3, 'ENG-005', 'Daikin', 'FTX35', NULL, NULL, 'Ne refroidit plus, ventilateur tourne', 'Manque de gaz', 'Recharge gaz, contrôle fuites', NULL, 1, 3),
(6, 3, 'ENG-006', 'Daikin', 'FTX35', NULL, NULL, 'Télécommande ne répond plus', 'Pile usée + IR HS', 'Remplacement télécommande', NULL, 1, 3),
(7, 3, 'ENG-007', 'Daikin', 'Unité extérieure', NULL, NULL, 'Bruit anormal', 'Ventilateur déséquilibré', 'Rééquilibrage ventilateur', NULL, 1, 3),
(8, 4, 'ENG-008', 'Saniplast', 'Siphon', NULL, NULL, 'Fuite sous évier', 'Joint usé', 'Remplacement joint', NULL, 1, 3),
(9, 5, 'ENG-009', 'Legrand', 'Disjoncteur 20A', NULL, NULL, 'Saute sans raison', 'Disjoncteur défectueux', 'Remplacement disjoncteur', NULL, 1, 3),
(10, 5, 'ENG-010', 'Legrand', 'Tableau électrique', NULL, NULL, 'Câblage mal serré', 'Vérification complète', 'Resserrrage bornes', NULL, 1, 3),
(11, 6, 'ENG-011', 'Honda', 'HRX537', NULL, NULL, 'Ne démarre pas, bougie noire', 'Bougie encrassée', 'Nettoyage bougie, vidange', NULL, 1, 3),
(12, 6, 'ENG-012', 'Honda', 'HRX537', NULL, NULL, 'Lame ne tourne plus', 'Courroie cassée', 'Remplacement courroie', NULL, 1, 3),
(13, 7, 'ENG-013', 'Yamaha', 'MT-07', NULL, NULL, 'Cale au ralenti, à chaud', 'Injecteurs encrassés', 'Nettoyage injecteurs', NULL, 1, 3),
(14, 7, 'ENG-014', 'Yamaha', 'MT-07', NULL, NULL, 'Ralenti instable', 'Bougies d\'allumage', 'Remplacement bougies', NULL, 1, 3),
(15, 7, 'ENG-015', 'Yamaha', 'MT-07', NULL, NULL, 'Filtre à air sale', 'Filtre obstrué', 'Remplacement filtre', NULL, 1, 3),
(16, 8, 'ENG-016', 'Apple', 'iPhone 13', NULL, NULL, 'Écran cassé, tactile fonctionne', 'Vitre extérieure', 'Remplacement écran complet', NULL, 1, 3),
(17, 9, 'ENG-017', 'Fichet', 'Porte entrée', NULL, NULL, 'Ferme mal, jeu important', 'Gâche décalée', 'Réglage gâche', NULL, 1, 3),
(18, 10, 'ENG-018', 'IKEA', 'Meuble cuisine', NULL, NULL, 'Pièces manquantes', 'Notice mal lue', 'Montage complet', NULL, 1, 3),
(19, 10, 'ENG-019', 'IKEA', 'Meuble cuisine', NULL, NULL, 'Porte ne s\'aligne pas', 'Charnière mal réglée', 'Réglage charnières', NULL, 1, 3),
(20, 11, 'ENG-020', 'Siemens', 'SN236W', NULL, NULL, 'Fuite eau en cycle', 'Crack dans cuve', 'Remplacement cuve', NULL, 1, 3),
(21, 11, 'ENG-021', 'Siemens', 'SN236W', NULL, NULL, 'Ne vidange plus', 'Pompe de vidange HS', 'Remplacement pompe', NULL, 1, 3),
(22, 12, 'ENG-022', 'Freebox', 'Freebox Révolution', NULL, NULL, 'Coupures fréquentes', 'Alimentation défectueuse', 'Remplacement bloc alimentation', NULL, 1, 3),
(23, 13, 'ENG-023', 'Atlantic', 'Alféa', NULL, NULL, 'Code erreur E03', 'Pression d\'eau insuffisante', 'Réinitialisation, ajout pression', NULL, 1, 3),
(24, 13, 'ENG-024', 'Atlantic', 'Alféa', NULL, NULL, 'Bruit pompe', 'Circulateur encrassé', 'Nettoyage circulateur', NULL, 1, 3),
(25, 14, 'ENG-025', 'Jacob Delafon', 'WC suspendu', NULL, NULL, 'Bouchon partiel', 'Objet coincé', 'Débouchage mécanique', NULL, 1, 3),
(26, 15, 'ENG-026', 'Schneider', 'Tableau 12 modules', NULL, NULL, 'Changement complet', 'Tableau ancienne génération', 'Installation nouveau tableau', NULL, 1, 3),
(27, 15, 'ENG-027', 'Schneider', 'Disjoncteur différentiel', NULL, NULL, 'Ajout protection', 'Mise aux normes', 'Installation disjoncteur 30mA', NULL, 1, 3),
(28, 16, 'ENG-028', 'Stihl', 'MS 261', NULL, NULL, 'Ne coupe plus, chaîne patine', 'Chaîne émoussée', 'Affûtage chaîne', NULL, 1, 3),
(29, 17, 'ENG-029', 'Kawasaki', 'Z900', NULL, NULL, 'Vidange + révision', 'Entretien courant', 'Vidange, filtres, bougies', NULL, 1, 3),
(30, 18, 'ENG-030', 'Apple', 'iPad Pro', NULL, NULL, 'Batterie gonflée', 'Batterie Li-Ion défectueuse', 'Remplacement batterie', NULL, 1, 3),
(31, 19, 'ENG-031', 'Vachette', 'Porte A2P', NULL, NULL, 'Perte clés', 'Urgence ouverture', 'Ouverture sans casse', NULL, 1, 3),
(32, 20, 'ENG-032', 'Coulissant', 'Porte placard', NULL, NULL, 'Déraillée', 'Galet usé', 'Remplacement galets', NULL, 1, 3),
(33, 20, 'ENG-033', 'Coulissant', 'Rail porte', NULL, NULL, 'Rail cabossé', 'Rail déformé', 'Remplacement rail', NULL, 1, 3),
(34, 21, 'ENG-034', 'Samsung', 'RL38T', NULL, NULL, 'Ne refroidit plus', 'Compresseur HS probable', 'En attente diagnostic', NULL, 2, 2),
(35, 21, 'ENG-035', 'Samsung', 'RL38T', NULL, NULL, 'Ventilateur bruyant', 'Ventilateur déséquilibré', 'En attente pièce', NULL, 2, 2),
(36, 22, 'ENG-036', 'HP', 'Pavilion', NULL, NULL, 'Très lent', 'SSD défectueux', 'Remplacement SSD en cours', NULL, 2, 2),
(37, 23, 'ENG-037', 'Mitsubishi', 'MSZ-AP', NULL, NULL, 'Bruit strident', 'Palier ventilateur', 'En attente pièce', NULL, 2, 2),
(38, 24, 'ENG-038', 'Atlantic', 'Stéatite', NULL, NULL, 'Pas d\'eau chaude', 'Résistance HS', 'En attente résistance', NULL, 2, 2),
(39, 25, 'ENG-039', 'Hager', 'Disjoncteur', NULL, NULL, 'Saute aléatoirement', 'Surcharge probable', 'Diagnostic en cours', NULL, 2, 2),
(40, 26, 'ENG-040', 'Husqvarna', 'Automower 315X', NULL, NULL, 'Ne se charge plus', 'Base de charge HS', 'En attente module', NULL, 2, 2),
(41, 27, 'ENG-041', 'Honda', 'CB500F', NULL, NULL, 'Freins grincent', 'Plaquettes usées', 'Remplacement en cours', NULL, 2, 2),
(42, 28, 'ENG-042', 'Samsung', 'Galaxy S22', NULL, NULL, 'Ne charge plus', 'Port USB HS', 'Remplacement port en cours', NULL, 2, 2),
(43, 29, 'ENG-043', 'Bricard', 'Serrure 3 points', NULL, NULL, 'Clé tourne dans le vide', 'Cylindre usé', 'Remplacement prévu', NULL, 2, 2),
(44, 30, 'ENG-044', 'Castorama', 'Étagère murale', NULL, NULL, 'Fixation fournie fragile', 'Remplacement chevilles', 'En attente visite', NULL, 2, 2),
(45, 31, 'ENG-045', 'Whirlpool', 'AKP 237', NULL, NULL, 'Ne chauffe plus', 'Thermostat HS', 'Diagnostic en cours', NULL, 2, 2),
(46, 32, 'ENG-046', 'HP', 'Envy 5540', NULL, NULL, 'Cartouche non reconnue', 'Problème chipset', 'Firmware à mettre à jour', NULL, 2, 2),
(47, 33, 'ENG-047', 'Aldes', 'VMC simple flux', NULL, NULL, 'Moteur bruyant', 'Palier usé', 'Remplacement prévu', NULL, 2, 2),
(48, 34, 'ENG-048', 'Wirquin', 'Chasse eau', NULL, NULL, 'Fuite permanente', 'Joint clapet usé', 'Remplacement joint', NULL, 2, 2),
(49, 35, 'ENG-049', 'Legrand', 'Prise extérieure', NULL, NULL, 'Installation', 'Départ sous tableau', 'Installation prévue', NULL, 2, 2),
(50, 36, 'ENG-050', 'Stihl', 'FS 460', NULL, NULL, 'Ralenti instable', 'Carburateur encrassé', 'Nettoyage programmé', NULL, 2, 2),
(51, 37, 'ENG-051', 'Yamaha', 'MT-07', NULL, NULL, 'Pneu arrière', 'Usure avancée', 'Remplacement programmé', NULL, 2, 2),
(52, 38, 'ENG-052', 'Huawei', 'P30 Pro', NULL, NULL, 'Écran noir', 'Nappe écran', 'En attente pièce', NULL, 2, 2),
(53, 39, 'ENG-053', 'Fichet', 'Porte blindée', NULL, NULL, 'Blindage', 'Pose sur mesure', 'En attente fabrication', NULL, 2, 2),
(54, 40, 'ENG-054', 'Menuiserie', 'Fenêtre bois', NULL, NULL, 'Pourriture', 'Changement dormant', 'Devis en cours', NULL, 2, 2),
(55, 41, 'ENG-055', 'LG', 'MH6535G', NULL, NULL, 'Tourne mais ne chauffe pas', 'Magnetron HS probable', 'En attente acceptation', NULL, 2, 1),
(56, 42, 'ENG-056', 'Seagate', '2To Externe', NULL, NULL, 'Non reconnu', 'Carte contrôleur', 'En attente accord', NULL, 2, 1),
(57, 43, 'ENG-057', 'Daikin', 'Split', NULL, NULL, 'Nettoyage', 'Entretien annuel', 'En attente planning', NULL, 2, 1),
(58, 44, 'ENG-058', 'Atlantic', 'Radiateur', NULL, NULL, 'Installation', 'Neuf à poser', 'En attente rendez-vous', NULL, 2, 1),
(59, 45, 'ENG-059', 'Cisco', 'Routeur', NULL, NULL, 'Câblage maison', 'Structure à tirer', 'En attente devis', NULL, 2, 1),
(60, 46, 'ENG-060', 'Stihl', 'BG86', NULL, NULL, 'Démarre pas', 'Carburateur', 'En attente prise en charge', NULL, 2, 1),
(61, 47, 'ENG-061', 'Kawasaki', 'Z650', NULL, NULL, 'Frein bloqué', 'Piston étrier', 'Diagnostic à faire', NULL, 2, 1),
(62, 48, 'ENG-062', 'OnePlus', '9 Pro', NULL, NULL, 'Bootloop', 'Motherboard', 'En attente accord réparation', NULL, 2, 1),
(63, 49, 'ENG-063', 'Bricard', 'Cylindre', NULL, NULL, 'Remplacement', 'Clé perdue', 'En attente confirmation', NULL, 2, 1),
(64, 50, 'ENG-064', 'Schmidt', 'Plan travail', NULL, NULL, 'Pose', 'Découpe évier', 'En attente matériel', NULL, 2, 1);

-- --------------------------------------------------------

--
-- Structure de la table `recommandation`
--

DROP TABLE IF EXISTS `recommandation`;
CREATE TABLE IF NOT EXISTS `recommandation` (
  `id_recommandation` bigint NOT NULL AUTO_INCREMENT,
  `client_recommandation` bigint DEFAULT NULL,
  `technicien_recommandation` bigint DEFAULT NULL,
  `reference_recommandation` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `texte_recommandation` longtext COLLATE utf8mb4_unicode_ci,
  `date_saisie_recommandation` datetime DEFAULT NULL,
  PRIMARY KEY (`id_recommandation`),
  KEY `FK_client_redacteur_de_recommandations` (`client_recommandation`),
  KEY `FK_technicien_sujet_des_recommandations` (`technicien_recommandation`)
) ENGINE=MyISAM AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `recommandation`
--

INSERT INTO `recommandation` (`id_recommandation`, `client_recommandation`, `technicien_recommandation`, `reference_recommandation`, `texte_recommandation`, `date_saisie_recommandation`) VALUES
(1, 1, 1, 'REC-001', 'Excellent technicien, très professionnel et ponctuel. A réparé mon lave-linge en moins de 2h.', '2025-02-03 10:00:00'),
(2, 2, 2, 'REC-002', 'Très compétent en informatique, a sauvé toutes mes données. Je recommande chaudement.', '2025-02-04 14:00:00'),
(3, 3, 3, 'REC-003', 'Super travail sur ma climatisation. Il a même nettoyé tout le système gratuitement.', '2025-02-06 09:00:00'),
(4, 4, 4, 'REC-004', 'Plombier réactif et efficace. La fuite est réparée et les conseils étaient top.', '2025-02-07 11:00:00'),
(5, 5, 5, 'REC-005', 'Électricien très sérieux. Il a trouvé la panne rapidement et m\'a donné des conseils pour sécuriser mon installation.', '2025-02-08 16:00:00'),
(6, 6, 6, 'REC-006', 'Génial pour la tondeuse ! Maintenant elle démarre au quart de tour. Merci !', '2025-02-09 10:30:00'),
(7, 7, 7, 'REC-007', 'Mécanicien moto hors pair. Il m\'a expliqué chaque étape de la réparation. Très honnête.', '2025-02-10 15:00:00'),
(8, 8, 8, 'REC-008', 'Écran iPhone changé en 1h, qualité parfaite. Je reviendrai pour ma tablette.', '2025-02-11 12:00:00'),
(9, 9, 9, 'REC-009', 'Serrurier d\'urgence venu en 20min. Travail propre, prix correct. Sauveur !', '2025-02-12 09:30:00'),
(10, 10, 10, 'REC-010', 'Menuisier très doux. Meuble monté parfaitement, finition irréprochable.', '2025-02-13 14:00:00'),
(11, 11, 11, 'REC-011', 'Réparation lave-vaisselle rapide. Il avait les pièces sur lui. Très pro.', '2025-02-14 11:00:00'),
(12, 12, 12, 'REC-012', 'Le spécialiste du réseau ! Plus aucune coupure depuis son passage.', '2025-02-15 17:00:00'),
(13, 13, 13, 'REC-013', 'Un champion des PAC. Chaudière réglée parfaitement pour l\'hiver. Je le garde précieusement.', '2025-02-16 09:00:00'),
(14, 14, 14, 'REC-014', 'WC débouché en 15min. Propre, efficace, pas cher. Que demander de plus ?', '2025-02-17 10:00:00'),
(15, 15, 15, 'REC-015', 'Tableau électrique refait à neuf. Plus aucune coupure. Installation aux normes.', '2025-02-18 16:30:00'),
(16, 16, 16, 'REC-016', 'Tronçonneuse comme neuve. Un vrai professionnel de la motoculture.', '2025-02-19 11:00:00'),
(17, 17, 17, 'REC-017', 'Moto révisée à prix doux. Il connaît son sujet sur le bout des doigts.', '2025-02-20 14:00:00'),
(18, 18, 18, 'REC-018', 'iPad réparé rapidement. Il m\'a même aidé à récupérer mes photos. Merci !', '2025-02-21 09:00:00'),
(19, 19, 19, 'REC-019', 'Urgence serrurerie à 22h. Il est venu sans sourciller. Je recommande vivement.', '2025-02-22 10:00:00'),
(20, 20, 20, 'REC-020', 'Mon placard coulisse parfaitement maintenant. Excellent bricoleur.', '2025-02-23 15:00:00'),
(21, 21, 1, 'REC-021', 'Lave-linge réparé en une semaine incluant la commande de pièces. Très réactif.', '2025-02-25 09:00:00'),
(22, 22, 2, 'REC-022', 'PC réparé en 48h. Il m\'a même upgradé la RAM pour le même prix. Top !', '2025-02-26 11:30:00'),
(23, 23, 3, 'REC-023', 'Clim réparée juste avant la canicule. Un ange ce technicien.', '2025-02-27 14:00:00'),
(24, 24, 4, 'REC-024', 'Chauffe-eau changé en une demi-journée. Propre et bien rangé après.', '2025-02-28 10:00:00'),
(25, 25, 5, 'REC-025', 'Disjoncteur trouvé et changé. Il a vérifié toute l\'installation. Rassurant.', '2025-03-01 16:00:00'),
(26, 26, 6, 'REC-026', 'Tondeuse réparée en atelier. Délai respecté. Il m\'a prêté une autre tondeuse.', '2025-03-02 09:00:00'),
(27, 27, 7, 'REC-027', 'Moto comme neuve après la révision. Un professionnel attentionné.', '2025-03-03 14:30:00'),
(28, 28, 8, 'REC-028', 'Huawei réparé en 2h. Écran d\'origine, prix très correct.', '2025-03-04 11:00:00'),
(29, 29, 9, 'REC-029', 'Installation serrure A2P. Il m\'a conseillé le meilleur rapport sécurité/prix.', '2025-03-05 10:00:00'),
(30, 30, 10, 'REC-030', 'Étagères posées impeccablement. Niveau, bien fixées. Je l\'appellerai pour la cuisine.', '2025-03-06 15:00:00'),
(31, 1, 2, 'REC-031', 'Mon frère m\'a recommandé ce technicien pour mon PC. Très bon service !', '2025-03-07 09:00:00'),
(32, 2, 3, 'REC-032', 'Clim réparée chez mes parents. Très satisfaits aussi.', '2025-03-08 11:00:00'),
(33, 3, 4, 'REC-033', 'Plombier efficace. Je le conseille à tous mes voisins.', '2025-03-09 14:00:00'),
(34, 4, 5, 'REC-034', 'Électricien sérieux. Il est venu un dimanche pour une urgence.', '2025-03-10 10:30:00'),
(35, 5, 6, 'REC-035', 'Matériel de jardin réparé. Il donne même des conseils d\'entretien.', '2025-03-11 09:00:00'),
(36, 31, 7, 'REC-036', 'Grand merci à ce mécano pour avoir révisé ma moto avant mon road-trip. Zéro souci !', '2025-03-12 16:00:00'),
(37, 32, 8, 'REC-037', 'Smartphone réparé rapidement. Je recommande pour l\'iPhone.', '2025-03-13 10:00:00'),
(38, 33, 9, 'REC-038', 'Serrurerie au top. Intervention rapide et discrète.', '2025-03-14 11:30:00'),
(39, 34, 10, 'REC-039', 'Excellent menuisier. Travail soigné. Je l\'ai pris pour toute ma maison.', '2025-03-15 14:00:00'),
(40, 35, 11, 'REC-040', 'Réparation de four parfaitement réalisée. Pièces d\'origine.', '2025-03-16 09:00:00'),
(41, 36, 12, 'REC-041', 'Réseau réparé, plus de perte de signal. Très compétent en informatique.', '2025-03-17 15:00:00'),
(42, 37, 13, 'REC-042', 'Très bon technicien en chauffage. Je le recommande les yeux fermés.', '2025-03-18 10:00:00'),
(43, 38, 14, 'REC-043', 'Rapide, efficace, propre. Il a même nettoyé après lui. Plombier exemplaire.', '2025-03-19 09:30:00'),
(44, 39, 15, 'REC-044', 'Installation électrique neuve. Travail conforme aux normes.', '2025-03-20 14:00:00'),
(45, 40, 16, 'REC-045', 'Débroussailleuse réparée. Tarif très correct.', '2025-03-21 11:00:00'),
(46, 41, 17, 'REC-046', 'Mécano moto compétent et à l\'écoute. Je reviendrai.', '2025-03-22 16:00:00'),
(47, 42, 18, 'REC-047', 'Samsung Galaxy réparé. Délai tenu, prix annoncé respecté.', '2025-03-23 10:00:00'),
(48, 43, 19, 'REC-048', 'Serrure changée. Maintenant la porte ferme parfaitement.', '2025-03-24 09:00:00'),
(49, 44, 20, 'REC-049', 'Fenêtre réparée. Il a refait toute la menuiserie. Impeccable.', '2025-03-25 14:30:00'),
(50, 45, 1, 'REC-050', 'Encore une réparation de lave-linge parfaite. Mon technicien favori !', '2025-03-26 10:00:00'),
(51, 1, 77, 'REC_2026052401271298', 'TEST', '2026-05-24 01:27:12');

-- --------------------------------------------------------

--
-- Structure de la table `specialite`
--

DROP TABLE IF EXISTS `specialite`;
CREATE TABLE IF NOT EXISTS `specialite` (
  `id_sepecialite` bigint NOT NULL AUTO_INCREMENT,
  `reference_spcialite` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `libelle_specialite` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `etat_specialite` tinyint DEFAULT NULL,
  PRIMARY KEY (`id_sepecialite`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `specialite`
--

INSERT INTO `specialite` (`id_sepecialite`, `reference_spcialite`, `libelle_specialite`, `etat_specialite`) VALUES
(1, 'SP-001', 'Électroménager', 1),
(2, 'SP-002', 'Informatique & Multimédia', 1),
(3, 'SP-003', 'Climatisation & Chauffage', 1),
(4, 'SP-004', 'Plomberie', 1),
(5, 'SP-005', 'Électricité générale', 1),
(6, 'SP-006', 'Jardinage & Motoculture', 1),
(7, 'SP-007', 'Véhicules & Motos', 1),
(8, 'SP-008', 'Téléphonie & Tablettes', 1),
(9, 'SP-009', 'Serrurerie', 1),
(10, 'SP-010', 'Menuiserie', 1);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

DROP TABLE IF EXISTS `utilisateur`;
CREATE TABLE IF NOT EXISTS `utilisateur` (
  `id_utilisateur` bigint NOT NULL AUTO_INCREMENT,
  `sepecialite_technicien_utilisateur` bigint DEFAULT NULL,
  `reference_utilisateur` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nom_utilisateur` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `prenom_utilisateur` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo_utilisateur` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_naissance_utilisateur` date DEFAULT NULL,
  `code_postal_utilisateur` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile_utilisateur` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_utilisateur` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adresse_technicien_utilisateur` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `map_technicien_utilisateur` longtext COLLATE utf8mb4_unicode_ci,
  `services_technicien_utilisateur` longtext COLLATE utf8mb4_unicode_ci,
  `nrc_technicien_utilisateur` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `na_technicien_utilisateur` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nif_technicien_utilisateur` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rib_technicien_utilisateur` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ccp_technicien_utilisateur` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `login_utilisateur` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password_utilisateur` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_inscription_utilisateur` datetime DEFAULT NULL,
  `date_connexion_utilisateur` datetime DEFAULT NULL,
  `date_fin_bannissement_utilisateur` datetime DEFAULT NULL,
  `type_utilisateur` tinyint DEFAULT NULL,
  `etat_utilisateur` tinyint DEFAULT NULL,
  PRIMARY KEY (`id_utilisateur`),
  KEY `FK_specialite_ayant_des_techniciens` (`sepecialite_technicien_utilisateur`)
) ENGINE=MyISAM AUTO_INCREMENT=94 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id_utilisateur`, `sepecialite_technicien_utilisateur`, `reference_utilisateur`, `nom_utilisateur`, `prenom_utilisateur`, `photo_utilisateur`, `date_naissance_utilisateur`, `code_postal_utilisateur`, `mobile_utilisateur`, `email_utilisateur`, `adresse_technicien_utilisateur`, `map_technicien_utilisateur`, `services_technicien_utilisateur`, `nrc_technicien_utilisateur`, `na_technicien_utilisateur`, `nif_technicien_utilisateur`, `rib_technicien_utilisateur`, `ccp_technicien_utilisateur`, `login_utilisateur`, `password_utilisateur`, `date_inscription_utilisateur`, `date_connexion_utilisateur`, `date_fin_bannissement_utilisateur`, `type_utilisateur`, `etat_utilisateur`) VALUES
(1, NULL, 'CLT-001', 'Laurent', 'Sophie', NULL, NULL, '75001', '0623456701', 'sophie.laurent@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'client001', '123456', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(2, NULL, 'CLT-002', 'Blanchard', 'Thomas', NULL, NULL, '69001', '0623456702', 'thomas.blanchard@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'thomas.blanchard', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(3, NULL, 'CLT-003', 'Guerin', 'Julie', NULL, NULL, '13001', '0623456703', 'julie.guerin@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'julie.guerin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(4, NULL, 'CLT-004', 'Morin', 'Nicolas', NULL, NULL, '44000', '0623456704', 'nicolas.morin@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'nicolas.morin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(5, NULL, 'CLT-005', 'Perrin', 'Camille', NULL, NULL, '33000', '0623456705', 'camille.perrin@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'camille.perrin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(6, NULL, 'CLT-006', 'Roussel', 'Alexandre', NULL, NULL, '59000', '0623456706', 'alexandre.roussel@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'alexandre.roussel', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(7, NULL, 'CLT-007', 'Vidal', 'Élodie', NULL, NULL, '67000', '0623456707', 'elodie.vidal@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'elodie.vidal', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(8, NULL, 'CLT-008', 'Baron', 'Romain', NULL, NULL, '31000', '0623456708', 'romain.baron@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'romain.baron', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(9, NULL, 'CLT-009', 'Renard', 'Marine', NULL, NULL, '06000', '0623456709', 'marine.renard@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'marine.renard', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(10, NULL, 'CLT-010', 'Gauthier', 'Jérémy', NULL, NULL, '14000', '0623456710', 'jeremy.gauthier@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'jeremy.gauthier', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(11, NULL, 'CLT-011', 'Moulin', 'Laura', NULL, NULL, '51100', '0623456711', 'laura.moulin@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'laura.moulin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(12, NULL, 'CLT-012', 'Andre', 'Maxime', NULL, NULL, '76600', '0623456712', 'maxime.andre@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'maxime.andre', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(13, NULL, 'CLT-013', 'Lemaire', 'Pauline', NULL, NULL, '57000', '0623456713', 'pauline.lemaire@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pauline.lemaire', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(14, NULL, 'CLT-014', 'Colin', 'Hugo', NULL, NULL, '21000', '0623456714', 'hugo.colin@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'hugo.colin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(15, NULL, 'CLT-015', 'Garnier', 'Manon', NULL, NULL, '49100', '0623456715', 'manon.garnier@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'manon.garnier', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(16, NULL, 'CLT-016', 'Lemoine', 'Antoine', NULL, NULL, '80000', '0623456716', 'antoine.lemoine@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'antoine.lemoine', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(17, NULL, 'CLT-017', 'Remy', 'Chloé', NULL, NULL, '34000', '0623456717', 'chloe.remy@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'chloe.remy', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(18, NULL, 'CLT-018', 'Leclerc', 'Baptiste', NULL, NULL, '29200', '0623456718', 'baptiste.leclerc@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'baptiste.leclerc', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(19, NULL, 'CLT-019', 'Fabre', 'Clémence', NULL, NULL, '63100', '0623456719', 'clemence.fabre@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'clemence.fabre', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(20, NULL, 'CLT-020', 'Marchand', 'Quentin', NULL, NULL, '72000', '0623456720', 'quentin.marchand@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'quentin.marchand', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(21, NULL, 'CLT-021', 'Dupont', 'Valentin', NULL, NULL, '88100', '0623456721', 'valentin.dupont@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'valentin.dupont', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(22, NULL, 'CLT-022', 'Lebrun', 'Ophélie', NULL, NULL, '42000', '0623456722', 'ophelie.lebrun@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ophelie.lebrun', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(23, NULL, 'CLT-023', 'Riviere', 'Romain', NULL, NULL, '83000', '0623456723', 'romain.riviere@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'romain.riviere', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(24, NULL, 'CLT-024', 'Delmas', 'Léa', NULL, NULL, '45100', '0623456724', 'lea.delmas@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'lea.delmas', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(25, NULL, 'CLT-025', 'Clement', 'Mathis', NULL, NULL, '68100', '0623456725', 'mathis.clement@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mathis.clement', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(26, NULL, 'CLT-026', 'Brun', 'Emma', NULL, NULL, '74000', '0623456726', 'emma.brun@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'emma.brun', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(27, NULL, 'CLT-027', 'Deschamps', 'Lucas', NULL, NULL, '77000', '0623456727', 'lucas.deschamps@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'lucas.deschamps', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(28, NULL, 'CLT-028', 'Morel', 'Sarah', NULL, NULL, '35000', '0623456728', 'sarah.morel@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'sarah.morel', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(29, NULL, 'CLT-029', 'Julien', 'Enzo', NULL, NULL, '86000', '0623456729', 'enzo.julien@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'enzo.julien', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(30, NULL, 'CLT-030', 'Giraud', 'Louise', NULL, NULL, '10000', '0623456730', 'louise.giraud@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'louise.giraud', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(31, NULL, 'CLT-031', 'Rey', 'Hugo', NULL, NULL, '84000', '0623456731', 'hugo.rey@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'hugo.rey', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(32, NULL, 'CLT-032', 'Barbier', 'Léa', NULL, NULL, '88000', '0623456732', 'lea.barbier@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'lea.barbier', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(33, NULL, 'CLT-033', 'Blot', 'Tom', NULL, NULL, '18000', '0623456733', 'tom.blot@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tom.blot', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(34, NULL, 'CLT-034', 'Fernandez', 'Sofia', NULL, NULL, '30000', '0623456734', 'sofia.fernandez@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'sofia.fernandez', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(35, NULL, 'CLT-035', 'Lopez', 'Lucas', NULL, NULL, '37000', '0623456735', 'lucas.lopez@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'lucas.lopez', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(36, NULL, 'CLT-036', 'Fontaine', 'Inès', NULL, NULL, '41000', '0623456736', 'ines.fontaine@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ines.fontaine', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(37, NULL, 'CLT-037', 'Philippe', 'Maxence', NULL, NULL, '43000', '0623456737', 'maxence.philippe@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'maxence.philippe', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(38, NULL, 'CLT-038', 'Legrand', 'Juliette', NULL, NULL, '52000', '0623456738', 'juliette.legrand@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'juliette.legrand', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(39, NULL, 'CLT-039', 'Martel', 'Gabriel', NULL, NULL, '54000', '0623456739', 'gabriel.martel@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'gabriel.martel', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(40, NULL, 'CLT-040', 'Noel', 'Lola', NULL, NULL, '55000', '0623456740', 'lola.noel@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'lola.noel', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(41, NULL, 'CLT-041', 'Bouvier', 'Nathan', NULL, NULL, '62000', '0623456741', 'nathan.bouvier@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'nathan.bouvier', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(42, NULL, 'CLT-042', 'Charles', 'Chloé', NULL, NULL, '64000', '0623456742', 'chloe.charles@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'chloe.charles', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(43, NULL, 'CLT-043', 'Pons', 'Ethan', NULL, NULL, '65000', '0623456743', 'ethan.pons@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ethan.pons', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(44, NULL, 'CLT-044', 'Vaillant', 'Zoé', NULL, NULL, '68000', '0623456744', 'zoe.vaillant@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'zoe.vaillant', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(45, NULL, 'CLT-045', 'Roger', 'Louis', NULL, NULL, '70000', '0623456745', 'louis.roger@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'louis.roger', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(46, NULL, 'CLT-046', 'Marty', 'Alice', NULL, NULL, '71000', '0623456746', 'alice.marty@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'alice.marty', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(47, NULL, 'CLT-047', 'Perez', 'Matteo', NULL, NULL, '72000', '0623456747', 'matteo.perez@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'matteo.perez', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(48, NULL, 'CLT-048', 'Schmitt', 'Jade', NULL, NULL, '73000', '0623456748', 'jade.schmitt@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'jade.schmitt', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(49, NULL, 'CLT-049', 'Weber', 'Mael', NULL, NULL, '75000', '0623456749', 'mael.weber@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mael.weber', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(50, NULL, 'CLT-050', 'Klein', 'Elena', NULL, NULL, '76000', '0623456750', 'elena.klein@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'elena.klein', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(51, NULL, 'CLT-051', 'Bruno', 'Jules', NULL, NULL, '80000', '0623456751', 'jules.bruno@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'jules.bruno', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(52, NULL, 'CLT-052', 'Henry', 'Mia', NULL, NULL, '81000', '0623456752', 'mia.henry@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'mia.henry', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(53, NULL, 'CLT-053', 'Adam', 'Raphael', NULL, NULL, '82000', '0623456753', 'raphael.adam@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'raphael.adam', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(54, NULL, 'CLT-054', 'Bertrand', 'Lina', NULL, NULL, '83000', '0623456754', 'lina.bertrand@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'lina.bertrand', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(55, NULL, 'CLT-055', 'Olivier', 'Paul', NULL, NULL, '84000', '0623456755', 'paul.olivier@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'paul.olivier', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(56, NULL, 'CLT-056', 'Masson', 'Anna', NULL, NULL, '85000', '0623456756', 'anna.masson@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'anna.masson', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(57, NULL, 'CLT-057', 'Gillet', 'Adam', NULL, NULL, '86000', '0623456757', 'adam.gillet@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'adam.gillet', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(58, NULL, 'CLT-058', 'Rolland', 'Léonie', NULL, NULL, '87000', '0623456758', 'leonie.rolland@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'leonie.rolland', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(59, NULL, 'CLT-059', 'Chevallier', 'Ethan', NULL, NULL, '88000', '0623456759', 'ethan.chevallier@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ethan.chevallier', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(60, NULL, 'CLT-060', 'Besson', 'Eva', NULL, NULL, '89000', '0623456760', 'eva.besson@email.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'eva.besson', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:23', NULL, NULL, 1, 1),
(61, 1, 'TECH-001', 'Martin', 'Pierre', NULL, NULL, '75001', '0612345601', 'pierre.martin@syanatech.com', '10 rue de Paris, 75001 Paris', NULL, 'Réparation électroménager toutes marques', '123456789', 'ART-001', 'NIF-001', NULL, NULL, 'pierre.martin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(62, 2, 'TECH-002', 'Dubois', 'Jean', NULL, NULL, '69001', '0612345602', 'jean.dubois@syanatech.com', '25 rue de Lyon, 69001 Lyon', NULL, 'Réparation PC, Mac, smartphones', '123456790', 'ART-002', 'NIF-002', NULL, NULL, 'jean.dubois', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(63, 3, 'TECH-003', 'Bernard', 'Michel', NULL, NULL, '13001', '0612345603', 'michel.bernard@syanatech.com', '5 rue de Marseille, 13001 Marseille', NULL, 'Installation et réparation clim', '123456791', 'ART-003', 'NIF-003', NULL, NULL, 'michel.bernard', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(64, 4, 'TECH-004', 'Thomas', 'André', NULL, NULL, '44000', '0612345604', 'andre.thomas@syanatech.com', '15 rue de Nantes, 44000 Nantes', NULL, 'Plomberie générale, fuites, chauffe-eau', '123456792', 'ART-004', 'NIF-004', NULL, NULL, 'andre.thomas', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(65, 5, 'TECH-005', 'Petit', 'Philippe', NULL, NULL, '33000', '0612345605', 'philippe.petit@syanatech.com', '8 rue de Bordeaux, 33000 Bordeaux', NULL, 'Électricité résidentielle et tertiaire', '123456793', 'ART-005', 'NIF-005', NULL, NULL, 'philippe.petit', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(66, 6, 'TECH-006', 'Robert', 'Nicolas', NULL, NULL, '59000', '0612345606', 'nicolas.robert@syanatech.com', '12 rue de Lille, 59000 Lille', NULL, 'Réparation tondeuses, tronçonneuses', '123456794', 'ART-006', 'NIF-006', NULL, NULL, 'nicolas.robert', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(67, 7, 'TECH-007', 'Richard', 'David', NULL, NULL, '67000', '0612345607', 'david.richard@syanatech.com', '20 rue de Strasbourg, 67000 Strasbourg', NULL, 'Mécanique moto et scooter', '123456795', 'ART-007', 'NIF-007', NULL, NULL, 'david.richard', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(68, 8, 'TECH-008', 'Durand', 'François', NULL, NULL, '31000', '0612345608', 'francois.durand@syanatech.com', '3 rue de Toulouse, 31000 Toulouse', NULL, 'Réparation iPhone, Samsung, Huawei', '123456796', 'ART-008', 'NIF-008', NULL, NULL, 'francois.durand', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(69, 9, 'TECH-009', 'Leroy', 'Patrick', NULL, NULL, '06000', '0612345609', 'patrick.leroy@syanatech.com', '7 rue de Nice, 06000 Nice', NULL, 'Ouverture de portes, changement de serrures', '123456797', 'ART-009', 'NIF-009', NULL, NULL, 'patrick.leroy', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(70, 10, 'TECH-010', 'Moreau', 'Christophe', NULL, NULL, '14000', '0612345610', 'christophe.moreau@syanatech.com', '18 rue de Caen, 14000 Caen', NULL, 'Meubles sur mesure, agencement', '123456798', 'ART-010', 'NIF-010', NULL, NULL, 'christophe.moreau', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(71, 1, 'TECH-011', 'Simon', 'Laurent', NULL, NULL, '51100', '0612345611', 'laurent.simon@syanatech.com', '22 rue de Reims, 51100 Reims', NULL, 'Réparation lave-linge, lave-vaisselle', '123456799', 'ART-011', 'NIF-011', NULL, NULL, 'laurent.simon', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(72, 2, 'TECH-012', 'Michel', 'Stéphane', NULL, NULL, '76600', '0612345612', 'stephane.michel@syanatech.com', '9 rue du Havre, 76600 Le Havre', NULL, 'Informatique, réseaux, dépannage à domicile', '123456800', 'ART-012', 'NIF-012', NULL, NULL, 'stephane.michel', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(73, 3, 'TECH-013', 'Lefebvre', 'Éric', NULL, NULL, '57000', '0612345613', 'eric.lefebvre@syanatech.com', '14 rue de Metz, 57000 Metz', NULL, 'PAC, climatisation réversible', '123456801', 'ART-013', 'NIF-013', NULL, NULL, 'eric.lefebvre', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(74, 4, 'TECH-014', 'Roux', 'Sébastien', NULL, NULL, '21000', '0612345614', 'sebastien.roux@sayanatech.com', '30 rue de Dijon, 21000 Dijon', NULL, 'Débouchage, installation sanitaire', '123456802', 'ART-014', 'NIF-014', NULL, NULL, 'sebastien.roux', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(75, 5, 'TECH-015', 'Girard', 'Olivier', NULL, NULL, '49100', '0612345615', 'olivier.girard@syanatech.com', '16 rue d\'Angers, 49100 Angers', NULL, 'Installation électrique, tableau, domotique', '123456803', 'ART-015', 'NIF-015', NULL, NULL, 'olivier.girard', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(76, 6, 'TECH-016', 'Boyer', 'Jérôme', NULL, NULL, '80000', '0612345616', 'jerome.boyer@syanatech.com', '27 rue d\'Amiens, 80000 Amiens', NULL, 'Matériel de jardin, débroussailleuses', '123456804', 'ART-016', 'NIF-016', NULL, NULL, 'jerome.boyer', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(77, 7, 'TECH-017', 'Garcia', 'Antonio', NULL, NULL, '34000', '0612345617', 'antonio.garcia@syanatech.com', '11 rue de Montpellier, 34000 Montpellier', NULL, 'Mécanique auto, diagnostic électronique', '123456805', 'ART-017', 'NIF-017', NULL, NULL, 'technicien', '123456', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(78, 8, 'TECH-018', 'Rodriguez', 'Manuel', NULL, NULL, '29200', '0612345618', 'manuel.rodriguez@syanatech.com', '4 rue de Brest, 29200 Brest', NULL, 'Réparation smartphones, tablettes', '123456806', 'ART-018', 'NIF-018', NULL, NULL, 'manuel.rodriguez', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(79, 9, 'TECH-019', 'Fournier', 'Pascal', NULL, NULL, '63100', '0612345619', 'pascal.fournier@syanatech.com', '19 rue de Clermont, 63100 Clermont-Ferrand', NULL, 'Serrurerie d\'urgence, blindage porte', '123456807', 'ART-019', 'NIF-019', NULL, NULL, 'pascal.fournier', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(80, 10, 'TECH-020', 'Lambert', 'Thierry', NULL, NULL, '72000', '0612345620', 'thierry.lambert@syanatech.com', '33 rue du Mans, 72000 Le Mans', NULL, 'Agencement bois, parquet, menuiserie', '123456808', 'ART-020', 'NIF-020', NULL, NULL, 'thierry.lambert', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(81, 1, 'TECH-021', 'Bonnet', 'Alain', NULL, NULL, '88100', '0612345621', 'alain.bonnet@syanatech.com', '6 rue de Saint-Dié, 88100 Saint-Dié', NULL, 'SAV électroménager, pièces détachées', '123456809', 'ART-021', 'NIF-021', NULL, NULL, 'alain.bonnet', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(82, 2, 'TECH-022', 'François', 'Cédric', NULL, NULL, '42000', '0612345622', 'cedric.francois@syanatech.com', '17 rue de Saint-Étienne, 42000 Saint-Étienne', NULL, 'Maintenance informatique entreprises', '123456810', 'ART-022', 'NIF-022', NULL, NULL, 'cedric.francois', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(83, 3, 'TECH-023', 'Martinez', 'Javier', NULL, NULL, '83000', '0612345623', 'javier.martinez@syanatech.com', '23 rue de Toulon, 83000 Toulon', NULL, 'Climatisation, pompe à chaleur', '123456811', 'ART-023', 'NIF-023', NULL, NULL, 'javier.martinez', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(84, 4, 'TECH-024', 'Lefevre', 'Arnaud', NULL, NULL, '45100', '0612345624', 'arnaud.lefevre@syanatech.com', '29 rue d\'Orléans, 45100 Orléans', NULL, 'Plomberie, chauffage', '123456812', 'ART-024', 'NIF-024', NULL, NULL, 'arnaud.lefevre', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(85, 5, 'TECH-025', 'Mercier', 'Romain', NULL, NULL, '68100', '0612345625', 'romain.mercier@syanatech.com', '2 rue de Mulhouse, 68100 Mulhouse', NULL, 'Électricien certifié', '123456813', 'ART-025', 'NIF-025', NULL, NULL, 'romain.mercier', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(86, 6, 'TECH-026', 'Blanc', 'Grégory', NULL, NULL, '74000', '0612345626', 'gregory.blanc@syanatech.com', '13 rue d\'Annecy, 74000 Annecy', NULL, 'Matériel espaces verts', '123456814', 'ART-026', 'NIF-026', NULL, NULL, 'gregory.blanc', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(87, 7, 'TECH-027', 'Garnier', 'Alexandre', NULL, NULL, '77000', '0612345627', 'alexandre.garnier@sayanatech.com', '35 rue de Melun, 77000 Melun', NULL, 'Entretien moto, scooter', '123456815', 'ART-027', 'NIF-027', NULL, NULL, 'alexandre.garnier', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(88, 8, 'TECH-028', 'Chevalier', 'Yann', NULL, NULL, '35000', '0612345628', 'yann.chevalier@sayanatech.com', '21 rue de Rennes, 35000 Rennes', NULL, 'Réparation téléphone, déverrouillage', '123456816', 'ART-028', 'NIF-028', NULL, NULL, 'yann.chevalier', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(89, 9, 'TECH-029', 'Robin', 'Damien', NULL, NULL, '86000', '0612345629', 'damien.robin@sayanatech.com', '24 rue de Poitiers, 86000 Poitiers', NULL, 'Installation porte blindée', '123456817', 'ART-029', 'NIF-029', NULL, NULL, 'damien.robin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(90, 10, 'TECH-030', 'Faure', 'Mathieu', NULL, NULL, '10000', '0612345630', 'mathieu.faure@sayanatech.com', '28 rue de Troyes, 10000 Troyes', NULL, 'Meubles en kit, agencement', '123456818', 'ART-030', 'NIF-030', NULL, NULL, 'mathieu.faure', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:34', NULL, NULL, 2, 1),
(91, NULL, 'ADM-2024-001', 'ADMIN', 'Super', NULL, NULL, NULL, NULL, 'super.admin@syanatech.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'admin1', '123456', '2026-05-17 15:31:46', NULL, NULL, 3, 1),
(92, NULL, 'ADM-2024-002', 'ADMIN', 'Tech', NULL, NULL, NULL, NULL, 'tech.admin@syanatech.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'techadmin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:46', NULL, NULL, 3, 1),
(93, NULL, 'ADM-2024-003', 'ADMIN', 'Support', NULL, NULL, NULL, NULL, 'support.admin@syanatech.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'supportadmin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-17 15:31:46', NULL, NULL, 3, 1);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
