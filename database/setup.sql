-- ===============================================================
-- Database: online_mental_health_db (Complete Setup: Schema + Seed)
-- Title: Online Mental Health Support
-- Student: MUTUYINEZA JOSELYNE — 224012018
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

-- ===============================================================
-- SEED DATA
-- ===============================================================

-- Seed Users (Passwords: Admin@123, Aline@123, Client@123)
INSERT INTO `users` (`username`, `email`, `password_hash`, `role`) VALUES
  ('admin', 'admin@mindcare.rw', '$2y$10$sWojEZ4PW.cejBJCCJ4dDel8dq.WMkw7bpnxwPAcK65HVcnEPOxDq', 'admin'),
  ('aline', 'aline.uwimana@mindcare.rw', '$2y$10$mgl9rSdYyMQ8rS9br4uF7e/.rETZdaIF1rJQk7gA2AHPwhsI0DrrG', 'counsellor'),
  ('jean_bosco', 'jbosco@mindcare.rw', '$2y$10$mgl9rSdYyMQ8rS9br4uF7e/.rETZdaIF1rJQk7gA2AHPwhsI0DrrG', 'counsellor'),
  ('mutuyineza', 'joselyne@gmail.com', '$2y$10$/QGuichPzQ95lY9.1Tu40uIuqxvR8BBNWlEm9Kq5wmJnrnx7MQZcW', 'client'),
  ('kevin', 'kevin.h@gmail.com', '$2y$10$/QGuichPzQ95lY9.1Tu40uIuqxvR8BBNWlEm9Kq5wmJnrnx7MQZcW', 'client');

-- Seed Counsellors
INSERT INTO `counsellors` (`full_name`, `specialization`, `email`) VALUES
  ('Dr. Aline Uwimana', 'Clinical Psychologist & Trauma Recovery', 'aline.uwimana@mindcare.rw'),
  ('Dr. Jean Bosco Mugabo', 'Cognitive Behavioral Therapy (CBT)', 'jbosco@mindcare.rw'),
  ('Marie Claire Mukamana', 'Family & Adolescent Counseling', 'marie.mukamana@mindcare.rw'),
  ('Eric Nshimiyimana', 'Stress & Burnout Specialist', 'eric.nshimiye@mindcare.rw'),
  ('Grace Umutoni', 'Mindfulness & Anxiety Management', 'grace.umutoni@mindcare.rw');

-- Seed Clients
INSERT INTO `clients` (`full_name`, `phone`, `email`) VALUES
  ('Joselyne Mutuyineza', '+250 788 123 456', 'joselyne@gmail.com'),
  ('Kevin Habimana', '+250 788 234 567', 'kevin.h@gmail.com'),
  ('Diane Ingabire', '+250 788 345 678', 'diane.ing@gmail.com'),
  ('Samuel Gasana', '+250 788 456 789', 'samuel.g@gmail.com'),
  ('Sonia Uwase', '+250 788 567 890', 'sonia.u@gmail.com');

-- Seed Sessions
INSERT INTO `sessions` (`counsellor_id`, `client_id`, `session_date`, `mode`, `status`, `notes`) VALUES
  (1, 1, '2026-11-20 10:00:00', 'Online Video', 'Scheduled', 'Initial intake consultation. Client reported work-related stress and sleep disturbances.'),
  (2, 2, '2026-11-20 14:30:00', 'In-Person', 'Scheduled', 'Bi-weekly CBT follow-up on anxiety management tools and cognitive journaling techniques.'),
  (1, 3, '2026-11-18 09:00:00', 'Online Video', 'Completed', 'Client showed positive response to breathing exercises. Recommended keeping a trigger diary before next session.'),
  (3, 4, '2026-11-17 16:00:00', 'Phone Call', 'Completed', 'Discussed family communication patterns. Introduced constructive assertiveness strategies.'),
  (4, 5, '2026-11-19 11:00:00', 'Live Chat', 'Cancelled', 'Client requested reschedule due to academic exam conflict. Re-booking pending.'),
  (2, 1, '2026-11-25 15:00:00', 'Online Video', 'Scheduled', 'Progress assessment session and review of cognitive behavioral exercises.');
