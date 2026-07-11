<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once '../bootstrap.php';
requireLoginAndRole('admin');

require_once '../includes/services/announcement_service.php';

$pageTitle = 'Announcement Center';
$service = new AnnouncementService();

$filters = [
    'bucket' => trim((string) ($_GET['bucket'] ?? 'active')),
    'placement' => trim((string) ($_GET['placement'] ?? '')),
    'type' => trim((string) ($_GET['type'] ?? '')),
    'language' => trim((string) ($_GET['language'] ?? '')),
    'search' => trim((string) ($_GET['search'] ?? '')),
];

$overview = $service->getOverview($filters, 250);
$counts = $overview['counts'] ?? [];
$announcements = $overview['announcements'] ?? [];
$storageReady = (bool) ($overview['storage_ready'] ?? false);
$placementOptions = $service->getPlacementOptions();
$typeOptions = $service->getTypeOptions();
$styleOptions = $service->getStyleOptions();
$dismissOptions = $service->getDismissModeOptions();
$iconOptions = $service->getIconOptions();
$allowedExternalDomains = $service->getAllowedExternalDomains();
$announcementRecordsJson = json_encode(
    $announcements,
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
);
if (!is_string($announcementRecordsJson) || $announcementRecordsJson === '') {
    $announcementRecordsJson = '[]';
}

