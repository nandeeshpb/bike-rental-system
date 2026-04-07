-- ============================================================
-- Bike Rental System - Complete Database Schema (FIXED)
-- Production-Level MySQL Database
-- ============================================================

-- Create database
CREATE DATABASE IF NOT EXISTS bike_rental;
USE bike_rental;

-- ============================================================
-- Enable foreign key checks
-- ============================================================
SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- 1. USERS TABLE
-- Stores registered users/customers
-- ============================================================
DROP TABLE IF EXISTS users;
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 2. ADMIN TABLE
-- Stores admin credentials for authentication
-- ============================================================
DROP TABLE IF EXISTS admin;
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 3. LOCATIONS TABLE
-- Stores pickup and drop locations
-- ============================================================
DROP TABLE IF EXISTS locations;
CREATE TABLE IF NOT EXISTS locations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 4. BIKES TABLE
-- Stores bike inventory with categories and pricing
-- ============================================================
DROP TABLE IF EXISTS bikes;
CREATE TABLE IF NOT EXISTS bikes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    category ENUM('sports', 'electric', 'scooty', 'cruiser', 'standard') NOT NULL,
    price_per_day DECIMAL(10,2) NOT NULL,
    image VARCHAR(500) DEFAULT 'https://images.unsplash.com/photo-1558980664-10e7170c3c0c?w=400',
    description TEXT,
    available TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 5. BOOKINGS TABLE
