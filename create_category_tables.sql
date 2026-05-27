-- Create Categories and Subcategories Tables
-- Run this in phpMyAdmin to create the new category structure

-- Main Categories Table
CREATE TABLE IF NOT EXISTS main_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    image VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Subcategories Table
CREATE TABLE IF NOT EXISTS subcategories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    main_category_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (main_category_id) REFERENCES main_categories(id) ON DELETE CASCADE,
    UNIQUE KEY unique_subcategory (main_category_id, name)
);

-- Insert default main categories
INSERT INTO main_categories (name, description, sort_order) VALUES
('Traditional Wear', 'Traditional Indian clothing for women', 1),
('Western Wear', 'Modern western style clothing', 2),
('Party Wear', 'Special occasion and party outfits', 3),
('Casual Wear', 'Everyday comfortable clothing', 4),
('Festival Collection', 'Festival and celebration special wear', 5);

-- Insert default subcategories
INSERT INTO subcategories (main_category_id, name, description, sort_order) VALUES
-- Traditional Wear subcategories
(1, 'Sarees', 'Beautiful traditional sarees', 1),
(1, 'Salwar Kameez', 'Traditional salwar kameez sets', 2),
(1, 'Lehengas', 'Elegant lehengas for special occasions', 3),
(1, 'Kurtas', 'Comfortable and stylish kurtas', 4),
(1, 'Anarkali Suits', 'Graceful anarkali style suits', 5),

-- Western Wear subcategories
(2, 'Tops & Blouses', 'Trendy tops and blouses', 1),
(2, 'Dresses', 'Modern western dresses', 2),
(2, 'Jeans & Trousers', 'Comfortable bottoms', 3),
(2, 'Skirts', 'Stylish skirts for all occasions', 4),
(2, 'Co-ord Sets', 'Matching coordinated sets', 5),

-- Party Wear subcategories
(3, 'Cocktail Dresses', 'Elegant cocktail party dresses', 1),
(3, 'Evening Gowns', 'Stunning evening gowns', 2),
(3, 'Party Sarees', 'Designer sarees for parties', 3),
(3, 'Jumpsuits', 'Trendy party jumpsuits', 4),

-- Casual Wear subcategories
(4, 'T-Shirts', 'Comfortable everyday t-shirts', 1),
(4, 'Casual Tops', 'Relaxed casual tops', 2),
(4, 'Jeans', 'Everyday denim jeans', 3),
(4, 'Casual Dresses', 'Comfortable day dresses', 4),
(4, 'Loungewear', 'Comfortable home wear', 5),

-- Festival Collection subcategories
(5, 'Diwali Special', 'Special collection for Diwali', 1),
(5, 'Durga Puja', 'Traditional wear for Durga Puja', 2),
(5, 'Karwa Chauth', 'Special outfits for Karwa Chauth', 3),
(5, 'Navratri Collection', 'Vibrant Navratri wear', 4),
(5, 'Wedding Collection', 'Beautiful wedding guest outfits', 5);

-- Add new columns to products table for category integration
ALTER TABLE products 
ADD COLUMN main_category_id INT NULL AFTER category,
ADD COLUMN subcategory_id INT NULL AFTER main_category_id,
ADD FOREIGN KEY (main_category_id) REFERENCES main_categories(id) ON DELETE SET NULL,
ADD FOREIGN KEY (subcategory_id) REFERENCES subcategories(id) ON DELETE SET NULL;

-- Update existing products to use new category system (optional)
-- This maps existing categories to new structure
UPDATE products SET main_category_id = 1, subcategory_id = 4 WHERE category = 'Traditional';
UPDATE products SET main_category_id = 3, subcategory_id = 11 WHERE category = 'Party';
UPDATE products SET main_category_id = 4, subcategory_id = 16 WHERE category = 'Casual';