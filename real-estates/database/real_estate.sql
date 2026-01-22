-- Create Database
CREATE DATABASE IF NOT EXISTS real_estate_db;
USE real_estate_db;

-- Contacts Table
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    project_type VARCHAR(50),
    message TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('new', 'contacted', 'converted') DEFAULT 'new',
    INDEX idx_email (email),
    INDEX idx_created_at (created_at),
    INDEX idx_status (status)
);

-- Bookings Table
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    project_interest VARCHAR(50) NOT NULL,
    visit_date DATE NOT NULL,
    visit_time TIME NOT NULL,
    visitors INT DEFAULT 1,
    purpose VARCHAR(50),
    additional_requirements TEXT,
    newsletter_subscription BOOLEAN DEFAULT TRUE,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    INDEX idx_email (email),
    INDEX idx_visit_date (visit_date),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
);

-- Newsletter Subscribers Table
CREATE TABLE IF NOT EXISTS newsletter_subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    name VARCHAR(100),
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE,
    INDEX idx_email (email),
    INDEX idx_subscribed_at (subscribed_at),
    INDEX idx_is_active (is_active)
);

-- Projects Table
CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) UNIQUE NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    configuration VARCHAR(50),
    area VARCHAR(50),
    price VARCHAR(100),
    features TEXT,
    images TEXT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_name (name),
    INDEX idx_status (status)
);

-- Insert Sample Projects
INSERT IGNORE INTO projects (name, title, description, configuration, area, price, features) VALUES
('heritage', 'Heritage Collection', 'Experience the perfect blend of traditional elegance and modern comfort with our Heritage Collection.', '3 BHK', '3500 Sq.Ft.', '₹4.5 Crore*', 'Spacious Living Room,Modular Kitchen,3 Master Bedrooms,Private Garden,2 Car Parking,Vitrified Flooring,Italian Marble,Smart Home Ready'),
('royal', 'Royal Collection', 'The Royal Collection offers unparalleled luxury with premium amenities and exquisite craftsmanship.', '4 BHK', '4500 Sq.Ft.', '₹6.2 Crore*', 'Private Swimming Pool,Home Automation,4 Master Bedrooms,Landscaped Garden,4 Car Parking,Jacuzzi in Master Bath,Private Theater,Smart Security'),
('grand', 'Grand Collection', 'The Grand Collection represents the pinnacle of luxury living with expansive spaces and unmatched elegance.', '5 BHK', '5500 Sq.Ft.', '₹8.5 Crore*', 'Olympic Size Pool,Full Home Automation,5 Master Suites,Private Gym & Spa,6 Car Parking,Home Theater,Wine Cellar,Smart Home System');

-- Add this to your existing database/real_estate.sql file

-- Admin Users Table
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'manager', 'sales') DEFAULT 'sales',
    is_active BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Default Admin User (password: admin123)
INSERT IGNORE INTO admin_users (username, email, password_hash, full_name, role) VALUES
('admin', 'admin@elitebungalows.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'admin');