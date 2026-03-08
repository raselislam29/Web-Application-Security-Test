-- Seed Data for Security Testing Database
USE security_test_db;

-- Insert Users
-- Note: Vulnerable version stores plain text passwords (insecure)
-- Secure version uses password_hash() - these are bcrypt hashes of 'password123'
INSERT INTO users (username, password, email, first_name, last_name, role) VALUES
('admin', 'admin123', 'admin@example.com', 'Admin', 'User', 'admin'),
('john_doe', 'password123', 'john@example.com', 'John', 'Doe', 'user'),
('jane_smith', 'pass456', 'jane@example.com', 'Jane', 'Smith', 'user'),
('bob_wilson', 'bob2023', 'bob@example.com', 'Bob', 'Wilson', 'user'),
('alice_jones', 'alice789', 'alice@example.com', 'Alice', 'Jones', 'user');

-- Insert Products
INSERT INTO products (name, description, price, category, stock) VALUES
('Laptop Pro 15', 'High-performance laptop with 16GB RAM and 512GB SSD', 1299.99, 'Electronics', 25),
('Wireless Mouse', 'Ergonomic wireless mouse with 6 buttons', 29.99, 'Electronics', 150),
('USB-C Hub', 'Multi-port USB-C hub with HDMI and Ethernet', 49.99, 'Accessories', 80),
('Mechanical Keyboard', 'RGB mechanical keyboard with Cherry MX switches', 149.99, 'Electronics', 45),
('Laptop Stand', 'Adjustable aluminum laptop stand', 39.99, 'Accessories', 100),
('Webcam HD', '1080p webcam with built-in microphone', 79.99, 'Electronics', 60),
('External SSD 1TB', 'Portable solid state drive with USB 3.2', 129.99, 'Storage', 70),
('Phone Case', 'Protective case for smartphones', 19.99, 'Accessories', 200),
('Screen Protector', 'Tempered glass screen protector', 12.99, 'Accessories', 180),
('Headphones', 'Noise-canceling over-ear headphones', 199.99, 'Electronics', 35);

-- Insert Comments (Some with XSS payloads for testing)
INSERT INTO comments (user_id, product_id, comment, rating) VALUES
(2, 1, 'Great laptop! Fast delivery and excellent performance.', 5),
(3, 1, 'Worth every penny. Highly recommend!', 5),
(4, 2, 'Comfortable mouse, works perfectly.', 4),
(5, 3, 'Very useful hub, all ports work great.', 5),
(2, 4, 'Love the RGB lighting and the key feel!', 5),
(3, 5, 'Sturdy and well-built stand.', 4),
(4, 6, 'Clear video quality, good microphone.', 4),
(5, 7, 'Fast transfer speeds, compact design.', 5),
(2, 8, 'Perfect fit for my phone.', 4),
(3, 9, 'Easy to apply, no bubbles.', 5);

-- Insert User Profiles
INSERT INTO user_profiles (user_id, bio, website, location) VALUES
(1, 'System Administrator', 'https://admin.example.com', 'New York, NY'),
(2, 'Tech enthusiast and developer', 'https://johndoe.dev', 'San Francisco, CA'),
(3, 'Software engineer passionate about security', 'https://janesmith.io', 'Austin, TX'),
(4, 'Product reviewer and blogger', 'https://bobreviews.com', 'Seattle, WA'),
(5, 'Digital marketing specialist', 'https://alicejones.com', 'Boston, MA');

-- Sample login attempts
INSERT INTO login_attempts (username, ip_address, success) VALUES
('admin', '127.0.0.1', TRUE),
('john_doe', '127.0.0.1', TRUE),
('hacker', '192.168.1.100', FALSE),
('admin', '192.168.1.101', FALSE);
