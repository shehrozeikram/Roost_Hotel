-- Migration: Event Catering Options
SET NAMES utf8mb4;
SET foreign_key_checks = 0;

-- Add catering_option to events table
ALTER TABLE events 
  ADD COLUMN catering_option ENUM('not_included', 'included') DEFAULT 'not_included';

-- Create event_catering_menu_items table to store selected POS items for events
CREATE TABLE IF NOT EXISTS event_catering_menu_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  event_id INT NOT NULL,
  recipe_id INT NOT NULL,
  quantity_per_person DECIMAL(12,3) DEFAULT 0,
  total_quantity DECIMAL(12,3) DEFAULT 0,
  notes VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
  FOREIGN KEY (recipe_id) REFERENCES recipes(id) ON DELETE CASCADE,
  UNIQUE KEY uq_event_recipe (event_id, recipe_id),
  INDEX idx_event_id (event_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET foreign_key_checks = 1;
