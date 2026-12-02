-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2026 at 10:27 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_absensi_sekolah`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance_qr_tokens`
--

CREATE TABLE `attendance_qr_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `session_id` bigint(20) UNSIGNED NOT NULL,
  `token` varchar(64) DEFAULT NULL,
  `token_hash` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance_qr_tokens`
--

INSERT INTO `attendance_qr_tokens` (`id`, `session_id`, `token`, `token_hash`, `expires_at`, `created_at`) VALUES
(2, 5, 'RghX1VMlHEQ2FH5uOqcN1xO10fQUFCAwlOWXgAh1vCCEA4HU1KeyRPACuY4FwtRE', '2e8ccba652dc1cd889e7154cc78b8c3d47610b4412a52f3c80d37885158b948c', '2026-12-02 13:40:56', '2026-12-02 21:38:56'),
(3, 5, 'tDeXmotGoG5CMQZK6LwVdFHQ6kgirSROBUlmKBURqPObftdzjURZDIm0NFefXTV2', '5e0c9ab67443b03812975bd7d21bd387e1deeab7bf1e10545d87ee4783a06f13', '2026-12-02 14:03:24', '2026-12-02 22:01:24'),
(4, 6, 'Bd7gyxtSfrnlCuNoXMfM2W2Xu9tdWwQIPD8Rh6dUCpmPGhBrCFR7ZE3S7vOY2lL9', '98cfaff65f43459d4f804399a09d241f431b1079bd10f7471cbf3bd812e23b15', '2026-12-02 14:05:17', '2026-12-02 22:03:17'),
(5, 6, 'S0teajdpgqKzdHOVfDtXGXAVMshz92WTUpahG2Y2Bs87Zw0W1mPSU0Ybtpn7q00P', 'd5f498192c1e7aab968d0d859a77b6fc42f693c4237809a9e3341a95cc363b73', '2026-12-02 14:08:50', '2026-12-02 22:06:50'),
(8, 8, 'DDTNcRzGWB22PsI7uNjYXFxfq7qLFyL2TAVhKRYmVkbsVj4I95JR17R6hsS2nLVW', '3f8e2315aea345792a773c675c73e2efcbe00c52d56e49c583fbeed1b2e4adf3', '2026-12-02 14:12:59', '2026-12-02 22:10:59'),
(9, 9, 'QHkrYubddEGdSMdbBBLvAytphAhoTFtBAIIW23EyaAAO7wR5ASfIh6Up1DMUIk2e', '91afb05dc50697e4d474b81db7696db5af288df1c0322da25698afcff3c27414', '2026-12-02 14:16:13', '2026-12-02 22:14:13');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_records`
--

CREATE TABLE `attendance_records` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `session_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `attendance_status` enum('hadir','terlambat','izin','sakit','alpha') DEFAULT 'hadir',
  `keterangan` text DEFAULT NULL,
  `check_in_time` datetime DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `location_accuracy` decimal(8,2) DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `attendance_method` enum('qr_code','photo') DEFAULT 'qr_code',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance_records`
--

INSERT INTO `attendance_records` (`id`, `session_id`, `user_id`, `attendance_status`, `keterangan`, `check_in_time`, `latitude`, `longitude`, `location_accuracy`, `photo_path`, `attendance_method`, `created_at`, `updated_at`) VALUES
(1, NULL, 5, 'hadir', NULL, '2026-12-02 11:09:21', -6.3051774, 107.0327946, 64.10, 'attendance-photos/JSQbUQnUCHOShigAC4tGdcXHCxwXPpqAGlySDWQS.jpg', 'photo', '2026-12-02 19:09:21', '2026-12-02 19:09:21'),
(2, 9, 5, 'hadir', NULL, '2026-12-02 14:14:22', -6.3029010, 107.0316137, NULL, NULL, 'qr_code', '2026-12-02 22:14:22', '2026-12-02 23:07:12'),
(3, NULL, 9, 'izin', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 23:45:00', '2026-12-02 23:45:00');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_sessions`
--

CREATE TABLE `attendance_sessions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `session_name` varchar(100) NOT NULL,
  `target_role` enum('siswa','guru') NOT NULL,
  `class_id` bigint(20) UNSIGNED DEFAULT NULL,
  `location_id` bigint(20) UNSIGNED NOT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance_sessions`
--

