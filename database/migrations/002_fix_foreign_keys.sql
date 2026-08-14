-- Database Migration: Fix Foreign Key Constraints
-- 
-- This migration fixes data integrity issues in the database:
-- 1. Changes activity_logs.user_id from INT to VARCHAR(10) to match signup.id
-- 2. Adds proper foreign key constraints
-- 3. Ensures referential integrity with ON DELETE CASCADE

-- Step 1: Add temporary column with correct type
ALTER TABLE `activity_logs` ADD COLUMN `user_id_new` VARCHAR(10) AFTER `id`;

-- Step 2: Copy data from old column to new column
UPDATE `activity_logs` SET `user_id_new` = CAST(`user_id` AS CHAR(10)) WHERE `user_id` IS NOT NULL;

-- Step 3: Drop old incorrect column
ALTER TABLE `activity_logs` DROP COLUMN `user_id`;

-- Step 4: Rename new column to original name
ALTER TABLE `activity_logs` CHANGE COLUMN `user_id_new` `user_id` VARCHAR(10) NOT NULL;

-- Step 5: Add foreign key constraint for activity_logs
ALTER TABLE `activity_logs` ADD CONSTRAINT `fk_activity_logs_user_id`
    FOREIGN KEY (`user_id`) REFERENCES `signup`(`id`) 
    ON DELETE CASCADE ON UPDATE CASCADE;

-- Step 6: Add indexes for performance
ALTER TABLE `activity_logs` ADD INDEX `idx_user_id` (`user_id`);
ALTER TABLE `activity_logs` ADD INDEX `idx_created_at` (`created_at`);

-- Fix other foreign key constraints that are missing
ALTER TABLE `payments` ADD CONSTRAINT `fk_payments_user_id`
    FOREIGN KEY (`user_id`) REFERENCES `signup`(`id`) 
    ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `weight_logs` ADD CONSTRAINT `fk_weight_logs_user_id`
    FOREIGN KEY (`user_id`) REFERENCES `signup`(`id`) 
    ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `class_enrollments` ADD CONSTRAINT `fk_class_enrollments_user_id`
    FOREIGN KEY (`user_id`) REFERENCES `signup`(`id`) 
    ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `class_enrollments` ADD CONSTRAINT `fk_class_enrollments_class_id`
    FOREIGN KEY (`class_id`) REFERENCES `gym_classes`(`id`) 
    ON DELETE CASCADE ON UPDATE CASCADE;

-- Fix admin_privileges foreign key if missing
ALTER TABLE `admin_privileges` ADD CONSTRAINT `fk_admin_privileges_admin_id`
    FOREIGN KEY (`admin_id`) REFERENCES `signup`(`id`) 
    ON DELETE CASCADE ON UPDATE CASCADE;

-- Add index to admin_privileges for faster lookups
ALTER TABLE `admin_privileges` ADD INDEX `idx_admin_id` (`admin_id`);

-- Verify foreign keys were created successfully
SELECT CONSTRAINT_NAME, TABLE_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME 
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
WHERE TABLE_NAME IN ('activity_logs', 'payments', 'weight_logs', 'class_enrollments', 'admin_privileges')
  AND REFERENCED_TABLE_NAME IS NOT NULL;
