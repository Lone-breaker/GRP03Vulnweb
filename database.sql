-- Database Schema for Naweza E-Learning System
-- INTENTIONALLY VULNERABLE DATABASE SETUP

CREATE DATABASE IF NOT EXISTS naweza_db;
USE naweza_db;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100),
    username VARCHAR(50) UNIQUE,
    email VARCHAR(100),
    password VARCHAR(255), -- Storing Plain Text!
    role VARCHAR(20) DEFAULT 'student',
    profile_image VARCHAR(255) DEFAULT 'default_avatar.png',
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Comments Table (Vulnerable to Stored XSS)
CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Admin User (Password: admin123)
INSERT INTO users (full_name, username, email, password, role) 
VALUES ('System Admin', 'admin', 'admin@naweza.local', 'admin123', 'admin');

-- Insert Dummy Student (Password: student123)
INSERT INTO users (full_name, username, email, password, role) 
VALUES ('John Doe', 'john', 'john@naweza.local', 'student123', 'student');
