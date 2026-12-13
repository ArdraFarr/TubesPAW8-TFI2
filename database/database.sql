CREATE DATABASE IF NOT EXISTS `tubes_paw_tfi2`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `tubes_paw_tfi2`;

SET FOREIGN_KEY_CHECKS = 0;

-- =========================================================
-- 1. TABEL UTAMA: USERS (Manajemen Admin - Ardra)
-- =========================================================
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('Super Admin', 'Admin Konten') NOT NULL DEFAULT 'Admin Konten',
    `remember_token` VARCHAR(100) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Password default kedua akun di bawah: password
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('Super Admin Forest', 'admin@forestisland.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Super Admin'),
('Admin Konten 1', 'konten@forestisland.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin Konten');

-- =========================================================
-- 2. TABEL UTAMA: WAHANAS (Wahana & Fasilitas - Abdiel)
-- =========================================================
DROP TABLE IF EXISTS `wahanas`;
CREATE TABLE `wahanas` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `judul` VARCHAR(255) NOT NULL,
    `tagline` VARCHAR(255) NULL DEFAULT NULL,
    `deskripsi` TEXT NOT NULL,
    `foto` VARCHAR(255) NULL DEFAULT NULL,
    `tags` VARCHAR(255) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `wahanas` (`judul`, `tagline`, `deskripsi`, `foto`, `tags`) VALUES
('Kolam Renang Alami', 'Air Pegunungan Asli Baturraden', 'Kolam renang dengan aliran air jernih langsung dari mata air pegunungan yang sejuk dan nyaman untuk keluarga.', NULL, 'Kolam,Keluarga,Air Alami'),
('Taman Bunga & Spot Foto', 'Nuansa Hijau Asri', 'Area taman tertata rapi dengan berbagai tanaman hias dan spot foto bernuansa alam terbuka.', NULL, 'Taman,Foto,Outdoor');

-- =========================================================
-- 3. TABEL UTAMA: GALLERIES (Galeri Foto - Zaffa)
-- =========================================================
DROP TABLE IF EXISTS `galleries`;
CREATE TABLE `galleries` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NULL DEFAULT NULL,
    `image_path` VARCHAR(255) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `galleries` (`title`, `description`, `image_path`) VALUES
('Suasana Pagi The Forest Island', 'Pemandangan area kolam dan pepohonan hijau saat pagi hari.', NULL),
('Area Gazebo Keluarga', 'Fasilitas gazebo yang nyaman untuk bersantai bersama rombongan.', NULL);

-- =========================================================
-- 4. TABEL UTAMA: PROMOS (Tiket & Promo - Naufal)
-- =========================================================
DROP TABLE IF EXISTS `promos`;
CREATE TABLE `promos` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `subtitle` VARCHAR(255) NULL DEFAULT NULL,
    `category` VARCHAR(100) NOT NULL DEFAULT 'Tiket Reguler',
    `price_label` VARCHAR(100) NOT NULL,
    `unit_label` VARCHAR(50) NULL DEFAULT '/ orang',
    `valid_until` DATE NULL DEFAULT NULL,
    `facilities` TEXT NULL DEFAULT NULL,
    `banner_path` VARCHAR(255) NULL DEFAULT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `promos` (`title`, `subtitle`, `category`, `price_label`, `unit_label`, `valid_until`, `facilities`, `banner_path`, `is_active`) VALUES
('Tiket Masuk Weekday', 'Berlaku Senin - Jumat', 'Tiket Reguler', 'Rp 15.000', '/ orang', '2026-12-31', 'Akses Kolam Renang, Taman Bunga, Spot Foto', NULL, 1),
('Paket Rombongan Sekolah', 'Minimal 25 Peserta', 'Promo', 'Rp 12.000', '/ orang', '2026-12-31', 'Tiket Masuk, Gazebo Bersama, Area Parkir Bus', NULL, 1);

-- =========================================================
-- 5. TABEL BAWAAN LARAVEL (Session, Cache, Reset Password, Jobs)
-- =========================================================
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
    `email` VARCHAR(255) NOT NULL,
    `token` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
    `id` VARCHAR(255) NOT NULL,
    `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `ip_address` VARCHAR(45) NULL DEFAULT NULL,
    `user_agent` TEXT NULL DEFAULT NULL,
    `payload` LONGTEXT NOT NULL,
    `last_activity` INT NOT NULL,
    PRIMARY KEY (`id`),
    KEY `sessions_user_id_index` (`user_id`),
    KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
    `key` VARCHAR(255) NOT NULL,
    `value` MEDIUMTEXT NOT NULL,
    `expiration` INT NOT NULL,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
    `key` VARCHAR(255) NOT NULL,
    `owner` VARCHAR(255) NOT NULL,
    `expiration` INT NOT NULL,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `queue` VARCHAR(255) NOT NULL,
    `payload` LONGTEXT NOT NULL,
    `attempts` TINYINT UNSIGNED NOT NULL,
    `reserved_at` INT UNSIGNED NULL DEFAULT NULL,
    `available_at` INT UNSIGNED NOT NULL,
    `created_at` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
    `id` VARCHAR(255) NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `total_jobs` INT NOT NULL,
    `pending_jobs` INT NOT NULL,
    `failed_jobs` INT NOT NULL,
    `failed_job_ids` LONGTEXT NOT NULL,
    `options` MEDIUMTEXT NULL DEFAULT NULL,
    `cancelled_at` INT NULL DEFAULT NULL,
    `created_at` INT NOT NULL,
    `finished_at` INT NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `uuid` VARCHAR(255) NOT NULL,
    `connection` TEXT NOT NULL,
    `queue` TEXT NOT NULL,
    `payload` LONGTEXT NOT NULL,
    `exception` LONGTEXT NOT NULL,
    `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;