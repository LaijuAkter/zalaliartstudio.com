-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 19, 2025 at 01:20 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `zalaliart_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Drawing', 'drawing', NULL, NULL),
(2, 'Painting', 'painting', NULL, NULL),
(3, 'Ceramics', 'ceramics', NULL, NULL),
(4, 'Biography', 'biography', NULL, NULL),
(5, 'Home', 'home', NULL, NULL);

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 2),
(3, '2019_08_19_000000_create_failed_jobs_table', 2),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `page_contents`
--

CREATE TABLE `page_contents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cat_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `materials` varchar(255) DEFAULT NULL,
  `size` varchar(255) DEFAULT NULL,
  `color` varchar(255) DEFAULT NULL,
  `price` float DEFAULT 0,
  `details` text DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `image_only` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `page_contents`
--

INSERT INTO `page_contents` (`id`, `cat_id`, `name`, `materials`, `size`, `color`, `price`, `details`, `img`, `image_only`, `created_at`, `updated_at`) VALUES
(2, 2, 'Laiju', NULL, '', NULL, 0, NULL, '68ee0dc6cf8d9.jpg', '1', '2025-10-14 02:45:58', '2025-10-14 02:45:58'),
(3, 2, 'Laiju', NULL, '', NULL, 0, NULL, '68ee169ecf525.jpg', '1', '2025-10-14 03:23:42', '2025-10-14 03:23:42'),
(5, 2, 'fatemaa', NULL, '', NULL, 0, NULL, '68ee1715650fa.jpg', '1', '2025-10-14 03:25:41', '2025-10-14 03:25:41'),
(6, 2, 'fatemaa', NULL, '', NULL, 0, NULL, '68ee1737666c7.jpg', '1', '2025-10-14 03:26:15', '2025-10-14 03:26:15'),
(7, 3, 'Lucas Case', NULL, '', NULL, 0, NULL, '68ef203492ae3.jpg', '1', '2025-10-14 22:16:52', '2025-10-14 22:16:52'),
(8, 3, 'Lucas Case', NULL, '', NULL, 0, NULL, '68ef207971264.jpg', '1', '2025-10-14 22:18:01', '2025-10-14 22:18:01'),
(9, 3, 'Lucas Case', NULL, '', NULL, 0, NULL, '68ef209443488.jpg', '1', '2025-10-14 22:18:28', '2025-10-14 22:18:28'),
(10, 3, 'Lucas Case', NULL, '', NULL, 0, NULL, '68ef20bd1c8a3.jpg', '1', '2025-10-14 22:19:09', '2025-10-14 22:19:09'),
(11, 3, 'Lucas Case', NULL, '', NULL, 0, NULL, '68ef20d10c529.jpg', '1', '2025-10-14 22:19:29', '2025-10-14 22:19:29'),
(12, 3, 'Lucas Case', NULL, '', NULL, 0, NULL, '68ef224455de7.jpg', '1', '2025-10-14 22:25:40', '2025-10-14 22:25:40'),
(13, 3, 'Lucas Case', NULL, '', NULL, 0, NULL, '68ef225e13b18.jpg', '1', '2025-10-14 22:26:06', '2025-10-14 22:26:06'),
(15, 1, 'Lucas Case', NULL, '', NULL, 0, NULL, '68ef30c6d58fc.jpg', '1', '2025-10-14 23:27:34', '2025-10-14 23:27:34'),
(16, 1, 'Lucas Case', NULL, '', NULL, 0, NULL, '68ef30f3bb080.jpg', '1', '2025-10-14 23:28:19', '2025-10-14 23:28:19'),
(17, 1, 'Lucas Case', 'demo', '60', 'Light', 20000, '<html>\r\n	<head>\r\n		<title></title>\r\n	</head>\r\n	<body>\r\n		<p>\r\n			&nbsp;</p>\r\n	</body>\r\n</html>', '68ef31122d156.jpg', '1', '2025-10-14 23:28:50', '2025-11-05 22:56:40'),
(18, 1, 'Lucas Case', NULL, '', NULL, 0, NULL, '68ef3135e58bb.jpg', '1', '2025-10-14 23:29:25', '2025-10-14 23:29:25'),
(19, 1, 'Lucas Case', NULL, '', NULL, 0, NULL, '68ef315a2cd64.jpg', '1', '2025-10-14 23:30:02', '2025-10-14 23:30:02'),
(20, 1, 'Lucas Case', NULL, '', NULL, 0, NULL, '68ef317347dcd.jpg', '1', '2025-10-14 23:30:27', '2025-10-14 23:30:27'),
(21, 1, 'Lucas Case', NULL, '', NULL, 0, NULL, '68ef31939feb6.jpg', '1', '2025-10-14 23:30:59', '2025-10-14 23:30:59'),
(24, 1, 'Lucas Case', NULL, '', NULL, 0, NULL, '68ef322900fb6.jpg', '1', '2025-10-14 23:33:29', '2025-10-14 23:33:29'),
(25, 1, NULL, NULL, '', NULL, 0, NULL, '68ef324447ed0.jpg', '1', '2025-10-14 23:33:56', '2025-10-14 23:33:56'),
(26, 1, 'Lucas Case', NULL, '', NULL, 0, NULL, '68ef327a09f62.jpg', '1', '2025-10-14 23:34:50', '2025-10-14 23:34:50'),
(27, 1, 'Lucas Case', NULL, '', NULL, 0, NULL, '68ef32df9f2fe.jpg', '1', '2025-10-14 23:36:31', '2025-10-14 23:36:31'),
(28, 1, 'Lucas Case', NULL, '', NULL, 0, NULL, '68ef333541ecd.jpg', '1', '2025-10-14 23:37:57', '2025-10-14 23:37:57'),
(29, 3, 'Lucas Case', NULL, '', NULL, 0, NULL, '68ef3b4d43386.jpg', '1', '2025-10-15 00:12:29', '2025-10-15 00:12:29'),
(30, 3, 'Lucas Case', NULL, '', NULL, 0, NULL, '68ef3b889d9a8.jpg', '1', '2025-10-15 00:13:28', '2025-10-15 00:13:28'),
(31, 3, 'Lucas Case', NULL, '', NULL, 0, NULL, '68ef3ba12dbbe.jpg', '1', '2025-10-15 00:13:53', '2025-10-15 00:13:53'),
(32, 3, 'Lucas Case', NULL, '', NULL, 0, NULL, '68ef3bee545dd.jpg', '1', '2025-10-15 00:15:12', '2025-10-15 00:15:12'),
(33, 2, 'laiju', NULL, '', NULL, 0, NULL, '68ef3d47ba8b6.jpg', '1', '2025-10-15 00:20:55', '2025-10-15 00:20:55'),
(34, 2, 'laiju', NULL, '', NULL, 0, NULL, '68ef425ecd9af.jpg', '1', '2025-10-15 00:42:38', '2025-10-15 00:42:38'),
(35, 2, 'laiju', NULL, '', NULL, 0, NULL, '68ef42830c831.jpg', '1', '2025-10-15 00:43:15', '2025-10-15 00:43:15'),
(36, 2, 'laiju', NULL, '', NULL, 0, NULL, '68ef42f4b727f.jpg', '1', '2025-10-15 00:45:08', '2025-10-15 00:45:08'),
(37, 2, 'laiju', NULL, '', NULL, 0, NULL, '68ef431fc5e24.jpg', '1', '2025-10-15 00:45:51', '2025-10-15 00:45:51'),
(38, 2, 'laiju', NULL, '', NULL, 0, NULL, '68ef436348850.jpg', '1', '2025-10-15 00:46:59', '2025-10-15 00:46:59'),
(39, 2, 'laiju', NULL, '', NULL, 0, NULL, '68ef439452929.jpg', '1', '2025-10-15 00:47:48', '2025-10-15 00:47:48'),
(43, 4, 'Nur Zalali', NULL, NULL, NULL, 0, '<html>\r\n	<head>\r\n		<title></title>\r\n	</head>\r\n	<body>\r\n		<div>\r\n			<div>\r\n				<span style=\"font-size: 22px;\"><u><strong>Education</strong></u></span></div>\r\n			<div>\r\n				&nbsp;</div>\r\n			<div>\r\n				1981-85: University Dhaka Fine art Department. Completed in Diploma in Ceramic</div>\r\n			<div>\r\n				&nbsp;</div>\r\n			<div>\r\n				1986-87: Scholarship in, One year diploma Course in Chinese Language University, Beijing&nbsp;</div>\r\n			<div>\r\n				&nbsp;</div>\r\n			<div>\r\n				1987-91: Scholarship in Tsinghua University Beijing Fine art department obtained Bachelor Of fine art (BFA) Under the People&#39;s Republic of China</div>\r\n			<div>\r\n				&nbsp;</div>\r\n			<div>\r\n				2005-06: Guest lectureFanlian art University in China.&nbsp;</div>\r\n			<div>\r\n				&nbsp;</div>\r\n			<div>\r\n				2008-12: AGO Art gallery Ontario Community Art Instructor in Toronto Canada</div>\r\n			<div>\r\n				<div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						<span style=\"font-size: 22px;\"><u><strong>Award&rsquo;s</strong></u></span></div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						1984: Class best award in Ceramic work Annual exhibition fine art department, university Of Dhaka</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						1984: Award in Ceramic&rsquo;s National art competition in handicrafts in Dhaka Bangladesh<br />\r\n						<br />\r\n						<div>\r\n							1986: Award in scholarship Chinese government in Beijing china.&nbsp;</div>\r\n					</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						<span style=\"font-size: 22px;\"><u><strong>Painting &amp; Ceramic Workshop</strong></u></span></div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						1990: Beijing Black pottery work shop in China</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						1990 Stochom art studio Painting and pottery workshop in Sweden.</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						2006: Fanlang Fine art university International art Painting and Ceramics workshop in China.&nbsp;</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						2007-09: Ceramics workshop Studio on Hill Toronto. Canada</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						2001-11 Painting Workshop private art school in Toronto. Canada</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						2013: Toronto Community Outdoor City Art workshop under AGO. Canada</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						<strong><span style=\"font-size: 22px;\"><u>Group Exhibition:</u></span></strong></div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						1982-85: Participation in all annual Exhibitions held at the Fine art- gallery department, University Of&nbsp; Dhaka</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						1984: Participation in the National art competition in handicrafts,Fine art-Gallery. University Of&nbsp; Dhaka.</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						1993: Bangladesh National Art Exhibitition, Shilpokala Academy. National Gallery, Dhaka</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						1986-90: Participation in all annual Exhibitions held in Beijing Shang-Ri-La Hotel, in Beijing, China</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						1992: Painting Exhibition Privat Studio Milan Italy</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						2009-10: AGO art gallery of Ontario all staff artists group art exhibition. In Toronto, Canada</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						2011: Bangladesh artists Contemporary art Exhibition in Toronto, Canada</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						2008: Painting Exhibition, Metro Convention Center, Toronto, Canada</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						2012: Painting Exhibition, Todmorden Mill Heritage Museum &amp; Art Center Toronto,Canada</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						2013: Painting Exhibition, Todmorden Mill Heritage Museum &amp; Art Center Toronto, Canada</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						<span style=\"font-size: 22px;\"><strong><u>Solo Exhibition</u></strong></span></div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						1991: Painting and Ceramics exhibition in Beijing Toronto Hotel in China</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						1997: Painting and Ceramics exhibition in Indian high Commission Dhaka Bangladesh</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						2009: Painting exhibition in Toronto public library in Toronto, Canada&nbsp;</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						2010: painting and ceramics exhibition North York community program art and craft</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						<span style=\"font-size: 22px;\"><u><strong>Private Painting &amp; Pottery Collectors</strong></u></span></div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						Embassy of Kenya Beijing China</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						Embassy of Pakistan Beijing, China</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						Lots of Art lovers and Diplomats Africa, India,German, Italy, France&nbsp;</div>\r\n					<div>\r\n						&nbsp;</div>\r\n					<div>\r\n						UK, America, Canada, Australian, Sweden, China</div>\r\n					<div>\r\n						&nbsp;</div>\r\n				</div>\r\n			</div>\r\n		</div>\r\n	</body>\r\n</html>', '68f363709adf6.jpg', '0', '2025-10-18 03:52:48', '2025-11-11 21:59:53'),
(44, 1, NULL, NULL, NULL, NULL, 0, NULL, '68f5e273e6f4d.jpg', '1', '2025-10-20 01:19:15', '2025-10-20 01:19:15'),
(45, 1, 'Lucas Case', NULL, NULL, NULL, 0, NULL, '68f70cad0ddc8.jpg', '1', '2025-10-20 22:31:41', '2025-10-20 22:31:41'),
(46, 1, NULL, NULL, NULL, NULL, 0, NULL, '68f70cc3cc8d6.jpg', '1', '2025-10-20 22:32:03', '2025-10-20 22:32:03'),
(47, 1, NULL, NULL, NULL, NULL, 0, NULL, '68f70cd39a64c.jpg', '1', '2025-10-20 22:32:19', '2025-10-20 22:32:19'),
(48, 3, NULL, NULL, NULL, NULL, 0, NULL, '68f730f55c65f.jpg', '1', '2025-10-21 01:06:29', '2025-10-21 01:06:29'),
(49, 3, NULL, NULL, NULL, NULL, 0, NULL, '68f7310cf19e9.jpg', '1', '2025-10-21 01:06:53', '2025-10-21 01:06:53'),
(50, 3, NULL, NULL, NULL, NULL, 0, NULL, '68f7313a14398.jpg', '1', '2025-10-21 01:07:38', '2025-10-21 01:07:38'),
(51, 3, NULL, NULL, NULL, NULL, 0, NULL, '68f73158ec79b.jpg', '1', '2025-10-21 01:08:08', '2025-10-21 01:08:08'),
(52, 3, NULL, NULL, NULL, NULL, 0, NULL, '68f731684ad66.jpg', '1', '2025-10-21 01:08:24', '2025-10-21 01:08:24'),
(53, 3, NULL, NULL, NULL, NULL, 0, NULL, '68f73182d4b3c.jpg', '1', '2025-10-21 01:08:50', '2025-10-21 01:08:50'),
(54, 3, NULL, NULL, NULL, NULL, 0, NULL, '68f731996ffb7.jpg', '1', '2025-10-21 01:09:13', '2025-10-21 01:09:13'),
(55, 3, NULL, NULL, NULL, NULL, 0, NULL, '68f731a89a874.jpg', '1', '2025-10-21 01:09:28', '2025-10-21 01:09:28'),
(56, 3, NULL, NULL, NULL, NULL, 0, NULL, '68f731b9d7d47.jpg', '1', '2025-10-21 01:09:45', '2025-10-21 01:09:45'),
(57, 3, NULL, NULL, NULL, NULL, 0, NULL, '68f731ceddc80.jpg', '1', '2025-10-21 01:10:06', '2025-10-21 01:10:06'),
(58, 3, NULL, NULL, NULL, NULL, 0, NULL, '68f732c8e8485.jpg', '1', '2025-10-21 01:14:16', '2025-10-21 01:14:16'),
(59, 3, NULL, NULL, NULL, NULL, 0, NULL, '68f732d939457.jpg', '1', '2025-10-21 01:14:33', '2025-10-21 01:14:33'),
(60, 3, NULL, NULL, NULL, NULL, 0, NULL, '68f732ea98d87.jpg', '1', '2025-10-21 01:14:50', '2025-10-21 01:14:50'),
(61, 3, NULL, NULL, NULL, NULL, 0, NULL, '68f732fcd4a5e.jpg', '1', '2025-10-21 01:15:08', '2025-10-21 01:15:08'),
(62, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f7348584d69.jpg', '1', '2025-10-21 01:21:41', '2025-10-21 01:21:41'),
(63, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f73496072c2.jpg', '1', '2025-10-21 01:21:58', '2025-10-21 01:21:58'),
(64, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f734c4125e4.jpg', '1', '2025-10-21 01:22:44', '2025-10-21 01:22:44'),
(65, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f734d76dd3d.jpg', '1', '2025-10-21 01:23:03', '2025-10-21 01:23:03'),
(66, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f734ead552c.jpg', '1', '2025-10-21 01:23:22', '2025-10-21 01:23:22'),
(67, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f734f7a88d0.jpg', '1', '2025-10-21 01:23:35', '2025-10-21 01:23:35'),
(69, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f7352576d06.jpg', '1', '2025-10-21 01:24:21', '2025-10-21 01:24:21'),
(70, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f73559376ac.jpg', '1', '2025-10-21 01:25:13', '2025-10-21 01:25:13'),
(72, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f7359bed74c.jpg', '1', '2025-10-21 01:26:20', '2025-10-21 01:26:20'),
(73, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f735d48d622.jpg', '1', '2025-10-21 01:27:16', '2025-10-21 01:27:16'),
(74, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f735f232d74.jpg', '1', '2025-10-21 01:27:46', '2025-10-21 01:27:46'),
(75, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f73641424e1.jpg', '1', '2025-10-21 01:29:05', '2025-10-21 01:29:05'),
(76, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f7366501ce4.jpg', '1', '2025-10-21 01:29:41', '2025-10-21 01:29:41'),
(77, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f736a86340f.jpg', '1', '2025-10-21 01:30:48', '2025-10-21 01:30:48'),
(78, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f736e88b3f9.jpg', '1', '2025-10-21 01:31:52', '2025-10-21 01:31:52'),
(79, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f73704a1655.jpg', '1', '2025-10-21 01:32:20', '2025-10-21 01:32:20'),
(80, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f7372777451.jpg', '1', '2025-10-21 01:32:55', '2025-10-21 01:32:55'),
(81, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f737423471f.jpg', '1', '2025-10-21 01:33:22', '2025-10-21 01:33:22'),
(82, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f737570a8b7.jpg', '1', '2025-10-21 01:33:43', '2025-10-21 01:33:43'),
(83, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f7380f125b2.jpg', '1', '2025-10-21 01:36:47', '2025-10-21 01:36:47'),
(84, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f738545c292.jpg', '1', '2025-10-21 01:37:56', '2025-10-21 01:37:56'),
(85, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f7387af1583.jpg', '1', '2025-10-21 01:38:35', '2025-10-21 01:38:35'),
(86, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f742c917cc1.jpg', '1', '2025-10-21 02:22:33', '2025-10-21 02:22:33'),
(87, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f742dad5651.jpg', '1', '2025-10-21 02:22:50', '2025-10-21 02:22:50'),
(89, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f74305e2d46.jpg', '1', '2025-10-21 02:23:33', '2025-10-21 02:23:33'),
(90, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f7431399885.jpg', '1', '2025-10-21 02:23:47', '2025-10-21 02:23:47'),
(91, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f74322db63f.jpg', '1', '2025-10-21 02:24:02', '2025-10-21 02:24:02'),
(92, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f743518d821.jpg', '1', '2025-10-21 02:24:49', '2025-10-21 02:24:49'),
(93, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f7436099ad6.jpg', '1', '2025-10-21 02:25:04', '2025-10-21 02:25:04'),
(94, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f7436f66aaf.jpg', '1', '2025-10-21 02:25:19', '2025-10-21 02:25:19'),
(95, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f7437f6954b.jpg', '1', '2025-10-21 02:25:35', '2025-10-21 02:25:35'),
(96, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f743981759a.jpg', '1', '2025-10-21 02:26:00', '2025-10-21 02:26:00'),
(97, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f743a782e9d.jpg', '1', '2025-10-21 02:26:15', '2025-10-21 02:26:15'),
(98, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f7442b5b0e3.jpg', '1', '2025-10-21 02:28:27', '2025-10-21 02:28:27'),
(99, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f7443f4b483.jpg', '1', '2025-10-21 02:28:47', '2025-10-21 02:28:47'),
(100, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f7445315605.jpg', '1', '2025-10-21 02:29:07', '2025-10-21 02:29:07'),
(101, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f7446fe0ad0.jpg', '1', '2025-10-21 02:29:35', '2025-10-21 02:29:35'),
(102, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f744acd5578.jpg', '1', '2025-10-21 02:30:36', '2025-10-21 02:30:36'),
(103, 2, NULL, NULL, NULL, NULL, 0, NULL, '68f744c63c332.jpg', '1', '2025-10-21 02:31:02', '2025-10-21 02:31:02'),
(104, 4, NULL, NULL, NULL, NULL, 0, NULL, '68f75ab51fc89.jpg', '1', '2025-10-21 04:04:37', '2025-10-21 04:04:37'),
(105, 4, NULL, NULL, NULL, NULL, 0, NULL, '68f75be7ca67a.jpg', '1', '2025-10-21 04:09:43', '2025-10-21 04:09:43'),
(106, 4, NULL, NULL, NULL, NULL, 0, NULL, '68f75bfba25d1.jpg', '1', '2025-10-21 04:10:03', '2025-10-21 04:10:03'),
(107, 4, NULL, NULL, NULL, NULL, 0, NULL, '68f772ad79796.jpg', '1', '2025-10-21 05:46:53', '2025-10-21 05:46:53'),
(108, 4, NULL, NULL, NULL, NULL, 0, NULL, '68f772d19221b.jpg', '1', '2025-10-21 05:47:29', '2025-10-21 05:47:29'),
(109, 4, NULL, NULL, NULL, NULL, 0, NULL, '68f772de8a4ae.jpg', '1', '2025-10-21 05:47:42', '2025-10-21 05:47:42'),
(110, 4, NULL, NULL, NULL, NULL, 0, NULL, '68f772ec5a503.jpg', '1', '2025-10-21 05:47:56', '2025-10-21 05:47:56'),
(111, 5, NULL, NULL, NULL, NULL, 0, '<html>\r\n	<head>\r\n		<title></title>\r\n	</head>\r\n	<body>\r\n		<p dir=\"ltr\" style=\"color: rgb(34, 34, 34); font-family: Arial, Helvetica, sans-serif; font-size: small; background-color: rgb(255, 255, 255); line-height: 1.38; margin-top: 0pt; margin-bottom: 0pt; text-align: justify;\">\r\n			<span style=\"font-size: 11pt; font-family: Arial, sans-serif; color: rgb(0, 0, 0); background-color: transparent; font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; vertical-align: baseline;\">Nur Zalali is a Bangladeshi painter and ceramic artist with an academic and creative journey spanning over four decades. He began her formal art education at the University of Dhaka, where he studied in the Fine Arts Department from 1981 to 1985, earning a Diploma in Ceramics. His early training laid a strong foundation in both traditional and contemporary practices.</span></p>\r\n		<p dir=\"ltr\" style=\"color: rgb(34, 34, 34); font-family: Arial, Helvetica, sans-serif; font-size: small; background-color: rgb(255, 255, 255); line-height: 1.38; margin-top: 0pt; margin-bottom: 0pt; text-align: justify;\">\r\n			&nbsp;</p>\r\n		<p dir=\"ltr\" style=\"color: rgb(34, 34, 34); font-family: Arial, Helvetica, sans-serif; font-size: small; background-color: rgb(255, 255, 255); line-height: 1.38; margin-top: 0pt; margin-bottom: 0pt; text-align: justify;\">\r\n			<span style=\"font-size: 11pt; font-family: Arial, sans-serif; color: rgb(0, 0, 0); background-color: transparent; font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; vertical-align: baseline;\">In 1986, He was awarded a prestigious scholarship by the Government of China to pursue further studies at Tsinghua University (formerly Tins Hua University), Beijing. There, He completed a comprehensive Graduation&nbsp; five-year program (1986&ndash;1991) in the Fine Arts Department, specializing in Drawing, Painting, Ceramics, and Ancient Chinese Poetry. His academic excellence was recognized with multiple distinctions, including three class-best awards and a National Award for Ceramics.Dhaka bangladesh. He spoke fluence in Chinese&nbsp;</span><span style=\"background-color: transparent; color: rgb(0, 0, 0); font-family: Arial, sans-serif; font-size: 11pt;\">Language (Mandarin).</span></p>\r\n		<p dir=\"ltr\" style=\"color: rgb(34, 34, 34); font-family: Arial, Helvetica, sans-serif; font-size: small; background-color: rgb(255, 255, 255); line-height: 1.38; margin-top: 0pt; margin-bottom: 0pt; text-align: justify;\">\r\n			&nbsp;</p>\r\n		<p dir=\"ltr\" style=\"color: rgb(34, 34, 34); font-family: Arial, Helvetica, sans-serif; font-size: small; background-color: rgb(255, 255, 255); line-height: 1.38; margin-top: 0pt; margin-bottom: 0pt; text-align: justify;\">\r\n			<span style=\"background-color: transparent; color: rgb(0, 0, 0); font-family: Arial, sans-serif; font-size: 11pt;\">Nur Zalali&rsquo;s career includes four solo exhibitions and participation in over fourteen group exhibitions in Bangladesh and internationally&mdash;across countries such as Sweden, Germany, Italy, Canada,Australia,&nbsp; the United States, and Japan. His works are held in private collections and embassies around the world, reflecting her global reach and cross-cultural appeal.</span></p>\r\n		<p dir=\"ltr\" style=\"color: rgb(34, 34, 34); font-family: Arial, Helvetica, sans-serif; font-size: small; background-color: rgb(255, 255, 255); line-height: 1.38; margin-top: 0pt; margin-bottom: 0pt; text-align: justify;\">\r\n			&nbsp;</p>\r\n		<p dir=\"ltr\" style=\"color: rgb(34, 34, 34); font-family: Arial, Helvetica, sans-serif; font-size: small; background-color: rgb(255, 255, 255); line-height: 1.38; margin-top: 0pt; margin-bottom: 0pt; text-align: justify;\">\r\n			<span style=\"background-color: transparent; color: rgb(0, 0, 0); font-family: Arial, sans-serif; font-size: 11pt;\">His artistic practice spans modern abstract painting, realistic compositions, expressive drawing, and strong line and Seperide his works&nbsp; contemporary decorative ceramics. He has also benefited from the mentorship of guest artists and teachers from various countries, enriching her techniques and perspective.</span></p>\r\n		<p dir=\"ltr\" style=\"color: rgb(34, 34, 34); font-family: Arial, Helvetica, sans-serif; font-size: small; background-color: rgb(255, 255, 255); line-height: 1.38; margin-top: 0pt; margin-bottom: 0pt; text-align: justify;\">\r\n			&nbsp;</p>\r\n		<p dir=\"ltr\" style=\"color: rgb(34, 34, 34); font-family: Arial, Helvetica, sans-serif; font-size: small; background-color: rgb(255, 255, 255); line-height: 1.38; margin-top: 0pt; margin-bottom: 0pt; text-align: justify;\">\r\n			<span style=\"background-color: transparent; color: rgb(0, 0, 0); font-family: Arial, sans-serif; font-size: 11pt;\">Through her dedication to both painting and pottery, Nur Zalali continues to explore the emotional and visual language of form, surface, and color&mdash;establishing himself as a vital presence in the contemporary art scene.</span></p>\r\n	</body>\r\n</html>', NULL, '0', '2025-10-30 05:45:00', '2025-11-06 02:26:30'),
(112, 4, NULL, NULL, NULL, NULL, NULL, '<html>\r\n	<head>\r\n		<title></title>\r\n	</head>\r\n	<body>\r\n	</body>\r\n</html>', '690f0e8e13a59.jpg', '1', '2025-11-08 03:34:06', '2025-11-08 03:34:06');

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
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'asim', 'asim@gmail.com', NULL, '$2y$12$5TCHko7S/iv2p7gQzHcuJ.HIMg/7jHraKa2gWWAxHb7i.RIk.6k6m', NULL, '2025-10-13 22:22:41', '2025-10-13 22:22:41'),
(2, 'zalaliartstudio', 'nurzalali65@gmail.com', NULL, '$2y$12$kstukCrBJEglJf3Pc2G0/.4aN0yhcSMhD7dFfyPN1k8cw8gE46ffO', NULL, '2025-10-13 22:22:42', '2025-10-13 22:22:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `page_contents`
--
ALTER TABLE `page_contents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `page_contents`
--
ALTER TABLE `page_contents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=113;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
