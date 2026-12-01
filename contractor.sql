-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2026 at 07:05 AM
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
-- Database: `contractor`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(60) NOT NULL COMMENT 'create / update / delete / login ইত্যাদি',
  `entity_type` varchar(60) DEFAULT NULL COMMENT 'টেবিল বা মডেলের নাম',
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 7, 'login_failed', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:08:52'),
(2, 7, 'login_failed', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:08:59'),
(3, 7, 'login', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:09:13'),
(4, 7, 'logout', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:33:02'),
(5, NULL, 'login_failed', 'login_credential', NULL, NULL, '{\"login\":\"ee\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:33:07'),
(6, 7, 'login_failed', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:33:24'),
(7, 7, 'login_failed', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:33:26'),
(8, 7, 'login_failed', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:33:28'),
(9, 7, 'login_failed', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:33:30'),
(10, 7, 'login_locked', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:33:31'),
(11, 7, 'login', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:40:34'),
(12, 7, 'logout', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:48:19'),
(13, NULL, 'login_failed', 'login_credential', NULL, NULL, '{\"login\":\"ww\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:55:06'),
(14, NULL, 'login_failed', 'login_credential', NULL, NULL, '{\"login\":\"ww\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:55:10'),
(15, NULL, 'login_failed', 'login_credential', NULL, NULL, '{\"login\":\"ww\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:55:54'),
(16, NULL, 'login_failed', 'login_credential', NULL, NULL, '{\"login\":\"ww\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:56:04'),
(17, NULL, 'login_failed', 'login_credential', NULL, NULL, '{\"login\":\"ww\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:56:06'),
(18, NULL, 'login_failed', 'login_credential', NULL, NULL, '{\"login\":\"www\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:56:08'),
(19, NULL, 'login_failed', 'login_credential', NULL, NULL, '{\"login\":\"wwwww\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:56:10'),
(20, NULL, 'login_failed', 'login_credential', NULL, NULL, '{\"login\":\"wwwww\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:56:12'),
(21, NULL, 'login_failed', 'login_credential', NULL, NULL, '{\"login\":\"wwwww\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:56:13'),
(22, NULL, 'login_failed', 'login_credential', NULL, NULL, '{\"login\":\"wwwww\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:56:15'),
(23, NULL, 'login_failed', 'login_credential', NULL, NULL, '{\"login\":\"wwwww\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:56:16'),
(24, NULL, 'login_failed', 'login_credential', NULL, NULL, '{\"login\":\"wwwww\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:56:17'),
(25, NULL, 'login_failed', 'login_credential', NULL, NULL, '{\"login\":\"wwwww\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:56:21'),
(26, NULL, 'login_failed', 'login_credential', NULL, NULL, '{\"login\":\"wwwww\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:57:13'),
(27, NULL, 'login_failed', 'login_credential', NULL, NULL, '{\"login\":\"wwwww\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:57:16'),
(28, NULL, 'login_failed', 'login_credential', NULL, NULL, '{\"login\":\"wwwww\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:57:59'),
(29, 7, 'login', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-18 21:59:31'),
(30, 7, 'login', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 09:31:26'),
(31, 7, 'logout', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 15:00:15'),
(32, 7, 'login', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 15:01:54'),
(33, NULL, 'delete', 'cms_hero_slide', 3, '{\"id\":\"3\",\"tag\":\"Artificial Intelligence\",\"heading_before\":\"Innovation tailored to<br \\/>\",\"heading_hl\":\"your unique needs\",\"heading_after\":\"\",\"description\":\"Labiba IT is one of the fastest growing IT services companies, built on skilled people and trusted delivery.\",\"image_url\":\"images\\/hero-3.jpg\",\"button_text\":\"Our Team\",\"button_url\":\"team.html\",\"sort_order\":\"3\",\"status\":\"1\",\"created_at\":\"2026-11-20 12:31:02\",\"updated_at\":\"2026-11-20 12:31:02\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 16:31:21'),
(34, NULL, 'delete', 'cms_hero_slide', 2, '{\"id\":\"2\",\"tag\":\"Embedded Services\",\"heading_before\":\"Reliable \",\"heading_hl\":\"embedded software\",\"heading_after\":\"<br \\/>for a connected world\",\"description\":\"Firmware, drivers and device software built for performance and reliability.\",\"image_url\":\"images\\/hero-2.jpg\",\"button_text\":\"Our Services\",\"button_url\":\"embedded.html\",\"sort_order\":\"2\",\"status\":\"1\",\"created_at\":\"2026-11-20 12:31:02\",\"updated_at\":\"2026-11-20 12:31:02\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 16:31:24'),
(35, NULL, 'create', 'cms_hero_slide', 4, NULL, '{\"tag\":\"\",\"heading_before\":\"\",\"heading_hl\":\"\",\"heading_after\":\"\",\"description\":\"\",\"image_url\":\"\",\"button_text\":\"Get in touch\",\"button_url\":\"#\",\"sort_order\":0,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 16:55:25'),
(36, NULL, 'create', 'cms_hero_slide', 5, NULL, '{\"tag\":\"\",\"heading_before\":\"\",\"heading_hl\":\"\",\"heading_after\":\"\",\"description\":\"\",\"image_url\":\"\",\"button_text\":\"Get in touch\",\"button_url\":\"#\",\"sort_order\":0,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 16:55:35'),
(37, NULL, 'create', 'cms_hero_slide', 6, NULL, '{\"tag\":\"\",\"heading_before\":\"\",\"heading_hl\":\"\",\"heading_after\":\"\",\"description\":\"\",\"image_url\":\"\",\"button_text\":\"Get in touch\",\"button_url\":\"#\",\"sort_order\":0,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 16:57:02'),
(38, NULL, 'create', 'cms_hero_slide', 7, NULL, '{\"tag\":\"\",\"heading_before\":\"\",\"heading_hl\":\"\",\"heading_after\":\"\",\"description\":\"\",\"image_url\":\"\",\"button_text\":\"Get in touch\",\"button_url\":\"#\",\"sort_order\":0,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 17:05:16'),
(39, NULL, 'create', 'cms_hero_slide', 8, NULL, '{\"tag\":\"\",\"heading_before\":\"\",\"heading_hl\":\"\",\"heading_after\":\"\",\"description\":\"\",\"image_url\":\"\",\"button_text\":\"Get in touch\",\"button_url\":\"#\",\"sort_order\":0,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 17:05:36'),
(40, NULL, 'delete', 'cms_hero_slide', 4, '{\"id\":\"4\",\"tag\":\"\",\"heading_before\":\"\",\"heading_hl\":\"\",\"heading_after\":\"\",\"description\":\"\",\"image_url\":\"\",\"button_text\":\"Get in touch\",\"button_url\":\"#\",\"sort_order\":\"0\",\"status\":\"1\",\"created_at\":\"2026-11-20 16:55:25\",\"updated_at\":\"2026-11-20 16:55:25\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 17:09:35'),
(41, NULL, 'delete', 'cms_hero_slide', 5, '{\"id\":\"5\",\"tag\":\"\",\"heading_before\":\"\",\"heading_hl\":\"\",\"heading_after\":\"\",\"description\":\"\",\"image_url\":\"\",\"button_text\":\"Get in touch\",\"button_url\":\"#\",\"sort_order\":\"0\",\"status\":\"1\",\"created_at\":\"2026-11-20 16:55:35\",\"updated_at\":\"2026-11-20 16:55:35\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 17:09:37'),
(42, NULL, 'delete', 'cms_hero_slide', 6, '{\"id\":\"6\",\"tag\":\"\",\"heading_before\":\"\",\"heading_hl\":\"\",\"heading_after\":\"\",\"description\":\"\",\"image_url\":\"\",\"button_text\":\"Get in touch\",\"button_url\":\"#\",\"sort_order\":\"0\",\"status\":\"1\",\"created_at\":\"2026-11-20 16:57:02\",\"updated_at\":\"2026-11-20 16:57:02\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 17:09:39'),
(43, NULL, 'delete', 'cms_hero_slide', 7, '{\"id\":\"7\",\"tag\":\"\",\"heading_before\":\"\",\"heading_hl\":\"\",\"heading_after\":\"\",\"description\":\"\",\"image_url\":\"\",\"button_text\":\"Get in touch\",\"button_url\":\"#\",\"sort_order\":\"0\",\"status\":\"1\",\"created_at\":\"2026-11-20 17:05:16\",\"updated_at\":\"2026-11-20 17:05:16\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 17:09:41'),
(44, NULL, 'delete', 'cms_hero_slide', 8, '{\"id\":\"8\",\"tag\":\"\",\"heading_before\":\"\",\"heading_hl\":\"\",\"heading_after\":\"\",\"description\":\"\",\"image_url\":\"\",\"button_text\":\"Get in touch\",\"button_url\":\"#\",\"sort_order\":\"0\",\"status\":\"1\",\"created_at\":\"2026-11-20 17:05:36\",\"updated_at\":\"2026-11-20 17:05:36\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 17:09:43'),
(45, NULL, 'create', 'cms_hero_slide', 9, NULL, '{\"tag\":\"\",\"heading_before\":\"\",\"heading_hl\":\"sss\",\"heading_after\":\"\",\"description\":\"\",\"image_url\":\"uploads\\/hero\\/12b1e4201218da72229394f41ffd908a.png\",\"button_text\":\"Get in touch\",\"button_url\":\"#\",\"sort_order\":0,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 17:15:13'),
(46, NULL, 'update', 'cms_hero_slide', 9, '{\"id\":\"9\",\"tag\":\"\",\"heading_before\":\"\",\"heading_hl\":\"sss\",\"heading_after\":\"\",\"description\":\"\",\"image_url\":\"uploads\\/hero\\/12b1e4201218da72229394f41ffd908a.png\",\"button_text\":\"Get in touch\",\"button_url\":\"#\",\"sort_order\":\"0\",\"status\":\"1\",\"created_at\":\"2026-11-20 17:15:13\",\"updated_at\":\"2026-11-20 17:15:13\"}', '{\"tag\":\"\",\"heading_before\":\"\",\"heading_hl\":\"sss\",\"heading_after\":\"\",\"description\":\"\",\"image_url\":\"uploads\\/hero\\/12b1e4201218da72229394f41ffd908a.png\",\"button_text\":\"About Company\",\"button_url\":\"about\",\"sort_order\":0,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 17:21:39'),
(47, NULL, 'update', 'cms_hero_slide', 9, '{\"id\":\"9\",\"tag\":\"\",\"heading_before\":\"\",\"heading_hl\":\"sss\",\"heading_after\":\"\",\"description\":\"\",\"image_url\":\"uploads\\/hero\\/12b1e4201218da72229394f41ffd908a.png\",\"button_text\":\"About Company\",\"button_url\":\"about\",\"sort_order\":\"0\",\"status\":\"1\",\"created_at\":\"2026-11-20 17:15:13\",\"updated_at\":\"2026-11-20 17:21:39\"}', '{\"tag\":\"Innovation with Technology\",\"heading_before\":\"\",\"heading_hl\":\"MADD Technology\",\"heading_after\":\"\",\"description\":\"\",\"image_url\":\"uploads\\/hero\\/12b1e4201218da72229394f41ffd908a.png\",\"button_text\":\"About Company\",\"button_url\":\"about\",\"sort_order\":0,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 17:22:07'),
(48, NULL, 'update', 'cms_hero_slide', 9, '{\"id\":\"9\",\"tag\":\"Innovation with Technology\",\"heading_before\":\"\",\"heading_hl\":\"MADD Technology\",\"heading_after\":\"\",\"description\":\"\",\"image_url\":\"uploads\\/hero\\/12b1e4201218da72229394f41ffd908a.png\",\"button_text\":\"About Company\",\"button_url\":\"about\",\"sort_order\":\"0\",\"status\":\"1\",\"created_at\":\"2026-11-20 17:15:13\",\"updated_at\":\"2026-11-20 17:22:07\"}', '{\"tag\":\"Innovation with Technology\",\"heading_before\":\"\",\"heading_hl\":\"MADD Technology\",\"heading_after\":\"\",\"description\":\" MADD Technology is Techonolgy based company located in Dhaka which works on different domains of IT , Power and Telecom\",\"image_url\":\"uploads\\/hero\\/12b1e4201218da72229394f41ffd908a.png\",\"button_text\":\"About Company\",\"button_url\":\"about\",\"sort_order\":0,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 17:22:44'),
(49, NULL, 'delete', 'cms_hero_slide', 1, '{\"id\":\"1\",\"tag\":\"Semicon Services\",\"heading_before\":\"Unleashing the power of<br \\/>\",\"heading_hl\":\"semiconductor solutions\",\"heading_after\":\"\",\"description\":\"Innovative solutions tailored to your unique needs.\",\"image_url\":\"images\\/hero-1.jpg\",\"button_text\":\"Get in touch\",\"button_url\":\"contact.html\",\"sort_order\":\"1\",\"status\":\"1\",\"created_at\":\"2026-11-20 12:31:02\",\"updated_at\":\"2026-11-20 12:41:24\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 17:23:07'),
(50, NULL, 'update', 'cms_hero_slide', 9, '{\"id\":\"9\",\"tag\":\"Innovation with Technology\",\"heading_before\":\"\",\"heading_hl\":\"MADD Technology\",\"heading_after\":\"\",\"description\":\" MADD Technology is Techonolgy based company located in Dhaka which works on different domains of IT , Power and Telecom\",\"image_url\":\"uploads\\/hero\\/12b1e4201218da72229394f41ffd908a.png\",\"button_text\":\"About Company\",\"button_url\":\"about\",\"sort_order\":\"0\",\"status\":\"1\",\"created_at\":\"2026-11-20 17:15:13\",\"updated_at\":\"2026-11-20 17:22:44\"}', '{\"tag\":\"Innovation with Technology\",\"heading_before\":\"\",\"heading_hl\":\"MADD Technology\",\"heading_after\":\"\",\"description\":\" MADD Technology is Techonolgy based company located in Dhaka which works on different domains of IT , Power and Telecom\",\"image_url\":\"uploads\\/hero\\/12b1e4201218da72229394f41ffd908a.png\",\"button_text\":\"About Company\",\"button_url\":\"about\",\"sort_order\":1,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 17:23:13'),
(51, NULL, 'create', 'cms_hero_slide', 10, NULL, '{\"tag\":\"IT Solutions\",\"heading_before\":\"\",\"heading_hl\":\"Software Development, Custom solution ,ERP , Digital Service , Solution Management\",\"heading_after\":\"\",\"description\":\" In today&#039;s dynamic digital world, a robust IT infrastructure is crucial for all businesses. At MADD Technology, we offer expert IT consultancy to empower your organization, optimize operations, and foster lasting growth.\",\"image_url\":\"uploads\\/hero\\/18896b273418c411685b1d355e7c51bd.jpg\",\"button_text\":\"Our Services\",\"button_url\":\"service\",\"sort_order\":0,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 17:24:42'),
(52, NULL, 'update', 'cms_hero_slide', 10, '{\"id\":\"10\",\"tag\":\"IT Solutions\",\"heading_before\":\"\",\"heading_hl\":\"Software Development, Custom solution ,ERP , Digital Service , Solution Management\",\"heading_after\":\"\",\"description\":\" In today&#039;s dynamic digital world, a robust IT infrastructure is crucial for all businesses. At MADD Technology, we offer expert IT consultancy to empower your organization, optimize operations, and foster lasting growth.\",\"image_url\":\"uploads\\/hero\\/18896b273418c411685b1d355e7c51bd.jpg\",\"button_text\":\"Our Services\",\"button_url\":\"service\",\"sort_order\":\"0\",\"status\":\"1\",\"created_at\":\"2026-11-20 17:24:42\",\"updated_at\":\"2026-11-20 17:24:42\"}', '{\"tag\":\"IT Solutions\",\"heading_before\":\" In today&#039;s dynamic digital world, a robust IT infrastructure is crucial for all businesses. At MADD Technology, we offer expert IT consultancy to empower your organization, optimize operations, and foster lasting growth.\",\"heading_hl\":\"Software Development, Custom solution ,ERP , Digital Service , Solution Management\",\"heading_after\":\"\",\"description\":\"\",\"image_url\":\"uploads\\/hero\\/18896b273418c411685b1d355e7c51bd.jpg\",\"button_text\":\"Our Services\",\"button_url\":\"service\",\"sort_order\":0,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 17:25:24'),
(53, NULL, 'update', 'cms_hero_slide', 10, '{\"id\":\"10\",\"tag\":\"IT Solutions\",\"heading_before\":\" In today&#039;s dynamic digital world, a robust IT infrastructure is crucial for all businesses. At MADD Technology, we offer expert IT consultancy to empower \",\"heading_hl\":\"Software Development, Custom solution ,ERP , Digital Service , Solution Management\",\"heading_after\":\"\",\"description\":\"\",\"image_url\":\"uploads\\/hero\\/18896b273418c411685b1d355e7c51bd.jpg\",\"button_text\":\"Our Services\",\"button_url\":\"service\",\"sort_order\":\"0\",\"status\":\"1\",\"created_at\":\"2026-11-20 17:24:42\",\"updated_at\":\"2026-11-20 17:25:24\"}', '{\"tag\":\"IT Solutions\",\"heading_before\":\"\",\"heading_hl\":\"Software Development, Custom solution ,ERP , Digital Service , Solution Management\",\"heading_after\":\"\",\"description\":\" In today&#039;s dynamic digital world, a robust IT infrastructure is crucial for all businesses. At MADD Technology, we offer expert IT consultancy to empower \",\"image_url\":\"uploads\\/hero\\/18896b273418c411685b1d355e7c51bd.jpg\",\"button_text\":\"Our Services\",\"button_url\":\"service\",\"sort_order\":0,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 17:25:36'),
(54, NULL, 'create', 'cms_hero_slide', 11, NULL, '{\"tag\":\"Power Solution\",\"heading_before\":\"\",\"heading_hl\":\"ELECTRICAL\",\"heading_after\":\"\",\"description\":\"Electrical planning , Design ,Installations including Sub stations , Supply and Installation of Industrial Power Spare parts ,Solar solution in small to large scale , Energy Audit and  Managed Services\",\"image_url\":\"https:\\/\\/maddtechbd.com\\/assets\\/front\\/img\\/slider\\/1746153861170381104.jpg\",\"button_text\":\"Power and Energy Service\",\"button_url\":\"#\",\"sort_order\":3,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 17:32:58'),
(55, NULL, 'update', 'cms_hero_slide', 11, '{\"id\":\"11\",\"tag\":\"Power Solution\",\"heading_before\":\"\",\"heading_hl\":\"ELECTRICAL\",\"heading_after\":\"\",\"description\":\"Electrical planning , Design ,Installations including Sub stations , Supply and Installation of Industrial Power Spare parts ,Solar solution in small to large scale , Energy Audit and  Managed Services\",\"image_url\":\"https:\\/\\/maddtechbd.com\\/assets\\/front\\/img\\/slider\\/1746153861170381104.jpg\",\"button_text\":\"Power and Energy Service\",\"button_url\":\"#\",\"sort_order\":\"3\",\"status\":\"1\",\"created_at\":\"2026-11-20 17:32:58\",\"updated_at\":\"2026-11-20 17:32:58\"}', '{\"tag\":\"Power Solution\",\"heading_before\":\"\",\"heading_hl\":\"ELECTRICAL\",\"heading_after\":\"\",\"description\":\"Electrical planning , Design ,Installations including Sub stations , Supply and Installation of Industrial Power Spare parts ,Solar solution in small to large scale , Energy Audit and  Managed Services\",\"image_url\":\"uploads\\/hero\\/1b6e0d6b34ca032069250f3130e5621b.png\",\"button_text\":\"Power and Energy Service\",\"button_url\":\"#\",\"sort_order\":1,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 17:34:17'),
(56, NULL, 'update', 'cms_hero_slide', 9, '{\"id\":\"9\",\"tag\":\"Innovation with Technology\",\"heading_before\":\"\",\"heading_hl\":\"MADD Technology\",\"heading_after\":\"\",\"description\":\" MADD Technology is Techonolgy based company located in Dhaka which works on different domains of IT , Power and Telecom\",\"image_url\":\"uploads\\/hero\\/12b1e4201218da72229394f41ffd908a.png\",\"button_text\":\"About Company\",\"button_url\":\"about\",\"sort_order\":\"1\",\"status\":\"1\",\"created_at\":\"2026-11-20 17:15:13\",\"updated_at\":\"2026-11-20 17:23:13\"}', '{\"tag\":\"Innovation with Technology\",\"heading_before\":\"\",\"heading_hl\":\"MADD Technology\",\"heading_after\":\"\",\"description\":\" MADD Technology is Techonolgy based company located in Dhaka which works on different domains of IT , Power and Telecom\",\"image_url\":\"uploads\\/hero\\/12b1e4201218da72229394f41ffd908a.png\",\"button_text\":\"About Company\",\"button_url\":\"about\",\"sort_order\":2,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 17:34:34'),
(57, NULL, 'update', 'cms_hero_slide', 10, '{\"id\":\"10\",\"tag\":\"IT Solutions\",\"heading_before\":\"\",\"heading_hl\":\"Software Development, Custom solution ,ERP , Digital Service , Solution Management\",\"heading_after\":\"\",\"description\":\" In today&#039;s dynamic digital world, a robust IT infrastructure is crucial for all businesses. At MADD Technology, we offer expert IT consultancy to empower \",\"image_url\":\"uploads\\/hero\\/18896b273418c411685b1d355e7c51bd.jpg\",\"button_text\":\"Our Services\",\"button_url\":\"service\",\"sort_order\":\"0\",\"status\":\"1\",\"created_at\":\"2026-11-20 17:24:42\",\"updated_at\":\"2026-11-20 17:25:36\"}', '{\"tag\":\"IT Solutions\",\"heading_before\":\"\",\"heading_hl\":\"Software Development, Custom solution ,ERP , Digital Service , Solution Management\",\"heading_after\":\"\",\"description\":\" In today&#039;s dynamic digital world, a robust IT infrastructure is crucial for all businesses. At MADD Technology, we offer expert IT consultancy to empower \",\"image_url\":\"uploads\\/hero\\/18896b273418c411685b1d355e7c51bd.jpg\",\"button_text\":\"Our Services\",\"button_url\":\"service\",\"sort_order\":3,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 17:34:41'),
(58, NULL, 'update', 'cms_hero_slide', 11, '{\"id\":\"11\",\"tag\":\"Power Solution\",\"heading_before\":\"\",\"heading_hl\":\"ELECTRICAL\",\"heading_after\":\"\",\"description\":\"Electrical planning , Design ,Installations including Sub stations , Supply and Installation of Industrial Power Spare parts ,Solar solution in small to large scale , Energy Audit and  Managed Services\",\"image_url\":\"uploads\\/hero\\/1b6e0d6b34ca032069250f3130e5621b.png\",\"button_text\":\"Power and Energy Service\",\"button_url\":\"#\",\"sort_order\":\"1\",\"status\":\"1\",\"created_at\":\"2026-11-20 17:32:58\",\"updated_at\":\"2026-11-20 17:34:17\"}', '{\"tag\":\"Power Solution\",\"heading_before\":\"\",\"heading_hl\":\"ELECTRICAL\",\"heading_after\":\"\",\"description\":\"Electrical planning , Design ,Installations including Sub stations , Supply and Installation of Industrial Power Spare parts ,Solar solution in small to large scale , Energy Audit and  Managed Services\",\"image_url\":\"uploads\\/hero\\/d7b662a4b03644df1c221827b3a9b6ff.jpg\",\"button_text\":\"Power and Energy Service\",\"button_url\":\"#\",\"sort_order\":1,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 17:35:13'),
(59, NULL, 'create', 'cms_hero_card', 5, NULL, '{\"title\":\"dddd\",\"badge_text\":\"\",\"icon\":\"bi-cpu\",\"url\":\"#\",\"is_active_card\":1,\"sort_order\":0,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 18:05:16'),
(60, NULL, 'update', 'cms_hero_card', 5, '{\"id\":\"5\",\"title\":\"dddd\",\"badge_text\":\"\",\"icon\":\"bi-cpu\",\"url\":\"#\",\"is_active_card\":\"1\",\"sort_order\":\"0\",\"status\":\"1\",\"created_at\":\"2026-11-20 18:05:16\",\"updated_at\":\"2026-11-20 18:05:16\"}', '{\"title\":\"this\",\"badge_text\":\"\",\"icon\":\"bi-cpu\",\"url\":\"#\",\"is_active_card\":1,\"sort_order\":0,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 18:13:59'),
(61, NULL, 'delete', 'cms_hero_card', 5, '{\"id\":\"5\",\"title\":\"this\",\"badge_text\":\"\",\"icon\":\"bi-cpu\",\"url\":\"#\",\"is_active_card\":\"1\",\"sort_order\":\"0\",\"status\":\"1\",\"created_at\":\"2026-11-20 18:05:16\",\"updated_at\":\"2026-11-20 18:13:59\"}', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 18:15:34'),
(62, 7, 'logout', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 23:56:47'),
(63, 12, 'login_failed', 'login_credential', 12, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 23:56:52'),
(64, 12, 'login_failed', 'login_credential', 12, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 23:56:55'),
(65, 12, 'login_failed', 'login_credential', 12, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 23:57:00'),
(66, 12, 'login_failed', 'login_credential', 12, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 23:57:15'),
(67, 7, 'login', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-20 23:57:28'),
(68, 7, 'logout', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-21 00:02:49'),
(69, 13, 'login', 'login_credential', 13, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-21 00:02:54'),
(70, 13, 'logout', 'login_credential', 13, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-21 00:03:15'),
(71, 13, 'login', 'login_credential', 13, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-21 00:03:19'),
(72, 13, 'logout', 'login_credential', 13, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-21 00:03:32'),
(73, 9, 'login', 'login_credential', 9, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-21 00:03:36'),
(74, 9, 'password_changed', 'login_credential', 9, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-21 00:04:36'),
(75, 9, 'logout', 'login_credential', 9, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-21 00:05:55'),
(76, 13, 'login', 'login_credential', 13, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-21 00:05:58'),
(77, 7, 'login', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-21 09:10:30'),
(78, 7, 'logout', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-21 09:24:25'),
(79, 12, 'login_locked', 'login_credential', 12, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-21 09:26:22'),
(80, 13, 'login', 'login_credential', 13, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-21 09:26:56'),
(81, 13, 'password_changed', 'login_credential', 13, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-21 09:28:54'),
(82, 7, 'login', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-22 10:27:37'),
(83, 7, 'logout', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-22 15:54:04'),
(84, 7, 'login_failed', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 08:43:30'),
(85, 7, 'login_failed', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 08:43:37'),
(86, 7, 'login_failed', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 08:44:57'),
(87, 7, 'login_failed', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 08:45:03'),
(88, 7, 'login_locked', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 08:45:09'),
(89, 7, 'login', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 08:46:27'),
(90, 7, 'login_failed', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:24:22'),
(91, 7, 'login_failed', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:24:26'),
(92, 7, 'login', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:24:41'),
(93, NULL, 'update', 'cms_hero_slide', 11, '{\"id\":\"11\",\"tag\":\"Power Solution\",\"heading_before\":\"\",\"heading_hl\":\"ELECTRICAL\",\"heading_after\":\"\",\"description\":\"Electrical planning , Design ,Installations including Sub stations , Supply and Installation of Industrial Power Spare parts ,Solar solution in small to large scale , Energy Audit and  Managed Services\",\"image_url\":\"uploads\\/hero\\/d7b662a4b03644df1c221827b3a9b6ff.jpg\",\"button_text\":\"Power and Energy Service\",\"button_url\":\"#\",\"sort_order\":\"1\",\"status\":\"1\",\"created_at\":\"2026-11-20 17:32:58\",\"updated_at\":\"2026-11-20 17:35:13\"}', '{\"tag\":\"Power Solution\",\"heading_before\":\"\",\"heading_hl\":\"ELECTRICAL\",\"heading_after\":\"\",\"description\":\"Electrical planning , Design ,Installations including Sub stations , Supply and Installation of Industrial Power Spare parts ,Solar solution in small to large scale , Energy Audit and  Managed Services\",\"image_url\":\"uploads\\/hero\\/5b46bb9ae4104229ea0a6e9d9cfb9e59.jpg\",\"button_text\":\"Power and Energy Service\",\"button_url\":\"#\",\"sort_order\":1,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:31:49'),
(94, NULL, 'update', 'cms_hero_slide', 11, '{\"id\":\"11\",\"tag\":\"Power Solution\",\"heading_before\":\"\",\"heading_hl\":\"ELECTRICAL\",\"heading_after\":\"\",\"description\":\"Electrical planning , Design ,Installations including Sub stations , Supply and Installation of Industrial Power Spare parts ,Solar solution in small to large scale , Energy Audit and  Managed Services\",\"image_url\":\"uploads\\/hero\\/5b46bb9ae4104229ea0a6e9d9cfb9e59.jpg\",\"button_text\":\"Power and Energy Service\",\"button_url\":\"#\",\"sort_order\":\"1\",\"status\":\"1\",\"created_at\":\"2026-11-20 17:32:58\",\"updated_at\":\"2026-11-27 15:31:49\"}', '{\"tag\":\"Power Solution\",\"heading_before\":\"\",\"heading_hl\":\"ELECTRICAL\",\"heading_after\":\"\",\"description\":\"Electrical planning , Design ,Installations including Sub stations , Supply and Installation of Industrial Power Spare parts ,Solar solution in small to large scale , Energy Audit and  Managed Services\",\"image_url\":\"uploads\\/hero\\/5b46bb9ae4104229ea0a6e9d9cfb9e59.jpg\",\"button_text\":\"আমাদের প্রজেক্ট দেখুন\",\"button_url\":\"#\",\"sort_order\":1,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:31:59'),
(95, NULL, 'update', 'cms_hero_slide', 11, '{\"id\":\"11\",\"tag\":\"Power Solution\",\"heading_before\":\"\",\"heading_hl\":\"ELECTRICAL\",\"heading_after\":\"\",\"description\":\"Electrical planning , Design ,Installations including Sub stations , Supply and Installation of Industrial Power Spare parts ,Solar solution in small to large scale , Energy Audit and  Managed Services\",\"image_url\":\"uploads\\/hero\\/5b46bb9ae4104229ea0a6e9d9cfb9e59.jpg\",\"button_text\":\"আমাদের প্রজেক্ট দেখুন\",\"button_url\":\"#\",\"sort_order\":\"1\",\"status\":\"1\",\"created_at\":\"2026-11-20 17:32:58\",\"updated_at\":\"2026-11-27 15:31:59\"}', '{\"tag\":\"Power Solution\",\"heading_before\":\"\",\"heading_hl\":\"ELECTRICAL\",\"heading_after\":\"\",\"description\":\"Electrical planning , Design ,Installations including Sub stations , Supply and Installation of Industrial Power Spare parts ,Solar solution in small to large scale , Energy Audit and  Managed Services\",\"image_url\":\"uploads\\/hero\\/4d63a52f6d644d771fcf7801901887e2.jpg\",\"button_text\":\"আমাদের প্রজেক্ট দেখুন\",\"button_url\":\"#\",\"sort_order\":1,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:33:24'),
(96, NULL, 'update', 'cms_hero_slide', 11, '{\"id\":\"11\",\"tag\":\"Power Solution\",\"heading_before\":\"\",\"heading_hl\":\"ELECTRICAL\",\"heading_after\":\"\",\"description\":\"Electrical planning , Design ,Installations including Sub stations , Supply and Installation of Industrial Power Spare parts ,Solar solution in small to large scale , Energy Audit and  Managed Services\",\"image_url\":\"uploads\\/hero\\/4d63a52f6d644d771fcf7801901887e2.jpg\",\"button_text\":\"আমাদের প্রজেক্ট দেখুন\",\"button_url\":\"#\",\"sort_order\":\"1\",\"status\":\"1\",\"created_at\":\"2026-11-20 17:32:58\",\"updated_at\":\"2026-11-27 15:33:24\"}', '{\"tag\":\"রাজশাহী বিভাগ\",\"heading_before\":\"\",\"heading_hl\":\"মজবুত সড়ক, <span>উন্নত যোগাযোগ<\\/span>\",\"heading_after\":\"\",\"description\":\"   সরকারি ও বেসরকারি প্রতিষ্ঠানের জন্য রাস্তা নির্মাণে নির্ধারিত\\r\\n                  সময়ে, মানসম্মত কাজের প্রতিশ্রুতি।\",\"image_url\":\"uploads\\/hero\\/4d63a52f6d644d771fcf7801901887e2.jpg\",\"button_text\":\"আমাদের প্রজেক্ট দেখুন\",\"button_url\":\"#\",\"sort_order\":1,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:33:58'),
(97, NULL, 'update', 'cms_hero_slide', 11, '{\"id\":\"11\",\"tag\":\"রাজশাহী বিভাগ\",\"heading_before\":\"\",\"heading_hl\":\"মজবুত সড়ক, <span>উন্নত যোগাযোগ<\\/span>\",\"heading_after\":\"\",\"description\":\"   সরকারি ও বেসরকারি প্রতিষ্ঠানের জন্য রাস্তা নির্মাণে নির্ধারিত\\r\\n                  সময়ে, মানসম্মত কাজের প্রতিশ্রুতি।\",\"image_url\":\"uploads\\/hero\\/4d63a52f6d644d771fcf7801901887e2.jpg\",\"button_text\":\"আমাদের প্রজেক্ট দেখুন\",\"button_url\":\"#\",\"sort_order\":\"1\",\"status\":\"1\",\"created_at\":\"2026-11-20 17:32:58\",\"updated_at\":\"2026-11-27 15:33:58\"}', '{\"tag\":\"রাজশাহী বিভাগ\",\"heading_before\":\"\",\"heading_hl\":\"মজবুত সড়ক, উন্নত যোগাযোগ\",\"heading_after\":\"\",\"description\":\"   সরকারি ও বেসরকারি প্রতিষ্ঠানের জন্য রাস্তা নির্মাণে নির্ধারিত\\r\\n  সময়ে, মানসম্মত কাজের প্রতিশ্রুতি।\",\"image_url\":\"uploads\\/hero\\/4d63a52f6d644d771fcf7801901887e2.jpg\",\"button_text\":\"আমাদের প্রজেক্ট দেখুন\",\"button_url\":\"#\",\"sort_order\":1,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:34:20'),
(98, NULL, 'update', 'cms_hero_slide', 9, '{\"id\":\"9\",\"tag\":\"Innovation with Technology\",\"heading_before\":\"\",\"heading_hl\":\"MADD Technology\",\"heading_after\":\"\",\"description\":\" MADD Technology is Techonolgy based company located in Dhaka which works on different domains of IT , Power and Telecom\",\"image_url\":\"uploads\\/hero\\/12b1e4201218da72229394f41ffd908a.png\",\"button_text\":\"About Company\",\"button_url\":\"about\",\"sort_order\":\"2\",\"status\":\"1\",\"created_at\":\"2026-11-20 17:15:13\",\"updated_at\":\"2026-11-20 17:34:34\"}', '{\"tag\":\"Innovation with Technology\",\"heading_before\":\"\",\"heading_hl\":\"MADD Technology\",\"heading_after\":\"\",\"description\":\" MADD Technology is Techonolgy based company located in Dhaka which works on different domains of IT , Power and Telecom\",\"image_url\":\"uploads\\/hero\\/d0cf0ae7def33314d46290634a2e5a57.jpg\",\"button_text\":\"About Company\",\"button_url\":\"about\",\"sort_order\":2,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:35:15'),
(99, NULL, 'update', 'cms_hero_slide', 9, '{\"id\":\"9\",\"tag\":\"Innovation with Technology\",\"heading_before\":\"\",\"heading_hl\":\"MADD Technology\",\"heading_after\":\"\",\"description\":\" MADD Technology is Techonolgy based company located in Dhaka which works on different domains of IT , Power and Telecom\",\"image_url\":\"uploads\\/hero\\/d0cf0ae7def33314d46290634a2e5a57.jpg\",\"button_text\":\"About Company\",\"button_url\":\"about\",\"sort_order\":\"2\",\"status\":\"1\",\"created_at\":\"2026-11-20 17:15:13\",\"updated_at\":\"2026-11-27 15:35:15\"}', '{\"tag\":\"ব্রিজ ও সেতু নির্মাণ\",\"heading_before\":\"\",\"heading_hl\":\"টেকসই সেতু,  প্রজন্মের জন্য\",\"heading_after\":\"\",\"description\":\" আরসিসি ও পিসি গার্ডার ব্রিজ নির্মাণে প্রকৌশল মান ও নিরাপত্তায় আপসহীন।\",\"image_url\":\"uploads\\/hero\\/d0cf0ae7def33314d46290634a2e5a57.jpg\",\"button_text\":\"ব্রিজের কাজ দেখুন\",\"button_url\":\"about\",\"sort_order\":2,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:36:16'),
(100, NULL, 'update', 'cms_hero_slide', 10, '{\"id\":\"10\",\"tag\":\"IT Solutions\",\"heading_before\":\"\",\"heading_hl\":\"Software Development, Custom solution ,ERP , Digital Service , Solution Management\",\"heading_after\":\"\",\"description\":\" In today&#039;s dynamic digital world, a robust IT infrastructure is crucial for all businesses. At MADD Technology, we offer expert IT consultancy to empower \",\"image_url\":\"uploads\\/hero\\/18896b273418c411685b1d355e7c51bd.jpg\",\"button_text\":\"Our Services\",\"button_url\":\"service\",\"sort_order\":\"3\",\"status\":\"1\",\"created_at\":\"2026-11-20 17:24:42\",\"updated_at\":\"2026-11-20 17:34:41\"}', '{\"tag\":\"নিবন্ধিত ঠিকাদার\",\"heading_before\":\"\",\"heading_hl\":\"সময়মতো কাজ,  নিশ্চিত গুণগত মান\",\"heading_after\":\"\",\"description\":\" In today&#039;s dynamic digital world, a robust IT infrastructure is crucial for all businesses. At MADD Technology, we offer expert IT consultancy to empower \",\"image_url\":\"uploads\\/hero\\/4f7391534b7a72fdcb0e0a283bed42ed.jpg\",\"button_text\":\"Our Services\",\"button_url\":\"service\",\"sort_order\":3,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:37:42'),
(101, NULL, 'update', 'cms_hero_slide', 10, '{\"id\":\"10\",\"tag\":\"নিবন্ধিত ঠিকাদার\",\"heading_before\":\"\",\"heading_hl\":\"সময়মতো কাজ,  নিশ্চিত গুণগত মান\",\"heading_after\":\"\",\"description\":\" In today&#039;s dynamic digital world, a robust IT infrastructure is crucial for all businesses. At MADD Technology, we offer expert IT consultancy to empower \",\"image_url\":\"uploads\\/hero\\/4f7391534b7a72fdcb0e0a283bed42ed.jpg\",\"button_text\":\"Our Services\",\"button_url\":\"service\",\"sort_order\":\"3\",\"status\":\"1\",\"created_at\":\"2026-11-20 17:24:42\",\"updated_at\":\"2026-11-27 15:37:42\"}', '{\"tag\":\"নিবন্ধিত ঠিকাদার\",\"heading_before\":\"\",\"heading_hl\":\"সময়মতো কাজ,  নিশ্চিত গুণগত মান\",\"heading_after\":\"\",\"description\":\" আধুনিক যন্ত্রপাতি ও অভিজ্ঞ দলের মাধ্যমে প্রতিটি প্রজেক্ট  সময়মতো হস্তান্তর।\",\"image_url\":\"uploads\\/hero\\/4f7391534b7a72fdcb0e0a283bed42ed.jpg\",\"button_text\":\"গ্যালারি দেখুন\",\"button_url\":\"gallery\",\"sort_order\":3,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:38:13'),
(102, NULL, 'update', 'cms_hero_slide', 10, '{\"id\":\"10\",\"tag\":\"নিবন্ধিত ঠিকাদার\",\"heading_before\":\"\",\"heading_hl\":\"সময়মতো কাজ,  নিশ্চিত গুণগত মান\",\"heading_after\":\"\",\"description\":\" আধুনিক যন্ত্রপাতি ও অভিজ্ঞ দলের মাধ্যমে প্রতিটি প্রজেক্ট  সময়মতো হস্তান্তর।\",\"image_url\":\"uploads\\/hero\\/4f7391534b7a72fdcb0e0a283bed42ed.jpg\",\"button_text\":\"গ্যালারি দেখুন\",\"button_url\":\"gallery\",\"sort_order\":\"3\",\"status\":\"1\",\"created_at\":\"2026-11-20 17:24:42\",\"updated_at\":\"2026-11-27 15:38:13\"}', '{\"tag\":\"নিবন্ধিত ঠিকাদার\",\"heading_before\":\"\",\"heading_hl\":\"সময়মতো কাজ,  নিশ্চিত গুণগত মান\",\"heading_after\":\"\",\"description\":\" আধুনিক যন্ত্রপাতি ও অভিজ্ঞ দলের মাধ্যমে প্রতিটি প্রজেক্ট  সময়মতো হস্তান্তর।\",\"image_url\":\"uploads\\/hero\\/4f7391534b7a72fdcb0e0a283bed42ed.jpg\",\"button_text\":\"গ্যালারি দেখুন\",\"button_url\":\"gallery\",\"sort_order\":1,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:38:29'),
(103, NULL, 'update', 'cms_hero_slide', 10, '{\"id\":\"10\",\"tag\":\"নিবন্ধিত ঠিকাদার\",\"heading_before\":\"\",\"heading_hl\":\"সময়মতো কাজ,  নিশ্চিত গুণগত মান\",\"heading_after\":\"\",\"description\":\" আধুনিক যন্ত্রপাতি ও অভিজ্ঞ দলের মাধ্যমে প্রতিটি প্রজেক্ট  সময়মতো হস্তান্তর।\",\"image_url\":\"uploads\\/hero\\/4f7391534b7a72fdcb0e0a283bed42ed.jpg\",\"button_text\":\"গ্যালারি দেখুন\",\"button_url\":\"gallery\",\"sort_order\":\"1\",\"status\":\"1\",\"created_at\":\"2026-11-20 17:24:42\",\"updated_at\":\"2026-11-27 15:38:29\"}', '{\"tag\":\"নিবন্ধিত ঠিকাদার\",\"heading_before\":\"\",\"heading_hl\":\"সময়মতো কাজ,  নিশ্চিত গুণগত মান\",\"heading_after\":\"\",\"description\":\" আধুনিক যন্ত্রপাতি ও অভিজ্ঞ দলের মাধ্যমে প্রতিটি প্রজেক্ট  সময়মতো হস্তান্তর।\",\"image_url\":\"uploads\\/hero\\/4f7391534b7a72fdcb0e0a283bed42ed.jpg\",\"button_text\":\"গ্যালারি দেখুন\",\"button_url\":\"gallery\",\"sort_order\":3,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:38:35'),
(104, NULL, 'update', 'cms_hero_slide', 10, '{\"id\":\"10\",\"tag\":\"নিবন্ধিত ঠিকাদার\",\"heading_before\":\"\",\"heading_hl\":\"সময়মতো কাজ,  নিশ্চিত গুণগত মান\",\"heading_after\":\"\",\"description\":\" আধুনিক যন্ত্রপাতি ও অভিজ্ঞ দলের মাধ্যমে প্রতিটি প্রজেক্ট  সময়মতো হস্তান্তর।\",\"image_url\":\"uploads\\/hero\\/4f7391534b7a72fdcb0e0a283bed42ed.jpg\",\"button_text\":\"গ্যালারি দেখুন\",\"button_url\":\"gallery\",\"sort_order\":\"3\",\"status\":\"1\",\"created_at\":\"2026-11-20 17:24:42\",\"updated_at\":\"2026-11-27 15:38:35\"}', '{\"tag\":\"নিবন্ধিত ঠিকাদার\",\"heading_before\":\"\",\"heading_hl\":\"সময়মতো কাজ,  নিশ্চিত গুণগত মান\",\"heading_after\":\"\",\"description\":\" আধুনিক যন্ত্রপাতি ও অভিজ্ঞ দলের মাধ্যমে প্রতিটি প্রজেক্ট  সময়মতো হস্তান্তর।\",\"image_url\":\"uploads\\/hero\\/4f7391534b7a72fdcb0e0a283bed42ed.jpg\",\"button_text\":\"গ্যালারি দেখুন\",\"button_url\":\"gallery\",\"sort_order\":1,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:38:47'),
(105, NULL, 'update', 'cms_hero_slide', 11, '{\"id\":\"11\",\"tag\":\"রাজশাহী বিভাগ\",\"heading_before\":\"\",\"heading_hl\":\"মজবুত সড়ক, উন্নত যোগাযোগ\",\"heading_after\":\"\",\"description\":\"   সরকারি ও বেসরকারি প্রতিষ্ঠানের জন্য রাস্তা নির্মাণে নির্ধারিত\\r\\n  সময়ে, মানসম্মত কাজের প্রতিশ্রুতি।\",\"image_url\":\"uploads\\/hero\\/4d63a52f6d644d771fcf7801901887e2.jpg\",\"button_text\":\"আমাদের প্রজেক্ট দেখুন\",\"button_url\":\"#\",\"sort_order\":\"1\",\"status\":\"1\",\"created_at\":\"2026-11-20 17:32:58\",\"updated_at\":\"2026-11-27 15:34:20\"}', '{\"tag\":\"রাজশাহী বিভাগ\",\"heading_before\":\"\",\"heading_hl\":\"মজবুত সড়ক, উন্নত যোগাযোগ\",\"heading_after\":\"\",\"description\":\"   সরকারি ও বেসরকারি প্রতিষ্ঠানের জন্য রাস্তা নির্মাণে নির্ধারিত\\r\\n  সময়ে, মানসম্মত কাজের প্রতিশ্রুতি।\",\"image_url\":\"uploads\\/hero\\/4d63a52f6d644d771fcf7801901887e2.jpg\",\"button_text\":\"আমাদের প্রজেক্ট দেখুন\",\"button_url\":\"#\",\"sort_order\":3,\"status\":1}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:38:54');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(106, 7, 'login', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 17:57:00'),
(107, 13, 'login_failed', 'login_credential', 13, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 22:09:50'),
(108, 7, 'login', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 22:10:12'),
(109, 7, 'logout', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 22:11:15'),
(110, 13, 'login', 'login_credential', 13, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 22:11:21'),
(111, 13, 'logout', 'login_credential', 13, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 22:12:59'),
(112, 13, 'login', 'login_credential', 13, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 22:13:05'),
(113, 7, 'login', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 12:18:08'),
(114, 7, 'login', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 09:57:25'),
(115, 7, 'logout', 'login_credential', 7, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 11:51:32'),
(116, 13, 'login', 'login_credential', 13, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 11:51:48');

-- --------------------------------------------------------

--
-- Table structure for table `cms_about`
--

CREATE TABLE `cms_about` (
  `id` int(10) UNSIGNED NOT NULL,
  `eyebrow` varchar(100) NOT NULL DEFAULT 'About Us',
  `heading` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `tick_points` text DEFAULT NULL COMMENT 'প্রতি লাইনে ১টি পয়েন্ট',
  `image_path` varchar(255) DEFAULT NULL,
  `primary_btn_text` varchar(80) NOT NULL DEFAULT 'About Us',
  `primary_btn_url` varchar(255) NOT NULL DEFAULT 'about',
  `secondary_btn_text` varchar(80) NOT NULL DEFAULT 'Contact Us',
  `secondary_btn_url` varchar(255) NOT NULL DEFAULT 'contact',
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `foundation_eyebrow` varchar(100) DEFAULT 'Our Foundation',
  `foundation_heading` varchar(180) DEFAULT 'Vision, Mission & Values',
  `expertise_eyebrow` varchar(100) DEFAULT 'Technology',
  `expertise_heading` varchar(180) DEFAULT 'Our Expertise',
  `process_eyebrow` varchar(100) DEFAULT 'Process',
  `process_heading` varchar(180) DEFAULT 'How We Work',
  `journey_heading` varchar(180) DEFAULT 'Our Business Journey',
  `journey_tagline` varchar(255) DEFAULT 'Together Turning Tech Aspirations into Achievements',
  `why_eyebrow` varchar(100) DEFAULT 'Why choose Labiba IT?',
  `why_heading` varchar(200) DEFAULT 'We Serve a Wide Variety of Industry Needs',
  `why_subtitle` varchar(200) DEFAULT 'We are serving 20+ global customers'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='হোম পেজ About Us সেকশন (একটি মাত্র রেকর্ড)';

--
-- Dumping data for table `cms_about`
--

INSERT INTO `cms_about` (`id`, `eyebrow`, `heading`, `description`, `tick_points`, `image_path`, `primary_btn_text`, `primary_btn_url`, `secondary_btn_text`, `secondary_btn_url`, `updated_at`, `foundation_eyebrow`, `foundation_heading`, `expertise_eyebrow`, `expertise_heading`, `process_eyebrow`, `process_heading`, `journey_heading`, `journey_tagline`, `why_eyebrow`, `why_heading`, `why_subtitle`) VALUES
(1, 'আমাদের সম্পর্কে', 'রাজশাহী বিভাগের অভিজ্ঞ ও বিশ্বস্ত নির্মাণ প্রতিষ্ঠান', 'আমরা দীর্ঘদিন ধরে সরকারি দপ্তর (এলজিইডি, সওজ, পানি উন্নয়ন বোর্ড, পৌরসভা ইত্যাদি) এবং বেসরকারি প্রতিষ্ঠানের টেন্ডারভিত্তিক নির্মাণ কাজ সফলভাবে সম্পন্ন করে আসছি। প্রতিটি প্রজেক্টে নকশা ও স্পেসিফিকেশন অনুযায়ী কাজ করাই আমাদের নীতি।', 'টেন্ডার নীতিমালা ও আইন মেনে স্বচ্ছ কার্যক্রম\r\nপ্রতিটি কাজের অগ্রগতি ও তথ্য উন্মুক্ত\r\n কাজ শেষে নিয়মিত তদারকি ও দায়বদ্ধতা', 'uploads/about/2d3c52dd5f3cac7202ff6ae7216b7aaa.jpg', '', '', 'আমাদের সম্পর্কে আরও জানুন', 'about', '2026-11-27 15:41:36', 'Our Foundation', 'Vision, Mission & Values', 'Technology', 'Our Expertise', 'Process', 'How We Work', 'Our Business Journey', 'Together Turning Tech Aspirations into Achievements', 'Why choose MADD Technology  IT?', 'We Serve a Wide Variety of Industry Needs', 'We are serving 20+ global customers');

-- --------------------------------------------------------

--
-- Table structure for table `cms_about_cards`
--

CREATE TABLE `cms_about_cards` (
  `id` int(10) UNSIGNED NOT NULL,
  `section_type` enum('foundation','process') NOT NULL DEFAULT 'foundation',
  `icon` varchar(80) NOT NULL DEFAULT 'bi-eye',
  `title` varchar(150) NOT NULL,
  `description` varchar(500) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cms_about_cards`
--

INSERT INTO `cms_about_cards` (`id`, `section_type`, `icon`, `title`, `description`, `sort_order`) VALUES
(64, 'foundation', 'bi-eye', 'Our Vision', 'INNOVATION WITH TECHNOLOGY -Build solution on Agility Scalable. Empower people, organizations society, by innovating and delivering leading-edge cost-effective solutions and products to streamline and thus optimize their business operations and processes.', 1),
(65, 'foundation', 'bi-bullseye', 'Our Mission', 'MADD Technology is committed to provide highest standards of development and integration of system , Process  and digitally enabled solution and service through  Understanding both the customer’s requirements and the business process involved Materialize Business requirement into Solution and development Multi-level testing the solution prior, during and post deployment Continuous training programmers on the latest technologies Managing projects according to international project management meth', 2),
(66, 'foundation', 'bi-gem', 'Our Values', 'Integrity, ownership, continuous learning and respect for people.', 3),
(67, 'process', 'bi-search', '1. Discover', 'We learn your goals, users and technical needs.', 1),
(68, 'process', 'bi-pencil-square', '2. Design', 'We plan the architecture and craft the experience.', 2),
(69, 'process', 'bi-code-slash', '3. Develop', 'Agile sprints with regular demos and testing.', 3),
(70, 'process', 'bi-rocket-takeoff', '4. Deliver', 'Launch, monitor and support for the long term.', 4);

-- --------------------------------------------------------

--
-- Table structure for table `cms_about_expertise`
--

CREATE TABLE `cms_about_expertise` (
  `id` int(10) UNSIGNED NOT NULL,
  `icon` varchar(80) NOT NULL DEFAULT 'bi-code-slash',
  `category_title` varchar(120) NOT NULL,
  `tech_chips` varchar(500) NOT NULL COMMENT 'কমা দিয়ে আলাদা করা: React, Node.js, Laravel',
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cms_about_expertise`
--

INSERT INTO `cms_about_expertise` (`id`, `icon`, `category_title`, `tech_chips`, `sort_order`) VALUES
(55, 'bi-code-slash', 'Web', 'React, Node.js, Laravel, WordPress', 1),
(56, 'bi-phone', 'Mobile', 'Flutter, Android, iOS, React Native', 2),
(57, 'bi-cloud', 'Cloud & DevOps', 'AWS, Docker, Kubernetes, CI/CD', 3),
(58, 'bi-robot', 'AI & Data', 'Machine Learning, Computer Vision, Chatbots, Analytics', 4),
(59, 'bi-cpu', 'Semicon', 'Verilog, SystemVerilog, UVM, FPGA', 5),
(60, 'bi-motherboard', 'Embedded', 'C / C++, RTOS, Linux Drivers, IoT', 6);

-- --------------------------------------------------------

--
-- Table structure for table `cms_about_stats`
--

CREATE TABLE `cms_about_stats` (
  `id` int(10) UNSIGNED NOT NULL,
  `count_from` int(11) NOT NULL DEFAULT 0,
  `count_to` int(11) NOT NULL,
  `suffix` varchar(20) DEFAULT '',
  `label` varchar(120) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cms_about_stats`
--

INSERT INTO `cms_about_stats` (`id`, `count_from`, `count_to`, `suffix`, `label`, `sort_order`) VALUES
(30, 0, 12, '+', 'বছরের অভিজ্ঞতা', 1),
(31, 0, 85, '+', 'সম্পন্ন প্রজেক্ট', 2),
(32, 0, 45, 'কি.মি.', 'রাস্তা নির্মাণ', 3),
(33, 0, 18, '+', 'ব্রিজ ও কালভার্ট', 4);

-- --------------------------------------------------------

--
-- Table structure for table `cms_about_tabs`
--

CREATE TABLE `cms_about_tabs` (
  `id` int(10) UNSIGNED NOT NULL,
  `tab_title` varchar(120) NOT NULL,
  `eyebrow` varchar(150) DEFAULT NULL,
  `heading` varchar(180) NOT NULL,
  `description` text NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `btn_text` varchar(80) DEFAULT 'About Us',
  `btn_url` varchar(255) DEFAULT 'about',
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cms_about_tabs`
--

INSERT INTO `cms_about_tabs` (`id`, `tab_title`, `eyebrow`, `heading`, `description`, `image_path`, `btn_text`, `btn_url`, `sort_order`) VALUES
(28, 'Company Mission', 'Touching Lives Through Technology', 'Our Mission', 'To help clients move to the front of innovation with superior technology, rapid delivery and uncompromised quality, while building a company that nurtures the best talent.', 'uploads/about/b14d6f3c5f7c7a3e2b4c4daa45c275e3.jpg', 'About Us', 'about', 1),
(29, 'University Collaborations', '', 'Academic Collaboration', 'We partner with universities and institutes through formal agreements, training programs and joint research.', 'uploads/about/18a43290a5f17efb88e2d499acbd6a6f.jpg', 'About Us', 'about', 2),
(30, 'Industry Excellence', '', 'Engaged & Certified', 'We follow international quality standards and stay active in industry bodies. Add your certifications here (for example ISO 9001).', 'uploads/about/df72aa98d86444f093b55dd953bd7168.jpg', 'About Us', 'about', 3);

-- --------------------------------------------------------

--
-- Table structure for table `cms_clients`
--

CREATE TABLE `cms_clients` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL COMMENT 'ক্লায়েন্টের নাম (image alt হিসেবেও ব্যবহৃত হবে)',
  `logo_image` varchar(255) NOT NULL COMMENT 'ক্লায়েন্ট লোগোর পাথ',
  `website_url` varchar(255) DEFAULT NULL COMMENT 'অপশনাল ওয়েবসাইট লিংক',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1 = Active, 0 = Inactive',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='হোম পেজ ক্লায়েন্ট লোগোসমূহ';

--
-- Dumping data for table `cms_clients`
--

INSERT INTO `cms_clients` (`id`, `name`, `logo_image`, `website_url`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(2, 'Community Bank', 'uploads/clients/0317b629a7c38b31b3f1e570da6a0f44.png', NULL, 2, 1, '2026-11-20 20:57:37', '2026-11-20 21:21:48'),
(3, 'Tex Harbour Limited', 'uploads/clients/b2e5b2706d019230eba1b161fbfd6439.png', NULL, 3, 1, '2026-11-20 20:57:37', '2026-11-20 21:25:30'),
(4, 'Neeramoy', 'uploads/clients/e8f76bddad5c21af6e115c40f0a7c6a9.jpg', NULL, 4, 1, '2026-11-20 20:57:37', '2026-11-20 21:25:53'),
(6, 'MRT', 'uploads/clients/0064123b69a51dac0ff97ad6363348d2.png', NULL, 6, 1, '2026-11-20 20:57:37', '2026-11-20 21:29:29'),
(9, 'Robi', 'uploads/clients/460766b326127f4ef3b00b017059d0a6.png', NULL, 0, 1, '2026-11-20 21:19:51', '2026-11-20 21:20:54');

-- --------------------------------------------------------

--
-- Table structure for table `cms_hero_cards`
--

CREATE TABLE `cms_hero_cards` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(120) NOT NULL COMMENT 'কার্ডের নাম (লাইন ব্রেক দিতে <br> বা newline ব্যবহার করা যাবে)',
  `badge_text` varchar(80) DEFAULT NULL COMMENT 'যেমন (Coming Soon)',
  `icon` varchar(80) DEFAULT 'bi-cpu' COMMENT 'Bootstrap Icon ক্লাস',
  `url` varchar(255) DEFAULT '#',
  `is_active_card` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 দিলে .on ক্লাস পাবে',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1 = Active, 0 = Inactive',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='হোম পেজ হিরো নিচের কার্ডসমূহ';

--
-- Dumping data for table `cms_hero_cards`
--

INSERT INTO `cms_hero_cards` (`id`, `title`, `badge_text`, `icon`, `url`, `is_active_card`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Semicon<br />Services', NULL, 'bi-cpu', 'semicon.html', 1, 1, 1, '2026-11-20 12:31:29', '2026-11-20 12:31:29'),
(2, 'Embedded<br />Services', NULL, 'bi-motherboard', 'embedded.html', 0, 2, 1, '2026-11-20 12:31:29', '2026-11-20 12:31:29'),
(3, 'Artificial<br />Intelligence', NULL, 'bi-robot', 'about.html', 0, 3, 1, '2026-11-20 12:31:29', '2026-11-20 12:31:29'),
(4, 'IT Support', '(Coming Soon)', 'bi-headset', '#', 0, 4, 1, '2026-11-20 12:31:29', '2026-11-20 12:31:29');

-- --------------------------------------------------------

--
-- Table structure for table `cms_hero_slides`
--

CREATE TABLE `cms_hero_slides` (
  `id` int(10) UNSIGNED NOT NULL,
  `tag` varchar(120) DEFAULT NULL COMMENT 'ছোট ট্যাগ লাইন',
  `heading_before` varchar(160) DEFAULT NULL COMMENT 'হাইলাইট অংশের আগের লেখা',
  `heading_hl` varchar(160) DEFAULT NULL COMMENT 'হাইলাইট (.hl) অংশের লেখা এবং image alt হিসেবেও ব্যবহৃত হবে',
  `heading_after` varchar(160) DEFAULT NULL COMMENT 'হাইলাইট অংশের পরের লেখা',
  `description` varchar(320) DEFAULT NULL COMMENT 'ক্যাপশনের সংক্ষিপ্ত বিবরণ',
  `image_url` varchar(255) NOT NULL COMMENT 'ব্যানার ছবির পাথ',
  `button_text` varchar(80) DEFAULT 'Get in touch',
  `button_url` varchar(255) DEFAULT '#',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1 = Active, 0 = Inactive',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='হোম পেজ হিরো ক্যারোসেল স্লাইড';

--
-- Dumping data for table `cms_hero_slides`
--

INSERT INTO `cms_hero_slides` (`id`, `tag`, `heading_before`, `heading_hl`, `heading_after`, `description`, `image_url`, `button_text`, `button_url`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(9, 'ব্রিজ ও সেতু নির্মাণ', '', 'টেকসই সেতু,  প্রজন্মের জন্য', '', ' আরসিসি ও পিসি গার্ডার ব্রিজ নির্মাণে প্রকৌশল মান ও নিরাপত্তায় আপসহীন।', 'uploads/hero/d0cf0ae7def33314d46290634a2e5a57.jpg', 'ব্রিজের কাজ দেখুন', 'about', 2, 1, '2026-11-20 17:15:13', '2026-11-27 15:36:16'),
(10, 'নিবন্ধিত ঠিকাদার', '', 'সময়মতো কাজ,  নিশ্চিত গুণগত মান', '', ' আধুনিক যন্ত্রপাতি ও অভিজ্ঞ দলের মাধ্যমে প্রতিটি প্রজেক্ট  সময়মতো হস্তান্তর।', 'uploads/hero/4f7391534b7a72fdcb0e0a283bed42ed.jpg', 'গ্যালারি দেখুন', 'gallery', 1, 1, '2026-11-20 17:24:42', '2026-11-27 15:38:47'),
(11, 'রাজশাহী বিভাগ', '', 'মজবুত সড়ক, উন্নত যোগাযোগ', '', '   সরকারি ও বেসরকারি প্রতিষ্ঠানের জন্য রাস্তা নির্মাণে নির্ধারিত\r\n  সময়ে, মানসম্মত কাজের প্রতিশ্রুতি।', 'uploads/hero/4d63a52f6d644d771fcf7801901887e2.jpg', 'আমাদের প্রজেক্ট দেখুন', '#', 3, 1, '2026-11-20 17:32:58', '2026-11-27 15:38:54');

-- --------------------------------------------------------

--
-- Table structure for table `cms_menu`
--

CREATE TABLE `cms_menu` (
  `id` int(10) UNSIGNED NOT NULL,
  `is_admin` int(11) DEFAULT 0,
  `parent_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'NULL = মূল মেনু, ID = সাবমেনু',
  `location` enum('header','footer','sidebar','mobile') NOT NULL DEFAULT 'header' COMMENT 'কোন মেনুর আইটেম',
  `title` varchar(150) NOT NULL COMMENT 'মেনুর নাম',
  `url` varchar(255) DEFAULT '#' COMMENT 'লিংক (পেজ সিলেক্ট না করলে বা কাস্টম লিংক হলে)',
  `page_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'ডাইনামিক পেজে লিংক করলে',
  `icon` varchar(80) DEFAULT NULL COMMENT 'আইকন ক্লাস (ঐচ্ছিক)',
  `image_url` varchar(255) DEFAULT NULL COMMENT 'ছবি (ঐচ্ছিক)',
  `target` enum('_self','_blank') NOT NULL DEFAULT '_self',
  `is_fixed_url` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0 = Editable URL, 1 = Fixed URL',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1 = Active, 0 = Inactive',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='মেনু ও সাবমেনু টেবিল';

--
-- Dumping data for table `cms_menu`
--

INSERT INTO `cms_menu` (`id`, `is_admin`, `parent_id`, `location`, `title`, `url`, `page_id`, `icon`, `image_url`, `target`, `is_fixed_url`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'header', 'হোম', 'home', NULL, NULL, NULL, '_self', 0, 1, 1, '2026-11-20 11:40:15', '2026-11-30 14:37:00'),
(16, 1, NULL, 'header', 'পরিচিতি', 'about', NULL, NULL, NULL, '_self', 1, 1, 2, '2026-11-20 11:40:15', '2026-11-30 14:37:08'),
(18, 1, 36, 'header', 'Our Team', '#', NULL, NULL, NULL, '_self', 0, 1, 2, '2026-11-20 11:40:15', '2026-11-23 10:35:17'),
(20, 0, 16, 'header', 'আমাদের সম্পর্কে', 'about', NULL, NULL, NULL, '_self', 0, 1, 1, '2026-11-20 11:40:15', '2026-11-27 23:14:29'),
(21, 1, NULL, 'header', 'গ্যালারি', 'gallery', NULL, NULL, NULL, '_self', 0, 1, 6, '2026-11-20 11:40:15', '2026-12-01 11:23:55'),
(22, 1, NULL, 'header', 'যোগাযোগ', 'contact', NULL, NULL, NULL, '_self', 0, 1, 7, '2026-11-20 11:40:15', '2026-12-01 09:43:49'),
(23, 0, NULL, 'header', 'কোটেশন চান', 'quotation', NULL, NULL, NULL, '_self', 0, 1, 8, '2026-11-20 11:40:15', '2026-11-27 23:18:40'),
(24, 0, NULL, 'sidebar', 'FAQ', 'faq', NULL, NULL, NULL, '_self', 0, 1, 5, '2026-11-21 14:36:56', '2026-11-23 09:25:01'),
(25, 0, NULL, 'footer', 'Career', '#', NULL, NULL, NULL, '_self', 0, 1, 14, '2026-11-21 14:37:16', '2026-11-21 14:37:16'),
(26, 1, NULL, 'sidebar', 'Privacy Policy', 'privacy-policy', NULL, NULL, NULL, '_self', 1, 1, 8, '2026-11-21 14:37:36', '2026-11-23 09:16:15'),
(27, 0, NULL, 'footer', 'যোগাযোগ', 'contact', NULL, NULL, NULL, '_self', 0, 1, 9, '2026-11-21 14:37:51', '2026-11-27 23:18:06'),
(28, 0, NULL, 'header', 'কাজের ধরন', 'service', NULL, NULL, NULL, '_self', 0, 1, 3, '2026-11-22 10:38:38', '2026-12-01 11:22:43'),
(30, 0, NULL, 'header', 'প্রজেক্ট', 'projects', NULL, NULL, NULL, '_self', 0, 1, 4, '2026-11-22 11:52:13', '2026-12-01 10:55:46'),
(33, 1, NULL, 'sidebar', 'Terms & Conditions', 'terms-and-conditions', NULL, NULL, NULL, '_self', 1, 1, 10, '2026-11-23 08:48:24', '2026-11-23 09:16:04'),
(34, 1, NULL, 'sidebar', 'Login', 'login', NULL, NULL, NULL, '_self', 1, 1, 4, '2026-11-23 08:50:25', '2026-11-23 09:16:08'),
(36, 0, 16, 'header', 'আমাদের যাত্রা', 'about#journey', NULL, NULL, NULL, '_self', 0, 1, 2, '2026-11-23 10:35:00', '2026-11-27 23:15:27');

-- --------------------------------------------------------

--
-- Table structure for table `cms_pages`
--

CREATE TABLE `cms_pages` (
  `id` int(10) UNSIGNED NOT NULL,
  `is_admin` int(11) NOT NULL DEFAULT 0,
  `slug` varchar(160) NOT NULL,
  `title` varchar(220) NOT NULL COMMENT 'পেজের মূল টাইটেল',
  `subtitle` varchar(255) DEFAULT NULL COMMENT 'সাব-টাইটেল',
  `banner_image` varchar(255) DEFAULT NULL COMMENT 'উপরের ব্যানার/হিরো ছবি',
  `content_title` varchar(220) DEFAULT NULL COMMENT 'ছবির নিচে / মূল কনটেন্টের ঠিক উপরের টাইটেল',
  `category_name` varchar(120) DEFAULT NULL COMMENT 'যেমন: Semicon, Insights',
  `author_name` varchar(120) DEFAULT NULL COMMENT 'যেমন: Editorial Team',
  `content` longtext DEFAULT NULL COMMENT 'বিস্তারিত কনটেন্ট (২০০ - ৪০০০+ লাইনের বড় লেখাও রাখা যাবে)',
  `gallery_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'একাধিক ছবি: ["uploads/1.jpg","uploads/2.jpg"]' CHECK (json_valid(`gallery_images`)),
  `file` varchar(255) DEFAULT NULL COMMENT 'সংযুক্ত ফাইল (PDF, DOC ইত্যাদি)',
  `related_position` enum('none','right','bottom') NOT NULL DEFAULT 'bottom' COMMENT 'রিলেটেড পেজ ডানে না নিচে থাকবে',
  `related_page_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'রিলেটেড পেজের ID লিস্ট, যেমন [1, 2, 3]' CHECK (json_valid(`related_page_ids`)),
  `meta_title` varchar(220) DEFAULT NULL,
  `meta_description` varchar(320) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1 = Active, 0 = Inactive',
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ডাইনামিক CMS পেজ';

--
-- Dumping data for table `cms_pages`
--

INSERT INTO `cms_pages` (`id`, `is_admin`, `slug`, `title`, `subtitle`, `banner_image`, `content_title`, `category_name`, `author_name`, `content`, `gallery_images`, `file`, `related_position`, `related_page_ids`, `meta_title`, `meta_description`, `sort_order`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(3, 0, 'ip-soc-verification', 'IP / SoC Verification', 'We excel in IP migration, seamlessly transitioning your work to next-generation projects swiftly. ', 'uploads/pages/24246a475a86a594364da87daf538f78.jpg', 'BITSILICA provides a comprehensive range', 'Network', 'Md Litan Sarkar', 'BITSILICA provides a comprehensive range of IP/SoC Verification services to ensure the success of your projects. Our expertise encompasses various domains, including Functional Verification, Formal Verification, Gate Level Simulations (GLS), and Power-aware Verification. With a deep understanding of ARM architectures and a vast array of protocols such as Ethernet, PCIe, USB, CXL, SPI, I2C, UART, APB, AHB, AXI, ACE, CHI, and DDR memory controllers, we offer tailored solutions with unwavering focus and adherence to project timelines.\r\n\r\nWe excel in IP migration, seamlessly transitioning your work to next-generation projects swiftly. Our proficient team handles all aspects of IP and SoC verification, from test plans to coverage closure. Leveraging industry-standard Design and Verification languages like VHDL, Verilog, System Verilog, and UVM, we swiftly establish verification environments to expedite the process.\r\n\r\nAt BITSILICA, we harness the power of cutting-edge tools, including industry-leading TB Environments, Verification IPs, Test Case Libraries, Assertions, and Coverage tools. By integrating AI/ML methodologies, we enhance the chip verification cycle by accelerating coverage closure. Our unwavering commitment to quality ensures that our solutions and services align with industry standards.\r\n\r\nWith cost-effective solutions and a proven track record of delivering exceptional results, we have earned the trust of numerous semiconductor design companies. Choose BITSILICA as your reliable partner in IP/SoC Verification, and let us empower your success in the ever-evolving semiconductor landscape.', '[\"uploads\\/pages\\/gallery\\/1c233eaeab1452ae3913c76031a95846.jpg\"]', '', 'right', '[11,10]', NULL, NULL, 0, 1, NULL, NULL, '2026-11-20 18:43:02', '2026-11-22 11:58:45', NULL),
(10, 1, 'embedded-services', 'Embedded Services', 'Reliable firmware and device software', 'uploads/pages/eb3b47759a743d0334d62c798f2c88e9.jpg', 'Software Built for Real Devices', 'Why Us', '', 'We deliver firmware, drivers and platform software optimised for performance, power and long-term reliability.', '[\"uploads\\/pages\\/gallery\\/5cf2e6a1f0021fe4bd8073c40dd6a795.jpg\"]', 'uploads/pages/files/company-profile.pdf', 'bottom', NULL, NULL, NULL, 0, 1, NULL, NULL, '2026-11-20 19:08:47', '2026-11-22 15:37:58', NULL),
(11, 1, 'semicon-services', 'Semicon Services', 'From silicon concept to first-pass success', 'uploads/pages/aa72a67d7245a4cb23450f1dfa470efe.jpg', 'Our Specialized Semicon Services', 'Why Us', '', 'Our engineers support every stage of the chip design cycle with proven methodology and industry-standard tools.', '[\"uploads\\/pages\\/gallery\\/7d417d2bb69bb27032b3be9014f85af2.jpg\"]', NULL, 'none', '[10,3]', NULL, NULL, 0, 1, NULL, NULL, '2026-11-22 10:37:25', '2026-11-22 12:39:17', NULL),
(12, 0, 'service', 'Our Services', 'We build scalable, high-performing digital solutions tailored to grow your business.', 'uploads/pages/1d255d72507614bec4cb981dd130836a.jpg', 'Services Tailored to Your Success', '', '', 'Providing reliable, transparent, and result-oriented legal consultancy.', NULL, NULL, 'none', NULL, NULL, NULL, 0, 1, NULL, NULL, '2026-11-23 10:21:30', '2026-11-23 10:31:54', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cms_page_cards`
--

CREATE TABLE `cms_page_cards` (
  `id` int(10) UNSIGNED NOT NULL,
  `page_id` int(10) UNSIGNED NOT NULL,
  `icon` varchar(100) NOT NULL DEFAULT 'bi-cpu',
  `title` varchar(180) NOT NULL,
  `description` varchar(500) NOT NULL,
  `link_url` varchar(255) NOT NULL DEFAULT 'quotation.html',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='CMS পেইজের সার্ভিস কার্ড';

--
-- Dumping data for table `cms_page_cards`
--

INSERT INTO `cms_page_cards` (`id`, `page_id`, `icon`, `title`, `description`, `link_url`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(23, 11, 'bi bi-check2-square', 'IP / SoC Verification', 'Test plan to coverage closure for IP, subsystem and SoC verification.', '', 1, 1, '2026-11-22 11:49:45', '2026-11-22 11:49:45'),
(24, 11, 'bi bi-diagram-3', 'ASIC / RTL Design', 'Architecture, microarchitecture, RTL design, integration and synthesis.', '', 2, 1, '2026-11-22 11:49:45', '2026-11-22 11:49:45'),
(25, 11, 'bi bi-layers', 'Physical Design &amp; STA', 'RTL-to-GDSII flow with place and route, timing and physical checks', 'quotation', 3, 1, '2026-11-22 11:49:45', '2026-11-22 11:49:45'),
(26, 11, 'bi bi-motherboard', 'FPGA Design', 'Prototyping and validation on leading FPGA platforms', '', 4, 1, '2026-11-22 11:49:45', '2026-11-22 11:49:45'),
(27, 11, 'bi bi-activity', 'Design for Testability', 'Scan, ATPG, BIST and JTAG for high-quality first-pass silicon', '', 5, 1, '2026-11-22 11:49:45', '2026-11-22 11:49:45'),
(36, 10, 'bi bi-usb-symbol', 'Device Drivers', 'Kernel-level and custom drivers for USB, PCI and UART.', '', 1, 1, '2026-11-22 15:37:58', '2026-11-22 15:37:58'),
(37, 10, 'bi bi-camera-video', 'Multimedia', 'HD audio/video, camera systems and real-time streaming.', '', 2, 1, '2026-11-22 15:37:58', '2026-11-22 15:37:58'),
(38, 10, 'bi bi-car-front', 'Automotive', 'AUTOSAR, ADAS, infotainment and telematics software', '', 3, 1, '2026-11-22 15:37:58', '2026-11-22 15:37:58'),
(39, 10, 'bi bi-broadcast', 'Modem', '5G, Wi-Fi, Bluetooth and LTE connectivity solutions.', '', 4, 1, '2026-11-22 15:37:58', '2026-11-22 15:37:58'),
(40, 10, 'bi bi-hdd-network', 'Internet of Things', 'Smart sensors, edge computing and secure IoT connectivity', '', 5, 1, '2026-11-22 15:37:58', '2026-11-22 15:37:58'),
(50, 12, 'icon bi bi-code', 'Software Development', 'MADD Technology offers comprehensive software development services, creating tailored solutions to m...', '', 1, 1, '2026-11-23 10:33:21', '2026-11-23 10:33:21'),
(51, 12, 'icon bi bi-server', 'Web Development', 'MADD Technology offers web development services, building websites and web applications. We develop ...', '', 2, 1, '2026-11-23 10:33:21', '2026-11-23 10:33:21'),
(52, 12, 'icon bi bi-phone', 'App Development', 'Mobile App DevelopmentMADD Technology designs and develops mobile applications for iOS and Android p...', '', 3, 1, '2026-11-23 10:33:21', '2026-11-23 10:33:21'),
(53, 12, 'icon bi bi-headset', 'Business Support Solution', 'We develop Business Support Solution as per client business’s need that tailors all E2E business p...', '', 4, 1, '2026-11-23 10:33:21', '2026-11-23 10:33:21'),
(54, 12, 'icon bi bi-vector-pen', 'UI/UX Design', 'MADD Technology provides UI/UX design services, creating user-friendly and engaging digital experien...', '', 5, 1, '2026-11-23 10:33:21', '2026-11-23 10:33:21');

-- --------------------------------------------------------

--
-- Table structure for table `cms_page_highlights`
--

CREATE TABLE `cms_page_highlights` (
  `id` int(10) UNSIGNED NOT NULL,
  `page_id` int(10) UNSIGNED NOT NULL,
  `icon` varchar(100) NOT NULL DEFAULT 'bi-check-circle-fill',
  `point_text` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='CMS পেইজের হাইলাইট পয়েন্ট';

--
-- Dumping data for table `cms_page_highlights`
--

INSERT INTO `cms_page_highlights` (`id`, `page_id`, `icon`, `point_text`, `sort_order`, `status`) VALUES
(17, 11, 'bi-check-circle-fill', 'End-to-end RTL-to-GDSII support', 1, 1),
(18, 11, 'bi-check-circle-fill', 'Experienced verification and design teams', 2, 1),
(19, 11, 'bi-check-circle-fill', 'Flexible engagement models', 3, 1),
(20, 11, 'bi-check-circle-fill', 'On-time, quality-first delivery', 4, 1),
(37, 10, 'bi-check-circle-fill', 'Linux, RTOS and bare-metal expertise', 1, 1),
(38, 10, 'bi-check-circle-fill', 'Automotive, IoT and multimedia domains', 2, 1),
(39, 10, 'bi-check-circle-fill', 'Rigorous testing and validation', 3, 1),
(40, 10, 'bi-check-circle-fill', 'Long-term maintenance support', 4, 1);

-- --------------------------------------------------------

--
-- Table structure for table `cms_projects`
--

CREATE TABLE `cms_projects` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `slug` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `short_description` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `highlights` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `gallery_images` text DEFAULT NULL,
  `status` enum('done','running') NOT NULL DEFAULT 'running',
  `client` varchar(150) NOT NULL,
  `location` varchar(150) NOT NULL,
  `quantity` varchar(100) NOT NULL,
  `contract_value` varchar(100) NOT NULL,
  `duration` varchar(100) NOT NULL,
  `progress` tinyint(3) UNSIGNED DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cms_projects`
--

INSERT INTO `cms_projects` (`id`, `category_id`, `slug`, `title`, `short_description`, `description`, `highlights`, `image`, `gallery_images`, `status`, `client`, `location`, `quantity`, `contract_value`, `duration`, `progress`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, '9002', 'বাঘা–চারঘাট সংযোগ সড়ক উন্নয়ন', 'cc', 'c', NULL, 'uploads/projects/8a2def2df6aa2130c996e7d7d2704cfc.jpg', NULL, 'done', 'এলজিইডি', 'রাজশাহী', '৪.৫ কি.মি.', '৩.২ কোটি', '২০২৩ – ২০২৪', NULL, 1, 1, '2026-11-30 12:39:02', '2026-11-30 14:37:57'),
(2, 1, '171726', '৬০ মিটার আরসিসি গার্ডার ব্রিজ নির্মাণ', NULL, NULL, NULL, 'uploads/projects/c9033b239c4e1318af187c2fad8f554f.jpg', NULL, 'running', 'সওজ', 'নাটোর', '৬০ মিটার', '৫.৮ কোটি', '২০২২ – ২০২৪', 50, 2, 1, '2026-11-30 14:13:30', NULL),
(3, 2, '900200', 'পিসি গার্ডার সেতু নির্মাণ প্রকল্প', NULL, NULL, NULL, 'uploads/projects/fc56f3769ce775eb0f3760a219c8e585.jpg', NULL, 'running', 'এলজিইডি', 'সিরাজগঞ্জ', '৯০ মিটার', '৮.৪ কোটি', '২০২৬ – চলমান', 56, 3, 1, '2026-11-30 14:15:08', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cms_project_categories`
--

CREATE TABLE `cms_project_categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cms_project_categories`
--

INSERT INTO `cms_project_categories` (`id`, `name`, `slug`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'রাস্তা', 'road', 1, 1, '2026-11-30 12:26:53', NULL),
(2, 'ব্রিজ/সেতু', 'bridge', 2, 1, '2026-11-30 12:26:53', NULL),
(3, 'অন্যান্য', 'other', 3, 1, '2026-11-30 12:26:53', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `send_channel` varchar(20) NOT NULL DEFAULT 'email',
  `status` enum('unread','read','replied') NOT NULL DEFAULT 'unread',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='কন্টাক্ট ফর্ম মেসেজসমূহ';

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `organization` varchar(150) DEFAULT NULL COMMENT 'প্রতিষ্ঠানের নাম (থাকলে)',
  `address` varchar(255) DEFAULT NULL,
  `avatar_path` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='কাস্টমার/প্রতিষ্ঠান প্রোফাইল (লগইন login_credential এ)';

-- --------------------------------------------------------

--
-- Table structure for table `employee_testimonials`
--

CREATE TABLE `employee_testimonials` (
  `id` int(11) NOT NULL,
  `employee_name` varchar(150) NOT NULL,
  `designation` varchar(150) NOT NULL,
  `quote_text` text NOT NULL,
  `avatar_image` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee_testimonials`
--

INSERT INTO `employee_testimonials` (`id`, `employee_name`, `designation`, `quote_text`, `avatar_image`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Employee Name', 'Senior Delivery Manager', 'Great company with an enthusiastic working environment, a young and energetic team and good work-life balance.', 'assets/images/avatar-1.jpg', 1, 1, '2026-11-23 04:43:43', '2026-11-23 04:43:43'),
(2, 'Employee Name', 'Software Engineer', 'A good place for learning and improving skills, with supportive management and friendly colleagues.', 'assets/images/avatar-2.jpg', 2, 1, '2026-11-23 04:43:43', '2026-11-23 04:43:43'),
(3, 'Employee Name', 'Human Resource', 'Excellent support from the team and management. A nice culture and flexible working hours.', 'assets/images/avatar-3.jpg', 3, 1, '2026-11-23 04:43:43', '2026-11-23 04:43:43');

-- --------------------------------------------------------

--
-- Table structure for table `equipment`
--

CREATE TABLE `equipment` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `work_type` varchar(150) DEFAULT NULL,
  `qty` varchar(30) NOT NULL,
  `icon` varchar(80) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `equipment`
--

INSERT INTO `equipment` (`id`, `name`, `work_type`, `qty`, `icon`, `sort_order`) VALUES
(1, 'ডাম্প ট্রাক', 'উপকরণ পরিবহন', '৬ টি', 'bi-truck', 1),
(2, 'রোড রোলার', 'সড়ক কম্প্যাকশন', '৩ টি', 'bi-gear-wide-connected', 2),
(3, 'পেভার মেশিন', 'পিচঢালাই', '১ টি', 'bi-cone-striped', 3),
(4, 'এক্সকাভেটর', 'মাটি কাটা ও খনন', '২ টি', 'bi-minecart-loaded', 4),
(5, 'কংক্রিট মিক্সার', 'আরসিসি ঢালাই', '৫ টি', 'bi-box-seam', 5),
(6, 'ওয়াটার ট্যাংকার', 'কিউরিং ও ধুলা নিয়ন্ত্রণ', '৩ টি', 'bi-droplet-half', 6);

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` int(11) NOT NULL,
  `question` varchar(500) NOT NULL,
  `answer` text NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'IT Solutions: Software & Web Development, Mobile Apps, CRM, ERP', 'MADD Technology is a trusted reseller and importer of a wide range of high-quality electrical components and systems. We provide reliable products for various industrial, commercial, and infrastructure projects. Our strong relationships with leading manufacturers ensure that you have access to the best materials, competitive pricing, and timely delivery. We are committed to supplying the essential electrical infrastructure that powers your operations safely and efficiently.', 1, 1, '2026-11-23 03:22:56', '2026-11-23 04:06:48'),
(3, 'Electrical Solutions: Reseller & Importer', 'MADD Technology is a trusted reseller and importer of a wide range of high-quality electrical components and systems. We provide reliable products for various industrial, commercial, and infrastructure projects. Our strong relationships with leading manufacturers ensure that you have access to the best materials, competitive pricing, and timely delivery. We are committed to supplying the essential electrical infrastructure that powers your operations safely and efficiently.', 2, 1, '2026-11-23 03:22:56', '2026-11-23 04:07:49'),
(4, 'Telecommunications Solutions', 'MADD Technology has a proven track record in the telecommunications sector, including specialized work within significant infrastructure projects such as the Metro Rail. Our expertise in this domain encompasses:\r\n\r\nCommunication Network Design and Implementation: We design and implement robust communication networks critical for the safe and efficient operation of metro rail systems, including passenger information systems, operational control centers, and signaling networks.\r\nFiber Optic Infrastructure: We deploy and manage fiber optic cables, providing the high-bandwidth backbone necessary for modern metro rail communication systems.\r\nWireless Communication Solutions: We implement wireless technologies to support various applications within the metro rail environment, ensuring seamless connectivity for both operations and passenger services.\r\nSystem Integration: We ensure that all telecommunication components are seamlessly integrated with other critical systems within the metro rail infrastructure, guaranteeing reliable and efficient operation.\r\nOur experience in demanding environments like metro rail showcases our capability to handle complex telecommunication projects with precision and reliability.', 3, 1, '2026-11-23 03:22:56', '2026-11-23 04:08:22'),
(5, 'Technical Consulting', 'Leverage the expertise of MADD Technology\'s seasoned technical consultants to navigate the complexities of the modern technology landscape. Our consultants provide strategic guidance and actionable insights to help your business make informed decisions and achieve its objectives.\r\n\r\nOur technical consulting services encompass:\r\n\r\nIT Strategy and Roadmap Development: We work with you to define your long-term technology vision and create a clear roadmap for implementation.\r\nTechnology Assessment and Selection: We analyze your current IT infrastructure and business needs to recommend the most suitable technologies and solutions.\r\nArchitecture Design and Planning: Our consultants design scalable and robust IT architectures that align with your business goals.\r\nSystem Integration Strategies: We develop strategies for seamlessly integrating diverse systems and applications to optimize efficiency.\r\nIT Infrastructure Optimization: We identify opportunities to improve the performance, reliability, and cost-effectiveness of your IT infrastructure.\r\nCloud Adoption Guidance: We provide expert advice on migrating to and managing cloud-based solutions.\r\nCybersecurity Consulting: We help you assess and strengthen your security posture to protect your valuable data and assets.\r\nWhether you need strategic advice on a specific project or ongoing guidance on your overall IT strategy, Madd Technology\'s technical consultants are here to provide the expertise you need to succeed.', 4, 1, '2026-11-23 03:22:56', '2026-11-23 04:08:48');

-- --------------------------------------------------------

--
-- Table structure for table `gallery_items`
--

CREATE TABLE `gallery_items` (
  `id` int(11) UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery_items`
--

INSERT INTO `gallery_items` (`id`, `title`, `image_path`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Office View', 'uploads/gallery/847c0854014a35428c0fd2448139cf4f.jpg', 1, 1, '2026-11-21 15:07:24', '2026-11-21 15:32:10'),
(2, 'বাঘা–চারঘাট সংযোগ সড়ক উন্নয়ন', 'uploads/gallery/df9cb3b7e6f31a5497d0ed5bff3a108c.jpg', 2, 1, '2026-11-21 15:07:24', '2026-11-30 14:18:55'),
(3, 'Hardware Lab', 'uploads/gallery/3f00764b72dc8f279ad24637d33cf662.jpg', 3, 1, '2026-11-21 15:07:24', '2026-11-21 15:43:54'),
(4, 'Server Rack', 'uploads/gallery/7f9cc67dc0331b677b69065ecb022f45.jpg', 4, 1, '2026-11-21 15:07:24', '2026-11-21 15:44:43'),
(5, 'Team Collaboration', 'uploads/gallery/d3f866e9b62646b5b5478c6cbcf890ab.jpg', 5, 1, '2026-11-21 15:07:24', '2026-11-21 15:45:35'),
(7, 'Workspace', 'uploads/gallery/42ee0df4db0726f706d91c054c27cc70.jpg', 7, 1, '2026-11-21 15:07:24', '2026-11-21 15:45:45'),
(8, 'Team Outing', 'uploads/gallery/ce7ae8d70d8d04f649f3669accbd07bb.jpg', 8, 1, '2026-11-21 15:07:24', '2026-11-21 15:46:07'),
(10, 'Responsive Website', 'uploads/gallery/88304a98d1fe7b833e4be0a57791d12a.jpg', 1, 1, '2026-11-21 15:35:33', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `legal_documents`
--

CREATE TABLE `legal_documents` (
  `id` int(11) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `banner_image` varchar(255) DEFAULT 'images/banner-legal.jpg',
  `last_updated` date NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `legal_documents`
--

INSERT INTO `legal_documents` (`id`, `slug`, `title`, `subtitle`, `banner_image`, `last_updated`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'terms-and-conditions', 'Terms & Conditions', 'Please read these terms before using our website and services', 'images/banner-legal.jpg', '2026-11-21', 1, '2026-11-23 03:00:56', '2026-11-23 03:00:56'),
(2, 'privacy-policy', 'Privacy Policy', 'How we collect, use and protect your information', 'images/banner-legal.jpg', '2026-11-23', 1, '2026-11-23 03:00:57', '2026-11-23 03:08:59');

-- --------------------------------------------------------

--
-- Table structure for table `legal_sections`
--

CREATE TABLE `legal_sections` (
  `id` int(11) NOT NULL,
  `document_id` int(11) NOT NULL,
  `section_number` int(11) NOT NULL,
  `heading` varchar(255) NOT NULL,
  `body_html` text DEFAULT NULL,
  `bullet_points` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`bullet_points`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `legal_sections`
--

INSERT INTO `legal_sections` (`id`, `document_id`, `section_number`, `heading`, `body_html`, `bullet_points`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Acceptance of Terms', '<p>By accessing this website or using our services, you agree to be bound by these Terms &amp; Conditions. If you do not agree, please do not use the site.</p>', NULL, '2026-11-23 03:00:56', '2026-11-23 03:00:56'),
(2, 1, 2, 'Our Services', '<p>Labiba IT provides IT, software, semiconductor and embedded engineering services. The scope, timeline and cost of each project are defined in a written quotation or agreement.</p>', NULL, '2026-11-23 03:00:56', '2026-11-23 03:00:56'),
(3, 1, 3, 'Use of the Website', '<p>You agree to use this website lawfully and not to:</p>', '[\"Attempt to gain unauthorised access to our systems\", \"Upload harmful code or interfere with site operation\", \"Use our content in a misleading or unlawful way\"]', '2026-11-23 03:00:56', '2026-11-23 03:00:56'),
(4, 1, 4, 'Quotations & Payments', '<p>Quotations are estimates valid for the period stated. Payment terms are set out in the project agreement. Prices may change if the project scope changes.</p>', NULL, '2026-11-23 03:00:56', '2026-11-23 03:00:56'),
(5, 1, 5, 'Intellectual Property', '<p>All content on this website, including text, graphics and logos, belongs to Labiba IT or its licensors. Ownership of project deliverables is defined in the project agreement.</p>', NULL, '2026-11-23 03:00:56', '2026-11-23 03:00:56'),
(6, 1, 6, 'Confidentiality', '<p>We treat client information as confidential and are happy to sign a Non-Disclosure Agreement (NDA) on request.</p>', NULL, '2026-11-23 03:00:56', '2026-11-23 03:00:56'),
(7, 1, 7, 'Limitation of Liability', '<p>To the extent permitted by law, Labiba IT is not liable for indirect or consequential losses arising from the use of this website or our services.</p>', NULL, '2026-11-23 03:00:56', '2026-11-23 03:00:56'),
(8, 1, 8, 'Termination', '<p>We may suspend or end access to the website or services if these terms are violated.</p>', NULL, '2026-11-23 03:00:56', '2026-11-23 03:00:56'),
(9, 1, 9, 'Governing Law', '<p>These terms are governed by the laws of Bangladesh.</p>', NULL, '2026-11-23 03:00:56', '2026-11-23 03:00:56'),
(10, 1, 10, 'Changes to These Terms', '<p>We may update these terms at any time. Continued use of the site means you accept the updated terms.</p>', NULL, '2026-11-23 03:00:56', '2026-11-23 03:00:56'),
(11, 1, 11, 'Contact Us', '<p>If you have any questions, please contact us at <a href=\"mailto:info@example.com\">info@example.com</a> or visit our <a href=\"contact.html\">Contact page</a>.</p>', NULL, '2026-11-23 03:00:56', '2026-11-23 03:00:56'),
(24, 2, 1, 'Introduction', '<p>Labiba IT (\"we\", \"us\", \"our\") respects your privacy. This policy explains what information we collect when you use our website and services, and how we use and protect it.</p>', NULL, '2026-11-23 03:09:00', '2026-11-23 03:09:00'),
(25, 2, 2, 'Information We Collect', '<p>We may collect the following information:</p>', '[\"Contact details you provide, such as name, email address and phone number\",\"Company and project details submitted in quotation or contact forms\",\"Technical data such as IP address, browser type and pages visited\",\"Job application details sent to our Career team\"]', '2026-11-23 03:09:00', '2026-11-23 03:09:00'),
(26, 2, 3, 'How We Use Your Information', NULL, '[\"To respond to your enquiries and provide quotations\",\"To deliver and improve our services\",\"To process job applications\",\"To keep our website secure and understand how it is used\"]', '2026-11-23 03:09:00', '2026-11-23 03:09:00'),
(27, 2, 4, 'Cookies', '<p>We may use cookies and similar technologies to improve your browsing experience and analyse traffic. You can control cookies through your browser settings.</p>', NULL, '2026-11-23 03:09:00', '2026-11-23 03:09:00'),
(28, 2, 5, 'Sharing of Information', '<p>We do not sell your personal information. We may share it with trusted service providers who help us operate our business, or when required by law.</p>', NULL, '2026-11-23 03:09:00', '2026-11-23 03:09:00'),
(29, 2, 6, 'Data Security', '<p>We apply reasonable technical and organisational measures to protect your data. However, no method of transmission over the internet is completely secure.</p>', NULL, '2026-11-23 03:09:00', '2026-11-23 03:09:00'),
(30, 2, 7, 'Data Retention', '<p>We keep your information only as long as necessary for the purposes described in this policy or as required by law.</p>', NULL, '2026-11-23 03:09:00', '2026-11-23 03:09:00'),
(31, 2, 8, 'Your Rights', '<p>You may request access to, correction of, or deletion of your personal information at any time by contacting us.</p>', NULL, '2026-11-23 03:09:00', '2026-11-23 03:09:00'),
(32, 2, 9, 'Third-Party Links', '<p>Our website may link to external sites. We are not responsible for the privacy practices of those sites.</p>', NULL, '2026-11-23 03:09:00', '2026-11-23 03:09:00'),
(33, 2, 10, 'Children\'s Privacy', '<p>Our services are not directed to children under 13, and we do not knowingly collect their information.</p>', NULL, '2026-11-23 03:09:00', '2026-11-23 03:09:00'),
(34, 2, 11, 'Changes to This Policy', '<p>We may update this policy from time to time. The latest version will always be available on this page.</p>', NULL, '2026-11-23 03:09:00', '2026-11-23 03:09:00'),
(35, 2, 12, 'Contact Us', '<p>If you have any questions, please contact us at <a href=\"mailto:info@example.com\">info@example.com</a> or visit our <a href=\"contact.html\">Contact page</a>.</p>', NULL, '2026-11-23 03:09:00', '2026-11-23 03:09:00');

-- --------------------------------------------------------

--
-- Table structure for table `login_credential`
--

CREATE TABLE `login_credential` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_type` enum('staff','customer') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'কোন প্রোফাইল টেবিলে user_id যাবে',
  `user_id` int(10) UNSIGNED NOT NULL COMMENT 'staff.id বা customers.id',
  `role_id` int(10) UNSIGNED NOT NULL,
  `username` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'ইংরেজি ছোট অক্ষর/সংখ্যা/_ . -; @ থাকবে না ও ফোন নম্বরের মতো হবে না',
  `email` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'ছোট হাতের অক্ষরে',
  `phone_no` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'সবসময় 01XXXXXXXXX ফরম্যাটে (+880 ছাড়া)',
  `password_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'bcrypt',
  `must_change_password` tinyint(1) NOT NULL DEFAULT 0,
  `failed_login_count` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `locked_until` datetime DEFAULT NULL,
  `otp_hash` char(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'ভবিষ্যতের OTP লগইন/রিসেটের জন্য — কোডের SHA-256, সরল কোড নয়',
  `otp_expiry` datetime DEFAULT NULL,
  `remember_token_hash` char(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'ভবিষ্যতের "আমাকে মনে রাখো" এর জন্য — টোকেনের SHA-256',
  `is_active` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1 = চালু, 0 = বন্ধ',
  `last_login_at` datetime DEFAULT NULL,
  `last_login_ip` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL COMMENT 'সফট ডিলিট'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_credential`
--

INSERT INTO `login_credential` (`id`, `user_type`, `user_id`, `role_id`, `username`, `email`, `phone_no`, `password_hash`, `must_change_password`, `failed_login_count`, `locked_until`, `otp_hash`, `otp_expiry`, `remember_token_hash`, `is_active`, `last_login_at`, `last_login_ip`, `created_at`, `updated_at`, `deleted_at`) VALUES
(7, 'staff', 1, 2, 'admin', NULL, NULL, '$2y$12$FwyduyO9rnthyX10qoujJO7gARQtBLUUman/U0pczFXxC00mcGt1G', 0, 0, NULL, NULL, NULL, NULL, 1, '2026-12-01 09:57:25', '::1', '2026-11-18 21:03:25', '2026-12-01 09:57:25', NULL),
(9, 'staff', 5, 2, 'shyam', 'ma@gmail.com', '01829107468', '$2y$12$ri/iGkAuzZ2yAAyhyC8sk.xtPtcaxCzLuMWQsnTwBoKXWRaBIT3xu', 1, 0, NULL, NULL, NULL, NULL, 1, '2026-11-21 00:03:36', '::1', '2026-11-20 22:11:51', '2026-11-21 00:06:29', NULL),
(12, 'staff', 14, 2, 'ridhima_deopa', NULL, NULL, '$2y$10$stQumOQPNNsyPVFl73e40eSUW7xlAeHU5QFso9Pxp0sn7DR9YpLkO', 1, 0, '2026-11-21 09:41:22', NULL, NULL, NULL, 1, NULL, NULL, '2026-11-20 22:48:25', '2026-11-21 09:26:22', NULL),
(13, 'staff', 8, 2, 'maddtechbd', NULL, '01819210127', '$2y$12$BD6EHF06SWPEeyy/YRy5HeufKw8B6O8XptugNpJEse.1rbTzKLJvW', 0, 0, NULL, NULL, NULL, NULL, 1, '2026-12-01 11:51:48', '::1', '2026-11-21 00:02:10', '2026-12-01 11:51:48', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` int(10) UNSIGNED NOT NULL,
  `media_type` enum('image','document','video','other') NOT NULL DEFAULT 'image',
  `file_name` varchar(190) NOT NULL,
  `original_name` varchar(255) DEFAULT NULL,
  `file_path` varchar(255) NOT NULL COMMENT 'যেমন uploads/2026/11/road-1.jpg বা images/g1.svg',
  `mime_type` varchar(100) DEFAULT NULL,
  `file_size` int(10) UNSIGNED DEFAULT NULL COMMENT 'বাইট',
  `width` smallint(5) UNSIGNED DEFAULT NULL,
  `height` smallint(5) UNSIGNED DEFAULT NULL,
  `alt_text` varchar(255) DEFAULT NULL COMMENT 'অ্যাক্সেসিবিলিটি ও SEO',
  `uploaded_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='আপলোড করা সব ফাইল';

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(80) NOT NULL,
  `slug` varchar(60) NOT NULL COMMENT 'header, footer_links, footer_works',
  `location` enum('header','footer','sidebar','mobile','other') NOT NULL DEFAULT 'header',
  `description` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='মেনুর গ্রুপ';

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `menu_id` int(10) UNSIGNED NOT NULL,
  `parent_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'NULL = মূল মেনু; মান থাকলে সাবমেনু',
  `title` varchar(100) NOT NULL COMMENT 'বাংলা নাম',
  `title_en` varchar(100) DEFAULT NULL COMMENT 'ইংরেজি নাম (ভবিষ্যতে দ্বিভাষিক সাইটের জন্য)',
  `url` varchar(255) DEFAULT NULL COMMENT 'লিংক; শুধু ড্রপডাউনের প্যারেন্ট হলে NULL রাখুন',
  `page_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'ডাইনামিক পেজে লিংক করলে',
  `icon` varchar(60) DEFAULT NULL COMMENT 'Bootstrap Icons, যেমন bi-signpost-split',
  `item_type` enum('link','button') NOT NULL DEFAULT 'link' COMMENT 'button = সোনালি CTA বাটন',
  `target` enum('_self','_blank') NOT NULL DEFAULT '_self',
  `css_class` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='মেনু ও সাবমেনুর আইটেম';

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` int(10) UNSIGNED NOT NULL,
  `slug` varchar(150) NOT NULL,
  `title` varchar(200) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL COMMENT 'পেজ হিরোর নিচের লাইন',
  `hero_media_id` int(10) UNSIGNED DEFAULT NULL,
  `content` mediumtext DEFAULT NULL COMMENT 'HTML কনটেন্ট',
  `template` varchar(60) NOT NULL DEFAULT 'default',
  `meta_title` varchar(200) DEFAULT NULL,
  `meta_description` varchar(320) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `published_at` datetime DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ডাইনামিক পেজ (প্রাইভেসি পলিসি, শর্তাবলী ইত্যাদি)';

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `token_hash` char(64) NOT NULL COMMENT 'টোকেনের SHA-256 — আসল টোকেন ইমেইলে যায়, এখানে নয়',
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `requested_ip` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='পাসওয়ার্ড রিসেট টোকেন';

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(60) NOT NULL COMMENT 'যেমন menus.edit  ( * = সব কিছু )',
  `module` varchar(40) NOT NULL COMMENT 'অ্যাডমিনে গ্রুপ করে দেখানোর জন্য',
  `description` varchar(160) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='সিস্টেমের সব পারমিশন';

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `code`, `module`, `description`) VALUES
(1, '*', 'system', 'সব কিছুর পূর্ণ অনুমতি'),
(2, 'dashboard.view', 'dashboard', 'ড্যাশবোর্ড দেখা');

-- --------------------------------------------------------

--
-- Table structure for table `quotations`
--

CREATE TABLE `quotations` (
  `id` int(10) UNSIGNED NOT NULL,
  `quotation_no` varchar(50) NOT NULL COMMENT 'যেমন: QT-2026-0001',
  `full_name` varchar(120) NOT NULL,
  `company_name` varchar(180) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `service_type` varchar(100) NOT NULL COMMENT 'যেমন: Web, Mobile, Semicon, Embedded, Cloud, AI',
  `project_title` varchar(200) DEFAULT NULL,
  `estimated_budget` varchar(80) DEFAULT NULL COMMENT 'যেমন: $5k - $10k বা ৳1,00,000',
  `timeline` varchar(80) DEFAULT NULL COMMENT 'যেমন: 1-3 Months',
  `requirements` text NOT NULL COMMENT 'প্রজেক্ট বা সার্ভিসের বিস্তারিত চাহিদা',
  `attachment_path` varchar(255) DEFAULT NULL COMMENT 'RFP / Brief / Spec ফাইল পাথ',
  `status` enum('pending','reviewing','quoted','approved','rejected') NOT NULL DEFAULT 'pending',
  `quoted_amount` decimal(12,2) DEFAULT NULL,
  `admin_note` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ক্লায়েন্ট কোটেশন রিকোয়েস্টসমূহ';

--
-- Dumping data for table `quotations`
--

INSERT INTO `quotations` (`id`, `quotation_no`, `full_name`, `company_name`, `email`, `phone`, `service_type`, `project_title`, `estimated_budget`, `timeline`, `requirements`, `attachment_path`, `status`, `quoted_amount`, `admin_note`, `created_at`, `updated_at`) VALUES
(1, 'QT-2026-0001', 'asa', 'saSASA', 'SASAsA@GMAIL.COM', 'SAsaSA', 'Embedded Services', 'Embedded Services - saSASA', 'Under $1,000', NULL, 'AsasA', NULL, 'approved', NULL, '', '2026-11-22 14:40:33', '2026-11-22 15:01:28');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(60) NOT NULL COMMENT 'রোলের নাম (দেখানোর জন্য)',
  `slug` varchar(60) NOT NULL COMMENT 'কোডে ব্যবহারের নাম, যেমন super_admin',
  `user_type` enum('staff','customer') NOT NULL DEFAULT 'staff' COMMENT 'এই রোল কোন ধরনের ইউজারের জন্য',
  `description` varchar(255) DEFAULT NULL,
  `permissions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'অনুমতির তালিকা, যেমন ["projects.edit","menus.edit"]' CHECK (json_valid(`permissions`)),
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='অ্যাডমিন রোল';

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `slug`, `user_type`, `description`, `permissions`, `created_at`) VALUES
(2, 'staff', 'staff', 'staff', 'কোটেশন চান ও নিজের অনুরোধ দেখেন', NULL, '2026-11-18 20:35:22');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `role_id` int(10) UNSIGNED NOT NULL,
  `permission_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='কোন রোলের কোন পারমিশন';

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(2, 2);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(80) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `project_link` varchar(255) DEFAULT NULL,
  `bg_soft` tinyint(1) DEFAULT 0,
  `img_right` tinyint(1) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `slug`, `title`, `description`, `icon`, `image`, `project_link`, `bg_soft`, `img_right`, `sort_order`) VALUES
(1, 'road', 'রাস্তা নির্মাণ', 'গ্রামীণ সংযোগ সড়ক থেকে উপজেলা ও জেলা সড়ক পর্যন্ত নকশা অনুযায়ী মজবুত ও টেকসই সড়ক নির্মাণ।', 'bi-signpost-split', 'uploads/work_types/aab6d09ebe93eb2cfc744307f71d6a76.jpg', 'projects.html?f=road', 1, 0, 1),
(2, 'bridge', 'ব্রিজ ও সেতু নির্মাণ', 'আরসিসি ও পিসি গার্ডার ব্রিজ নির্মাণে প্রকৌশল মান ও নিরাপত্তা নিশ্চিত করে কাজ সম্পন্ন করা হয়।', 'bi-bounding-box-circles', 'uploads/work_types/68508f9e1921c4048577f683ba16579b.jpg', 'projects.html?f=bridge', 0, 1, 2),
(3, 'culvert', 'কালভার্ট ও ড্রেনেজ', 'পানি নিষ্কাশন ও জলাবদ্ধতা নিরসনে বক্স ও পাইপ কালভার্ট এবং ড্রেনেজ ব্যবস্থা নির্মাণ।', 'bi-water', 'uploads/work_types/f72060a0addd9ff439a9b954b4c4e80a.jpg', 'projects.html?f=other', 1, 0, 3),
(4, 'repair', 'সংস্কার ও রক্ষণাবেক্ষণ', 'পুরোনো রাস্তা, ব্রিজ ও অবকাঠামোর মেরামত ও নিয়মিত রক্ষণাবেক্ষণ।', 'bi-tools', 'uploads/work_types/61b812191f50a2f35a970ce306a4381b.jpg', 'projects.html?f=other', 0, 1, 4);

-- --------------------------------------------------------

--
-- Table structure for table `service_items`
--

CREATE TABLE `service_items` (
  `id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_items`
--

INSERT INTO `service_items` (`id`, `service_id`, `title`, `sort_order`) VALUES
(17, 1, 'পিচঢালাই (বিটুমিনাস) সড়ক নির্মাণ', 1),
(18, 1, 'আরসিসি ও এইচবিবি রাস্তা', 2),
(19, 1, 'সড়ক প্রশস্তকরণ ও পুনর্নির্মাণ', 3),
(20, 1, 'ফুটপাথ ও সড়ক নিরাপত্তা সামগ্রী স্থাপন', 4),
(21, 2, 'আরসিসি গার্ডার ব্রিজ', 1),
(22, 2, 'পিসি গার্ডার সেতু', 2),
(23, 2, 'পাইল ফাউন্ডেশন ও পিয়ার-অ্যাবাটমেন্ট', 3),
(24, 2, 'অ্যাপ্রোচ রোড ও প্রটেকশন ওয়ার্ক', 4),
(25, 3, 'বক্স কালভার্ট ও পাইপ কালভার্ট', 1),
(26, 3, 'আরসিসি ড্রেন নির্মাণ', 2),
(27, 3, 'জলাবদ্ধতা নিরসন প্রকল্প', 3),
(28, 3, 'বাঁধ ও স্লোপ প্রটেকশন', 4),
(33, 4, 'সড়ক পুনর্বাসন ও পুনঃপিচঢালাই', 1),
(34, 4, 'ক্ষতিগ্রস্ত সেতুর মেরামত', 2),
(35, 4, 'গর্ত ভরাট ও প্যাচওয়ার্ক', 3),
(36, 4, 'নিয়মিত রক্ষণাবেক্ষণ চুক্তি', 4);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `name` varchar(300) NOT NULL,
  `name_bn` varchar(255) NOT NULL,
  `short_description` text NOT NULL,
  `address` text NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `whatsapp` varchar(50) NOT NULL,
  `office_hours` varchar(200) NOT NULL,
  `facebook` text NOT NULL,
  `twitter` text NOT NULL,
  `linkedin` text NOT NULL,
  `instagram` text NOT NULL,
  `youtube` varchar(255) NOT NULL,
  `logo` varchar(255) NOT NULL,
  `favicon` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `currency` varchar(50) NOT NULL,
  `currency_icon` varchar(50) NOT NULL,
  `map` text NOT NULL,
  `language` varchar(250) NOT NULL,
  `timezone` varchar(50) NOT NULL,
  `dateformat` varchar(50) NOT NULL,
  `expiry_date` date DEFAULT NULL,
  `subscription_status` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `title`, `name`, `name_bn`, `short_description`, `address`, `email`, `phone`, `whatsapp`, `office_hours`, `facebook`, `twitter`, `linkedin`, `instagram`, `youtube`, `logo`, `favicon`, `country`, `currency`, `currency_icon`, `map`, `language`, `timezone`, `dateformat`, `expiry_date`, `subscription_status`) VALUES
(1, 'M/S National Traders ', 'M/S National Traders ', 'M/S National Traders ', '1sr Class Govt. Contractor & Suppliers', 'Rajshahi', 'ceo@nationaltraders.com', '01711945138', '01711945138', 'Saturday - Thursday/ 10AM - 7PM', '', '', '', '', '', '', '', 'BD', 'BD', '', '', 'english', '', '', '2026-04-29', 0);

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `designation` varchar(100) DEFAULT NULL COMMENT 'পদবি',
  `mobile_number` varchar(30) DEFAULT NULL COMMENT 'মোবাইল নম্বর',
  `email` varchar(150) DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `facebook_url` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `avatar_path` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_show` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 = Show on Home Page, 0 = Hide',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL COMMENT 'সফট ডিলিট'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='স্টাফ প্রোফাইল (লগইন login_credential এ)';

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `full_name`, `designation`, `mobile_number`, `email`, `linkedin_url`, `facebook_url`, `bio`, `avatar_path`, `sort_order`, `is_show`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Super Admin', 'super admin', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, '2026-11-18 21:00:48', '2026-11-23 10:54:09', NULL),
(5, 'PV Shyam Sunder Rao', 'MD and Co-Founder', '01829107468', 'ma@gmail.com', NULL, NULL, 'Leads technology strategy, architecture and engineering excellence.', 'uploads/staff/91660bf40ef99c5d9333248dda3a2f78.png', 1, 1, '2026-11-20 22:11:51', '2026-11-21 09:59:08', NULL),
(8, 'Mayank Varshney', 'Vice President of Engineering', '01819210127', NULL, NULL, NULL, 's', 'uploads/staff/ce872aa0916e9b7719e46aa03bda92a1.png', 5, 1, '2026-11-20 22:44:17', '2026-11-27 22:11:10', NULL),
(14, 'Ridhima Deopa', 'Head - Talent Acquisition at Mirafra', '017655555', NULL, NULL, NULL, NULL, 'uploads/staff/98ab5b37ea3a1ea23670a322a704297e.png', 6, 1, '2026-11-20 22:48:25', '2026-11-20 22:48:25', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `work_steps`
--

CREATE TABLE `work_steps` (
  `id` int(11) NOT NULL,
  `step_no` varchar(10) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `work_steps`
--

INSERT INTO `work_steps` (`id`, `step_no`, `title`, `description`, `sort_order`) VALUES
(1, '১', 'পরিকল্পনা ও জরিপ', 'নকশা, পরিমাণ ও সাইট জরিপ করে বাস্তবসম্মত পরিকল্পনা।', 1),
(2, '২', 'সাইট প্রস্তুতি', 'জনবল, যন্ত্রপাতি ও উপকরণ সময়মতো মজুদ ও মোতায়েন।', 2),
(3, '৩', 'নির্মাণ ও মান নিয়ন্ত্রণ', 'প্রকৌশলীর তত্ত্বাবধানে প্রতিটি ধাপে পরীক্ষা ও যাচাই।', 3),
(4, '৪', 'হস্তান্তর ও দায়বদ্ধতা', 'সময়মতো হস্তান্তর এবং পরবর্তী রক্ষণাবেক্ষণের দায়িত্ব।', 4);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cms_about`
--
ALTER TABLE `cms_about`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cms_about_cards`
--
ALTER TABLE `cms_about_cards`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_section_sort` (`section_type`,`sort_order`);

--
-- Indexes for table `cms_about_expertise`
--
ALTER TABLE `cms_about_expertise`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cms_about_stats`
--
ALTER TABLE `cms_about_stats`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cms_about_tabs`
--
ALTER TABLE `cms_about_tabs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cms_clients`
--
ALTER TABLE `cms_clients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_cms_clients_status_order` (`status`,`sort_order`);

--
-- Indexes for table `cms_hero_cards`
--
ALTER TABLE `cms_hero_cards`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_hero_cards_status_order` (`status`,`sort_order`);

--
-- Indexes for table `cms_hero_slides`
--
ALTER TABLE `cms_hero_slides`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_hero_slides_status_order` (`status`,`sort_order`);

--
-- Indexes for table `cms_menu`
--
ALTER TABLE `cms_menu`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_cms_menu_location_parent` (`location`,`parent_id`,`sort_order`,`status`),
  ADD KEY `idx_cms_menu_page` (`page_id`),
  ADD KEY `fk_cms_menu_parent` (`parent_id`);

--
-- Indexes for table `cms_pages`
--
ALTER TABLE `cms_pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_cms_pages_slug` (`slug`),
  ADD KEY `idx_cms_pages_status_sort` (`status`,`deleted_at`,`sort_order`);

--
-- Indexes for table `cms_page_cards`
--
ALTER TABLE `cms_page_cards`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_cms_page_cards_page_sort` (`page_id`,`sort_order`);

--
-- Indexes for table `cms_page_highlights`
--
ALTER TABLE `cms_page_highlights`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_cms_page_highlights_page_sort` (`page_id`,`sort_order`);

--
-- Indexes for table `cms_projects`
--
ALTER TABLE `cms_projects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_project_slug` (`slug`),
  ADD KEY `idx_category_id` (`category_id`);

--
-- Indexes for table `cms_project_categories`
--
ALTER TABLE `cms_project_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_cat_slug` (`slug`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_contact_status_created` (`status`,`created_at`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee_testimonials`
--
ALTER TABLE `employee_testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `equipment`
--
ALTER TABLE `equipment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery_items`
--
ALTER TABLE `gallery_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `legal_documents`
--
ALTER TABLE `legal_documents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `legal_sections`
--
ALTER TABLE `legal_sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_legal_sections_doc` (`document_id`);

--
-- Indexes for table `login_credential`
--
ALTER TABLE `login_credential`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_login_username` (`username`),
  ADD UNIQUE KEY `uq_login_profile` (`user_type`,`user_id`),
  ADD UNIQUE KEY `uq_login_email` (`email`),
  ADD UNIQUE KEY `uq_login_phone` (`phone_no`),
  ADD KEY `idx_login_role` (`role_id`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_media_path` (`file_path`);

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_menus_slug` (`slug`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_menu_items_tree` (`menu_id`,`parent_id`,`sort_order`),
  ADD KEY `idx_menu_items_parent` (`parent_id`),
  ADD KEY `idx_menu_items_page` (`page_id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_pages_slug` (`slug`),
  ADD KEY `idx_pages_published` (`is_published`,`deleted_at`),
  ADD KEY `fk_pages_hero` (`hero_media_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_password_resets_token` (`token_hash`),
  ADD KEY `idx_password_resets_user` (`user_id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_permissions_code` (`code`);

--
-- Indexes for table `quotations`
--
ALTER TABLE `quotations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_quotation_no` (`quotation_no`),
  ADD KEY `idx_quotations_status_created` (`status`,`created_at`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_roles_slug` (`slug`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`role_id`,`permission_id`),
  ADD KEY `idx_rp_permission` (`permission_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `service_items`
--
ALTER TABLE `service_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_id` (`service_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `work_steps`
--
ALTER TABLE `work_steps`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=117;

--
-- AUTO_INCREMENT for table `cms_about`
--
ALTER TABLE `cms_about`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cms_about_cards`
--
ALTER TABLE `cms_about_cards`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `cms_about_expertise`
--
ALTER TABLE `cms_about_expertise`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `cms_about_stats`
--
ALTER TABLE `cms_about_stats`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `cms_about_tabs`
--
ALTER TABLE `cms_about_tabs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `cms_clients`
--
ALTER TABLE `cms_clients`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `cms_hero_cards`
--
ALTER TABLE `cms_hero_cards`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `cms_hero_slides`
--
ALTER TABLE `cms_hero_slides`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `cms_menu`
--
ALTER TABLE `cms_menu`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `cms_pages`
--
ALTER TABLE `cms_pages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `cms_page_cards`
--
ALTER TABLE `cms_page_cards`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `cms_page_highlights`
--
ALTER TABLE `cms_page_highlights`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `cms_projects`
--
ALTER TABLE `cms_projects`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cms_project_categories`
--
ALTER TABLE `cms_project_categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employee_testimonials`
--
ALTER TABLE `employee_testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `equipment`
--
ALTER TABLE `equipment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `gallery_items`
--
ALTER TABLE `gallery_items`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `legal_documents`
--
ALTER TABLE `legal_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `legal_sections`
--
ALTER TABLE `legal_sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `login_credential`
--
ALTER TABLE `login_credential`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `quotations`
--
ALTER TABLE `quotations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `service_items`
--
ALTER TABLE `service_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `work_steps`
--
ALTER TABLE `work_steps`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cms_menu`
--
ALTER TABLE `cms_menu`
  ADD CONSTRAINT `fk_cms_menu_page` FOREIGN KEY (`page_id`) REFERENCES `cms_pages` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cms_menu_parent` FOREIGN KEY (`parent_id`) REFERENCES `cms_menu` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `cms_page_cards`
--
ALTER TABLE `cms_page_cards`
  ADD CONSTRAINT `fk_cms_page_cards_page` FOREIGN KEY (`page_id`) REFERENCES `cms_pages` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `cms_page_highlights`
--
ALTER TABLE `cms_page_highlights`
  ADD CONSTRAINT `fk_cms_page_highlights_page` FOREIGN KEY (`page_id`) REFERENCES `cms_pages` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `cms_projects`
--
ALTER TABLE `cms_projects`
  ADD CONSTRAINT `fk_projects_category` FOREIGN KEY (`category_id`) REFERENCES `cms_project_categories` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `legal_sections`
--
ALTER TABLE `legal_sections`
  ADD CONSTRAINT `fk_legal_sections_doc` FOREIGN KEY (`document_id`) REFERENCES `legal_documents` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `login_credential`
--
ALTER TABLE `login_credential`
  ADD CONSTRAINT `fk_login_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD CONSTRAINT `fk_menu_items_menu` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_menu_items_page` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_menu_items_parent` FOREIGN KEY (`parent_id`) REFERENCES `menu_items` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pages`
--
ALTER TABLE `pages`
  ADD CONSTRAINT `fk_pages_hero` FOREIGN KEY (`hero_media_id`) REFERENCES `media` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `fk_password_resets_user` FOREIGN KEY (`user_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `fk_rp_permission` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_rp_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `service_items`
--
ALTER TABLE `service_items`
  ADD CONSTRAINT `service_items_ibfk_1` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
