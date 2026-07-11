<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

require_once __DIR__ . '/../../config/db.php';

class DatabaseUpdateService
{
    private PDO $db;
    private string $sqlUpdateDir;

    public function __construct(?PDO $db = null)
    {
        $connection = $db ?: getDB();
        if (!$connection instanceof PDO) {
            throw new RuntimeException('Database connection failed.');
        }

        $this->db = $connection;
        $this->sqlUpdateDir = dirname(__DIR__, 2) . '/scripts/db_updates';
    }

    public function getOverview(): array
    {
        $packages = [
            $this->inspectCoreBootstrapPackage(),
            $this->inspectAnnouncementsPackage(),
            $this->inspectPromotionCodesPackage(),
            $this->inspectSqlUpdatesPackage(),
        ];

        $pendingCount = 0;
        foreach ($packages as $package) {
            if (($package['status'] ?? '') === 'pending') {
                $pendingCount++;
            }
        }

        return [
            'packages' => $packages,
            'pending_count' => $pendingCount,
            'installed_count' => count($packages) - $pendingCount,
            'all_ready' => $pendingCount === 0,
            'generated_at' => date('Y-m-d H:i:s'),
        ];
    }

    public function getPendingCount(): int
    {
        return (int) ($this->getOverview()['pending_count'] ?? 0);
    }

    public function applyPackage(string $packageId): array
    {
        switch ($packageId) {
            case 'core_bootstrap':
                return $this->applyCoreBootstrapPackage();

            case 'announcements':
                return $this->applyAnnouncementsPackage();

            case 'promotion_codes':
                return $this->applyPromotionCodesPackage();

            case 'sql_updates':
                return $this->applySqlUpdatesPackage();
        }

        return [
            'success' => false,
            'message' => 'Unknown database update package.',
            'details' => [],
        ];
    }

    public function applyAllPending(): array
    {
        $overview = $this->getOverview();
        $results = [];
        $allSuccessful = true;

        foreach ($overview['packages'] as $package) {
            if (($package['status'] ?? '') !== 'pending') {
                continue;
            }

            $result = $this->applyPackage((string) ($package['id'] ?? ''));
            $results[] = [
                'id' => $package['id'],
                'title' => $package['title'],
                'success' => (bool) ($result['success'] ?? false),
                'message' => $result['message'] ?? '',
            ];

            if (empty($result['success'])) {
                $allSuccessful = false;
            }
        }

        if (empty($results)) {
            return [
                'success' => true,
                'message' => 'Everything is already installed. No pending database updates were found.',
                'details' => [],
            ];
        }

        return [
            'success' => $allSuccessful,
            'message' => $allSuccessful
                ? 'All pending database updates were applied successfully.'
                : 'Some database updates could not be applied. Review the details below.',
            'details' => $results,
        ];
    }

    private function inspectCoreBootstrapPackage(): array
    {
        $missing = [];
        $requiredTables = [
            'user_activation_logs',
            'email_templates',
            'pending_registrations',
        ];

        foreach ($requiredTables as $table) {
            if (!$this->tableExists($table)) {
                $missing[] = 'Missing table `' . $table . '`';
            }
        }

        foreach (['email_verified', 'admin_approved', 'is_active'] as $column) {
            if (!$this->columnExists('users', $column)) {
                $missing[] = 'Missing column `users.' . $column . '`';
            }
        }

        if ($this->tableExists('course_subscription_permissions') && !$this->columnExists('course_subscription_permissions', 'access_type')) {
            $missing[] = 'Missing column `course_subscription_permissions.access_type`';
        }

        return [
            'id' => 'core_bootstrap',
            'title' => 'Core system bootstrap',
            'description' => 'Required system tables and compatibility columns used by registration, activation, templates, and access rules.',
            'status' => empty($missing) ? 'installed' : 'pending',
            'action_label' => empty($missing) ? 'Re-run bootstrap' : 'Install core tables',
            'missing_items' => $missing,
            'summary' => empty($missing)
                ? 'Core system tables and columns are already in place.'
                : count($missing) . ' required core schema item(s) are missing.',
        ];
    }

