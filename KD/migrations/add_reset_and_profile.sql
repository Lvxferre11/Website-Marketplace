-- Create password_resets table
CREATE TABLE IF NOT EXISTS password_resets (
    email VARCHAR(255) NOT NULL,
    token VARCHAR(6) NOT NULL, -- 6 digit code
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Add profile fields to users table
ALTER TABLE users ADD COLUMN phone VARCHAR(20) NULL;
ALTER TABLE users ADD COLUMN avatar VARCHAR(255) NULL;
