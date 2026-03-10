-- Online Food Order System Database Schema
-- Create the database
CREATE DATABASE IF NOT EXISTS foodorderdb;

-- Use the database
USE foodorderdb;

-- Create menu_items table
CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    description TEXT NOT NULL,
    in_stock BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample data
INSERT INTO menu_items (item_name, category, price, description, in_stock) VALUES
('Butter Chicken', 'Main Course', 350.00, 'Tender chicken pieces cooked in a creamy tomato-based sauce with butter and cream', 1),
('Paneer Tikka', 'Appetizers', 280.00, 'Marinated paneer cubes grilled to perfection with spices', 1),
('Vegetable Biryani', 'Main Course', 220.00, 'Fragrant basmati rice cooked with fresh vegetables and aromatic spices', 1),
('Garlic Naan', 'Appetizers', 60.00, 'Soft, fluffy bread topped with garlic and butter', 1),
('Mango Lassi', 'Beverages', 80.00, 'Refreshing yogurt-based drink with fresh mango puree', 1),
('Gulab Jamun', 'Desserts', 120.00, 'Sweet dumplings soaked in sugar syrup, served warm', 1),
('Tomato Soup', 'Soups', 100.00, 'Hot and tangy tomato soup with fresh herbs', 1),
('Garden Salad', 'Salads', 150.00, 'Fresh mixed greens with seasonal vegetables and dressing', 1),
('Tandoori Chicken', 'Main Course', 420.00, 'Spiced chicken marinated and cooked in a tandoor oven', 1),
('Chocolate Cake', 'Desserts', 180.00, 'Rich, moist chocolate cake with chocolate frosting', 1);

-- Create orders table (for future ordering functionality)
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10, 2) NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_email VARCHAR(100),
    customer_phone VARCHAR(20),
    delivery_address TEXT,
    status ENUM('pending', 'confirmed', 'delivered', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create order_items table (for future ordering functionality)
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
