-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 11 juin 2026 à 03:45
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
-- Base de données : `gestion_bourses`
--

DELIMITER $$
--
-- Procédures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `creer_reclamation` (IN `p_etudiant_id` INT, IN `p_type` VARCHAR(50), IN `p_titre` VARCHAR(200), IN `p_description` TEXT, IN `p_fichier` VARCHAR(255))   BEGIN
  DECLARE v_numero VARCHAR(20);
  SET v_numero = CONCAT('REC-', YEAR(NOW()), '-', LPAD(p_etudiant_id, 3, '0'));
  INSERT INTO reclamation (numero_reclamation, etudiant_id, type_reclamation, titre, description, fichier_justificatif, statut)
  VALUES (v_numero, p_etudiant_id, p_type, p_titre, p_description, p_fichier, 'en_attente');
  END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `modifier_statur` (IN `p_reclamation_id` INT, IN `p_nouveau_statut` VARCHAR(50), IN `p_action_par` INT, IN `p_remarque` TEXT)   BEGIN
  DECLARE v_ancien_statut VARCHAR(50);
  SELECT statut INTO v_ancien_statut
  FROM reclamation WHERE id = p_reclamation_id;
  UPDATE reclamation
  SET statut = p_nouveau_statut,
  date_traitement = NOW()
  WHERE id = p_reclamation_id;
  INSERT INTO historique_statuts
  (reclamation_id, action_par, ancien_statut, nouveau_statut, remarque)
  VALUES (p_reclamation_id, p_action_par, v_ancien_statut, p_nouveau_statut, p_remarque);
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `obtenir_reclamations_etudiant` (IN `p_id_etudiant` INT)   BEGIN
  SELECT r.numero_reclamation, r.titre,
  r.titre_reclamation, r.statut,
  r.date_depot, r.date_traitement
  FROM reclamation r
  WHERE r.etudiant_id = p_etudiant_id
  ORDER BY r.date_depot DESC;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Structure de la table `historique_statuts`
--

