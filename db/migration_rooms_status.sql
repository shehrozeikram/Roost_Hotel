-- Add 'dirty' and 'occupied' to rooms.status ENUM
ALTER TABLE rooms MODIFY COLUMN status ENUM('available', 'occupied', 'dirty', 'maintenance') NOT NULL DEFAULT 'available';
