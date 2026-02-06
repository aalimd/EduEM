DROP TRIGGER IF EXISTS enforce_paid_subscription_insert;
DROP TRIGGER IF EXISTS enforce_paid_subscription_update;
DROP TRIGGER IF EXISTS enforce_user_deactivation_on_payment_insert;
DROP TRIGGER IF EXISTS enforce_user_deactivation_on_payment_update;
DELIMITER //
CREATE TRIGGER enforce_paid_subscription_insert
BEFORE INSERT ON user_subscriptions
FOR EACH ROW
BEGIN
  DECLARE plan_price DECIMAL(10,2);
  SELECT price INTO plan_price FROM subscription_plans WHERE id = NEW.plan_id LIMIT 1;
  IF NEW.status = 'active' AND plan_price > 0 AND NEW.payment_status NOT IN ('paid','completed') THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Paid subscription requires paid payment_status';
  END IF;
END//
CREATE TRIGGER enforce_paid_subscription_update
BEFORE UPDATE ON user_subscriptions
FOR EACH ROW
BEGIN
  DECLARE plan_price DECIMAL(10,2);
  SELECT price INTO plan_price FROM subscription_plans WHERE id = NEW.plan_id LIMIT 1;
  IF NEW.status = 'active' AND plan_price > 0 AND NEW.payment_status NOT IN ('paid','completed') THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Paid subscription requires paid payment_status';
  END IF;
END//
CREATE TRIGGER enforce_user_deactivation_on_payment_insert
AFTER INSERT ON payment_transactions
FOR EACH ROW
BEGIN
  IF NEW.user_id IS NOT NULL AND NEW.user_id > 0 AND NEW.status IN ('failed','rejected','refunded','chargeback') THEN
    UPDATE users SET is_active = 0, admin_approved = 0, subscription_status = 'pending' WHERE id = NEW.user_id;
  END IF;
END//
CREATE TRIGGER enforce_user_deactivation_on_payment_update
AFTER UPDATE ON payment_transactions
FOR EACH ROW
BEGIN
  IF NEW.user_id IS NOT NULL AND NEW.user_id > 0 AND NEW.status IN ('failed','rejected','refunded','chargeback') AND OLD.status <> NEW.status THEN
    UPDATE users SET is_active = 0, admin_approved = 0, subscription_status = 'pending' WHERE id = NEW.user_id;
  END IF;
END//
DELIMITER ;
