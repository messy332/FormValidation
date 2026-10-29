DROP TRIGGER IF EXISTS `before_signup_insert`;

DELIMITER $$
CREATE TRIGGER `before_signup_insert` BEFORE INSERT ON `signup` FOR EACH ROW BEGIN
  DECLARE next_number INT;
  DECLARE year_part CHAR(4);
  SET year_part = YEAR(CURDATE());
  SELECT GREATEST(
    IFNULL((SELECT MAX(CAST(SUBSTRING(id, 6) AS UNSIGNED)) FROM signup
            WHERE SUBSTRING(id, 1, 4) = year_part), 0),
    IFNULL((SELECT MAX(CAST(SUBSTRING(id, 6) AS UNSIGNED)) FROM pending_registrations
            WHERE SUBSTRING(id, 1, 4) = year_part), 0),
    IFNULL((SELECT MAX(CAST(SUBSTRING(role, 6) AS UNSIGNED)) FROM access_requests
            WHERE requested_feature IN ('delete_user', 'deleted_user_id')
              AND SUBSTRING(role, 1, 4) = year_part), 0)
  ) + 1
  INTO next_number;
  SET NEW.id = CONCAT(year_part, '-', LPAD(next_number, 4, '0'));
END
$$
DELIMITER ;
