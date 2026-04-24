-- Time Capsule Messenger Database Setup
-- Run this script to create the database and tables

CREATE DATABASE IF NOT EXISTS time_capsule_db;
USE time_capsule_db;

-- Users table to store registered users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Messages table to store time capsule messages
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    recipient_email VARCHAR(100),
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    unlock_date DATETIME NOT NULL,
    is_unlocked BOOLEAN DEFAULT FALSE,
    email_sent BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Index for faster queries on unlock_date
CREATE INDEX idx_unlock_date ON messages(unlock_date);
CREATE INDEX idx_user_id ON messages(user_id);