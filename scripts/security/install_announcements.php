<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI only\n");
}

require_once __DIR__ . '/../../config/db.php';

$db = getDB();
if (!$db instanceof PDO) {
    fwrite(STDERR, "Database connection failed.\n");
    exit(1);
}

try {
    $db->exec("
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

    $db->exec("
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

    $summary = [
        'site_announcements' => (int) $db->query("SELECT COUNT(*) FROM site_announcements")->fetchColumn(),
        'site_announcement_placements' => (int) $db->query("SELECT COUNT(*) FROM site_announcement_placements")->fetchColumn(),
    ];

    echo json_encode([
        'success' => true,
        'message' => 'Announcement tables are ready.',
        'summary' => $summary,
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
    exit(0);
} catch (Throwable $e) {
    if ($db instanceof PDO && $db->inTransaction()) {
        $db->rollBack();
    }

    fwrite(STDERR, json_encode([
        'success' => false,
        'error' => $e->getMessage(),
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL);
    exit(1);
}
