-- ============================================
-- BookVerse - Online Bookstore Database
-- Task 4 - ApexPlanet Internship
-- ============================================

-- Create database
CREATE DATABASE IF NOT EXISTS bookstore_db;
USE bookstore_db;

-- ============================================
-- 1. Roles Table
-- ============================================
CREATE TABLE roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    role_name VARCHAR(50) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- 2. Users Table
-- ============================================
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role_id INT DEFAULT 2,
    profile_pic VARCHAR(255) DEFAULT 'default.png',
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id),
    INDEX idx_email (email),
    INDEX idx_role (role_id)
);

-- ============================================
-- 3. Categories Table
-- ============================================
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_name (name)
);

-- ============================================
-- 4. Books Table
-- ============================================
CREATE TABLE books (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    category_id INT,
    image VARCHAR(255) DEFAULT 'default-book.jpg',
    rating DECIMAL(3,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    INDEX idx_category (category_id),
    INDEX idx_price (price),
    INDEX idx_created (created_at),
    INDEX idx_title (title(50))
);

-- ============================================
-- 5. Cart Table
-- ============================================
CREATE TABLE cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart (user_id, book_id),
    INDEX idx_user (user_id),
    INDEX idx_book (book_id)
);

-- ============================================
-- 6. Orders Table
-- ============================================
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT NOT NULL,
    payment_method VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    INDEX idx_user (user_id),
    INDEX idx_status (status),
    INDEX idx_created (created_at),
    INDEX idx_order_number (order_number)
);

-- ============================================
-- 7. Order Items Table
-- ============================================
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    book_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id),
    INDEX idx_order (order_id),
    INDEX idx_book (book_id)
);

-- ============================================
-- 8. Insert Default Data
-- ============================================

-- Insert Roles
INSERT INTO roles (role_name) VALUES ('admin'), ('user');

