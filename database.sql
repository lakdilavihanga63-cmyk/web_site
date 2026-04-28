-- GlobeTrek Adventures Database Design
-- CSE5009 Web Application Development Assignment

-- Create Database (Run this in phpMyAdmin or MySQL console)
CREATE DATABASE IF NOT EXISTS globetrek_db;
USE globetrek_db;

-- 1. Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'staff', 'admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tour Packages Table
CREATE TABLE IF NOT EXISTS packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    destination VARCHAR(100) NOT NULL,
    duration VARCHAR(50) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    description TEXT,
    image VARCHAR(255) DEFAULT 'default-package.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Bookings Table
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    package_id INT NOT NULL,
    booking_date DATE NOT NULL,
    travelers INT NOT NULL,
    notes TEXT,
    status ENUM('pending', 'confirmed', 'paid', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE
);

-- 4. Inquiries Table
CREATE TABLE IF NOT EXISTS inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL, -- NULL if guest
    name VARCHAR(100),         -- For guests
    email VARCHAR(100),        -- For guests
    message TEXT NOT NULL,
    reply TEXT,
    status ENUM('open', 'responded', 'closed') DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 5. Custom Travel Plans Table
CREATE TABLE IF NOT EXISTS custom_plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    destination VARCHAR(100) NOT NULL,
    budget DECIMAL(10, 2),
    travel_date DATE,
    requirements TEXT,
    status ENUM('pending', 'quoted', 'accepted', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 6. Accommodation Table
CREATE TABLE IF NOT EXISTS accommodation (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    type VARCHAR(100) NOT NULL,
    facilities TEXT,
    price_range VARCHAR(100),
    image VARCHAR(255) DEFAULT 'default-hotel.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 7. Transport Table
CREATE TABLE IF NOT EXISTS transport (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vehicle_name VARCHAR(150) NOT NULL,
    type VARCHAR(100) NOT NULL,
    capacity INT NOT NULL,
    price_per_day DECIMAL(10, 2) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 8. Payments Table
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50) DEFAULT 'Card',
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
);

-- 9. Guides Table
CREATE TABLE IF NOT EXISTS guides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    specialization VARCHAR(100) NOT NULL,
    experience VARCHAR(50) NOT NULL,
    languages VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(100) DEFAULT 'guide-placeholder.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==========================================
-- SAMPLE DATA FOR TESTING
-- ==========================================

-- Sample Users (Password is 'password123')
INSERT INTO users (name, email, password, role) VALUES 
('John Customer', 'customer@example.com', '$2y$10$8W3mJ3n4E/vR1mJ6mK1qUuV.l/vI3U5U7E7k7k7k7k7k7k7k7k7k', 'customer'),
('Jane Customer', 'jane@example.com', '$2y$10$8W3mJ3n4E/vR1mJ6mK1qUuV.l/vI3U5U7E7k7k7k7k7k7k7k7k7k', 'customer'),
('Sarah Staff', 'staff@example.com', '$2y$10$8W3mJ3n4E/vR1mJ6mK1qUuV.l/vI3U5U7E7k7k7k7k7k7k7k7k7k', 'staff'),
('Admin User', 'admin@example.com', '$2y$10$8W3mJ3n4E/vR1mJ6mK1qUuV.l/vI3U5U7E7k7k7k7k7k7k7k7k7k', 'admin');

-- Sample Packages
INSERT INTO packages (title, destination, duration, price, description, image) VALUES 
('Negombo Coastal Escape', 'Negombo', '2 Days, 1 Night', 150.00, 'Relax on the golden beaches of Negombo and enjoy a beautiful boat ride in the Dutch canal.', 'negombo.png'),
('Sigiriya Heritage Tour', 'Sigiriya', '3 Days, 2 Nights', 350.00, 'Climb the majestic Lion Rock and explore the ancient history of Sri Lanka.', 'sigiriya.png'),
('Whale Watching Mirissa', 'Mirissa', '4 Days, 3 Nights', 450.00, 'An unforgettable experience watching the blue whales and enjoying the vibrant nightlife of Mirissa.', 'mirissa.png'),
('Ella Scenic Highlands', 'Ella', '3 Days, 2 Nights', 280.00, 'Visit the Nine Arch Bridge and hike the Little Adams Peak for breathtaking views.', 'ella.png'),
('Kandy Cultural City', 'Kandy', '2 Days, 1 Night', 180.00, 'Visit the Temple of the Tooth Relic and walk through the beautiful Peradeniya Gardens.', 'kandy.png'),
('Galle Dutch Fort Tour', 'Galle', '1 Day Trip', 90.00, 'Walk along the historic Galle Fort and explore the colonial architecture and museums.', 'galle.png'),
('Yala Wildlife Safari', 'Yala', '3 Days, 2 Nights', 420.00, 'Experience the thrill of seeing leopards and elephants in their natural habitat.', 'yala.png');

-- Sample Accommodation
INSERT INTO accommodation (name, type, facilities, price_range, image) VALUES 
('Negombo Beach Resort', 'Resort', 'Pool, WiFi, AC, Breakfast, Private Beach', '$120 - $250', 'hotel1.png'),
('Sigiriya Boutique Villa', 'Villa', 'Pool, WiFi, AC, Nature Walk', '$150 - $300', 'hotel2.png'),
('Mirissa Bay Hotel', 'Hotel', 'Ocean View, WiFi, AC, Seafood Restaurant', '$100 - $200', 'hotel3.png'),
('Ella Gap View Guest', 'Guest House', 'Mountain View, WiFi, Hot Water', '$50 - $120', 'hotel4.png'),
('Kandy Lake Front', 'Hotel', 'Lake View, WiFi, AC, Gym', '$80 - $180', 'hotel5.png');

-- Sample Transport
INSERT INTO transport (vehicle_name, type, capacity, price_per_day, description) VALUES 
('Toyota Prius Sedan', 'Car', 4, 60.00, 'Comfortable sedan for small families or couples.'),
('Toyota KDH Van', 'Van', 10, 90.00, 'Luxury van for medium-sized tour groups.'),
('Mitsubishi Rosa', 'Bus', 24, 180.00, 'Large bus for big groups and events.'),
('Airport Pickup SUV', 'SUV', 4, 70.00, 'Spacious SUV for luggage-heavy airport transfers.');

-- Sample Guides
INSERT INTO guides (name, specialization, experience, languages, description, image) VALUES
('Chaminda Perera', 'Cultural & Heritage Expert', '15 Years', 'English, Sinhala, Italian', 'Expert for Sigiriya and the cultural triangle.', 'guide1.png'),
('Ashini Silva', 'Adventure & Wildlife Guide', '8 Years', 'English, Sinhala, French', 'Specializes in hiking and whale watching.', 'guide2.png'),
('Tharindu Bandara', 'Nature & Eco Expert', '10 Years', 'English, Sinhala, German', 'Botanist by training and expert in highlands.', 'guide3.png');

-- Sample Inquiries
INSERT INTO inquiries (user_id, name, email, message, status) VALUES 
(1, 'John Customer', 'customer@example.com', 'Do you offer custom group discounts for 10+ people?', 'open'),
(NULL, 'Guest User', 'guest@example.com', 'Is airport pickup included in the Sigiriya package?', 'open');

-- Sample Bookings
INSERT INTO bookings (user_id, package_id, booking_date, travelers, notes, status) VALUES 
(1, 2, '2026-05-20', 2, 'Vegetarian food preferred.', 'confirmed'),
(2, 3, '2026-06-15', 4, 'Pickup from Colombo airport.', 'pending');
