-- Create sleep_patterns table for tracking user sleep data
CREATE TABLE IF NOT EXISTS sleep_patterns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    sleep_hours DECIMAL(4,2) NOT NULL,
    sleep_date DATE NOT NULL,
    sleep_quality ENUM('excellent', 'good', 'fair', 'poor') DEFAULT 'good',
    sleep_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_date (user_id, sleep_date),
    INDEX idx_user_id (user_id),
    INDEX idx_sleep_date (sleep_date),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