if (!function_exists('ann_h')) {
    function ann_h($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('ann_fmt_datetime')) {
    function ann_fmt_datetime($value)
    {
        if (!$value) {
            return '-';
        }

        $timestamp = strtotime((string) $value);
        if ($timestamp === false) {
            return '-';
        }

        return date('M j, Y g:i A', $timestamp);
    }
}

if (!function_exists('ann_fmt_datetime_local')) {
    function ann_fmt_datetime_local($value)
    {
        if (!$value) {
            return '';
        }

        $timestamp = strtotime((string) $value);
        if ($timestamp === false) {
            return '';
        }

        return date('Y-m-d\TH:i', $timestamp);
    }
}

require_once '../includes/header.php';
?>

<style>
    :root {
        --ann-surface: #ffffff;
        --ann-border: #d8e1ec;
        --ann-text: #0f172a;
        --ann-muted: #64748b;
        --ann-shadow: 0 20px 45px rgba(15, 23, 42, 0.14);
    }

    .ann-shell {
        max-width: 1500px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .ann-hero {
        position: relative;
        overflow: hidden;
        border-radius: 1.1rem;
        padding: 1.45rem;
        color: #e2e8f0;
        border: 1px solid rgba(148, 163, 184, 0.28);
        background:
            radial-gradient(circle at 92% -4%, rgba(59, 130, 246, 0.28), transparent 34%),
            radial-gradient(circle at 3% 105%, rgba(244, 114, 182, 0.18), transparent 38%),
            linear-gradient(135deg, #0f172a 0%, #172554 45%, #1d4ed8 100%);
        box-shadow: var(--ann-shadow);
    }

    .ann-hero h1 {
        margin: 0;
        color: #fff;
        font-size: 1.58rem;
        font-weight: 800;
    }

    .ann-hero p {
        margin: 0.35rem 0 0;
        color: #d6e0ef;
    }

    .ann-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        border-radius: 999px;
        padding: 0.35rem 0.72rem;
        font-size: 0.76rem;
        font-weight: 700;
        border: 1px solid rgba(191, 219, 254, 0.28);
        background: rgba(15, 23, 42, 0.34);
    }

    .ann-chip.success {
        background: rgba(16, 185, 129, 0.16);
        border-color: rgba(16, 185, 129, 0.28);
        color: #d1fae5;
    }

    .ann-card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 0.85rem;
    }

    .ann-card {
        background: var(--ann-surface);
        border: 1px solid var(--ann-border);
        border-radius: 1rem;
        padding: 1rem;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
    }

    .ann-card-label {
        font-size: 0.78rem;
        color: var(--ann-muted);
        text-transform: uppercase;
        letter-spacing: 0.08em;
        font-weight: 800;
    }

    .ann-card-value {
        margin-top: 0.45rem;
        font-size: 1.8rem;
        font-weight: 800;
        color: var(--ann-text);
    }

    .ann-panel {
        background: var(--ann-surface);
        border: 1px solid var(--ann-border);
        border-radius: 1rem;
        padding: 1rem;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
    }

    .ann-section-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.85rem;
    }

    .ann-section-head h2,
    .ann-section-head h3 {
        margin: 0;
        font-size: 1.06rem;
        font-weight: 800;
        color: var(--ann-text);
    }

    .ann-section-head p {
        margin: 0.18rem 0 0;
        color: var(--ann-muted);
        font-size: 0.92rem;
    }

    .ann-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 0.55rem;
    }

    .ann-tab {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.65rem 0.9rem;
        border-radius: 999px;
        text-decoration: none;
        font-size: 0.84rem;
        font-weight: 700;
        border: 1px solid #cbd5e1;
        color: #334155;
        background: #f8fafc;
    }

    .ann-tab.active {
        background: #0f172a;
        color: #fff;
        border-color: #0f172a;
    }

    .ann-filters {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 0.75rem;
    }

    .ann-form-grid {
        display: grid;
        grid-template-columns: repeat(12, minmax(0, 1fr));
        gap: 0.75rem;
    }

    .ann-field {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
    }

    .ann-field label {
        font-size: 0.83rem;
        font-weight: 700;
        color: #334155;
    }

    .ann-field input,
    .ann-field select,
    .ann-field textarea {
        border: 1px solid #c8d4e4;
        border-radius: 0.72rem;
        background: #fff;
        color: #0f172a;
        padding: 0.7rem 0.85rem;
        font-size: 0.92rem;
        transition: 0.15s ease;
    }

    .ann-field textarea {
        min-height: 112px;
        resize: vertical;
    }

    .ann-field input:focus,
    .ann-field select:focus,
    .ann-field textarea:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.16);
    }

    .ann-subtle {
        font-size: 0.77rem;
        color: var(--ann-muted);
    }

    .ann-placement-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 0.65rem;
    }

    .ann-placement-card {
        border: 1px solid #d7e0ec;
        border-radius: 0.95rem;
        padding: 0.85rem;
        background: #f8fafc;
    }

    .ann-placement-card.active {
        background: #eff6ff;
        border-color: #93c5fd;
    }

    .ann-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.55rem;
    }

    .ann-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        border-radius: 0.85rem;
        padding: 0.75rem 1rem;
        font-size: 0.88rem;
        font-weight: 700;
        border: 1px solid transparent;
        text-decoration: none;
        transition: 0.16s ease;
    }

    .ann-btn-primary {
        background: #0f172a;
        color: #fff;
    }

    .ann-btn-secondary {
        background: #eef2ff;
        border-color: #c7d2fe;
        color: #3730a3;
    }

    .ann-btn-muted {
        background: #f8fafc;
        border-color: #d4dce7;
        color: #334155;
    }

    .ann-btn-danger {
        background: #fef2f2;
        border-color: #fecaca;
        color: #b91c1c;
    }

    .ann-preview-shell {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 0.85rem;
    }

    .ann-preview-stage {
        border: 1px dashed #cbd5e1;
        border-radius: 1rem;
        padding: 1rem;
        min-height: 200px;
        background: linear-gradient(180deg, #f8fafc 0%, #eef2f7 100%);
    }

    .ann-preview-label {
        font-size: 0.76rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #64748b;
        margin-bottom: 0.75rem;
    }

    .ann-status {
        border-radius: 0.8rem;
        padding: 0.85rem 1rem;
        font-size: 0.9rem;
        border: 1px solid #dbeafe;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .ann-status.success {
        border-color: #bbf7d0;
        background: #ecfdf5;
        color: #047857;
    }

    .ann-status.error {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    .ann-table-wrap {
        overflow: auto;
        border: 1px solid var(--ann-border);
        border-radius: 1rem;
    }

    .ann-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1080px;
    }

    .ann-table th,
    .ann-table td {
        padding: 0.9rem 0.85rem;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: top;
    }

    .ann-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 0.79rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        text-align: left;
    }

    .ann-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        border-radius: 999px;
        padding: 0.26rem 0.58rem;
        font-size: 0.72rem;
        font-weight: 800;
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    .ann-badge.warning {
        background: #fff7ed;
        border-color: #fed7aa;
        color: #c2410c;
    }

    .ann-badge.success {
        background: #ecfdf5;
        border-color: #bbf7d0;
        color: #047857;
    }

    .ann-badge.slate {
        background: #f8fafc;
        border-color: #d8e1ec;
        color: #334155;
    }

    .ann-row-actions,
    .ann-inline-forms {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
    }

    .ann-link-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.36rem 0.58rem;
        border-radius: 0.65rem;
        font-size: 0.75rem;
        font-weight: 800;
        border: 1px solid #d6deea;
        background: #fff;
        color: #334155;
        text-decoration: none;
    }

    .ann-link-btn.danger {
        color: #b91c1c;
        border-color: #fecaca;
        background: #fff5f5;
    }

    .ann-link-btn.primary {
        color: #1d4ed8;
        border-color: #bfdbfe;
        background: #eff6ff;
    }

    .ann-empty {
        border: 1px dashed #cbd5e1;
        border-radius: 1rem;
        padding: 2rem;
        text-align: center;
        color: #64748b;
        background: #f8fafc;
    }

    @media (max-width: 900px) {
        .ann-form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="ann-shell">
    <section class="ann-hero">
        <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
            <div>
                <h1><i class="fas fa-bullhorn mr-2"></i>Announcement Center</h1>
                <p>Publish promos, new-course callouts, feature updates, and maintenance notices across the landing and auth experience.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="ann-chip <?php echo $storageReady ? 'success' : ''; ?>">
                    <i class="fas <?php echo $storageReady ? 'fa-circle-check' : 'fa-triangle-exclamation'; ?>"></i>
                    <?php echo $storageReady ? 'Storage Ready' : 'Installer Required'; ?>
                </span>
                <span class="ann-chip">
                    <i class="fas fa-layer-group"></i>
                    <?php echo count($placementOptions); ?> placements
                </span>
                <span class="ann-chip">
                    <i class="fas fa-language"></i>
                    EN + AR fallback
                </span>
            </div>
        </div>
    </section>

    <section class="ann-card-grid">
        <article class="ann-card">
            <div class="ann-card-label">Active</div>
            <div class="ann-card-value"><?php echo (int) ($counts['active'] ?? 0); ?></div>
        </article>
        <article class="ann-card">
            <div class="ann-card-label">Scheduled</div>
            <div class="ann-card-value"><?php echo (int) ($counts['scheduled'] ?? 0); ?></div>
        </article>
        <article class="ann-card">
            <div class="ann-card-label">Drafts</div>
            <div class="ann-card-value"><?php echo (int) ($counts['drafts'] ?? 0); ?></div>
        </article>
        <article class="ann-card">
            <div class="ann-card-label">Archived / Expired</div>
            <div class="ann-card-value"><?php echo (int) ($counts['archived'] ?? 0); ?></div>
        </article>
        <article class="ann-card">
            <div class="ann-card-label">Total</div>
            <div class="ann-card-value"><?php echo (int) ($counts['total'] ?? 0); ?></div>
        </article>
    </section>

    <?php if (!$storageReady): ?>
        <div class="ann-status error">
            Announcement tables are not installed yet. Open <a href="database_updates.php"><strong>Database Updates</strong></a> and install the announcement storage package before using this workspace.
        </div>
    <?php endif; ?>

    <section class="ann-panel">
        <div class="ann-section-head">
            <div>
                <h2>Announcement Queue</h2>
                <p>Use the tabs to review current live messages, future schedules, drafts, and archived history.</p>
            </div>
        </div>

        <?php
        $bucketTabs = [
            'active' => ['label' => 'Active', 'count' => (int) ($counts['active'] ?? 0), 'icon' => 'fas fa-broadcast-tower'],
            'scheduled' => ['label' => 'Scheduled', 'count' => (int) ($counts['scheduled'] ?? 0), 'icon' => 'fas fa-calendar-day'],
            'drafts' => ['label' => 'Drafts', 'count' => (int) ($counts['drafts'] ?? 0), 'icon' => 'fas fa-file-lines'],
            'archived' => ['label' => 'Archived', 'count' => (int) ($counts['archived'] ?? 0), 'icon' => 'fas fa-box-archive'],
        ];
        ?>
        <nav class="ann-tabs mb-4">
            <?php foreach ($bucketTabs as $bucketKey => $bucketMeta): ?>
                <?php
                $tabFilters = $filters;
                $tabFilters['bucket'] = $bucketKey;
                $tabUrl = 'announcements.php?' . http_build_query(array_filter($tabFilters, function ($value) {
                    return $value !== '';
                }));
                ?>
                <a class="ann-tab <?php echo ($overview['filters']['bucket'] ?? 'active') === $bucketKey ? 'active' : ''; ?>" href="<?php echo ann_h($tabUrl); ?>">
                    <i class="<?php echo ann_h($bucketMeta['icon']); ?>"></i>
                    <?php echo ann_h($bucketMeta['label']); ?>
                    <span><?php echo (int) $bucketMeta['count']; ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <form method="get" class="ann-filters">
            <input type="hidden" name="bucket" value="<?php echo ann_h($overview['filters']['bucket'] ?? 'active'); ?>">
            <div class="ann-field">
                <label for="placement">Placement</label>
                <select id="placement" name="placement">
                    <option value="">All placements</option>
                    <?php foreach ($placementOptions as $placementKey => $placementMeta): ?>
                        <option value="<?php echo ann_h($placementKey); ?>" <?php echo ($overview['filters']['placement'] ?? '') === $placementKey ? 'selected' : ''; ?>>
                            <?php echo ann_h($placementMeta['label'] ?? $placementKey); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="ann-field">
                <label for="type">Type</label>
                <select id="type" name="type">
                    <option value="">All types</option>
                    <?php foreach ($typeOptions as $typeValue): ?>
                        <option value="<?php echo ann_h($typeValue); ?>" <?php echo ($overview['filters']['type'] ?? '') === $typeValue ? 'selected' : ''; ?>>
                            <?php echo ann_h(ucwords(str_replace('_', ' ', $typeValue))); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="ann-field">
                <label for="language">Language completeness</label>
                <select id="language" name="language">
                    <option value="">Any</option>
                    <option value="bilingual" <?php echo ($overview['filters']['language'] ?? '') === 'bilingual' ? 'selected' : ''; ?>>Bilingual</option>
                    <option value="missing_ar" <?php echo ($overview['filters']['language'] ?? '') === 'missing_ar' ? 'selected' : ''; ?>>Missing Arabic</option>
                    <option value="missing_en" <?php echo ($overview['filters']['language'] ?? '') === 'missing_en' ? 'selected' : ''; ?>>Missing English</option>
                </select>
            </div>
            <div class="ann-field">
                <label for="search">Search</label>
                <input id="search" type="text" name="search" value="<?php echo ann_h($overview['filters']['search'] ?? ''); ?>" placeholder="Slug, title, or body">
            </div>
            <div class="ann-field" style="justify-content:end;">
                <label>&nbsp;</label>
                <button type="submit" class="ann-btn ann-btn-secondary"><i class="fas fa-filter"></i>Apply filters</button>
            </div>
        </form>
    </section>

    <section class="ann-panel">
        <div class="ann-section-head">
            <div>
                <h2>Create or Edit Announcement</h2>
                <p>One bilingual content model powers landing banners, landing cards, and auth notices.</p>
            </div>
            <div class="ann-subtle">
                Absolute external CTA links are <?php echo empty($allowedExternalDomains) ? 'disabled right now' : 'allowed for: ' . ann_h(implode(', ', $allowedExternalDomains)); ?>.
            </div>
        </div>

        <div id="ann-status" class="ann-status hidden" aria-live="polite"></div>

        <form id="announcement-editor" method="post" data-ann-api data-ann-reload="true">
            <input type="hidden" name="action" value="announcement_create">
            <input type="hidden" name="announcement_id" value="">
            <input type="hidden" name="expected_updated_at" value="">

            <div class="ann-form-grid">
                <div class="ann-field" style="grid-column: span 3;">
                    <label for="ann-status-field">Status</label>
                    <select id="ann-status-field" name="status">
                        <option value="draft">Draft</option>
                        <option value="published">Published</option>
                        <option value="archived">Archived</option>
                    </select>
                </div>
                <div class="ann-field" style="grid-column: span 3;">
                    <label for="ann-type">Type</label>
                    <select id="ann-type" name="type">
                        <?php foreach ($typeOptions as $typeValue): ?>
                            <option value="<?php echo ann_h($typeValue); ?>"><?php echo ann_h(ucwords(str_replace('_', ' ', $typeValue))); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="ann-field" style="grid-column: span 3;">
                    <label for="ann-style">Style</label>
                    <select id="ann-style" name="style">
                        <?php foreach ($styleOptions as $styleValue): ?>
                            <option value="<?php echo ann_h($styleValue); ?>"><?php echo ann_h(ucwords($styleValue)); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="ann-field" style="grid-column: span 3;">
                    <label for="ann-icon">Icon</label>
                    <select id="ann-icon" name="icon">
                        <?php foreach ($iconOptions as $iconKey => $iconMeta): ?>
                            <option value="<?php echo ann_h($iconKey); ?>"><?php echo ann_h($iconMeta['label'] ?? $iconKey); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="ann-field" style="grid-column: span 4;">
                    <label for="ann-title-en">Title (English)</label>
                    <input id="ann-title-en" type="text" name="title_en" maxlength="180" placeholder="New premium course bundle">
                </div>
                <div class="ann-field" style="grid-column: span 4;">
                    <label for="ann-title-ar">Title (Arabic)</label>
                    <input id="ann-title-ar" type="text" name="title_ar" maxlength="180" placeholder="حزمة دورات جديدة">
                </div>
                <div class="ann-field" style="grid-column: span 4;">
                    <label for="ann-slug">Slug</label>
                    <input id="ann-slug" type="text" name="slug" maxlength="180" placeholder="optional-manual-slug">
                    <span class="ann-subtle">Leave blank to auto-generate from the title.</span>
                </div>

                <div class="ann-field" style="grid-column: span 6;">
                    <label for="ann-body-en">Body (English)</label>
                    <textarea id="ann-body-en" name="body_en" placeholder="Share the key value, timing, and any action you want the guest user to take."></textarea>
                </div>
                <div class="ann-field" style="grid-column: span 6;">
                    <label for="ann-body-ar">Body (Arabic)</label>
                    <textarea id="ann-body-ar" name="body_ar" placeholder="اكتب نص الإعلان والقيمة التي تريد توضيحها للزائر."></textarea>
                </div>

                <div class="ann-field" style="grid-column: span 3;">
                    <label for="ann-badge-en">Badge (English)</label>
                    <input id="ann-badge-en" type="text" name="badge_en" maxlength="60" placeholder="Limited Offer">
                </div>
                <div class="ann-field" style="grid-column: span 3;">
                    <label for="ann-badge-ar">Badge (Arabic)</label>
                    <input id="ann-badge-ar" type="text" name="badge_ar" maxlength="60" placeholder="عرض محدود">
                </div>
                <div class="ann-field" style="grid-column: span 3;">
                    <label for="ann-cta-en">CTA Label (English)</label>
                    <input id="ann-cta-en" type="text" name="cta_label_en" maxlength="80" placeholder="Create account">
                </div>
                <div class="ann-field" style="grid-column: span 3;">
                    <label for="ann-cta-ar">CTA Label (Arabic)</label>
                    <input id="ann-cta-ar" type="text" name="cta_label_ar" maxlength="80" placeholder="أنشئ حساباً">
                </div>

                <div class="ann-field" style="grid-column: span 4;">
                    <label for="ann-cta-url">CTA URL</label>
                    <input id="ann-cta-url" type="text" name="cta_url" maxlength="500" placeholder="auth/register.php or /EduBasic/auth/register.php">
                </div>
                <div class="ann-field" style="grid-column: span 2;">
                    <label for="ann-priority">Priority</label>
                    <input id="ann-priority" type="number" name="priority" min="0" max="100" value="50">
                </div>
                <div class="ann-field" style="grid-column: span 2;">
                    <label for="ann-dismiss-mode">Dismiss mode</label>
                    <select id="ann-dismiss-mode" name="dismiss_mode">
                        <?php foreach ($dismissOptions as $dismissValue): ?>
                            <option value="<?php echo ann_h($dismissValue); ?>"><?php echo ann_h(ucwords($dismissValue)); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="ann-field" style="grid-column: span 2;">
                    <label for="ann-dismiss-ttl">Dismiss TTL (days)</label>
                    <input id="ann-dismiss-ttl" type="number" name="dismiss_ttl_days" min="1" max="365" value="30">
                </div>
                <div class="ann-field" style="grid-column: span 2;">
                    <label class="inline-flex items-center gap-2 mt-7">
                        <input id="ann-is-pinned" type="checkbox" name="is_pinned" value="1">
                        <span>Pin this announcement</span>
                    </label>
                </div>

                <div class="ann-field" style="grid-column: span 3;">
                    <label for="ann-starts-at">Starts at</label>
                    <input id="ann-starts-at" type="datetime-local" name="starts_at">
                </div>
                <div class="ann-field" style="grid-column: span 3;">
                    <label for="ann-ends-at">Ends at</label>
                    <input id="ann-ends-at" type="datetime-local" name="ends_at">
                </div>

                <div class="ann-field" style="grid-column: span 12;">
                    <label>Placements</label>
                    <div class="ann-placement-grid">
                        <?php foreach ($placementOptions as $placementKey => $placementMeta): ?>
                            <div class="ann-placement-card" data-placement-card="<?php echo ann_h($placementKey); ?>">
                                <div class="flex items-start justify-between gap-3">
                                    <label class="inline-flex items-center gap-2 font-semibold text-slate-900">
                                        <input type="checkbox" name="placements[<?php echo ann_h($placementKey); ?>]" value="1" data-placement-toggle="<?php echo ann_h($placementKey); ?>">
                                        <span><?php echo ann_h($placementMeta['label'] ?? $placementKey); ?></span>
                                    </label>
                                    <span class="ann-badge slate">max <?php echo (int) ($placementMeta['limit'] ?? 0); ?></span>
                                </div>
                                <div class="ann-field mt-3">
                                    <label for="order-<?php echo ann_h($placementKey); ?>">Display order</label>
                                    <input id="order-<?php echo ann_h($placementKey); ?>" type="number" min="0" max="9999" value="10" name="placement_orders[<?php echo ann_h($placementKey); ?>]" data-placement-order="<?php echo ann_h($placementKey); ?>">
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <span class="ann-subtle">Use lower order numbers for earlier display inside the chosen placement.</span>
                </div>
            </div>

            <div class="ann-actions mt-4">
                <button type="submit" class="ann-btn ann-btn-primary"><i class="fas fa-floppy-disk"></i><span data-editor-submit-label>Save Announcement</span></button>
                <button type="button" id="announcement-editor-reset" class="ann-btn ann-btn-muted"><i class="fas fa-rotate-left"></i>Reset Form</button>
            </div>
        </form>
    </section>

    <section class="ann-panel">
        <div class="ann-section-head">
            <div>
                <h3>Live Preview</h3>
                <p>Preview the current form as a landing banner, landing card, or auth banner before publishing.</p>
            </div>
            <div class="ann-field" style="min-width:220px;">
                <label for="preview-mode">Preview mode</label>
                <select id="preview-mode">
                    <option value="landing_banner">Landing Banner</option>
                    <option value="landing_cards">Landing Card</option>
                    <option value="auth_banner">Auth Banner</option>
                </select>
            </div>
        </div>
        <div class="ann-preview-shell">
            <div class="ann-preview-stage">
                <div class="ann-preview-label">Preview</div>
                <div id="announcement-preview"></div>
            </div>
            <div class="ann-preview-stage">
                <div class="ann-preview-label">Guidance</div>
                <ul class="text-sm text-slate-600 space-y-3">
                    <li>Landing banners work best for urgent notices, maintenance, and pinned promos.</li>
                    <li>Landing cards are better for new courses, featured bundles, and feature releases.</li>
                    <li>Auth banners should stay compact and avoid long walls of text.</li>
                    <li>Publish only when at least one placement is selected and the schedule window is valid.</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="ann-panel">
        <div class="ann-section-head">
            <div>
                <h2>Managed Announcements</h2>
                <p>Use row actions for publish/unpublish, duplicate, archive, delete, and placement-specific ordering.</p>
            </div>
        </div>

        <?php if (empty($announcements)): ?>
            <div class="ann-empty">No announcements match the current filters.</div>
        <?php else: ?>
            <div class="ann-table-wrap">
                <table class="ann-table">
                    <thead>
                        <tr>
                            <th>Announcement</th>
                            <th>Placements</th>
                            <th>State</th>
                            <th>Schedule</th>
                            <th>Type & Style</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($announcements as $row): ?>
                            <?php
                            $announcementId = (int) ($row['id'] ?? 0);
                            $statusValue = strtolower((string) ($row['status'] ?? 'draft'));
                            $stateBucket = strtolower((string) ($row['state_bucket'] ?? 'active'));
                            $languageState = strtolower((string) ($row['language_state'] ?? ''));
                            $updatedAt = (string) ($row['updated_at'] ?? '');
                            ?>
                            <tr>
                                <td>
                                    <div class="font-bold text-slate-900"><?php echo ann_h($row['title_en'] ?: ($row['title_ar'] ?: 'Untitled')); ?></div>
                                    <div class="text-xs text-slate-500 mt-1">Slug: <?php echo ann_h($row['slug'] ?? ''); ?></div>
                                    <?php if (!empty($row['badge_en']) || !empty($row['badge_ar'])): ?>
                                        <div class="text-xs text-slate-500 mt-1">Badge: <?php echo ann_h($row['badge_en'] ?: $row['badge_ar']); ?></div>
                                    <?php endif; ?>
                                    <div class="flex flex-wrap gap-1 mt-2">
                                        <span class="ann-badge <?php echo $statusValue === 'published' ? 'success' : ($statusValue === 'draft' ? 'slate' : 'warning'); ?>">
                                            <?php echo ann_h(ucfirst($statusValue)); ?>
                                        </span>
                                        <span class="ann-badge slate"><?php echo ann_h(str_replace('_', ' ', $languageState ?: 'empty')); ?></span>
                                        <?php if ((int) ($row['is_pinned'] ?? 0) === 1): ?>
                                            <span class="ann-badge success"><i class="fas fa-thumbtack"></i>Pinned</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if (empty($row['placements'])): ?>
                                        <span class="ann-badge warning">No placement</span>
                                    <?php else: ?>
                                        <div class="space-y-2">
                                            <?php foreach ($row['placements'] as $placementKey => $placementMeta): ?>
                                                <div class="flex items-center justify-between gap-3">
                                                    <div>
                                                        <div class="font-semibold text-slate-900 text-sm"><?php echo ann_h($placementMeta['label'] ?? $placementKey); ?></div>
                                                        <div class="text-xs text-slate-500">Order: <?php echo (int) ($placementMeta['display_order'] ?? 0); ?></div>
                                                    </div>
                                                    <div class="ann-inline-forms">
                                                        <form method="post" data-ann-api data-ann-reload="true">
                                                            <input type="hidden" name="action" value="announcement_reorder">
                                                            <input type="hidden" name="announcement_id" value="<?php echo $announcementId; ?>">
                                                            <input type="hidden" name="placement_key" value="<?php echo ann_h($placementKey); ?>">
                                                            <input type="hidden" name="direction" value="up">
                                                            <button type="submit" class="ann-link-btn" title="Move up"><i class="fas fa-arrow-up"></i></button>
                                                        </form>
                                                        <form method="post" data-ann-api data-ann-reload="true">
                                                            <input type="hidden" name="action" value="announcement_reorder">
                                                            <input type="hidden" name="announcement_id" value="<?php echo $announcementId; ?>">
                                                            <input type="hidden" name="placement_key" value="<?php echo ann_h($placementKey); ?>">
                                                            <input type="hidden" name="direction" value="down">
                                                            <button type="submit" class="ann-link-btn" title="Move down"><i class="fas fa-arrow-down"></i></button>
                                                        </form>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="font-semibold text-slate-900"><?php echo ann_h(ucfirst($stateBucket)); ?></div>
                                    <div class="text-xs text-slate-500 mt-1">
                                        Priority <?php echo (int) ($row['priority'] ?? 0); ?>,
                                        dismiss <?php echo ann_h($row['dismiss_mode'] ?? 'none'); ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-sm text-slate-800">Start: <?php echo ann_h(ann_fmt_datetime($row['starts_at'] ?? null)); ?></div>
                                    <div class="text-sm text-slate-800 mt-1">End: <?php echo ann_h(ann_fmt_datetime($row['ends_at'] ?? null)); ?></div>
                                    <div class="text-xs text-slate-500 mt-2">Updated: <?php echo ann_h(ann_fmt_datetime($row['updated_at'] ?? null)); ?></div>
                                </td>
                                <td>
                                    <div class="font-semibold text-slate-900"><?php echo ann_h(ucwords(str_replace('_', ' ', (string) ($row['type'] ?? 'general')))); ?></div>
                                    <div class="text-sm text-slate-500 mt-1"><?php echo ann_h(ucfirst((string) ($row['style'] ?? 'info'))); ?></div>
                                    <div class="text-xs text-slate-500 mt-2">
                                        CTA: <?php echo !empty($row['cta_url']) ? ann_h($row['cta_url']) : 'None'; ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="ann-row-actions">
                                        <button type="button" class="ann-link-btn primary" data-edit-announcement-id="<?php echo $announcementId; ?>">
                                            <i class="fas fa-pen"></i>Edit
                                        </button>

                                        <form method="post" data-ann-api data-ann-reload="true">
                                            <input type="hidden" name="action" value="announcement_duplicate">
                                            <input type="hidden" name="announcement_id" value="<?php echo $announcementId; ?>">
                                            <button type="submit" class="ann-link-btn"><i class="fas fa-copy"></i>Duplicate</button>
                                        </form>

                                        <?php if ($statusValue === 'published'): ?>
                                            <form method="post" data-ann-api data-ann-reload="true">
                                                <input type="hidden" name="action" value="announcement_publish">
                                                <input type="hidden" name="announcement_id" value="<?php echo $announcementId; ?>">
                                                <input type="hidden" name="target_status" value="draft">
                                                <input type="hidden" name="expected_updated_at" value="<?php echo ann_h($updatedAt); ?>">
                                                <button type="submit" class="ann-link-btn"><i class="fas fa-eye-slash"></i>Unpublish</button>
                                            </form>
                                        <?php else: ?>
                                            <form method="post" data-ann-api data-ann-reload="true">
                                                <input type="hidden" name="action" value="announcement_publish">
                                                <input type="hidden" name="announcement_id" value="<?php echo $announcementId; ?>">
                                                <input type="hidden" name="target_status" value="published">
                                                <input type="hidden" name="expected_updated_at" value="<?php echo ann_h($updatedAt); ?>">
                                                <button type="submit" class="ann-link-btn primary"><i class="fas fa-paper-plane"></i>Publish</button>
                                            </form>
                                        <?php endif; ?>

                                        <?php if ($statusValue !== 'archived'): ?>
                                            <form method="post" data-ann-api data-ann-reload="true" data-confirm="Archive this announcement?">
                                                <input type="hidden" name="action" value="announcement_archive">
                                                <input type="hidden" name="announcement_id" value="<?php echo $announcementId; ?>">
                                                <input type="hidden" name="expected_updated_at" value="<?php echo ann_h($updatedAt); ?>">
                                                <button type="submit" class="ann-link-btn"><i class="fas fa-box-archive"></i>Archive</button>
                                            </form>
                                        <?php endif; ?>

                                        <form method="post" data-ann-api data-ann-reload="true" data-confirm="Delete this announcement? Published announcements must be archived first.">
                                            <input type="hidden" name="action" value="announcement_delete">
                                            <input type="hidden" name="announcement_id" value="<?php echo $announcementId; ?>">
                                            <input type="hidden" name="expected_updated_at" value="<?php echo ann_h($updatedAt); ?>">
                                            <button type="submit" class="ann-link-btn danger"><i class="fas fa-trash"></i>Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>

<script id="announcement-records-json" type="application/json"><?php echo $announcementRecordsJson; ?></script>

<script>
    (function () {
        const apiEndpoint = 'announcements_api.php';
        const statusEl = document.getElementById('ann-status');
        const editorForm = document.getElementById('announcement-editor');
        const previewMode = document.getElementById('preview-mode');
        const previewContainer = document.getElementById('announcement-preview');
        const resetButton = document.getElementById('announcement-editor-reset');
        const submitLabel = document.querySelector('[data-editor-submit-label]');
        const placementCards = document.querySelectorAll('[data-placement-card]');
        const recordsScript = document.getElementById('announcement-records-json');

        const iconMap = <?php echo json_encode(array_map(function ($meta) {
            return $meta['class'] ?? 'fas fa-bullhorn';
        }, $iconOptions), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
        let announcementRecords = {};

        try {
            const parsedRecords = JSON.parse(recordsScript?.textContent || '[]');
            if (Array.isArray(parsedRecords)) {
                parsedRecords.forEach(function (record) {
                    const id = String(record?.id || '');
                    if (id !== '') {
                        announcementRecords[id] = record;
                    }
                });
            }
        } catch (_) {
            announcementRecords = {};
        }

        function setStatus(kind, message) {
            if (!statusEl) return;
            statusEl.classList.remove('hidden', 'success', 'error');
            if (kind === 'success') statusEl.classList.add('success');
            if (kind === 'error') statusEl.classList.add('error');
            statusEl.textContent = message;
        }

        function clearStatus() {
            if (!statusEl) return;
            statusEl.classList.add('hidden');
            statusEl.classList.remove('success', 'error');
            statusEl.textContent = '';
        }

        function buildIdempotencyKey(action) {
            try {
                if (window.crypto && typeof window.crypto.randomUUID === 'function') {
                    return action + '-' + window.crypto.randomUUID();
                }
            } catch (_) { }
            return action + '-' + Date.now() + '-' + Math.floor(Math.random() * 1000000);
        }

        function togglePlacementCards() {
            placementCards.forEach(function (card) {
                const key = card.getAttribute('data-placement-card');
                const toggle = editorForm.querySelector('[data-placement-toggle="' + key + '"]');
                const orderInput = editorForm.querySelector('[data-placement-order="' + key + '"]');
                const active = !!toggle?.checked;
                card.classList.toggle('active', active);
                if (orderInput) {
                    orderInput.disabled = !active;
                }
            });
        }

        function getEditorData() {
            return {
                type: editorForm.querySelector('[name="type"]')?.value || 'general',
                style: editorForm.querySelector('[name="style"]')?.value || 'info',
                icon: editorForm.querySelector('[name="icon"]')?.value || 'bullhorn',
                titleEn: editorForm.querySelector('[name="title_en"]')?.value.trim() || '',
                titleAr: editorForm.querySelector('[name="title_ar"]')?.value.trim() || '',
                bodyEn: editorForm.querySelector('[name="body_en"]')?.value.trim() || '',
                bodyAr: editorForm.querySelector('[name="body_ar"]')?.value.trim() || '',
                badgeEn: editorForm.querySelector('[name="badge_en"]')?.value.trim() || '',
                badgeAr: editorForm.querySelector('[name="badge_ar"]')?.value.trim() || '',
                ctaEn: editorForm.querySelector('[name="cta_label_en"]')?.value.trim() || '',
                ctaAr: editorForm.querySelector('[name="cta_label_ar"]')?.value.trim() || '',
                ctaUrl: editorForm.querySelector('[name="cta_url"]')?.value.trim() || '',
                isPinned: !!editorForm.querySelector('[name="is_pinned"]')?.checked,
            };
        }

        function escapeHtml(value) {
            return String(value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function renderPreview() {
            if (!previewContainer) return;
            const mode = previewMode?.value || 'landing_banner';
            const data = getEditorData();
            const iconClass = iconMap[data.icon] || 'fas fa-bullhorn';
            const title = data.titleEn || data.titleAr || 'Announcement title';
            const body = data.bodyEn || data.bodyAr || 'Preview the public message here.';
            const badge = data.badgeEn || data.badgeAr || '';
            const ctaLabel = data.ctaEn || data.ctaAr || '';

            const toneMap = {
                info: {
                    shell: 'from-sky-50 to-white border-sky-200 text-slate-900',
                    accent: 'bg-sky-100 text-sky-700',
                    badge: 'bg-sky-600 text-white'
                },
                success: {
                    shell: 'from-emerald-50 to-white border-emerald-200 text-slate-900',
                    accent: 'bg-emerald-100 text-emerald-700',
                    badge: 'bg-emerald-600 text-white'
                },
                warning: {
                    shell: 'from-amber-50 to-white border-amber-200 text-slate-900',
                    accent: 'bg-amber-100 text-amber-700',
                    badge: 'bg-amber-500 text-white'
                },
                highlight: {
                    shell: 'from-indigo-50 via-white to-fuchsia-50 border-indigo-200 text-slate-900',
                    accent: 'bg-indigo-100 text-indigo-700',
                    badge: 'bg-fuchsia-600 text-white'
                }
            };
            const tone = toneMap[data.style] || toneMap.info;

            if (mode === 'landing_cards') {
                previewContainer.innerHTML = `
                    <article class="rounded-3xl border bg-gradient-to-br ${tone.shell} p-5 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <div class="w-11 h-11 rounded-2xl ${tone.accent} flex items-center justify-center text-lg">
                                <i class="${escapeHtml(iconClass)}"></i>
                            </div>
                            ${badge ? `<span class="inline-flex rounded-full px-3 py-1 text-[11px] font-extrabold uppercase tracking-[0.12em] ${tone.badge}">${escapeHtml(badge)}</span>` : ''}
                        </div>
                        <div class="mt-4">
                            <div class="text-lg font-extrabold text-slate-900">${escapeHtml(title)}</div>
                            <p class="mt-2 text-sm leading-6 text-slate-600">${escapeHtml(body)}</p>
                        </div>
                        <div class="mt-4 flex items-center justify-between gap-3">
                            <span class="text-xs font-semibold text-slate-500">${data.isPinned ? 'Pinned announcement' : 'Card announcement'}</span>
                            ${ctaLabel ? `<span class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-bold text-slate-800">${escapeHtml(ctaLabel)}<i class="fas fa-arrow-right text-[10px]"></i></span>` : ''}
                        </div>
                    </article>
                `;
                return;
            }

            if (mode === 'auth_banner') {
                previewContainer.innerHTML = `
                    <article class="rounded-2xl border bg-gradient-to-r ${tone.shell} px-4 py-4 shadow-sm">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 w-10 h-10 rounded-2xl ${tone.accent} flex items-center justify-center text-base">
                                <i class="${escapeHtml(iconClass)}"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-bold text-slate-900">${escapeHtml(title)}</span>
                                    ${badge ? `<span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-[0.14em] ${tone.badge}">${escapeHtml(badge)}</span>` : ''}
                                </div>
                                <p class="mt-1 text-sm text-slate-600">${escapeHtml(body)}</p>
                                ${ctaLabel ? `<div class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-slate-900">${escapeHtml(ctaLabel)}<i class="fas fa-arrow-right text-xs"></i></div>` : ''}
                            </div>
                        </div>
                    </article>
                `;
                return;
            }

            previewContainer.innerHTML = `
                <article class="rounded-2xl border bg-gradient-to-r ${tone.shell} px-5 py-4 shadow-sm">
                    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 w-10 h-10 rounded-2xl ${tone.accent} flex items-center justify-center text-base">
                                <i class="${escapeHtml(iconClass)}"></i>
                            </div>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-bold text-slate-900">${escapeHtml(title)}</span>
                                    ${badge ? `<span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-[0.14em] ${tone.badge}">${escapeHtml(badge)}</span>` : ''}
                                    ${data.isPinned ? '<span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-[0.14em] bg-slate-900 text-white">Pinned</span>' : ''}
                                </div>
                                <p class="mt-1 text-sm text-slate-600">${escapeHtml(body)}</p>
                            </div>
                        </div>
                        ${ctaLabel ? `<div class="inline-flex items-center justify-center rounded-full bg-slate-900 px-4 py-2 text-sm font-bold text-white">${escapeHtml(ctaLabel)}</div>` : ''}
                    </div>
                </article>
            `;
        }

        function resetEditor() {
            if (!editorForm) return;
            editorForm.reset();
            editorForm.querySelector('[name="action"]').value = 'announcement_create';
            editorForm.querySelector('[name="announcement_id"]').value = '';
            editorForm.querySelector('[name="expected_updated_at"]').value = '';
            if (submitLabel) {
                submitLabel.textContent = 'Save Announcement';
            }
            clearStatus();
            togglePlacementCards();
            renderPreview();
        }

        function populateEditor(record) {
            if (!editorForm || !record) return;
            editorForm.querySelector('[name="action"]').value = 'announcement_update';
            editorForm.querySelector('[name="announcement_id"]').value = record.id || '';
            editorForm.querySelector('[name="expected_updated_at"]').value = record.updated_at || '';

            const fields = [
                'slug', 'status', 'type', 'style', 'dismiss_mode', 'title_en', 'title_ar',
                'body_en', 'body_ar', 'badge_en', 'badge_ar', 'cta_label_en', 'cta_label_ar',
                'cta_url', 'icon', 'priority', 'dismiss_ttl_days'
            ];
            fields.forEach(function (field) {
                const input = editorForm.querySelector('[name="' + field + '"]');
                if (input) {
                    input.value = record[field] ?? (field === 'priority' ? 50 : '');
                }
            });

            editorForm.querySelector('[name="starts_at"]').value = record.starts_at ? record.starts_at.replace(' ', 'T').slice(0, 16) : '';
            editorForm.querySelector('[name="ends_at"]').value = record.ends_at ? record.ends_at.replace(' ', 'T').slice(0, 16) : '';
            const pinnedInput = editorForm.querySelector('[name="is_pinned"]');
            if (pinnedInput) {
                pinnedInput.checked = Number(record.is_pinned || 0) === 1;
            }

            Object.keys(<?php echo json_encode($placementOptions, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>).forEach(function (placementKey) {
                const toggle = editorForm.querySelector('[data-placement-toggle="' + placementKey + '"]');
                const orderInput = editorForm.querySelector('[data-placement-order="' + placementKey + '"]');
                const placementMeta = record.placements && record.placements[placementKey] ? record.placements[placementKey] : null;
                if (toggle) {
                    toggle.checked = !!placementMeta;
                }
                if (orderInput) {
                    orderInput.value = placementMeta && placementMeta.display_order !== undefined ? placementMeta.display_order : 10;
                }
            });

            if (submitLabel) {
                submitLabel.textContent = 'Update Announcement';
            }

            togglePlacementCards();
            renderPreview();
            clearStatus();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        document.addEventListener('click', function (event) {
            const editButton = event.target.closest('[data-edit-announcement-id]');
            if (!editButton) {
                return;
            }

            const recordId = String(editButton.getAttribute('data-edit-announcement-id') || '');
            if (!recordId || !announcementRecords[recordId]) {
                setStatus('error', 'The selected announcement record is unavailable. Refresh and try again.');
                return;
            }

            try {
                populateEditor(announcementRecords[recordId]);
            } catch (_) {
                setStatus('error', 'Failed to load the selected announcement into the editor.');
            }
        });

        document.addEventListener('change', function (event) {
            if (event.target.matches('[data-placement-toggle]') || event.target.matches('#preview-mode') || (editorForm && editorForm.contains(event.target))) {
                togglePlacementCards();
                renderPreview();
            }
        });

        document.addEventListener('input', function (event) {
            if (editorForm && editorForm.contains(event.target)) {
                renderPreview();
            }
        });

        document.addEventListener('submit', async function (event) {
            const form = event.target;
            if (!form || !form.matches('form[data-ann-api]')) {
                return;
            }

            event.preventDefault();

            const confirmText = form.getAttribute('data-confirm');
            if (confirmText && !window.confirm(confirmText)) {
                return;
            }

            const submitButton = form.querySelector('button[type="submit"], input[type="submit"]');
            if (submitButton) {
                submitButton.disabled = true;
            }

            const formData = new FormData(form);
            const action = (formData.get('action') || '').toString().trim();
            if (!action) {
                setStatus('error', 'Missing action.');
                if (submitButton) submitButton.disabled = false;
                return;
            }

            if (!formData.get('csrf_token')) {
                const metaToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                if (metaToken) {
                    formData.set('csrf_token', metaToken);
                }
            }

            const idempotencyKey = buildIdempotencyKey(action);
            formData.set('idempotency_key', idempotencyKey);

            try {
                setStatus('', 'Processing...');
                const response = await fetch(apiEndpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-Idempotency-Key': idempotencyKey
                    },
                    body: new URLSearchParams(formData).toString()
                });

                const payload = await response.json().catch(function () {
                    return { success: false, error: 'Invalid API response.' };
                });

                if (!payload.success) {
                    setStatus('error', payload.error || 'Action failed.');
                    if (submitButton) submitButton.disabled = false;
                    return;
                }

                setStatus('success', payload?.data?.result?.message || 'Action completed successfully.');
                const shouldReload = (form.getAttribute('data-ann-reload') || 'true').toLowerCase() !== 'false';
                if (shouldReload) {
                    window.setTimeout(function () {
                        window.location.reload();
                    }, 450);
                } else if (submitButton) {
                    submitButton.disabled = false;
                }
            } catch (_) {
                setStatus('error', 'Network error while calling the announcement API.');
                if (submitButton) submitButton.disabled = false;
            }
        });

        resetButton?.addEventListener('click', resetEditor);

        togglePlacementCards();
        renderPreview();
    })();
</script>

<?php require_once '../includes/footer.php'; ?>
