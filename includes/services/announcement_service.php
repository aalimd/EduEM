<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Announcement Center Service
 * Manages public landing/auth announcements with admin CRUD, scheduling, and placements.
 */

require_once __DIR__ . '/../../config/db.php';

if (file_exists(__DIR__ . '/../system_settings.php')) {
    require_once __DIR__ . '/../system_settings.php';
}

class AnnouncementService
{
    private $db;
    private $tableExistsCache = [];
    private $columnExistsCache = [];
    private $idempotencyTableEnsured = false;
    private $databaseNowTimestamp = null;

    private const STATUSES = ['draft', 'published', 'archived'];
    private const TYPES = ['promo', 'new_course', 'new_feature', 'general', 'maintenance'];
    private const STYLES = ['info', 'success', 'warning', 'highlight'];
    private const DISMISS_MODES = ['none', 'session', 'browser'];
    private const PLACEMENTS = [
        'landing_banner' => ['label' => 'Landing Banner', 'limit' => 2],
        'landing_cards' => ['label' => 'Landing Cards', 'limit' => 3],
        'auth_banner' => ['label' => 'Auth Banner', 'limit' => 2],
    ];
    private const ICONS = [
        'bullhorn' => ['label' => 'Bullhorn', 'class' => 'fas fa-bullhorn'],
        'sparkles' => ['label' => 'Sparkles', 'class' => 'fas fa-sparkles'],
        'ticket' => ['label' => 'Ticket', 'class' => 'fas fa-ticket-alt'],
        'book' => ['label' => 'Book', 'class' => 'fas fa-book-open'],
        'rocket' => ['label' => 'Rocket', 'class' => 'fas fa-rocket'],
        'wrench' => ['label' => 'Wrench', 'class' => 'fas fa-wrench'],
        'bell' => ['label' => 'Bell', 'class' => 'fas fa-bell'],
        'star' => ['label' => 'Star', 'class' => 'fas fa-star'],
    ];

    public function __construct($db = null)
    {
        $this->db = $db ?: getDB();
    }

    public function hasStorage()
    {
        return $this->tableExists('site_announcements') && $this->tableExists('site_announcement_placements');
    }

    public function getPlacementOptions()
    {
        return self::PLACEMENTS;
    }

    public function getTypeOptions()
    {
        return self::TYPES;
    }

    public function getStyleOptions()
    {
        return self::STYLES;
    }

    public function getDismissModeOptions()
    {
        return self::DISMISS_MODES;
    }

    public function getIconOptions()
    {
        return self::ICONS;
    }

    public function getAllowedExternalDomains()
    {
        if (!function_exists('getSystemSetting')) {
            return [];
        }

        $raw = trim((string) getSystemSetting('announcement_allowed_external_domains', ''));
        if ($raw === '') {
            return [];
        }

        $domains = preg_split('/[\s,]+/', $raw) ?: [];
        $normalized = [];
        foreach ($domains as $domain) {
            $candidate = strtolower(trim((string) $domain));
            $candidate = preg_replace('/^https?:\/\//i', '', $candidate);
            $candidate = preg_replace('/\/.*$/', '', $candidate);
            $candidate = trim((string) $candidate, '.');
            if ($candidate !== '') {
                $normalized[$candidate] = true;
            }
        }

        return array_keys($normalized);
    }

    public function getOverview(array $filters = [], $limit = 200)
    {
        $limit = $this->clampLimit($limit, 120, 500);

        $result = [
            'announcements' => [],
            'counts' => $this->getCounts(),
            'filters' => [
                'bucket' => $this->normalizeBucket($filters['bucket'] ?? 'active'),
                'placement' => $this->normalizePlacement($filters['placement'] ?? ''),
                'type' => $this->normalizeEnumValue((string) ($filters['type'] ?? ''), self::TYPES, ''),
                'language' => $this->normalizeLanguageFilter((string) ($filters['language'] ?? '')),
                'search' => trim((string) ($filters['search'] ?? '')),
            ],
            'storage_ready' => $this->hasStorage(),
        ];

        if (!$result['storage_ready']) {
            return $result;
        }

        $params = [];
        $where = [];

        $type = $result['filters']['type'];
        if ($type !== '') {
            $where[] = 'a.type = ?';
            $params[] = $type;
        }

        $search = $result['filters']['search'];
        if ($search !== '') {
            $like = '%' . $search . '%';
            $where[] = '(a.slug LIKE ? OR a.title_en LIKE ? OR a.title_ar LIKE ? OR a.body_en LIKE ? OR a.body_ar LIKE ?)';
            array_push($params, $like, $like, $like, $like, $like);
        }

        $placement = $result['filters']['placement'];
        if ($placement !== '') {
            $where[] = 'EXISTS (
                SELECT 1 FROM site_announcement_placements sap_filter
                WHERE sap_filter.announcement_id = a.id AND sap_filter.placement_key = ?
            )';
            $params[] = $placement;
        }

        $bucket = $result['filters']['bucket'];
        switch ($bucket) {
            case 'active':
                $where[] = "a.status = 'published'";
                $where[] = '(a.starts_at IS NULL OR a.starts_at <= NOW())';
                $where[] = '(a.ends_at IS NULL OR a.ends_at >= NOW())';
                break;
            case 'scheduled':
                $where[] = "a.status = 'published'";
                $where[] = 'a.starts_at IS NOT NULL AND a.starts_at > NOW()';
                break;
            case 'drafts':
                $where[] = "a.status = 'draft'";
                break;
            case 'archived':
                $where[] = "(a.status = 'archived' OR (a.status = 'published' AND a.ends_at IS NOT NULL AND a.ends_at < NOW()))";
                break;
            case 'all':
            default:
                break;
        }

        $sql = "
            SELECT
                a.*,
                CASE
                    WHEN a.status = 'draft' THEN 'drafts'
                    WHEN a.status = 'archived' THEN 'archived'
                    WHEN a.starts_at IS NOT NULL AND a.starts_at > NOW() THEN 'scheduled'
                    WHEN a.ends_at IS NOT NULL AND a.ends_at < NOW() THEN 'archived'
                    ELSE 'active'
                END AS runtime_bucket,
                creator.username AS created_by_username,
                updater.username AS updated_by_username
            FROM site_announcements a
            LEFT JOIN users creator ON creator.id = a.created_by
            LEFT JOIN users updater ON updater.id = a.updated_by
        ";

        if (!empty($where)) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= "
            ORDER BY
                a.is_pinned DESC,
                a.priority DESC,
                COALESCE(a.starts_at, a.created_at) DESC,
                a.updated_at DESC,
                a.id DESC
            LIMIT {$limit}
        ";

        $rows = $this->fetchAll($sql, $params);
        if (empty($rows)) {
            return $result;
        }

