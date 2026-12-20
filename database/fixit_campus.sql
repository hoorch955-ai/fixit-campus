-- FixIt Campus - Campus Complaint and Maintenance Management System
-- Database: MySQL (XAMPP) - one database, 4 tables (within the 5-table limit)
-- Import this file in phpMyAdmin: http://localhost/phpmyadmin -> Import

CREATE DATABASE IF NOT EXISTS fixit_campus CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE fixit_campus;

DROP TABLE IF EXISTS status_history;
DROP TABLE IF EXISTS complaints;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

-- Table 1: users (2 roles only: student, admin)
CREATE TABLE users (
    user_id     INT AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(100) NOT NULL,
    email       VARCHAR(100) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    role        ENUM('student','admin') NOT NULL DEFAULT 'student',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table 2: categories (facility types)
CREATE TABLE categories (
    category_id   INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Table 3: complaints
CREATE TABLE complaints (
    complaint_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL,
    category_id  INT NOT NULL,
    location     VARCHAR(100) NOT NULL,
    description  TEXT NOT NULL,
    status       ENUM('Pending','In Progress','Resolved') NOT NULL DEFAULT 'Pending',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(category_id)
) ENGINE=InnoDB;

-- Table 4: status_history (extra feature 1: tracks every status change)
CREATE TABLE status_history (
    history_id   INT AUTO_INCREMENT PRIMARY KEY,
    complaint_id INT NOT NULL,
    old_status   VARCHAR(20) NOT NULL,
    new_status   VARCHAR(20) NOT NULL,
    remarks      VARCHAR(255),
    changed_by   INT NOT NULL,
    changed_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (complaint_id) REFERENCES complaints(complaint_id) ON DELETE CASCADE,
    FOREIGN KEY (changed_by) REFERENCES users(user_id)
) ENGINE=InnoDB;

-- Sample data
INSERT INTO categories (category_name) VALUES
('Classroom'), ('Laboratory'), ('Furniture'), ('Electricity'), ('Internet');

-- Default accounts
-- admin@campus.edu   / admin123
-- ali@student.edu    / student123
INSERT INTO users (full_name, email, password, role) VALUES
('System Admin', 'admin@campus.edu', '$2y$10$piA.fE0voZL/zwynQscsAOWiiIlplst3yhZplHsOJqlL4YfGoJA.K', 'admin'),
('Ali Khan', 'ali@student.edu', '$2y$10$tuXoI/bXRIyG3ZDNLaznt.gBVJ8vhE8B/Uxjc99eONZx55pmH3HM6', 'student');

INSERT INTO complaints (user_id, category_id, location, description, status) VALUES
(2, 4, 'Block A, Room 101', 'Two ceiling fans are not working.', 'Pending'),
(2, 5, 'Computer Lab 2', 'Wi-Fi keeps disconnecting every few minutes.', 'In Progress'),
(2, 3, 'Library, 1st floor', 'Broken chair near the reading area.', 'Resolved');

INSERT INTO status_history (complaint_id, old_status, new_status, remarks, changed_by) VALUES
(2, 'Pending', 'In Progress', 'IT team informed.', 1),
(3, 'Pending', 'In Progress', 'Furniture staff assigned.', 1),
(3, 'In Progress', 'Resolved', 'Chair replaced.', 1);
