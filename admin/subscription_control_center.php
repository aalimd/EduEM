<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Subscription Control Center
 * Phase 1: unified read-only view for plans, subscriptions, payments, and registrations.
 */

require_once '../bootstrap.php';
requireLoginAndRole('admin');

// Allow include-only control_center fragments for this request.
if (!defined('SUBSCRIPTION_CONTROL_CONTEXT')) {
    define('SUBSCRIPTION_CONTROL_CONTEXT', true);
}

require_once '../includes/services/subscription_control_service.php';

$pageTitle = 'Subscription Control Center';
$service = new SubscriptionControlService();
$service->ensureFeatureFlagSetting();

$featureEnabled = $service->isControlCenterEnabled();
$previewMode = !$featureEnabled;

$availableTabs = [
    'plans' => [
        'label' => 'Plans',
        'icon' => 'fas fa-crown',
        'file' => 'tab_plans.php'
    ],
    'course_matrix' => [
        'label' => 'Course Matrix',
        'icon' => 'fas fa-th',
        'file' => 'tab_course_matrix.php'
    ],
    'subscriptions' => [
        'label' => 'Subscriptions',
        'icon' => 'fas fa-id-card',
        'file' => 'tab_subscriptions.php'
    ],
    'payments' => [
        'label' => 'Payments',
        'icon' => 'fas fa-money-check-dollar',
        'file' => 'tab_payments.php'
    ],
    'promotions' => [
        'label' => 'Promo Codes',
        'icon' => 'fas fa-ticket-alt',
        'file' => 'tab_promotions.php'
    ],
    'registrations' => [
        'label' => 'Registrations',
        'icon' => 'fas fa-user-check',
        'file' => 'tab_registrations.php'
    ],
    'audit' => [
        'label' => 'Audit',
        'icon' => 'fas fa-clock-rotate-left',
        'file' => 'tab_audit.php'
    ],
];

$activeTab = strtolower(trim((string) ($_GET['tab'] ?? 'plans')));
if (!isset($availableTabs[$activeTab])) {
    $activeTab = 'plans';
}

$selectedPlanId = (int) ($_GET['plan_id'] ?? 0);
$overview = $service->getDashboardSnapshot();
$plansForFilter = $service->getPlanOptions();
$tabFile = __DIR__ . '/control_center/' . $availableTabs[$activeTab]['file'];

$metricCards = [
    [
        'label' => 'Plans',
        'value' => (int) ($overview['total_plans'] ?? 0),
        'icon' => 'fas fa-layer-group',
        'tone' => 'indigo'
    ],
    [
        'label' => 'Active Subs',
        'value' => (int) ($overview['active_subscriptions'] ?? 0),
        'icon' => 'fas fa-id-card',
        'tone' => 'emerald'
    ],
    [
        'label' => 'Expiring (7d)',
        'value' => (int) ($overview['expiring_soon_subscriptions'] ?? 0),
        'icon' => 'fas fa-hourglass-half',
        'tone' => 'amber'
    ],
    [
        'label' => 'Pending Payments',
        'value' => (int) ($overview['pending_payments'] ?? 0),
        'icon' => 'fas fa-money-check-dollar',
        'tone' => 'sky'
    ],
    [
        'label' => 'Pending Registrations',
        'value' => (int) ($overview['pending_registrations'] ?? 0),
        'icon' => 'fas fa-user-clock',
        'tone' => 'violet'
    ],
    [
        'label' => 'Activation Queue',
        'value' => (int) ($overview['activation_queue'] ?? 0),
        'icon' => 'fas fa-users-gear',
        'tone' => 'rose'
    ],
    [
        'label' => 'Non-Compliant',
        'value' => (int) ($overview['non_compliant_active_students'] ?? 0),
        'icon' => 'fas fa-shield-exclamation',
        'tone' => 'red'
    ],
    [
        'label' => 'Active Plans',
        'value' => (int) ($overview['active_plans'] ?? 0),
        'icon' => 'fas fa-circle-check',
        'tone' => 'teal'
    ],
];

