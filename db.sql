-- SQL schema for Cafe Management demo
CREATE DATABASE IF NOT EXISTS cafe_db;
USE cafe_db;

-- users: id, username, password (plain text for demo), role
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','kasir1','kasir2') NOT NULL
);

-- menu: id, name, price, description
CREATE TABLE IF NOT EXISTS menu (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  description TEXT
);

-- transaksi: id, created_at, total, paid_amount, change_amount, status, cashier_id
CREATE TABLE IF NOT EXISTS transaksi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  total DECIMAL(10,2) NOT NULL DEFAULT 0,
  paid_amount DECIMAL(10,2) DEFAULT 0,
  change_amount DECIMAL(10,2) DEFAULT 0,
  status ENUM('open','paid') DEFAULT 'open',
  cashier VARCHAR(50)
);

-- order_items: items per transaksi
CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  transaksi_id INT NOT NULL,
  menu_id INT NOT NULL,
  qty INT NOT NULL DEFAULT 1,
  price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (transaksi_id) REFERENCES transaksi(id) ON DELETE CASCADE,
  FOREIGN KEY (menu_id) REFERENCES menu(id) ON DELETE CASCADE
);

-- demo users
INSERT IGNORE INTO users (username,password,role) VALUES
('admin','admin123','admin'),
('kasir1','kasir123','kasir1'),
('kasir2','kasir123','kasir2');

-- demo menu
INSERT IGNORE INTO menu (name,price,description) VALUES
('Espresso',15000,'Strong coffee'),
('Cappuccino',20000,'Milk and foam'),
('Cheesecake',25000,'Slice of cheesecake');
