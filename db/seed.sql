-- Minimal seed data for phases 0-2
USE `hotel`;

-- Roles
INSERT INTO roles (name) VALUES
  ('admin'),
  ('manager'),
  ('staff')
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Admin user (password: password)
INSERT INTO users (role_id, name, email, password_hash)
SELECT r.id, 'Admin User', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9En.0pu/l6QbB1i1YU8x5.'
FROM roles r WHERE r.name = 'admin'
ON DUPLICATE KEY UPDATE name = VALUES(name), password_hash = VALUES(password_hash), role_id = VALUES(role_id);

-- Units
INSERT INTO units (name, symbol) VALUES
  ('kilogram', 'kg'),
  ('gram', 'g'),
  ('liter', 'l'),
  ('milliliter', 'ml'),
  ('piece', 'pc')
ON DUPLICATE KEY UPDATE name = VALUES(name), symbol = VALUES(symbol);

-- Unit conversions (example: 1 kg = 1000 g)
INSERT INTO unit_conversions (from_unit_id, to_unit_id, factor)
SELECT u1.id, u2.id, 1000 FROM units u1, units u2 WHERE u1.symbol = 'kg' AND u2.symbol = 'g'
ON DUPLICATE KEY UPDATE factor = VALUES(factor);

INSERT INTO unit_conversions (from_unit_id, to_unit_id, factor)
SELECT u1.id, u2.id, 1000 FROM units u1, units u2 WHERE u1.symbol = 'l' AND u2.symbol = 'ml'
ON DUPLICATE KEY UPDATE factor = VALUES(factor);

-- Stock locations
INSERT INTO stock_locations (name) VALUES ('Main Store'), ('Kitchen')
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Items
INSERT INTO items (name, sku, unit_id, category, min_qty)
SELECT 'Chicken Breast', 'CHK-001', u.id, 'Protein', 5 FROM units u WHERE u.symbol = 'kg'
ON DUPLICATE KEY UPDATE name = VALUES(name), sku = VALUES(sku), unit_id = VALUES(unit_id), category = VALUES(category), min_qty = VALUES(min_qty);

INSERT INTO items (name, sku, unit_id, category, min_qty)
SELECT 'Rice', 'RICE-001', u.id, 'Grains', 10 FROM units u WHERE u.symbol = 'kg'
ON DUPLICATE KEY UPDATE name = VALUES(name), sku = VALUES(sku), unit_id = VALUES(unit_id), category = VALUES(category), min_qty = VALUES(min_qty);

-- Recipes
INSERT INTO recipes (name, yield_qty, yield_unit_id, wastage_pct)
SELECT 'Grilled Chicken Plate', 1, u.id, 2.5 FROM units u WHERE u.symbol = 'pc'
ON DUPLICATE KEY UPDATE name = VALUES(name), yield_qty = VALUES(yield_qty), yield_unit_id = VALUES(yield_unit_id), wastage_pct = VALUES(wastage_pct);

-- Recipe items
INSERT INTO recipe_items (recipe_id, item_id, quantity, unit_id)
SELECT r.id, i.id, 0.250, u.id
FROM recipes r, items i, units u
WHERE r.name = 'Grilled Chicken Plate' AND i.name = 'Chicken Breast' AND u.symbol = 'kg'
ON DUPLICATE KEY UPDATE quantity = VALUES(quantity), unit_id = VALUES(unit_id);

INSERT INTO recipe_items (recipe_id, item_id, quantity, unit_id)
SELECT r.id, i.id, 0.150, u.id
FROM recipes r, items i, units u
WHERE r.name = 'Grilled Chicken Plate' AND i.name = 'Rice' AND u.symbol = 'kg'
ON DUPLICATE KEY UPDATE quantity = VALUES(quantity), unit_id = VALUES(unit_id);

-- Dining tables
INSERT INTO dining_tables (name, seats) VALUES ('T1', 4), ('T2', 4), ('T3', 6)
ON DUPLICATE KEY UPDATE seats = VALUES(seats);

-- Sample stock batches (to allow deductions)
INSERT INTO stock_batches (item_id, location_id, quantity, unit_cost, expires_at)
SELECT i.id, l.id, 20, 6.50, NULL
FROM items i, stock_locations l
WHERE i.name = 'Chicken Breast' AND l.name = 'Main Store'
ON DUPLICATE KEY UPDATE quantity = stock_batches.quantity;

INSERT INTO stock_batches (item_id, location_id, quantity, unit_cost, expires_at)
SELECT i.id, l.id, 50, 1.00, NULL
FROM items i, stock_locations l
WHERE i.name = 'Rice' AND l.name = 'Main Store'
ON DUPLICATE KEY UPDATE quantity = stock_batches.quantity;
