-- ========================================
-- HUNG BAN DO - E-COMMERCE DATABASE SCHEMA
-- ========================================
-- This database contains all tables for the e-commerce system including
-- products, categories, users, orders, cart items and related data.

-- Create database
CREATE DATABASE IF NOT EXISTS hung_ban_do CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hung_ban_do;

-- Users table for authentication
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    icon VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    category_id INT,
    price DECIMAL(10,2) NOT NULL,
    original_price DECIMAL(10,2),
    rating DECIMAL(3,2) DEFAULT 0,
    reviews_count INT DEFAULT 0,
    image VARCHAR(500),
    description TEXT,
    specs JSON,
    stock_quantity INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_category (category_id),
    INDEX idx_status (status),
    INDEX idx_price (price)
);

-- Shopping cart table
CREATE TABLE IF NOT EXISTS cart_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    session_id VARCHAR(255) NOT NULL,
    user_id INT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (session_id, product_id),
    INDEX idx_session (session_id),
    INDEX idx_user (user_id)
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    user_id INT,
    status ENUM('Processing', 'Shipped', 'Delivered', 'Cancelled') DEFAULT 'Processing',
    total_amount DECIMAL(10,2) NOT NULL,
    shipping_cost DECIMAL(10,2) DEFAULT 15.00,
    payment_method ENUM('card', 'paypal', 'cod', 'bank_transfer') NOT NULL,
    shipping_full_name VARCHAR(255) NOT NULL,
    shipping_address TEXT NOT NULL,
    shipping_city VARCHAR(255) NOT NULL,
    shipping_country VARCHAR(100) NOT NULL,
    shipping_zip VARCHAR(20),
    shipping_phone VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_status (status),
    INDEX idx_order_number (order_number)
);

-- Order items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    product_price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT,
    INDEX idx_order (order_id)
);

-- Insert sample categories
INSERT INTO categories (name, slug, icon) VALUES
('CPU', 'cpu', 'cpu'),
('Mainboards', 'mainboards', 'hard-drive'),
('RAM', 'ram', 'memory-stick'),
('Headphones', 'headphones', 'headphones'),
('Keyboards', 'keyboards', 'keyboard'),
('Mice', 'mice', 'mouse'),
('Monitors', 'monitors', 'monitor'),
('Speakers', 'speakers', 'speaker');

-- Insert sample user
INSERT INTO users (email, password, full_name, phone) VALUES
('admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', '+1 (234) 567-890');

-- Insert sample products
INSERT INTO products (name, slug, category_id, price, original_price, rating, reviews_count, image, description, specs, stock_quantity) VALUES
('HyperCore Gaming Motherboard', 'hypercore-gaming-motherboard', 2, 249.99, 299.99, 4.8, 124, 'https://placehold.co/600x600.png', 'Experience unparalleled performance with the HyperCore Gaming Motherboard. Featuring the latest chipset, robust power delivery, and extensive connectivity options, it''s the perfect foundation for any high-end gaming rig.', '{"Chipset": "XYZ-990", "Memory Slots": "4x DDR5", "Form Factor": "ATX"}', 25),

('AeroStream 32GB DDR5 RAM', 'aerostream-32gb-ddr5-ram', 3, 129.99, NULL, 4.9, 210, 'https://placehold.co/600x600.png', 'Boost your system''s speed and responsiveness with AeroStream DDR5 RAM. With a blazing fast 6000MHz frequency, this 32GB kit handles multitasking and demanding applications with ease.', '{"Capacity": "32GB (2x16GB)", "Speed": "6000MHz", "Type": "DDR5"}', 30),

('SonicWave Wireless Headset', 'sonicwave-wireless-headset', 4, 89.99, 119.99, 4.6, 88, 'https://placehold.co/600x600.png', 'Immerse yourself in crystal-clear audio with the SonicWave Wireless Headset. Enjoy lag-free wireless connectivity, a noise-cancelling microphone, and all-day comfort for long gaming sessions.', '{"Connectivity": "2.4GHz Wireless", "Driver Size": "50mm", "Battery Life": "20 Hours"}', 15),

('MechanoGlow RGB Keyboard', 'mechanoglow-rgb-keyboard', 5, 119.99, NULL, 4.7, 150, 'https://placehold.co/600x600.png', 'Elevate your typing and gaming experience with the MechanoGlow RGB Keyboard. Featuring tactile mechanical switches and per-key RGB lighting, it offers both performance and style.', '{"Switch Type": "Tactile Mechanical", "Backlight": "RGB", "Layout": "Full-size"}', 20),

('PrecisionPro Gaming Mouse', 'precisionpro-gaming-mouse', 6, 59.99, NULL, 4.8, 180, 'https://placehold.co/600x600.png', 'Gain a competitive edge with the PrecisionPro Gaming Mouse. Its high-precision optical sensor, lightweight design, and programmable buttons ensure every movement is accurate and swift.', '{"DPI": "16,000", "Buttons": "6 Programmable", "Weight": "85g"}', 40),

('ChromaView 27" 4K Monitor', 'chromaview-27-4k-monitor', 7, 499.99, NULL, 4.9, 95, 'https://placehold.co/600x600.png', 'See every detail in stunning clarity with the ChromaView 4K Monitor. This 27-inch display boasts a vibrant IPS panel, incredible color accuracy, and a sleek, modern design.', '{"Resolution": "3840x2160 (4K)", "Panel Type": "IPS", "Refresh Rate": "60Hz"}', 12),