if (!function_exists('cc_h')) {
    function cc_h($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('cc_fmt_datetime')) {
    function cc_fmt_datetime($value)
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

if (!function_exists('cc_fmt_date')) {
    function cc_fmt_date($value)
    {
        if (!$value) {
            return '-';
        }
        $timestamp = strtotime((string) $value);
        if ($timestamp === false) {
            return '-';
        }
        return date('M j, Y', $timestamp);
    }
}

require_once '../includes/header.php';
?>

<style>
    :root {
        --cc-surface: #ffffff;
        --cc-border: #dbe5f1;
        --cc-text: #0f172a;
        --cc-muted: #64748b;
        --cc-shadow: 0 18px 35px rgba(15, 23, 42, 0.16);
    }

    .cc-shell {
        display: flex;
        flex-direction: column;
        gap: 1.1rem;
        max-width: 1480px;
        margin: 0 auto;
    }

    .cc-head {
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(circle at 90% -10%, rgba(59, 130, 246, 0.32), transparent 42%),
            radial-gradient(circle at 10% 115%, rgba(16, 185, 129, 0.18), transparent 42%),
            linear-gradient(135deg, #0b1327 0%, #162746 48%, #1e2f4f 100%);
        color: #e2e8f0;
        border-radius: 1rem;
        padding: 1.35rem;
        border: 1px solid rgba(148, 163, 184, 0.28);
        box-shadow: var(--cc-shadow);
    }

    .cc-head::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(105deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0));
        pointer-events: none;
    }

    .cc-head h1 {
        margin: 0;
        font-size: 1.48rem;
        font-weight: 800;
        letter-spacing: 0.01em;
        color: #ffffff;
    }

    .cc-head p {
        margin-top: 0.35rem;
        color: #d6e0ef;
        font-size: 0.95rem;
    }

    .cc-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.35rem 0.72rem;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 600;
        border: 1px solid rgba(148, 163, 184, 0.45);
        background: rgba(15, 23, 42, 0.42);
        color: #e2e8f0;
    }

    .cc-chip.live {
        background: rgba(16, 185, 129, 0.15);
        border-color: rgba(16, 185, 129, 0.35);
        color: #d1fae5;
    }

    .cc-chip.preview {
        background: rgba(245, 158, 11, 0.15);
        border-color: rgba(245, 158, 11, 0.4);
        color: #fef3c7;
    }

    .cc-overview-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
        gap: 0.8rem;
    }

    .cc-overview-card {
        background: var(--cc-surface);
        border: 1px solid var(--cc-border);
        border-radius: 0.82rem;
        padding: 0.95rem;
    }

    .cc-overview-card.kpi {
        position: relative;
        border-top: 3px solid #64748b;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.1);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .cc-overview-card.kpi:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 24px rgba(15, 23, 42, 0.16);
    }

    .cc-overview-card.kpi.indigo {
        border-top-color: #6366f1;
    }

    .cc-overview-card.kpi.emerald {
        border-top-color: #10b981;
    }

    .cc-overview-card.kpi.amber {
        border-top-color: #f59e0b;
    }

    .cc-overview-card.kpi.sky {
        border-top-color: #0ea5e9;
    }

    .cc-overview-card.kpi.violet {
        border-top-color: #8b5cf6;
    }

    .cc-overview-card.kpi.rose {
        border-top-color: #f43f5e;
    }

    .cc-overview-card.kpi.red {
        border-top-color: #ef4444;
    }

    .cc-overview-card.kpi.teal {
        border-top-color: #14b8a6;
    }

    .cc-overview-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
    }

    .cc-overview-top i {
        width: 1.65rem;
        height: 1.65rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 0.45rem;
        background: #f1f5f9;
        color: #334155;
        font-size: 0.8rem;
    }

    .cc-overview-label {
        color: #64748b;
        font-size: 0.69rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        font-weight: 700;
    }

    .cc-overview-value {
        margin-top: 0.38rem;
        font-size: 1.55rem;
        font-weight: 800;
        color: #0f172a;
    }

    .cc-action-block {
        background: rgba(255, 255, 255, 0.96);
        border: 1px solid var(--cc-border);
        border-radius: 0.86rem;
        padding: 0.78rem 0.86rem;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.08);
    }

    .cc-block-title {
        font-size: 0.73rem;
        font-weight: 700;
        letter-spacing: 0.09em;
        text-transform: uppercase;
        color: #64748b;
        margin-bottom: 0.55rem;
    }

    .cc-tab-nav {
        display: flex;
        flex-wrap: wrap;
        gap: 0.55rem;
    }

    .cc-tab-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.58rem 0.92rem;
        border-radius: 0.68rem;
        border: 1px solid #c7d3e3;
        background: #f8fafc;
        color: #334155;
        font-size: 0.83rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.18s ease;
    }

    .cc-tab-link:hover {
        border-color: #7f9ec3;
        color: #0f172a;
        background: #eef4fb;
    }

    .cc-tab-link.active {
        background: linear-gradient(135deg, #10223f 0%, #1d3762 100%);
        border-color: #223f6f;
        color: #ffffff;
        box-shadow: 0 10px 20px rgba(16, 34, 63, 0.24);
    }

    .cc-panel {
        background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
        border: 1px solid var(--cc-border);
        border-radius: 1rem;
        padding: 1rem 1.05rem;
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.14);
    }

    .cc-alert {
        border-radius: 0.75rem;
        border: 1px solid #fcd34d;
        background: #fffbeb;
        color: #92400e;
        padding: 0.78rem 0.88rem;
        font-size: 0.87rem;
    }

    .cc-links {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .cc-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.38rem;
        border: 1px solid #c7d3e3;
        border-radius: 0.62rem;
        padding: 0.4rem 0.72rem;
        text-decoration: none;
        color: #27364d;
        background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
        font-size: 0.78rem;
        font-weight: 700;
        line-height: 1;
        min-height: 2rem;
        transition: 0.18s ease;
        cursor: pointer;
    }

    .cc-link:hover {
        background: #eef4fb;
        border-color: #91a9c7;
        color: #0f172a;
        transform: translateY(-1px);
    }

    .cc-link:disabled {
        opacity: 0.55;
        cursor: not-allowed;
        transform: none;
    }

    .cc-table-wrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 0.82rem;
        background: #ffffff;
    }

    .cc-table {
        width: 100%;
        border-collapse: collapse;
    }

    .cc-table th,
    .cc-table td {
        border-bottom: 1px solid #e2e8f0;
        padding: 0.62rem 0.62rem;
        text-align: left;
        vertical-align: top;
        font-size: 0.83rem;
    }

    .cc-table th {
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        font-size: 0.7rem;
        font-weight: 700;
        background: #f2f6fb;
        position: sticky;
        top: 0;
        z-index: 1;
    }

    .cc-table tbody tr:hover {
        background: #f8fbff;
    }

    .cc-badge {
        display: inline-block;
        border-radius: 999px;
        padding: 0.2rem 0.55rem;
        font-size: 0.69rem;
        font-weight: 700;
    }

    .cc-badge-success {
        background: #dcfce7;
        color: #166534;
    }

    .cc-badge-muted {
        background: #e2e8f0;
        color: #334155;
    }

    .cc-badge-warning {
        background: #fef3c7;
        color: #92400e;
    }

    .cc-badge-danger {
        background: #fee2e2;
        color: #991b1b;
    }

    .cc-status {
        border-radius: 0.8rem;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #334155;
        padding: 0.72rem 0.88rem;
        font-size: 0.86rem;
    }

    .cc-status.success {
        border-color: #86efac;
        background: #f0fdf4;
        color: #166534;
    }

    .cc-status.error {
        border-color: #fca5a5;
        background: #fef2f2;
        color: #991b1b;
    }

    .cc-shell input[type="text"],
    .cc-shell input[type="number"],
    .cc-shell input[type="date"],
    .cc-shell select,
    .cc-shell textarea {
        border: 1px solid #c8d4e4;
        border-radius: 0.58rem;
        color: var(--cc-text);
        background: #ffffff;
        transition: 0.16s ease;
    }

    .cc-shell input[type="text"]:focus,
    .cc-shell input[type="number"]:focus,
    .cc-shell input[type="date"]:focus,
    .cc-shell select:focus,
    .cc-shell textarea:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
    }

    @media (max-width: 900px) {
        .cc-head {
            padding: 1.05rem;
        }

        .cc-overview-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .cc-tab-link {
            flex: 1 1 calc(50% - 0.4rem);
            justify-content: center;
        }
    }

    @media (max-width: 640px) {
        .cc-shell {
            gap: 0.85rem;
        }

        .cc-overview-grid {
            grid-template-columns: 1fr;
        }

        .cc-overview-value {
            font-size: 1.4rem;
        }
    }
