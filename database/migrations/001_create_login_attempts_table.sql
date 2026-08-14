-- Database Migration: Create login_attempts table for rate limiting
-- 
-- This table tracks login attempts per IP address to prevent brute-force attacks.
-- Old records are cleaned up automatically.

-- Check if table doesn't already exist before creating
CREATE TABLE IF NOT EXISTS `login_attempts` (
    `id` INT AUTO_INCREMENT PRIMARY KEY COMMENT 'Unique attempt ID',
    `ip_address` VARCHAR(45) NOT NULL COMMENT 'IPv4 or IPv6 address of login attempt',
    `username` VARCHAR(100) COMMENT 'Username being attempted (nullable for security)',
    `success` BOOLEAN DEFAULT 0 COMMENT '1 if login succeeded, 0 if failed',
    `user_agent` TEXT COMMENT 'Browser/client user agent string',
    `attempt_time` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'When the login attempt occurred',
    
    -- Indexes for fast querying
    INDEX `idx_ip_time` (`ip_address`, `attempt_time`) COMMENT 'For counting recent attempts from IP',
    INDEX `idx_username_time` (`username`, `attempt_time`) COMMENT 'For counting attempts per username',
    INDEX `idx_success` (`success`) COMMENT 'For filtering failed attempts'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci 
COMMENT='Tracks login attempts for rate limiting and security analysis';

-- Add retention policy: delete attempts older than 30 days
-- This can be run manually or as a scheduled maintenance task
-- DELETE FROM login_attempts WHERE attempt_time < DATE_SUB(NOW(), INTERVAL 30 DAY);