    private function inspectAnnouncementsPackage(): array
    {
        $missing = [];

        if (!$this->tableExists('site_announcements')) {
            $missing[] = 'Missing table `site_announcements`';
        } else {
            foreach (['slug', 'status', 'type', 'style', 'title_en', 'updated_by'] as $column) {
                if (!$this->columnExists('site_announcements', $column)) {
                    $missing[] = 'Missing column `site_announcements.' . $column . '`';
                }
            }
        }

        if (!$this->tableExists('site_announcement_placements')) {
            $missing[] = 'Missing table `site_announcement_placements`';
        } else {
            foreach (['announcement_id', 'placement_key', 'display_order'] as $column) {
                if (!$this->columnExists('site_announcement_placements', $column)) {
                    $missing[] = 'Missing column `site_announcement_placements.' . $column . '`';
                }
            }
        }

        return [
            'id' => 'announcements',
            'title' => 'Announcement Center storage',
            'description' => 'Tables for public landing/auth announcements and the admin announcement center.',
            'status' => empty($missing) ? 'installed' : 'pending',
            'action_label' => empty($missing) ? 'Re-run installer' : 'Install announcement tables',
            'missing_items' => $missing,
            'summary' => empty($missing)
                ? 'Announcement Center tables are ready.'
                : count($missing) . ' announcement table item(s) are missing.',
        ];
    }

    private function inspectPromotionCodesPackage(): array
    {
        $missing = [];

        if (!$this->tableExists('promotion_codes')) {
            $missing[] = 'Missing table `promotion_codes`';
        } else {
            foreach (['code', 'plan_id', 'discount_type', 'discount_value', 'is_active'] as $column) {
                if (!$this->columnExists('promotion_codes', $column)) {
                    $missing[] = 'Missing column `promotion_codes.' . $column . '`';
                }
            }
        }

        if (!$this->tableExists('promotion_code_redemptions')) {
            $missing[] = 'Missing table `promotion_code_redemptions`';
        } else {
            foreach (['promotion_code_id', 'email', 'status', 'payment_transaction_id'] as $column) {
                if (!$this->columnExists('promotion_code_redemptions', $column)) {
                    $missing[] = 'Missing column `promotion_code_redemptions.' . $column . '`';
                }
            }
        }

        return [
            'id' => 'promotion_codes',
            'title' => 'Promo code storage',
            'description' => 'Tables for discount codes, free codes, redemptions, and payment-linked promo tracking.',
            'status' => empty($missing) ? 'installed' : 'pending',
            'action_label' => empty($missing) ? 'Re-run installer' : 'Install promo code tables',
            'missing_items' => $missing,
            'summary' => empty($missing)
                ? 'Promotion code tables are ready.'
                : count($missing) . ' promo code table item(s) are missing.',
        ];
    }

    private function inspectSqlUpdatesPackage(): array
    {
        $available = $this->getAvailableSqlUpdates();
        $applied = $this->getAppliedSqlUpdates();
        $pending = array_values(array_diff($available, $applied));

        return [
            'id' => 'sql_updates',
            'title' => 'Queued SQL update files',
            'description' => 'Pending SQL patches from `scripts/db_updates` that have not been recorded as applied yet.',
            'status' => empty($pending) ? 'installed' : 'pending',
            'action_label' => empty($pending) ? 'Re-check update files' : 'Apply queued SQL updates',
            'missing_items' => [],
            'summary' => empty($available)
                ? 'No queued SQL update files were found.'
                : (empty($pending)
                    ? 'All queued SQL update files are already applied.'
                    : count($pending) . ' queued SQL update file(s) are waiting to be applied.'),
            'details' => [
                'available_files' => $available,
                'applied_files' => $applied,
                'pending_files' => $pending,
            ],
        ];
    }

    private function applyCoreBootstrapPackage(): array
    {
        $this->ensureBootstrapLoader();

        ob_start();
        $success = bootstrapTables();
        $output = trim((string) ob_get_clean());

        return [
            'success' => (bool) $success,
            'message' => $success
                ? 'Core bootstrap completed successfully.'
                : 'Core bootstrap failed. Review the captured output.',
            'details' => [
                'output' => $output,
            ],
        ];
    }

