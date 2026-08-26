-- Migration: Add promotion codes and redemption tracking tables
-- Date: 2026-08-26
-- Mirrors scripts/security/install_promotion_codes.php (idempotent).
-- Required by src/Subscription/Promotion.php and Schema::promotionTablesReady().

CREATE TABLE IF NOT EXISTS promotion_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(64) NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT DEFAULT NULL,
    plan_id INT DEFAULT NULL,
    discount_type ENUM('percent', 'fixed') NOT NULL DEFAULT 'percent',
    discount_value DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    max_total_uses INT DEFAULT NULL,
    max_uses_per_email INT DEFAULT NULL,
    starts_at DATETIME DEFAULT NULL,
    ends_at DATETIME DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_promotion_code (code),
    KEY idx_promotion_plan (plan_id),
    KEY idx_promotion_active_window (is_active, starts_at, ends_at),
    CONSTRAINT fk_promotion_codes_plan
        FOREIGN KEY (plan_id) REFERENCES subscription_plans (id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS promotion_code_redemptions (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    promotion_code_id INT NOT NULL,
    pending_registration_id INT DEFAULT NULL,
    user_id INT DEFAULT NULL,
    payment_transaction_id INT DEFAULT NULL,
    email VARCHAR(255) NOT NULL,
    plan_id INT DEFAULT NULL,
    code_snapshot VARCHAR(64) NOT NULL,
    status ENUM('reserved', 'applied', 'released') NOT NULL DEFAULT 'reserved',
    original_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    discount_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    final_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    currency VARCHAR(3) NOT NULL DEFAULT 'SAR',
    reservation_expires_at DATETIME DEFAULT NULL,
    applied_at DATETIME DEFAULT NULL,
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_promo_redemption_code (promotion_code_id),
    KEY idx_promo_redemption_pending (pending_registration_id),
    KEY idx_promo_redemption_user (user_id),
    KEY idx_promo_redemption_email_status (email, status),
    KEY idx_promo_redemption_status_expiry (status, reservation_expires_at),
    UNIQUE KEY uniq_promo_payment_transaction (payment_transaction_id),
    CONSTRAINT fk_promo_redemptions_code
        FOREIGN KEY (promotion_code_id) REFERENCES promotion_codes (id)
        ON DELETE CASCADE,
    CONSTRAINT fk_promo_redemptions_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON DELETE SET NULL,
    CONSTRAINT fk_promo_redemptions_plan
        FOREIGN KEY (plan_id) REFERENCES subscription_plans (id)
        ON DELETE SET NULL,
    CONSTRAINT fk_promo_redemptions_payment
        FOREIGN KEY (payment_transaction_id) REFERENCES payment_transactions (id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
