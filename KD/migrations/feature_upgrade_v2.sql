-- Update Products Table (Check if columns exist before adding - simplified approach for MySQL by ignoring errors or doing one by one manually if script fails, but here I'll just run what didn't fail or use a procedure. Since I know it failed on created_at in reviews, I'll skip that).

-- Retry Products
ALTER TABLE products ADD COLUMN download_count INT DEFAULT 0;
ALTER TABLE products ADD COLUMN is_free TINYINT(1) DEFAULT 0;

-- Update Reviews Table (created_at already exists apparently, so just status)
ALTER TABLE reviews ADD COLUMN status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending';

-- Create Design Drafts Table
CREATE TABLE IF NOT EXISTS design_drafts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL, 
    product_id INT NOT NULL,
    canvas_json LONGTEXT, 
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);
