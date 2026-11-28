-- Database Schema for Sandy Flora
CREATE DATABASE IF NOT EXISTS sandy_flora;
USE sandy_flora;

-- 1. User Table
CREATE TABLE IF NOT EXISTS User (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone_number VARCHAR(20),
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Category Table
CREATE TABLE IF NOT EXISTS Category (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    description TEXT
);

-- 3. Flower Table
CREATE TABLE IF NOT EXISTS Flower (
    flower_id INT AUTO_INCREMENT PRIMARY KEY,
    flower_name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    category_id INT,
    image VARCHAR(255) DEFAULT 'default.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES Category(category_id) ON DELETE SET NULL
);

-- 4. Cart Table
CREATE TABLE IF NOT EXISTS Cart (
    cart_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNIQUE,
    FOREIGN KEY (user_id) REFERENCES User(user_id) ON DELETE CASCADE
);

-- 5. Cart_item Table
CREATE TABLE IF NOT EXISTS Cart_item (
    cart_item_id INT AUTO_INCREMENT PRIMARY KEY,
    cart_id INT,
    flower_id INT,
    quantity INT NOT NULL DEFAULT 1,
    added_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cart_id) REFERENCES Cart(cart_id) ON DELETE CASCADE,
    FOREIGN KEY (flower_id) REFERENCES Flower(flower_id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_flower (cart_id, flower_id)
);

-- 6. Wishlist Table
CREATE TABLE IF NOT EXISTS Wishlist (
    wishlist_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNIQUE,
    FOREIGN KEY (user_id) REFERENCES User(user_id) ON DELETE CASCADE
);

-- 7. Wishlist_item Table
CREATE TABLE IF NOT EXISTS Wishlist_item (
    wishlist_item_id INT AUTO_INCREMENT PRIMARY KEY,
    wishlist_id INT,
    flower_id INT,
    added_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (wishlist_id) REFERENCES Wishlist(wishlist_id) ON DELETE CASCADE,
    FOREIGN KEY (flower_id) REFERENCES Flower(flower_id) ON DELETE CASCADE,
    UNIQUE KEY unique_wishlist_flower (wishlist_id, flower_id)
);

-- 8. Orders Table
CREATE TABLE IF NOT EXISTS Orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('Pending', 'Confirmed', 'Delivered', 'Cancelled') DEFAULT 'Pending',
    shipping_address TEXT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES User(user_id) ON DELETE CASCADE
);

-- 9. Order_item Table
CREATE TABLE IF NOT EXISTS Order_item (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    flower_id INT,
    quantity INT NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES Orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (flower_id) REFERENCES Flower(flower_id) ON DELETE SET NULL
);

-- 10. Message Table
CREATE TABLE IF NOT EXISTS Message (
    message_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    order_id INT DEFAULT NULL,
    subject VARCHAR(200) NOT NULL,
    message_body TEXT NOT NULL,
    send_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Unread', 'Read', 'Replied') DEFAULT 'Unread',
    FOREIGN KEY (user_id) REFERENCES User(user_id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES Orders(order_id) ON DELETE SET NULL
);

-- 11. Reply Table
CREATE TABLE IF NOT EXISTS Reply (
    reply_id INT AUTO_INCREMENT PRIMARY KEY,
    message_id INT,
    admin_id INT,
    reply_body TEXT NOT NULL,
    send_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (message_id) REFERENCES Message(message_id) ON DELETE CASCADE,
    FOREIGN KEY (admin_id) REFERENCES User(user_id) ON DELETE CASCADE
);

-- Insert Default Admin User
-- Password is 'admin123' (hashed using BCRYPT)
INSERT INTO User (name, email, password, phone_number, role) VALUES 
('Admin Account', 'admin@sandyflora.lk', '$2y$10$83AQUuD.hP0m5oHq0FkS2O8FvwA3N0I/39j9qN7X1o2j9t4qT8gRi', '0771234567', 'admin');

-- Sample Categories
INSERT INTO Category (category_name, description) VALUES
('Red Roses' , 'Classic red roses symbolizing love and passion.');
('Pink Roses' , 'Soft pink representing gratitude, admiraration, and joy. ');
('Yellow Roses' , 'Bright yellow roses symbolizing friendship andcheerfulness.Great for cheering someone up or celebrating friendship day.');
('White Roses' , 'Pure White roses for innocence, peace, and new starts. Commonly used for weddings and sympathy arrangement. ');
('Orange Roses' , 'Vibrant orange rose expressing enthusiasm and excitement. Perfect for congratulations and festive occations.');
('Bi-Color Rose', 'Unique roses with two-tone petals liken red-white and pink-yellow. Stand out gifts for special moment.');

-- Sample Flowers
INSERT INTO Flower (flower_name, description, price, quantity, category_id, image) VALUES
('Red Beauty', 'Deep crimson rose with 60cm stem. Strong fragrence. Perfect for Valentine''s day.', 190.00, 3500, 1, 'Red beauty.jpeg'),
('Yellow Star', 'Bright golden yellow rose. Symbol of friendship and happiness.', 175.00, 3000, 3, 'Ylowstar.jpg'),
('Black Baccara', 'Near black velvet rose. Rare and elegant. Best for formal events.', 220.00, 3750, 1, 'Black baccara.jpg'),
('Pink Lady', 'Soft pastel pink rose with sweet scent. Ideal for birthdays and thank you gifts.', 170.00, 1350, 2, 'pinklady.jpeg'),
('Geraldine', 'Light pink rose with large bloom. Long vase life.', 175.00, 2000, 2, 'geraldine.jpeg'),
('Sunrise Yellow', 'Lemon yellow rose with subtle fragrance. Great for cheerful bouquets.', 170.00, 1800, 3, 'sunrise.jpg'),
('White Angel', 'Pure white rose with strong fragrance. Popular for weddings.', 190.00, 4800, 4, 'White angle.jpg'),
('White Avalanche', 'Creamy white rose with high petal count. Long lasting.', 185.00, 2900, 4, 'White avelenches.jpeg'),
('Orange Crush', 'Vibrant orange rose with citrusy scent. Perfect for congratulations.', 2500.00, 90, 5, 'OrangeCrush.jpg'),
('Copper Queen', 'Bronze-orange rose with unique color tone.', 190.00, 2500, 5, 'Orange copperquin.webp'),
('Cherry Brandy', 'Red and yellow bi-color rose. Eye-catching and unique.', 200.00, 3800, 6, 'cherrybrandy.jpeg'),
('Pink Intuition', 'Pink and white striped rose. Artistic and romantic.', 210.00, 3000, 6, 'Rosa Pink Intuition.jpg');