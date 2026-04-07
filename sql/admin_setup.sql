-- ============================================================
-- Admin Table Setup SQL
-- ============================================================
-- Run this SQL in phpMyAdmin or via command line to set up the admin system

USE bike_rental;

-- Create admins table (if not exists)
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin
-- Username: admin
-- Password: admin123
-- Hash generated with: password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO admins (username, password) VALUES
('admin', '$2y$10$8tao30gA/EbCglaA9NQAV.AwHXq7RObDCWZTgP4gvbkJB3gNUJPli');