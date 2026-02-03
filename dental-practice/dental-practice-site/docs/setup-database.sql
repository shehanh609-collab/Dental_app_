-- Complete database setup script for dental practice
-- This script creates the database and all tables

-- Create the database if it doesn't exist
CREATE DATABASE IF NOT EXISTS dental_practice CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Use the database
USE dental_practice;

-- Drop existing tables if they exist
DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS dentists;
DROP TABLE IF EXISTS users;

-- Create users table
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  role ENUM('patient','staff') NOT NULL DEFAULT 'patient',
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  phone VARCHAR(30) DEFAULT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Create dentists table
CREATE TABLE dentists (
  id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  full_name VARCHAR(200) NOT NULL,
  specialty VARCHAR(150) DEFAULT NULL,
  active TINYINT(1) NOT NULL DEFAULT 1
);

-- Create appointments table
CREATE TABLE appointments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  patient_id INT NOT NULL,
  dentist_id INT NOT NULL,
  appt_datetime DATETIME NOT NULL,
  reason VARCHAR(255) DEFAULT NULL,
  status ENUM('booked','completed','cancelled') NOT NULL DEFAULT 'booked',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_appt_patient FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_appt_dentist FOREIGN KEY (dentist_id) REFERENCES dentists(id) ON DELETE CASCADE
);

-- Create indexes to speed up common lookups
CREATE INDEX idx_appt_datetime ON appointments(appt_datetime);
CREATE INDEX idx_appt_patient ON appointments(patient_id);
CREATE INDEX idx_appt_dentist ON appointments(dentist_id);

-- Optional unique index to prevent double booking for the exact same datetime for a dentist
CREATE UNIQUE INDEX uq_dentist_datetime ON appointments(dentist_id, appt_datetime);

-- Seed dentists data
INSERT INTO dentists (first_name, last_name, full_name, specialty, active) VALUES
  ('Alice', 'Smith', 'Dr. Alice Smith', 'General & Cosmetic Dentistry', 1),
  ('Brian', 'Lee', 'Dr. Brian Lee', 'Orthodontics', 1),
  ('Emma', 'Johnson', 'Dr. Emma Johnson', 'Pediatric Dentistry', 1);

-- Seed a staff user (password: staff123)
-- Password hash for 'staff123' using password_hash('staff123', PASSWORD_DEFAULT)
INSERT INTO users (role, first_name, last_name, email, phone, password_hash) VALUES
  ('staff', 'Admin', 'User', 'staff@dentalpractice.com', '+94112720505', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Success message
SELECT 'Database setup completed successfully!' AS message;
