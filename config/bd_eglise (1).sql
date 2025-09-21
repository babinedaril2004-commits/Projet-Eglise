-- phpMyAdmin SQL Dump
-- version 4.7.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le :  Dim 21 sep. 2025 à 14:59
-- Version du serveur :  5.7.17
-- Version de PHP :  5.6.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données :  `bd_eglise`
--

-- --------------------------------------------------------

--
-- Structure de la table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` text NOT NULL,
  `announcement_type` enum('general','urgent','event','spiritual') NOT NULL DEFAULT 'general',
  `is_public` tinyint(1) NOT NULL DEFAULT '1',
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `content`, `announcement_type`, `is_public`, `start_date`, `end_date`, `created_by`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Réunion des jeunes', 'Tous les jeunes sont invités à la réunion du samedi à 16h.', 'general', 1, NULL, NULL, 1, 1, '2025-09-20 16:38:05', '2025-09-20 16:38:05'),
(2, 'Collecte spéciale', 'Collecte pour les œuvres caritatives de la paroisse.', 'general', 1, NULL, NULL, 1, 1, '2025-09-20 16:38:05', '2025-09-20 16:38:05');

-- --------------------------------------------------------

--
-- Structure de la table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text,
  `event_type` enum('messe','mariage','bapteme','funerailles','retraite','concert','reunion') NOT NULL,
  `event_date` datetime NOT NULL,
  `location` varchar(200) DEFAULT NULL,
  `responsible_id` int(11) DEFAULT NULL,
  `max_participants` int(11) DEFAULT NULL,
  `is_public` tinyint(1) NOT NULL DEFAULT '1',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `events`
--

INSERT INTO `events` (`id`, `title`, `description`, `event_type`, `event_date`, `location`, `responsible_id`, `max_participants`, `is_public`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Messe dominicale', 'Messe du dimanche', 'messe', '2025-01-26 10:00:00', 'Église Saint Étienne', 1, NULL, 1, 1, '2025-09-20 16:38:05', '2025-09-20 16:38:05'),
(2, 'Concert de louange', 'Concert de la chorale', 'concert', '2025-02-02 19:00:00', 'Salle paroissiale', 4, NULL, 1, 1, '2025-09-20 16:38:05', '2025-09-20 16:38:05');

-- --------------------------------------------------------

--
-- Structure de la table `finances`
--

CREATE TABLE `finances` (
  `id` int(11) NOT NULL,
  `member_id` int(11) DEFAULT NULL,
  `transaction_type` enum('don','cotisation','collecte','depense') NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `description` text,
  `category` varchar(100) DEFAULT NULL,
  `transaction_date` date NOT NULL,
  `payment_method` enum('especes','cheque','virement','carte') DEFAULT NULL,
  `reference` varchar(100) DEFAULT NULL,
  `is_anonymous` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `groups`
--

CREATE TABLE `groups` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text,
  `group_type` enum('chorale','catechese','cevb','jeunes','adultes','enfants') NOT NULL,
  `leader_id` int(11) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `groups`
--

INSERT INTO `groups` (`id`, `name`, `description`, `group_type`, `leader_id`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Chorale Saint Étienne', 'Chorale paroissiale', 'chorale', 4, 1, '2025-09-20 16:38:05', '2025-09-20 16:38:05'),
(2, 'Catéchèse des enfants', 'Catéchisme pour les 7-12 ans', 'catechese', 3, 1, '2025-09-20 16:38:05', '2025-09-20 16:38:05'),
(3, 'CEVB', 'Conseil Évangélique de Vie Baptismale', 'cevb', 2, 1, '2025-09-20 16:38:05', '2025-09-20 16:38:05');

-- --------------------------------------------------------

--
-- Structure de la table `group_members`
--

CREATE TABLE `group_members` (
  `id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `role_in_group` varchar(50) DEFAULT NULL,
  `joined_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `members`
--

CREATE TABLE `members` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `address` text,
  `member_type` enum('fidele','pretre','catechiste','choriste','cevb','benevole') NOT NULL DEFAULT 'fidele',
  `baptism_date` date DEFAULT NULL,
  `confirmation_date` date DEFAULT NULL,
  `marriage_date` date DEFAULT NULL,
  `notes` text,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `members`
--

INSERT INTO `members` (`id`, `user_id`, `first_name`, `last_name`, `email`, `phone`, `birth_date`, `address`, `member_type`, `baptism_date`, `confirmation_date`, `marriage_date`, `notes`, `is_active`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Père', 'André', 'pere.andre@eglise.com', NULL, NULL, NULL, 'pretre', NULL, NULL, NULL, NULL, 1, '2025-09-20 16:38:05', '2025-09-20 16:38:05'),
(2, NULL, 'Marie', 'Dubois', 'marie.dubois@email.com', NULL, NULL, NULL, 'fidele', NULL, NULL, NULL, NULL, 1, '2025-09-20 16:38:05', '2025-09-20 16:38:05'),
(3, NULL, 'Jean', 'Martin', 'jean.martin@email.com', NULL, NULL, NULL, 'catechiste', NULL, NULL, NULL, NULL, 1, '2025-09-20 16:38:05', '2025-09-20 16:38:05'),
(4, NULL, 'Sophie', 'Durand', 'sophie.durand@email.com', NULL, NULL, NULL, 'choriste', NULL, NULL, NULL, NULL, 1, '2025-09-20 16:38:05', '2025-09-20 16:38:05'),
(10, 13, 'mazo', 'secretaire', 'secretairemazo@mail.com', '', NULL, NULL, 'fidele', NULL, NULL, NULL, NULL, 1, '2025-09-21 00:33:20', '2025-09-21 00:33:20');

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `replied_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `sacraments`
--

