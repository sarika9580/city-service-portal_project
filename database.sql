-- City Service Finder Portal - MySQL schema & seed
CREATE DATABASE IF NOT EXISTS city_services CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE city_services;

-- Users table (includes admin flag)
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  is_admin TINYINT(1) DEFAULT 0
);

-- Categories
CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_name VARCHAR(120) NOT NULL
);

-- Services
CREATE TABLE IF NOT EXISTS services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  category_id INT NOT NULL,
  city VARCHAR(120) NOT NULL,
  address VARCHAR(255) NOT NULL,
  contact VARCHAR(50) NOT NULL,
  timings VARCHAR(120) NULL,
  description TEXT NULL,
  CONSTRAINT fk_cat FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Seed categories
INSERT INTO categories (category_name) VALUES
('Hospital'),('Restaurant'),('Plumber'),('Electrician'),('Taxi'),('School'),('Shopping'),('Bank');

-- Create an admin user (email: admin@city.com, pass: admin123)
-- Password hash for 'admin123'
INSERT INTO users (name,email,password,is_admin) VALUES
('Admin','admin@city.com','$2y$10$3EwV3O1rG5eVJvYzI8qgCu8y2o7jXn2vL7cN1i3w3wQwq5s3m3iO2',1)
ON DUPLICATE KEY UPDATE email=email;

-- Sample services (Basti)
INSERT INTO services (name,category_id,city,address,contact,timings,description) VALUES
('City Hospital',1,'Basti','XYZ Road, Basti','9876543210','24x7','Emergency and OPD available'),
('Sharma Plumbing',3,'Basti','Near Main Market','9800000011','9AM - 7PM','All plumbing repair'),
('Electric Fix Hub',4,'Basti','Civil Lines','9800000022','10AM - 8PM','Home wiring & repair'),
('Rapid Taxi',5,'Basti','Stand No. 1','9800000033','24x7','Local & outstation'),
('Tasty Treat Restaurant',2,'Basti','Mall Road','9800000044','12PM - 11PM','Veg & Non-veg');
