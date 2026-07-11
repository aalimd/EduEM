<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once '../bootstrap.php';
requireLoginAndRole('admin');

require_once '../includes/audit_log.php';
require_once '../includes/services/database_update_service.php';

$pageTitle = 'Database Updates';
$currentUser = getCurrentUser();
$service = new DatabaseUpdateService();

if (!ob_get_level()) {
    ob_start();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = (string) ($_POST['csrf_token'] ?? '');
    if (!validateCSRFToken($token)) {
        $_SESSION['db_updates_flash'] = [
            'type' => 'error',
            'message' => 'Security validation failed. Please refresh the page and try again.',
        ];

        if (ob_get_level()) {
            ob_end_clean();
        }

        header('Location: database_updates.php');
        exit;
    }

    $action = trim((string) ($_POST['action'] ?? ''));
    $packageId = trim((string) ($_POST['package_id'] ?? ''));

    try {
        if ($action === 'apply_all') {
            $result = $service->applyAllPending();
            AuditLog::logSystemAction('database_updates_apply_all', $currentUser['id'] ?? null, [
                'success' => (bool) ($result['success'] ?? false),
                'details' => $result['details'] ?? [],
            ]);
        } elseif ($action === 'apply_package' && $packageId !== '') {
            $result = $service->applyPackage($packageId);
            AuditLog::logSystemAction('database_update_apply_package', $currentUser['id'] ?? null, [
                'package_id' => $packageId,
                'success' => (bool) ($result['success'] ?? false),
                'details' => $result['details'] ?? [],
            ]);
        } else {
            $result = [
                'success' => false,
                'message' => 'Invalid update action.',
                'details' => [],
            ];
        }
    } catch (Throwable $e) {
        $result = [
            'success' => false,
            'message' => 'Database update action failed unexpectedly.',
            'details' => [
                'error' => $e->getMessage(),
            ],
        ];

        AuditLog::logSystemAction('database_update_apply_exception', $currentUser['id'] ?? null, [
            'action' => $action,
            'package_id' => $packageId,
            'error' => $e->getMessage(),
        ]);
    }

    $_SESSION['db_updates_flash'] = [
        'type' => !empty($result['success']) ? 'success' : 'error',
        'message' => (string) ($result['message'] ?? ''),
        'details' => $result['details'] ?? [],
    ];

    if (ob_get_level()) {
        ob_end_clean();
    }

    header('Location: database_updates.php');
    exit;
}

$overview = $service->getOverview();
$packages = $overview['packages'] ?? [];
$pendingCount = (int) ($overview['pending_count'] ?? 0);
$installedCount = (int) ($overview['installed_count'] ?? 0);
$flash = $_SESSION['db_updates_flash'] ?? null;
unset($_SESSION['db_updates_flash']);

