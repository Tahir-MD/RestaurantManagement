-- =============================================
-- Database: restaurant_management
-- Complete Restaurant Management System
-- =============================================

DROP DATABASE IF EXISTS restaurant_management;
CREATE DATABASE restaurant_management;
USE restaurant_management;

-- --------------------------------------------------------
-- Table: users
-- --------------------------------------------------------
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff', 'user') DEFAULT 'user',
    phone VARCHAR(20),
    address TEXT,
    profile_image VARCHAR(255),
    reset_token VARCHAR(255),
    reset_expires DATETIME,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    INDEX idx_email (email),
    INDEX idx_username (username)
);

-- --------------------------------------------------------
-- Table: categories
-- --------------------------------------------------------
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    icon VARCHAR(50),
    description TEXT,
    status BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- --------------------------------------------------------
-- Table: menu_items
-- --------------------------------------------------------
CREATE TABLE menu_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    is_available BOOLEAN DEFAULT TRUE,
    is_popular BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_category (category_id),
    INDEX idx_price (price)
);

-- --------------------------------------------------------
-- Table: orders
-- --------------------------------------------------------
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_number VARCHAR(20) UNIQUE NOT NULL,
    user_id INT,
    table_number INT,
    total_amount DECIMAL(10,2) NOT NULL,
    order_type ENUM('dine_in', 'takeaway', 'delivery') DEFAULT 'dine_in',
    status ENUM('pending', 'confirmed', 'preparing', 'ready', 'completed', 'cancelled') DEFAULT 'pending',
    payment_status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
    payment_method VARCHAR(50),
    special_instructions TEXT,
    delivery_address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_status (status),
    INDEX idx_date (created_at)
);

-- --------------------------------------------------------
-- Table: order_items
-- --------------------------------------------------------
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) GENERATED ALWAYS AS (quantity * price) STORED,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id),
    INDEX idx_order (order_id)
);

-- --------------------------------------------------------
-- Table: password_resets
-- --------------------------------------------------------
CREATE TABLE password_resets (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(100) NOT NULL,
    token VARCHAR(255) NOT NULL,
    expires_at DATETIME NOT NULL,
    used BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_token (token),
    INDEX idx_email (email)
);

-- --------------------------------------------------------
-- Table: activity_logs
-- --------------------------------------------------------
CREATE TABLE activity_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(255),
    details TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_date (created_at)
);

-- --------------------------------------------------------
-- Table: cart (for online ordering)
-- --------------------------------------------------------
CREATE TABLE cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id),
    UNIQUE KEY unique_cart_item (user_id, menu_item_id)
);

-- =============================================
-- INSERT SAMPLE DATA
-- =============================================

-- Insert admin user (password: admin123)
-- Password hash: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
INSERT INTO users (full_name, email, username, password, role, is_active) VALUES 
('Super Admin', 'admin@restaurant.com', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1),
('John Manager', 'manager@restaurant.com', 'manager', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff', 1),
('Sarah Customer', 'sarah@email.com', 'sarah', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 1);

-- Insert categories
INSERT INTO categories (name, icon, description) VALUES
('🍢 Appetizers', 'fa-appetizer', 'Start your meal with these delicious bites'),
('🍛 Main Course', 'fa-main-course', 'Hearty and satisfying main dishes'),
('🍔 Fast Food', 'fa-burger', 'Quick and tasty fast food options'),
('🥤 Beverages', 'fa-drink', 'Refreshing drinks and beverages'),
('🍰 Desserts', 'fa-dessert', 'Sweet treats to end your meal'),
('🥗 Salads', 'fa-salad', 'Fresh and healthy salads');

-- Insert menu items
INSERT INTO menu_items (category_id, name, description, price, is_popular) VALUES
(1, 'Spring Rolls', 'Crispy vegetable spring rolls with sweet chili sauce', 5.99, 1),
(1, 'Garlic Bread', 'Toasted bread with garlic butter and herbs', 3.99, 0),
(1, 'Chicken Wings', 'Spicy crispy chicken wings with dip', 7.99, 1),
(2, 'Butter Chicken', 'Creamy tomato based curry with tender chicken', 14.99, 1),
(2, 'Paneer Tikka Masala', 'Grilled cottage cheese in spicy gravy', 12.99, 1),
(2, 'Biryani', 'Fragrant rice with meat and spices', 13.99, 1),
(3, 'Chicken Burger', 'Grilled chicken patty with lettuce and mayo', 8.99, 1),
(3, 'Margherita Pizza', 'Fresh mozzarella, tomatoes, and basil', 11.99, 1),
(3, 'Pepperoni Pizza', 'Classic pepperoni with mozzarella', 13.99, 0),
(4, 'Fresh Lime Soda', 'Refreshing lime soda with mint', 2.99, 1),
(4, 'Masala Chai', 'Traditional Indian spiced tea', 1.99, 1),
(4, 'Cold Coffee', 'Chilled coffee with ice cream', 3.99, 0),
(5, 'Gulab Jamun', 'Milk solids in sugar syrup', 3.99, 1),
(5, 'Ice Cream', 'Vanilla/Chocolate/Strawberry', 2.99, 1),
(5, 'Chocolate Brownie', 'Warm brownie with chocolate sauce', 4.99, 1);

-- Insert sample orders
INSERT INTO orders (order_number, user_id, table_number, total_amount, status, payment_status) VALUES
('ORD001', 3, 5, 25.97, 'completed', 'paid'),
('ORD002', 3, 2, 18.98, 'preparing', 'paid'),
('ORD003', NULL, 8, 32.96, 'pending', 'pending');

-- Insert sample order items
INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES
(1, 5, 1, 12.99),
(1, 8, 1, 11.99),
(2, 7, 2, 8.99),
(3, 6, 1, 13.99),
(3, 10, 2, 2.99),
(3, 14, 1, 2.99);