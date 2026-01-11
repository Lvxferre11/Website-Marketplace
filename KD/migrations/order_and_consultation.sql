-- Update Orders Table for Payment Details
ALTER TABLE orders 
ADD COLUMN payment_method VARCHAR(50) DEFAULT 'bank_transfer',
ADD COLUMN transaction_id VARCHAR(100) NULL,
ADD COLUMN payment_status ENUM('unpaid', 'paid', 'failed') DEFAULT 'unpaid',
ADD COLUMN download_token VARCHAR(255) NULL;

-- Create Consultations Table
CREATE TABLE IF NOT EXISTS consultations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL, -- Can be null for guests
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