if (!function_exists('dbu_h')) {
    function dbu_h($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

require_once '../includes/header.php';
?>

<style>
    :root {
        --dbu-surface: #ffffff;
        --dbu-border: #d8e1ec;
        --dbu-text: #0f172a;
        --dbu-muted: #64748b;
        --dbu-shadow: 0 20px 45px rgba(15, 23, 42, 0.12);
    }

    .dbu-shell {
        max-width: 1450px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .dbu-hero {
        position: relative;
        overflow: hidden;
        border-radius: 1.1rem;
        padding: 1.45rem;
        color: #e2e8f0;
        border: 1px solid rgba(148, 163, 184, 0.28);
        background:
            radial-gradient(circle at 92% -4%, rgba(16, 185, 129, 0.24), transparent 34%),
            radial-gradient(circle at 3% 105%, rgba(59, 130, 246, 0.18), transparent 38%),
            linear-gradient(135deg, #0f172a 0%, #0f766e 48%, #059669 100%);
        box-shadow: var(--dbu-shadow);
    }

    .dbu-hero h1 {
        margin: 0;
        color: #fff;
        font-size: 1.62rem;
        font-weight: 800;
    }

    .dbu-hero p {
        margin: 0.35rem 0 0;
        color: #d7f7ee;
        max-width: 900px;
    }

    .dbu-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        border-radius: 999px;
        padding: 0.35rem 0.72rem;
        font-size: 0.76rem;
        font-weight: 700;
        border: 1px solid rgba(220, 252, 231, 0.25);
        background: rgba(15, 23, 42, 0.26);
    }

    .dbu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 0.85rem;
    }

    .dbu-card,
    .dbu-panel,
    .dbu-package {
        background: var(--dbu-surface);
        border: 1px solid var(--dbu-border);
        border-radius: 1rem;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.07);
    }

    .dbu-card {
        padding: 1rem;
    }

    .dbu-card-label {
        font-size: 0.78rem;
        color: var(--dbu-muted);
        text-transform: uppercase;
        letter-spacing: 0.08em;
        font-weight: 800;
    }

    .dbu-card-value {
        margin-top: 0.45rem;
        font-size: 1.8rem;
        font-weight: 800;
        color: var(--dbu-text);
    }

    .dbu-panel {
        padding: 1rem;
    }

    .dbu-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .dbu-head h2 {
        margin: 0;
        font-size: 1.08rem;
        font-weight: 800;
        color: var(--dbu-text);
    }

    .dbu-head p {
        margin: 0.22rem 0 0;
        color: var(--dbu-muted);
    }

    .dbu-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    .dbu-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        border-radius: 0.9rem;
        padding: 0.8rem 1.05rem;
        font-size: 0.92rem;
        font-weight: 800;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #0f172a;
        text-decoration: none;
    }

    .dbu-btn.primary {
        border-color: rgba(5, 150, 105, 0.22);
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        color: #fff;
        box-shadow: 0 16px 34px rgba(5, 150, 105, 0.22);
    }

    .dbu-btn:disabled {
        cursor: not-allowed;
        opacity: 0.65;
        box-shadow: none;
    }

    .dbu-flash {
        border-radius: 1rem;
        padding: 1rem 1.1rem;
        border: 1px solid;
    }

    .dbu-flash.success {
        background: #ecfdf5;
        border-color: #a7f3d0;
        color: #065f46;
    }

    .dbu-flash.error {
        background: #fef2f2;
        border-color: #fecaca;
        color: #991b1b;
    }

    .dbu-flash h3 {
        margin: 0 0 0.35rem;
        font-size: 1rem;
        font-weight: 800;
    }

    .dbu-flash ul {
        margin: 0.45rem 0 0;
        padding-left: 1.2rem;
    }

    .dbu-package-list {
        display: grid;
        gap: 0.95rem;
    }

    .dbu-package {
        padding: 1rem;
    }

    .dbu-package-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 0.85rem;
    }

    .dbu-package h3 {
        margin: 0;
        color: var(--dbu-text);
        font-size: 1.02rem;
        font-weight: 800;
    }

    .dbu-package p {
        margin: 0.25rem 0 0;
        color: var(--dbu-muted);
        line-height: 1.55;
    }

    .dbu-status {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        border-radius: 999px;
        padding: 0.42rem 0.75rem;
        font-size: 0.78rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .dbu-status.installed {
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }

    .dbu-status.pending {
        background: #fffbeb;
        color: #b45309;
        border: 1px solid #fcd34d;
    }

    .dbu-summary {
        margin: 0;
        color: #1e293b;
        font-weight: 600;
    }

    .dbu-details {
        display: grid;
        gap: 0.8rem;
        margin-top: 0.9rem;
    }

    .dbu-list,
    .dbu-code-list {
        margin: 0;
        padding-left: 1.2rem;
        color: #334155;
    }

    .dbu-code-list code {
        color: #0f172a;
        font-size: 0.88rem;
    }

    .dbu-output {
        border-radius: 0.9rem;
        background: #0f172a;
        color: #dbeafe;
        padding: 0.9rem 1rem;
        font-size: 0.86rem;
        white-space: pre-wrap;
        overflow-x: auto;
    }

    .dbu-package-actions {
        margin-top: 0.95rem;
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    @media (max-width: 768px) {
        .dbu-package-head,
        .dbu-head {
            flex-direction: column;
        }

        .dbu-btn,
        .dbu-actions form {
            width: 100%;
        }

        .dbu-actions {
            width: 100%;
        }
    }
</style>

<div class="dbu-shell">
    <section class="dbu-hero">
        <div class="dbu-chip">
            <i class="fas fa-database"></i>
            <span><?php echo $pendingCount > 0 ? $pendingCount . ' update package(s) need attention' : 'Database schema is aligned'; ?></span>
        </div>
        <h1 class="mt-3">Database Updates</h1>
        <p>Use this page to detect and install missing database tables, columns, and queued SQL patches for new features. It only runs registered internal updates and re-checks the schema automatically.</p>
    </section>

    <section class="dbu-grid">
        <article class="dbu-card">
            <div class="dbu-card-label">Pending</div>
            <div class="dbu-card-value"><?php echo $pendingCount; ?></div>
        </article>
        <article class="dbu-card">
            <div class="dbu-card-label">Installed</div>
            <div class="dbu-card-value"><?php echo $installedCount; ?></div>
        </article>
        <article class="dbu-card">
            <div class="dbu-card-label">Packages</div>
            <div class="dbu-card-value"><?php echo count($packages); ?></div>
        </article>
        <article class="dbu-card">
            <div class="dbu-card-label">Last Check</div>
            <div class="dbu-card-value" style="font-size:1.05rem;"><?php echo dbu_h((string) ($overview['generated_at'] ?? '-')); ?></div>
        </article>
    </section>

    <?php if (is_array($flash) && !empty($flash['message'])): ?>
        <section class="dbu-flash <?php echo ($flash['type'] ?? 'success') === 'success' ? 'success' : 'error'; ?>">
            <h3><?php echo ($flash['type'] ?? 'success') === 'success' ? 'Update completed' : 'Update failed'; ?></h3>
            <div><?php echo dbu_h((string) $flash['message']); ?></div>
            <?php if (!empty($flash['details']) && is_array($flash['details'])): ?>
                <ul>
                    <?php foreach ($flash['details'] as $key => $value): ?>
                        <li>
                            <?php if (is_array($value)): ?>
                                <?php echo dbu_h((string) $key); ?>:
                                <?php echo dbu_h(json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: ''); ?>
                            <?php else: ?>
                                <?php echo dbu_h((string) $key . ': ' . (string) $value); ?>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <section class="dbu-panel">
        <div class="dbu-head">
            <div>
                <h2>Recommended Actions</h2>
                <p>The page automatically checks registered feature installers and queued SQL patch files. Use “Apply all pending” for the safest one-click sync.</p>
            </div>
            <div class="dbu-actions">
                <form method="post">
                    <?php echo csrfTokenField(); ?>
                    <input type="hidden" name="action" value="apply_all">
                    <button type="submit" class="dbu-btn primary" <?php echo $pendingCount === 0 ? 'disabled' : ''; ?>>
                        <i class="fas fa-wand-magic-sparkles"></i>
                        <span>Apply All Pending</span>
                    </button>
                </form>
                <a class="dbu-btn" href="database_updates.php">
                    <i class="fas fa-rotate-right"></i>
                    <span>Refresh Check</span>
                </a>
            </div>
        </div>
    </section>

    <section class="dbu-panel">
        <div class="dbu-head">
            <div>
                <h2>Detected Update Packages</h2>
                <p>Each package verifies the required schema for a feature area. Missing items are listed before you run the installer.</p>
            </div>
        </div>

        <div class="dbu-package-list">
            <?php foreach ($packages as $package): ?>
                <?php
                $packageId = (string) ($package['id'] ?? '');
                $status = (string) ($package['status'] ?? 'installed');
                $missingItems = $package['missing_items'] ?? [];
                $details = $package['details'] ?? [];
                $isPending = $status === 'pending';
                ?>
                <article class="dbu-package">
                    <div class="dbu-package-head">
                        <div>
                            <h3><?php echo dbu_h((string) ($package['title'] ?? 'Database package')); ?></h3>
                            <p><?php echo dbu_h((string) ($package['description'] ?? '')); ?></p>
                        </div>
                        <span class="dbu-status <?php echo $isPending ? 'pending' : 'installed'; ?>">
                            <i class="fas <?php echo $isPending ? 'fa-triangle-exclamation' : 'fa-circle-check'; ?>"></i>
                            <?php echo $isPending ? 'Pending' : 'Installed'; ?>
                        </span>
                    </div>

                    <p class="dbu-summary"><?php echo dbu_h((string) ($package['summary'] ?? '')); ?></p>

                    <div class="dbu-details">
                        <?php if (!empty($missingItems) && is_array($missingItems)): ?>
                            <div>
                                <strong>Missing items</strong>
                                <ul class="dbu-list">
                                    <?php foreach ($missingItems as $item): ?>
                                        <li><?php echo dbu_h((string) $item); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <?php if ($packageId === 'sql_updates' && !empty($details['pending_files'])): ?>
                            <div>
                                <strong>Pending SQL files</strong>
                                <ul class="dbu-code-list">
                                    <?php foreach ((array) $details['pending_files'] as $file): ?>
                                        <li><code><?php echo dbu_h((string) $file); ?></code></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php elseif ($packageId === 'sql_updates' && !empty($details['available_files'])): ?>
                            <div>
                                <strong>Tracked SQL files</strong>
                                <ul class="dbu-code-list">
                                    <?php foreach ((array) $details['available_files'] as $file): ?>
                                        <li><code><?php echo dbu_h((string) $file); ?></code></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="dbu-package-actions">
                        <form method="post">
                            <?php echo csrfTokenField(); ?>
                            <input type="hidden" name="action" value="apply_package">
                            <input type="hidden" name="package_id" value="<?php echo dbu_h($packageId); ?>">
                            <button type="submit" class="dbu-btn <?php echo $isPending ? 'primary' : ''; ?>">
                                <i class="fas <?php echo $isPending ? 'fa-download' : 'fa-rotate-right'; ?>"></i>
                                <span><?php echo dbu_h((string) ($package['action_label'] ?? 'Apply')); ?></span>
                            </button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<?php require_once '../includes/footer.php'; ?>
