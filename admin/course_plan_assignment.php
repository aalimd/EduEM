<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Course Plan Assignment Management  
 * Admin interface for assigning courses to subscription plans
 * Enhanced with bulk actions, search, and filters
 */

require_once '../includes/auth.php';
checkRole('admin');

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$pageTitle = 'Course Plan Assignment';
require_once '../includes/subscription_functions.php';
require_once '../includes/header.php';
require_once '../includes/audit_log.php';

$plans = getSubscriptionPlans(true);
$csrfToken = generateCSRFToken();
$message = '';
$error = '';
$activeTab = $_GET['tab'] ?? 'course';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedToken = $_POST['csrf_token'] ?? '';
    if (!validateCSRFToken($postedToken)) {
        $error = 'Security validation failed. Please try again.';
    } elseif (isset($_POST['action'])) {
        try {
            $activeTab = 'plan';
            switch ($_POST['action']) {
                case 'set_permission':
                    $courseId = (int) $_POST['course_id'];
                    $planId = (int) $_POST['plan_id'];
                    $permissionType = $_POST['permission_type'] ?? 'inherit';
                    if (setCoursePlanPermission($courseId, $planId, $permissionType)) {
                        $message = 'Course permission updated successfully.';
                        AuditLog::log('subscription', 'plan_course_permission_update', $_SESSION['user_id'] ?? null, 'course_subscription_permissions', null, [
                            'plan_id' => $planId,
                            'course_id' => $courseId,
                            'access_type' => $permissionType
                        ]);
                    } else {
                        $error = 'Failed to update course permission.';
                    }
                    break;
                case 'bulk_update':
                    $planId = (int) $_POST['plan_id'];
                    $coursePermissions = [];
                    if (isset($_POST['course_permissions']) && is_array($_POST['course_permissions'])) {
                        $coursePermissions = $_POST['course_permissions'];
                    }
                    if (bulkSetCoursePermissions($planId, $coursePermissions)) {
                        $message = 'Bulk permissions updated successfully.';
                        $mode = isset($coursePermissions['all']) ? 'all' : 'selected';
                        AuditLog::log('subscription', 'plan_course_permissions_bulk_update', $_SESSION['user_id'] ?? null, 'course_subscription_permissions', null, [
                            'plan_id' => $planId,
                            'mode' => $mode,
                            'count' => $mode === 'all' ? null : count($coursePermissions)
                        ]);
                    } else {
                        $error = 'Failed to update bulk permissions.';
                    }
                    break;
                case 'copy_permissions':
                    $fromPlanId = (int) $_POST['from_plan_id'];
                    $toPlanId = (int) $_POST['to_plan_id'];
                    if ($fromPlanId !== $toPlanId && copyCoursePermissions($fromPlanId, $toPlanId)) {
                        $message = 'Permissions copied successfully.';
                        AuditLog::log('subscription', 'plan_course_permissions_copy', $_SESSION['user_id'] ?? null, 'course_subscription_permissions', null, [
                            'from_plan_id' => $fromPlanId,
                            'to_plan_id' => $toPlanId
                        ]);
                    } else {
                        $error = 'Failed to copy permissions.';
                    }
                    break;
            }
        } catch (Exception $e) {
            $error = ($e instanceof PDOException)
                ? 'Database operation failed. Please try again.'
                : ('Error: ' . $e->getMessage());
            error_log("course_plan_assignment error: " . $e->getMessage());
        }
    }
}

$selectedPlanId = isset($_GET['plan_id']) ? (int) $_GET['plan_id'] : (int) ($_POST['plan_id'] ?? 0);
if (!$selectedPlanId && !empty($plans)) {
    $selectedPlanId = $plans[0]['id'];
}

$selectedPlan = null;
$planCourses = [];
$permissionStats = [];
if ($selectedPlanId) {
    $selectedPlan = getSubscriptionPlan($selectedPlanId);
    $planCourses = getPlanAccessibleCourses($selectedPlanId);
    $permissionStats = getCoursePermissionStats($selectedPlanId);
}

// Get unique categories for filter
$db = getDB();
$categoriesStmt = $db->query("SELECT DISTINCT category FROM courses WHERE is_active = 1 AND category IS NOT NULL AND category != '' ORDER BY category");
$categories = $categoriesStmt->fetchAll(PDO::FETCH_COLUMN);
?>

