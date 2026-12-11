-- ===============================================================
-- Database: online_mental_health_db
-- Title: Online Mental Health Support
-- Student: MUTUYINEZA JOSELYNE — 224012018
-- Architecture: 3NF Relational Schema with Foreign Keys & Indexes
-- ===============================================================

CREATE DATABASE IF NOT EXISTS `online_mental_health_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `online_mental_health_db`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `counsellors`;
DROP TABLE IF EXISTS `clients`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------
-- 1. Entity: users
-- Normalization: 3NF. Stores authentication & role-based credentials.
-- ---------------------------------------------------------------
CREATE TABLE `users` (
  `user_id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'counsellor', 'client') NOT NULL DEFAULT 'client',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_users_role` (`role`),
  INDEX `idx_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------
-- 2. Entity: counsellors
-- Normalization: 3NF. Contains counsellor profile & clinical specialization.
-- ---------------------------------------------------------------
CREATE TABLE `counsellors` (
  `counsellor_id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(100) NOT NULL,
  `specialization` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_counsellors_specialization` (`specialization`),
  INDEX `idx_counsellors_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------
-- 3. Entity: clients
-- Normalization: 3NF. Contains client contact details for sessions.
-- ---------------------------------------------------------------
CREATE TABLE `clients` (
  `client_id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_clients_email` (`email`),
  INDEX `idx_clients_phone` (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------
-- 4. Entity: sessions
-- Normalization: 3NF. Associates a counsellor and a client with a booked therapy session, mode, status, and clinical notes.
-- ---------------------------------------------------------------
CREATE TABLE `sessions` (
  `session_id` INT AUTO_INCREMENT PRIMARY KEY,
  `counsellor_id` INT NOT NULL,
  `client_id` INT NOT NULL,
  `session_date` DATETIME NOT NULL,
  `mode` ENUM('Online Video', 'In-Person', 'Phone Call', 'Live Chat') NOT NULL DEFAULT 'Online Video',
  `status` ENUM('Scheduled', 'Completed', 'Cancelled') NOT NULL DEFAULT 'Scheduled',
  `notes` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_sessions_counsellor`
    FOREIGN KEY (`counsellor_id`) REFERENCES `counsellors` (`counsellor_id`)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_sessions_client`
    FOREIGN KEY (`client_id`) REFERENCES `clients` (`client_id`)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  INDEX `idx_sessions_date` (`session_date`),
  INDEX `idx_sessions_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