CREATE TABLE `sacraments` (
  `id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `sacrament_type` enum('bapteme','confirmation','mariage','funerailles','premiere_communion') NOT NULL,
  `sacrament_date` date NOT NULL,
  `officiant_id` int(11) DEFAULT NULL,
  `location` varchar(200) DEFAULT NULL,
  `witnesses` text,
  `notes` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','secretaire','pretre','fidele') NOT NULL DEFAULT 'fidele',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'admin@eglise.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1, '2025-09-20 16:38:05', '2025-09-20 16:38:05'),
(2, 'secretaire@eglise.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'secretaire', 1, '2025-09-20 16:38:05', '2025-09-20 16:38:05'),
(11, 'goly@mail.com', '$2y$10$Ujux0Nrm5CUXg5mafon6teM9MKHEG8fIHC5MIuQkvquHHJgLQLS1W', 'fidele', 1, '2025-09-21 00:28:27', '2025-09-21 00:28:27'),
(4, 'eliechawarman@mail.com', '$2y$10$uLLKc1XSItohBjVjpGkVheEIWjsetMd7Jf3eZKb3yaUQ6n5W8PX12', 'admin', 1, '2025-09-20 22:02:46', '2025-09-20 22:02:46'),
(8, 'moimeme@mail.com', '$2y$10$yQ3I/Dw.vvt0SauTIBIYDOUyk0oM3Z57JsBmukonthqoJILREK036', 'fidele', 1, '2025-09-21 00:15:15', '2025-09-21 00:15:15'),
(9, 'secretaire01@mail.com', '$2y$10$WuCWnpFHvVATmNGoDSL2w.AQ7439rpCAeCf6OhMha.0C1R5RGTS/W', 'fidele', 1, '2025-09-21 00:16:24', '2025-09-21 00:16:24'),
(10, 'Matthieu77@mail.com', '$2y$10$.HBdZrdUQHh72Vp7vO1QKuxsy/HgXRGH8wVmwLgDbhMrAdnt0QtL6', 'fidele', 1, '2025-09-21 00:21:34', '2025-09-21 00:21:34'),
(12, 'jeanvincent226@gmail.com', '$2y$10$Q2.ExBcigVZAnFunCdykzu3byB.RXAJFF94/36ysLZy.n/boVRy6e', 'fidele', 1, '2025-09-21 00:31:00', '2025-09-21 00:31:00'),
(13, 'secretairemazo@mail.com', '$2y$10$KzQfdmC5n45k4EEqoU.SNu0vo8Q.CBWzMv.g4vVnVb8suUo9BbFra', 'fidele', 1, '2025-09-21 00:33:20', '2025-09-21 00:33:20');

-- --------------------------------------------------------

--
-- Structure de la table `user_sessions`
--

CREATE TABLE `user_sessions` (
  `id` varchar(128) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `expires_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `user_sessions`
--

INSERT INTO `user_sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `expires_at`, `created_at`) VALUES
('6513efcc02b39818d15b9a4377ca55b5', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 01:47:11', '2025-09-20 22:47:11'),
('i0bch6np17t15k936vvp39ton0', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 01:56:48', '2025-09-20 22:56:48'),
('kf1g89mftnjboqu9annoa48lb7', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 01:57:25', '2025-09-20 22:57:25'),
('3ilmce7lvckagqd660h7conoe7', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 02:18:49', '2025-09-20 23:18:49'),
('lofas9khmnk5kvf3frv4ekkq25', 8, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 13:47:22', '2025-09-21 10:47:22'),
('ejl9qil1hktbm82dqg1vmutk31', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 13:51:04', '2025-09-21 10:51:04'),
('oav9qltd21cs21qgqcv5pdc7c3', 8, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 14:58:18', '2025-09-21 11:58:18'),
('monpj0usg851o108dmmgj27aj1', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 15:02:33', '2025-09-21 12:02:33'),
('2l37iggo4q9mlsrhusjgb3vbl6', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 15:23:25', '2025-09-21 12:23:25'),
('a9p197nstv8emlhhbik0pkfjn1', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 15:23:51', '2025-09-21 12:23:51'),
('7ku5if7vog87jiu5fck57qt742', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 15:34:45', '2025-09-21 12:34:45'),
('fudtfct7j2om0lb9i7sdjcfam1', 13, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-09-21 15:52:28', '2025-09-21 12:52:28');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_announcements_user` (`created_by`),
  ADD KEY `idx_announcements_active` (`is_active`),
  ADD KEY `idx_announcements_dates` (`start_date`,`end_date`);

--
-- Index pour la table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_events_responsible` (`responsible_id`),
  ADD KEY `idx_events_date` (`event_date`),
  ADD KEY `idx_events_type` (`event_type`);

--
-- Index pour la table `finances`
--
ALTER TABLE `finances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_finances_member` (`member_id`),
  ADD KEY `idx_finances_date` (`transaction_date`),
  ADD KEY `idx_finances_type` (`transaction_type`);

--
-- Index pour la table `groups`
--
ALTER TABLE `groups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_groups_leader` (`leader_id`);

--
-- Index pour la table `group_members`
--
ALTER TABLE `group_members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_group_member` (`group_id`,`member_id`),
  ADD KEY `fk_group_members_member` (`member_id`);

--
-- Index pour la table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_members_user` (`user_id`),
  ADD KEY `idx_members_type` (`member_type`),
  ADD KEY `idx_members_active` (`is_active`);

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `sacraments`
--
ALTER TABLE `sacraments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_sacraments_member` (`member_id`),
  ADD KEY `fk_sacraments_officiant` (`officiant_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user_sessions_user` (`user_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT pour la table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT pour la table `finances`
--
ALTER TABLE `finances`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT pour la table `groups`
--
ALTER TABLE `groups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT pour la table `group_members`
--
ALTER TABLE `group_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT pour la table `members`
--
ALTER TABLE `members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT pour la table `sacraments`
--
ALTER TABLE `sacraments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