-- Insert Admin User (password: Admin@123)
INSERT INTO users (first_name, last_name, email, password, role_id) 
VALUES ('Admin', 'BookVerse', 'admin@bookstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);

-- Insert Sample Categories
INSERT INTO categories (name, description) VALUES
('Fiction', 'Fictional books including novels, short stories, and literary works'),
('Non-Fiction', 'Educational, informational, and factual books'),
('Science', 'Science and technology books covering various scientific fields'),
('History', 'Historical books, biographies, and historical accounts'),
('Children', 'Books for children and young readers of all ages'),
('Romance', 'Romantic fiction and love stories'),
('Thriller', 'Thriller, mystery, and suspense novels'),
('Fantasy', 'Fantasy and magical fiction');

-- Insert Sample Books
INSERT INTO books (title, author, description, price, stock, category_id, rating) VALUES
('The Great Gatsby', 'F. Scott Fitzgerald', 'A story of the mysteriously wealthy Jay Gatsby and his love for the beautiful Daisy Buchanan, exploring themes of decadence, idealism, social upheaval, and excess.', 12.99, 50, 1, 4.5),
('To Kill a Mockingbird', 'Harper Lee', 'The unforgettable novel of a childhood in a sleepy Southern town and the crisis of conscience that rocked it, exploring racial injustice in the Deep South.', 14.99, 30, 1, 4.8),
('1984', 'George Orwell', 'A dystopian novel set in a totalitarian society ruled by Big Brother, exploring themes of surveillance, truth manipulation, and totalitarianism.', 13.99, 45, 1, 4.7),
('Sapiens', 'Yuval Noah Harari', 'A brief history of humankind, from the Stone Age to the 21st century, exploring how humans came to dominate the world.', 18.99, 25, 2, 4.6),
('The Art of Programming', 'John Smith', 'A comprehensive guide to programming for beginners and intermediate developers, covering fundamental concepts and best practices.', 29.99, 15, 3, 4.3),
('The Subtle Art of Not Giving a F*ck', 'Mark Manson', 'A counterintuitive approach to living a good life, challenging conventional self-help advice with a refreshingly honest take.', 16.99, 40, 2, 4.2),
('Pride and Prejudice', 'Jane Austen', 'A timeless romantic novel about the clash between Elizabeth Bennet and the wealthy Mr. Darcy, exploring love, class, and society.', 11.99, 35, 1, 4.9),
('The Hobbit', 'J.R.R. Tolkien', 'The classic fantasy novel about Bilbo Baggins, a hobbit who embarks on an unexpected adventure with a group of dwarves.', 15.99, 28, 8, 4.8),
('Harry Potter and the Philosopher\'s Stone', 'J.K. Rowling', 'The first book in the Harry Potter series, introducing the young wizard and his adventures at Hogwarts School of Witchcraft and Wizardry.', 19.99, 60, 8, 4.9),
('The Da Vinci Code', 'Dan Brown', 'A thriller that follows symbologist Robert Langdon as he unravels a mystery involving Leonardo da Vinci, the Catholic Church, and secret societies.', 14.99, 22, 7, 4.1),
('Atomic Habits', 'James Clear', 'An easy and proven way to build good habits and break bad ones, using scientific research and practical strategies.', 22.99, 38, 2, 4.8),
('The Alchemist', 'Paulo Coelho', 'A philosophical novel about a young shepherd named Santiago who travels from Spain to Egypt in search of treasure, discovering the meaning of life along the way.', 13.99, 42, 1, 4.6),
('Dune', 'Frank Herbert', 'A science fiction novel set in a distant future, exploring themes of politics, religion, ecology, and power on the desert planet Arrakis.', 17.99, 20, 3, 4.7),
('The Catcher in the Rye', 'J.D. Salinger', 'A classic novel about teenage angst and alienation, following Holden Caulfield through a few days in New York City.', 12.99, 33, 1, 4.3),
('Think and Grow Rich', 'Napoleon Hill', 'A motivational personal development and self-help book that distills the principles of success and wealth creation.', 15.99, 18, 2, 4.4),
('The Lord of the Rings', 'J.R.R. Tolkien', 'The epic fantasy trilogy following the quest to destroy the One Ring and defeat the dark lord Sauron.', 29.99, 15, 8, 4.9),
('A Brief History of Time', 'Stephen Hawking', 'A popular-science book that explores the nature of time, the universe, and the fundamental laws of physics.', 21.99, 12, 3, 4.7),
('The Psychology of Money', 'Morgan Housel', 'Timeless lessons on wealth, greed, and happiness, exploring the psychological factors that influence financial decisions.', 19.99, 25, 2, 4.6);

-- ============================================
-- 9. Views for Analytics
-- ============================================

-- View: Monthly order statistics
CREATE VIEW monthly_order_stats AS
SELECT 
    DATE_FORMAT(created_at, '%Y-%m') as month,
    COUNT(*) as total_orders,
    SUM(total_amount) as total_revenue,
    SUM(CASE WHEN status = 'delivered' THEN total_amount ELSE 0 END) as delivered_revenue
FROM orders
GROUP BY DATE_FORMAT(created_at, '%Y-%m')
ORDER BY month DESC;

-- View: Top selling books
CREATE VIEW top_selling_books AS
SELECT 
    b.id,
    b.title,
    b.author,
    SUM(oi.quantity) as total_sold,
    SUM(oi.quantity * oi.price) as total_revenue
FROM order_items oi
JOIN books b ON oi.book_id = b.id
GROUP BY oi.book_id
ORDER BY total_sold DESC
LIMIT 10;

-- ============================================
-- 10. Stored Procedures
-- ============================================

-- Procedure: Get user order history
DELIMITER //
CREATE PROCEDURE GetUserOrders(IN user_id INT)
BEGIN
    SELECT * FROM orders WHERE user_id = user_id ORDER BY created_at DESC;
END//
DELIMITER ;

-- Procedure: Get low stock books
DELIMITER //
CREATE PROCEDURE GetLowStockBooks(IN threshold INT)
BEGIN
    SELECT * FROM books WHERE stock < threshold ORDER BY stock ASC;
END//
DELIMITER ;

-- ============================================
-- 11. Triggers
-- ============================================

-- Trigger: Auto-generate order number
DELIMITER //
CREATE TRIGGER generate_order_number
BEFORE INSERT ON orders
FOR EACH ROW
BEGIN
    SET NEW.order_number = CONCAT('ORD-', DATE_FORMAT(NOW(), '%Y%m%d'), '-', 
        LPAD(FLOOR(RAND() * 10000), 4, '0'));
END//
DELIMITER ;

-- Trigger: Update book stock after order
DELIMITER //
CREATE TRIGGER update_book_stock
AFTER INSERT ON order_items
FOR EACH ROW
BEGIN
    UPDATE books SET stock = stock - NEW.quantity WHERE id = NEW.book_id;
END//
DELIMITER ;

-- ============================================
-- 12. Indexes for Performance
-- ============================================

-- Additional indexes for better query performance
CREATE INDEX idx_orders_user_status ON orders(user_id, status);
CREATE INDEX idx_order_items_order_book ON order_items(order_id, book_id);
CREATE INDEX idx_books_category_stock ON books(category_id, stock);

-- ============================================
-- 13. Sample Queries (For Reference)
-- ============================================

-- Get daily order count
-- SELECT DATE(created_at) as date, COUNT(*) as orders FROM orders GROUP BY DATE(created_at);

-- Get revenue by category
-- SELECT c.name, SUM(oi.quantity * oi.price) as revenue 
-- FROM order_items oi 
-- JOIN books b ON oi.book_id = b.id 
-- JOIN categories c ON b.category_id = c.id 
-- GROUP BY c.id 
-- ORDER BY revenue DESC;

-- Get active users (users with orders in last 30 days)
-- SELECT DISTINCT u.id, u.first_name, u.last_name, u.email 
-- FROM users u 
-- JOIN orders o ON u.id = o.user_id 
-- WHERE o.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY);

-- ============================================
-- 14. Clear Data (For Testing)
-- ============================================

-- To reset the database:
-- TRUNCATE TABLE order_items;
-- TRUNCATE TABLE orders;
-- TRUNCATE TABLE cart;
-- TRUNCATE TABLE books;
-- TRUNCATE TABLE categories;
-- TRUNCATE TABLE users;
-- TRUNCATE TABLE roles;

-- ============================================
-- End of Database Setup
-- ============================================

SELECT '✅ BookVerse Database Setup Complete!' as 'Status';
SELECT '👑 Admin Login: admin@bookstore.com / Admin@123' as 'Login Info';