INSERT INTO `attendance_sessions` (`id`, `session_name`, `target_role`, `class_id`, `location_id`, `created_by`, `start_time`, `end_time`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'absen pagi', 'siswa', 3, 1, 1, '2026-11-27 19:59:00', '2026-11-27 20:23:00', 1, '2026-11-27 12:23:55', '2026-11-27 12:23:55'),
(2, 'absen siang', 'siswa', 3, 1, 1, '2026-11-27 20:31:00', '2026-11-27 20:35:00', 1, '2026-11-27 12:29:40', '2026-11-27 12:29:40'),
(3, 'absen pagi', 'siswa', 2, 2, 6, '2026-12-02 13:00:00', '2026-12-02 13:33:00', 0, '2026-12-02 21:28:08', '2026-12-02 22:03:01'),
(5, 'mapel bindo', 'siswa', 2, 2, 6, '2026-12-02 13:00:00', '2026-12-02 15:00:00', 0, '2026-12-02 21:38:42', '2026-12-02 22:02:52'),
(6, 'absen siang', 'siswa', 2, 2, 6, '2026-12-02 14:00:00', '2026-12-02 14:50:00', 0, '2026-12-02 22:02:47', '2026-12-02 22:07:15'),
(8, 'absen sore', 'siswa', 2, 2, 6, '2026-12-02 14:10:00', '2026-12-02 14:15:00', 1, '2026-12-02 22:10:42', '2026-12-02 22:10:42'),
(9, 'absen siang', 'siswa', 3, 2, 6, '2026-12-02 14:13:00', '2026-12-02 14:20:00', 1, '2026-12-02 22:14:04', '2026-12-02 22:14:04');

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `class_name` varchar(50) NOT NULL,
  `major` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `class_name`, `major`, `created_at`, `updated_at`) VALUES
(1, 'X TSM', 'TSM', '2026-11-27 02:12:00', '2026-12-02 22:18:44'),
(2, 'XI RPl', 'RPL', '2026-11-27 02:12:00', '2026-12-02 22:18:35'),
(3, 'XII TSM/RPL', 'TSM dan RPL', '2026-11-27 02:12:00', '2026-12-02 22:18:24'),
(5, 'XII DKV', 'DKV', '2026-12-02 22:19:07', '2026-12-02 22:19:07'),
(6, 'X DKV', 'DKV', '2026-12-02 22:19:36', '2026-12-02 22:19:36');

-- --------------------------------------------------------

--
-- Table structure for table `morning_attendance_settings`
--

CREATE TABLE `morning_attendance_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `location_id` bigint(20) UNSIGNED DEFAULT NULL,
  `open_time` time NOT NULL DEFAULT '06:00:00',
  `ontime_until` time NOT NULL DEFAULT '07:00:00',
  `close_time` time NOT NULL DEFAULT '07:10:00',
  `is_open` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `morning_attendance_settings`
--

INSERT INTO `morning_attendance_settings` (`id`, `location_id`, `open_time`, `ontime_until`, `close_time`, `is_open`, `created_at`, `updated_at`) VALUES
(1, 2, '11:00:00', '13:00:00', '13:10:00', 0, '2026-12-02 01:41:05', '2026-12-02 20:22:26');

-- --------------------------------------------------------

--
-- Table structure for table `school_locations`
--

CREATE TABLE `school_locations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `location_name` varchar(100) NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `radius` int(11) NOT NULL DEFAULT 100,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `school_locations`
--

INSERT INTO `school_locations` (`id`, `location_name`, `latitude`, `longitude`, `radius`, `created_at`, `updated_at`) VALUES
(1, 'terput', 10.0000000, 10.0000000, 10, '2026-11-27 12:23:04', '2026-11-27 12:23:04'),
(2, 'teratai putih global 4 bekasi', -6.3052000, 107.0329000, 400, '2026-12-02 19:00:57', '2026-12-02 19:09:14');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `class_id` bigint(20) UNSIGNED NOT NULL,
  `nis` varchar(30) NOT NULL,
  `gender` enum('L','P') DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `user_id`, `class_id`, `nis`, `gender`, `address`, `created_at`, `updated_at`) VALUES
