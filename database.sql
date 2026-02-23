DROP DATABASE IF EXISTS store_management;
CREATE DATABASE store_management;
USE store_management;

-- =========================================
-- ADMINS TABLE
-- =========================================
CREATE TABLE admins (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert admin
INSERT INTO admins (email, password)
VALUES ('admin@gmail.com', SHA2('gpkmc12345', 256));

-- =========================================
-- USERS TABLE
-- =========================================
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(50),
    state VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- No sample users inserted. Users will be created when they register/login.

-- =========================================
-- PRODUCTS TABLE
-- =========================================
CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample products
INSERT INTO products (name, description, price, stock, image)
VALUES
('Dal', 'Premium Dal', 150, 50, 'dal.jpg'),
('Dal (Moist)', 'Moist Dal', 200, 40, 'dalmod.webp'),
('Dry Fruits', 'Mixed Dry Fruits', 450, 30, 'dryfruit.jpg'),
('Eggs (12 pcs)', 'Fresh Eggs', 300, 60, 'egg.jpg'),
('Cooking Oil', 'Pure Cooking Oil', 350, 50, 'oil.webp'),
('Rice', 'Basmati Rice', 500, 100, 'rice.webp'),
('Chips', 'Potato Chips', 120, 80, 'chips.jpg');

-- =========================================
-- ORDERS TABLE
-- =========================================
CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    order_status VARCHAR(50) DEFAULT 'Pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

-- =========================================
-- ORDER ITEMS TABLE
-- =========================================
CREATE TABLE order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id)
);

-- Notes:
-- 1. Users are created dynamically upon registration/login.
-- 2. Orders are linked to the actual users who place them.
-- 3. Admin dashboard will fetch users and orders dynamically.
