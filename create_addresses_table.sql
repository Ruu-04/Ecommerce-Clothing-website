-- Create user addresses table for checkout address selection
-- Run this in phpMyAdmin to create the addresses system

CREATE TABLE IF NOT EXISTS user_addresses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    address_type ENUM('home', 'work', 'other') DEFAULT 'home',
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address_line_1 VARCHAR(255) NOT NULL,
    address_line_2 VARCHAR(255),
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    postal_code VARCHAR(20) NOT NULL,
    country VARCHAR(100) DEFAULT 'India',
    is_default BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_is_default (is_default)
);

-- Add delivery address to orders table
ALTER TABLE orders 
ADD COLUMN delivery_address_id INT NULL AFTER user_id,
ADD FOREIGN KEY (delivery_address_id) REFERENCES user_addresses(id) ON DELETE SET NULL;

-- Insert some sample addresses for testing (replace user_id=1 with actual user ID)
-- INSERT INTO user_addresses (user_id, address_type, full_name, phone, address_line_1, city, state, postal_code, is_default) VALUES
-- (1, 'home', 'John Doe', '+91 9876543210', '123 Main Street, Apartment 4B', 'Mumbai', 'Maharashtra', '400001', TRUE),
-- (1, 'work', 'John Doe', '+91 9876543210', '456 Business District, Office Tower', 'Mumbai', 'Maharashtra', '400002', FALSE);