(1, 5, 3, '2020', 'L', 'tamansari', '2026-11-27 11:59:42', '2026-11-27 11:59:42'),
(2, 7, 3, '2021', 'L', 'Jl.btr', '2026-12-02 23:37:27', '2026-12-02 23:37:27'),
(3, 8, 3, '2022', 'L', 'Jl.zambrut', '2026-12-02 23:38:31', '2026-12-02 23:38:31'),
(4, 9, 5, '2023', 'L', 'Jl.GSP', '2026-12-02 23:40:48', '2026-12-02 23:40:48');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nip` varchar(30) DEFAULT NULL,
  `gender` enum('L','P') DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `user_id`, `nip`, `gender`, `address`, `created_at`, `updated_at`) VALUES
(1, 6, '2020', 'L', NULL, '2026-11-27 22:24:34', '2026-11-27 22:24:34'),
(2, 10, '1125', 'L', NULL, '2026-12-02 23:44:02', '2026-12-02 23:44:02');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','guru','siswa') NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@sekolah.com', '$2y$12$GiaV6NVefwb.MOUgzCbzxOUxVodGG2B2yA4dtS/lQUBJbMyFQCScy', 'admin', 1, '2026-11-27 02:12:00', '2026-11-27 02:12:00'),
(3, 'Guru Contoh', 'guru@sekolah.com', '$2y$12$3nzG1zRt8tppmjtq7xvYbezhpdKj.VbEDQv3SXK9Ceq1zf5aHfZSe', 'guru', 1, '2026-11-27 10:42:01', '2026-11-27 11:57:17'),
(4, 'Siswa Contoh', 'siswa@sekolah.com', '$2y$12$VgDyn3MIT8/A3kuiLWP4sOn6Hkma3bdgkHvsuvFAjTI8TpSrtoh6W', 'siswa', 1, '2026-11-27 10:42:09', '2026-11-27 10:42:09'),
(5, 'anandakrida', 'ananda@gmail.com', '$2y$12$Lr4xsnVwLtDyKBNpeIu7BOD5Ddps/r3cU6g7RoAmBoOu9noKPOBLi', 'siswa', 1, '2026-11-27 11:59:42', '2026-11-27 11:59:42'),
(6, 'kevin', 'kevin@gmail.com', '$2y$12$AUR6eRQ1FPNOs8cqIZIoYeKZJOb4BHArLIwsre.tvxNZkKV13Yg4K', 'guru', 1, '2026-11-27 22:24:34', '2026-11-27 22:24:34'),
(7, 'ahmad faisal alby', 'alby@gmail.com', '$2y$12$MS2u5cNK5/jIz9m8zlSBau9bjSDTx87aKLvFYhHSWJuZ8FbqpXdK2', 'siswa', 1, '2026-12-02 23:37:27', '2026-12-02 23:37:27'),
(8, 'raihan ihza mahardika', 'iza@gmail.com', '$2y$12$hV35L8Q7v8umG21HyfEMDOz2thw/.4Rbr3WEqZtNrbiHAKc7mPBGi', 'siswa', 1, '2026-12-02 23:38:31', '2026-12-02 23:38:31'),
(9, 'rifki hanif hidayatuwlah', 'hanif@gmail.com', '$2y$12$9akSuqkOYC5aKorR09oHa.nqk8NK0LsoZ0FKbgD0XGb/ul9KHxwca', 'siswa', 1, '2026-12-02 23:40:48', '2026-12-02 23:40:48'),
(10, 'nafrianto', 'nofrianto@gmail.com', '$2y$12$yWFhCqxCI1F92ldxpiQRX.fmynPKW3QdzMNy4mHskGXDl.xztPFZm', 'guru', 1, '2026-12-02 23:44:02', '2026-12-02 23:44:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance_qr_tokens`
--
ALTER TABLE `attendance_qr_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `session_id` (`session_id`);

--
-- Indexes for table `attendance_records`
--
ALTER TABLE `attendance_records`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_attendance` (`session_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `attendance_sessions`
--
ALTER TABLE `attendance_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_id` (`class_id`),
  ADD KEY `location_id` (`location_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `morning_attendance_settings`
--
ALTER TABLE `morning_attendance_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `school_locations`
--
ALTER TABLE `school_locations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD UNIQUE KEY `nis` (`nis`),
  ADD KEY `class_id` (`class_id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD UNIQUE KEY `nip` (`nip`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance_qr_tokens`
--
ALTER TABLE `attendance_qr_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `attendance_records`
--
ALTER TABLE `attendance_records`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `attendance_sessions`
--
ALTER TABLE `attendance_sessions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `morning_attendance_settings`
--
ALTER TABLE `morning_attendance_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `school_locations`
--
ALTER TABLE `school_locations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance_qr_tokens`
--
ALTER TABLE `attendance_qr_tokens`
  ADD CONSTRAINT `attendance_qr_tokens_ibfk_1` FOREIGN KEY (`session_id`) REFERENCES `attendance_sessions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `attendance_records`
--
ALTER TABLE `attendance_records`
  ADD CONSTRAINT `attendance_records_ibfk_1` FOREIGN KEY (`session_id`) REFERENCES `attendance_sessions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_records_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `attendance_sessions`
--
ALTER TABLE `attendance_sessions`
  ADD CONSTRAINT `attendance_sessions_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`),
  ADD CONSTRAINT `attendance_sessions_ibfk_2` FOREIGN KEY (`location_id`) REFERENCES `school_locations` (`id`),
  ADD CONSTRAINT `attendance_sessions_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `students_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`);

--
-- Constraints for table `teachers`
--
ALTER TABLE `teachers`
  ADD CONSTRAINT `teachers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
