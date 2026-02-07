SHOW CREATE TABLE payment_methods;
SHOW CREATE TABLE payment_transactions;
SHOW TRIGGERS LIKE 'payment_transactions%';
SHOW TRIGGERS LIKE 'user_subscriptions%';
SHOW COLUMNS
FROM payment_transactions LIKE 'description';
SHOW COLUMNS
FROM payment_methods LIKE 'provider';
SHOW COLUMNS
FROM payment_methods LIKE 'gateway';