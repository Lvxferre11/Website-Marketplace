-- Update Products Table
ALTER TABLE products 
ADD COLUMN download_count INT DEFAULT 0,
ADD COLUMN is_free TINYINT(1) DEFAULT 0;

-- Update Reviews Table
ALTER TABLE reviews 
ADD COLUMN status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;

-- Create Design Drafts Table
CREATE TABLE IF NOT EXISTS design_drafts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL, -- Can be null for guests if we use session/cookie, but better to require login for saving. For now nullable for flexibility.
    product_id INT NOT NULL,
    canvas_json LONGTEXT, -- To store Fabric.js JSON or similar
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);
