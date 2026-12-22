CREATE DATABASE IF NOT EXISTS product_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE product_app;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category_id INT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

INSERT INTO categories (name, description) VALUES
('Laptops', 'Notebooks, ultrabooks, and gaming laptops'),
('Smartphones', 'Android and iOS mobile devices'),
('Accessories', 'Keyboards, mice, chargers, and cables'),
('Audio', 'Headphones, earbuds, and Bluetooth speakers');

INSERT INTO products (name, description, price, category_id, image) VALUES
('MacBook Air M3', '13-inch lightweight laptop', 1099.00, 1, NULL),
('Dell XPS 13', 'Compact Windows ultrabook', 999.00, 1, NULL),
('ASUS ROG Zephyrus', 'Portable gaming laptop', 1499.00, 1, NULL),
('Lenovo ThinkPad X1', 'Business productivity laptop', 1299.00, 1, NULL),
('iPhone 15 Pro', 'Titanium frame smartphone', 999.00, 2, NULL),
('Samsung Galaxy S24', 'AI-powered flagship phone', 799.00, 2, NULL),
('Google Pixel 8', 'Clean Android camera phone', 699.00, 2, NULL),
('Xiaomi 14', 'Fast charging compact flagship', 649.00, 2, NULL),
('Logitech MX Master 3S', 'Ergonomic wireless mouse', 99.00, 3, NULL),
('Keychron K2 Pro', 'Mechanical wireless keyboard', 119.00, 3, NULL),
('Anker 65W Charger', 'GaN fast USB-C charger', 45.00, 3, NULL),
('Sony WH-1000XM5', 'Noise-canceling headphones', 349.00, 4, NULL),
('AirPods Pro 2', 'Wireless earbuds with ANC', 249.00, 4, NULL),
('JBL Flip 6', 'Waterproof Bluetooth speaker', 129.00, 4, NULL);

CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `remember_token` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;