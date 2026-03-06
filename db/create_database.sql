-- Create hotel database
-- Run this with: mysql -u root -proot -P 8889 -h 127.0.0.1 < db/create_database.sql
-- Or: mysql -u hamza -pSardarHamzaKiInventoryManagementSystem -P 8889 -h 127.0.0.1 < db/create_database.sql

CREATE DATABASE IF NOT EXISTS `hotel` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `hotel`;

-- Verify creation
SHOW DATABASES LIKE 'hotel';
