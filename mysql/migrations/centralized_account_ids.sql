-- Centralized, permanent account ID allocation.
-- Run once on existing installations before enabling account creation.
DROP TRIGGER IF EXISTS `before_signup_insert`;

CREATE TABLE IF NOT EXISTS `account_id_sequence` (
  `id_year` smallint unsigned NOT NULL,
  `last_number` int unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `account_id_registry` (
  `id` varchar(10) NOT NULL,
  `id_year` smallint unsigned NOT NULL,
  `id_number` int unsigned NOT NULL,
  `assigned_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_account_id_year_number` (`id_year`, `id_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Seed every account ID still represented in account tables, retained
-- relationships, deletion requests, or activity history. Existing rows are
-- not updated or renumbered; duplicate legacy IDs collapse to one reservation.
INSERT IGNORE INTO `account_id_registry` (`id`, `id_year`, `id_number`)
SELECT assigned_ids.account_id,
       CAST(SUBSTRING(assigned_ids.account_id, 1, 4) AS UNSIGNED),
       CAST(SUBSTRING(assigned_ids.account_id, 6) AS UNSIGNED)
FROM (
  SELECT `id` AS account_id FROM `signup`
  UNION
  SELECT `id` FROM `pending_registrations`
  UNION
  SELECT `user_id` FROM `access_requests`
  UNION
  SELECT `role` FROM `access_requests`
  UNION
  SELECT `admin_id` FROM `admin_privileges`
  UNION
  SELECT `user_id` FROM `class_enrollments`
  UNION
  SELECT `user_id` FROM `payments`
  UNION
  SELECT `user_id` FROM `promotion_requests`
  UNION
  SELECT `user_id` FROM `weight_logs`
  UNION
  SELECT REGEXP_SUBSTR(`action_description`, '[0-9]{4}-[0-9]{3,5}')
  FROM `activity_logs`
  WHERE `action_description` REGEXP '[0-9]{4}-[0-9]{3,5}'
) AS assigned_ids
WHERE assigned_ids.account_id REGEXP '^[0-9]{4}-[0-9]{3,5}$';

INSERT INTO `account_id_sequence` (`id_year`, `last_number`)
SELECT `id_year`, MAX(`id_number`)
FROM `account_id_registry`
GROUP BY `id_year`
ON DUPLICATE KEY UPDATE
  `last_number` = GREATEST(`last_number`, VALUES(`last_number`));
