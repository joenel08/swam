-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 17, 2025 at 09:16 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `isucorg_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `academic_list`
--

CREATE TABLE `academic_list` (
  `id` int(30) NOT NULL,
  `year` text NOT NULL,
  `semester` int(30) NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `acad_status` int(2) NOT NULL DEFAULT 0 COMMENT '0=Pending,1=Start,2=Closed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `academic_list`
--

INSERT INTO `academic_list` (`id`, `year`, `semester`, `is_default`, `acad_status`) VALUES
(2, '2019-2020', 2, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `announcement_list`
--

CREATE TABLE `announcement_list` (
  `announcement_id` int(11) NOT NULL,
  `academic_id` int(11) NOT NULL,
  `announcementBanner` varchar(255) DEFAULT NULL,
  `announcementTitle` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcement_list`
--

INSERT INTO `announcement_list` (`announcement_id`, `academic_id`, `announcementBanner`, `announcementTitle`, `content`, `date_created`) VALUES
(10, 2, NULL, 'Sample Announcement', 'Lorem, ipsum dolor sit amet consectetur adipisicing e', '2025-01-10 22:12:26');

-- --------------------------------------------------------

--
-- Table structure for table `colleges_list`
--

CREATE TABLE `colleges_list` (
  `c_id` int(11) NOT NULL,
  `collegeName` varchar(255) NOT NULL,
  `collegeAbbrv` varchar(20) NOT NULL,
  `logoImg` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `colleges_list`
--

INSERT INTO `colleges_list` (`c_id`, `collegeName`, `collegeAbbrv`, `logoImg`) VALUES
(1, 'College of Computing Studies, Information and Communication Technology', 'CCSICT', '6754365ee38bf.jpg'),
(2, 'College of AST', 'CAST', ''),
(3, 'College of FEM', 'CFEM', ''),
(4, 'College of Criminal Justice Education', 'CCJE', ''),
(5, 'College of Education', 'CED', ''),
(6, 'Institute of Business Management', 'IBM', ''),
(7, 'College of Development Communication and ', 'CDCAS', '');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `comment_id` int(11) NOT NULL,
  `comment` text NOT NULL,
  `event_id` int(11) NOT NULL,
  `date_commented` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`comment_id`, `comment`, `event_id`, `date_commented`) VALUES
(16, 'sample comments', 8, '2025-01-10 21:59:33'),
(17, 'sample ', 9, '2025-01-10 21:59:58');

-- --------------------------------------------------------

--
-- Table structure for table `department_list`
--

