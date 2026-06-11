-- Add Google OAuth support to users table
-- This script adds google_id column to the users table

-- Add google_id column to users table
ALTER TABLE users ADD COLUMN google_id VARCHAR(255) NULL UNIQUE AFTER email;

-- Add index for better performance
CREATE INDEX idx_users_google_id ON users(google_id);

-- Update existing users to have NULL google_id (optional)
-- UPDATE users SET google_id = NULL WHERE google_id IS NULL;
