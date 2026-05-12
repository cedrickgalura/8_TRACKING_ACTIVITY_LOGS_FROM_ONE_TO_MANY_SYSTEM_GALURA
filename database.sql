CREATE DATABASE tourism_db;
USE tourism_db;

-- USERS TABLE
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- CUSTOMERS
CREATE TABLE customers (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    gender VARCHAR(20),
    age INT,
    religion VARCHAR(50),
    email VARCHAR(100)
);

-- DESTINATIONS
CREATE TABLE destinations (
    destination_id INT AUTO_INCREMENT PRIMARY KEY,
    location VARCHAR(100)
);

-- PACKAGES
CREATE TABLE packages (
    package_id INT AUTO_INCREMENT PRIMARY KEY,
    destination_id INT,
    package_name VARCHAR(100),
    price DECIMAL(10,2),
    FOREIGN KEY (destination_id)
    REFERENCES destinations(destination_id)
);

-- BOOKINGS
CREATE TABLE bookings (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    package_id INT,
    booking_date DATE,
    FOREIGN KEY (customer_id)
    REFERENCES customers(customer_id)
    ON DELETE CASCADE,
    
    FOREIGN KEY (package_id)
    REFERENCES packages(package_id)
);

-- PAYMENTS
CREATE TABLE payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT,
    amount DECIMAL(10,2),
    payment_date DATE,
    FOREIGN KEY (booking_id)
    REFERENCES bookings(booking_id)
    ON DELETE CASCADE
);

-- ACTIVITY LOGS
CREATE TABLE activity_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    action TEXT,
    log_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- SAMPLE DESTINATIONS
INSERT INTO destinations(location)
VALUES
('Palawan'),
('Baguio'),
('Boracay'),
('Tagaytay');

-- SAMPLE PACKAGES
INSERT INTO packages(destination_id, package_name, price)
VALUES
(1, 'Palawan Premium Tour', 15000),
(2, 'Baguio Family Tour', 8000),
(3, 'Boracay Summer Escape', 12000),
(4, 'Tagaytay Day Tour', 5000);