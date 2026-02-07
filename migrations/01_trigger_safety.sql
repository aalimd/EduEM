-- Drop dangerous triggers
DROP TRIGGER IF EXISTS enforce_user_deactivation_on_payment_update;
DROP TRIGGER IF EXISTS enforce_user_deactivation_on_payment_insert;
-- Note: The trigger creation below uses DELIMITER which requires
-- running via mysql CLI or a tool that supports DELIMITER.
-- If running via phpMyAdmin or other tools, run the statements separately.
DELIMITER // CREATE TRIGGER enforce_user_deactivation_on_payment_insert
AFTER
INSERT ON payment_transactions FOR EACH ROW BEGIN IF NEW.status = 'pending' THEN
UPDATE users
SET subscription_status = 'pending'
WHERE id = NEW.user_id;
END IF;
END // DELIMITER;