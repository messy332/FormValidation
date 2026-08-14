-- Database Migration: Create privilege_audit table
-- 
-- This table records all changes to admin privileges for compliance and audit purposes.
-- Tracks who changed what privileges, when, and includes IP address for security.

CREATE TABLE IF NOT EXISTS `privilege_audit` (
    `id` INT AUTO_INCREMENT PRIMARY KEY COMMENT 'Unique audit log ID',
    `admin_id` VARCHAR(10) NOT NULL COMMENT 'Admin whose privileges were changed',
    `changed_by` VARCHAR(10) NOT NULL COMMENT 'Super admin who made the change',
    `action` ENUM('grant', 'revoke') NOT NULL COMMENT 'Whether privilege was granted or revoked',
    `privilege` VARCHAR(50) NOT NULL COMMENT 'Name of the privilege changed (e.g., can_manage_users)',
    `before_value` TINYINT(1) COMMENT 'Previous privilege value (0 or 1)',
    `after_value` TINYINT(1) COMMENT 'New privilege value (0 or 1)',
    `reason` TEXT COMMENT 'Reason for privilege change',
    `ip_address` VARCHAR(45) COMMENT 'IP address of the admin making the change',
    `changed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'When the change was made',
    
    -- Foreign keys for data integrity
    CONSTRAINT `fk_privilege_audit_admin_id` 
        FOREIGN KEY (`admin_id`) REFERENCES `signup`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_privilege_audit_changed_by` 
        FOREIGN KEY (`changed_by`) REFERENCES `signup`(`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    
    -- Indexes for fast querying
    INDEX `idx_admin_id` (`admin_id`),
    INDEX `idx_changed_by` (`changed_by`),
    INDEX `idx_changed_at` (`changed_at`),
    INDEX `idx_admin_time` (`admin_id`, `changed_at`),
    INDEX `idx_action` (`action`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci 
COMMENT='Audit trail for all privilege changes, for compliance and security investigation';

-- Optional: Create a view for easier audit reporting
CREATE OR REPLACE VIEW `privilege_audit_summary` AS
SELECT 
    pa.`changed_at`,
    s1.`username` as `admin_username`,
    s2.`username` as `changed_by_username`,
    pa.`privilege`,
    pa.`action`,
    pa.`before_value`,
    pa.`after_value`,
    pa.`reason`,
    pa.`ip_address`
FROM `privilege_audit` pa
LEFT JOIN `signup` s1 ON pa.`admin_id` = s1.`id`
LEFT JOIN `signup` s2 ON pa.`changed_by` = s2.`id`
ORDER BY pa.`changed_at` DESC;