CREATE TABLE `department_list` (
  `d_id` int(11) NOT NULL,
  `c_id` int(11) NOT NULL,
  `depName` varchar(255) NOT NULL,
  `depAbbrv` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `department_list`
--

INSERT INTO `department_list` (`d_id`, `c_id`, `depName`, `depAbbrv`) VALUES
(1, 1, 'Bachelor of Science in Information Technology', 'BSIT'),
(2, 1, 'Bachelor of Science in Computer Science', 'BSCS'),
(3, 1, 'Bachelor of Science in Computer Engineering', 'BSCpE'),
(4, 2, 'Bachelor of Science in A', 'BSA'),
(5, 2, 'Department of AT', 'DAT'),
(6, 3, 'Bachelor of Science in SF', 'BSF'),
(7, 3, 'Bachelor of Science in ES', 'BSES'),
(8, 4, 'Bachelor of Science in Criminology', 'BSCRIM'),
(9, 4, 'Bachelor of Science in LEA', 'BSLEA'),
(10, 4, 'Institue of SM', 'ISM'),
(11, 5, 'Bachelor of Science in Education', 'BSED'),
(12, 5, 'Bachelor in Elementary Education', 'BEED'),
(13, 5, 'Bachelor of Ped', 'BPed'),
(14, 5, 'Bachelor of ECed', 'BECEd'),
(15, 5, 'Bachelor of TLED', 'BTLED'),
(16, 6, 'Bachelor of Science in Hotel Management', 'BSHM'),
(17, 6, 'Bachelor of Science in Tourism Management', 'BSTM'),
(18, 6, 'Bachelor of Science in AB', 'BSAB'),
(19, 6, 'Bachelor of Science in Entrep', 'BS Entrep'),
(20, 7, 'Bachelor of Science in Biology', 'BSBio'),
(21, 7, 'Bachelor of Science in Sociology', 'BA Socio'),
(22, 7, 'Bachelor of Science in Physics', 'BSPhy'),
(23, 7, 'Bachelor of Science in DC', 'BSDC'),
(24, 7, 'Bachelor of Arts in Communciation', 'BA Com'),
(25, 7, 'Bachelor of Science in Psychology', 'BSPsych'),
(26, 7, 'Bachelor of Science in SM', 'BSM');

-- --------------------------------------------------------

--
-- Table structure for table `events_list`
--

CREATE TABLE `events_list` (
  `e_id` int(11) NOT NULL,
  `academic_id` int(11) NOT NULL,
  `college_id` int(11) NOT NULL,
  `dep_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `address` varchar(255) NOT NULL,
  `eventBanner` varchar(255) DEFAULT NULL,
  `eventTitle` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events_list`
--

INSERT INTO `events_list` (`e_id`, `academic_id`, `college_id`, `dep_id`, `org_id`, `start_date`, `end_date`, `address`, `eventBanner`, `eventTitle`, `content`, `date_created`) VALUES
(8, 2, 1, 1, 5, '2024-10-08 19:33:00', '2024-10-10 19:33:00', 'dfsdfds', '1731994200_download (1).jpg', 'Sample Event', '                                \r\nLorem, ipsum dolor sit amet consectetur adipisicing elit. Eos dolorem odit inventore magnam eius aliquam. Temporibus atque facere fuga illo laborum accusamus itaque nisi tempora porro accusantium, nulla quos corporis.                            ', '2024-10-01 19:33:59'),
(9, 2, 2, 4, 4, '2024-11-25 22:03:00', '2024-11-26 22:03:00', 'Andaya Multipurpose Hall', '1732111440_download.jpg', 'Sample Event', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Possimus mollitia minus autem accusamus animi corrupti deleniti rerum blanditiis explicabo illum cupiditate, dignissimos iusto incidunt ratione consequatur rem! Rerum, explicabo exercitationem.', '2024-11-20 22:04:40');

-- --------------------------------------------------------

--
-- Table structure for table `fileuploads`
--

CREATE TABLE `fileuploads` (
  `file_id` int(11) NOT NULL,
  `college_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `folder_id` int(11) NOT NULL,
  `fileUName` text NOT NULL,
  `uploaded_by` int(11) NOT NULL,
  `is_read` tinyint(4) NOT NULL,
  `date_uploaded` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fileuploads`
--

INSERT INTO `fileuploads` (`file_id`, `college_id`, `org_id`, `folder_id`, `fileUName`, `uploaded_by`, `is_read`, `date_uploaded`) VALUES
(4, 2, 4, 1, 'BOSSNETWORK.docx', 5, 1, '2024-10-01 15:15:50'),
(5, 2, 4, 3, 'BOSSNETWORK.docx', 5, 1, '2024-10-01 15:21:44'),
(6, 2, 4, 3, 'BPLO.docx', 5, 1, '2024-10-01 15:47:04'),
(8, 2, 4, 1, 'Chapter-5-Building-Restful-APIs.docx', 5, 1, '2024-10-02 10:28:30'),
(10, 2, 4, 1, 'tsashs_db (4).sql', 5, 1, '2024-10-02 11:31:00');

-- --------------------------------------------------------

--
-- Table structure for table `folder_list`
--

CREATE TABLE `folder_list` (
  `folder_id` int(11) NOT NULL,
  `folderName` varchar(255) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `folder_list`
--

INSERT INTO `folder_list` (`folder_id`, `folderName`, `date_created`) VALUES
(1, 'CBL', '2024-08-25 22:04:12'),
(3, 'Action Plan', '2024-08-25 22:06:10'),
(4, 'Plan', '2024-08-25 22:17:16');

-- --------------------------------------------------------

--
-- Table structure for table `gallery_list`
--

CREATE TABLE `gallery_list` (
  `g_id` int(11) NOT NULL,
  `college_id` int(11) NOT NULL,
  `dep_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `short_description` text NOT NULL,
  `imageArrayName` text NOT NULL,
  `date_added` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery_list`
--

INSERT INTO `gallery_list` (`g_id`, `college_id`, `dep_id`, `org_id`, `short_description`, `imageArrayName`, `date_added`) VALUES
(4, 2, 4, 4, 'dsgsdgsdg', '66fcd30cd3a85.png', '2024-10-02 14:28:45'),
(5, 2, 4, 4, 'dsgkjs sdjhgdjs gjsdg ', '66fcd32225500.png,66fcd32225650.png', '2024-10-02 12:59:14');

-- --------------------------------------------------------

--
-- Table structure for table `organizational_chart`
--

CREATE TABLE `organizational_chart` (
  `oc_id` int(11) NOT NULL,
  `college_id` int(11) NOT NULL,
  `dep_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `short_description` text NOT NULL,
  `imageName` text NOT NULL,
  `date_added` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `organizational_chart`
--

INSERT INTO `organizational_chart` (`oc_id`, `college_id`, `dep_id`, `org_id`, `short_description`, `imageName`, `date_added`) VALUES
(9, 2, 4, 4, 'this is our org chart', '673b4d88552f1.png', '2024-11-18 22:22:00');

-- --------------------------------------------------------

--
-- Table structure for table `organization_list`
--

CREATE TABLE `organization_list` (
  `o_id` int(11) NOT NULL,
  `org_status` tinytext NOT NULL,
  `isSBO` tinyint(4) NOT NULL,
  `college_id` int(11) NOT NULL,
  `dep_id` int(11) DEFAULT NULL,
  `societyAbbrv` varchar(50) NOT NULL,
  `societyName` varchar(255) NOT NULL,
  `societyLogo` text NOT NULL DEFAULT 'no-image-available.jpg',
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `organization_list`
--

INSERT INTO `organization_list` (`o_id`, `org_status`, `isSBO`, `college_id`, `dep_id`, `societyAbbrv`, `societyName`, `societyLogo`, `date_created`) VALUES
(2, '0', 0, 2, NULL, 'SCAST', 'saknkjdhsf jasfjags ajshgf j', '1724585400_1C372ED3-289F-4A4A-9C0E-E07BB0E24064.png', '2024-08-25 19:30:26'),
(4, '0', 0, 1, 1, 'fgh', 'dgj', 'no-image-available.jpg', '2024-08-25 20:58:53'),
(5, 'new', 0, 2, 4, 'fdgdflh', 'dfkjh', 'no-image-available.jpg', '2024-08-25 21:19:02');

-- --------------------------------------------------------

--
-- Table structure for table `organization_remarks`
--

CREATE TABLE `organization_remarks` (
  `id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `remark` text NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `organization_remarks`
--

INSERT INTO `organization_remarks` (`id`, `org_id`, `remark`, `updated_at`) VALUES
(1, 2, 'sample', '2025-01-13 02:08:49'),
(2, 4, 'sample 1', '2025-01-13 02:15:02');

-- --------------------------------------------------------

--
-- Table structure for table `positions_list`
--

CREATE TABLE `positions_list` (
  `pl_id` int(11) NOT NULL,
  `position_name` text NOT NULL,
  `order_id` tinyint(4) NOT NULL,
  `is_SBO` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `positions_list`
--

INSERT INTO `positions_list` (`pl_id`, `position_name`, `order_id`, `is_SBO`) VALUES
(1, 'President', 1, 0),
(2, 'Vice-President', 2, 0),
(3, 'Secretary', 3, 0),
(4, 'Governor', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `student_list`
--

CREATE TABLE `student_list` (
  `id` int(30) NOT NULL,
  `college_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `school_id` varchar(100) NOT NULL,
  `firstname` varchar(200) NOT NULL,
  `lastname` varchar(200) NOT NULL,
  `position` varchar(255) NOT NULL,
  `username` varchar(200) NOT NULL,
  `password` text NOT NULL,
  `avatar` text NOT NULL DEFAULT '\'no-image-available.jpg\'',
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_list`
--

INSERT INTO `student_list` (`id`, `college_id`, `org_id`, `school_id`, `firstname`, `lastname`, `position`, `username`, `password`, `avatar`, `date_created`) VALUES
(5, 2, 4, '6231415', 'Desarie', 'Espejo', '1', 'student123', 'ad6a280417a0f533d8b670c61667e1a0', 'no-image-available.jpg', '2024-07-16 22:56:54'),
(9, 2, 4, 'dflhj', 'dfkhk', 'fkdhj', '2', 'student1', '4e91b1cbe42b5c884de47d4c7fda0555', 'no-image-available.jpg', '2024-08-25 21:17:16'),
(10, 2, 4, '239857', 'dfkhj', 'dkfjgh', '3', 'student2', '202cb962ac59075b964b07152d234b70', 'no-image-available.jpg', '2024-10-01 10:50:26');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(30) NOT NULL,
  `firstname` varchar(200) NOT NULL,
  `lastname` varchar(200) NOT NULL,
  `username` varchar(200) NOT NULL,
  `password` text NOT NULL,
  `avatar` text NOT NULL DEFAULT 'no-image-available.png',
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `username`, `password`, `avatar`, `date_created`) VALUES
(1, 'Administrator', '', 'admin123', '0192023a7bbd73250516f069df18b500', 'no-image-available.jpg', '2020-11-26 10:57:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `academic_list`
--
ALTER TABLE `academic_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `announcement_list`
--
ALTER TABLE `announcement_list`
  ADD PRIMARY KEY (`announcement_id`);

--
-- Indexes for table `colleges_list`
--
ALTER TABLE `colleges_list`
  ADD PRIMARY KEY (`c_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`);

--
-- Indexes for table `department_list`
--
ALTER TABLE `department_list`
  ADD PRIMARY KEY (`d_id`);

--
-- Indexes for table `events_list`
--
ALTER TABLE `events_list`
  ADD PRIMARY KEY (`e_id`);

--
-- Indexes for table `fileuploads`
--
ALTER TABLE `fileuploads`
  ADD PRIMARY KEY (`file_id`);

--
-- Indexes for table `folder_list`
--
ALTER TABLE `folder_list`
  ADD PRIMARY KEY (`folder_id`);

--
-- Indexes for table `gallery_list`
--
ALTER TABLE `gallery_list`
  ADD PRIMARY KEY (`g_id`);

--
-- Indexes for table `organizational_chart`
--
ALTER TABLE `organizational_chart`
  ADD PRIMARY KEY (`oc_id`);

--
-- Indexes for table `organization_list`
--
ALTER TABLE `organization_list`
  ADD PRIMARY KEY (`o_id`);

--
-- Indexes for table `organization_remarks`
--
ALTER TABLE `organization_remarks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `positions_list`
--
ALTER TABLE `positions_list`
  ADD PRIMARY KEY (`pl_id`);

--
-- Indexes for table `student_list`
--
ALTER TABLE `student_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `academic_list`
--
ALTER TABLE `academic_list`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `announcement_list`
--
ALTER TABLE `announcement_list`
  MODIFY `announcement_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `colleges_list`
--
ALTER TABLE `colleges_list`
  MODIFY `c_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `department_list`
--
ALTER TABLE `department_list`
  MODIFY `d_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `events_list`
--
ALTER TABLE `events_list`
  MODIFY `e_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `fileuploads`
--
ALTER TABLE `fileuploads`
  MODIFY `file_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `folder_list`
--
ALTER TABLE `folder_list`
  MODIFY `folder_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `gallery_list`
--
ALTER TABLE `gallery_list`
  MODIFY `g_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `organizational_chart`
--
ALTER TABLE `organizational_chart`
  MODIFY `oc_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `organization_list`
--
ALTER TABLE `organization_list`
  MODIFY `o_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `organization_remarks`
--
ALTER TABLE `organization_remarks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `positions_list`
--
ALTER TABLE `positions_list`
  MODIFY `pl_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `student_list`
--
ALTER TABLE `student_list`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
