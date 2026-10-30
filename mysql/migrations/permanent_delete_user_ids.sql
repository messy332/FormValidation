-- Remove the legacy MAX()-based trigger. Account IDs are now assigned by
-- AccountId::reserveNextId() using the account_id_sequence and registry tables.
DROP TRIGGER IF EXISTS `before_signup_insert`;
