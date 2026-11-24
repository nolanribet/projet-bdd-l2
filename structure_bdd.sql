-- phpMyAdmin SQL Dump
-- version 5.2.1deb1+deb12u1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:3306
-- Généré le : mar. 24 nov. 2026 à 18:51
-- Version du serveur : 10.11.19-MariaDB-0+deb12u1
-- Version de PHP : 8.2.35

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `info306_tp_spi_gr4`
--

-- --------------------------------------------------------

--
-- Structure de la table `Activite`
--

CREATE TABLE `Activite` (
  `id_activite` int(11) NOT NULL,
  `nom` varchar(150) NOT NULL,
  `syllabus` varchar(2000) DEFAULT NULL,
  `nb_credits` int(11) NOT NULL DEFAULT 0,
  `id_periode` int(11) NOT NULL,
  `id_role` int(11) NOT NULL,
  `niveau_competence` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Commentaire`
--

CREATE TABLE `Commentaire` (
  `id_commentaire` int(11) NOT NULL,
  `date_heure` datetime NOT NULL DEFAULT current_timestamp(),
  `message` varchar(2000) NOT NULL,
  `id_etudiant` int(11) NOT NULL,
  `id_activite` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Competence`
--

CREATE TABLE `Competence` (
  `id_competence` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Enseignant`
--

CREATE TABLE `Enseignant` (
  `id_enseignant` int(11) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Enseigner`
--

CREATE TABLE `Enseigner` (
  `id_activite` int(11) NOT NULL,
  `id_competence` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Etudiant`
--

CREATE TABLE `Etudiant` (
  `id_etudiant` int(11) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `id_groupe` int(11) DEFAULT NULL,
  `id_statut` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Etudiant`
--

INSERT INTO `Etudiant` (`id_etudiant`, `prenom`, `nom`, `email`, `mot_de_passe`, `id_groupe`, `id_statut`) VALUES
(4, 'julie', 'poiret', 'a.b@gmail.com', 'mdp', NULL, 1);

-- --------------------------------------------------------

--
-- Structure de la table `Groupe`
--

CREATE TABLE `Groupe` (
  `id_groupe` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `nb_credits` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Inscrire`
--

CREATE TABLE `Inscrire` (
  `id_groupe` int(11) NOT NULL,
  `id_session` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Maitrise`
--

CREATE TABLE `Maitrise` (
  `id_etudiant` int(11) NOT NULL,
  `id_competence` int(11) NOT NULL,
  `niveau_competence` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Niveau_competence`
--

CREATE TABLE `Niveau_competence` (
  `niveau_competence` int(11) NOT NULL,
  `couleur` varchar(100) NOT NULL,
  `icone` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Noter`
--

CREATE TABLE `Noter` (
  `id_etudiant` int(11) NOT NULL,
  `id_activite` int(11) NOT NULL,
  `note` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Periode`
--

CREATE TABLE `Periode` (
  `id_periode` int(11) NOT NULL,
  `titre` varchar(100) NOT NULL,
  `date_debut` datetime NOT NULL,
  `date_fin` datetime NOT NULL,
  `couleur` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Prend`
--

CREATE TABLE `Prend` (
  `id_enseignant` int(11) NOT NULL,
  `id_role` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Role`
--

CREATE TABLE `Role` (
  `id_role` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Salle`
--

CREATE TABLE `Salle` (
  `batiment` varchar(100) NOT NULL,
  `nb_ordis` int(11) NOT NULL DEFAULT 0,
  `num_salle` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Session`
--

CREATE TABLE `Session` (
  `id_session` int(11) NOT NULL,
  `date_heure` datetime NOT NULL,
  `id_activite` int(11) NOT NULL,
  `id_enseignant` int(11) NOT NULL,
  `batiment` varchar(100) NOT NULL,
  `num_salle` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `Statut`
--

CREATE TABLE `Statut` (
  `id_statut` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `couleur` varchar(100) NOT NULL,
  `icone` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `Statut`
--

INSERT INTO `Statut` (`id_statut`, `nom`, `couleur`, `icone`) VALUES
(1, 'En ligne', '#008000', 'online'),
(2, 'Hors ligne', '#FAFAFA', 'offline');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `Activite`
--
ALTER TABLE `Activite`
  ADD PRIMARY KEY (`id_activite`),
  ADD KEY `id_periode` (`id_periode`),
  ADD KEY `id_role` (`id_role`),
  ADD KEY `niveau_competence` (`niveau_competence`);

--
-- Index pour la table `Commentaire`
--
ALTER TABLE `Commentaire`
  ADD PRIMARY KEY (`id_commentaire`),
  ADD KEY `id_etudiant` (`id_etudiant`),
  ADD KEY `id_activite` (`id_activite`);

--
-- Index pour la table `Competence`
--
ALTER TABLE `Competence`
  ADD PRIMARY KEY (`id_competence`);

--
-- Index pour la table `Enseignant`
--
ALTER TABLE `Enseignant`
  ADD PRIMARY KEY (`id_enseignant`);

--
-- Index pour la table `Enseigner`
--
ALTER TABLE `Enseigner`
  ADD PRIMARY KEY (`id_activite`,`id_competence`),
  ADD KEY `id_competence` (`id_competence`);

--
-- Index pour la table `Etudiant`
--
ALTER TABLE `Etudiant`
  ADD PRIMARY KEY (`id_etudiant`),
  ADD KEY `Etudiant_ibfk_1` (`id_groupe`),
  ADD KEY `id_statut` (`id_statut`);

--
-- Index pour la table `Groupe`
--
ALTER TABLE `Groupe`
  ADD PRIMARY KEY (`id_groupe`);

--
-- Index pour la table `Inscrire`
--
ALTER TABLE `Inscrire`
  ADD PRIMARY KEY (`id_groupe`,`id_session`),
  ADD KEY `id_session` (`id_session`);

--
-- Index pour la table `Maitrise`
--
ALTER TABLE `Maitrise`
  ADD PRIMARY KEY (`id_etudiant`,`id_competence`),
  ADD KEY `id_competence` (`id_competence`),
  ADD KEY `niveau_competence` (`niveau_competence`);

--
-- Index pour la table `Niveau_competence`
--
ALTER TABLE `Niveau_competence`
  ADD PRIMARY KEY (`niveau_competence`);

--
-- Index pour la table `Noter`
--
ALTER TABLE `Noter`
  ADD PRIMARY KEY (`id_etudiant`,`id_activite`),
  ADD KEY `id_activite` (`id_activite`);

--
-- Index pour la table `Periode`
--
ALTER TABLE `Periode`
  ADD PRIMARY KEY (`id_periode`);

--
-- Index pour la table `Prend`
--
ALTER TABLE `Prend`
  ADD PRIMARY KEY (`id_enseignant`,`id_role`),
  ADD KEY `id_role` (`id_role`);

--
-- Index pour la table `Role`
--
ALTER TABLE `Role`
  ADD PRIMARY KEY (`id_role`);

--
-- Index pour la table `Salle`
--
ALTER TABLE `Salle`
  ADD PRIMARY KEY (`batiment`,`num_salle`);

--
-- Index pour la table `Session`
--
ALTER TABLE `Session`
  ADD PRIMARY KEY (`id_session`),
  ADD KEY `Session_ibfk_1` (`id_activite`),
  ADD KEY `Session_ibfk_2` (`id_enseignant`),
  ADD KEY `batiment` (`batiment`,`num_salle`);

--
-- Index pour la table `Statut`
--
ALTER TABLE `Statut`
  ADD PRIMARY KEY (`id_statut`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `Activite`
--
ALTER TABLE `Activite`
  MODIFY `id_activite` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Commentaire`
--
ALTER TABLE `Commentaire`
  MODIFY `id_commentaire` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Competence`
--
ALTER TABLE `Competence`
  MODIFY `id_competence` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Enseignant`
--
ALTER TABLE `Enseignant`
  MODIFY `id_enseignant` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Etudiant`
--
ALTER TABLE `Etudiant`
  MODIFY `id_etudiant` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `Groupe`
--
ALTER TABLE `Groupe`
  MODIFY `id_groupe` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Periode`
--
ALTER TABLE `Periode`
  MODIFY `id_periode` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Role`
--
ALTER TABLE `Role`
  MODIFY `id_role` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Session`
--
ALTER TABLE `Session`
  MODIFY `id_session` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `Statut`
--
ALTER TABLE `Statut`
  MODIFY `id_statut` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `Activite`
--
ALTER TABLE `Activite`
  ADD CONSTRAINT `Activite_ibfk_1` FOREIGN KEY (`id_periode`) REFERENCES `Periode` (`id_periode`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `Activite_ibfk_2` FOREIGN KEY (`id_role`) REFERENCES `Role` (`id_role`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `Activite_ibfk_3` FOREIGN KEY (`niveau_competence`) REFERENCES `Niveau_competence` (`niveau_competence`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `Commentaire`
--
ALTER TABLE `Commentaire`
  ADD CONSTRAINT `Commentaire_ibfk_1` FOREIGN KEY (`id_etudiant`) REFERENCES `Etudiant` (`id_etudiant`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `Commentaire_ibfk_2` FOREIGN KEY (`id_activite`) REFERENCES `Activite` (`id_activite`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `Enseigner`
--
ALTER TABLE `Enseigner`
  ADD CONSTRAINT `Enseigner_ibfk_1` FOREIGN KEY (`id_activite`) REFERENCES `Activite` (`id_activite`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `Enseigner_ibfk_2` FOREIGN KEY (`id_competence`) REFERENCES `Competence` (`id_competence`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `Etudiant`
--
ALTER TABLE `Etudiant`
  ADD CONSTRAINT `Etudiant_ibfk_1` FOREIGN KEY (`id_groupe`) REFERENCES `Groupe` (`id_groupe`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `Etudiant_ibfk_2` FOREIGN KEY (`id_statut`) REFERENCES `Statut` (`id_statut`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `Inscrire`
--
ALTER TABLE `Inscrire`
  ADD CONSTRAINT `Inscrire_ibfk_1` FOREIGN KEY (`id_groupe`) REFERENCES `Groupe` (`id_groupe`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `Inscrire_ibfk_2` FOREIGN KEY (`id_session`) REFERENCES `Session` (`id_session`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `Maitrise`
--
ALTER TABLE `Maitrise`
  ADD CONSTRAINT `Maitrise_ibfk_1` FOREIGN KEY (`id_etudiant`) REFERENCES `Etudiant` (`id_etudiant`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `Maitrise_ibfk_2` FOREIGN KEY (`id_competence`) REFERENCES `Competence` (`id_competence`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `Maitrise_ibfk_3` FOREIGN KEY (`niveau_competence`) REFERENCES `Niveau_competence` (`niveau_competence`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `Noter`
--
ALTER TABLE `Noter`
  ADD CONSTRAINT `Noter_ibfk_1` FOREIGN KEY (`id_etudiant`) REFERENCES `Etudiant` (`id_etudiant`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `Noter_ibfk_2` FOREIGN KEY (`id_activite`) REFERENCES `Activite` (`id_activite`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `Prend`
--
ALTER TABLE `Prend`
  ADD CONSTRAINT `Prend_ibfk_2` FOREIGN KEY (`id_role`) REFERENCES `Role` (`id_role`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `Prend_ibfk_3` FOREIGN KEY (`id_enseignant`) REFERENCES `Enseignant` (`id_enseignant`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `Session`
--
ALTER TABLE `Session`
  ADD CONSTRAINT `Session_ibfk_1` FOREIGN KEY (`id_activite`) REFERENCES `Activite` (`id_activite`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `Session_ibfk_2` FOREIGN KEY (`id_enseignant`) REFERENCES `Enseignant` (`id_enseignant`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `Session_ibfk_3` FOREIGN KEY (`batiment`,`num_salle`) REFERENCES `Salle` (`batiment`, `num_salle`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