CREATE TABLE `historique_statuts` (
  `id` int(11) NOT NULL,
  `reclamation_id` int(11) NOT NULL,
  `action_par` int(11) NOT NULL,
  `ancien_statut` varchar(50) DEFAULT NULL,
  `nouveau_statut` varchar(50) NOT NULL,
  `remarque` text DEFAULT NULL,
  `date_action` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `historique_statuts`
--

INSERT INTO `historique_statuts` (`id`, `reclamation_id`, `action_par`, `ancien_statut`, `nouveau_statut`, `remarque`, `date_action`) VALUES
(1, 1, 2, 'en_attente', 'validee', 'Reclamation validee apres verification', '2026-06-10 03:36:11');

-- --------------------------------------------------------

--
-- Structure de la table `reclamation`
--

CREATE TABLE `reclamation` (
  `id` int(11) NOT NULL,
  `numero_reclamation` varchar(20) NOT NULL,
  `etudiant_id` int(11) NOT NULL,
  `type_reclamation` enum('contestation_montant','retard_paiement','erreur_administrative','autre') NOT NULL,
  `titre` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `fichier_justificatif` varchar(255) DEFAULT NULL,
  `statut` enum('en_attente','validee','transmise','rejetee','cloturee') DEFAULT 'en_attente',
  `remarque_interne` text DEFAULT NULL,
  `data_depot` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_traitement` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `reclamation`
--

INSERT INTO `reclamation` (`id`, `numero_reclamation`, `etudiant_id`, `type_reclamation`, `titre`, `description`, `fichier_justificatif`, `statut`, `remarque_interne`, `data_depot`, `data_traitement`) VALUES
(1, 'REC-2026-001', 1, 'retard_paiement', 'Retard de paiement bourse', 'Bourse janvier non versee', NULL, 'en_attente', NULL, '2026-06-10 03:36:11', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `role` enum('etudiant','chef') NOT NULL,
  `universite` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `last_login` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `type_piece` enum('cni','passeport','carte_etudiant','autre') DEFAULT NULL,
  `num_piece_identite` varchar(50) DEFAULT NULL,
  `adresse` text DEFAULT NULL,
  `date_naissance` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `email`, `nom`, `prenom`, `telephone`, `role`, `universite`, `is_active`, `last_login`, `created_at`, `updated_at`, `type_piece`, `num_piece_identite`, `adresse`, `date_naissance`) VALUES
(1, 'bob@unchk.edu.sn', 'Diallo', 'Bob', '0601020304', 'etudiant', 'Universite Numerique Cheikh Amadou Kane', 1, NULL, '2026-06-10 03:36:09', '2026-06-10 03:36:09', 'cni', 'CNI123456', 'Dakar', '2000-05-15'),
(2, 'alice@unchk.edu.sn', 'Camara', 'Alice', '0605060708', 'chef', 'Universite Numerique Cheikh Amadou Kane', 1, NULL, '2026-06-10 03:36:09', '2026-06-10 03:36:09', 'cni', 'CNI789012', 'Dakar', '1985-03-20');

-- --------------------------------------------------------

--
-- Doublure de structure pour la vue `vue_historique_complet`
-- (Voir ci-dessous la vue réelle)
--
CREATE TABLE `vue_historique_complet` (
`date_action` timestamp
,`ancien_statut` varchar(50)
,`nouveau_statut` varchar(50)
,`remarque` text
,`nom` varchar(50)
,`prenom` varchar(50)
,`numero_reclamation` varchar(20)
);

-- --------------------------------------------------------

--
-- Doublure de structure pour la vue `vue_reclamations_en_attente`
-- (Voir ci-dessous la vue réelle)
--
CREATE TABLE `vue_reclamations_en_attente` (
`numero_reclamation` varchar(20)
,`titre` varchar(200)
,`nom` varchar(50)
,`prenom` varchar(50)
,`email` varchar(100)
);

-- --------------------------------------------------------

--
-- Doublure de structure pour la vue `vue_reclamations_par_statut`
-- (Voir ci-dessous la vue réelle)
--
CREATE TABLE `vue_reclamations_par_statut` (
`statut` enum('en_attente','validee','transmise','rejetee','cloturee')
,`nombre` bigint(21)
);

-- --------------------------------------------------------

--
-- Doublure de structure pour la vue `vue_reclemations_par_statut`
-- (Voir ci-dessous la vue réelle)
--
CREATE TABLE `vue_reclemations_par_statut` (
`statut` enum('en_attente','validee','transmise','rejetee','cloturee')
,`nombre` bigint(21)
);

-- --------------------------------------------------------

--
-- Structure de la vue `vue_historique_complet`
--
DROP TABLE IF EXISTS `vue_historique_complet`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vue_historique_complet`  AS SELECT `h`.`date_action` AS `date_action`, `h`.`ancien_statut` AS `ancien_statut`, `h`.`nouveau_statut` AS `nouveau_statut`, `h`.`remarque` AS `remarque`, `u`.`nom` AS `nom`, `u`.`prenom` AS `prenom`, `r`.`numero_reclamation` AS `numero_reclamation` FROM ((`historique_statuts` `h` join `users` `u` on(`h`.`action_par` = `u`.`id`)) join `reclamation` `r` on(`h`.`reclamation_id` = `r`.`id`)) ;

-- --------------------------------------------------------

--
-- Structure de la vue `vue_reclamations_en_attente`
--
DROP TABLE IF EXISTS `vue_reclamations_en_attente`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vue_reclamations_en_attente`  AS SELECT `r`.`numero_reclamation` AS `numero_reclamation`, `r`.`titre` AS `titre`, `u`.`nom` AS `nom`, `u`.`prenom` AS `prenom`, `u`.`email` AS `email` FROM (`reclamation` `r` join `users` `u` on(`r`.`etudiant_id` = `u`.`id`)) WHERE `r`.`statut` = 'en_attente' ;

-- --------------------------------------------------------

--
-- Structure de la vue `vue_reclamations_par_statut`
--
DROP TABLE IF EXISTS `vue_reclamations_par_statut`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vue_reclamations_par_statut`  AS SELECT `reclamation`.`statut` AS `statut`, count(0) AS `nombre` FROM `reclamation` GROUP BY `reclamation`.`statut` ;

-- --------------------------------------------------------

--
-- Structure de la vue `vue_reclemations_par_statut`
--
DROP TABLE IF EXISTS `vue_reclemations_par_statut`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vue_reclemations_par_statut`  AS SELECT `reclamation`.`statut` AS `statut`, count(0) AS `nombre` FROM `reclamation` GROUP BY `reclamation`.`statut` ;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `historique_statuts`
--
ALTER TABLE `historique_statuts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reclamation_id` (`reclamation_id`),
  ADD KEY `action_par` (`action_par`);

--
-- Index pour la table `reclamation`
--
ALTER TABLE `reclamation`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero_reclamation` (`numero_reclamation`),
  ADD KEY `etudiant_id` (`etudiant_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `historique_statuts`
--
ALTER TABLE `historique_statuts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `reclamation`
--
ALTER TABLE `reclamation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `historique_statuts`
--
ALTER TABLE `historique_statuts`
  ADD CONSTRAINT `historique_statuts_ibfk_1` FOREIGN KEY (`reclamation_id`) REFERENCES `reclamation` (`id`),
  ADD CONSTRAINT `historique_statuts_ibfk_2` FOREIGN KEY (`action_par`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `reclamation`
--
ALTER TABLE `reclamation`
  ADD CONSTRAINT `reclamation_ibfk_1` FOREIGN KEY (`etudiant_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
