-- SQL schema for dental practice
DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS dentists;
DROP TABLE IF EXISTS users;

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

CREATE TABLE dentists (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(200) NOT NULL,
  specialty VARCHAR(150) DEFAULT NULL,
  active TINYINT(1) NOT NULL DEFAULT 1
);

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

-- indexes to speed up common lookups
CREATE INDEX idx_appt_datetime ON appointments(appt_datetime);
CREATE INDEX idx_appt_patient ON appointments(patient_id);
CREATE INDEX idx_appt_dentist ON appointments(dentist_id);

-- optional unique index to prevent double booking for the exact same datetime for a dentist
CREATE UNIQUE INDEX uq_dentist_datetime ON appointments(dentist_id, appt_datetime);

-- seed dentists
INSERT INTO dentists (full_name, specialty, active) VALUES
  ('Dr. Alice Smith', 'General & Cosmetic Dentistry', 1),
  ('Dr. Brian Lee', 'Orthodontics', 1);
