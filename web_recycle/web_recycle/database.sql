-- สร้างฐานข้อมูล
CREATE DATABASE IF NOT EXISTS web_recycle CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE web_recycle;

CREATE TABLE IF NOT EXISTS users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','admin') DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pickup_requests (
  request_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  item_type VARCHAR(150),
  image_path VARCHAR(255),
  latitude DOUBLE,
  longitude DOUBLE,
  message TEXT,
  status ENUM('pending','accepted','cancelled') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS prices (
  price_id INT AUTO_INCREMENT PRIMARY KEY,
  item_type VARCHAR(150) NOT NULL UNIQUE,
  price_per_kg DECIMAL(10,2) NOT NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
