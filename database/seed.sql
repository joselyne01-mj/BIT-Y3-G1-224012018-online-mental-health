-- ===============================================================
-- Seed Data for online_mental_health_db
-- Title: Online Mental Health Support
-- Student: MUTUYINEZA JOSELYNE — 224012018
-- ===============================================================

USE `online_mental_health_db`;

-- ---------------------------------------------------------------
-- Seed Users (Passwords: Admin@123, Aline@123, Client@123)
-- ---------------------------------------------------------------
INSERT INTO `users` (`username`, `email`, `password_hash`, `role`) VALUES
  ('admin', 'admin@mindcare.rw', '$2y$10$sWojEZ4PW.cejBJCCJ4dDel8dq.WMkw7bpnxwPAcK65HVcnEPOxDq', 'admin'),
  ('aline', 'aline.uwimana@mindcare.rw', '$2y$10$mgl9rSdYyMQ8rS9br4uF7e/.rETZdaIF1rJQk7gA2AHPwhsI0DrrG', 'counsellor'),
  ('jean_bosco', 'jbosco@mindcare.rw', '$2y$10$mgl9rSdYyMQ8rS9br4uF7e/.rETZdaIF1rJQk7gA2AHPwhsI0DrrG', 'counsellor'),
  ('mutuyineza', 'joselyne@gmail.com', '$2y$10$/QGuichPzQ95lY9.1Tu40uIuqxvR8BBNWlEm9Kq5wmJnrnx7MQZcW', 'client'),
  ('kevin', 'kevin.h@gmail.com', '$2y$10$/QGuichPzQ95lY9.1Tu40uIuqxvR8BBNWlEm9Kq5wmJnrnx7MQZcW', 'client');

-- ---------------------------------------------------------------
-- Seed Counsellors
-- ---------------------------------------------------------------
INSERT INTO `counsellors` (`full_name`, `specialization`, `email`) VALUES
  ('Dr. Aline Uwimana', 'Clinical Psychologist & Trauma Recovery', 'aline.uwimana@mindcare.rw'),
  ('Dr. Jean Bosco Mugabo', 'Cognitive Behavioral Therapy (CBT)', 'jbosco@mindcare.rw'),
  ('Marie Claire Mukamana', 'Family & Adolescent Counseling', 'marie.mukamana@mindcare.rw'),
  ('Eric Nshimiyimana', 'Stress & Burnout Specialist', 'eric.nshimiye@mindcare.rw'),
  ('Grace Umutoni', 'Mindfulness & Anxiety Management', 'grace.umutoni@mindcare.rw');

-- ---------------------------------------------------------------
-- Seed Clients
-- ---------------------------------------------------------------
INSERT INTO `clients` (`full_name`, `phone`, `email`) VALUES
  ('Joselyne Mutuyineza', '+250 788 123 456', 'joselyne@gmail.com'),
  ('Kevin Habimana', '+250 788 234 567', 'kevin.h@gmail.com'),
  ('Diane Ingabire', '+250 788 345 678', 'diane.ing@gmail.com'),
  ('Samuel Gasana', '+250 788 456 789', 'samuel.g@gmail.com'),
  ('Sonia Uwase', '+250 788 567 890', 'sonia.u@gmail.com');

-- ---------------------------------------------------------------
-- Seed Sessions (Booking therapy sessions & tracking clinical notes)
-- ---------------------------------------------------------------
INSERT INTO `sessions` (`counsellor_id`, `client_id`, `session_date`, `mode`, `status`, `notes`) VALUES
  (1, 1, '2026-11-20 10:00:00', 'Online Video', 'Scheduled', 'Initial intake consultation. Client reported work-related stress and sleep disturbances.'),
  (2, 2, '2026-11-20 14:30:00', 'In-Person', 'Scheduled', 'Bi-weekly CBT follow-up on anxiety management tools and cognitive journaling techniques.'),
  (1, 3, '2026-11-18 09:00:00', 'Online Video', 'Completed', 'Client showed positive response to breathing exercises. Recommended keeping a trigger diary before next session.'),
  (3, 4, '2026-11-17 16:00:00', 'Phone Call', 'Completed', 'Discussed family communication patterns. Introduced constructive assertiveness strategies.'),
  (4, 5, '2026-11-19 11:00:00', 'Live Chat', 'Cancelled', 'Client requested reschedule due to academic exam conflict. Re-booking pending.'),
  (2, 1, '2026-11-25 15:00:00', 'Online Video', 'Scheduled', 'Progress assessment session and review of cognitive behavioral exercises.');
