-- Migration: 02_schema_standardization.sql
-- Description: Standardizes schema and fixes ENUMs to support new logic.
-- 1. Update user_subscriptions status ENUM to include 'pending'
-- This is critical because the new safety trigger sets status to 'pending'
ALTER TABLE user_subscriptions
MODIFY COLUMN status ENUM('pending', 'active', 'expired', 'cancelled') NOT NULL DEFAULT 'pending';
-- 2. Ensure payment_methods has correct provider column structure (Verify existing)
-- Check if provider column exists (It does, this is just to ensure type is correct)
ALTER TABLE payment_methods
MODIFY COLUMN provider VARCHAR(50) NOT NULL;
-- 3. Ensure payment_transactions status ENUM is comprehensive
ALTER TABLE payment_transactions
MODIFY COLUMN status ENUM(
        'pending',
        'processing',
        'completed',
        'failed',
        'cancelled',
        'refunded',
        'rejected',
        'chargeback'
    ) NOT NULL DEFAULT 'pending';
-- 4. Ensure subscription_plans has currency column
ALTER TABLE subscription_plans
MODIFY COLUMN currency VARCHAR(3) NOT NULL DEFAULT 'USD';