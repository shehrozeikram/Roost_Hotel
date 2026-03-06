-- Migration: Add expense tracking tables and categories
SET NAMES utf8mb4;
SET foreign_key_checks = 0;

-- Expense Categories Table
CREATE TABLE IF NOT EXISTS expense_categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  description VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Expenses Table
CREATE TABLE IF NOT EXISTS expenses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  description VARCHAR(255) NULL,
  expense_date DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES expense_categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default expense categories
INSERT INTO expense_categories (name, description) VALUES
  ('Staff Salaries', 'Monthly salaries and wages for all staff members'),
  ('Electricity Bills', 'Monthly electricity and power consumption costs'),
  ('Miscellaneous Bills', 'Other utility bills (water, gas, internet, phone, etc.)'),
  ('Maintenance & Repair', 'Equipment maintenance, repairs, and facility upkeep costs'),
  ('Marketing & Advertising', 'Promotional expenses and advertising costs'),
  ('Supplies & Consumables', 'Office supplies, cleaning materials, and other consumables'),
  ('Insurance', 'Business insurance premiums'),
  ('Rent & Lease', 'Property rent or lease payments'),
  ('Professional Services', 'Legal, accounting, consulting fees'),
  ('Other Expenses', 'Any other operational expenses')
ON DUPLICATE KEY UPDATE name = VALUES(name), description = VALUES(description);

SET foreign_key_checks = 1;
