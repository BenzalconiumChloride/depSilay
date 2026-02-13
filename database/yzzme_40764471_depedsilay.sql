-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql112.yzz.me
-- Generation Time: Feb 13, 2026 at 03:35 AM
-- Server version: 11.4.10-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `yzzme_40764471_depedsilay`
--

-- --------------------------------------------------------

--
-- Table structure for table `bs_setting`
--

CREATE TABLE `bs_setting` (
  `setting_id` int(10) UNSIGNED NOT NULL,
  `directory` varchar(100) NOT NULL DEFAULT '',
  `admin_dir` varchar(70) NOT NULL,
  `system_title` varchar(100) NOT NULL DEFAULT '',
  `abrv` varchar(70) NOT NULL DEFAULT '',
  `year_developed` year(4) NOT NULL,
  `description` text NOT NULL,
  `developer` varchar(100) NOT NULL,
  `website` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `bs_setting`
--

INSERT INTO `bs_setting` (`setting_id`, `directory`, `admin_dir`, `system_title`, `abrv`, `year_developed`, `description`, `developer`, `website`) VALUES
(1001, 'Deped', 'DepEd', 'DepEd', 'DE', 2025, '', 'DepEdSilay', 'www.depedsilay.com');

-- --------------------------------------------------------

--
-- Table structure for table `bs_user`
--

CREATE TABLE `bs_user` (
  `user_id` int(100) UNSIGNED NOT NULL,
  `firstname` varchar(50) DEFAULT NULL,
  `lastname` varchar(50) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `password` text DEFAULT NULL,
  `date_added` varchar(50) DEFAULT NULL,
  `added_by` int(11) NOT NULL DEFAULT 0,
  `date_modified` varchar(50) DEFAULT NULL,
  `modified_by` int(11) NOT NULL DEFAULT 0,
  `date_deleted` varchar(50) DEFAULT NULL,
  `deleted_by` int(11) NOT NULL DEFAULT 0,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `last_login` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `uid` varchar(50) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `bs_user`
--

INSERT INTO `bs_user` (`user_id`, `firstname`, `lastname`, `email`, `password`, `date_added`, `added_by`, `date_modified`, `modified_by`, `date_deleted`, `deleted_by`, `is_deleted`, `last_login`, `uid`) VALUES
(1, 'bong', 'bong', 'bong@gmail.com', '$2y$10$xBT6X3bxEH7V/9RXUlycTO.WKQZGvGhHDR2/Rt9TWZrOktwyAbj/.', '2024-11-19 10:18:56', 1, NULL, 0, NULL, 0, 0, '2026-01-26 08:05:48', 'c4ca4238a0b923820dcc509a6f75849b'),
(2, 'Super', 'Admin', 'superadmin@gmail.com', '$2y$10$E0T.3t9a.tJSY3/J/zSpq.aqoAgTIoYy0CJucSBrY7PlbjHUWfY1y', '2024-11-19 10:27:38', 1, NULL, 0, NULL, 0, 0, '2024-11-26 07:37:03', 'c81e728d9d4c2f636f067f89cc14862c'),
(3, 'Admin', 'Admin', 'admin@gmail.com', '$2y$10$Ak9bkFuEtCGZPIZkF5A4rObu7yF8qh.C0LxTHaksnF5tnkkOHjdQq', '2024-11-19 10:35:35', 1, NULL, 0, NULL, 0, 0, '2026-01-28 06:43:53', 'eccbc87e4b5ce2fe28308fd9f2a7baf3'),
(5, 'Benz', 'Lozada', 'benz@gmail.com', '$2y$10$Ak9bkFuEtCGZPIZkF5A4rObu7yF8qh.C0LxTHaksnF5tnkkOHjdQq', '2024-11-26 13:41:04', 1, NULL, 0, NULL, 0, 0, '2026-01-26 08:07:03', 'e4da3b7fbbce2345d7772b0674a318d5');

-- --------------------------------------------------------

--
-- Table structure for table `tblfeaturedesc`
--

CREATE TABLE `tblfeaturedesc` (
  `fdId` int(100) NOT NULL,
  `fdHeader` varchar(100) DEFAULT NULL,
  `fdText` text DEFAULT NULL,
  `dateAdded` varchar(20) DEFAULT NULL,
  `isDeleted` tinyint(2) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblfeaturedesc`
--

INSERT INTO `tblfeaturedesc` (`fdId`, `fdHeader`, `fdText`, `dateAdded`, `isDeleted`) VALUES
(1, 'Installation of New Principals', 'SILAY CITY The Schools Division Office (SDO) of Silay City officially installed a new roster of school principals this week, marking a fresh chapter for several elementary and secondary institutions.\r\n\r\nThe installation ceremonies, presided over by Division officials, centered on the symbolic turnover of the \"Key of Responsibility\" and school records. This leadership transition is part of DepEdâ€™s commitment to continuous improvement and strategic reshuffling to meet the evolving needs of Silaynon learners.', '2026-01-26 00:56:32', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tblnews`
--

CREATE TABLE `tblnews` (
  `tId` int(50) NOT NULL,
  `nHeader` text DEFAULT NULL,
  `nSubHeader` text DEFAULT NULL,
  `nContent` text DEFAULT NULL,
  `thumbnail` varchar(100) DEFAULT NULL,
  `eventDate` varchar(50) DEFAULT NULL,
  `newsType` enum('memo','event','news') DEFAULT NULL,
  `addedBy` int(50) DEFAULT NULL,
  `dateAdded` varchar(50) DEFAULT NULL,
  `modifiedBy` int(50) DEFAULT NULL,
  `dateModified` int(50) DEFAULT NULL,
  `isDeleted` tinyint(2) DEFAULT 0,
  `dateDeleted` varchar(50) DEFAULT NULL,
  `deletedBy` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblnews`
--

INSERT INTO `tblnews` (`tId`, `nHeader`, `nSubHeader`, `nContent`, `thumbnail`, `eventDate`, `newsType`, `addedBy`, `dateAdded`, `modifiedBy`, `dateModified`, `isDeleted`, `dateDeleted`, `deletedBy`) VALUES
(1, 'DIVISION MEMORANDUM No. 020, s. 2026', NULL, 'ð——ð—œð—©ð—œð—¦ð—œð—¢ð—¡-ð—ªð—œð——ð—˜ ð—œð—¡ð—©ð—˜ð—¡ð—§ð—¢ð—¥ð—¬ ð—¢ð—™ ð—”ð—Ÿð—Ÿ ð—œð—–ð—§ ð—˜ð—¤ð—¨ð—œð—£ð— ð—˜ð—¡ð—§', 'news_6977232f8cff70.71303534_0.png', NULL, 'memo', 5, '2026-01-26 00:17:51', NULL, NULL, 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tblnews_images`
--

CREATE TABLE `tblnews_images` (
  `tId` int(50) NOT NULL,
  `news_id` int(50) NOT NULL,
  `image_path` varchar(100) NOT NULL,
  `display_order` int(11) DEFAULT 0,
  `addedBy` int(50) DEFAULT NULL,
  `dateAdded` varchar(50) DEFAULT NULL,
  `isDeleted` tinyint(2) DEFAULT 0,
  `dateDeleted` varchar(50) DEFAULT NULL,
  `deletedBy` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblnews_images`
--

INSERT INTO `tblnews_images` (`tId`, `news_id`, `image_path`, `display_order`, `addedBy`, `dateAdded`, `isDeleted`, `dateDeleted`, `deletedBy`) VALUES
(1, 1, 'news_6977232f8cff70.71303534_0.png', 0, NULL, '2026-01-26 00:17:51', 0, NULL, NULL),
(2, 1, 'news_6977232f8d2f91.21828071_1.png', 1, NULL, '2026-01-26 00:17:51', 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tblrqa`
--

CREATE TABLE `tblrqa` (
  `rId` int(100) NOT NULL,
  `fileName` varchar(100) DEFAULT NULL,
  `rFile` varchar(100) DEFAULT NULL,
  `dateAdded` varchar(20) DEFAULT NULL,
  `addedBy` varchar(20) DEFAULT NULL,
  `isDeleted` tinyint(2) NOT NULL DEFAULT 0,
  `dateDeleted` varchar(20) DEFAULT NULL,
  `deletedBy` int(20) DEFAULT NULL,
  `dateModified` varchar(20) DEFAULT NULL,
  `modifiedBy` int(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblrqa`
--

INSERT INTO `tblrqa` (`rId`, `fileName`, `rFile`, `dateAdded`, `addedBy`, `isDeleted`, `dateDeleted`, `deletedBy`, `dateModified`, `modifiedBy`) VALUES
(1, 'Comparative Assessment Result Adminitrative Aide VI 1-19-2026', 'Comparative Assessment Result Adminitrative Aide VI 1-19-2026rqa_69731b9e4324d2.25775784.pdf', '2026-01-23 14:56:30', '5', 0, NULL, NULL, NULL, NULL),
(2, 'Comparative Assessment Result Adminitrative Aide IV 1-19-2026', 'Comparative Assessment Result Adminitrative Aide IV 1-19-2026rqa_69731bd5127614.32671637.pdf', '2026-01-23 14:57:25', '5', 0, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_features`
--

CREATE TABLE `tbl_features` (
  `fId` int(100) NOT NULL,
  `fThumbnails` varchar(100) DEFAULT NULL,
  `dateAdded` varchar(20) DEFAULT NULL,
  `isDeleted` tinyint(2) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_features`
--

INSERT INTO `tbl_features` (`fId`, `fThumbnails`, `dateAdded`, `isDeleted`) VALUES
(1, 'feature_697724ff51ab27.67785944.jpg', '2026-01-26 00:25:35', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_inquire`
--

CREATE TABLE `tbl_inquire` (
  `i_id` int(100) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email_address` varchar(50) DEFAULT NULL,
  `phone_number` int(100) DEFAULT NULL,
  `message` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_inquire`
--

INSERT INTO `tbl_inquire` (`i_id`, `full_name`, `email_address`, `phone_number`, `message`) VALUES
(1, 'Benz A. Lozada', 'lozada.benz.a@gmail.com', 2147483647, 'Hello World'),
(2, 'Temporibus adipisici', 'blozada59@gmail.com', 1, 'Odit aliqua Reprehe');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_school_location`
--

CREATE TABLE `tbl_school_location` (
  `id` int(11) NOT NULL,
  `school_name` varchar(255) NOT NULL,
  `landmark` varchar(255) DEFAULT NULL,
  `lat` decimal(10,7) NOT NULL,
  `lng` decimal(10,7) NOT NULL,
  `is_active` tinyint(4) DEFAULT 1,
  `is_deleted` tinyint(4) DEFAULT 0,
  `date_added` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_school_location`
--

INSERT INTO `tbl_school_location` (`id`, `school_name`, `landmark`, `lat`, `lng`, `is_active`, `is_deleted`, `date_added`) VALUES
(2, 'Doña Montserrat Lopez Memorial High School', 'Along Rizal Street', '10.7986125', '122.9743987', 1, 0, '2025-12-22 06:49:14'),
(3, 'Guimbala-on Elementary School', 'Barangay Guimbala-on Proper', '10.8205124', '122.9553319', 1, 0, '2025-12-22 06:49:14'),
(4, 'Balaring Elementary School', 'Near Balaring Barangay Hall', '10.7928452', '122.9611748', 1, 0, '2025-12-22 06:49:14'),
(5, 'Mambulac Elementary School', 'Barangay Mambulac', '10.7869456', '122.9832183', 1, 0, '2025-12-22 06:49:14'),
(6, 'Silay South Elementary School', 'Near DepEd Division office ', '10.7889000', '122.9801000', 1, 0, '2026-01-12 03:47:11'),
(8, 'Silay North Elementary School', 'Near Silay City Public Plaza', '10.8102000', '122.9708000', 1, 0, '2026-01-12 03:50:06'),
(12, 'E. Lopez Memorial Elementary School', 'Near E. Lopez Plaza', '10.8035000', '122.9789000', 1, 0, '2026-01-12 03:52:25'),
(14, 'Camantero Elem. School\r\n\r\n\r\n', 'Brgy. Camantero', '10.7387780', '123.0903460', 1, 0, '2026-01-12 03:57:19'),
(16, 'Don Serafin Golez Elem. School', 'Brgy.I Silay City ', '10.7995000', '122.9735000', 1, 0, '2026-01-12 05:11:09'),
(17, 'Don Serfin Gamboa Integrated School', 'Brgy.I Silay City ', '10.7990000', '122.9740000', 1, 0, '2026-01-12 05:19:14'),
(18, 'Sto. Rosario Elem. School', 'Brgy.I Silay City ', '10.7989000', '122.9752000', 1, 0, '2026-01-12 05:24:12'),
(19, 'Don Felix T. Lacson Memorial National High School', 'Brgy.II Silay City ', '10.7955000', '122.9780000', 1, 0, '2026-01-12 05:26:35'),
(20, 'Patag Diotay Elem. School', ' Near Lantawan', '10.7935000', '122.9790000', 1, 0, '2026-01-12 05:28:30'),
(21, 'DMLMHS-Patag Extension', 'Brgy. Patag', '10.7925000', '122.9795000', 1, 0, '2026-01-12 05:31:24'),
(22, 'Don Homero H. Tampinco Elem. School', 'Brgy.Capt. Ramon', '10.7915000', '122.9800000', 1, 0, '2026-01-12 05:33:58'),
(23, 'Lantawan Integrated School', 'Near Lantawan', '10.7905000', '122.9805000', 1, 0, '2026-01-12 05:35:38'),
(24, 'Patag Elem. School', 'Brgy. Patag', '10.7885000', '122.9815000', 1, 0, '2026-01-12 05:38:59'),
(25, 'Tayap Elem. School', 'Brgy. Tayap', '10.7963000', '122.9761000', 1, 0, '2026-01-12 05:41:15'),
(26, 'Dominador Jison \"Oking\" Memorial Elem. School', 'Brgy. Guinhalaran', '10.7865000', '122.9825000', 1, 0, '2026-01-12 05:44:00'),
(27, 'Emiliano Lizares Elem. School', 'Brgy. Silay City IV', '10.7855000', '122.9830000', 1, 0, '2026-01-12 05:53:20'),
(28, 'Hinicayan Elem. School', 'Brgy. Hinicayan', '10.7845000', '122.9835000', 1, 0, '2026-01-12 05:54:06'),
(29, 'Napilas Integrated School\n\n', 'Brgy. Napilas', '10.7835000', '122.9840000', 1, 0, '2026-01-12 05:55:44'),
(30, 'Adela Elem. School', 'Near crossing luguay', '10.7825000', '122.9845000', 1, 0, '2026-01-12 05:56:17'),
(31, 'Benita Jarra Elem. School', 'Brgy.V Silay City ', '10.7815000', '122.9850000', 1, 0, '2026-01-12 05:59:44'),
(32, 'Silay Yolanda Elem. School', 'Brgy. E. Lopez', '10.0000000', '123.0000000', 1, 0, '2026-01-12 06:00:30'),
(33, 'Violeta Integrated School', 'Brgy. Capt. Ramon', '10.7785000', '122.9865000', 1, 0, '2026-01-12 06:02:15'),
(34, 'Governor Emilio Gaston Memorial Elementary School', 'Near Rizal Street & Doña M. Lopez HS', '10.8044400', '122.9784400', 1, 0, '2026-01-12 06:24:52'),
(35, 'Hawaiian Philippine Company Elem. School', 'Brgy. Hawaiian', '10.8050000', '122.9820000', 1, 0, '2026-01-12 07:29:34'),
(36, 'La Purisima Concepcion Elem. School', 'Near Brgy. La Purisima Conception', '10.8032000', '122.9840000', 1, 0, '2026-01-12 07:31:22'),
(37, 'Mambag‑id Elem. School', 'Mambag‑id ', '10.8039000', '122.9805000', 1, 0, '2026-01-12 07:35:05'),
(38, 'Bongol Elem. School', 'HDA. Bongol', '10.8075000', '122.9768000', 1, 0, '2026-01-12 07:36:08'),
(39, 'Lantad Elem. School', 'Brgy. Lantad', '10.8022000', '122.9808000', 1, 0, '2026-01-12 07:37:13'),
(40, 'Silay SPED Center', 'Near Rizal St district', '10.8005000', '122.9762000', 1, 0, '2026-01-12 07:38:07'),
(41, 'Don Eustaquio Hofileña Elem. School', 'Along Rizal St near other schools', '10.8036000', '122.9788000', 1, 0, '2026-01-12 07:39:19'),
(42, 'Angeles J. Montenola Farm School', 'Near First Farmers Mill District', '10.7960000', '122.9870000', 1, 0, '2026-01-12 07:41:58');

-- --------------------------------------------------------

--
-- Table structure for table `upcomingevents`
--

CREATE TABLE `upcomingevents` (
  `eId` int(50) NOT NULL,
  `eventDate` varchar(20) DEFAULT NULL,
  `eventTitle` varchar(50) DEFAULT NULL,
  `isDeleted` tinyint(2) NOT NULL DEFAULT 0,
  `dateDeleted` varchar(20) DEFAULT NULL,
  `deletedBy` int(20) DEFAULT NULL,
  `dateAdded` varchar(20) DEFAULT NULL,
  `dateModified` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `upcomingevents`
--

INSERT INTO `upcomingevents` (`eId`, `eventDate`, `eventTitle`, `isDeleted`, `dateDeleted`, `deletedBy`, `dateAdded`, `dateModified`) VALUES
(1, '2026-02-18', 'Sample Event edited', 0, NULL, NULL, NULL, NULL),
(2, '1981-10-28', 'In vero quia ut fugi', 0, NULL, NULL, '2026-01-22 13:58:20', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bs_setting`
--
ALTER TABLE `bs_setting`
  ADD PRIMARY KEY (`setting_id`);

--
-- Indexes for table `bs_user`
--
ALTER TABLE `bs_user`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `tblfeaturedesc`
--
ALTER TABLE `tblfeaturedesc`
  ADD PRIMARY KEY (`fdId`);

--
-- Indexes for table `tblnews`
--
ALTER TABLE `tblnews`
  ADD PRIMARY KEY (`tId`);

--
-- Indexes for table `tblnews_images`
--
ALTER TABLE `tblnews_images`
  ADD PRIMARY KEY (`tId`),
  ADD KEY `news_id` (`news_id`);

--
-- Indexes for table `tblrqa`
--
ALTER TABLE `tblrqa`
  ADD PRIMARY KEY (`rId`);

--
-- Indexes for table `tbl_features`
--
ALTER TABLE `tbl_features`
  ADD PRIMARY KEY (`fId`);

--
-- Indexes for table `tbl_inquire`
--
ALTER TABLE `tbl_inquire`
  ADD PRIMARY KEY (`i_id`);

--
-- Indexes for table `tbl_school_location`
--
ALTER TABLE `tbl_school_location`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `upcomingevents`
--
ALTER TABLE `upcomingevents`
  ADD PRIMARY KEY (`eId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bs_setting`
--
ALTER TABLE `bs_setting`
  MODIFY `setting_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1014;

--
-- AUTO_INCREMENT for table `bs_user`
--
ALTER TABLE `bs_user`
  MODIFY `user_id` int(100) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tblfeaturedesc`
--
ALTER TABLE `tblfeaturedesc`
  MODIFY `fdId` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblnews`
--
ALTER TABLE `tblnews`
  MODIFY `tId` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblnews_images`
--
ALTER TABLE `tblnews_images`
  MODIFY `tId` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tblrqa`
--
ALTER TABLE `tblrqa`
  MODIFY `rId` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_features`
--
ALTER TABLE `tbl_features`
  MODIFY `fId` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_inquire`
--
ALTER TABLE `tbl_inquire`
  MODIFY `i_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_school_location`
--
ALTER TABLE `tbl_school_location`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `upcomingevents`
--
ALTER TABLE `upcomingevents`
  MODIFY `eId` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tblnews_images`
--
ALTER TABLE `tblnews_images`
  ADD CONSTRAINT `fk_news_images` FOREIGN KEY (`news_id`) REFERENCES `tblnews` (`tId`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
