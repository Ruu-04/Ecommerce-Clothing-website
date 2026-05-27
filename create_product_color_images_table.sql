-- Create table for product color-specific images
CREATE TABLE product_color_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    color VARCHAR(50) NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    is_primary BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_product_color (product_id, color)
);

-- Add some sample data for existing products
-- Note: You'll need to run this after creating the table and having actual products
-- INSERT INTO product_color_images (product_id, color, image_path, is_primary) VALUES
-- (1, 'Black', 'img/products/hoodie-black-1.png', TRUE),
-- (1, 'Black', 'img/products/hoodie-black-2.png', FALSE),
-- (1, 'Pink', 'img/products/hoodie-pink-1.png', TRUE),
-- (1, 'Pink', 'img/products/hoodie-pink-2.png', FALSE);