('BassBlast 2.1 Speaker System', 'bassblast-21-speaker-system', 8, 79.99, 99.99, 4.5, 65, 'https://placehold.co/600x600.png', 'Feel the action with the BassBlast 2.1 Speaker System. The powerful subwoofer and crisp satellite speakers deliver rich, room-filling sound for movies, music, and games.', '{"Configuration": "2.1 Channel", "Total Power": "60W RMS", "Connectivity": "Bluetooth, 3.5mm Aux"}', 18),

('Titan X Pro Motherboard', 'titan-x-pro-motherboard', 2, 349.99, NULL, 4.9, 78, 'https://placehold.co/600x600.png', 'The Titan X Pro is the ultimate motherboard for enthusiasts. With advanced overclocking features, PCIe 5.0 support, and a robust thermal design, it''s built to push your system to its limits.', '{"Chipset": "XYZ-1090 Extreme", "Memory Slots": "4x DDR5", "Form Factor": "E-ATX"}', 8),

('Vengeance RGB Pro 32GB DDR4', 'vengeance-rgb-pro-32gb-ddr4', 3, 145.99, NULL, 4.8, 320, 'https://placehold.co/600x600.png', 'High performance RAM with stunning RGB lighting to complement your system''s look. Optimized for the latest Intel and AMD motherboards.', '{"Capacity": "32GB (2x16GB)", "Speed": "3600MHz", "Type": "DDR4"}', 22),

('Apex Pro TKL Mechanical Keyboard', 'apex-pro-tkl-mechanical-keyboard', 5, 179.99, 199.99, 4.9, 215, 'https://placehold.co/600x600.png', 'The world''s fastest and most advanced keyboard. Adjustable mechanical switches for customizable per-key sensitivity. Compact tenkeyless design.', '{"Switch Type": "OmniPoint Adjustable", "Backlight": "RGB", "Layout": "Tenkeyless"}', 14),

('Viper Ultimate Wireless Mouse', 'viper-ultimate-wireless-mouse', 6, 129.99, NULL, 4.8, 240, 'https://placehold.co/600x600.png', 'Ambidextrous gaming mouse with HyperSpeed Wireless technology for a connection as fast as wired. Extremely lightweight for quick, controlled swipes.', '{"DPI": "20,000", "Buttons": "8 Programmable", "Weight": "74g"}', 35),

('Odyssey G7 32" QHD Monitor', 'odyssey-g7-32-qhd-monitor', 7, 699.99, NULL, 4.7, 180, 'https://placehold.co/600x600.png', 'Unmatched immersion with the 1000R curved screen that matches the contours of the human eye. QLED technology, HDR600, and a 240Hz refresh rate for a superior gaming experience.', '{"Resolution": "2560x1440 (QHD)", "Panel Type": "VA (QLED)", "Refresh Rate": "240Hz"}', 6),

('QuantumCore i9 Processor', 'quantumcore-i9-processor', 1, 589.99, NULL, 4.9, 350, 'https://placehold.co/600x600.png', 'Unleash extreme performance for elite gaming and content creation. With high clock speeds and a revolutionary core architecture, the QuantumCore i9 redefines what''s possible.', '{"Cores": "16 (8P + 8E)", "Threads": "24", "Max Clock Speed": "5.8 GHz"}', 10),

('Ryzen Zenith 7 Processor', 'ryzen-zenith-7-processor', 1, 449.00, NULL, 4.8, 410, 'https://placehold.co/600x600.png', 'The ultimate processor for gamers and creators. Featuring advanced 3D V-Cache technology for a massive gaming performance boost.', '{"Cores": "8", "Threads": "16", "Max Clock Speed": "5.0 GHz"}', 16),

('QuantumCore i5 Processor', 'quantumcore-i5-processor', 1, 299.99, 319.99, 4.7, 520, 'https://placehold.co/600x600.png', 'Experience a new level of performance for mainstream gaming and productivity. Blazing-fast clock speeds and an innovative architecture for smooth gameplay and multitasking.', '{"Cores": "14 (6P + 8E)", "Threads": "20", "Max Clock Speed": "5.1 GHz"}', 28);

-- Insert sample orders for admin user
INSERT INTO orders (order_number, user_id, status, total_amount, payment_method, shipping_full_name, shipping_address, shipping_city, shipping_country, shipping_zip, shipping_phone, created_at) VALUES
('ORDER-72845', 1, 'Delivered', 264.99, 'card', 'Admin', '123 Tech Street', 'Silicon Valley, CA', 'United States', '94000', '+1 (234) 567-890', '2023-10-26 10:30:00'),
('ORDER-95321', 1, 'Shipped', 144.99, 'paypal', 'Admin', '456 Code Avenue', 'Hanoi', 'Vietnam', '100000', '+84 123 456 789', '2023-11-15 14:20:00'),
('ORDER-10587', 1, 'Processing', 194.98, 'cod', 'Admin', '789 Byte Boulevard', 'Ho Chi Minh City', 'Vietnam', '700000', '+84 987 654 321', '2024-01-02 09:15:00'),
('ORDER-33465', 1, 'Cancelled', 134.99, 'card', 'Admin', '101 Data Drive', 'San Francisco, CA', 'United States', '94103', '+1 (555) 123-4567', '2023-09-10 16:45:00');

-- Insert sample order items
INSERT INTO order_items (order_id, product_id, product_name, product_price, quantity, subtotal) VALUES
(1, 1, 'HyperCore Gaming Motherboard', 249.99, 1, 249.99),
(2, 2, 'AeroStream 32GB DDR5 RAM', 129.99, 1, 129.99),
(3, 3, 'SonicWave Wireless Headset', 89.99, 2, 179.98),
(4, 4, 'MechanoGlow RGB Keyboard', 119.99, 1, 119.99);