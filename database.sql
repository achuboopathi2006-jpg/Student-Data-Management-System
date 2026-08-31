-- Student Management System - Database Setup
-- Run this in phpMyAdmin (XAMPP) or via: mysql -u root -p < database.sql

CREATE DATABASE IF NOT EXISTS student_management_db;
USE student_management_db;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    marks DECIMAL(5,2) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Sample data (optional)
INSERT INTO students (name, age, marks) VALUES
('Arjun Kumar', 17, 88.50),
('Divya Priya', 16, 92.00),
('Karthik Raj', 18, 75.25),
('Meena Iyer', 17, 95.75);