        $rows = $this->attachPlacements($rows);
        $languageFilter = $result['filters']['language'];
        if ($languageFilter !== '') {
            $rows = array_values(array_filter($rows, function (array $row) use ($languageFilter) {
                return ($row['language_state'] ?? '') === $languageFilter;
            }));
        }

        $result['announcements'] = $rows;
        return $result;
    }

    public function getCounts()
    {
        $counts = [
            'total' => 0,
            'active' => 0,
            'scheduled' => 0,
            'drafts' => 0,
            'archived' => 0,
        ];

        if (!$this->hasStorage()) {
            return $counts;
        }

        $counts['total'] = $this->fetchCount("SELECT COUNT(*) FROM site_announcements");
        $counts['active'] = $this->fetchCount("
            SELECT COUNT(*)
            FROM site_announcements
            WHERE status = 'published'
              AND (starts_at IS NULL OR starts_at <= NOW())
              AND (ends_at IS NULL OR ends_at >= NOW())
        ");
        $counts['scheduled'] = $this->fetchCount("
            SELECT COUNT(*)
            FROM site_announcements
            WHERE status = 'published'
              AND starts_at IS NOT NULL
              AND starts_at > NOW()
        ");
        $counts['drafts'] = $this->fetchCount("
            SELECT COUNT(*)
            FROM site_announcements
            WHERE status = 'draft'
        ");
        $counts['archived'] = $this->fetchCount("
            SELECT COUNT(*)
            FROM site_announcements
            WHERE status = 'archived'
               OR (status = 'published' AND ends_at IS NOT NULL AND ends_at < NOW())
        ");

        return $counts;
    }

    public function getAnnouncementById($announcementId)
    {
        $announcementId = (int) $announcementId;
        if ($announcementId <= 0 || !$this->hasStorage()) {
            return null;
        }

        $rows = $this->fetchAll("
            SELECT
                a.*,
                creator.username AS created_by_username,
                updater.username AS updated_by_username
            FROM site_announcements a
            LEFT JOIN users creator ON creator.id = a.created_by
            LEFT JOIN users updater ON updater.id = a.updated_by
            WHERE a.id = ?
            LIMIT 1
        ", [$announcementId]);

        if (empty($rows)) {
            return null;
        }

        $rows = $this->attachPlacements($rows);
        return $rows[0] ?? null;
    }

    public function getPublicAnnouncements($placementKey, $locale = 'en', $limit = null)
    {
        $placementKey = $this->normalizePlacement($placementKey);
        if ($placementKey === '' || !$this->hasStorage()) {
            return [];
        }

        $locale = strtolower(trim((string) $locale));
        $locale = $locale === 'ar' ? 'ar' : 'en';
        $defaultLimit = (int) (self::PLACEMENTS[$placementKey]['limit'] ?? 2);
        $limit = $this->clampLimit($limit ?? $defaultLimit, $defaultLimit, max($defaultLimit, 5));

        $rows = $this->fetchAll("
            SELECT
                a.*,
                sap.display_order
            FROM site_announcements a
            INNER JOIN site_announcement_placements sap
                ON sap.announcement_id = a.id
               AND sap.placement_key = ?
            WHERE a.status = 'published'
              AND (a.starts_at IS NULL OR a.starts_at <= NOW())
              AND (a.ends_at IS NULL OR a.ends_at >= NOW())
            ORDER BY
                a.is_pinned DESC,
                a.priority DESC,
                sap.display_order ASC,
                a.updated_at DESC,
                a.id DESC
            LIMIT {$limit}
        ", [$placementKey]);

        $items = [];
        foreach ($rows as $row) {
            $title = $this->localizedField($row, 'title', $locale);
            $body = $this->localizedField($row, 'body', $locale);
            $badge = $this->localizedField($row, 'badge', $locale);
            $ctaLabel = $this->localizedField($row, 'cta_label', $locale);

            if ($title === '' && $body === '') {
                continue;
            }

            $items[] = [
                'id' => (int) ($row['id'] ?? 0),
                'slug' => (string) ($row['slug'] ?? ''),
                'type' => (string) ($row['type'] ?? 'general'),
                'style' => (string) ($row['style'] ?? 'info'),
                'priority' => (int) ($row['priority'] ?? 0),
                'is_pinned' => (int) ($row['is_pinned'] ?? 0) === 1,
                'dismiss_mode' => (string) ($row['dismiss_mode'] ?? 'none'),
                'dismiss_ttl_days' => (int) ($row['dismiss_ttl_days'] ?? 30),
                'title' => $title,
                'body' => $body,
                'badge' => $badge,
                'cta_label' => $ctaLabel,
                'cta_url' => $this->normalizeCtaUrl((string) ($row['cta_url'] ?? '')) ?: '',
                'icon' => (string) ($row['icon'] ?? 'bullhorn'),
                'updated_at' => (string) ($row['updated_at'] ?? ''),
                'starts_at' => (string) ($row['starts_at'] ?? ''),
                'ends_at' => (string) ($row['ends_at'] ?? ''),
                'display_order' => (int) ($row['display_order'] ?? 0),
            ];
        }

        return $items;
    }

    public function createAnnouncement(array $input, $actorUserId, $idempotencyKey = '')
    {
        return $this->runIdempotentOperation('announcement_create', (int) $actorUserId, (string) $idempotencyKey, $input, function () use ($input, $actorUserId) {
            $validated = $this->validateAnnouncementInput($input, true);
            if (!($validated['success'] ?? false)) {
                return $validated;
            }

            $payload = $validated['data'];
            $payload['slug'] = $this->buildUniqueSlug((string) ($payload['slug'] ?? ''), $payload);

            $this->db->beginTransaction();
            try {
                $stmt = $this->db->prepare("
                    INSERT INTO site_announcements (
                        slug, status, type, style, priority, is_pinned,
                        dismiss_mode, dismiss_ttl_days, starts_at, ends_at,
                        title_en, title_ar, body_en, body_ar,
                        badge_en, badge_ar, cta_label_en, cta_label_ar, cta_url, icon,
                        created_by, updated_by, created_at, updated_at
                    ) VALUES (
                        ?, ?, ?, ?, ?, ?,
                        ?, ?, ?, ?,
                        ?, ?, ?, ?,
                        ?, ?, ?, ?, ?, ?,
                        ?, ?, NOW(), NOW()
                    )
                ");
                $stmt->execute([
                    $payload['slug'],
                    $payload['status'],
                    $payload['type'],
                    $payload['style'],
                    $payload['priority'],
                    $payload['is_pinned'],
                    $payload['dismiss_mode'],
                    $payload['dismiss_ttl_days'],
                    $payload['starts_at'],
                    $payload['ends_at'],
                    $payload['title_en'],
                    $payload['title_ar'],
                    $payload['body_en'],
                    $payload['body_ar'],
                    $payload['badge_en'],
                    $payload['badge_ar'],
                    $payload['cta_label_en'],
                    $payload['cta_label_ar'],
                    $payload['cta_url'],
                    $payload['icon'],
                    (int) $actorUserId,
                    (int) $actorUserId,
                ]);

                $announcementId = (int) $this->db->lastInsertId();
                $this->syncPlacements($announcementId, $payload['placements']);
                $this->db->commit();

                $this->logAudit('announcement_create', (int) $actorUserId, [
                    'announcement_id' => $announcementId,
                    'slug' => $payload['slug'],
                    'placements' => array_keys($payload['placements']),
                    'status' => $payload['status'],
                ]);

                return [
                    'success' => true,
                    'message' => 'Announcement created successfully.',
                    'announcement_id' => $announcementId,
                    'announcement' => $this->getAnnouncementById($announcementId),
                ];
            } catch (Exception $e) {
                if ($this->db->inTransaction()) {
                    $this->db->rollBack();
                }
                return ['success' => false, 'error' => $e->getMessage()];
            }
        });
    }

    public function updateAnnouncement($announcementId, array $input, $actorUserId, $idempotencyKey = '')
    {
        $announcementId = (int) $announcementId;
        if ($announcementId <= 0) {
            return ['success' => false, 'error' => 'Invalid announcement identifier.'];
        }

        return $this->runIdempotentOperation('announcement_update', (int) $actorUserId, (string) $idempotencyKey, [
            'announcement_id' => $announcementId,
            'input' => $input,
        ], function () use ($announcementId, $input, $actorUserId) {
            $record = $this->getAnnouncementById($announcementId);
            if (!$record) {
                return ['success' => false, 'error' => 'Announcement was not found.'];
            }

            $lock = $this->assertOptimisticLock('site_announcements', $announcementId, (string) ($input['expected_updated_at'] ?? ''), 'Announcement');
            if (!($lock['success'] ?? false)) {
                return $lock;
            }

            $validated = $this->validateAnnouncementInput($input, false, $record);
            if (!($validated['success'] ?? false)) {
                return $validated;
            }

            $payload = $validated['data'];
            $payload['slug'] = $this->buildUniqueSlug((string) ($payload['slug'] ?? ''), $payload, $announcementId);

            $this->db->beginTransaction();
            try {
                $stmt = $this->db->prepare("
                    UPDATE site_announcements
                    SET
                        slug = ?,
                        status = ?,
                        type = ?,
                        style = ?,
                        priority = ?,
                        is_pinned = ?,
                        dismiss_mode = ?,
                        dismiss_ttl_days = ?,
                        starts_at = ?,
                        ends_at = ?,
                        title_en = ?,
                        title_ar = ?,
                        body_en = ?,
                        body_ar = ?,
                        badge_en = ?,
                        badge_ar = ?,
                        cta_label_en = ?,
                        cta_label_ar = ?,
                        cta_url = ?,
                        icon = ?,
                        updated_by = ?,
                        updated_at = NOW()
                    WHERE id = ?
                    LIMIT 1
                ");
                $stmt->execute([
                    $payload['slug'],
                    $payload['status'],
                    $payload['type'],
                    $payload['style'],
                    $payload['priority'],
                    $payload['is_pinned'],
                    $payload['dismiss_mode'],
                    $payload['dismiss_ttl_days'],
                    $payload['starts_at'],
                    $payload['ends_at'],
                    $payload['title_en'],
                    $payload['title_ar'],
                    $payload['body_en'],
                    $payload['body_ar'],
                    $payload['badge_en'],
                    $payload['badge_ar'],
                    $payload['cta_label_en'],
                    $payload['cta_label_ar'],
                    $payload['cta_url'],
                    $payload['icon'],
                    (int) $actorUserId,
                    $announcementId,
                ]);

                $this->syncPlacements($announcementId, $payload['placements']);
                $this->db->commit();

                $this->logAudit('announcement_update', (int) $actorUserId, [
                    'announcement_id' => $announcementId,
                    'slug' => $payload['slug'],
                    'placements' => array_keys($payload['placements']),
                    'status' => $payload['status'],
                ]);

                return [
                    'success' => true,
                    'message' => 'Announcement updated successfully.',
                    'announcement_id' => $announcementId,
                    'announcement' => $this->getAnnouncementById($announcementId),
                ];
            } catch (Exception $e) {
                if ($this->db->inTransaction()) {
                    $this->db->rollBack();
                }
                return ['success' => false, 'error' => $e->getMessage()];
            }
        });
    }

    public function setAnnouncementStatus($announcementId, $targetStatus, $actorUserId, $idempotencyKey = '', $expectedUpdatedAt = '')
    {
        $announcementId = (int) $announcementId;
        $targetStatus = $this->normalizeEnumValue((string) $targetStatus, self::STATUSES, '');

        if ($announcementId <= 0 || $targetStatus === '') {
            return ['success' => false, 'error' => 'Invalid status update request.'];
        }

        $actionName = $targetStatus === 'archived' ? 'announcement_archive' : 'announcement_publish';

        return $this->runIdempotentOperation($actionName, (int) $actorUserId, (string) $idempotencyKey, [
            'announcement_id' => $announcementId,
            'target_status' => $targetStatus,
            'expected_updated_at' => (string) $expectedUpdatedAt,
        ], function () use ($announcementId, $targetStatus, $actorUserId, $expectedUpdatedAt) {
            $record = $this->getAnnouncementById($announcementId);
            if (!$record) {
                return ['success' => false, 'error' => 'Announcement was not found.'];
            }

            $lock = $this->assertOptimisticLock('site_announcements', $announcementId, (string) $expectedUpdatedAt, 'Announcement');
            if (!($lock['success'] ?? false)) {
                return $lock;
            }

            if ($targetStatus === 'published' && empty($record['placements'])) {
                return ['success' => false, 'error' => 'Published announcements must have at least one placement.'];
            }

            if ($record['status'] === $targetStatus) {
                $message = $targetStatus === 'published'
                    ? 'Announcement is already published.'
                    : ($targetStatus === 'draft' ? 'Announcement is already a draft.' : 'Announcement is already archived.');
                return ['success' => true, 'message' => $message, 'announcement' => $record];
            }

            $stmt = $this->db->prepare("
                UPDATE site_announcements
                SET status = ?, updated_by = ?, updated_at = NOW()
                WHERE id = ?
                LIMIT 1
            ");
            $stmt->execute([$targetStatus, (int) $actorUserId, $announcementId]);

            $this->logAudit('announcement_status_update', (int) $actorUserId, [
                'announcement_id' => $announcementId,
                'target_status' => $targetStatus,
            ]);

            $messageMap = [
                'published' => 'Announcement published successfully.',
                'draft' => 'Announcement moved back to draft.',
                'archived' => 'Announcement archived successfully.',
            ];

            return [
                'success' => true,
                'message' => $messageMap[$targetStatus] ?? 'Announcement updated successfully.',
                'announcement' => $this->getAnnouncementById($announcementId),
            ];
        });
    }

    public function duplicateAnnouncement($announcementId, $actorUserId, $idempotencyKey = '')
    {
        $announcementId = (int) $announcementId;
        if ($announcementId <= 0) {
            return ['success' => false, 'error' => 'Invalid announcement identifier.'];
        }

        return $this->runIdempotentOperation('announcement_duplicate', (int) $actorUserId, (string) $idempotencyKey, [
            'announcement_id' => $announcementId,
        ], function () use ($announcementId, $actorUserId) {
            $record = $this->getAnnouncementById($announcementId);
            if (!$record) {
                return ['success' => false, 'error' => 'Announcement was not found.'];
            }

            $data = [
                'slug' => (string) ($record['slug'] ?? '') . '-copy',
                'status' => 'draft',
                'type' => $record['type'] ?? 'general',
                'style' => $record['style'] ?? 'info',
                'priority' => (int) ($record['priority'] ?? 50),
                'is_pinned' => 0,
                'dismiss_mode' => $record['dismiss_mode'] ?? 'none',
                'dismiss_ttl_days' => (int) ($record['dismiss_ttl_days'] ?? 30),
                'starts_at' => $record['starts_at'] ?? '',
                'ends_at' => $record['ends_at'] ?? '',
                'title_en' => trim('Copy of ' . (string) ($record['title_en'] ?? '')),
                'title_ar' => (string) ($record['title_ar'] ?? ''),
                'body_en' => (string) ($record['body_en'] ?? ''),
                'body_ar' => (string) ($record['body_ar'] ?? ''),
                'badge_en' => (string) ($record['badge_en'] ?? ''),
                'badge_ar' => (string) ($record['badge_ar'] ?? ''),
                'cta_label_en' => (string) ($record['cta_label_en'] ?? ''),
                'cta_label_ar' => (string) ($record['cta_label_ar'] ?? ''),
                'cta_url' => (string) ($record['cta_url'] ?? ''),
                'icon' => (string) ($record['icon'] ?? 'bullhorn'),
                'placements' => $record['placements'] ?? [],
            ];

            $result = $this->createAnnouncement($data, (int) $actorUserId, '');
            if (!($result['success'] ?? false)) {
                return $result;
            }

            $this->logAudit('announcement_duplicate', (int) $actorUserId, [
                'source_announcement_id' => $announcementId,
                'announcement_id' => $result['announcement_id'] ?? 0,
            ]);

            $result['message'] = 'Announcement duplicated as a draft.';
            return $result;
        });
    }

    public function deleteAnnouncement($announcementId, $actorUserId, $idempotencyKey = '', $expectedUpdatedAt = '')
    {
        $announcementId = (int) $announcementId;
        if ($announcementId <= 0) {
            return ['success' => false, 'error' => 'Invalid announcement identifier.'];
        }

        return $this->runIdempotentOperation('announcement_delete', (int) $actorUserId, (string) $idempotencyKey, [
            'announcement_id' => $announcementId,
            'expected_updated_at' => (string) $expectedUpdatedAt,
        ], function () use ($announcementId, $actorUserId, $expectedUpdatedAt) {
            $record = $this->getAnnouncementById($announcementId);
            if (!$record) {
                return ['success' => false, 'error' => 'Announcement was not found.'];
            }

            $lock = $this->assertOptimisticLock('site_announcements', $announcementId, (string) $expectedUpdatedAt, 'Announcement');
            if (!($lock['success'] ?? false)) {
                return $lock;
            }

            if (($record['status'] ?? '') === 'published') {
                return ['success' => false, 'error' => 'Archive a published announcement before deleting it.'];
            }

            $this->db->beginTransaction();
            try {
                $stmt = $this->db->prepare("DELETE FROM site_announcement_placements WHERE announcement_id = ?");
                $stmt->execute([$announcementId]);

                $stmt = $this->db->prepare("DELETE FROM site_announcements WHERE id = ? LIMIT 1");
                $stmt->execute([$announcementId]);

                $this->db->commit();

                $this->logAudit('announcement_delete', (int) $actorUserId, [
                    'announcement_id' => $announcementId,
                    'slug' => $record['slug'] ?? '',
                ]);

                return ['success' => true, 'message' => 'Announcement deleted successfully.'];
            } catch (Exception $e) {
                if ($this->db->inTransaction()) {
                    $this->db->rollBack();
                }
                return ['success' => false, 'error' => $e->getMessage()];
            }
        });
    }

    public function reorderAnnouncement($announcementId, $placementKey, $direction, $actorUserId, $idempotencyKey = '')
    {
        $announcementId = (int) $announcementId;
        $placementKey = $this->normalizePlacement($placementKey);
        $direction = strtolower(trim((string) $direction));
        if ($announcementId <= 0 || $placementKey === '' || !in_array($direction, ['up', 'down'], true)) {
            return ['success' => false, 'error' => 'Invalid reorder request.'];
        }

        return $this->runIdempotentOperation('announcement_reorder', (int) $actorUserId, (string) $idempotencyKey, [
            'announcement_id' => $announcementId,
            'placement_key' => $placementKey,
            'direction' => $direction,
        ], function () use ($announcementId, $placementKey, $direction, $actorUserId) {
            $rows = $this->fetchAll("
                SELECT announcement_id, display_order
                FROM site_announcement_placements
                WHERE placement_key = ?
                ORDER BY display_order ASC, announcement_id ASC
            ", [$placementKey]);

            if (empty($rows)) {
                return ['success' => false, 'error' => 'No announcement order was found for that placement.'];
            }

            $index = null;
            foreach ($rows as $offset => $row) {
                if ((int) ($row['announcement_id'] ?? 0) === $announcementId) {
                    $index = $offset;
                    break;
                }
            }

            if ($index === null) {
                return ['success' => false, 'error' => 'Announcement is not assigned to that placement.'];
            }

            $targetIndex = $direction === 'up' ? $index - 1 : $index + 1;
            if (!isset($rows[$targetIndex])) {
                return ['success' => true, 'message' => $direction === 'up' ? 'Announcement is already at the top.' : 'Announcement is already at the bottom.'];
            }

            $current = $rows[$index];
            $swap = $rows[$targetIndex];

            $this->db->beginTransaction();
            try {
                $tempOrder = -999999;
                $stmt = $this->db->prepare("
                    UPDATE site_announcement_placements
                    SET display_order = ?
                    WHERE announcement_id = ? AND placement_key = ?
                ");
                $stmt->execute([$tempOrder, (int) $current['announcement_id'], $placementKey]);
                $stmt->execute([(int) $current['display_order'], (int) $swap['announcement_id'], $placementKey]);
                $stmt->execute([(int) $swap['display_order'], (int) $current['announcement_id'], $placementKey]);
                $this->db->commit();

                $this->logAudit('announcement_reorder', (int) $actorUserId, [
                    'announcement_id' => $announcementId,
                    'placement_key' => $placementKey,
                    'direction' => $direction,
                ]);

                return ['success' => true, 'message' => 'Announcement order updated successfully.'];
            } catch (Exception $e) {
                if ($this->db->inTransaction()) {
                    $this->db->rollBack();
                }
                return ['success' => false, 'error' => $e->getMessage()];
            }
        });
    }

    private function validateAnnouncementInput(array $input, $isCreate, array $existingRecord = [])
    {
        if (!$this->hasStorage()) {
            return ['success' => false, 'error' => 'Announcement storage is not available. Run the installer first.'];
        }

        $status = $this->normalizeEnumValue((string) ($input['status'] ?? ($existingRecord['status'] ?? 'draft')), self::STATUSES, 'draft');
        $type = $this->normalizeEnumValue((string) ($input['type'] ?? ($existingRecord['type'] ?? 'general')), self::TYPES, 'general');
        $style = $this->normalizeEnumValue((string) ($input['style'] ?? ($existingRecord['style'] ?? 'info')), self::STYLES, 'info');
        $dismissMode = $this->normalizeEnumValue((string) ($input['dismiss_mode'] ?? ($existingRecord['dismiss_mode'] ?? 'none')), self::DISMISS_MODES, 'none');
        $icon = $this->normalizeEnumValue((string) ($input['icon'] ?? ($existingRecord['icon'] ?? 'bullhorn')), array_keys(self::ICONS), 'bullhorn');

        $priority = (int) ($input['priority'] ?? ($existingRecord['priority'] ?? 50));
        $priority = max(0, min(100, $priority));
        $isPinned = $this->normalizeBoolean($input['is_pinned'] ?? ($existingRecord['is_pinned'] ?? 0)) ? 1 : 0;

        $dismissTtlDays = (int) ($input['dismiss_ttl_days'] ?? ($existingRecord['dismiss_ttl_days'] ?? 30));
        $dismissTtlDays = max(1, min(365, $dismissTtlDays));
        if ($dismissMode === 'none') {
            $dismissTtlDays = 30;
        }

        $titleEn = $this->cleanText((string) ($input['title_en'] ?? ($existingRecord['title_en'] ?? '')), 180);
        $titleAr = $this->cleanText((string) ($input['title_ar'] ?? ($existingRecord['title_ar'] ?? '')), 180);
        $bodyEn = $this->cleanText((string) ($input['body_en'] ?? ($existingRecord['body_en'] ?? '')), 1500);
        $bodyAr = $this->cleanText((string) ($input['body_ar'] ?? ($existingRecord['body_ar'] ?? '')), 1500);
        $badgeEn = $this->cleanText((string) ($input['badge_en'] ?? ($existingRecord['badge_en'] ?? '')), 60);
        $badgeAr = $this->cleanText((string) ($input['badge_ar'] ?? ($existingRecord['badge_ar'] ?? '')), 60);
        $ctaLabelEn = $this->cleanText((string) ($input['cta_label_en'] ?? ($existingRecord['cta_label_en'] ?? '')), 80);
        $ctaLabelAr = $this->cleanText((string) ($input['cta_label_ar'] ?? ($existingRecord['cta_label_ar'] ?? '')), 80);
        $slugInput = $this->cleanText((string) ($input['slug'] ?? ($existingRecord['slug'] ?? '')), 180);

        if ($titleEn === '' && $titleAr === '') {
            return ['success' => false, 'error' => 'Add at least one announcement title in English or Arabic.'];
        }
        if ($bodyEn === '' && $bodyAr === '') {
            return ['success' => false, 'error' => 'Add at least one announcement body in English or Arabic.'];
        }

        $ctaUrlRaw = trim((string) ($input['cta_url'] ?? ($existingRecord['cta_url'] ?? '')));
        $normalizedUrl = $this->normalizeCtaUrl($ctaUrlRaw);
        if ($ctaUrlRaw !== '' && $normalizedUrl === null) {
            return ['success' => false, 'error' => 'CTA URL must be a safe internal link or an explicitly whitelisted external URL.'];
        }

        $startsAt = $this->normalizeNullableDateTime($input['starts_at'] ?? ($existingRecord['starts_at'] ?? ''));
        $endsAt = $this->normalizeNullableDateTime($input['ends_at'] ?? ($existingRecord['ends_at'] ?? ''));
        if ($startsAt !== null && $endsAt !== null && strtotime($endsAt) < strtotime($startsAt)) {
            return ['success' => false, 'error' => 'End time must be later than the start time.'];
        }

        $placements = $this->parsePlacements($input, $existingRecord);
        if (empty($placements)) {
            return ['success' => false, 'error' => 'Select at least one placement for the announcement.'];
        }

        if ($status === 'published' && $startsAt !== null && $endsAt !== null && strtotime($endsAt) < strtotime($startsAt)) {
            return ['success' => false, 'error' => 'Published announcements must have a valid active window.'];
        }

        return [
            'success' => true,
            'data' => [
                'slug' => $slugInput,
                'status' => $status,
                'type' => $type,
                'style' => $style,
                'priority' => $priority,
                'is_pinned' => $isPinned,
                'dismiss_mode' => $dismissMode,
                'dismiss_ttl_days' => $dismissTtlDays,
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'title_en' => $titleEn,
                'title_ar' => $titleAr,
                'body_en' => $bodyEn,
                'body_ar' => $bodyAr,
                'badge_en' => $badgeEn,
                'badge_ar' => $badgeAr,
                'cta_label_en' => $ctaLabelEn,
                'cta_label_ar' => $ctaLabelAr,
                'cta_url' => $normalizedUrl ?? '',
                'icon' => $icon,
                'placements' => $placements,
            ],
        ];
    }

    private function parsePlacements(array $input, array $existingRecord = [])
    {
        $placements = [];
        $rawPlacements = $input['placements'] ?? [];
        $rawOrders = $input['placement_orders'] ?? [];

        if (!is_array($rawPlacements) && isset($input['placement_key'])) {
            $singlePlacement = $this->normalizePlacement((string) $input['placement_key']);
            if ($singlePlacement !== '') {
                $rawPlacements = [$singlePlacement];
            }
        }

        if (is_array($rawPlacements)) {
            foreach ($rawPlacements as $key => $value) {
                if (is_int($key)) {
                    $placementKey = $this->normalizePlacement((string) $value);
                    $enabled = true;
                } else {
                    $placementKey = $this->normalizePlacement((string) $key);
                    $enabled = $this->normalizeBoolean($value);
                }

                if ($placementKey === '' || !$enabled) {
                    continue;
                }

                $orderValue = $rawOrders[$placementKey] ?? $rawOrders[$key] ?? null;
                $displayOrder = is_numeric($orderValue) ? (int) $orderValue : null;
                if ($displayOrder === null) {
                    $displayOrder = isset($existingRecord['placements'][$placementKey]['display_order'])
                        ? (int) $existingRecord['placements'][$placementKey]['display_order']
                        : 10;
                }

                $placements[$placementKey] = ['display_order' => max(0, min(9999, $displayOrder))];
            }
        }

        return $placements;
    }

    private function syncPlacements($announcementId, array $placements)
    {
        $announcementId = (int) $announcementId;
        if ($announcementId <= 0) {
            throw new Exception('Invalid announcement identifier for placements.');
        }

        $deleteStmt = $this->db->prepare("DELETE FROM site_announcement_placements WHERE announcement_id = ?");
        $deleteStmt->execute([$announcementId]);

        if (empty($placements)) {
            return;
        }

        $insertStmt = $this->db->prepare("
            INSERT INTO site_announcement_placements (announcement_id, placement_key, display_order, created_at, updated_at)
            VALUES (?, ?, ?, NOW(), NOW())
        ");

        foreach ($placements as $placementKey => $placementConfig) {
            $placementKey = $this->normalizePlacement((string) $placementKey);
            if ($placementKey === '') {
                continue;
            }

            $displayOrder = max(0, min(9999, (int) ($placementConfig['display_order'] ?? 10)));
            $insertStmt->execute([$announcementId, $placementKey, $displayOrder]);
        }
    }

    private function attachPlacements(array $rows)
    {
        $announcementIds = array_values(array_unique(array_filter(array_map(function (array $row) {
            return (int) ($row['id'] ?? 0);
        }, $rows))));

        if (empty($announcementIds)) {
            return $rows;
        }

        $placeholders = implode(',', array_fill(0, count($announcementIds), '?'));
        $placementRows = $this->fetchAll("
            SELECT announcement_id, placement_key, display_order
            FROM site_announcement_placements
            WHERE announcement_id IN ({$placeholders})
            ORDER BY display_order ASC, placement_key ASC
        ", $announcementIds);

        $placementMap = [];
        foreach ($placementRows as $placementRow) {
            $announcementId = (int) ($placementRow['announcement_id'] ?? 0);
            $placementKey = (string) ($placementRow['placement_key'] ?? '');
            if ($announcementId <= 0 || $placementKey === '') {
                continue;
            }
            $placementMap[$announcementId][$placementKey] = [
                'display_order' => (int) ($placementRow['display_order'] ?? 0),
                'label' => self::PLACEMENTS[$placementKey]['label'] ?? $placementKey,
            ];
        }

        $prepared = [];
        foreach ($rows as $row) {
            $announcementId = (int) ($row['id'] ?? 0);
            $row['cta_url'] = $this->normalizeCtaUrl((string) ($row['cta_url'] ?? '')) ?: (string) ($row['cta_url'] ?? '');
            $row['placements'] = $placementMap[$announcementId] ?? [];
            $row['state_bucket'] = $this->determineBucket($row);
            $row['language_state'] = $this->determineLanguageState($row);
            $prepared[] = $row;
        }

        return $prepared;
    }

    private function determineBucket(array $row)
    {
        $runtimeBucket = strtolower(trim((string) ($row['runtime_bucket'] ?? '')));
        if (in_array($runtimeBucket, ['active', 'scheduled', 'drafts', 'archived'], true)) {
            return $runtimeBucket;
        }

        $status = strtolower(trim((string) ($row['status'] ?? 'draft')));
        if ($status === 'draft') {
            return 'drafts';
        }
        if ($status === 'archived') {
            return 'archived';
        }

        $now = $this->getDatabaseNowTimestamp();
        $startAt = !empty($row['starts_at']) ? strtotime((string) $row['starts_at']) : false;
        $endAt = !empty($row['ends_at']) ? strtotime((string) $row['ends_at']) : false;

        if ($startAt && $startAt > $now) {
            return 'scheduled';
        }
        if ($endAt && $endAt < $now) {
            return 'archived';
        }

        return 'active';
    }

    private function determineLanguageState(array $row)
    {
        $hasEn = trim((string) ($row['title_en'] ?? '')) !== '' && trim((string) ($row['body_en'] ?? '')) !== '';
        $hasAr = trim((string) ($row['title_ar'] ?? '')) !== '' && trim((string) ($row['body_ar'] ?? '')) !== '';

        if ($hasEn && $hasAr) {
            return 'bilingual';
        }
        if ($hasEn) {
            return 'missing_ar';
        }
        if ($hasAr) {
            return 'missing_en';
        }
        return 'empty';
    }

    private function localizedField(array $row, $prefix, $locale)
    {
        $locale = strtolower((string) $locale) === 'ar' ? 'ar' : 'en';
        $primary = trim((string) ($row[$prefix . '_' . $locale] ?? ''));
        if ($primary !== '') {
            return $primary;
        }

        $fallbackLocale = $locale === 'ar' ? 'en' : 'ar';
        $fallback = trim((string) ($row[$prefix . '_' . $fallbackLocale] ?? ''));
        return $fallback;
    }

    private function normalizePlacement($placementKey)
    {
        $placementKey = strtolower(trim((string) $placementKey));
        return isset(self::PLACEMENTS[$placementKey]) ? $placementKey : '';
    }

    private function normalizeBucket($bucket)
    {
        $bucket = strtolower(trim((string) $bucket));
        return in_array($bucket, ['active', 'scheduled', 'drafts', 'archived', 'all'], true) ? $bucket : 'active';
    }

    private function normalizeLanguageFilter($language)
    {
        $language = strtolower(trim((string) $language));
        return in_array($language, ['bilingual', 'missing_ar', 'missing_en'], true) ? $language : '';
    }

    private function normalizeEnumValue($value, array $allowed, $default = '')
    {
        $value = strtolower(trim((string) $value));
        return in_array($value, $allowed, true) ? $value : $default;
    }

    private function normalizeBoolean($value)
    {
        if (is_bool($value)) {
            return $value;
        }
        $raw = strtolower(trim((string) $value));
        return in_array($raw, ['1', 'true', 'yes', 'on'], true);
    }

    private function normalizeNullableDateTime($value)
    {
        $raw = trim((string) $value);
        if ($raw === '') {
            return null;
        }

        $timestamp = strtotime($raw);
        if ($timestamp === false) {
            return null;
        }

        return date('Y-m-d H:i:s', $timestamp);
    }

    private function normalizeCtaUrl($url)
    {
        $url = trim((string) $url);
        if ($url === '') {
            return '';
        }

        if (preg_match('/[\x00-\x1F\x7F]/', $url)) {
            return null;
        }

        if (strpos($url, '//') === 0 || preg_match('/^\s*javascript:/i', $url) || preg_match('/^\s*data:/i', $url)) {
            return null;
        }

        if (filter_var($url, FILTER_VALIDATE_URL)) {
            $parts = parse_url($url);
            if (!$parts) {
                return null;
            }
            $scheme = strtolower((string) ($parts['scheme'] ?? ''));
            if (!in_array($scheme, ['http', 'https'], true)) {
                return null;
            }
            $host = strtolower(trim((string) ($parts['host'] ?? '')));
            if ($host === '') {
                return null;
            }
            $allowedDomains = $this->getAllowedExternalDomains();
            if (!in_array($host, $allowedDomains, true)) {
                return null;
            }
            return $url;
        }

        $basePrefix = '';
        if (function_exists('getAppBasePathPrefix')) {
            $basePrefix = trim((string) getAppBasePathPrefix(), '/');
        }

        if ($url[0] === '#'
            || $url[0] === '?'
            || $url[0] === '/'
        ) {
            if ($url[0] !== '/' || $basePrefix === '') {
                $normalizedPath = preg_replace('#/+#', '/', $url);
                return (string) preg_replace('#^/([^/]+)/\\1(?=/|$)#', '/$1', $normalizedPath);
            }

            $normalizedPath = preg_replace('#/+#', '/', $url);
            $doublePrefix = '/' . $basePrefix . '/' . $basePrefix . '/';
            while (strpos($normalizedPath, $doublePrefix) === 0) {
                $normalizedPath = '/' . $basePrefix . '/' . ltrim(substr($normalizedPath, strlen('/' . $basePrefix . '/' . $basePrefix . '/')), '/');
            }
            return (string) preg_replace('#^/([^/]+)/\\1(?=/|$)#', '/$1', $normalizedPath);
        }

        if (preg_match('/^[a-z][a-z0-9+.-]*:/i', $url)) {
            return null;
        }

        $normalizedRelative = ltrim($url, '/');
        if ($basePrefix !== '' && strpos($normalizedRelative, $basePrefix . '/') === 0) {
            return '/' . $normalizedRelative;
        }

        if (function_exists('buildAppPath')) {
            return buildAppPath($normalizedRelative);
        }

        return '/' . $normalizedRelative;
    }

    private function cleanText($value, $maxLength)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return '';
        }

        if (function_exists('mb_substr')) {
            return mb_substr($value, 0, (int) $maxLength);
        }

        return substr($value, 0, (int) $maxLength);
    }

    private function buildUniqueSlug($slugInput, array $payload, $ignoreAnnouncementId = 0)
    {
        $source = trim((string) $slugInput);
        if ($source === '') {
            $source = trim((string) ($payload['title_en'] ?? ''));
        }
        if ($source === '') {
            $source = trim((string) ($payload['title_ar'] ?? ''));
        }
        if ($source === '') {
            $source = 'announcement';
        }

        if (function_exists('iconv')) {
            $transliterated = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $source);
            if (is_string($transliterated) && trim($transliterated) !== '') {
                $source = $transliterated;
            }
        }

        $slug = strtolower((string) preg_replace('/[^a-z0-9]+/', '-', $source));
        $slug = trim($slug, '-');
        if ($slug === '') {
            $slug = 'announcement';
        }

        $baseSlug = $slug;
        $suffix = 2;
        while ($this->slugExists($slug, (int) $ignoreAnnouncementId)) {
            $slug = $baseSlug . '-' . $suffix;
            $suffix++;
        }

        return $slug;
    }

    private function slugExists($slug, $ignoreAnnouncementId = 0)
    {
        if (!$this->tableExists('site_announcements')) {
            return false;
        }

        $params = [$slug];
        $sql = "SELECT id FROM site_announcements WHERE slug = ?";
        if ((int) $ignoreAnnouncementId > 0) {
            $sql .= " AND id <> ?";
            $params[] = (int) $ignoreAnnouncementId;
        }
        $sql .= " LIMIT 1";

        return (bool) $this->fetchOne($sql, $params);
    }

    private function ensureIdempotencyTable()
    {
        if ($this->idempotencyTableEnsured || !$this->db) {
            return;
        }

        try {
            $this->db->exec("
                CREATE TABLE IF NOT EXISTS idempotency_keys (
                    id BIGINT AUTO_INCREMENT PRIMARY KEY,
                    idempotency_key VARCHAR(128) NOT NULL,
                    action_name VARCHAR(120) NOT NULL,
                    user_id INT NOT NULL DEFAULT 0,
                    request_hash CHAR(64) NOT NULL,
                    response_payload LONGTEXT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    UNIQUE KEY uniq_idempotency (idempotency_key, action_name, user_id)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            $this->tableExistsCache['idempotency_keys'] = true;
        } catch (Exception $e) {
            error_log('AnnouncementService::ensureIdempotencyTable failed: ' . $e->getMessage());
        }

        $this->idempotencyTableEnsured = true;
    }

    private function runIdempotentOperation($action, $userId, $idempotencyKey, array $requestPayload, callable $handler)
    {
        try {
            $context = $this->startIdempotentOperation($action, (int) $userId, (string) $idempotencyKey, $requestPayload);
            if ($context['replay']) {
                return $context['response'];
            }
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }

        try {
            $response = $handler();
            if (!is_array($response)) {
                $response = ['success' => false, 'error' => 'Invalid operation response.'];
            }
        } catch (Exception $e) {
            $response = ['success' => false, 'error' => $e->getMessage()];
        }

        $this->completeIdempotentOperation($context, $response);
        return $response;
    }

    private function startIdempotentOperation($action, $userId, $idempotencyKey, array $requestPayload)
    {
        $context = ['enabled' => false, 'replay' => false, 'record_id' => null];

        $idempotencyKey = trim((string) $idempotencyKey);
        if ($idempotencyKey === '') {
            return $context;
        }

        $this->ensureIdempotencyTable();
        if (!$this->tableExists('idempotency_keys')) {
            return $context;
        }

        $requestHash = hash('sha256', json_encode($requestPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        $context['enabled'] = true;

        try {
            $stmt = $this->db->prepare("
                INSERT INTO idempotency_keys (idempotency_key, action_name, user_id, request_hash, response_payload, created_at, updated_at)
                VALUES (?, ?, ?, ?, NULL, NOW(), NOW())
            ");
            $stmt->execute([$idempotencyKey, $action, $userId, $requestHash]);
            $context['record_id'] = (int) $this->db->lastInsertId();
            return $context;
        } catch (PDOException $e) {
            if ((string) $e->getCode() !== '23000') {
                throw new Exception('Unable to initialize idempotency key.');
            }
        }

        $existing = $this->fetchOne("
            SELECT id, request_hash, response_payload
            FROM idempotency_keys
            WHERE idempotency_key = ?
              AND action_name = ?
              AND user_id = ?
            LIMIT 1
        ", [$idempotencyKey, $action, $userId]);

        if (!$existing) {
            throw new Exception('Unable to resolve idempotency key state.');
        }

        if (!hash_equals((string) ($existing['request_hash'] ?? ''), $requestHash)) {
            throw new Exception('Idempotency key was reused with a different payload.');
        }

        $responsePayload = trim((string) ($existing['response_payload'] ?? ''));
        if ($responsePayload !== '') {
            $decoded = json_decode($responsePayload, true);
            $context['replay'] = true;
            $context['response'] = is_array($decoded) ? $decoded : ['success' => true, 'message' => 'Duplicate request already processed.'];
            return $context;
        }

        throw new Exception('Duplicate request is already being processed.');
    }

    private function completeIdempotentOperation(array $context, array $response)
    {
        if (!($context['enabled'] ?? false) || ($context['replay'] ?? false) || empty($context['record_id']) || !$this->db) {
            return;
        }

        try {
            $stmt = $this->db->prepare("UPDATE idempotency_keys SET response_payload = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), (int) $context['record_id']]);
        } catch (Exception $e) {
            error_log('AnnouncementService::completeIdempotentOperation failed: ' . $e->getMessage());
        }
    }

    private function assertOptimisticLock($table, $id, $expectedUpdatedAt, $label = 'Record')
    {
        $expected = trim((string) $expectedUpdatedAt);
        if ($expected === '') {
            return ['success' => true];
        }

        $row = $this->fetchOne("SELECT updated_at FROM {$table} WHERE id = ? LIMIT 1", [(int) $id]);
        if (!$row) {
            return ['success' => false, 'error' => $label . ' was not found.'];
        }

        $actual = $this->normalizeTimestampValue((string) ($row['updated_at'] ?? ''));
        $expectedNormalized = $this->normalizeTimestampValue($expected);

        if (!hash_equals($actual, $expectedNormalized)) {
            return [
                'success' => false,
                'error' => $label . ' was modified by another admin. Refresh and retry.',
                'error_code' => 'optimistic_lock_conflict',
            ];
        }

        return ['success' => true];
    }

    private function normalizeTimestampValue($value)
    {
        $raw = trim((string) $value);
        if ($raw === '') {
            return '';
        }

        $timestamp = strtotime($raw);
        if ($timestamp === false) {
            return $raw;
        }

        return date('Y-m-d H:i:s', $timestamp);
    }

    private function logAudit($action, $actorUserId, array $details = [])
    {
        if (!class_exists('AuditLog')) {
            return;
        }

        try {
            AuditLog::log('announcement_center', (string) $action, (int) $actorUserId, null, null, $details);
        } catch (Exception $e) {
            error_log('AnnouncementService::logAudit failed: ' . $e->getMessage());
        }
    }

    private function fetchAll($sql, array $params = [])
    {
        if (!$this->db) {
            return [];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    private function fetchOne($sql, array $params = [])
    {
        $rows = $this->fetchAll($sql, $params);
        return $rows[0] ?? null;
    }

    private function fetchCount($sql, array $params = [])
    {
        if (!$this->db) {
            return 0;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    private function clampLimit($value, $default, $max)
    {
        $value = (int) $value;
        if ($value <= 0) {
            $value = (int) $default;
        }
        if ($value > (int) $max) {
            $value = (int) $max;
        }
        return $value;
    }

    private function getDatabaseNowTimestamp()
    {
        if ($this->databaseNowTimestamp !== null) {
            return $this->databaseNowTimestamp;
        }

        if (!$this->db) {
            $this->databaseNowTimestamp = time();
            return $this->databaseNowTimestamp;
        }

        try {
            $stmt = $this->db->query("SELECT UNIX_TIMESTAMP(NOW())");
            $timestamp = (int) $stmt->fetchColumn();
            $this->databaseNowTimestamp = $timestamp > 0 ? $timestamp : time();
        } catch (Exception $e) {
            $this->databaseNowTimestamp = time();
        }

        return $this->databaseNowTimestamp;
    }

    private function tableExists($table)
    {
        if (isset($this->tableExistsCache[$table])) {
            return $this->tableExistsCache[$table];
        }

        if (!$this->db) {
            $this->tableExistsCache[$table] = false;
            return false;
        }

        try {
            $stmt = $this->db->prepare("
                SELECT COUNT(*)
                FROM information_schema.tables
                WHERE table_schema = DATABASE()
                  AND table_name = ?
            ");
            $stmt->execute([$table]);
            $exists = ((int) $stmt->fetchColumn()) > 0;
            $this->tableExistsCache[$table] = $exists;
            return $exists;
        } catch (Exception $e) {
            try {
                $quoted = $this->db->quote((string) $table);
                $stmt = $this->db->query("SHOW TABLES LIKE {$quoted}");
                $exists = $stmt ? (bool) $stmt->fetchColumn() : false;
                $this->tableExistsCache[$table] = $exists;
                return $exists;
            } catch (Exception $fallbackError) {
                error_log('AnnouncementService::tableExists failed: ' . $e->getMessage() . ' | fallback: ' . $fallbackError->getMessage());
                $this->tableExistsCache[$table] = false;
                return false;
            }
        }
    }

    private function tableHasColumn($table, $column)
    {
        $cacheKey = $table . '.' . $column;
        if (isset($this->columnExistsCache[$cacheKey])) {
            return $this->columnExistsCache[$cacheKey];
        }

        if (!$this->tableExists($table)) {
            $this->columnExistsCache[$cacheKey] = false;
            return false;
        }

        try {
            $stmt = $this->db->prepare("
                SELECT COUNT(*)
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = ?
                  AND COLUMN_NAME = ?
            ");
            $stmt->execute([$table, $column]);
            $exists = (int) $stmt->fetchColumn() > 0;
            $this->columnExistsCache[$cacheKey] = $exists;
            return $exists;
        } catch (Exception $e) {
            $this->columnExistsCache[$cacheKey] = false;
            return false;
        }
    }
}
