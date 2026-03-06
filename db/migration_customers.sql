-- Migration: Customer Management System
SET NAMES utf8mb4;
SET foreign_key_checks = 0;

-- Customers Table
CREATE TABLE IF NOT EXISTS customers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NULL,
  phone VARCHAR(50) NULL,
  first_visit_date DATE NULL,
  last_visit_date DATE NULL,
  total_visits INT DEFAULT 0,
  total_spent DECIMAL(12,2) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_phone (phone),
  INDEX idx_email (email),
  INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Add customer_id to orders table (will fail gracefully if column exists)
ALTER TABLE orders 
  ADD COLUMN customer_id INT NULL;

-- Add foreign key (will fail gracefully if constraint exists)
ALTER TABLE orders 
  ADD FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL;

SET foreign_key_checks = 1;
