-- Migration: Add start_date and end_date to subscription_plans
-- Date: 2026-02-11
ALTER TABLE `subscription_plans`
ADD COLUMN `start_date` DATE DEFAULT NULL
AFTER `max_courses`,
    ADD COLUMN `end_date` DATE DEFAULT NULL
AFTER `start_date`;