-- Stores rental bookings with foreign key relationships
-- ============================================================
DROP TABLE IF EXISTS bookings;
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    bike_id INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    pickup_location INT NOT NULL,
    drop_location INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    booking_status ENUM('Pending', 'Approved', 'Completed', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (bike_id) REFERENCES bikes(id) ON DELETE CASCADE,
    FOREIGN KEY (pickup_location) REFERENCES locations(id) ON DELETE CASCADE,
    FOREIGN KEY (drop_location) REFERENCES locations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 6. PAYMENTS TABLE
-- Stores payment transactions linked to bookings
-- ============================================================
DROP TABLE IF EXISTS payments;
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('cash', 'card', 'upi', 'bank_transfer') NOT NULL,
    payment_status ENUM('Pending', 'Completed', 'Failed', 'Refunded') DEFAULT 'Pending',
    transaction_id VARCHAR(100) UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 7. REVIEWS TABLE
-- Stores user reviews and ratings for bikes
-- ============================================================
DROP TABLE IF EXISTS reviews;
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    bike_id INT NOT NULL,
    rating TINYINT(1) NOT NULL CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (bike_id) REFERENCES bikes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 8. WISHLIST TABLE
-- Stores user's favorite bikes
-- ============================================================
DROP TABLE IF EXISTS wishlist;
CREATE TABLE IF NOT EXISTS wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    bike_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (bike_id) REFERENCES bikes(id) ON DELETE CASCADE,
    UNIQUE KEY unique_wishlist (user_id, bike_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 9. BIKE LOCATIONS TABLE (Live Tracking)
-- Stores real-time GPS coordinates of bikes
-- ============================================================
DROP TABLE IF EXISTS bike_locations;
CREATE TABLE IF NOT EXISTS bike_locations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bike_id INT NOT NULL UNIQUE,
    latitude DECIMAL(10,8) NOT NULL,
    longitude DECIMAL(11,8) NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (bike_id) REFERENCES bikes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- INSERT DEFAULT DATA
-- ============================================================

-- Insert default admin user (username: admin, password: admin123)
-- Hash generated using PHP's password_hash()
INSERT INTO admin (username, password) VALUES 
('admin', '$2y$10$w0cycR7shinIEcfbgij3hui4tM7o0V3.CFtka/a7Toj9oisMVDbVC');

-- Insert sample locations
INSERT INTO locations (name, address) VALUES 
('Bangalore - MG Road', 'MG Road, Bangalore, Karnataka 560001'),
('Bangalore - Whitefield', 'Whitefield Main Road, Bangalore, Karnataka 560066'),
('Bangalore - Indiranagar', '100 Feet Road, Indiranagar, Bangalore 560038'),
('Mysore - City Center', 'Mysore City Center, Karnataka 570001'),
('Mysore - Railway Station', 'Mysore Railway Station Road, Karnataka 570001'),
('Coorg - Madikeri', 'Madikeri, Coorg, Karnataka 571201'),
('Chennai - T Nagar', 'T Nagar, Chennai, Tamil Nadu 600017'),
('Hyderabad - Jubilee Hills', 'Jubilee Hills, Hyderabad, Telangana 500033');

-- Insert sample bikes with online image URLs
INSERT INTO bikes (name, category, price_per_day, image, description, available) VALUES 
-- Sports Bikes
('Kawasaki Ninja ZX-10R', 'sports', 150.00, 'https://images.unsplash.com/photo-1558980664-10e7170c3c0c?w=400', 'Track-ready superbike with 200HP engine. Perfect for speed enthusiasts.', 1),
('Ducati Panigale V4', 'sports', 200.00, 'https://images.unsplash.com/photo-1518655048521-f130df041f66?w=400', 'Italian masterpiece with 214HP. Ultimate riding experience.', 1),
('Yamaha YZF-R1', 'sports', 130.00, 'https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?w=400', 'Legendary sport bike with crossplane crankshaft engine.', 1),
('KTM Duke 390', 'sports', 75.00, 'https://images.unsplash.com/photo-1502744688674-c619d1586c9e?w=400', 'Street fighter with 373cc engine and aggressive styling.', 1),
('Honda CBR 650R', 'sports', 110.00, 'https://images.unsplash.com/photo-1591637333184-19aa84b3e01f?w=400', 'Sportbike with smooth power delivery and comfortable ergonomics.', 1),
-- Electric Bikes
('Zero SR/F', 'electric', 95.00, 'https://images.unsplash.com/photo-1609630875171-b1321377ee53?w=400', 'Premium electric motorcycle with 110HP and 161-mile range.', 1),
('Energica Ego', 'electric', 110.00, 'https://images.unsplash.com/photo-1625043484555-1661dfb38843?w=400', 'Italian electric superbike with 145HP and rapid charging.', 1),
('LiveWire One', 'electric', 100.00, 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400', 'Harley-Davidson electric with 105HP and urban agility.', 1),
('Ather 450X', 'electric', 35.00, 'https://images.unsplash.com/photo-1622185135505-2d795043906a?w=400', 'Smart electric scooter with 85km range and touchscreen.', 1),
('Revolt RV400', 'electric', 45.00, 'https://images.unsplash.com/photo-1609630875171-b1321377ee53?w=400', 'India''s first AI-enabled electric motorcycle with 150km range.', 1),
-- Scooters
('Honda Activa 6G', 'scooty', 20.00, 'https://images.unsplash.com/photo-1580310614729-ccd69652491d?w=400', 'India''s most trusted scooter with silent start and comfortable ride.', 1),
('TVS Jupiter 125', 'scooty', 18.00, 'https://images.unsplash.com/photo-1580310614729-ccd69652491d?w=400', 'Family scooter with large storage and smooth ride quality.', 1),
('Suzuki Access 125', 'scooty', 22.00, 'https://images.unsplash.com/photo-1580310614729-ccd69652491d?w=400', 'Premium scooter with Bluetooth connectivity and eco assist.', 1),
('Vespa SXL 150', 'scooty', 30.00, 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400', 'Iconic Italian scooter with retro design and modern tech.', 1),
('BMW C 400 GT', 'scooty', 55.00, 'https://images.unsplash.com/photo-1625043484555-1661dfb38843?w=400', 'Premium touring scooter with advanced features.', 1),
-- Cruisers
('Royal Enfield Classic 350', 'cruiser', 50.00, 'https://images.unsplash.com/photo-1558980664-10e7170c3c0c?w=400', 'Timeless design with powerful 350cc engine.', 1),
('Honda Highness CB350', 'cruiser', 55.00, 'https://images.unsplash.com/photo-1558981285-6f0c95158c68?w=400', 'Classic cruiser with 350cc engine and premium features.', 1),
('Harley-Davidson Iron 883', 'cruiser', 120.00, 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400', 'Iconic American cruiser with 883cc engine.', 1),
('Kawasaki Vulcan S', 'cruiser', 85.00, 'https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?w=400', 'Sporty cruiser with adjustable ergonomics.', 1),
('Triumph Bonneville', 'cruiser', 90.00, 'https://images.unsplash.com/photo-1502744688674-c619d1586c9e?w=400', 'Classic British cruiser with modern performance.', 1),
-- Standard/Commuter
('Jawa 42', 'standard', 40.00, 'https://images.unsplash.com/photo-1558981285-6f0c95158c68?w=400', 'Modern classic with 293cc engine and retro styling.', 1),
('Benelli TRK 502', 'standard', 60.00, 'https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?w=400', 'Adventure tourer with 500cc engine for long rides.', 1),
('Yamaha MT-15', 'standard', 45.00, 'https://images.unsplash.com/photo-1591637333184-19aa84b3e01f?w=400', 'Naked sport bike with 155cc engine and aggressive design.', 1),
('Bajaj Pulsar NS200', 'standard', 25.00, 'https://images.unsplash.com/photo-1558980664-10e7170c3c0c?w=400', 'Popular Indian sporty commuter with 200cc engine.', 1),
('TVS Apache RTR 160', 'standard', 22.00, 'https://images.unsplash.com/photo-1518655048521-f130df041f66?w=400', 'Performance commuter with sporty DNA.', 1);

-- Insert sample bike locations (for live tracking)
INSERT INTO bike_locations (bike_id, latitude, longitude) VALUES 
(1, 12.9716, 77.5946),
(2, 12.9352, 77.6245),
(3, 12.9716, 77.5946),
(4, 12.9352, 77.6245),
(5, 12.9716, 77.5946),
(6, 12.9352, 77.6245),
(7, 12.9716, 77.5946),
(8, 12.9352, 77.6245),
(9, 12.9716, 77.5946),
(10, 12.9352, 77.6245),
(11, 12.9716, 77.5946),
(12, 12.9352, 77.6245),
(13, 12.9716, 77.5946),
(14, 12.9352, 77.6245),
(15, 12.9716, 77.5946),
(16, 12.9352, 77.6245),
(17, 12.9716, 77.5946),
(18, 12.9352, 77.6245),
(19, 12.9716, 77.5946),
(20, 12.9352, 77.6245),
(21, 12.9716, 77.5946),
(22, 12.9352, 77.6245),
(23, 12.9716, 77.5946),
(24, 12.9352, 77.6245),
(25, 12.9716, 77.5946);

-- ============================================================
-- Create indexes for performance optimization
-- ============================================================
CREATE INDEX idx_bookings_user_id ON bookings(user_id);
CREATE INDEX idx_bookings_bike_id ON bookings(bike_id);
CREATE INDEX idx_bookings_status ON bookings(booking_status);
CREATE INDEX idx_payments_booking_id ON payments(booking_id);
CREATE INDEX idx_reviews_bike_id ON reviews(bike_id);
CREATE INDEX idx_wishlist_user_id ON wishlist(user_id);
CREATE INDEX idx_bikes_category ON bikes(category);
CREATE INDEX idx_bikes_available ON bikes(available);

-- ============================================================
-- Database creation complete
-- ============================================================