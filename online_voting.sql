-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 18, 2026 at 01:20 AM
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
-- Database: `online_voting`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `candidates`
--

CREATE TABLE `candidates` (
  `candidate_id` bigint(20) UNSIGNED NOT NULL,
  `election_id` bigint(20) UNSIGNED NOT NULL,
  `position_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` varchar(255) NOT NULL,
  `candidate_name` varchar(255) NOT NULL,
  `party_list` varchar(255) DEFAULT NULL,
  `status` enum('pending','active','approved') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `candidates`
--

INSERT INTO `candidates` (`candidate_id`, `election_id`, `position_id`, `student_id`, `candidate_name`, `party_list`, `status`, `created_at`, `updated_at`) VALUES
(15, 1, 1, '1', 'Christian Dave V. Ceda', 'BYTE', 'active', '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(16, 1, 2, '2', 'Erwina C. Tisbe', 'BYTE', 'active', '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(17, 1, 3, '3', 'Cyron Dagami', 'BYTE', 'active', '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(18, 1, 4, '4', 'Sophia Corsiga', 'BYTE', 'active', '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(19, 1, 5, '5', 'Vryx Lumaas', 'BYTE', 'active', '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(20, 1, 6, '6', 'Analie Ababat', 'BYTE', 'active', '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(21, 1, 7, '7', 'Ashley Laher', 'BYTE', 'active', '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(22, 1, 8, '8', 'Andrae Jomoc', 'BYTE', 'active', '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(23, 1, 8, '9', 'Oliver Loprez', 'BYTE', 'active', '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(24, 1, 9, '10', 'Shane Andrade', 'BYTE', 'active', '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(25, 1, 10, '11', 'Ronnel Mitra', 'BYTE', 'active', '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(26, 1, 11, '12', 'Jessica Mina', 'BYTE', 'active', '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(27, 1, 12, '13', 'El Cielo Yvonne Macapanas', 'BYTE', 'active', '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(28, 1, 13, '14', 'Mark Errol Salvacion Talacay', 'BYTE', 'active', '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(29, 1, 1, '15', 'Edrian Panteras', 'CONNECT', 'active', '2026-08-17 11:09:33', '2026-08-17 11:09:33'),
(30, 1, 2, '16', 'Althea Almedilla', 'CONNECT', 'active', '2026-08-17 11:09:33', '2026-08-17 11:09:33'),
(31, 1, 3, '17', 'Frances Ver Gaviola', 'CONNECT', 'active', '2026-08-17 11:09:33', '2026-08-17 11:09:33'),
(32, 1, 4, '18', 'Mae Garzota', 'CONNECT', 'active', '2026-08-17 11:09:33', '2026-08-17 11:09:33'),
(33, 1, 5, '19', 'Lyle Denver Ojeda', 'CONNECT', 'active', '2026-08-17 11:09:33', '2026-08-17 11:09:33'),
(34, 1, 6, '20', 'Roxann Lee Cahulogan', 'CONNECT', 'active', '2026-08-17 11:09:33', '2026-08-17 11:09:33'),
(35, 1, 7, '21', 'Hannah Jane Son', 'CONNECT', 'active', '2026-08-17 11:09:33', '2026-08-17 11:09:33'),
(36, 1, 8, '22', 'CJ A CAÑEDO', 'CONNECT', 'active', '2026-08-17 11:09:33', '2026-08-17 11:09:33'),
(37, 1, 8, '23', 'JARHEDS DEPABELADERO', 'CONNECT', 'active', '2026-08-17 11:09:33', '2026-08-17 11:09:33'),
(38, 1, 9, '24', 'Vanessa Jane Soreta', 'CONNECT', 'active', '2026-08-17 11:09:33', '2026-08-17 11:09:33'),
(39, 1, 10, '25', 'Renabelle Olazo', 'CONNECT', 'active', '2026-08-17 11:09:33', '2026-08-17 11:09:33'),
(40, 1, 11, '26', 'John Stephen Reas', 'CONNECT', 'active', '2026-08-17 11:09:33', '2026-08-17 11:09:33'),
(41, 1, 12, '27', 'Trisha Ruales', 'CONNECT', 'active', '2026-08-17 11:09:33', '2026-08-17 11:09:33'),
(42, 1, 13, '28', 'Jerald Carnalan', 'CONNECT', 'active', '2026-08-17 11:09:33', '2026-08-17 11:09:33'),
(43, 1, 8, '29', 'John Harry Aligado', 'INDEPENDENT', 'active', '2026-08-17 11:09:33', '2026-08-17 11:09:33'),
(44, 1, 13, '30', 'Ruby Ramos', 'INDEPENDENT', 'active', '2026-08-17 11:09:33', '2026-08-17 11:09:33');

-- --------------------------------------------------------

--
-- Table structure for table `elections`
--

CREATE TABLE `elections` (
  `election_id` bigint(20) UNSIGNED NOT NULL,
  `election_name` varchar(255) NOT NULL,
  `school_year` varchar(255) NOT NULL,
  `status` enum('active','upcoming','closed') NOT NULL DEFAULT 'upcoming',
  `start_at` datetime DEFAULT NULL,
  `end_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `elections`
--

INSERT INTO `elections` (`election_id`, `election_name`, `school_year`, `status`, `start_at`, `end_at`, `created_at`, `updated_at`) VALUES
(1, 'Election for 2026-2027', '2026-2027', 'closed', NULL, NULL, '2026-08-17 11:09:32', '2026-08-17 11:09:32');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_01_000001_create_elections_table', 1),
(5, '2026_01_01_000002_create_positions_table', 1),
(6, '2026_01_01_000003_create_candidates_table', 1),
(7, '2026_01_01_000004_create_votes_table', 1),
(8, '2026_01_01_000005_create_voters_table', 1),
(9, '2026_01_01_000006_create_settings_table', 1),
(10, '2026_01_01_000007_add_start_end_to_elections_table', 1),
(11, '2026_01_01_000008_add_party_list_to_candidates_table', 1),
(12, '2026_08_13_015722_add_name_and_department_to_users_table', 1),
(13, '2026_08_13_020108_add_last_login_to_users_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `positions`
--

CREATE TABLE `positions` (
  `position_id` bigint(20) UNSIGNED NOT NULL,
  `position_name` varchar(255) NOT NULL,
  `max_votes` int(11) NOT NULL DEFAULT 1,
  `position_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `positions`
--

INSERT INTO `positions` (`position_id`, `position_name`, `max_votes`, `position_order`, `created_at`, `updated_at`) VALUES
(1, 'President', 1, 0, '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(2, 'V-Pres Internal', 1, 0, '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(3, 'V-Pres External', 1, 0, '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(4, 'Secretary', 1, 0, '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(5, 'Treasurer', 1, 0, '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(6, 'Auditor', 1, 0, '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(7, 'PRO', 1, 0, '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(8, 'Peace Officer', 1, 0, '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(9, 'Business Manager', 1, 0, '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(10, '4th Year Representative', 1, 0, '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(11, '3rd Year Representative', 1, 0, '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(12, '2nd Year Representative', 1, 0, '2026-08-17 11:09:32', '2026-08-17 11:09:32'),
(13, '1st Year Representative', 1, 0, '2026-08-17 11:09:32', '2026-08-17 11:09:32');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('aghl8SvIWktywQuXlKSr4cJsWUZFRMtwUMNaJyzH', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTW1OeDIxN3lybTdldTlXWkVuYlVrcTRaV3BndTdxZllaNkxlTWdLRyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1786964417),
('sexhkw0hTeQyKNOwRceKAw2CyUcnBO3GWTsLVp8r', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.132.0 Chrome/148.0.7778.280 Electron/42.7.1 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNUlqN2g2T3JuMDFVQW4zd2JyTmtqV1V0V3A5TGVJSnltWmppYmpLOSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1786962758),
('TrV1kNmB2q17q9iedSlqmECXucimjDWT8z4tHxIJ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'YToxMDp7czo2OiJfdG9rZW4iO3M6NDA6IkZxOE54cTZVNkw3NEI1allVb1JFN2NCQnhCT090aXI2d3A0QmZlbnciO3M6NzoidXNlcl9pZCI7aToxO3M6NDoicm9sZSI7czo1OiJhZG1pbiI7czoxMDoic3R1ZGVudF9pZCI7czo1OiJhZG1pbiI7czoxMDoiZmlyc3RfbmFtZSI7czo2OiJTeXN0ZW0iO3M6OToibGFzdF9uYW1lIjtzOjEzOiJBZG1pbmlzdHJhdG9yIjtzOjQ6Im5hbWUiO3M6MjA6IlN5c3RlbSBBZG1pbmlzdHJhdG9yIjtzOjEwOiJsb2dpbl9jb2RlIjtzOjEzOiJBRE1JTjI5MjUyNjQ3IjtzOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czozNDoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluL3ZvdGVycyI7czo1OiJyb3V0ZSI7czoxODoiYWRtaW4udm90ZXJzLmluZGV4Ijt9fQ==', 1786965181);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `setting_id` bigint(20) UNSIGNED NOT NULL,
  `setting_name` varchar(255) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`setting_id`, `setting_name`, `setting_value`, `created_at`, `updated_at`) VALUES
(1, 'active_election', '0', '2026-08-13 02:37:58', '2026-08-17 10:36:53'),
(2, 'voting_control_status', 'active', '2026-08-13 02:48:00', '2026-08-13 02:48:23');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `student_id` varchar(255) DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'voter',
  `code` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `email` varchar(255) NOT NULL,
  `last_login` timestamp NULL DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `first_name`, `last_name`, `student_id`, `role`, `code`, `status`, `email`, `last_login`, `department`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'System Administrator', 'System', 'Administrator', 'admin', 'admin', 'admin29252647', 'active', 'admin@school.local', '2026-08-17 10:36:43', 'BSIT', NULL, '$2y$12$VuHRAusJEzxEiQPUJNE3hOWN0shwHf0dlKc8mcqUBhuyvuG7MYSnW', 'NfZS3yVjn1MCZrW9Jx7SiX986wbGnEFLkJSRSuPNNM9oVGvuc1PIMRmooMj6', '2026-08-12 17:57:42', '2026-08-17 10:36:43'),
(2, 'Voter - 2015-01-6486', '', '', '2015-01-6486', 'voter', NULL, 'voted', 'voter_2015016486@voter.local', '2026-08-17 10:37:43', NULL, NULL, '$2y$12$TWn4pZxctFHlRAnyd2ci5urxWDsG15s7GIMixPl5MDEQjmwbcauy6', NULL, '2026-08-13 16:42:35', '2026-08-17 10:37:43'),
(3, 'Voter - 2018-01-8336', '', '', '2018-01-8336', 'voter', NULL, 'pending', 'voter_2018018336@voter.local', '2026-08-14 07:05:37', NULL, NULL, '$2y$12$5nXSJ/vgOnKL6F2cXshmNu2C/aOl16KfTPKLSeHFIi6DtlOYph3B2', NULL, '2026-08-13 16:55:42', '2026-08-14 07:05:37'),
(4, 'Voter - 2018-01-8678', '', '', '2018-01-8678', 'voter', NULL, 'pending', 'voter_2018018678@voter.local', '2026-08-14 05:56:18', NULL, NULL, '$2y$12$jVDeSzLRQwqZLROMG93nj.E652lYWMwpQtiQ7U84AWXYl5TqNBLju', NULL, '2026-08-13 16:57:11', '2026-08-14 05:56:18');

-- --------------------------------------------------------

--
-- Table structure for table `voters`
--

CREATE TABLE `voters` (
  `voter_id` bigint(20) UNSIGNED NOT NULL,
  `department` varchar(100) NOT NULL DEFAULT 'BSIT',
  `student_id` varchar(50) NOT NULL,
  `code` varchar(50) DEFAULT NULL,
  `status` enum('pending','done','voted') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `voters`
--

INSERT INTO `voters` (`voter_id`, `department`, `student_id`, `code`, `status`, `created_at`) VALUES
(1, 'BSIT', '2015-01-6486', '23D-QDBE', 'pending', '2026-08-14 06:38:18'),
(2, 'BSIT', '2018-01-8336', 'T6H-QAXT', 'pending', '2026-08-14 06:38:18'),
(3, 'BSIT', '2018-01-8678', 'VBL-4NY0', 'pending', '2026-08-14 06:38:18'),
(4, 'BSIT', '2020-01-10680', '56H-FZ47', 'pending', '2026-08-14 06:38:18'),
(5, 'BSIT', '2020-01-10838', 'J7P-KRFE', 'pending', '2026-08-14 06:38:18'),
(6, 'BSIT', '2020-01-10873', 'H0G-XRGS', 'pending', '2026-08-14 06:38:18'),
(7, 'BSIT', '2021-01-11317', '6CO-DBS0', 'pending', '2026-08-14 06:38:18'),
(8, 'BSIT', '2021-01-11761', '04P-ZROS', 'pending', '2026-08-14 06:38:18'),
(9, 'BSIT', '2021-01-12177', 'M7D-YRYY', 'pending', '2026-08-14 06:38:18'),
(10, 'BSIT', '2021-01-1225', '1IC-0YAV', 'pending', '2026-08-14 06:38:18'),
(11, 'BSIT', '2021-01-12490', 'XJT-9Y87', 'pending', '2026-08-14 06:38:18'),
(12, 'BSIT', '2021-01-12546', 'QA4-KXV9', 'pending', '2026-08-14 06:38:18'),
(13, 'BSIT', '2021-01-12628', 'DVK-RYGK', 'pending', '2026-08-14 06:38:18'),
(14, 'BSIT', '2021-01-12723', 'H24-RB17', 'pending', '2026-08-14 06:38:18'),
(15, 'BSIT', '2021-01-12834', 'TLF-FZZL', 'pending', '2026-08-14 06:38:18'),
(16, 'BSIT', '2021-02-12861', 'W63-THJO', 'pending', '2026-08-14 06:38:18'),
(17, 'BSIT', '2021-02-12875', 'VTG-LNEY', 'pending', '2026-08-14 06:38:18'),
(18, 'BSIT', '2022-01-13061', 'I5X-G01U', 'pending', '2026-08-14 06:38:18'),
(19, 'BSIT', '2022-01-13080', 'XWS-SAI9', 'pending', '2026-08-14 06:38:18'),
(20, 'BSIT', '2022-01-13102', '4G4-RJ82', 'pending', '2026-08-14 06:38:18'),
(21, 'BSIT', '2022-01-13108', '01R-J3D3', 'pending', '2026-08-14 06:38:18'),
(22, 'BSIT', '2022-01-13114', 'J73-ANQ3', 'pending', '2026-08-14 06:38:18'),
(23, 'BSIT', '2022-01-13128', 'JXA-IZE9', 'pending', '2026-08-14 06:38:18'),
(24, 'BSIT', '2022-01-13135', 'UK3-IDJY', 'pending', '2026-08-14 06:38:18'),
(25, 'BSIT', '2022-01-13140', 'R4D-Y3H0', 'pending', '2026-08-14 06:38:18'),
(26, 'BSIT', '2022-01-13142', 'PL2-B3C3', 'pending', '2026-08-14 06:38:18'),
(27, 'BSIT', '2022-01-13143', 'Y62-U1RE', 'pending', '2026-08-14 06:38:18'),
(28, 'BSIT', '2022-01-13157', 'SVW-WAZW', 'pending', '2026-08-14 06:38:18'),
(29, 'BSIT', '2022-01-13159', 'GYK-2XKH', 'pending', '2026-08-14 06:38:18'),
(30, 'BSIT', '2022-01-13190', 'H6F-7MCD', 'pending', '2026-08-14 06:38:18'),
(31, 'BSIT', '2022-01-13194', 'AKP-EH9T', 'pending', '2026-08-14 06:38:18'),
(32, 'BSIT', '2022-01-13195', 'QEV-VALH', 'pending', '2026-08-14 06:38:18'),
(33, 'BSIT', '2022-01-13197', 'VA1-ZV43', 'pending', '2026-08-14 06:38:18'),
(34, 'BSIT', '2022-01-13212', 'XYB-Q9O1', 'pending', '2026-08-14 06:38:18'),
(35, 'BSIT', '2022-01-13513', 'K8X-NP28', 'pending', '2026-08-14 06:38:18'),
(36, 'BSIT', '2022-01-13734', 'VUK-TTW9', 'pending', '2026-08-14 06:38:18'),
(37, 'BSIT', '2022-01-13745', 'SP3-WGPV', 'pending', '2026-08-14 06:38:18'),
(38, 'BSIT', '2022-01-13797', 'E8B-8FY0', 'pending', '2026-08-14 06:38:18'),
(39, 'BSIT', '2022-01-13868', 'QFX-RX53', 'pending', '2026-08-14 06:38:18'),
(40, 'BSIT', '2022-01-14117', 'I5R-MTXL', 'pending', '2026-08-14 06:38:18'),
(41, 'BSIT', '2022-01-14176', 'GIF-AYR4', 'pending', '2026-08-14 06:38:18'),
(42, 'BSIT', '2022-01-14327', 'XSV-7QTZ', 'pending', '2026-08-14 06:38:18'),
(43, 'BSIT', '2022-01-14594', 'SF3-EO1P', 'pending', '2026-08-14 06:38:18'),
(44, 'BSIT', '2022-01-14628', 'F1L-V741', 'pending', '2026-08-14 06:38:18'),
(45, 'BSIT', '2022-01-14650', 'LVO-CB8O', 'pending', '2026-08-14 06:38:18'),
(46, 'BSIT', '2022-01-14663', 'BIJ-VQ9P', 'pending', '2026-08-14 06:38:18'),
(47, 'BSIT', '2022-01-14770', '8LX-4UPJ', 'pending', '2026-08-14 06:38:18'),
(48, 'BSIT', '2022-01-14942', 'S04-2NK4', 'pending', '2026-08-14 06:38:18'),
(49, 'BSIT', '2022-01-14952', 'MNF-C6P1', 'pending', '2026-08-14 06:38:18'),
(50, 'BSIT', '2022-02-15003', 'U8L-HDZA', 'pending', '2026-08-14 06:38:18'),
(51, 'BSIT', '2023-01-15051', 'ERU-75Y5', 'pending', '2026-08-14 06:38:18'),
(52, 'BSIT', '2023-01-15099', 'I5O-O0HP', 'pending', '2026-08-14 06:38:18'),
(53, 'BSIT', '2023-01-15103', 'ASO-5NYU', 'pending', '2026-08-14 06:38:18'),
(54, 'BSIT', '2023-01-15104', 'BEF-YZPC', 'pending', '2026-08-14 06:38:18'),
(55, 'BSIT', '2023-01-15105', '2FG-VSG2', 'pending', '2026-08-14 06:38:18'),
(56, 'BSIT', '2023-01-15106', 'PZH-TZOR', 'pending', '2026-08-14 06:38:18'),
(57, 'BSIT', '2023-01-15109', 'YJJ-FK9S', 'pending', '2026-08-14 06:38:18'),
(58, 'BSIT', '2023-01-15112', 'XFZ-ZVRK', 'pending', '2026-08-14 06:38:18'),
(59, 'BSIT', '2023-01-15113', 'BIJ-MS4D', 'pending', '2026-08-14 06:38:18'),
(60, 'BSIT', '2023-01-15114', '0T4-S4E5', 'pending', '2026-08-14 06:38:18'),
(61, 'BSIT', '2023-01-15115', 'KVW-X5FE', 'pending', '2026-08-14 06:38:18'),
(62, 'BSIT', '2023-01-15117', 'WQE-D8QP', 'pending', '2026-08-14 06:38:18'),
(63, 'BSIT', '2023-01-15167', '4V0-J94R', 'pending', '2026-08-14 06:38:18'),
(64, 'BSIT', '2023-01-15170', 'VCF-5K7V', 'pending', '2026-08-14 06:38:18'),
(65, 'BSIT', '2023-01-15175', 'J5S-37JY', 'pending', '2026-08-14 06:38:18'),
(66, 'BSIT', '2023-01-15179', 'QCG-D8QV', 'pending', '2026-08-14 06:38:18'),
(67, 'BSIT', '2023-01-15290', 'BLG-T88G', 'pending', '2026-08-14 06:38:18'),
(68, 'BSIT', '2023-01-15302', 'ZP9-27ZA', 'pending', '2026-08-14 06:38:18'),
(69, 'BSIT', '2023-01-15303', 'WEG-ALIL', 'pending', '2026-08-14 06:38:18'),
(70, 'BSIT', '2023-01-15322', 'IYF-XDOD', 'pending', '2026-08-14 06:38:18'),
(71, 'BSIT', '2023-01-15323', '6IW-HC1N', 'pending', '2026-08-14 06:38:18'),
(72, 'BSIT', '2023-01-15382', '89U-5G77', 'pending', '2026-08-14 06:38:18'),
(73, 'BSIT', '2023-01-15398', 'I4F-5FN3', 'pending', '2026-08-14 06:38:18'),
(74, 'BSIT', '2023-01-15424', 'C1H-OCUJ', 'pending', '2026-08-14 06:38:18'),
(75, 'BSIT', '2023-01-15425', 'TEG-5IXT', 'pending', '2026-08-14 06:38:18'),
(76, 'BSIT', '2023-01-15429', '7NG-HUJZ', 'pending', '2026-08-14 06:38:18'),
(77, 'BSIT', '2023-01-15490', 'BIB-HWPV', 'pending', '2026-08-14 06:38:18'),
(78, 'BSIT', '2023-01-15507', 'XM7-S6GB', 'pending', '2026-08-14 06:38:18'),
(79, 'BSIT', '2023-01-15555', 'VN3-KUBU', 'pending', '2026-08-14 06:38:18'),
(80, 'BSIT', '2023-01-15562', 'ET1-7AA7', 'pending', '2026-08-14 06:38:18'),
(81, 'BSIT', '2023-01-15579', 'MMZ-9XL3', 'pending', '2026-08-14 06:38:18'),
(82, 'BSIT', '2023-01-15589', '73S-6BRF', 'pending', '2026-08-14 06:38:18'),
(83, 'BSIT', '2023-01-15616', '4BS-L8QA', 'pending', '2026-08-14 06:38:18'),
(84, 'BSIT', '2023-01-15638', 'ZXD-IT7Y', 'pending', '2026-08-14 06:38:18'),
(85, 'BSIT', '2023-01-15640', 'DDJ-RJP6', 'pending', '2026-08-14 06:38:18'),
(86, 'BSIT', '2023-01-15646', 'KM5-CZF3', 'pending', '2026-08-14 06:38:18'),
(87, 'BSIT', '2023-01-15647', 'BM2-K3PI', 'pending', '2026-08-14 06:38:18'),
(88, 'BSIT', '2023-01-15648', 'OCN-3IWA', 'pending', '2026-08-14 06:38:18'),
(89, 'BSIT', '2023-01-15649', 'TMS-7MXT', 'pending', '2026-08-14 06:38:18'),
(90, 'BSIT', '2023-01-15652', 'UFY-T025', 'pending', '2026-08-14 06:38:18'),
(91, 'BSIT', '2023-01-15660', 'AG2-UBQ4', 'pending', '2026-08-14 06:38:18'),
(92, 'BSIT', '2023-01-15697', '50R-ZCLS', 'pending', '2026-08-14 06:38:18'),
(93, 'BSIT', '2023-01-15703', 'ZQ1-76B6', 'pending', '2026-08-14 06:38:18'),
(94, 'BSIT', '2023-01-15720', 'QJM-CWR7', 'pending', '2026-08-14 06:38:18'),
(95, 'BSIT', '2023-01-15754', '6PW-S6W0', 'pending', '2026-08-14 06:38:18'),
(96, 'BSIT', '2023-01-15758', 'T39-6F43', 'pending', '2026-08-14 06:38:18'),
(97, 'BSIT', '2023-01-15798', 'HF5-O1JW', 'pending', '2026-08-14 06:38:18'),
(98, 'BSIT', '2023-01-15811', '7PD-EQ16', 'pending', '2026-08-14 06:38:18'),
(99, 'BSIT', '2023-01-15823', 'NIU-N4F1', 'pending', '2026-08-14 06:38:18'),
(100, 'BSIT', '2023-01-15868', 'JVR-VOFI', 'pending', '2026-08-14 06:38:18'),
(101, 'BSIT', '2023-01-15900', '962-QOKS', 'pending', '2026-08-14 06:38:18'),
(102, 'BSIT', '2023-01-15929', 'GK5-I9LG', 'pending', '2026-08-14 06:38:18'),
(103, 'BSIT', '2023-02-15944', '5QW-AE6A', 'pending', '2026-08-14 06:38:18'),
(104, 'BSIT', '2024-01-15954', 'Q7C-DLZX', 'pending', '2026-08-14 06:38:18'),
(105, 'BSIT', '2024-01-15956', 'YXC-C8SE', 'pending', '2026-08-14 06:38:18'),
(106, 'BSIT', '2024-01-15957', '2BB-ZFAW', 'pending', '2026-08-14 06:38:18'),
(107, 'BSIT', '2024-01-15958', '9O2-9K6X', 'pending', '2026-08-14 06:38:18'),
(108, 'BSIT', '2024-01-15959', 'FKP-FTHL', 'pending', '2026-08-14 06:38:18'),
(109, 'BSIT', '2024-01-15961', 'V85-113F', 'pending', '2026-08-14 06:38:18'),
(110, 'BSIT', '2024-01-15962', 'PYJ-FT4R', 'pending', '2026-08-14 06:38:18'),
(111, 'BSIT', '2024-01-15983', '0M4-5B2I', 'pending', '2026-08-14 06:38:18'),
(112, 'BSIT', '2024-01-15984', 'P3I-768I', 'pending', '2026-08-14 06:38:18'),
(113, 'BSIT', '2024-01-15992', 'EMO-W6X7', 'pending', '2026-08-14 06:38:18'),
(114, 'BSIT', '2024-01-15993', 'ZN8-Y0R5', 'pending', '2026-08-14 06:38:18'),
(115, 'BSIT', '2024-01-16004', '00E-D98R', 'pending', '2026-08-14 06:38:18'),
(116, 'BSIT', '2024-01-16012', '9AU-CJ1J', 'pending', '2026-08-14 06:38:18'),
(117, 'BSIT', '2024-01-16016', '61M-4GA0', 'pending', '2026-08-14 06:38:18'),
(118, 'BSIT', '2024-01-16070', 'P0B-R48E', 'pending', '2026-08-14 06:38:18'),
(119, 'BSIT', '2024-01-16081', '8TW-OURH', 'pending', '2026-08-14 06:38:18'),
(120, 'BSIT', '2024-01-16087', 'P3I-EUAG', 'pending', '2026-08-14 06:38:18'),
(121, 'BSIT', '2024-01-16093', 'AJD-GIHC', 'pending', '2026-08-14 06:38:18'),
(122, 'BSIT', '2024-01-16125', 'V1R-IZYW', 'pending', '2026-08-14 06:38:18'),
(123, 'BSIT', '2024-01-16130', 'JCU-VOQF', 'pending', '2026-08-14 06:38:18'),
(124, 'BSIT', '2024-01-16162', 'NZ5-XGCR', 'pending', '2026-08-14 06:38:18'),
(125, 'BSIT', '2024-01-16165', 'A0W-YDQQ', 'pending', '2026-08-14 06:38:18'),
(126, 'BSIT', '2024-01-16170', 'XP0-KJN9', 'pending', '2026-08-14 06:38:18'),
(127, 'BSIT', '2024-01-16173', 'SN2-L171', 'pending', '2026-08-14 06:38:18'),
(128, 'BSIT', '2024-01-16188', 'VWY-LHWK', 'pending', '2026-08-14 06:38:18'),
(129, 'BSIT', '2024-01-16198', 'JDX-56GQ', 'pending', '2026-08-14 06:38:18'),
(130, 'BSIT', '2024-01-16201', '8BK-3GHO', 'pending', '2026-08-14 06:38:18'),
(131, 'BSIT', '2024-01-16280', 'GAK-7S2V', 'pending', '2026-08-14 06:38:18'),
(132, 'BSIT', '2024-01-16287', '8KW-7N27', 'pending', '2026-08-14 06:38:18'),
(133, 'BSIT', '2024-01-16329', '9AP-J9VR', 'pending', '2026-08-14 06:38:18'),
(134, 'BSIT', '2024-01-16330', 'DBR-DMS8', 'pending', '2026-08-14 06:38:18'),
(135, 'BSIT', '2024-01-16362', 'VJA-9N65', 'pending', '2026-08-14 06:38:18'),
(136, 'BSIT', '2024-01-16383', 'DFV-081A', 'pending', '2026-08-14 06:38:18'),
(137, 'BSIT', '2024-01-16409', '2I8-DXRY', 'pending', '2026-08-14 06:38:18'),
(138, 'BSIT', '2024-01-16423', 'YQW-LOIG', 'pending', '2026-08-14 06:38:18'),
(139, 'BSIT', '2024-01-16425', 'O3G-46LZ', 'pending', '2026-08-14 06:38:18'),
(140, 'BSIT', '2024-01-16432', 'Y0O-LJP2', 'pending', '2026-08-14 06:38:18'),
(141, 'BSIT', '2024-01-16439', 'SD7-DJ0X', 'pending', '2026-08-14 06:38:18'),
(142, 'BSIT', '2024-01-16453', '2C3-4SR1', 'pending', '2026-08-14 06:38:18'),
(143, 'BSIT', '2024-01-16461', 'B79-ITPG', 'pending', '2026-08-14 06:38:18'),
(144, 'BSIT', '2024-01-16472', '36P-S48P', 'pending', '2026-08-14 06:38:18'),
(145, 'BSIT', '2024-01-16474', 'NCX-MQ9Q', 'pending', '2026-08-14 06:38:18'),
(146, 'BSIT', '2024-01-16485', 'ADK-LQPP', 'pending', '2026-08-14 06:38:18'),
(147, 'BSIT', '2024-01-16486', '24I-IDFI', 'pending', '2026-08-14 06:38:18'),
(148, 'BSIT', '2024-01-16511', 'QTF-YYGY', 'pending', '2026-08-14 06:38:18'),
(149, 'BSIT', '2024-01-16552', 'JVW-X9RV', 'pending', '2026-08-14 06:38:18'),
(150, 'BSIT', '2024-01-16555', 'ZYG-SOYV', 'pending', '2026-08-14 06:38:18'),
(151, 'BSIT', '2024-01-16618', 'CEP-V66U', 'pending', '2026-08-14 06:38:18'),
(152, 'BSIT', '2024-01-16648', '7WG-3SXU', 'pending', '2026-08-14 06:38:18'),
(153, 'BSIT', '2024-01-16665', 'MTA-JJBW', 'pending', '2026-08-14 06:38:18'),
(154, 'BSIT', '2024-01-16669', '70W-JDMK', 'pending', '2026-08-14 06:38:18'),
(155, 'BSIT', '2024-01-16675', 'PEN-CF3X', 'pending', '2026-08-14 06:38:18'),
(156, 'BSIT', '2024-01-16677', '86F-RP31', 'pending', '2026-08-14 06:38:18'),
(157, 'BSIT', '2024-01-16693', 'CV9-8F12', 'pending', '2026-08-14 06:38:18'),
(158, 'BSIT', '2024-01-16694', 'CVO-SF1H', 'pending', '2026-08-14 06:38:18'),
(159, 'BSIT', '2024-01-16697', '126-7128', 'pending', '2026-08-14 06:38:18'),
(160, 'BSIT', '2024-01-16735', 'IQR-3BGC', 'pending', '2026-08-14 06:38:18'),
(161, 'BSIT', '2024-01-16784', 'H3X-8709', 'pending', '2026-08-14 06:38:18'),
(162, 'BSIT', '2024-01-16790', '59R-LX9P', 'pending', '2026-08-14 06:38:18'),
(163, 'BSIT', '2024-01-16824', 'XZ9-VS3A', 'pending', '2026-08-14 06:38:18'),
(164, 'BSIT', '2024-01-16830', '0F1-87PI', 'pending', '2026-08-14 06:38:18'),
(165, 'BSIT', '2024-01-16840', 'EDT-CT3Y', 'pending', '2026-08-14 06:38:18'),
(166, 'BSIT', '2024-01-16870', 'NDP-ZDGZ', 'pending', '2026-08-14 06:38:18'),
(167, 'BSIT', '2024-01-16876', 'IJB-EOUH', 'pending', '2026-08-14 06:38:18'),
(168, 'BSIT', '2024-01-16931', '4VT-1PBL', 'pending', '2026-08-14 06:38:18'),
(169, 'BSIT', '2024-01-16954', '0MX-3LC9', 'pending', '2026-08-14 06:38:18'),
(170, 'BSIT', '2024-01-16963', 'XJU-QX0J', 'pending', '2026-08-14 06:38:18'),
(171, 'BSIT', '2024-01-17026', 'Y0H-7F7J', 'pending', '2026-08-14 06:38:18'),
(172, 'BSIT', '2024-01-17045', 'WXB-NAII', 'pending', '2026-08-14 06:38:18'),
(173, 'BSIT', '2024-02-17120', 'H8Q-O1EW', 'pending', '2026-08-14 06:38:18'),
(174, 'BSIT', '2024-02-17129', 'YOC-JRKE', 'pending', '2026-08-14 06:38:18'),
(175, 'BSIT', '2024-02-17133', 'EZB-ALJ3', 'pending', '2026-08-14 06:38:18'),
(176, 'BSIT', '2025-01-17137', 'MXQ-MTGS', 'pending', '2026-08-14 06:38:18'),
(177, 'BSIT', '2025-01-17138', 'VQR-UD1Z', 'pending', '2026-08-14 06:38:18'),
(178, 'BSIT', '2025-01-17199', '55Q-KZ53', 'pending', '2026-08-14 06:38:18'),
(179, 'BSIT', '2025-01-17200', '1AV-7B69', 'pending', '2026-08-14 06:38:18'),
(180, 'BSIT', '2025-01-17209', 'VV3-FRPQ', 'pending', '2026-08-14 06:38:18'),
(181, 'BSIT', '2025-01-17214', '6ZB-0X5K', 'pending', '2026-08-14 06:38:18'),
(182, 'BSIT', '2025-01-17216', '0SY-MUC9', 'pending', '2026-08-14 06:38:18'),
(183, 'BSIT', '2025-01-17234', '4W0-KJRO', 'pending', '2026-08-14 06:38:18'),
(184, 'BSIT', '2025-01-17236', 'IVY-78GP', 'pending', '2026-08-14 06:38:18'),
(185, 'BSIT', '2025-01-17272', 'N8V-2VJY', 'pending', '2026-08-14 06:38:18'),
(186, 'BSIT', '2025-01-17289', 'RE7-5B66', 'pending', '2026-08-14 06:38:18'),
(187, 'BSIT', '2025-01-17301', '4R4-DLO2', 'pending', '2026-08-14 06:38:18'),
(188, 'BSIT', '2025-01-17308', 'LMP-H4HR', 'pending', '2026-08-14 06:38:18'),
(189, 'BSIT', '2025-01-17316', '9D5-P7BB', 'pending', '2026-08-14 06:38:18'),
(190, 'BSIT', '2025-01-17320', '4FE-SLOH', 'pending', '2026-08-14 06:38:18'),
(191, 'BSIT', '2025-01-17351', 'JM7-K70I', 'pending', '2026-08-14 06:38:18'),
(192, 'BSIT', '2025-01-17378', 'P5L-CTEC', 'pending', '2026-08-14 06:38:18'),
(193, 'BSIT', '2025-01-17395', 'VEG-XAH1', 'pending', '2026-08-14 06:38:18'),
(194, 'BSIT', '2025-01-17400', 'RUY-41P4', 'pending', '2026-08-14 06:38:18'),
(195, 'BSIT', '2025-01-17410', 'AME-ZZ5F', 'pending', '2026-08-14 06:38:18'),
(196, 'BSIT', '2025-01-17415', 'DAG-JRU7', 'pending', '2026-08-14 06:38:18'),
(197, 'BSIT', '2025-01-17426', 'D4P-NU1K', 'pending', '2026-08-14 06:38:18'),
(198, 'BSIT', '2025-01-17430', 'HXH-CZNP', 'pending', '2026-08-14 06:38:18'),
(199, 'BSIT', '2025-01-17437', 'UO6-I5KY', 'pending', '2026-08-14 06:38:18'),
(200, 'BSIT', '2025-01-17440', 'L1M-QJVO', 'pending', '2026-08-14 06:38:18'),
(201, 'BSIT', '2025-01-17442', '66D-65F5', 'pending', '2026-08-14 06:38:18'),
(202, 'BSIT', '2025-01-17468', 'JVJ-1X4A', 'pending', '2026-08-14 06:38:18'),
(203, 'BSIT', '2025-01-17469', 'YXE-4U04', 'pending', '2026-08-14 06:38:18'),
(204, 'BSIT', '2025-01-17480', 'DRG-KM5X', 'pending', '2026-08-14 06:38:18'),
(205, 'BSIT', '2025-01-17491', 'QIU-P6PA', 'pending', '2026-08-14 06:38:18'),
(206, 'BSIT', '2025-01-17499', 'YPP-TK22', 'pending', '2026-08-14 06:38:18'),
(207, 'BSIT', '2025-01-17516', 'E9S-JNX9', 'pending', '2026-08-14 06:38:18'),
(208, 'BSIT', '2025-01-17521', 'SQG-C8KU', 'pending', '2026-08-14 06:38:18'),
(209, 'BSIT', '2025-01-17560', 'L4A-S5JU', 'pending', '2026-08-14 06:38:18'),
(210, 'BSIT', '2025-01-17575', 'N5M-YL28', 'pending', '2026-08-14 06:38:18'),
(211, 'BSIT', '2025-01-17592', 'X0T-OP3Q', 'pending', '2026-08-14 06:38:18'),
(212, 'BSIT', '2025-01-17662', '7X2-SMMJ', 'pending', '2026-08-14 06:38:18'),
(213, 'BSIT', '2025-01-17705', 'V2R-B2UP', 'pending', '2026-08-14 06:38:18'),
(214, 'BSIT', '2025-01-17738', 'LM2-3YUR', 'pending', '2026-08-14 06:38:18'),
(215, 'BSIT', '2025-01-17742', 'PMI-QYT8', 'pending', '2026-08-14 06:38:18'),
(216, 'BSIT', '2025-01-17751', '9GJ-EKMK', 'pending', '2026-08-14 06:38:18'),
(217, 'BSIT', '2025-01-17762', '56B-4VJ3', 'pending', '2026-08-14 06:38:18'),
(218, 'BSIT', '2025-01-17764', 'DL8-M5CN', 'pending', '2026-08-14 06:38:18'),
(219, 'BSIT', '2025-01-17765', '9D8-ELIF', 'pending', '2026-08-14 06:38:18'),
(220, 'BSIT', '2025-01-17768', 'HUF-Q5YF', 'pending', '2026-08-14 06:38:18'),
(221, 'BSIT', '2025-01-17813', 'DQ2-QN10', 'pending', '2026-08-14 06:38:18'),
(222, 'BSIT', '2025-01-17816', '1OD-83EZ', 'pending', '2026-08-14 06:38:18'),
(223, 'BSIT', '2025-01-17818', 'PC3-I530', 'pending', '2026-08-14 06:38:18'),
(224, 'BSIT', '2025-01-17832', 'H1M-GJQ9', 'pending', '2026-08-14 06:38:18'),
(225, 'BSIT', '2025-01-17840', '8X5-L84R', 'pending', '2026-08-14 06:38:18'),
(226, 'BSIT', '2025-01-17845', 'YOG-CLHK', 'pending', '2026-08-14 06:38:18'),
(227, 'BSIT', '2025-01-17846', '5QM-U6JR', 'pending', '2026-08-14 06:38:18'),
(228, 'BSIT', '2025-01-17851', 'I46-P3W5', 'pending', '2026-08-14 06:38:18'),
(229, 'BSIT', '2025-01-17859', '6RV-55S7', 'pending', '2026-08-14 06:38:18'),
(230, 'BSIT', '2025-01-17862', 'B8J-DSRV', 'pending', '2026-08-14 06:38:18'),
(231, 'BSIT', '2025-01-17870', 'OSF-G8U1', 'pending', '2026-08-14 06:38:18'),
(232, 'BSIT', '2025-01-17903', 'FSB-285Z', 'pending', '2026-08-14 06:38:18'),
(233, 'BSIT', '2025-01-17926', 'CIM-NIE4', 'pending', '2026-08-14 06:38:18'),
(234, 'BSIT', '2025-01-17936', '5QU-H1PR', 'pending', '2026-08-14 06:38:18'),
(235, 'BSIT', '2025-01-17938', '7TQ-4KU6', 'pending', '2026-08-14 06:38:18'),
(236, 'BSIT', '2025-01-18043', 'V3E-K8HL', 'pending', '2026-08-14 06:38:18'),
(237, 'BSIT', '2025-01-18092', 'PSE-A06N', 'pending', '2026-08-14 06:38:18'),
(238, 'BSIT', '2025-01-18122', 'XJR-XF6C', 'pending', '2026-08-14 06:38:18'),
(239, 'BSIT', '2025-01-18163', 'JD8-8S87', 'pending', '2026-08-14 06:38:18'),
(240, 'BSIT', '2025-01-18225', '9DA-2J9L', 'pending', '2026-08-14 06:38:18'),
(241, 'BSIT', '2025-01-18334', 'LLL-T2PW', 'pending', '2026-08-14 06:38:18'),
(242, 'BSIT', '2025-01-18412', '5IM-7FZ8', 'pending', '2026-08-14 06:38:18'),
(243, 'BSIT', '2025-01-18469', 'P9P-3KXP', 'pending', '2026-08-14 06:38:18'),
(244, 'BSIT', '2025-01-18515', 'W57-3OHV', 'pending', '2026-08-14 06:38:18'),
(245, 'BSIT', '2025-01-18680', '5AP-PZDL', 'pending', '2026-08-14 06:38:18'),
(246, 'BSIT', '2025-01-18683', 'SZ4-RJE1', 'pending', '2026-08-14 06:38:18'),
(247, 'BSIT', '2025-01-18774', 'G0M-KXZU', 'pending', '2026-08-14 06:38:18'),
(248, 'BSIT', '2025-01-18798', '4R0-L2CI', 'pending', '2026-08-14 06:38:18'),
(249, 'BSIT', '2025-01-18873', '683-BTAH', 'pending', '2026-08-14 06:38:18'),
(250, 'BSIT', '2025-01-18968', 'MZC-IDVH', 'pending', '2026-08-14 06:38:18'),
(251, 'BSIT', '2025-02-18992', 'EQY-7CAE', 'pending', '2026-08-14 06:38:18'),
(252, 'BSIT', '2025-02-18994', 'UGW-S8A4', 'pending', '2026-08-14 06:38:18'),
(253, 'BSIT', '2026-01-19029', 'R4L-VGFZ', 'pending', '2026-08-14 06:38:18'),
(254, 'BSIT', '2026-01-19031', 'AKO-MVSJ', 'pending', '2026-08-14 06:38:18'),
(255, 'BSIT', '2026-01-19050', 'KJQ-J6V7', 'pending', '2026-08-14 06:38:18'),
(256, 'BSIT', '2026-01-19054', 'HVT-M6EF', 'pending', '2026-08-14 06:38:18'),
(257, 'BSIT', '2026-01-19114', '4GZ-7C6J', 'pending', '2026-08-14 06:38:18'),
(258, 'BSIT', '2026-01-19127', 'U6P-IEFH', 'pending', '2026-08-14 06:38:18'),
(259, 'BSIT', '2026-01-19156', 'XU9-A3D1', 'pending', '2026-08-14 06:38:18'),
(260, 'BSIT', '2026-01-19181', 'V0D-M1DF', 'pending', '2026-08-14 06:38:18'),
(261, 'BSIT', '2026-01-19183', '0HC-0LBR', 'pending', '2026-08-14 06:38:18'),
(262, 'BSIT', '2026-01-19249', '6NY-EI3G', 'pending', '2026-08-14 06:38:18'),
(263, 'BSIT', '2026-01-19261', 'HJV-EWYI', 'pending', '2026-08-14 06:38:18'),
(264, 'BSIT', '2026-01-19295', 'Z2A-ZVN6', 'pending', '2026-08-14 06:38:18'),
(265, 'BSIT', '2026-01-19440', 'OW7-NDK5', 'pending', '2026-08-14 06:38:18'),
(266, 'BSIT', '2026-01-19515', 'GAQ-HR89', 'pending', '2026-08-14 06:38:18'),
(267, 'BSIT', '2026-01-19518', 'NLY-87M0', 'pending', '2026-08-14 06:38:18'),
(268, 'BSIT', '2026-01-19552', 'UI7-SI2K', 'pending', '2026-08-14 06:38:18'),
(269, 'BSIT', '2026-01-19585', '828-DG2T', 'pending', '2026-08-14 06:38:18'),
(270, 'BSIT', '2026-01-19630', '5GV-3TIQ', 'pending', '2026-08-14 06:38:18'),
(271, 'BSIT', '2026-01-19631', 'FNK-KGQA', 'pending', '2026-08-14 06:38:18'),
(272, 'BSIT', '2026-01-19676', 'UW5-XPFS', 'pending', '2026-08-14 06:38:18'),
(273, 'BSIT', '2026-01-19709', 'Z0R-6LWX', 'pending', '2026-08-14 06:38:18'),
(274, 'BSIT', '2026-01-19716', '5SY-7O3I', 'pending', '2026-08-14 06:38:18'),
(275, 'BSIT', '2026-01-19747', '3OQ-A59Q', 'pending', '2026-08-14 06:38:18'),
(276, 'BSIT', '2026-01-19749', 'JFL-GZB7', 'pending', '2026-08-14 06:38:18'),
(277, 'BSIT', '2026-01-19757', 'K69-RVG6', 'pending', '2026-08-14 06:38:18'),
(278, 'BSIT', '2026-01-19758', 'MO7-7356', 'pending', '2026-08-14 06:38:18'),
(279, 'BSIT', '2026-01-19759', 'E00-JRTQ', 'pending', '2026-08-14 06:38:18'),
(280, 'BSIT', '2026-01-19820', 'E8J-RO59', 'pending', '2026-08-14 06:38:18'),
(281, 'BSIT', '2026-01-19867', 'X9N-U9QQ', 'pending', '2026-08-14 06:38:18'),
(282, 'BSIT', '2026-01-19913', '3F7-B0SV', 'pending', '2026-08-14 06:38:18'),
(283, 'BSIT', '2026-01-19964', '2NO-G6I3', 'pending', '2026-08-14 06:38:18'),
(284, 'BSIT', '2026-01-19972', 'HPQ-2FDT', 'pending', '2026-08-14 06:38:18'),
(285, 'BSIT', '2026-01-20093', 'SGF-D8EK', 'pending', '2026-08-14 06:38:18'),
(286, 'BSIT', '2026-01-20106', '0QU-BA8E', 'pending', '2026-08-14 06:38:18'),
(287, 'BSIT', '2026-01-20108', '7WJ-CO1L', 'pending', '2026-08-14 06:38:18'),
(288, 'BSIT', '2026-01-20110', '338-TEFG', 'pending', '2026-08-14 06:38:18'),
(289, 'BSIT', '2026-01-20114', 'SFH-7WH2', 'pending', '2026-08-14 06:38:18'),
(290, 'BSIT', '2026-01-20117', 'TMD-RCPE', 'pending', '2026-08-14 06:38:18'),
(291, 'BSIT', '2026-01-20120', 'WIY-HGRF', 'pending', '2026-08-14 06:38:18'),
(292, 'BSIT', '2026-01-20125', '7R6-IZBD', 'pending', '2026-08-14 06:38:18'),
(293, 'BSIT', '2026-01-20129', 'FBF-3Z24', 'pending', '2026-08-14 06:38:18'),
(294, 'BSIT', '2026-01-20141', 'RLS-B2BV', 'pending', '2026-08-14 06:38:18'),
(295, 'BSIT', '2026-01-20148', 'HVZ-XRFA', 'pending', '2026-08-14 06:38:18'),
(296, 'BSIT', '2026-01-20165', '2TB-GD6V', 'pending', '2026-08-14 06:38:18'),
(297, 'BSIT', '2026-01-20171', 'Y8X-FQUI', 'pending', '2026-08-14 06:38:18'),
(298, 'BSIT', '2026-01-20255', 'AMP-3KL6', 'pending', '2026-08-14 06:38:18'),
(299, 'BSIT', '2026-01-20265', 'WEV-MRQK', 'pending', '2026-08-14 06:38:18'),
(300, 'BSIT', '2026-01-20276', '851-F08S', 'pending', '2026-08-14 06:38:18'),
(301, 'BSIT', '2026-01-20305', 'C0U-LSHC', 'pending', '2026-08-14 06:38:18'),
(302, 'BSIT', '2026-01-20323', '81L-MUTB', 'pending', '2026-08-14 06:38:18'),
(303, 'BSIT', '2026-01-20324', 'VHJ-F0FZ', 'pending', '2026-08-14 06:38:18'),
(304, 'BSIT', '2026-01-20333', 'KMJ-SWW0', 'pending', '2026-08-14 06:38:18'),
(305, 'BSIT', '2026-01-20334', 'Y6P-9RYD', 'pending', '2026-08-14 06:38:18'),
(306, 'BSIT', '2026-01-20368', 'HID-HEAZ', 'pending', '2026-08-14 06:38:18'),
(307, 'BSIT', '2026-01-20404', 'EXC-95ZZ', 'pending', '2026-08-14 06:38:18'),
(308, 'BSIT', '2026-01-20445', 'VB7-BI6K', 'pending', '2026-08-14 06:38:18'),
(309, 'BSIT', '2026-01-20454', 'CTH-MBWY', 'pending', '2026-08-14 06:38:18'),
(310, 'BSIT', '2026-01-20455', '9WL-E3P1', 'pending', '2026-08-14 06:38:18'),
(311, 'BSIT', '2026-01-20475', 'OI2-ROCB', 'pending', '2026-08-14 06:38:18'),
(312, 'BSIT', '2026-01-20476', 'QGF-KKUF', 'pending', '2026-08-14 06:38:18'),
(313, 'BSIT', '2026-01-20480', '1B7-7UGX', 'pending', '2026-08-14 06:38:18'),
(314, 'BSIT', '2026-01-20486', 'Y8L-UVLM', 'pending', '2026-08-14 06:38:18'),
(315, 'BSIT', '2026-01-20531', 'LJO-ZJR5', 'pending', '2026-08-14 06:38:18'),
(316, 'BSIT', '2026-01-20547', 'WF8-KK8A', 'pending', '2026-08-14 06:38:18'),
(317, 'BSIT', '2026-01-20552', 'HVQ-VHKG', 'pending', '2026-08-14 06:38:18'),
(318, 'BSIT', '2026-01-20560', 'CNV-059B', 'pending', '2026-08-14 06:38:18'),
(319, 'BSIT', '2026-01-20571', 'A6S-3U1M', 'pending', '2026-08-14 06:38:18'),
(320, 'BSIT', '2026-01-20578', 'X8O-MBO2', 'pending', '2026-08-14 06:38:18'),
(321, 'BSIT', '2026-01-20581', 'RI9-K9D6', 'pending', '2026-08-14 06:38:18'),
(322, 'BSIT', '2026-01-20584', 'POT-BKV7', 'pending', '2026-08-14 06:38:18'),
(323, 'BSIT', '2026-01-20594', 'Y9T-2IIV', 'pending', '2026-08-14 06:38:18'),
(324, 'BSIT', '2026-01-20623', 'H5N-FQ6C', 'pending', '2026-08-14 06:38:18'),
(325, 'BSIT', '2026-01-20630', 'TGV-DUFZ', 'pending', '2026-08-14 06:38:18'),
(326, 'BSIT', '2026-01-20634', 'PXJ-YRAD', 'pending', '2026-08-14 06:38:18'),
(327, 'BSIT', '2026-01-20638', '571-Z1TM', 'pending', '2026-08-14 06:38:18'),
(328, 'BSIT', '2026-01-20639', 'JI0-8DOE', 'pending', '2026-08-14 06:38:18'),
(329, 'BSIT', '2026-01-20653', '4JG-TCGL', 'pending', '2026-08-14 06:38:18'),
(330, 'BSIT', '2026-01-20702', 'ISP-NBR5', 'pending', '2026-08-14 06:38:18'),
(331, 'BSIT', '2026-01-20707', 'UR6-6C4T', 'pending', '2026-08-14 06:38:18'),
(332, 'BSIT', '2026-01-20715', 'LEX-Z993', 'pending', '2026-08-14 06:38:18'),
(333, 'BSIT', '2026-01-20717', 'XNJ-U3YJ', 'pending', '2026-08-14 06:38:18'),
(334, 'BSIT', '2026-01-20763', '1E8-KJFV', 'pending', '2026-08-14 06:38:18'),
(335, 'BSIT', '2026-01-20765', 'MOT-JC78', 'pending', '2026-08-14 06:38:18');

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

CREATE TABLE `votes` (
  `vote_id` bigint(20) UNSIGNED NOT NULL,
  `election_id` bigint(20) UNSIGNED NOT NULL,
  `candidate_id` bigint(20) UNSIGNED DEFAULT NULL,
  `voter_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `candidates`
--
ALTER TABLE `candidates`
  ADD PRIMARY KEY (`candidate_id`),
  ADD KEY `candidates_election_id_foreign` (`election_id`),
  ADD KEY `candidates_position_id_foreign` (`position_id`);

--
-- Indexes for table `elections`
--
ALTER TABLE `elections`
  ADD PRIMARY KEY (`election_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `positions`
--
ALTER TABLE `positions`
  ADD PRIMARY KEY (`position_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`setting_id`),
  ADD UNIQUE KEY `settings_setting_name_unique` (`setting_name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `voters`
--
ALTER TABLE `voters`
  ADD PRIMARY KEY (`voter_id`),
  ADD UNIQUE KEY `voters_student_id_unique` (`student_id`);

--
-- Indexes for table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`vote_id`),
  ADD KEY `votes_election_id_foreign` (`election_id`),
  ADD KEY `votes_candidate_id_foreign` (`candidate_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `candidates`
--
ALTER TABLE `candidates`
  MODIFY `candidate_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `elections`
--
ALTER TABLE `elections`
  MODIFY `election_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `positions`
--
ALTER TABLE `positions`
  MODIFY `position_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `setting_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `voters`
--
ALTER TABLE `voters`
  MODIFY `voter_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=336;

--
-- AUTO_INCREMENT for table `votes`
--
ALTER TABLE `votes`
  MODIFY `vote_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `candidates`
--
ALTER TABLE `candidates`
  ADD CONSTRAINT `candidates_election_id_foreign` FOREIGN KEY (`election_id`) REFERENCES `elections` (`election_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `candidates_position_id_foreign` FOREIGN KEY (`position_id`) REFERENCES `positions` (`position_id`) ON DELETE CASCADE;

--
-- Constraints for table `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `votes_candidate_id_foreign` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`candidate_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `votes_election_id_foreign` FOREIGN KEY (`election_id`) REFERENCES `elections` (`election_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
