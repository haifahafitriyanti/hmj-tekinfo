-- HMJTKINFO Database Schema
-- Himpunan Mahasiswa Jurusan Teknik Informatika

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+07:00";

-- Create database
CREATE DATABASE IF NOT EXISTS `hmjtkinfo_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `hmjtkinfo_db`;

-- Users table
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `phone` varchar(20) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Members table
CREATE TABLE `members` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `nim` varchar(20) NOT NULL UNIQUE,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `division` varchar(50) DEFAULT NULL,
  `position` varchar(50) DEFAULT NULL,
  `angkatan` varchar(10) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Events table
CREATE TABLE `events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `event_date` date NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `location` varchar(200) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','cancelled','completed') NOT NULL DEFAULT 'active',
  `max_participants` int(11) DEFAULT NULL,
  `qr_token` varchar(64) DEFAULT NULL,
  `qr_expires` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Attendance table
CREATE TABLE `attendance` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `event_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `status` enum('hadir','tidak_hadir','izin') NOT NULL DEFAULT 'hadir',
  `check_in_time` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_attendance` (`event_id`, `member_id`),
  FOREIGN KEY (`event_id`) REFERENCES `events`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`member_id`) REFERENCES `members`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Announcements table
CREATE TABLE `announcements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `content` text NOT NULL,
  `status` enum('draft','published') NOT NULL DEFAULT 'published',
  `is_pinned` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Gallery table
CREATE TABLE `gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `event_id` int(11) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`event_id`) REFERENCES `events`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Activity logs table
CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin user (password: admin123)
INSERT INTO `users` (`name`, `email`, `password`, `role`, `created_at`) VALUES
('Administrator', 'admin@hmjtkinfo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NOW());

-- Insert sample members
INSERT INTO `members` (`nim`, `name`, `phone`, `division`, `position`, `angkatan`, `status`) VALUES
('2021001', 'Ahmad Fauzi', '081234567890', 'Pengurus Inti', 'Ketua', '2021', 'active'),
('2021002', 'Siti Nurhaliza', '081234567891', 'Pengurus Inti', 'Wakil Ketua', '2021', 'active'),
('2021003', 'Budi Santoso', '081234567892', 'Pengurus Inti', 'Sekretaris', '2021', 'active'),
('2021004', 'Dewi Lestari', '081234567893', 'Pengurus Inti', 'Bendahara', '2021', 'active'),
('2022001', 'Rizki Pratama', '081234567894', 'Divisi Akademik', 'Koordinator', '2022', 'active'),
('2022002', 'Maya Sari', '081234567895', 'Divisi Akademik', 'Anggota', '2022', 'active'),
('2022003', 'Dian Permata', '081234567896', 'Divisi Humas', 'Koordinator', '2022', 'active'),
('2022004', 'Eko Prasetyo', '081234567897', 'Divisi Humas', 'Anggota', '2022', 'active'),
('2023001', 'Fitri Handayani', '081234567898', 'Divisi Media', 'Koordinator', '2023', 'active'),
('2023002', 'Galih Wijaya', '081234567899', 'Divisi Media', 'Anggota', '2023', 'active');

-- Insert sample events
INSERT INTO `events` (`title`, `description`, `event_date`, `start_time`, `end_time`, `location`, `category`, `status`, `created_by`) VALUES
('Seminar Teknologi AI', 'Seminar tentang perkembangan teknologi Artificial Intelligence dan implementasinya', '2025-01-15', '09:00:00', '12:00:00', 'Aula Utama Kampus', 'Seminar', 'active', 1),
('Workshop Web Development', 'Pelatihan pembuatan website modern dengan React dan Node.js', '2025-01-20', '13:00:00', '17:00:00', 'Lab Komputer 1', 'Workshop', 'active', 1),
('Rapat Anggota Bulanan', 'Rapat koordinasi bulanan seluruh anggota HMJTKINFO', '2025-01-25', '10:00:00', '12:00:00', 'Ruang Rapat HMJ', 'Rapat', 'active', 1);

-- Insert sample announcements  
INSERT INTO `announcements` (`title`, `content`, `status`, `is_pinned`, `created_by`) VALUES
('Selamat Datang di HMJTKINFO', 'Selamat datang di website resmi Himpunan Mahasiswa Jurusan Teknik Informatika. Mari bersama membangun komunitas yang solid!', 'published', 1, 1),
('Pendaftaran Anggota Baru', 'Pendaftaran anggota baru HMJTKINFO periode 2025 telah dibuka. Segera daftarkan diri anda!', 'published', 0, 1);

COMMIT;
