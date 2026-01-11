-- Update orders table status enum to include 'failed'
ALTER TABLE orders MODIFY COLUMN status ENUM('pending', 'paid', 'completed', 'cancelled', 'failed') DEFAULT 'pending';
