-- Cart Table
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    product_id INT,
    ip_add VARCHAR(255),
    qty INT,
    size VARCHAR(20),
    colour VARCHAR(30),
    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Category Table (for legacy compatibility)
CREATE TABLE category (
    cat_id INT AUTO_INCREMENT PRIMARY KEY,
    cat_title VARCHAR(100) NOT NULL,
    cat_desc TEXT
);
INSERT INTO category (cat_id, cat_title, cat_desc) VALUES
(1, 'Traditional', 'Traditional women’s clothing'),
(2, 'Party', 'Party wear for women'),
(3, 'Travel', 'Travel wear for women');

-- Customer Table (legacy)
CREATE TABLE customer (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    customer_email VARCHAR(255) NOT NULL,
    customer_pass VARCHAR(255) NOT NULL,
    customer_address VARCHAR(400),
    customer_contact VARCHAR(50),
    customer_image VARCHAR(255),
    customer_ip VARCHAR(255)
);

-- Product Categories Table (legacy)
CREATE TABLE product_categories (
    p_cat_id INT AUTO_INCREMENT PRIMARY KEY,
    p_cat_title VARCHAR(100) NOT NULL,
    p_cat_desc TEXT
);
INSERT INTO product_categories (p_cat_id, p_cat_title, p_cat_desc) VALUES
(1, 'Jackets', 'Good quality custom made and casual wear jackets'),
(2, 'Tee-Shirts', 'Good and easy stuff designed Tee-Shirt'),
(3, 'Jeans', 'High Quality Denim and Leather Jeans'),
(4, 'Shoes', 'Good quality and soft sole shoes with good endurance'),
(5, 'Hoodies', 'Cool customized and colorful hoodies');

-- Slider Table
CREATE TABLE slider (
    slide_id INT AUTO_INCREMENT PRIMARY KEY,
    slide_name VARCHAR(255) NOT NULL,
    slide_image VARCHAR(255) NOT NULL,
    slide_heading VARCHAR(100) NOT NULL,
    slide_text VARCHAR(100) NOT NULL
);
INSERT INTO slider (slide_id, slide_name, slide_image, slide_heading, slide_text) VALUES
(1, 'Slide 1', 'slide_1.jpg', 'Summer Sale', 'Walk in for the Fashion, Stay in for the Style.'),
(2, 'Slide 2', 'slide_2.jpg', 'Black Friday', 'Simply Everything You Want.');
-- clothgpt.sql
-- Database schema for ClothGPT (Women's Clothing E-commerce)

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Admins Table
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user (username: manali23, password: admin@123)
INSERT INTO admins (username, email, password) VALUES (
    'manali23',
    'admin@gmail.com',
    'admin@123'
);

-- Products Table

-- To add demo products after import, run this in phpMyAdmin (SQL tab):
--
-- INSERT INTO products (title, description, category, price, sizes, colours, image) VALUES
-- ('Traditional hoodie', 'A stylish traditional hoodie for women.', 'Traditional', 500.00, 'S,M,L,XL', 'Black,Pink', 'img/products/hoodie-5.png'),
-- ('Party hoodie', 'Perfect for parties and casual outings.', 'Party', 600.00, 'S,M,L,XL', 'Black,Pink', 'img/products/hoodie-4.png'),
-- ('Travel hoodie', 'Comfortable hoodie for travel.', 'Travel', 550.00, 'S,M,L,XL', 'Black,Pink', 'img/products/hoodie-3.png'),
-- ('Classic hoodie', 'Classic look, modern comfort.', 'Traditional', 520.00, 'S,M,L,XL', 'Black,Pink', 'img/products/hoodie-2.png'),
-- ('Elegant hoodie', 'Elegant and warm for winter.', 'Party', 700.00, 'S,M,L,XL', 'Black,Pink', 'img/products/hoodie-1.png'),
-- ('Sporty hoodie', 'Sporty style for active women.', 'Travel', 480.00, 'S,M,L,XL', 'Black,Pink', 'img/products/men-1.png');
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    category ENUM('Traditional', 'Party', 'Travel') NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    sizes VARCHAR(100) NOT NULL, -- Comma-separated sizes (e.g., 'S,M,L,XL')
    colours VARCHAR(100) NOT NULL, -- Comma-separated colours (e.g., 'Red,Blue,Black')
    image VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Wishlist Table
CREATE TABLE wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Orders/Sales Table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    size VARCHAR(10) NOT NULL,
    colour VARCHAR(30) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Payments Table (Mock)
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    payment_method ENUM('GPay', 'Paytm', 'Card', 'COD') NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_status ENUM('Success', 'Failed') DEFAULT 'Success',
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fake_pin VARCHAR(10),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);