</style>

<div class="cc-shell">
    <section class="cc-head">
        <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
            <div>
                <h1><i class="fas fa-layer-group mr-2"></i>Subscription Control Center</h1>
                <p>One admin workspace for plans, subscriptions, registrations, and related controls.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="cc-chip <?php echo $featureEnabled ? 'live' : 'preview'; ?>">
                    <i class="fas <?php echo $featureEnabled ? 'fa-shield-alt' : 'fa-flask'; ?>"></i>
                    <?php echo $featureEnabled ? 'Live Mode Enabled' : 'Preview Mode (Read-only)'; ?>
                </span>
                <span class="cc-chip">
                    <i class="fas fa-rotate"></i>
                    <?php echo cc_h(cc_fmt_datetime($overview['last_refreshed_at'] ?? null)); ?>
                </span>
            </div>
        </div>
    </section>

    <?php if ($previewMode): ?>
        <div class="cc-alert">
            Feature flag <code>subscription_control_center_enabled</code> is OFF. This page is active in preview mode for safe QA.
        </div>
    <?php endif; ?>

    <div class="cc-action-block">
        <div class="cc-block-title">Control Mode</div>
        <form method="post" data-cc-api data-cc-reload="true" class="inline-flex">
            <input type="hidden" name="action" value="control_center_toggle">
            <input type="hidden" name="enabled" value="<?php echo $previewMode ? '1' : '0'; ?>">
            <button type="submit" class="cc-link"
                data-confirm="<?php echo $previewMode ? 'Enable live mode for control center writes?' : 'Disable live mode and return to preview mode?'; ?>">
                <i class="fas <?php echo $previewMode ? 'fa-toggle-on' : 'fa-toggle-off'; ?>"></i>
                <?php echo $previewMode ? 'Enable Live Mode' : 'Switch To Preview Mode'; ?>
            </button>
        </form>
    </div>

    <div id="cc-global-status" class="cc-status hidden" aria-live="polite"></div>

    <section class="cc-overview-grid">
        <?php foreach ($metricCards as $metric): ?>
            <article class="cc-overview-card kpi <?php echo cc_h($metric['tone'] ?? 'indigo'); ?>">
                <div class="cc-overview-top">
                    <div class="cc-overview-label"><?php echo cc_h($metric['label'] ?? 'Metric'); ?></div>
                    <i class="<?php echo cc_h($metric['icon'] ?? 'fas fa-chart-bar'); ?>"></i>
                </div>
                <div class="cc-overview-value"><?php echo (int) ($metric['value'] ?? 0); ?></div>
            </article>
        <?php endforeach; ?>
    </section>

    <section class="cc-action-block">
        <div class="cc-block-title">Legacy Quick Links</div>
        <div class="cc-links">
            <a class="cc-link" href="subscriptions.php"><i class="fas fa-crown"></i>Legacy Subscriptions</a>
            <a class="cc-link" href="course_plan_assignment.php"><i class="fas fa-th-large"></i>Legacy Course Matrix</a>
            <a class="cc-link" href="payment_center.php"><i class="fas fa-receipt"></i>Payments Center</a>
            <a class="cc-link" href="user_activation.php"><i class="fas fa-user-shield"></i>User Activation</a>
            <a class="cc-link" href="audit_logs.php"><i class="fas fa-history"></i>Audit Logs</a>
        </div>
    </section>

    <section class="cc-action-block">
        <div class="cc-block-title">Workspace Tabs</div>
        <nav class="cc-tab-nav">
            <?php foreach ($availableTabs as $key => $tabMeta): ?>
                <?php
                $tabParams = ['tab' => $key];
                if ($key === 'course_matrix' && $selectedPlanId > 0) {
                    $tabParams['plan_id'] = $selectedPlanId;
                }
                $tabUrl = 'subscription_control_center.php?' . http_build_query($tabParams);
                ?>
                <a class="cc-tab-link <?php echo $activeTab === $key ? 'active' : ''; ?>" href="<?php echo cc_h($tabUrl); ?>">
                    <i class="<?php echo cc_h($tabMeta['icon']); ?>"></i>
                    <?php echo cc_h($tabMeta['label']); ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </section>

    <section class="cc-panel">
        <?php if (is_file($tabFile)): ?>
            <?php require $tabFile; ?>
        <?php else: ?>
            <div class="cc-alert">Tab module is missing: <?php echo cc_h($availableTabs[$activeTab]['file']); ?></div>
        <?php endif; ?>
    </section>
