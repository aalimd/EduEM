-- Schema fixes required by auth remember-me + slide resume features
-- Safe to re-run (IF NOT EXISTS / ignore duplicate column errors manually if needed)

CREATE TABLE IF NOT EXISTS persistent_tokens (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NOT NULL,
  token_hash CHAR(64) NOT NULL,
  expires_at DATETIME NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uniq_token_hash (token_hash),
  KEY idx_persistent_tokens_user (user_id),
  KEY idx_persistent_tokens_expires (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Used by ProgressService::saveCurrentSlide / getCurrentSlide
-- Run once; if column exists MySQL will error — ignore.
ALTER TABLE enrollments ADD COLUMN current_slide INT UNSIGNED NULL DEFAULT 1;
