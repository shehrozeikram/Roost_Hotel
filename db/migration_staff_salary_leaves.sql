-- Migration: Enhanced Staff Salary & Leave Management
SET NAMES utf8mb4;
SET foreign_key_checks = 0;

-- Leave Types Table
CREATE TABLE IF NOT EXISTS leave_types (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE,
  is_paid TINYINT(1) DEFAULT 1,
  max_days_per_year INT DEFAULT 0 COMMENT '0 = unlimited',
  description VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default leave types
INSERT INTO leave_types (name, is_paid, max_days_per_year, description) VALUES
  ('Casual Leave', 1, 12, 'Paid casual leave for personal reasons'),
  ('Sick Leave', 1, 10, 'Paid medical leave'),
  ('Annual Leave', 1, 15, 'Paid annual/vacation leave'),
  ('Emergency Leave', 1, 5, 'Paid emergency leave'),
  ('Unpaid Leave', 0, 0, 'Unpaid leave for extended absence'),
  ('Maternity Leave', 1, 90, 'Paid maternity leave'),
  ('Paternity Leave', 1, 7, 'Paid paternity leave'),
  ('Bereavement Leave', 1, 5, 'Paid leave for family death')
ON DUPLICATE KEY UPDATE name = VALUES(name), is_paid = VALUES(is_paid), max_days_per_year = VALUES(max_days_per_year);

-- Update leave_requests table to include leave_type
-- Note: These will fail gracefully if columns already exist
ALTER TABLE leave_requests 
  ADD COLUMN leave_type_id INT NULL,
  ADD COLUMN days_count INT NULL COMMENT 'Calculated days';

-- Add foreign key (will fail if already exists, that's okay)
ALTER TABLE leave_requests 
  ADD FOREIGN KEY (leave_type_id) REFERENCES leave_types(id) ON DELETE SET NULL;

-- Calculate days_count for existing records
UPDATE leave_requests 
SET days_count = DATEDIFF(end_date, start_date) + 1 
WHERE days_count IS NULL;

-- Staff Leave Balance Table (tracks annual leave balances)
CREATE TABLE IF NOT EXISTS staff_leave_balance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  staff_id INT NOT NULL,
  leave_type_id INT NOT NULL,
  year YEAR NOT NULL,
  allocated_days INT DEFAULT 0,
  used_days INT DEFAULT 0,
  balance_days INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_staff_leave_year (staff_id, leave_type_id, year),
  FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE,
  FOREIGN KEY (leave_type_id) REFERENCES leave_types(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Salary Payments Table
CREATE TABLE IF NOT EXISTS salary_payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  staff_id INT NOT NULL,
  payment_month DATE NOT NULL COMMENT 'First day of the month',
  base_salary DECIMAL(12,2) NOT NULL,
  days_worked INT DEFAULT 0,
  days_in_month INT DEFAULT 0,
  pro_rated_amount DECIMAL(12,2) NOT NULL COMMENT 'Salary based on days worked',
  deductions DECIMAL(12,2) DEFAULT 0,
  bonuses DECIMAL(12,2) DEFAULT 0,
  net_amount DECIMAL(12,2) NOT NULL,
  payment_date DATE NULL,
  payment_method VARCHAR(50) NULL COMMENT 'cash, bank_transfer, cheque',
  expense_id INT NULL COMMENT 'Link to expenses table for P&L',
  note VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE,
  FOREIGN KEY (expense_id) REFERENCES expenses(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Indexes will be created by the migration runner after tables are created
-- CREATE INDEX idx_salary_payment_month ON salary_payments(payment_month);
-- CREATE INDEX idx_leave_balance_year ON staff_leave_balance(year);

SET foreign_key_checks = 1;
