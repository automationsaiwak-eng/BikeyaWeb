-- Database Schema for Honda Bike Showroom Management System

CREATE DATABASE IF NOT EXISTS honda_bike_db;
USE honda_bike_db;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bikes table
CREATE TABLE IF NOT EXISTS bikes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    model VARCHAR(50) NOT NULL,
    capacity VARCHAR(20) NOT NULL,
    mileage VARCHAR(20) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    colors VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    bike_id INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (bike_id) REFERENCES bikes(id) ON DELETE CASCADE
);

-- Cart table
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    bike_id INT NOT NULL,
    quantity INT DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (bike_id) REFERENCES bikes(id) ON DELETE CASCADE
);

-- Contact messages table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Dummy Data
INSERT INTO users (full_name, email, phone, password, role) VALUES 
('Admin Honda', 'admin@honda.com', '03001234567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'), -- password: password
('John Doe', 'john@gmail.com', '03121234567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

INSERT INTO bikes (name, model, capacity, mileage, price, colors, description, image) VALUES 
('Honda CD70', '2024', '70cc', '60 km/L', 157900.00, 'Red, Black', 'The most popular bike in Pakistan, known for its fuel efficiency and durability.', 'cd70.jpg'),
('Honda CG125', '2024', '125cc', '45 km/L', 234900.00, 'Red, Black', 'Legendary power and sound. The favorite of youth for its performance.', 'cg125.jpg'),
('Honda CB150F', '2024', '150cc', '35 km/L', 493900.00, 'Red, Black, Silver', 'Premium looks and powerful engine for a luxury riding experience.', 'cb150f.jpg'),
('Honda Pridor', '2024', '100cc', '50 km/L', 208900.00, 'Red', 'Excellent combination of style and fuel economy.', 'pridor.jpg');