    private function applyAnnouncementsPackage(): array
    {
        try {
            $this->db->exec("
                CREATE TABLE IF NOT EXISTS site_announcements (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    slug VARCHAR(180) NOT NULL,
                    status ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'draft',
                    type ENUM('promo', 'new_course', 'new_feature', 'general', 'maintenance') NOT NULL DEFAULT 'general',
                    style ENUM('info', 'success', 'warning', 'highlight') NOT NULL DEFAULT 'info',
                    priority TINYINT UNSIGNED NOT NULL DEFAULT 50,
                    is_pinned TINYINT(1) NOT NULL DEFAULT 0,
                    dismiss_mode ENUM('none', 'session', 'browser') NOT NULL DEFAULT 'none',
                    dismiss_ttl_days SMALLINT UNSIGNED NOT NULL DEFAULT 30,
                    starts_at DATETIME DEFAULT NULL,
                    ends_at DATETIME DEFAULT NULL,
                    title_en VARCHAR(180) DEFAULT NULL,
                    title_ar VARCHAR(180) DEFAULT NULL,
                    body_en TEXT DEFAULT NULL,
                    body_ar TEXT DEFAULT NULL,
                    badge_en VARCHAR(60) DEFAULT NULL,
                    badge_ar VARCHAR(60) DEFAULT NULL,
                    cta_label_en VARCHAR(80) DEFAULT NULL,
                    cta_label_ar VARCHAR(80) DEFAULT NULL,
                    cta_url VARCHAR(500) DEFAULT NULL,
                    icon VARCHAR(50) NOT NULL DEFAULT 'bullhorn',
                    created_by INT DEFAULT NULL,
                    updated_by INT DEFAULT NULL,
                    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    UNIQUE KEY uniq_site_announcement_slug (slug),
                    KEY idx_site_announcements_status_window (status, starts_at, ends_at),
                    KEY idx_site_announcements_priority (is_pinned, priority, updated_at),
                    KEY idx_site_announcements_type (type),
                    CONSTRAINT fk_site_announcements_created_by
                        FOREIGN KEY (created_by) REFERENCES users (id)
                        ON DELETE SET NULL,
                    CONSTRAINT fk_site_announcements_updated_by
                        FOREIGN KEY (updated_by) REFERENCES users (id)
                        ON DELETE SET NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");

            $this->db->exec("
                CREATE TABLE IF NOT EXISTS site_announcement_placements (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    announcement_id INT NOT NULL,
                    placement_key ENUM('landing_banner', 'landing_cards', 'auth_banner') NOT NULL,
                    display_order INT NOT NULL DEFAULT 10,
                    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    UNIQUE KEY uniq_announcement_placement (announcement_id, placement_key),
                    KEY idx_site_announcement_placement_order (placement_key, display_order, announcement_id),
                    CONSTRAINT fk_site_announcement_placements_announcement
                        FOREIGN KEY (announcement_id) REFERENCES site_announcements (id)
                        ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");

            return [
                'success' => true,
                'message' => 'Announcement tables are ready.',
                'details' => [
                    'site_announcements' => (int) $this->scalar("SELECT COUNT(*) FROM site_announcements"),
                    'site_announcement_placements' => (int) $this->scalar("SELECT COUNT(*) FROM site_announcement_placements"),
                ],
            ];
        } catch (Throwable $e) {
            return [
                'success' => false,
                'message' => 'Announcement table installation failed.',
                'details' => [
                    'error' => $e->getMessage(),
                ],
            ];
        }
    }

    private function applyPromotionCodesPackage(): array
    {
        try {
            $this->db->exec("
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
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");

            $this->db->exec("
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
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");

            return [
                'success' => true,
                'message' => 'Promotion code tables are ready.',
                'details' => [
                    'promotion_codes' => (int) $this->scalar("SELECT COUNT(*) FROM promotion_codes"),
                    'promotion_code_redemptions' => (int) $this->scalar("SELECT COUNT(*) FROM promotion_code_redemptions"),
                ],
            ];
        } catch (Throwable $e) {
            return [
                'success' => false,
                'message' => 'Promotion code table installation failed.',
                'details' => [
                    'error' => $e->getMessage(),
                ],
            ];
        }
    }

    private function applySqlUpdatesPackage(): array
    {
        $pendingFiles = array_values(array_diff($this->getAvailableSqlUpdates(), $this->getAppliedSqlUpdates()));
        if (empty($pendingFiles)) {
            return [
                'success' => true,
                'message' => 'No pending SQL update files were found.',
                'details' => [],
            ];
        }

        try {
            $this->ensureDbUpdatesTable();
            $applied = [];

            foreach ($pendingFiles as $filename) {
                $filePath = $this->sqlUpdateDir . '/' . $filename;
                if (!is_file($filePath)) {
                    throw new RuntimeException('Missing SQL update file: ' . $filename);
                }

                $sql = (string) file_get_contents($filePath);
                if (trim($sql) === '') {
                    throw new RuntimeException('SQL update file is empty: ' . $filename);
                }

                $statements = array_filter(array_map('trim', explode(';', $sql)));
                foreach ($statements as $statement) {
                    if ($statement === '') {
                        continue;
                    }
                    $this->db->exec($statement);
                }

                $this->recordDbUpdate($filename, 'success', null);
                $applied[] = $filename;
            }

            return [
                'success' => true,
                'message' => 'Queued SQL updates were applied successfully.',
                'details' => [
                    'applied_files' => $applied,
                ],
            ];
        } catch (Throwable $e) {
            if (!empty($filename ?? null)) {
                $this->recordDbUpdate((string) $filename, 'failed', $e->getMessage());
            }

            return [
                'success' => false,
                'message' => 'Applying queued SQL updates failed.',
                'details' => [
                    'error' => $e->getMessage(),
                ],
            ];
        }
    }

    private function tableExists(string $table): bool
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM information_schema.tables
            WHERE table_schema = DATABASE()
              AND table_name = ?
        ");
        $stmt->execute([$table]);
        return (int) $stmt->fetchColumn() > 0;
    }

    private function columnExists(string $table, string $column): bool
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM information_schema.columns
            WHERE table_schema = DATABASE()
              AND table_name = ?
              AND column_name = ?
        ");
        $stmt->execute([$table, $column]);
        return (int) $stmt->fetchColumn() > 0;
    }

    private function scalar(string $sql, array $params = [])
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    private function getAvailableSqlUpdates(): array
    {
        if (!is_dir($this->sqlUpdateDir)) {
            return [];
        }

        $files = glob($this->sqlUpdateDir . '/*.sql');
        if ($files === false) {
            return [];
        }

        sort($files);
        return array_values(array_map('basename', $files));
    }

    private function getAppliedSqlUpdates(): array
    {
        if (!$this->tableExists('db_updates')) {
            return [];
        }

        $stmt = $this->db->query("SELECT update_file FROM db_updates WHERE status = 'success' ORDER BY applied_at ASC");
        $rows = $stmt ? $stmt->fetchAll(PDO::FETCH_COLUMN) : [];
        return array_values(array_filter(array_map('strval', $rows)));
    }

    private function ensureDbUpdatesTable(): void
    {
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS db_updates (
                id INT AUTO_INCREMENT PRIMARY KEY,
                update_file VARCHAR(255) NOT NULL UNIQUE,
                applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                status ENUM('success', 'failed') DEFAULT 'success',
                error_message TEXT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    }

    private function recordDbUpdate(string $filename, string $status, ?string $errorMessage): void
    {
        $this->ensureDbUpdatesTable();

        $stmt = $this->db->prepare("
            INSERT INTO db_updates (update_file, status, error_message)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE
                status = VALUES(status),
                error_message = VALUES(error_message),
                applied_at = CURRENT_TIMESTAMP
        ");
        $stmt->execute([$filename, $status, $errorMessage]);
    }

    private function ensureBootstrapLoader(): void
    {
        if (function_exists('bootstrapTables')) {
            return;
        }

        if (!defined('INSTALLER_RUNNING')) {
            define('INSTALLER_RUNNING', true);
        }

        require_once dirname(__DIR__, 2) . '/install/bootstrap_tables.php';
    }
}
