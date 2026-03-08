-- =============================================
-- SGK Souvenir - Database Setup Script
-- Run this once to initialize the database
-- =============================================

CREATE DATABASE IF NOT EXISTS sgk_souvenir CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sgk_souvenir;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(200) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS files (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    filename VARCHAR(255) NOT NULL,
    filepath VARCHAR(500) NOT NULL,
    filetype ENUM('image','video','audio','other') DEFAULT 'other',
    uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert admin account (password: Enselmas@2006)
INSERT IGNORE INTO users (username, email, password, role)
VALUES (
    'Enselmas',
    'admin@sgksouvenir.com',
    '$2y$10$9rFECqmz3W5Q0H3UHHQbzOb1JvCkD1sN8W7Q.FyWEeVvIi5NWGihy',
    'admin'
);
-- Note: The hash above is for 'Enselmas@2006'
-- If it doesn't work, use setup_admin.php to regenerate
