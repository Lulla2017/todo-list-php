-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:8889
-- Généré le : mer. 12 août 2026 à 13:58
-- Version du serveur : 8.0.40
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `todo_list_php`
--

-- --------------------------------------------------------

--
-- Structure de la table `collaborateurs`
--

CREATE TABLE `collaborateurs` (
  `id_collaborateur` int UNSIGNED NOT NULL,
  `nom_affichage` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_creation` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `collaborateurs`
--

INSERT INTO `collaborateurs` (`id_collaborateur`, `nom_affichage`, `email`, `date_creation`) VALUES
(1, 'Virginie', NULL, '2026-08-12 14:55:32');

-- --------------------------------------------------------

--
-- Structure de la table `matieres`
--

CREATE TABLE `matieres` (
  `id_matiere` smallint UNSIGNED NOT NULL,
  `libelle` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `matieres`
--

INSERT INTO `matieres` (`id_matiere`, `libelle`) VALUES
(1, 'HTML/CSS'),
(2, 'JavaScript');

-- --------------------------------------------------------

--
-- Structure de la table `niveaux_competence`
--

CREATE TABLE `niveaux_competence` (
  `id_niveau_competence` tinyint UNSIGNED NOT NULL,
  `libelle` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `experience_requise` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ordre_niveau` tinyint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `niveaux_competence`
--

INSERT INTO `niveaux_competence` (`id_niveau_competence`, `libelle`, `description`, `experience_requise`, `ordre_niveau`) VALUES
(1, 'Debutant', 'Decouverte des concepts de base', '0-6 mois', 1),
(3, 'Intermediaire', 'Application pratique autonome', '1-2 ans', 3);

-- --------------------------------------------------------

--
-- Structure de la table `niveaux_difficulte`
--

CREATE TABLE `niveaux_difficulte` (
  `id_niveau_difficulte` tinyint UNSIGNED NOT NULL,
  `libelle` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `note` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ordre_niveau` tinyint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `niveaux_difficulte`
--

INSERT INTO `niveaux_difficulte` (`id_niveau_difficulte`, `libelle`, `note`, `ordre_niveau`) VALUES
(1, 'Facile', 'Niveau debutant - concepts de base', 1),
(2, 'Moyen', 'Niveau intermediaire - pratique reguliere', 2);

-- --------------------------------------------------------

--
-- Structure de la table `niveaux_difficulte_competence`
--

CREATE TABLE `niveaux_difficulte_competence` (
  `id_niveau_difficulte` tinyint UNSIGNED NOT NULL,
  `id_niveau_competence` tinyint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `niveaux_difficulte_competence`
--

INSERT INTO `niveaux_difficulte_competence` (`id_niveau_difficulte`, `id_niveau_competence`) VALUES
(1, 1),
(2, 3);

-- --------------------------------------------------------

--
-- Structure de la table `priorites`
--

CREATE TABLE `priorites` (
  `id_priorite` tinyint UNSIGNED NOT NULL,
  `libelle` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ordre_affichage` tinyint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `priorites`
--

INSERT INTO `priorites` (`id_priorite`, `libelle`, `ordre_affichage`) VALUES
(1, 'Important', 1),
(2, 'Haut', 2),
(3, 'Moyen', 3),
(4, 'Bas', 4),
(5, 'Non important', 5);

-- --------------------------------------------------------

--
-- Structure de la table `ressources`
--

CREATE TABLE `ressources` (
  `id_ressource` int UNSIGNED NOT NULL,
  `titre` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type_ressource` enum('lien','fichier') COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_creation` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `ressources`
--

INSERT INTO `ressources` (`id_ressource`, `titre`, `type_ressource`, `date_creation`) VALUES
(1, 'MDN - HTML', 'lien', '2026-08-12 14:55:32'),
(2, 'maquette-desktop.png', 'fichier', '2026-08-12 14:55:32');

-- --------------------------------------------------------

--
-- Structure de la table `ressources_fichiers`
--

CREATE TABLE `ressources_fichiers` (
  `id_ressource` int UNSIGNED NOT NULL,
  `nom_original` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `chemin_stockage` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `type_mime` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `ressources_fichiers`
--

INSERT INTO `ressources_fichiers` (`id_ressource`, `nom_original`, `chemin_stockage`, `type_mime`) VALUES
(2, 'maquette-desktop.png', '', 'image/png');

-- --------------------------------------------------------

--
-- Structure de la table `ressources_liens`
--

CREATE TABLE `ressources_liens` (
  `id_ressource` int UNSIGNED NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `ressources_liens`
--

INSERT INTO `ressources_liens` (`id_ressource`, `url`) VALUES
(1, 'https://developer.mozilla.org/fr/docs/Web/HTML');

-- --------------------------------------------------------

--
-- Structure de la table `sous_taches`
--

CREATE TABLE `sous_taches` (
  `id_sous_tache` int UNSIGNED NOT NULL,
  `id_tache` int UNSIGNED NOT NULL,
  `code_source` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bloc_todo` enum('ToDoA','ToDoB') COLLATE utf8mb4_unicode_ci NOT NULL,
  `libelle` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `commentaire` text COLLATE utf8mb4_unicode_ci,
  `ordre_affichage` tinyint UNSIGNED NOT NULL DEFAULT '1',
  `est_terminee` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `sous_taches`
--

INSERT INTO `sous_taches` (`id_sous_tache`, `id_tache`, `code_source`, `bloc_todo`, `libelle`, `commentaire`, `ordre_affichage`, `est_terminee`) VALUES
(1, 1, 'A1', 'ToDoA', 'Structure HTML', 'Creer la structure semantique', 1, 0),
(2, 1, 'B1', 'ToDoB', 'Styles CSS', 'Appliquer les styles responsive', 2, 0);

-- --------------------------------------------------------

--
-- Structure de la table `statuts_tache`
--

CREATE TABLE `statuts_tache` (
  `id_statut_tache` tinyint UNSIGNED NOT NULL,
  `libelle` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ordre_affichage` tinyint UNSIGNED NOT NULL,
  `est_terminal` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `statuts_tache`
--

INSERT INTO `statuts_tache` (`id_statut_tache`, `libelle`, `ordre_affichage`, `est_terminal`) VALUES
(1, 'Nouvelle tache', 1, 0),
(2, 'Conception', 2, 0),
(3, 'En cours', 3, 0),
(4, 'Bloque', 4, 0),
(5, 'En attente de validation', 5, 0),
(6, 'Termine', 6, 1),
(7, 'Archive', 7, 1);

-- --------------------------------------------------------

--
-- Structure de la table `taches`
--

CREATE TABLE `taches` (
  `id_tache` int UNSIGNED NOT NULL,
  `libelle` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_creation` datetime NOT NULL,
  `date_modification` datetime NOT NULL,
  `date_completion` datetime DEFAULT NULL,
  `temps_passe_minutes` smallint UNSIGNED NOT NULL DEFAULT '0',
  `id_collaborateur` int UNSIGNED NOT NULL,
  `id_priorite` tinyint UNSIGNED NOT NULL,
  `id_statut_tache` tinyint UNSIGNED NOT NULL,
  `id_matiere` smallint UNSIGNED NOT NULL,
  `id_niveau_competence_requis` tinyint UNSIGNED NOT NULL,
  `id_niveau_difficulte` tinyint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `taches`
--

INSERT INTO `taches` (`id_tache`, `libelle`, `description`, `date_creation`, `date_modification`, `date_completion`, `temps_passe_minutes`, `id_collaborateur`, `id_priorite`, `id_statut_tache`, `id_matiere`, `id_niveau_competence_requis`, `id_niveau_difficulte`) VALUES
(1, 'TP HTML/CSS: Creation d\'une page web responsive', 'Creer une page web responsive en utilisant HTML5 et CSS3 (Flexbox / Grid).', '2025-10-01 10:00:00', '2026-08-12 15:14:17', NULL, 120, 1, 2, 3, 1, 1, 1);

-- --------------------------------------------------------

--
-- Structure de la table `taches_ressources`
--

CREATE TABLE `taches_ressources` (
  `id_tache` int UNSIGNED NOT NULL,
  `id_ressource` int UNSIGNED NOT NULL,
  `ordre_affichage` tinyint UNSIGNED NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `taches_ressources`
--

INSERT INTO `taches_ressources` (`id_tache`, `id_ressource`, `ordre_affichage`) VALUES
(1, 1, 1),
(1, 2, 2);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `collaborateurs`
--
ALTER TABLE `collaborateurs`
  ADD PRIMARY KEY (`id_collaborateur`),
  ADD UNIQUE KEY `uq_collaborateur_nom` (`nom_affichage`),
  ADD UNIQUE KEY `uq_collaborateur_email` (`email`);

--
-- Index pour la table `matieres`
--
ALTER TABLE `matieres`
  ADD PRIMARY KEY (`id_matiere`),
  ADD UNIQUE KEY `uq_matieres_libelle` (`libelle`);

--
-- Index pour la table `niveaux_competence`
--
ALTER TABLE `niveaux_competence`
  ADD PRIMARY KEY (`id_niveau_competence`),
  ADD UNIQUE KEY `uq_niveaux_competence_libelle` (`libelle`);

--
-- Index pour la table `niveaux_difficulte`
--
ALTER TABLE `niveaux_difficulte`
  ADD PRIMARY KEY (`id_niveau_difficulte`),
  ADD UNIQUE KEY `uq_niveaux_difficulte_libelle` (`libelle`);

--
-- Index pour la table `niveaux_difficulte_competence`
--
ALTER TABLE `niveaux_difficulte_competence`
  ADD PRIMARY KEY (`id_niveau_difficulte`,`id_niveau_competence`),
  ADD KEY `fk_ndc_competence` (`id_niveau_competence`);

--
-- Index pour la table `priorites`
--
ALTER TABLE `priorites`
  ADD PRIMARY KEY (`id_priorite`),
  ADD UNIQUE KEY `uq_priorites_libelle` (`libelle`);

--
-- Index pour la table `ressources`
--
ALTER TABLE `ressources`
  ADD PRIMARY KEY (`id_ressource`);

--
-- Index pour la table `ressources_fichiers`
--
ALTER TABLE `ressources_fichiers`
  ADD PRIMARY KEY (`id_ressource`);

--
-- Index pour la table `ressources_liens`
--
ALTER TABLE `ressources_liens`
  ADD PRIMARY KEY (`id_ressource`);

--
-- Index pour la table `sous_taches`
--
ALTER TABLE `sous_taches`
  ADD PRIMARY KEY (`id_sous_tache`),
  ADD UNIQUE KEY `uq_sous_taches_code` (`id_tache`,`code_source`,`bloc_todo`);

--
-- Index pour la table `statuts_tache`
--
ALTER TABLE `statuts_tache`
  ADD PRIMARY KEY (`id_statut_tache`),
  ADD UNIQUE KEY `uq_statuts_tache_libelle` (`libelle`);

--
-- Index pour la table `taches`
--
ALTER TABLE `taches`
  ADD PRIMARY KEY (`id_tache`),
  ADD KEY `idx_taches_collaborateur` (`id_collaborateur`),
  ADD KEY `idx_taches_priorite` (`id_priorite`),
  ADD KEY `idx_taches_statut` (`id_statut_tache`),
  ADD KEY `idx_taches_matiere` (`id_matiere`),
  ADD KEY `idx_taches_competence` (`id_niveau_competence_requis`),
  ADD KEY `idx_taches_difficulte` (`id_niveau_difficulte`),
  ADD KEY `idx_taches_diff_comp` (`id_niveau_difficulte`,`id_niveau_competence_requis`);

--
-- Index pour la table `taches_ressources`
--
ALTER TABLE `taches_ressources`
  ADD PRIMARY KEY (`id_tache`,`id_ressource`),
  ADD KEY `fk_tr_ressource` (`id_ressource`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `collaborateurs`
--
ALTER TABLE `collaborateurs`
  MODIFY `id_collaborateur` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `ressources`
--
ALTER TABLE `ressources`
  MODIFY `id_ressource` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `sous_taches`
--
ALTER TABLE `sous_taches`
  MODIFY `id_sous_tache` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `taches`
--
ALTER TABLE `taches`
  MODIFY `id_tache` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `niveaux_difficulte_competence`
--
ALTER TABLE `niveaux_difficulte_competence`
  ADD CONSTRAINT `fk_ndc_competence` FOREIGN KEY (`id_niveau_competence`) REFERENCES `niveaux_competence` (`id_niveau_competence`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ndc_difficulte` FOREIGN KEY (`id_niveau_difficulte`) REFERENCES `niveaux_difficulte` (`id_niveau_difficulte`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Contraintes pour la table `ressources_fichiers`
--
ALTER TABLE `ressources_fichiers`
  ADD CONSTRAINT `fk_fichier_parent` FOREIGN KEY (`id_ressource`) REFERENCES `ressources` (`id_ressource`) ON DELETE CASCADE;

--
-- Contraintes pour la table `ressources_liens`
--
ALTER TABLE `ressources_liens`
  ADD CONSTRAINT `fk_lien_parent` FOREIGN KEY (`id_ressource`) REFERENCES `ressources` (`id_ressource`) ON DELETE CASCADE;

--
-- Contraintes pour la table `sous_taches`
--
ALTER TABLE `sous_taches`
  ADD CONSTRAINT `fk_sous_taches_tache` FOREIGN KEY (`id_tache`) REFERENCES `taches` (`id_tache`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `taches`
--
ALTER TABLE `taches`
  ADD CONSTRAINT `fk_taches_collaborateurs` FOREIGN KEY (`id_collaborateur`) REFERENCES `collaborateurs` (`id_collaborateur`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_taches_compatibilite` FOREIGN KEY (`id_niveau_difficulte`,`id_niveau_competence_requis`) REFERENCES `niveaux_difficulte_competence` (`id_niveau_difficulte`, `id_niveau_competence`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_taches_competence` FOREIGN KEY (`id_niveau_competence_requis`) REFERENCES `niveaux_competence` (`id_niveau_competence`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_taches_difficulte` FOREIGN KEY (`id_niveau_difficulte`) REFERENCES `niveaux_difficulte` (`id_niveau_difficulte`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_taches_matiere` FOREIGN KEY (`id_matiere`) REFERENCES `matieres` (`id_matiere`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_taches_priorite` FOREIGN KEY (`id_priorite`) REFERENCES `priorites` (`id_priorite`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_taches_statut` FOREIGN KEY (`id_statut_tache`) REFERENCES `statuts_tache` (`id_statut_tache`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Contraintes pour la table `taches_ressources`
--
ALTER TABLE `taches_ressources`
  ADD CONSTRAINT `fk_tr_ressource` FOREIGN KEY (`id_ressource`) REFERENCES `ressources` (`id_ressource`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_tr_tache` FOREIGN KEY (`id_tache`) REFERENCES `taches` (`id_tache`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
