-- Migration: 03_schema_enhancements.sql
-- Description: Adds plan_id to payment_transactions and unique index on transaction_id.
-- 1. Add plan_id column (nullable, after subscription_id)
-- Using IF NOT EXISTS logic via procedure or just ignoring error if exists isn't easy in raw SQL script without procedure.
-- But since we checked schema, we know it doesn't exist.
ALTER TABLE payment_transactions
ADD COLUMN plan_id INT(11) DEFAULT NULL
AFTER subscription_id;
-- 2. Backfill plan_id from user_subscriptions
UPDATE payment_transactions pt
    JOIN user_subscriptions us ON pt.subscription_id = us.id
SET pt.plan_id = us.plan_id
WHERE pt.subscription_id IS NOT NULL;
-- 3. Add Foreign Key
ALTER TABLE payment_transactions
ADD CONSTRAINT fk_payment_transactions_plan FOREIGN KEY (plan_id) REFERENCES subscription_plans(id) ON DELETE
SET NULL;
-- 4. Add Unique Index on transaction_id
-- Ensure no duplicates exist first? We checked 'Invalid Status' but not duplicates.
-- If duplicates exist, this will fail. We should ignore or handle? 
-- Since it's a dev environment/local, failing is fine to alert us.
CREATE UNIQUE INDEX idx_transaction_id ON payment_transactions(transaction_id);