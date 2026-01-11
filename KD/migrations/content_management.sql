-- FAQ Table
CREATE TABLE IF NOT EXISTS faqs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question TEXT NOT NULL,
    answer TEXT NOT NULL,
    category VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Company Contact Table
CREATE TABLE IF NOT EXISTS company_contact (
    id INT AUTO_INCREMENT PRIMARY KEY,
    address TEXT,
    phone VARCHAR(50),
    email VARCHAR(100),
    operating_hours TEXT,
    map_embed_code TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default contact info if not exists
INSERT INTO company_contact (address, phone, email, operating_hours) 
SELECT 'Jalan Contoh No. 123', '+62 812 3456 7890', 'info@kingdesain.com', 'Senin - Jumat: 09:00 - 17:00'
WHERE NOT EXISTS (SELECT * FROM company_contact);

-- Static Pages (Terms, Refund Policy, etc.)
CREATE TABLE IF NOT EXISTS static_pages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    page_key VARCHAR(50) UNIQUE NOT NULL, -- 'terms', 'refund_policy'
    title VARCHAR(100) NOT NULL,
    content LONGTEXT,
    is_published TINYINT(1) DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default pages
INSERT INTO static_pages (page_key, title, content) VALUES 
('terms', 'Syarat & Ketentuan', '<p>Isi syarat dan ketentuan...</p>'),
('refund_policy', 'Kebijakan Refund', '<p>Isi kebijakan refund...</p>')
ON DUPLICATE KEY UPDATE page_key=page_key;

-- Page Versions (History)
CREATE TABLE IF NOT EXISTS page_versions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    page_id INT NOT NULL,
    content LONGTEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (page_id) REFERENCES static_pages(id) ON DELETE CASCADE
);

-- Payment Licenses
CREATE TABLE IF NOT EXISTS payment_licenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    provider_name VARCHAR(100) NOT NULL,
    license_number VARCHAR(255) NOT NULL,
    valid_until DATE,
    status ENUM('active', 'expired', 'suspended') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Refund Settings
CREATE TABLE IF NOT EXISTS refund_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    refund_period_days INT DEFAULT 30,
    conditions TEXT,
    email_template TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO refund_settings (refund_period_days, conditions, email_template)
SELECT 30, 'Produk cacat atau tidak sesuai.', 'Halo {name}, permintaan refund Anda untuk pesanan #{order_id} telah kami terima.'
WHERE NOT EXISTS (SELECT * FROM refund_settings);

-- Admin Logs
CREATE TABLE IF NOT EXISTS admin_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    details TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