</div>

<script>
    (function () {
        const statusEl = document.getElementById('cc-global-status');
        const apiEndpoint = 'subscription_control_api.php';
        const previewMode = <?php echo $previewMode ? 'true' : 'false'; ?>;

        function setStatus(kind, message) {
            if (!statusEl) return;
            statusEl.classList.remove('hidden', 'success', 'error');
            if (kind === 'success') statusEl.classList.add('success');
            if (kind === 'error') statusEl.classList.add('error');
            statusEl.textContent = message;
        }

        function buildIdempotencyKey(action) {
            try {
                if (window.crypto && typeof window.crypto.randomUUID === 'function') {
                    return action + '-' + window.crypto.randomUUID();
                }
            } catch (_) { }
            return action + '-' + Date.now() + '-' + Math.floor(Math.random() * 1000000);
        }

        document.addEventListener('submit', async function (event) {
            const form = event.target;
            if (!form || !form.matches('form[data-cc-api]')) {
                return;
            }

            event.preventDefault();

            const confirmText = form.getAttribute('data-confirm');
            if (confirmText && !window.confirm(confirmText)) {
                return;
            }

            const submitButton = form.querySelector('button[type="submit"],input[type="submit"]');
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

            if (previewMode && action !== 'control_center_toggle') {
                setStatus('error', 'Write actions are disabled in preview mode. Enable live mode first.');
                if (submitButton) submitButton.disabled = false;
                return;
            }

            const params = new URLSearchParams();
            formData.forEach((value, key) => {
                params.append(key, value);
            });

            if (!params.get('csrf_token')) {
                const metaToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                if (metaToken) {
                    params.set('csrf_token', metaToken);
                }
            }

            const idempotencyKey = buildIdempotencyKey(action);
            params.set('idempotency_key', idempotencyKey);

            try {
                setStatus('', 'Processing...');
                const response = await fetch(apiEndpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-Idempotency-Key': idempotencyKey
                    },
                    body: params.toString()
                });

                const payload = await response.json().catch(function () {
                    return { success: false, error: 'Invalid API response.' };
                });

                if (!payload.success) {
                    setStatus('error', payload.error || 'Action failed.');
                    if (submitButton) submitButton.disabled = false;
                    return;
                }

                const message = payload?.data?.result?.message || 'Action completed successfully.';
                setStatus('success', message);

                const shouldReload = (form.getAttribute('data-cc-reload') || 'true').toLowerCase() !== 'false';
                if (shouldReload) {
                    window.setTimeout(function () {
                        window.location.reload();
                    }, 450);
                } else if (submitButton) {
                    submitButton.disabled = false;
                }
            } catch (error) {
                setStatus('error', 'Network error while calling control center API.');
                if (submitButton) submitButton.disabled = false;
            }
        });
    })();
</script>

<?php require_once '../includes/footer.php'; ?>
