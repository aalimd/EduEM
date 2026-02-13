-- Drop dangerous triggers
DROP TRIGGER IF EXISTS enforce_user_deactivation_on_payment_update;
DROP TRIGGER IF EXISTS enforce_user_deactivation_on_payment_insert;

-- Note: DELIMITER statements are intended for mysql CLI-compatible runners.
DELIMITER //
CREATE TRIGGER enforce_user_deactivation_on_payment_insert
AFTER INSERT ON payment_transactions
FOR EACH ROW
BEGIN
    IF NEW.status = 'pending' THEN
        UPDATE users
        SET subscription_status = 'pending'
        WHERE id = NEW.user_id;
    END IF;
END//
DELIMITER ;