<style>
    /* Course Plan Assignment Styles */
    .cpa-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 1.5rem;
    }

    .cpa-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid var(--border-color, #e5e7eb);
    }

    .cpa-header h1 {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text-primary, #1f2937);
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin: 0;
    }

    .cpa-header h1 i {
        color: #8b5cf6;
    }

    .cpa-header p {
        color: var(--text-secondary, #6b7280);
        margin: 0.25rem 0 0 0;
        font-size: 0.95rem;
    }

    .cpa-actions {
        display: flex;
        gap: 0.75rem;
    }

    .cpa-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1.25rem;
        font-size: 0.875rem;
        font-weight: 500;
        border-radius: 0.5rem;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
    }

    .cpa-btn-secondary {
        background: var(--bg-tertiary, #f3f4f6);
        color: var(--text-primary, #374151);
        border: 1px solid var(--border-color, #d1d5db);
    }

    .cpa-btn-secondary:hover {
        background: var(--bg-hover, #e5e7eb);
        color: var(--text-primary, #374151);
    }

    .cpa-btn-primary {
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        color: white;
    }

    .cpa-btn-primary:hover {
        background: linear-gradient(135deg, #7c3aed, #6d28d9);
        color: white;
    }

    .cpa-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    /* Stats */
    .cpa-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .cpa-stat-card {
        background: var(--bg-primary, #fff);
        border-radius: 0.75rem;
        padding: 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        border: 1px solid var(--border-color, #e5e7eb);
    }

    .cpa-stat-icon {
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .cpa-stat-icon.green {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
    }

    .cpa-stat-icon.purple {
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        color: white;
    }

    .cpa-stat-icon.blue {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
    }

    .cpa-stat-icon.orange {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
    }

    .cpa-stat-info h3 {
        font-size: 0.7rem;
        font-weight: 500;
        color: var(--text-secondary, #6b7280);
        margin: 0;
        text-transform: uppercase;
    }

    .cpa-stat-info .value {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary, #1f2937);
    }

    /* Toolbar */
    .cpa-toolbar {
        background: var(--bg-primary, #fff);
        border-radius: 0.75rem;
        padding: 1rem;
        margin-bottom: 1rem;
        border: 1px solid var(--border-color, #e5e7eb);
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        align-items: center;
    }

    .cpa-search {
        flex: 1;
        min-width: 200px;
        position: relative;
    }

    .cpa-search i {
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-tertiary, #9ca3af);
    }

    .cpa-search input {
        width: 100%;
        padding: 0.5rem 0.75rem 0.5rem 2.25rem;
        border: 1px solid var(--border-color, #d1d5db);
        border-radius: 0.5rem;
        font-size: 0.875rem;
        background: var(--bg-primary, #fff);
        color: var(--text-primary, #1f2937);
    }

    .cpa-search input:focus {
        outline: none;
        border-color: #8b5cf6;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
    }

    .cpa-filter select {
        padding: 0.5rem 2rem 0.5rem 0.75rem;
        border: 1px solid var(--border-color, #d1d5db);
        border-radius: 0.5rem;
        font-size: 0.875rem;
        background: var(--bg-primary, #fff);
        color: var(--text-primary, #1f2937);
        cursor: pointer;
    }

    .cpa-quick-actions {
        background: var(--bg-primary, #fff);
        border-radius: 0.75rem;
        padding: 0.75rem 1rem;
        margin-bottom: 1rem;
        border: 1px solid var(--border-color, #e5e7eb);
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        align-items: center;
    }

    .cpa-quick-title {
        font-weight: 600;
        color: var(--text-primary, #1f2937);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        margin-right: 0.5rem;
    }

    .cpa-quick-actions select {
        padding: 0.5rem 2rem 0.5rem 0.75rem;
        border: 1px solid var(--border-color, #d1d5db);
        border-radius: 0.5rem;
        font-size: 0.875rem;
        background: var(--bg-primary, #fff);
        color: var(--text-primary, #1f2937);
        cursor: pointer;
    }

    .cpa-btn-sm {
        padding: 0.5rem 0.9rem;
        font-size: 0.8rem;
    }

    /* Bulk Actions Bar */
    .cpa-bulk-bar {
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        border-radius: 0.75rem;
        padding: 0.75rem 1rem;
        margin-bottom: 1rem;
        display: none;
        align-items: center;
        gap: 1rem;
        color: white;
        flex-wrap: wrap;
    }

    .cpa-bulk-bar.show {
        display: flex;
    }

    .cpa-bulk-count {
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .cpa-bulk-actions {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
        margin-left: auto;
    }

    .cpa-bulk-btn {
        padding: 0.375rem 0.75rem;
        border-radius: 0.375rem;
        font-size: 0.8rem;
        font-weight: 500;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        transition: all 0.15s;
    }

    .cpa-bulk-btn.white {
        background: white;
        color: #7c3aed;
    }

    .cpa-bulk-btn.white:hover {
        background: #f3f4f6;
    }

    .cpa-bulk-btn.green {
        background: #10b981;
        color: white;
    }

    .cpa-bulk-btn.green:hover {
        background: #059669;
    }

    .cpa-bulk-btn.red {
        background: #ef4444;
        color: white;
    }

    .cpa-bulk-btn.red:hover {
        background: #dc2626;
    }

    .cpa-bulk-btn.outline {
        background: transparent;
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.5);
    }

    .cpa-bulk-btn.outline:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    /* Table */
    .cpa-table-wrapper {
        background: var(--bg-primary, #fff);
        border-radius: 0.75rem;
        overflow: hidden;
        border: 1px solid var(--border-color, #e5e7eb);
    }

    .cpa-table-scroll {
        overflow-x: auto;
    }

    .cpa-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .cpa-table thead {
        background: var(--bg-secondary, #f9fafb);
    }

    .cpa-table th {
        padding: 0.75rem;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--text-secondary, #6b7280);
        text-align: center;
        border-bottom: 2px solid var(--border-color, #e5e7eb);
        white-space: nowrap;
    }

    .cpa-table th:first-child {
        text-align: left;
        position: sticky;
        left: 0;
        background: var(--bg-secondary, #f9fafb);
        z-index: 10;
        min-width: 300px;
    }

    .cpa-table tbody tr {
        transition: background 0.15s ease;
    }

    .cpa-table tbody tr:hover {
        background: var(--bg-hover, rgba(139, 92, 246, 0.05));
    }

    .cpa-table tbody tr.is-free {
        background: rgba(16, 185, 129, 0.1);
    }

    .cpa-table tbody tr.is-free:hover {
        background: rgba(16, 185, 129, 0.15);
    }

    .cpa-table tbody tr.selected {
        background: rgba(139, 92, 246, 0.15) !important;
    }

    .cpa-table td {
        padding: 0.75rem;
        text-align: center;
        border-bottom: 1px solid var(--border-color, #e5e7eb);
        vertical-align: middle;
    }

    .cpa-table td:first-child {
        text-align: left;
        position: sticky;
        left: 0;
        background: inherit;
        z-index: 5;
    }

    /* Checkbox */
    .cpa-checkbox {
        width: 18px;
        height: 18px;
        border: 2px solid var(--border-color, #d1d5db);
        border-radius: 4px;
        cursor: pointer;
        appearance: none;
        background: var(--bg-primary, #fff);
        transition: all 0.15s;
        vertical-align: middle;
    }

    .cpa-checkbox:checked {
        background: #8b5cf6;
        border-color: #8b5cf6;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='white' viewBox='0 0 24 24'%3E%3Cpath d='M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z'/%3E%3C/svg%3E");
        background-size: 14px;
        background-position: center;
        background-repeat: no-repeat;
    }

    /* Course Cell */
    .cpa-course {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .cpa-course-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #8b5cf6, #ec4899);
        color: white;
        font-size: 0.875rem;
        flex-shrink: 0;
    }

    .cpa-course-title {
        font-weight: 600;
        color: var(--text-primary, #1f2937);
        font-size: 0.875rem;
    }

    .cpa-course-category {
        font-size: 0.75rem;
        color: var(--text-secondary, #6b7280);
    }

    /* Toggle */
    .cpa-toggle {
        position: relative;
        display: inline-flex;
        align-items: center;
        cursor: pointer;
    }

    .cpa-toggle input {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    }

    .cpa-toggle-track {
        width: 40px;
        height: 22px;
        background: var(--bg-tertiary, #d1d5db);
        border-radius: 11px;
        position: relative;
        transition: background 0.25s ease;
    }

    .cpa-toggle-track::after {
        content: '';
        position: absolute;
        top: 2px;
        left: 2px;
        width: 18px;
        height: 18px;
        background: white;
        border-radius: 50%;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        transition: transform 0.25s ease;
    }

    .cpa-toggle input:checked+.cpa-toggle-track {
        background: linear-gradient(135deg, #10b981, #059669);
    }

    .cpa-toggle input:checked+.cpa-toggle-track::after {
        transform: translateX(18px);
    }

    .cpa-toggle.purple input:checked+.cpa-toggle-track {
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
    }

    .cpa-toggle.deny .cpa-toggle-track {
        background: linear-gradient(135deg, #ef4444, #dc2626);
    }

    .cpa-toggle.disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }

    .cpa-select {
        width: 100%;
        min-width: 90px;
        padding: 6px 8px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        background: #fff;
        font-size: 0.875rem;
    }

    .cpa-select.allow {
        background: #ecfdf5;
        border-color: #a7f3d0;
        color: #065f46;
    }

    .cpa-select.deny {
        background: #fef2f2;
        border-color: #fecaca;
        color: #991b1b;
    }

    .cpa-select.inherit {
        background: #f9fafb;
        border-color: #e5e7eb;
        color: #374151;
    }

    .cpa-select:disabled {
        background: #f3f4f6;
        color: #9ca3af;
    }

    .cpa-tabs {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1.25rem;
    }

    .cpa-tab {
        padding: 0.5rem 0.9rem;
        border-radius: 0.5rem;
        border: 1px solid var(--border-color, #d1d5db);
        background: var(--bg-tertiary, #f3f4f6);
        color: var(--text-primary, #374151);
        font-size: 0.875rem;
        cursor: pointer;
    }

    .cpa-tab.active {
        background: #8b5cf6;
        color: #fff;
        border-color: #8b5cf6;
    }

    .cpa-hidden {
        display: none;
    }

    /* Plan Header */
    .cpa-plan-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.125rem;
    }

    .cpa-plan-name {
        font-weight: 600;
        color: var(--text-primary, #374151);
        font-size: 0.75rem;
    }

    .cpa-plan-price {
        font-size: 0.65rem;
        color: var(--text-tertiary, #9ca3af);
        background: var(--bg-tertiary, #f3f4f6);
        padding: 0.125rem 0.375rem;
        border-radius: 0.75rem;
    }

    /* States */
    .cpa-loading,
    .cpa-empty {
        padding: 3rem 2rem;
        text-align: center;
        color: var(--text-secondary, #6b7280);
    }

    .cpa-loading i,
    .cpa-empty i {
        font-size: 2rem;
        margin-bottom: 0.75rem;
        display: block;
    }

    .cpa-loading i {
        color: #8b5cf6;
    }

    /* Toast */
    .cpa-toast {
        position: fixed;
        bottom: 1.5rem;
        right: 1.5rem;
        padding: 0.75rem 1.25rem;
        border-radius: 0.5rem;
        color: white;
        font-weight: 500;
        font-size: 0.875rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        z-index: 9999;
        animation: cpaSlideIn 0.3s ease;
    }

    .cpa-toast.success {
        background: linear-gradient(135deg, #10b981, #059669);
    }

    .cpa-toast.error {
        background: linear-gradient(135deg, #ef4444, #dc2626);
    }

    .cpa-toast.fade-out {
        animation: cpaSlideOut 0.3s ease forwards;
    }

    @keyframes cpaSlideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }

        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes cpaSlideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }

        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }

    /* Progress indicator */
    .cpa-progress {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: rgba(139, 92, 246, 0.2);
        z-index: 9999;
        display: none;
    }

    .cpa-progress.show {
        display: block;
    }

    .cpa-progress-bar {
        height: 100%;
        background: linear-gradient(90deg, #8b5cf6, #ec4899);
        width: 0%;
        transition: width 0.3s ease;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .cpa-container {
            padding: 1rem;
        }

        .cpa-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .cpa-header h1 {
            font-size: 1.25rem;
        }

        .cpa-toolbar {
            flex-direction: column;
        }

        .cpa-search {
            width: 100%;
        }

        .cpa-bulk-bar {
            flex-direction: column;
            text-align: center;
        }

        .cpa-bulk-actions {
            margin-left: 0;
            justify-content: center;
        }

        .cpa-quick-actions {
            flex-direction: column;
            align-items: stretch;
        }
    }
</style>

<div class="cpa-progress" id="progress">
    <div class="cpa-progress-bar" id="progress-bar"></div>
</div>

<div class="cpa-container">
    <div class="cpa-header">
        <div>
            <h1><i class="fas fa-book-open"></i> Course Plan Assignment</h1>
            <p>Select multiple courses to manage their plan assignments at once</p>
        </div>
        <div class="cpa-actions">
            <a href="subscriptions.php" class="cpa-btn cpa-btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
            <button onclick="loadCourseAssignments()" class="cpa-btn cpa-btn-primary"><i class="fas fa-sync-alt"></i>
                Refresh</button>
        </div>
    </div>

    <div class="cpa-tabs">
        <button class="cpa-tab <?php echo $activeTab === 'course' ? 'active' : ''; ?>" onclick="switchTab('course')">By
            Course</button>
        <button class="cpa-tab <?php echo $activeTab === 'plan' ? 'active' : ''; ?>" onclick="switchTab('plan')">By
            Plan</button>
    </div>

    <div id="tab-course" class="<?php echo $activeTab === 'course' ? '' : 'cpa-hidden'; ?>">
        <div class="cpa-stats">
            <div class="cpa-stat-card">
                <div class="cpa-stat-icon green"><i class="fas fa-unlock-alt"></i></div>
                <div class="cpa-stat-info">
                    <h3>Free</h3>
                    <div class="value" id="free-courses-count">-</div>
                </div>
            </div>
            <div class="cpa-stat-card">
                <div class="cpa-stat-icon purple"><i class="fas fa-lock"></i></div>
                <div class="cpa-stat-info">
                    <h3>Restricted</h3>
                    <div class="value" id="restricted-courses-count">-</div>
                </div>
            </div>
            <div class="cpa-stat-card">
                <div class="cpa-stat-icon blue"><i class="fas fa-book"></i></div>
                <div class="cpa-stat-info">
                    <h3>Total</h3>
                    <div class="value" id="total-courses-count">-</div>
                </div>
            </div>
            <div class="cpa-stat-card">
                <div class="cpa-stat-icon orange"><i class="fas fa-tags"></i></div>
                <div class="cpa-stat-info">
                    <h3>Plans</h3>
                    <div class="value" id="active-plans-count">-</div>
                </div>
            </div>
        </div>

        <div class="cpa-toolbar">
            <div class="cpa-search">
                <i class="fas fa-search"></i>
                <input type="text" id="search-input" placeholder="Search courses..." oninput="filterCourses()">
            </div>
            <div class="cpa-filter">
                <select id="filter-category" onchange="filterCourses()">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"><?php echo htmlspecialchars($cat, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="cpa-filter">
                <select id="filter-status" onchange="filterCourses()">
                    <option value="">All Status</option>
                    <option value="free">Free Courses</option>
                    <option value="restricted">Paid Catalog</option>
                    <option value="unassigned">Using Defaults</option>
                    <option value="overrides">Has Overrides</option>
                </select>
            </div>
        </div>

        <div class="cpa-quick-actions">
            <div class="cpa-quick-title"><i class="fas fa-bolt"></i> Quick Plan Action</div>
            <select id="quick-plan">
                <option value="">Select Plan</option>
                <?php foreach ($plans as $plan): ?>
                    <option value="<?php echo (int) $plan['id']; ?>"><?php echo htmlspecialchars($plan['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></option>
                <?php endforeach; ?>
            </select>
            <select id="quick-access">
                <option value="allow">Include</option>
                <option value="deny">Exclude</option>
                <option value="inherit">Use Default</option>
            </select>
            <button class="cpa-btn cpa-btn-primary cpa-btn-sm" onclick="applyPlanAccessToSelected()">Apply to Selected</button>
            <button class="cpa-btn cpa-btn-secondary cpa-btn-sm" onclick="applyPlanAccessToFiltered()">Apply to Filtered</button>
        </div>

        <div class="cpa-bulk-bar" id="bulk-bar">
            <div class="cpa-bulk-count">
                <i class="fas fa-check-square"></i>
                <span id="selected-count">0</span> courses selected
            </div>
            <div class="cpa-bulk-actions">
                <button class="cpa-bulk-btn white" onclick="bulkSetFree(true)"><i class="fas fa-unlock"></i> Make
                    Free</button>
                <button class="cpa-bulk-btn white" onclick="bulkSetFree(false)"><i class="fas fa-lock"></i> Make
                    Restricted</button>
                <span style="color:rgba(255,255,255,0.5);margin:0 0.25rem">|</span>
                <?php foreach ($plans as $plan): ?>
                    <button class="cpa-bulk-btn green" onclick="bulkSetPlanAccess(<?php echo (int) $plan['id']; ?>, 'allow')"
                        title="Allow for <?php echo htmlspecialchars($plan['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
                        <i class="fas fa-check"></i> <?php echo htmlspecialchars($plan['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                    </button>
                    <button class="cpa-bulk-btn red" onclick="bulkSetPlanAccess(<?php echo (int) $plan['id']; ?>, 'deny')"
                        title="Deny for <?php echo htmlspecialchars($plan['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
                        <i class="fas fa-ban"></i>
                    </button>
                    <button class="cpa-bulk-btn white"
                        onclick="bulkSetPlanAccess(<?php echo (int) $plan['id']; ?>, 'inherit')"
                        title="Reset for <?php echo htmlspecialchars($plan['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
                        <i class="fas fa-undo"></i>
                    </button>
                <?php endforeach; ?>
                <span style="color:rgba(255,255,255,0.5);margin:0 0.25rem">|</span>
                <button class="cpa-bulk-btn outline" onclick="clearSelection()"><i class="fas fa-times"></i>
                    Clear</button>
            </div>
        </div>

        <div class="cpa-table-wrapper">
            <div class="cpa-table-scroll">
                <table class="cpa-table">
                    <thead>
                        <tr>
                            <th>
                                <input type="checkbox" class="cpa-checkbox" id="select-all"
                                    onchange="toggleSelectAll(this.checked)">
                                Course
                            </th>
                            <th><i class="fas fa-unlock" style="color:#10b981"></i> Free?</th>
                            <?php foreach ($plans as $plan): ?>
                                <th>
                                    <div class="cpa-plan-header">
                                        <span class="cpa-plan-name"><?php echo htmlspecialchars($plan['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                                        <span
                                            class="cpa-plan-price"><?php echo htmlspecialchars($plan['currency'] ?? 'SAR', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                            <?php echo number_format($plan['price'], 2); ?></span>
                                    </div>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody id="course-assignment-body">
                        <tr>
                            <td colspan="<?php echo count($plans) + 2; ?>">
                                <div class="cpa-loading"><i class="fas fa-spinner fa-spin"></i>
                                    <p>Loading...</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="tab-plan" class="<?php echo $activeTab === 'plan' ? '' : 'cpa-hidden'; ?>">
        <?php if ($message): ?>
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative mb-4">
                <strong class="font-bold">Success!</strong>
                <span class="block sm:inline"><?php echo htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative mb-4">
                <strong class="font-bold">Error!</strong>
                <span class="block sm:inline"><?php echo htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-lg shadow overflow-hidden mb-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Course Permissions by Subscription Plan</h2>
                <p class="text-sm text-gray-600 mt-1">Control which courses are accessible for each subscription plan
                </p>
            </div>

            <div class="p-6">
                <div class="mb-6">
                    <label for="plan_selector" class="block text-sm font-medium text-gray-700 mb-2">Select Subscription
                        Plan</label>
                    <select id="plan_selector" onchange="changePlan(this.value)"
                        class="px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        <?php foreach ($plans as $plan): ?>
                            <option value="<?php echo $plan['id']; ?>" <?php echo ($selectedPlanId == $plan['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($plan['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> -
                                <?php echo htmlspecialchars($plan['currency'] ?? 'SAR', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                <?php echo number_format($plan['price'], 2); ?>/<?php echo $plan['duration_days']; ?> days
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <?php if ($selectedPlan): ?>
                    <div class="bg-blue-50 p-4 rounded-md mb-6">
                        <h3 class="text-lg font-medium text-blue-900"><?php echo htmlspecialchars($selectedPlan['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                            Plan</h3>
                        <p class="text-blue-700 mt-1"><?php echo htmlspecialchars($selectedPlan['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
                        <div class="mt-3 grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
                            <div>
                                <span class="font-medium text-blue-900">Price:</span>
                                <span
                                    class="text-blue-700"><?php echo htmlspecialchars($selectedPlan['currency'] ?? 'SAR', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                    <?php echo number_format($selectedPlan['price'], 2); ?></span>
                            </div>
                            <div>
                                <span class="font-medium text-blue-900">Duration:</span>
                                <span class="text-blue-700"><?php echo $selectedPlan['duration_days']; ?> days</span>
                            </div>
                            <div>
                                <span class="font-medium text-blue-900">Max Courses:</span>
                                <span
                                    class="text-blue-700"><?php echo $selectedPlan['max_courses'] == -1 ? 'Unlimited' : $selectedPlan['max_courses']; ?></span>
                            </div>
                            <div>
                                <span class="font-medium text-blue-900">Status:</span>
                                <span
                                    class="text-blue-700"><?php echo $selectedPlan['is_active'] ? 'Active' : 'Inactive'; ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-blue-50 border border-blue-200 rounded-md px-4 py-3 mb-6 text-sm text-blue-900">
                        Free courses are always included. <strong>Use default</strong> follows the same runtime rules students receive, and paid-catalog courses need a paid plan unless you explicitly include them.
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                        <div class="bg-gray-50 p-4 rounded-md text-center">
                            <div class="text-2xl font-bold text-gray-900"><?php echo $permissionStats['total_courses']; ?>
                            </div>
                            <div class="text-sm text-gray-600">Total Courses</div>
                        </div>
                        <div class="bg-green-50 p-4 rounded-md text-center">
                            <div class="text-2xl font-bold text-green-600">
                                <?php echo $permissionStats['accessible_courses'] ?? $permissionStats['allowed_courses']; ?></div>
                            <div class="text-sm text-gray-600">Accessible Now</div>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-md text-center">
                            <div class="text-2xl font-bold text-blue-600">
                                <?php echo $permissionStats['explicit_permissions']; ?></div>
                            <div class="text-sm text-gray-600">Explicit Overrides</div>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-md text-center">
                            <div class="text-2xl font-bold text-yellow-600">
                                <?php echo $permissionStats['inherited_permissions']; ?></div>
                            <div class="text-sm text-gray-600">Using Defaults</div>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-md mb-6">
                        <h4 class="font-medium text-gray-900 mb-3">Bulk Actions</h4>
                        <div class="flex flex-wrap gap-4">
                            <form method="POST" class="inline">
                                <input type="hidden" name="csrf_token"
                                    value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                                <input type="hidden" name="action" value="bulk_update">
                                <input type="hidden" name="plan_id" value="<?php echo $selectedPlanId; ?>">
                                <input type="hidden" name="course_permissions[all]" value="allow">
                                    <button type="submit"
                                        class="px-3 py-1 bg-green-600 text-white text-sm rounded hover:bg-green-700">
                                    Include All Paid-Catalog Courses
                                    </button>
                                </form>

                            <form method="POST" class="inline">
                                <input type="hidden" name="csrf_token"
                                    value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                                <input type="hidden" name="action" value="bulk_update">
                                <input type="hidden" name="plan_id" value="<?php echo $selectedPlanId; ?>">
                                <input type="hidden" name="course_permissions[all]" value="inherit">
                                    <button type="submit"
                                        class="px-3 py-1 bg-yellow-600 text-white text-sm rounded hover:bg-yellow-700">
                                    Use Course Defaults
                                    </button>
                                </form>

                            <button onclick="toggleAllPermissions('allow')"
                                class="px-3 py-1 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                                Select All Allow
                            </button>

                            <button onclick="toggleAllPermissions('inherit')"
                                class="px-3 py-1 bg-gray-600 text-white text-sm rounded hover:bg-gray-700">
                                Select All Inherit
                            </button>
                        </div>
                        <?php
                        $copySourcePlans = array_values(array_filter($plans, function ($plan) use ($selectedPlanId) {
                            return (int) $plan['id'] !== (int) $selectedPlanId;
                        }));
                        ?>
                        <div class="mt-4">
                            <?php if (!empty($copySourcePlans)): ?>
                                <form method="POST" class="flex flex-wrap items-end gap-3">
                                    <input type="hidden" name="csrf_token"
                                        value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                                    <input type="hidden" name="action" value="copy_permissions">
                                    <input type="hidden" name="to_plan_id" value="<?php echo $selectedPlanId; ?>">
                                    <div>
                                        <label class="block text-xs text-gray-600">Copy from plan</label>
                                        <select name="from_plan_id"
                                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-1.5 px-2">
                                            <?php foreach ($copySourcePlans as $plan): ?>
                                                <option value="<?php echo $plan['id']; ?>">
                                                    <?php echo htmlspecialchars($plan['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <button type="submit"
                                        class="px-3 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm">
                                        Copy permissions
                                    </button>
                                </form>
                            <?php else: ?>
                                <div class="text-xs text-gray-600">Add another plan to copy permissions.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($selectedPlan && !empty($planCourses)): ?>
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Course Permissions</h2>
                    <p class="text-sm text-gray-600 mt-1">Set which courses are accessible for this subscription plan</p>
                </div>

                <form method="POST">
                    <input type="hidden" name="csrf_token"
                        value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                    <input type="hidden" name="action" value="bulk_update">
                    <input type="hidden" name="plan_id" value="<?php echo $selectedPlanId; ?>">

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Course</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Category</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Course Default</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Override</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Effective Access</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php
                                $currentCategory = '';
                                foreach ($planCourses as $course):
                                    $showCategory = $currentCategory !== $course['category'];
                                    $currentCategory = $course['category'];
                                    ?>
                                    <?php if ($showCategory): ?>
                                        <tr class="bg-gray-100">
                                            <td colspan="5" class="px-6 py-2">
                                                <h4 class="font-medium text-gray-900">
                                                    <?php echo htmlspecialchars($course['category'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h4>
                                            </td>
                                        </tr>
                                    <?php endif; ?>

                                    <tr>
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                <?php echo htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                <?php echo htmlspecialchars($course['directory_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo htmlspecialchars($course['category'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php
                                            $levelClass = 'bg-gray-100 text-gray-800';
                                            $defaultLabel = ucfirst((string) ($course['subscription_level'] ?? 'restricted'));
                                            if ((int) ($course['is_free'] ?? 0) === 1 || strtolower((string) ($course['subscription_level'] ?? '')) === 'free') {
                                                $levelText = 'Free';
                                                $levelClass = 'bg-green-100 text-green-800';
                                            } else {
                                                $levelText = strtolower((string) ($course['subscription_level'] ?? '')) === 'all'
                                                    ? 'Paid Catalog'
                                                    : ucfirst((string) ($course['subscription_level'] ?? 'Restricted'));
                                                switch ((string) ($course['subscription_level'] ?? '')) {
                                                    case 'trial':
                                                        $levelClass = 'bg-blue-100 text-blue-800';
                                                        break;
                                                    case 'basic':
                                                        $levelClass = 'bg-yellow-100 text-yellow-800';
                                                        break;
                                                    case 'intermediate':
                                                        $levelClass = 'bg-orange-100 text-orange-800';
                                                        break;
                                                    case 'advanced':
                                                        $levelClass = 'bg-red-100 text-red-800';
                                                        break;
                                                    case 'all':
                                                        $levelClass = 'bg-purple-100 text-purple-800';
                                                        break;
                                                }
                                            }
                                            ?>
                                            <span
                                                class="inline-flex px-2 py-1 text-xs font-semibold rounded-full <?php echo $levelClass; ?>">
                                                <?php echo $levelText; ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php $accessType = strtolower((string) ($course['access_type'] ?? 'inherit')); ?>
                                            <?php if ((int) ($course['supports_plan_overrides'] ?? 1) !== 1): ?>
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-slate-100 text-slate-700">
                                                    Locked for Free Courses
                                                </span>
                                            <?php else: ?>
                                                <select name="course_permissions[<?php echo $course['id']; ?>]"
                                                    class="text-sm border border-gray-300 rounded px-2 py-1 focus:ring-blue-500 focus:border-blue-500">
                                                    <option value="inherit" <?php echo ($accessType === 'inherit') ? 'selected' : ''; ?>>
                                                        Use Default
                                                    </option>
                                                    <option value="allow" <?php echo ($accessType === 'allow') ? 'selected' : ''; ?>>
                                                        Include
                                                    </option>
                                                    <option value="deny" <?php echo ($accessType === 'deny') ? 'selected' : ''; ?>>
                                                        Exclude
                                                    </option>
                                                </select>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php
                                            $hasAccess = (int) ($course['effective_access'] ?? 0) === 1;
                                            $effectiveReason = trim((string) ($course['effective_reason'] ?? ''));
                                            ?>
                                            <div class="flex flex-col gap-1">
                                                <span
                                                    class="inline-flex px-2 py-1 text-xs font-semibold rounded-full <?php echo $hasAccess ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                                    <i class="fas <?php echo $hasAccess ? 'fa-check' : 'fa-times'; ?> mr-1"></i>
                                                    <?php echo $hasAccess ? 'Included' : 'Blocked'; ?>
                                                </span>
                                                <?php if ($effectiveReason !== ''): ?>
                                                    <div class="text-xs text-gray-500"><?php echo htmlspecialchars($effectiveReason, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></div>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                        <div class="flex justify-end">
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                                <i class="fas fa-save mr-2"></i>Save All Permissions
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    let courseData = [], planData = [], selectedCourses = new Set(), filteredData = [];
    const csrfToken = '<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>';

    document.addEventListener('DOMContentLoaded', loadCourseAssignments);

    function switchTab(tab) {
        const courseTab = document.getElementById('tab-course');
        const planTab = document.getElementById('tab-plan');
        const buttons = document.querySelectorAll('.cpa-tab');
        if (tab === 'plan') {
            courseTab.classList.add('cpa-hidden');
            planTab.classList.remove('cpa-hidden');
        } else {
            planTab.classList.add('cpa-hidden');
            courseTab.classList.remove('cpa-hidden');
        }
        buttons.forEach(btn => btn.classList.toggle('active', btn.textContent.toLowerCase().includes(tab)));
        const url = new URL(window.location.href);
        url.searchParams.set('tab', tab);
        history.replaceState({}, '', url.toString());
    }

    function changePlan(planId) {
        const url = new URL(window.location.href);
        url.searchParams.set('plan_id', planId);
        url.searchParams.set('tab', 'plan');
        window.location.href = url.toString();
    }

    function toggleAllPermissions(permissionType) {
        const selects = document.querySelectorAll('select[name^="course_permissions"]');
        selects.forEach(select => {
            select.value = permissionType;
        });
    }

    function showProgress(percent) {
        const progress = document.getElementById('progress');
        const bar = document.getElementById('progress-bar');
        progress.classList.toggle('show', percent < 100);
        bar.style.width = percent + '%';
    }

    function loadCourseAssignments() {
        const tbody = document.getElementById('course-assignment-body');
        tbody.innerHTML = '<tr><td colspan="99"><div class="cpa-loading"><i class="fas fa-spinner fa-spin"></i><p>Loading...</p></div></td></tr>';
        selectedCourses.clear();
        updateBulkBar();

        fetch('get_course_assignments.php?action=get_all_courses')
            .then(r => {
                if (!r.ok) throw new Error('Network error');
                return r.json();
            })
            .then(data => {
                if (data.success) {
                    courseData = data.courses || [];
                    planData = data.plans || [];
                    filterCourses();
                    updateStats();
                } else {
                    throw new Error(data.message || 'Unknown error');
                }
            })
            .catch(e => {
                console.error('Load error:', e);
                showToast('Failed to load: ' + e.message, 'error');
                tbody.innerHTML = '<tr><td colspan="99"><div class="cpa-empty"><i class="fas fa-exclamation-triangle"></i><p>Failed to load courses. <a href="#" onclick="loadCourseAssignments();return false;">Retry</a></p></div></td></tr>';
            });
    }

    function updateStats() {
        const free = courseData.filter(c => c.is_free == 1).length;
        const restricted = courseData.filter(c => c.is_free != 1).length;
        document.getElementById('free-courses-count').textContent = free;
        document.getElementById('restricted-courses-count').textContent = restricted;
        document.getElementById('total-courses-count').textContent = courseData.length;
        document.getElementById('active-plans-count').textContent = planData.length;
    }

    function filterCourses() {
        const search = document.getElementById('search-input').value.toLowerCase();
        const category = document.getElementById('filter-category').value;
        const status = document.getElementById('filter-status').value;

        filteredData = courseData.filter(c => {
            if (search && !c.title.toLowerCase().includes(search) && !(c.category || '').toLowerCase().includes(search)) return false;
            if (category && c.category !== category) return false;
            if (status === 'free' && c.is_free != 1) return false;
            const hasExplicit = Object.values(c.plans || {}).some(v => v === 'allow' || v === 'deny');
            if (status === 'restricted' && c.is_free == 1) return false;
            if (status === 'unassigned' && (c.is_free == 1 || hasExplicit)) return false;
            if (status === 'overrides' && (c.is_free == 1 || !hasExplicit)) return false;
            return true;
        });

        renderCourseTable();
    }

    function renderCourseTable() {
        const tbody = document.getElementById('course-assignment-body');

        if (!filteredData.length) {
            tbody.innerHTML = '<tr><td colspan="99"><div class="cpa-empty"><i class="fas fa-search"></i><p>No courses match your filters</p></div></td></tr>';
            return;
        }

        let html = '';
        filteredData.forEach(c => {
            const isFree = c.is_free == 1;
            const plans = c.plans || {};
            const isSelected = selectedCourses.has(parseInt(c.id));

            let rowClass = isSelected ? 'selected' : (isFree ? 'is-free' : '');

            html += `<tr class="${rowClass}" data-id="${c.id}">`;
            html += `<td>
            <div class="cpa-course">
                <input type="checkbox" class="cpa-checkbox" ${isSelected ? 'checked' : ''} onchange="toggleSelect(${c.id}, this.checked)">
                <div class="cpa-course-icon"><i class="fas fa-book"></i></div>
                <div>
                    <div class="cpa-course-title">${escapeHtml(c.title)}</div>
                    <div class="cpa-course-category">${escapeHtml(c.category || 'Uncategorized')}</div>
                </div>
            </div>
        </td>`;

            html += `<td>
            <label class="cpa-toggle">
                <input type="checkbox" ${isFree ? 'checked' : ''} onchange="toggleCourseAccess(${c.id}, this.checked)">
                <span class="cpa-toggle-track"></span>
            </label>
        </td>`;

            planData.forEach(p => {
                const access = plans[p.id] || 'inherit';
                const accessClass = access === 'allow' ? 'allow' : (access === 'deny' ? 'deny' : 'inherit');
                html += `<td>
                <select class="cpa-select ${accessClass}" ${isFree ? 'disabled' : ''} onchange="setCoursePlanAccess(${c.id}, ${p.id}, this)">
                    <option value="inherit" ${access === 'inherit' ? 'selected' : ''}>Use Default</option>
                    <option value="allow" ${access === 'allow' ? 'selected' : ''}>Include</option>
                    <option value="deny" ${access === 'deny' ? 'selected' : ''}>Exclude</option>
                </select>
            </td>`;
            });

            html += '</tr>';
        });

        tbody.innerHTML = html;
        updateSelectAllState();
    }

    function toggleSelect(courseId, selected) {
        courseId = parseInt(courseId);
        if (selected) selectedCourses.add(courseId);
        else selectedCourses.delete(courseId);

        const row = document.querySelector(`tr[data-id="${courseId}"]`);
        if (row) {
            if (selected) {
                row.classList.add('selected');
                row.classList.remove('is-free');
            } else {
                row.classList.remove('selected');
                const c = courseData.find(x => parseInt(x.id) === courseId);
                if (c && c.is_free == 1) row.classList.add('is-free');
            }
        }
        updateBulkBar();
        updateSelectAllState();
    }

    function toggleSelectAll(checked) {
        filteredData.forEach(c => {
            const id = parseInt(c.id);
            if (checked) selectedCourses.add(id);
            else selectedCourses.delete(id);
        });
        renderCourseTable();
        updateBulkBar();
    }

    function updateSelectAllState() {
        const selectAll = document.getElementById('select-all');
        if (!selectAll) return;
        selectAll.checked = filteredData.length > 0 && filteredData.every(c => selectedCourses.has(parseInt(c.id)));
    }

    function updateBulkBar() {
        const bar = document.getElementById('bulk-bar');
        document.getElementById('selected-count').textContent = selectedCourses.size;
        bar.classList.toggle('show', selectedCourses.size > 0);
    }

    function clearSelection() {
        selectedCourses.clear();
        renderCourseTable();
        updateBulkBar();
    }

    // Bulk actions with progress
    async function bulkSetFree(isFree) {
        if (selectedCourses.size === 0) return;

        const ids = Array.from(selectedCourses);
        let success = 0, failed = 0;

        showProgress(0);

        for (let i = 0; i < ids.length; i++) {
            const id = ids[i];
            showProgress((i / ids.length) * 100);

            try {
                const fd = new FormData();
                fd.append('action', 'set_course_access');
                fd.append('course_id', id);
                fd.append('is_free', isFree ? '1' : '0');
                fd.append('csrf_token', csrfToken);

                const res = await fetch('get_course_assignments.php', { method: 'POST', body: fd });
                const data = await res.json();

                if (data.success) {
                    const c = courseData.find(x => parseInt(x.id) === id);
                    if (c) c.is_free = isFree ? 1 : 0;
                    success++;
                } else {
                    console.error('Failed for course', id, data.message);
                    failed++;
                }
            } catch (e) {
                console.error('Error for course', id, e);
                failed++;
            }
        }

        showProgress(100);
        filterCourses();
        updateStats();
        clearSelection();
        showToast(`${success} course${success !== 1 ? 's' : ''} updated` + (failed ? `, ${failed} failed` : ''), failed ? 'error' : 'success');
    }

    async function bulkSetPlanAccess(planId, accessType) {
        if (selectedCourses.size === 0) return;

        await applyPlanAccess(Array.from(selectedCourses), planId, accessType, true);
    }

    function getQuickPlanAction() {
        const planEl = document.getElementById('quick-plan');
        const accessEl = document.getElementById('quick-access');
        if (!planEl || !accessEl) return null;
        const planId = parseInt(planEl.value);
        if (!planId) {
            showToast('Select a plan first', 'error');
            return null;
        }
        return { planId, accessType: accessEl.value };
    }

    function applyPlanAccessToSelected() {
        const values = getQuickPlanAction();
        if (!values) return;
        if (selectedCourses.size === 0) {
            showToast('Select courses first', 'error');
            return;
        }
        applyPlanAccess(Array.from(selectedCourses), values.planId, values.accessType, true);
    }

    function applyPlanAccessToFiltered() {
        const values = getQuickPlanAction();
        if (!values) return;
        const ids = filteredData.map(c => parseInt(c.id));
        if (ids.length === 0) {
            showToast('No courses in current filter', 'error');
            return;
        }
        applyPlanAccess(ids, values.planId, values.accessType, false);
    }

    async function applyPlanAccess(ids, planId, accessType, clearAfter) {
        if (!ids.length) return;

        planId = parseInt(planId);
        let success = 0, failed = 0, skipped = 0;

        showProgress(0);

        for (let i = 0; i < ids.length; i++) {
            const id = ids[i];
            showProgress((i / ids.length) * 100);

            const c = courseData.find(x => parseInt(x.id) === id);
            if (c && c.is_free == 1) {
                skipped++;
                continue;
            }

            try {
                const fd = new FormData();
                fd.append('action', 'set_course_plan_access');
                fd.append('course_id', id);
                fd.append('plan_id', planId);
                fd.append('access_type', accessType);
                fd.append('csrf_token', csrfToken);

                const res = await fetch('get_course_assignments.php', { method: 'POST', body: fd });
                const data = await res.json();

                if (data.success) {
                    if (c) {
                        if (!c.plans) c.plans = {};
                        if (accessType === 'inherit') delete c.plans[planId];
                        else c.plans[planId] = accessType;
                    }
                    success++;
                } else {
                    console.error('Failed for course', id, data.message);
                    failed++;
                }
            } catch (e) {
                console.error('Error for course', id, e);
                failed++;
            }
        }

        showProgress(100);
        filterCourses();
        updateStats();
        if (clearAfter) clearSelection();

        let msg = `${success} updated`;
        if (skipped) msg += ` (${skipped} free skipped)`;
        if (failed) msg += `, ${failed} failed`;
        showToast(msg, failed ? 'error' : 'success');
    }

    // Single course actions
    function toggleCourseAccess(id, isFree) {
        id = parseInt(id);
        const fd = new FormData();
        fd.append('action', 'set_course_access');
        fd.append('course_id', id);
        fd.append('is_free', isFree ? '1' : '0');
        fd.append('csrf_token', csrfToken);

        fetch('get_course_assignments.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(d => {
                if (d.success) {
                    const c = courseData.find(x => parseInt(x.id) === id);
                    if (c) c.is_free = isFree ? 1 : 0;
                    filterCourses();
                    updateStats();
                    showToast(isFree ? 'Course is now free' : 'Course requires subscription', 'success');
                } else {
                    showToast(d.message || 'Failed', 'error');
                    loadCourseAssignments();
                }
            })
            .catch(e => {
                console.error(e);
                showToast('Network error', 'error');
            });
    }

    function setCoursePlanAccess(courseId, planId, selectEl) {
        courseId = parseInt(courseId);
        planId = parseInt(planId);
        const accessType = selectEl.value;

        const fd = new FormData();
        fd.append('action', 'set_course_plan_access');
        fd.append('course_id', courseId);
        fd.append('plan_id', planId);
        fd.append('access_type', accessType);
        fd.append('csrf_token', csrfToken);

        fetch('get_course_assignments.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(d => {
                if (d.success) {
                    const c = courseData.find(x => parseInt(x.id) === courseId);
                    if (c) {
                        if (!c.plans) c.plans = {};
                        if (accessType === 'inherit') delete c.plans[planId];
                        else c.plans[planId] = accessType;
                    }
                    selectEl.classList.remove('allow', 'deny', 'inherit');
                    selectEl.classList.add(accessType);
                    updateStats();
                    showToast('Plan access updated', 'success');
                } else {
                    showToast(d.message || 'Failed', 'error');
                    loadCourseAssignments();
                }
            })
            .catch(e => {
                console.error(e);
                showToast('Network error', 'error');
            });
    }

    function escapeHtml(t) {
        if (!t) return '';
        const d = document.createElement('div');
        d.textContent = t;
        return d.innerHTML;
    }

    function showToast(msg, type = 'success') {
        const toast = document.createElement('div');
        toast.className = 'cpa-toast ' + type;
        toast.innerHTML = '<i class="fas fa-' + (type === 'success' ? 'check-circle' : 'exclamation-circle') + '"></i> ' + msg;
        document.body.appendChild(toast);
        setTimeout(() => { toast.classList.add('fade-out'); setTimeout(() => toast.remove(), 300); }, 3000);
    }
</script>

<?php require_once '../includes/footer.php'; ?>
