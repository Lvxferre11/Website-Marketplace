ALTER TABLE products ADD COLUMN published_at DATETIME DEFAULT CURRENT_TIMESTAMP;
ALTER TABLE products MODIFY COLUMN status ENUM('pending', 'approved', 'rejected', 'scheduled') DEFAULT 'pending';
