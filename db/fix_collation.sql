ALTER TABLE folio_payments MODIFY COLUMN method ENUM('cash','card','transfer','other','credit') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'cash';
