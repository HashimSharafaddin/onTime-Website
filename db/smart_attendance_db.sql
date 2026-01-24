-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 02, 2025 at 09:30 PM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.2.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smart_attendance_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`id`, `username`, `name`, `email`, `password`, `create_date`) VALUES
(1, 'admin', 'admin', 'admin@admin.com', 'admin', '2024-12-24 18:10:48');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_attendance`
--

CREATE TABLE `tbl_attendance` (
  `id` int(11) NOT NULL,
  `date` datetime DEFAULT NULL,
  `transfer_date` datetime DEFAULT NULL,
  `time` datetime DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `student_acadimic_no` varchar(255) DEFAULT NULL,
  `instructor_id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `class_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_class`
--

CREATE TABLE `tbl_class` (
  `id` int(11) NOT NULL,
  `days` varchar(255) NOT NULL,
  `from_date` date DEFAULT NULL,
  `to_date` date DEFAULT NULL,
  `from_time` time DEFAULT NULL,
  `to_time` time DEFAULT NULL,
  `classroom_no` varchar(255) DEFAULT NULL,
  `subject_id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_class`
--

INSERT INTO `tbl_class` (`id`, `days`, `from_date`, `to_date`, `from_time`, `to_time`, `classroom_no`, `subject_id`, `instructor_id`) VALUES
(1, 'SUN-MON-WED-THU', '2025-01-01', '2025-02-28', '02:39:00', '03:39:00', '1321855', 1, 2),
(10, 'MON-TUE-WED', '2025-01-01', '2025-01-31', '01:27:00', '01:27:00', '52434', 2, 1),
(11, 'SAT-SUN-MON-WED-THU', '2025-01-01', '2025-01-31', '01:38:00', '02:39:00', '1321855', 1, 2);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_class_students`
--

CREATE TABLE `tbl_class_students` (
  `id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `student_acadimic_no` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_class_students`
--

INSERT INTO `tbl_class_students` (`id`, `class_id`, `student_id`, `student_acadimic_no`) VALUES
(1, 1, 1, '56464'),
(2, 11, 1, '465'),
(4, 11, 2, '785224');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_college`
--

CREATE TABLE `tbl_college` (
  `id` int(11) NOT NULL,
  `c_name` varchar(255) DEFAULT NULL,
  `created_user` int(11) NOT NULL,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_college`
--

INSERT INTO `tbl_college` (`id`, `c_name`, `created_user`, `create_date`) VALUES
(1, 'Science', 1, '2024-12-24 18:36:56'),
(2, 'Arts', 1, '2024-12-26 23:10:29');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_instructor`
--

CREATE TABLE `tbl_instructor` (
  `id` int(11) NOT NULL,
  `inst_name` varchar(255) NOT NULL,
  `emp_no` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `college_id` int(11) NOT NULL,
  `created_user` int(11) NOT NULL,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_instructor`
--

INSERT INTO `tbl_instructor` (`id`, `inst_name`, `emp_no`, `email`, `password`, `college_id`, `created_user`, `create_date`) VALUES
(1, 'Hashim sharaf', '11256', 'hashim@gmail.com', 'dasas', 1, 1, '2024-12-24 20:02:11'),
(2, 'Mohammed Abdullah', '545454', 'med@gmail.com', '5555', 1, 1, '2024-12-26 22:54:26');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_lectures`
--

CREATE TABLE `tbl_lectures` (
  `id` int(100) NOT NULL,
  `lec_code` varchar(222) NOT NULL,
  `class_id` int(11) NOT NULL,
  `instructor_id` int(11) DEFAULT NULL,
  `sbj_code` varchar(222) DEFAULT NULL,
  `classroom_no` varchar(222) DEFAULT NULL,
  `lec_date` timestamp NULL DEFAULT NULL,
  `day_name` varchar(222) DEFAULT NULL,
  `post_date_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_lectures`
--

INSERT INTO `tbl_lectures` (`id`, `lec_code`, `class_id`, `instructor_id`, `sbj_code`, `classroom_no`, `lec_date`, `day_name`, `post_date_time`) VALUES
(174, '42412245', 1, 1, 'ARLNG', '2420445', '2025-01-22 17:56:28', 'edvv', '2025-01-23 17:57:01'),
(175, '12071', 1, 1, 'ARAB', '4454654', '2025-01-30 00:46:49', 'daas', '2025-01-25 00:47:16'),
(185, '20250121_11', 11, 2, 'ARLNG', '1321855', '2025-01-20 21:00:00', '', '2025-01-25 01:25:40'),
(195, '20250124_11', 11, 2, 'ARLNG', '1321855', '2025-01-23 21:00:00', '', '2025-01-25 01:36:59');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_lecture_dtl`
--

CREATE TABLE `tbl_lecture_dtl` (
  `id` int(11) NOT NULL,
  `lec_code` varchar(222) NOT NULL,
  `class_id` int(11) NOT NULL,
  `inst_id` int(11) DEFAULT NULL,
  `student_id` int(11) NOT NULL,
  `student_academic_no` int(11) NOT NULL,
  `attendance_date` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_lecture_dtl`
--

INSERT INTO `tbl_lecture_dtl` (`id`, `lec_code`, `class_id`, `inst_id`, `student_id`, `student_academic_no`, `attendance_date`) VALUES
(1, '42412245', 11, 2, 1, 12225, NULL),
(9, '20250121_11', 11, 2, 1, 465, '2025-01-20 23:18:10'),
(10, '20250121_11', 11, 2, 1, 465, '2025-01-20 23:18:10'),
(11, '20250121_11', 11, 2, 1, 465, '2025-01-20 23:18:10'),
(12, '20250121_11', 11, 2, 1, 465, '2025-01-20 23:18:10'),
(13, '20250121_11', 11, 2, 1, 465, '2025-01-20 23:18:10');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_major`
--

CREATE TABLE `tbl_major` (
  `id` int(11) NOT NULL,
  `m_name` varchar(255) DEFAULT NULL,
  `code` varchar(255) DEFAULT NULL,
  `college_id` int(11) NOT NULL,
  `created_user` int(11) NOT NULL,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_major`
--

INSERT INTO `tbl_major` (`id`, `m_name`, `code`, `college_id`, `created_user`, `create_date`) VALUES
(1, 'Engineering', 'eng', 2, 1, '2024-12-24 18:37:25'),
(2, 'new Major', 'mgr', 2, 1, '2024-12-24 19:16:05'),
(3, 'Information Technology', 'CSIT', 1, 1, '2024-12-24 20:00:47'),
(4, 'Networking', 'NTRK1', 1, 1, '2024-12-25 14:26:30');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_setting`
--

CREATE TABLE `tbl_setting` (
  `id` int(10) NOT NULL,
  `slider` int(1) NOT NULL DEFAULT 1,
  `ads` int(2) DEFAULT 0,
  `startapplivemode` int(1) NOT NULL DEFAULT 0,
  `startappaccountid` varchar(200) NOT NULL,
  `androidappid` varchar(200) NOT NULL,
  `iosappid` varchar(200) NOT NULL,
  `admobreward` varchar(100) NOT NULL,
  `banner` varchar(100) NOT NULL,
  `interstisial` varchar(100) NOT NULL,
  `unitylivemode` int(1) NOT NULL DEFAULT 0,
  `unitygameid` varchar(50) NOT NULL,
  `unitybanner` varchar(50) NOT NULL,
  `unityinterstisial` varchar(50) NOT NULL,
  `unityreward` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_setting`
--

INSERT INTO `tbl_setting` (`id`, `slider`, `ads`, `startapplivemode`, `startappaccountid`, `androidappid`, `iosappid`, `admobreward`, `banner`, `interstisial`, `unitylivemode`, `unitygameid`, `unitybanner`, `unityinterstisial`, `unityreward`) VALUES
(1, 3, 1, 1, 'yourAccountId', 'yourAndroidAppId', 'yourIosAppId', 'ca-app-pub-3940256099942544/5224354917', 'ca-app-pub-3940256099942544/6300978111', 'ca-app-pub-3940256099942544/1033173712', 1, 'yourGameId', 'Banner_Android', 'Interstitial_Android', 'Rewarded_Android');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_student`
--

CREATE TABLE `tbl_student` (
  `id` int(11) NOT NULL,
  `std_name` varchar(255) NOT NULL,
  `acadimic_no` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `college_id` int(11) NOT NULL,
  `major_id` int(11) DEFAULT NULL,
  `created_user` int(11) NOT NULL,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_student`
--

INSERT INTO `tbl_student` (`id`, `std_name`, `acadimic_no`, `password`, `is_active`, `college_id`, `major_id`, `created_user`, `create_date`) VALUES
(1, 'Mohammed Ali', '465', '12345', 1, 1, 2, 1, '2024-12-25 14:44:40'),
(2, 'Saleh ali', '785224', '456215', 1, 1, 4, 1, '2024-12-28 00:38:22');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_subject`
--

CREATE TABLE `tbl_subject` (
  `id` int(11) NOT NULL,
  `sbj_name` varchar(255) DEFAULT NULL,
  `sbj_code` varchar(220) DEFAULT NULL,
  `major_id` int(11) NOT NULL,
  `created_user` int(11) NOT NULL,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_subject`
--

INSERT INTO `tbl_subject` (`id`, `sbj_name`, `sbj_code`, `major_id`, `created_user`, `create_date`) VALUES
(1, 'Arabic1', 'ARLNG', 3, 1, '2024-12-25 14:56:28'),
(2, 'my subject', 'MSBJ', 2, 1, '2024-12-26 21:20:50');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_excuses`
--

CREATE TABLE `tbl_excuses` (
  `id` int(11) NOT NULL,
  `code` varchar(255) NOT NULL,
  `academic_no` int(11) DEFAULT NULL,
  `student_id` int(11) DEFAULT NULL,
  `class_id` int(11) DEFAULT NULL,
  `lec_id` int(11) DEFAULT NULL,
  `lec_code` varchar(222) DEFAULT NULL,
  `title` text NOT NULL,
  `body` text NOT NULL,
  `img_name` text NOT NULL,
  `approve_flag` int(11) NOT NULL DEFAULT 0,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_attendance`
--
ALTER TABLE `tbl_attendance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `instructor_id` (`instructor_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `class_id` (`class_id`);

--
-- Indexes for table `tbl_class`
--
ALTER TABLE `tbl_class`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subject_id` (`subject_id`),
  ADD KEY `instructor_id` (`instructor_id`);

--
-- Indexes for table `tbl_class_students`
--
ALTER TABLE `tbl_class_students`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_id` (`class_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `tbl_college`
--
ALTER TABLE `tbl_college`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_user` (`created_user`);

--
-- Indexes for table `tbl_instructor`
--
ALTER TABLE `tbl_instructor`
  ADD PRIMARY KEY (`id`),
  ADD KEY `college_id` (`college_id`),
  ADD KEY `created_user` (`created_user`);

--
-- Indexes for table `tbl_lectures`
--
ALTER TABLE `tbl_lectures`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `lec_code` (`lec_code`),
  ADD KEY `tbl_lectures_ibfk_1` (`class_id`),
  ADD KEY `tbl_lectures_ibfk_2` (`instructor_id`);

--
-- Indexes for table `tbl_lecture_dtl`
--
ALTER TABLE `tbl_lecture_dtl`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tbl_lecture_dtl_ibfk_1` (`lec_code`),
  ADD KEY `tbl_lecture_dtl_ibfk_2` (`class_id`),
  ADD KEY `tbl_lecture_dtl_ibfk_4` (`student_id`);

--
-- Indexes for table `tbl_major`
--
ALTER TABLE `tbl_major`
  ADD PRIMARY KEY (`id`),
  ADD KEY `college_id` (`college_id`),
  ADD KEY `created_user` (`created_user`);

--
-- Indexes for table `tbl_setting`
--
ALTER TABLE `tbl_setting`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_student`
--
ALTER TABLE `tbl_student`
  ADD PRIMARY KEY (`id`),
  ADD KEY `college_id` (`college_id`),
  ADD KEY `major_id` (`major_id`),
  ADD KEY `created_user` (`created_user`);

--
-- Indexes for table `tbl_subject`
--
ALTER TABLE `tbl_subject`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sbj_code` (`sbj_code`),
  ADD KEY `major_id` (`major_id`),
  ADD KEY `created_user` (`created_user`);

--
-- Indexes for table `tbl_excuses`
--
ALTER TABLE `tbl_excuses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `class_id` (`class_id`),
  ADD KEY `lec_id` (`lec_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_attendance`
--
ALTER TABLE `tbl_attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_class`
--
ALTER TABLE `tbl_class`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_class_students`
--
ALTER TABLE `tbl_class_students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_college`
--
ALTER TABLE `tbl_college`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_instructor`
--
ALTER TABLE `tbl_instructor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_lectures`
--
ALTER TABLE `tbl_lectures`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=204;

--
-- AUTO_INCREMENT for table `tbl_lecture_dtl`
--
ALTER TABLE `tbl_lecture_dtl`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_major`
--
ALTER TABLE `tbl_major`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_setting`
--
ALTER TABLE `tbl_setting`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_student`
--
ALTER TABLE `tbl_student`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_subject`
--
ALTER TABLE `tbl_subject`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_excuses`
--
ALTER TABLE `tbl_excuses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_attendance`
--
ALTER TABLE `tbl_attendance`
  ADD CONSTRAINT `tbl_attendance_ibfk_1` FOREIGN KEY (`instructor_id`) REFERENCES `tbl_instructor` (`id`),
  ADD CONSTRAINT `tbl_attendance_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `tbl_student` (`id`),
  ADD CONSTRAINT `tbl_attendance_ibfk_3` FOREIGN KEY (`class_id`) REFERENCES `tbl_class` (`id`);

--
-- Constraints for table `tbl_class`
--
ALTER TABLE `tbl_class`
  ADD CONSTRAINT `tbl_class_ibfk_1` FOREIGN KEY (`subject_id`) REFERENCES `tbl_subject` (`id`),
  ADD CONSTRAINT `tbl_class_ibfk_2` FOREIGN KEY (`instructor_id`) REFERENCES `tbl_instructor` (`id`);

--
-- Constraints for table `tbl_class_students`
--
ALTER TABLE `tbl_class_students`
  ADD CONSTRAINT `tbl_class_students_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `tbl_class` (`id`),
  ADD CONSTRAINT `tbl_class_students_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `tbl_student` (`id`);

--
-- Constraints for table `tbl_college`
--
ALTER TABLE `tbl_college`
  ADD CONSTRAINT `tbl_college_ibfk_1` FOREIGN KEY (`created_user`) REFERENCES `tbl_admin` (`id`);

--
-- Constraints for table `tbl_instructor`
--
ALTER TABLE `tbl_instructor`
  ADD CONSTRAINT `tbl_instructor_ibfk_1` FOREIGN KEY (`college_id`) REFERENCES `tbl_college` (`id`),
  ADD CONSTRAINT `tbl_instructor_ibfk_2` FOREIGN KEY (`created_user`) REFERENCES `tbl_admin` (`id`);

--
-- Constraints for table `tbl_lectures`
--
ALTER TABLE `tbl_lectures`
  ADD CONSTRAINT `tbl_lectures_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `tbl_class` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_lectures_ibfk_2` FOREIGN KEY (`instructor_id`) REFERENCES `tbl_instructor` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_lecture_dtl`
--
ALTER TABLE `tbl_lecture_dtl`
  ADD CONSTRAINT `tbl_lecture_dtl_ibfk_1` FOREIGN KEY (`lec_code`) REFERENCES `tbl_lectures` (`lec_code`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_lecture_dtl_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `tbl_class` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_lecture_dtl_ibfk_4` FOREIGN KEY (`student_id`) REFERENCES `tbl_student` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_major`
--
ALTER TABLE `tbl_major`
  ADD CONSTRAINT `tbl_major_ibfk_1` FOREIGN KEY (`college_id`) REFERENCES `tbl_college` (`id`),
  ADD CONSTRAINT `tbl_major_ibfk_2` FOREIGN KEY (`created_user`) REFERENCES `tbl_admin` (`id`);

--
-- Constraints for table `tbl_student`
--
ALTER TABLE `tbl_student`
  ADD CONSTRAINT `tbl_student_ibfk_1` FOREIGN KEY (`college_id`) REFERENCES `tbl_college` (`id`),
  ADD CONSTRAINT `tbl_student_ibfk_2` FOREIGN KEY (`major_id`) REFERENCES `tbl_major` (`id`),
  ADD CONSTRAINT `tbl_student_ibfk_3` FOREIGN KEY (`created_user`) REFERENCES `tbl_admin` (`id`);

--
-- Constraints for table `tbl_subject`
--
ALTER TABLE `tbl_subject`
  ADD CONSTRAINT `tbl_subject_ibfk_1` FOREIGN KEY (`major_id`) REFERENCES `tbl_major` (`id`),
  ADD CONSTRAINT `tbl_subject_ibfk_2` FOREIGN KEY (`created_user`) REFERENCES `tbl_admin` (`id`);

--
-- Constraints for table `tbl_excuses`
--
ALTER TABLE `tbl_excuses`
  ADD CONSTRAINT `tbl_excuses_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `tbl_student` (`id`),
  ADD CONSTRAINT `tbl_excuses_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `tbl_class` (`id`),
  ADD CONSTRAINT `tbl_excuses_ibfk_3` FOREIGN KEY (`lec_id`) REFERENCES `tbl_lectures` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
