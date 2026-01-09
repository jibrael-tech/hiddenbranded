-- Create the database
CREATE DATABASE IF NOT EXISTS ferdi;

-- Use the database
USE ferdi;

-- Create the products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(8, 2) NOT NULL,
    category VARCHAR(255) NOT NULL,
    brand VARCHAR(255) NOT NULL,
    image VARCHAR(255),
    is_best_seller TINYINT(1) DEFAULT 0,
    is_new_stock TINYINT(1) DEFAULT 0,
    stock_quantity INT DEFAULT 0,
    size VARCHAR(255),
    color VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
