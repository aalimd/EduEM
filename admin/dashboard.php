<?php
/**
 * Admin Dashboard - Modern Redesign with Charts
 * Premium UI with animated statistics and visual analytics
 */

// CRITICAL: Load essential files first
require_once '../bootstrap.php';
requireLoginAndRole('admin');
require_once '../includes/services/database_update_service.php';

$pageTitle = 'Admin Dashboard';
$user = getCurrentUser();

// Force refresh user data from DB to ensure latest profile updates are shown immediately
if ($user && isset($user['id'])) {
    try {
        $db = getDB();
        $stmt = $db->prepare("SELECT username, email, first_name, last_name, role FROM users WHERE id = ?");
        $stmt->execute([$user['id']]);
        $freshUser = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($freshUser) {
            // Update local user variable
            $user = array_merge($user, $freshUser);

            // Update session data to keep it in sync for header.php
            if (session_status() === PHP_SESSION_ACTIVE) {
                $_SESSION['first_name'] = $freshUser['first_name'];
                $_SESSION['last_name'] = $freshUser['last_name'];
                $_SESSION['email'] = $freshUser['email'];
                $_SESSION['username'] = $freshUser['username'];
            }
        }
    } catch (Exception $e) {
        // Continue with session data if DB fetch fails
        error_log("Failed to refresh user data in dashboard: " . $e->getMessage());
    }
}

// Initialize variables
$totalUsers = 0;
$totalStudents = 0;
$totalInstructors = 0;
$totalCourses = 0;
$activeCourses = 0;
$pendingApprovals = 0;
$pendingUsers = [];
$newUsersToday = 0;
$newUsersThisWeek = 0;
$newUsersThisMonth = 0;
$totalEnrollments = 0;
$completedEnrollments = 0;
$recentActivities = [];
$userGrowthData = [];
$enrollmentData = [];
$roleDistribution = [];
$systemAlerts = [];
$databaseUpdatePendingCount = 0;
$databaseUpdatePendingPackages = [];

try {
    $db = getDB();

    // Get total users count by role
    $stmt = $db->query("SELECT COUNT(*) as count FROM users");
    $totalUsers = $stmt->fetch()['count'] ?? 0;

    $stmt = $db->query("SELECT COUNT(*) as count FROM users WHERE role = 'student'");
    $totalStudents = $stmt->fetch()['count'] ?? 0;

    $stmt = $db->query("SELECT COUNT(*) as count FROM users WHERE role = 'instructor'");
    $totalInstructors = $stmt->fetch()['count'] ?? 0;

    // Get courses stats
    $stmt = $db->query("SELECT COUNT(*) as total, SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active FROM courses");
    $courseStats = $stmt->fetch();
    $totalCourses = $courseStats['total'] ?? 0;
    $activeCourses = $courseStats['active'] ?? 0;

    // Get pending approvals
    $stmt = $db->query("SELECT COUNT(*) as count FROM users WHERE (admin_approved = 0 OR subscription_status = 'pending') AND is_active = 0 AND role != 'admin'");
    $pendingApprovals = $stmt->fetch()['count'] ?? 0;

    $stmt = $db->prepare("
        SELECT u.id, u.username, u.email, u.first_name, u.last_name, u.created_at, u.email_verified, u.subscription_status,
               sp.name as plan_name, sp.price
        FROM users u
        LEFT JOIN subscription_plans sp ON u.current_plan_id = sp.id
        WHERE (u.admin_approved = 0 OR u.subscription_status = 'pending') AND u.is_active = 0 AND u.role != 'admin'
        ORDER BY u.email_verified DESC, u.created_at ASC
        LIMIT 8
    ");
    $stmt->execute();
    $pendingUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get new users stats
    $stmt = $db->query("SELECT COUNT(*) as count FROM users WHERE DATE(created_at) = CURDATE()");
    $newUsersToday = $stmt->fetch()['count'] ?? 0;

    $stmt = $db->query("SELECT COUNT(*) as count FROM users WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)");
    $newUsersThisWeek = $stmt->fetch()['count'] ?? 0;

    $stmt = $db->query("SELECT COUNT(*) as count FROM users WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)");
    $newUsersThisMonth = $stmt->fetch()['count'] ?? 0;

    // Get enrollment stats
    $stmt = $db->query("SELECT COUNT(*) as total, SUM(CASE WHEN completion_status = 'completed' THEN 1 ELSE 0 END) as completed FROM enrollments");
    $enrollStats = $stmt->fetch();
    $totalEnrollments = $enrollStats['total'] ?? 0;
    $completedEnrollments = $enrollStats['completed'] ?? 0;

    // Get user growth data for chart (last 7 days)
    $stmt = $db->query("
        SELECT DATE(created_at) as date, COUNT(*) as count 
        FROM users 
        WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
        GROUP BY DATE(created_at)
        ORDER BY date ASC
    ");
    $userGrowthData = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get enrollment data for chart (last 7 days)
    $stmt = $db->query("
        SELECT DATE(created_at) as date, COUNT(*) as count 
        FROM enrollments 
        WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
        GROUP BY DATE(created_at)
        ORDER BY date ASC
    ");
    $enrollmentData = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get role distribution for pie chart
    $stmt = $db->query("
        SELECT role, COUNT(*) as count 
        FROM users 
        GROUP BY role
    ");
    $roleDistribution = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get recent activities
    $stmt = $db->query("
        SELECT u.username, u.first_name, u.last_name, u.role, u.created_at, 'registration' as type
        FROM users u
        ORDER BY u.created_at DESC 
        LIMIT 8
    ");
    $recentActivities = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // System alerts
    if ($pendingApprovals > 0) {
        $systemAlerts[] = [
            'type' => 'warning',
            'message' => "{$pendingApprovals} users pending approval",
            'icon' => 'user-clock',
            'link' => 'user_activation.php',
            'details' => $pendingUsers
        ];
    }

    // Check for inactive courses
    $stmt = $db->query("SELECT COUNT(*) as count FROM courses WHERE is_active = 0");
    $inactiveCourses = $stmt->fetch()['count'] ?? 0;
    if ($inactiveCourses > 0) {
        $systemAlerts[] = ['type' => 'info', 'message' => "{$inactiveCourses} inactive courses", 'icon' => 'book', 'link' => 'courses.php'];
    }

    try {
        $databaseUpdateService = new DatabaseUpdateService($db);
        $databaseUpdateOverview = $databaseUpdateService->getOverview();
        $databaseUpdatePendingCount = (int) ($databaseUpdateOverview['pending_count'] ?? 0);

        foreach ((array) ($databaseUpdateOverview['packages'] ?? []) as $package) {
            if (($package['status'] ?? '') === 'pending') {
                $databaseUpdatePendingPackages[] = [
                    'label' => (string) ($package['title'] ?? 'Database package'),
                ];
            }
        }

        if ($databaseUpdatePendingCount > 0) {
            $systemAlerts[] = [
                'type' => 'warning',
                'message' => $databaseUpdatePendingCount . ' database update package' . ($databaseUpdatePendingCount === 1 ? '' : 's') . ' pending',
                'icon' => 'database',
                'link' => 'database_updates.php',
                'details' => $databaseUpdatePendingPackages,
                'helper_text' => 'Click to review and install the missing schema updates',
            ];
        }
    } catch (Throwable $e) {
        error_log('Database update status check failed in admin dashboard: ' . $e->getMessage());
    }

} catch (PDOException $e) {
    error_log("Database error in admin dashboard: " . $e->getMessage());
}

require_once '../includes/header.php';

// Prepare chart data
$chartLabels = [];
$chartUserData = [];
$chartEnrollmentData = [];

for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-{$i} days"));
    $chartLabels[] = date('D', strtotime($date));

    $found = false;
    foreach ($userGrowthData as $row) {
        if ($row['date'] === $date) {
            $chartUserData[] = (int) $row['count'];
            $found = true;
            break;
        }
    }
    if (!$found)
        $chartUserData[] = 0;

    $found = false;
    foreach ($enrollmentData as $row) {
        if ($row['date'] === $date) {
            $chartEnrollmentData[] = (int) $row['count'];
            $found = true;
            break;
        }
    }
    if (!$found)
        $chartEnrollmentData[] = 0;
}

$roleLabels = [];
$roleData = [];
$roleColors = [
    'admin' => '#EF4444',
    'instructor' => '#3B82F6',
    'student' => '#10B981',
    'mentor' => '#F59E0B',
    'supervisor' => '#8B5CF6'
];
foreach ($roleDistribution as $role) {
    $roleLabels[] = ucfirst($role['role']);
    $roleData[] = (int) $role['count'];
}
?>

<script src="<?php echo $basePath; ?>assets/js/chart.umd.min.js"></script>

<style>
    /* Premium Dashboard Styles */
    .dashboard-container {
        max-width: 1600px;
        margin: 0 auto;
        padding: 1.5rem;
    }

    /* Gradient Welcome Banner */
    .welcome-banner {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 1.5rem;
        padding: 2rem;
        color: white;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(102, 126, 234, 0.3);
    }

    .welcome-banner::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
        animation: shimmer 15s infinite linear;
    }

    @keyframes shimmer {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    .welcome-banner h1 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        position: relative;
        z-index: 1;
    }

    .welcome-banner p {
        opacity: 0.9;
        position: relative;
        z-index: 1;
    }

    .welcome-stats {
        display: flex;
        gap: 2rem;
        margin-top: 1.5rem;
        position: relative;
        z-index: 1;
    }

    .welcome-stat {
        text-align: center;
        padding: 1rem 1.5rem;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 1rem;
        backdrop-filter: blur(10px);
    }

    .welcome-stat-value {
        font-size: 1.75rem;
        font-weight: 700;
    }

    .welcome-stat-label {
        font-size: 0.875rem;
        opacity: 0.9;
    }

    /* Statistics Cards */
    .stat-card {
        background: var(--bg-primary);
        border-radius: 1.25rem;
        padding: 1.5rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
    }

    .stat-card::after {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        opacity: 0.1;
        transform: translate(30%, -30%);
    }

    .stat-card.blue::after {
        background: #3B82F6;
    }

    .stat-card.green::after {
        background: #10B981;
    }

    .stat-card.purple::after {
        background: #8B5CF6;
    }

    .stat-card.orange::after {
        background: #F59E0B;
    }

    .stat-card.pink::after {
        background: #EC4899;
    }

    .stat-card.cyan::after {
        background: #06B6D4;
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }

    .stat-icon.blue {
        background: linear-gradient(135deg, #3B82F6, #1D4ED8);
        color: white;
    }

    .stat-icon.green {
        background: linear-gradient(135deg, #10B981, #059669);
        color: white;
    }

    .stat-icon.purple {
        background: linear-gradient(135deg, #8B5CF6, #7C3AED);
        color: white;
    }

    .stat-icon.orange {
        background: linear-gradient(135deg, #F59E0B, #D97706);
        color: white;
    }

    .stat-icon.pink {
        background: linear-gradient(135deg, #EC4899, #DB2777);
        color: white;
    }

    .stat-icon.cyan {
        background: linear-gradient(135deg, #06B6D4, #0891B2);
        color: white;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-primary);
        line-height: 1;
    }

    .stat-label {
        color: var(--text-secondary);
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }

    .stat-change {
        display: inline-flex;
        align-items: center;
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
        border-radius: 9999px;
        margin-top: 0.75rem;
    }

    .stat-change.positive {
        background: #D1FAE5;
        color: #059669;
    }

    .stat-change.negative {
        background: #FEE2E2;
        color: #DC2626;
    }

    /* Chart Cards */
    .chart-card {
        background: var(--bg-primary);
        border-radius: 1.25rem;
        padding: 1.5rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .chart-card h3 {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .chart-card h3 i {
        color: var(--text-tertiary);
    }

    /* Alert Cards */
    .alert-card {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem 1.25rem;
        border-radius: 1rem;
        margin-bottom: 0.75rem;
        transition: all 0.2s ease;
    }

    .alert-card:hover {
        transform: translateX(5px);
    }

    .alert-card.warning {
        background: linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%);
        border-left: 4px solid #F59E0B;
    }

    .alert-card.info {
        background: linear-gradient(135deg, #DBEAFE 0%, #BFDBFE 100%);
        border-left: 4px solid #3B82F6;
    }

    .alert-card.success {
        background: linear-gradient(135deg, #D1FAE5 0%, #A7F3D0 100%);
        border-left: 4px solid #10B981;
    }

    .alert-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .alert-card.warning .alert-icon {
        background: #F59E0B;
        color: white;
    }

    .alert-card.info .alert-icon {
        background: #3B82F6;
        color: white;
    }

    .alert-card.success .alert-icon {
        background: #10B981;
        color: white;
    }

    /* Quick Actions */
    .quick-action {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
        background: var(--bg-primary);
        border-radius: 1rem;
        text-decoration: none;
        color: var(--text-primary);
        transition: all 0.3s ease;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        text-align: center;
    }

    .quick-action:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .quick-action i {
        font-size: 2rem;
        margin-bottom: 0.75rem;
        transition: transform 0.3s ease;
    }

    .quick-action:hover i {
        transform: scale(1.2);
    }

    .quick-action.blue:hover {
        background: linear-gradient(135deg, #3B82F6, #1D4ED8);
        color: white;
    }

    .quick-action.green:hover {
        background: linear-gradient(135deg, #10B981, #059669);
        color: white;
    }

    .quick-action.purple:hover {
        background: linear-gradient(135deg, #8B5CF6, #7C3AED);
        color: white;
    }

    .quick-action.orange:hover {
        background: linear-gradient(135deg, #F59E0B, #D97706);
        color: white;
    }

    .quick-action.pink:hover {
        background: linear-gradient(135deg, #EC4899, #DB2777);
        color: white;
    }

    .quick-action.cyan:hover {
        background: linear-gradient(135deg, #06B6D4, #0891B2);
        color: white;
    }

    /* Activity Timeline */
    .timeline-item {
        display: flex;
        gap: 1rem;
        padding: 1rem 0;
        border-bottom: 1px solid var(--border-light);
        transition: all 0.2s ease;
    }

    .timeline-item:hover {
        background: var(--bg-secondary);
        margin: 0 -1rem;
        padding: 1rem;
        border-radius: 0.5rem;
    }

    .timeline-item:last-child {
        border-bottom: none;
    }

    .timeline-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .timeline-avatar.student {
        background: linear-gradient(135deg, #10B981, #059669);
        color: white;
    }

    .timeline-avatar.instructor {
        background: linear-gradient(135deg, #3B82F6, #1D4ED8);
        color: white;
    }

    .timeline-avatar.admin {
        background: linear-gradient(135deg, #EF4444, #DC2626);
        color: white;
    }

    .timeline-avatar.mentor {
        background: linear-gradient(135deg, #F59E0B, #D97706);
        color: white;
    }

    .timeline-avatar.supervisor {
        background: linear-gradient(135deg, #8B5CF6, #7C3AED);
        color: white;
    }

    /* Animated Counter */
    .counter {
        display: inline-block;
    }

    /* Grid Layout */
    .dashboard-grid {
        display: grid;
        gap: 1.5rem;
    }

    .grid-cols-6 {
        grid-template-columns: repeat(6, 1fr);
    }

    @media (max-width: 1200px) {
        .grid-cols-6 {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 768px) {
        .grid-cols-6 {
            grid-template-columns: repeat(2, 1fr);
        }

        .welcome-stats {
            flex-wrap: wrap;
        }

        .welcome-banner h1 {
            font-size: 1.5rem;
        }
    }

    /* Chart Wrapper - CRITICAL for mobile responsiveness */
    .chart-wrapper {
        position: relative;
        width: 100%;
        height: 300px;
        min-height: 220px;
    }

    @media (max-width: 768px) {
        .chart-wrapper {
            height: 240px;
            min-height: 200px;
        }
    }

    /* Pulse animation for alerts */
    @keyframes pulse {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.7;
        }
    }

    .pulse {
        animation: pulse 2s infinite;
    }

    /* Completion Progress Ring */
    .progress-ring {
        position: relative;
        width: 120px;
        height: 120px;
    }

    .progress-ring svg {
        transform: rotate(-90deg);
    }

    .progress-ring-circle {
        transition: stroke-dashoffset 1s ease-out;
    }

    .progress-ring-text {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
    }

    [data-theme="dark"] .stat-card,
    [data-theme="dark"] .chart-card,
    [data-theme="dark"] .quick-action {
        box-shadow: var(--shadow-md);
    }

    [data-theme="dark"] .stat-change.positive {
        background: var(--success-light);
        color: var(--success);
    }

    [data-theme="dark"] .stat-change.negative {
        background: var(--error-light);
        color: var(--error);
    }

    [data-theme="dark"] .alert-card.warning {
        background: rgba(245, 158, 11, 0.16);
        border-left-color: rgba(245, 158, 11, 0.7);
    }

    [data-theme="dark"] .alert-card.info {
        background: rgba(59, 130, 246, 0.16);
        border-left-color: rgba(59, 130, 246, 0.7);
    }

    [data-theme="dark"] .alert-card.success {
        background: rgba(16, 185, 129, 0.16);
        border-left-color: rgba(16, 185, 129, 0.7);
    }
</style>

<div class="dashboard-container">
    <!-- Welcome Banner -->
    <div class="welcome-banner mb-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1>Welcome back,
                    <?php echo htmlspecialchars(!empty($user['first_name']) ? $user['first_name'] : $user['username']); ?>!
                    👋
                </h1>
                <p class="text-lg">Here's an overview of your platform activity today</p>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-crown text-6xl opacity-50"></i>
            </div>
        </div>
        <div class="welcome-stats">
            <div class="welcome-stat">
                <div class="welcome-stat-value"><?php echo number_format($newUsersToday); ?></div>
                <div class="welcome-stat-label">New Users Today</div>
            </div>
            <div class="welcome-stat">
                <div class="welcome-stat-value"><?php echo number_format($newUsersThisWeek); ?></div>
                <div class="welcome-stat-label">This Week</div>
            </div>
            <div class="welcome-stat">
                <div class="welcome-stat-value"><?php echo number_format($newUsersThisMonth); ?></div>
                <div class="welcome-stat-label">This Month</div>
            </div>
        </div>
    </div>

    <!-- System Alerts -->
    <?php if (!empty($systemAlerts)): ?>
        <div class="mb-8">
            <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fas fa-bell text-yellow-500 pulse"></i> Alerts Requiring Attention
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php foreach ($systemAlerts as $alert): ?>
                    <a href="<?php echo htmlspecialchars($alert['link']); ?>" class="alert-card <?php echo $alert['type']; ?>">
                        <div class="alert-icon">
                            <i class="fas fa-<?php echo $alert['icon']; ?>"></i>
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800"><?php echo htmlspecialchars($alert['message']); ?></p>
                            <p class="text-sm text-gray-600"><?php echo htmlspecialchars($alert['helper_text'] ?? 'Click to handle'); ?></p>
                            <?php if (!empty($alert['details'])): ?>
                                <?php
                                $previewUsers = array_slice($alert['details'], 0, 3);
                                $remainingCount = max(count($alert['details']) - count($previewUsers), 0);
                                ?>
                                <div class="mt-2 text-xs text-gray-600 dark:text-gray-300">
                                    <?php foreach ($previewUsers as $pendingUser): ?>
                                        <div>
                                            <?php if (isset($pendingUser['label'])): ?>
                                                <?php echo htmlspecialchars((string) $pendingUser['label']); ?>
                                            <?php else: ?>
                                                <?php echo htmlspecialchars(trim(($pendingUser['first_name'] ?? '') . ' ' . ($pendingUser['last_name'] ?? ''))); ?>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                    <?php if ($remainingCount > 0): ?>
                                        <div>+<?php echo $remainingCount; ?> more</div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <i class="fas fa-chevron-right text-gray-400"></i>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div class="dashboard-grid grid-cols-6 mb-8">
        <div class="stat-card blue">
            <div class="stat-icon blue">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-value counter" data-target="<?php echo $totalUsers; ?>">0</div>
            <div class="stat-label">Total Users</div>
            <span class="stat-change positive">
                <i class="fas fa-arrow-up mr-1"></i>+<?php echo $newUsersThisWeek; ?> this week
            </span>
        </div>

        <div class="stat-card green">
            <div class="stat-icon green">
                <i class="fas fa-user-graduate"></i>
            </div>
            <div class="stat-value counter" data-target="<?php echo $totalStudents; ?>">0</div>
            <div class="stat-label">Students</div>
        </div>

        <div class="stat-card purple">
            <div class="stat-icon purple">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <div class="stat-value counter" data-target="<?php echo $totalInstructors; ?>">0</div>
            <div class="stat-label">Instructors</div>
        </div>

        <div class="stat-card orange">
            <div class="stat-icon orange">
                <i class="fas fa-book-open"></i>
            </div>
            <div class="stat-value counter" data-target="<?php echo $totalCourses; ?>">0</div>
            <div class="stat-label">Courses</div>
            <span class="stat-change positive">
                <i class="fas fa-check-circle mr-1"></i><?php echo $activeCourses; ?> active
            </span>
        </div>

        <div class="stat-card pink">
            <div class="stat-icon pink">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <div class="stat-value counter" data-target="<?php echo $totalEnrollments; ?>">0</div>
            <div class="stat-label">Enrollments</div>
        </div>

        <div class="stat-card cyan">
            <div class="stat-icon cyan">
                <i class="fas fa-trophy"></i>
            </div>
            <div class="stat-value counter" data-target="<?php echo $completedEnrollments; ?>">0</div>
            <div class="stat-label">Completions</div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- User Growth Chart -->
        <div class="chart-card lg:col-span-2">
            <h3><i class="fas fa-chart-line"></i> User & Enrollment Growth (Last 7 Days)</h3>
            <div class="chart-wrapper">
                <canvas id="growthChart"></canvas>
            </div>
        </div>

        <!-- Role Distribution Chart -->
        <div class="chart-card">
            <h3><i class="fas fa-chart-pie"></i> User Distribution by Role</h3>
            <div class="chart-wrapper">
                <canvas id="roleChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Quick Actions -->
        <div class="chart-card">
            <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
            <div class="grid grid-cols-2 gap-4 mt-4">
                <a href="users.php" class="quick-action blue">
                    <i class="fas fa-users text-blue-500"></i>
                    <span class="font-medium">Manage Users</span>
                </a>
                <a href="courses.php" class="quick-action green">
                    <i class="fas fa-book text-green-500"></i>
                    <span class="font-medium">Manage Courses</span>
                </a>
                <a href="user_activation.php" class="quick-action orange">
                    <i class="fas fa-user-check text-orange-500"></i>
                    <span class="font-medium">User Activation</span>
                </a>
                <a href="reports.php" class="quick-action purple">
                    <i class="fas fa-chart-bar text-purple-500"></i>
                    <span class="font-medium">Reports</span>
                </a>
                <a href="system_settings.php" class="quick-action cyan">
                    <i class="fas fa-cog text-cyan-500"></i>
                    <span class="font-medium">Settings</span>
                </a>
                <a href="subscriptions.php" class="quick-action pink">
                    <i class="fas fa-crown text-pink-500"></i>
                    <span class="font-medium">Subscriptions</span>
                </a>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="chart-card lg:col-span-2">
            <h3><i class="fas fa-history"></i> Recent Registrations</h3>
            <div class="mt-4">
                <?php if (empty($recentActivities)): ?>
                    <p class="text-gray-500 text-center py-8">No recent activity</p>
                <?php else: ?>
                    <?php foreach ($recentActivities as $activity): ?>
                        <div class="timeline-item">
                            <div class="timeline-avatar <?php echo htmlspecialchars($activity['role']); ?>">
                                <?php echo strtoupper(substr($activity['first_name'] ?? 'U', 0, 1)); ?>
                            </div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-900">
                                    <?php echo htmlspecialchars($activity['first_name'] . ' ' . $activity['last_name']); ?>
                                </p>
                                <p class="text-sm text-gray-500">
                                    <span
                                        class="inline-block px-2 py-0.5 rounded-full text-xs font-medium 
                                    <?php echo $activity['role'] === 'admin' ? 'bg-red-100 text-red-700' :
                                        ($activity['role'] === 'instructor' ? 'bg-blue-100 text-blue-700' :
                                            ($activity['role'] === 'student' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700')); ?>">
                                        <?php echo ucfirst($activity['role']); ?>
                                    </span>
                                    • <?php echo date('M j, Y - H:i', strtotime($activity['created_at'])); ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Completion Rate & System Health -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Completion Rate -->
        <div class="chart-card">
            <h3><i class="fas fa-tasks"></i> Course Completion Rate</h3>
            <div class="flex items-center justify-center py-8">
                <?php
                $completionRate = $totalEnrollments > 0 ? round(($completedEnrollments / $totalEnrollments) * 100) : 0;
                $circumference = 2 * M_PI * 52;
                $offset = $circumference - ($completionRate / 100) * $circumference;
                ?>
                <div class="progress-ring">
                    <svg width="120" height="120">
                        <circle cx="60" cy="60" r="52" stroke="#E5E7EB" stroke-width="12" fill="none" />
                        <circle class="progress-ring-circle" cx="60" cy="60" r="52" stroke="url(#gradient)"
                            stroke-width="12" fill="none" stroke-dasharray="<?php echo $circumference; ?>"
                            stroke-dashoffset="<?php echo $offset; ?>" stroke-linecap="round" />
                        <defs>
                            <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#10B981" />
                                <stop offset="100%" stop-color="#059669" />
                            </linearGradient>
                        </defs>
                    </svg>
                    <div class="progress-ring-text"><?php echo $completionRate; ?>%</div>
                </div>
                <div class="ml-8">
                    <p class="text-2xl font-bold text-gray-900"><?php echo number_format($completedEnrollments); ?></p>
                    <p class="text-gray-500">courses completed of <?php echo number_format($totalEnrollments); ?></p>
                </div>
            </div>
        </div>

        <!-- System Health -->
        <div class="chart-card">
            <h3><i class="fas fa-heartbeat"></i> System Health</h3>
            <div class="space-y-4 mt-4">
                <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-database text-white"></i>
                        </div>
                        <span class="font-medium">Database</span>
                    </div>
                    <span class="px-3 py-1 bg-green-500 text-white rounded-full text-sm">Connected</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-shield-alt text-white"></i>
                        </div>
                        <span class="font-medium">Security</span>
                    </div>
                    <span class="px-3 py-1 bg-green-500 text-white rounded-full text-sm">Enabled</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-server text-white"></i>
                        </div>
                        <span class="font-medium">Server</span>
                    </div>
                    <span class="px-3 py-1 bg-green-500 text-white rounded-full text-sm">Running</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Animated Counter
    document.addEventListener('DOMContentLoaded', function () {
        const counters = document.querySelectorAll('.counter');
        const speed = 200;

        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            const increment = target / speed;

            const updateCount = () => {
                const count = +counter.innerText;
                if (count < target) {
                    counter.innerText = Math.ceil(count + increment);
                    setTimeout(updateCount, 1);
                } else {
                    counter.innerText = target.toLocaleString();
                }
            };
            updateCount();
        });

        const getTheme = () => document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
        const applyChartTheme = (charts) => {
            const isDark = getTheme() === 'dark';
            const gridColor = isDark ? 'rgba(148, 163, 184, 0.18)' : 'rgba(0, 0, 0, 0.05)';
            const tickColor = isDark ? 'rgba(226, 232, 240, 0.9)' : 'rgba(15, 23, 42, 0.8)';

            charts.forEach((chart) => {
                if (!chart) return;
                chart.options.plugins = chart.options.plugins || {};
                chart.options.plugins.legend = chart.options.plugins.legend || {};
                chart.options.plugins.legend.labels = chart.options.plugins.legend.labels || {};
                chart.options.plugins.legend.labels.color = tickColor;

                if (chart.options.scales?.x) {
                    chart.options.scales.x.ticks = chart.options.scales.x.ticks || {};
                    chart.options.scales.x.ticks.color = tickColor;
                    chart.options.scales.x.grid = chart.options.scales.x.grid || {};
                    chart.options.scales.x.grid.color = gridColor;
                }
                if (chart.options.scales?.y) {
                    chart.options.scales.y.ticks = chart.options.scales.y.ticks || {};
                    chart.options.scales.y.ticks.color = tickColor;
                    chart.options.scales.y.grid = chart.options.scales.y.grid || {};
                    chart.options.scales.y.grid.color = gridColor;
                }

                chart.update();
            });
        };

        // Growth Chart
        const growthCtx = document.getElementById('growthChart').getContext('2d');
        const growthChart = new Chart(growthCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($chartLabels); ?>,
                datasets: [
                    {
                        label: 'New Users',
                        data: <?php echo json_encode($chartUserData); ?>,
                        borderColor: '#3B82F6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#3B82F6',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5
                    },
                    {
                        label: 'Enrollments',
                        data: <?php echo json_encode($chartEnrollmentData); ?>,
                        borderColor: '#10B981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#10B981',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            color: 'rgba(15, 23, 42, 0.8)'
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            color: 'rgba(15, 23, 42, 0.8)'
                        }
                    },
                    x: {
                        ticks: {
                            color: 'rgba(15, 23, 42, 0.8)'
                        },
                        grid: {
                            display: false
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                }
            }
        });

        // Role Distribution Chart
        const roleCtx = document.getElementById('roleChart').getContext('2d');
        const roleChart = new Chart(roleCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($roleLabels); ?>,
                datasets: [{
                    data: <?php echo json_encode($roleData); ?>,
                    backgroundColor: [
                        '#EF4444',
                        '#3B82F6',
                        '#10B981',
                        '#F59E0B',
                        '#8B5CF6'
                    ],
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 15,
                            color: 'rgba(15, 23, 42, 0.8)'
                        }
                    }
                }
            }
        });

        applyChartTheme([growthChart, roleChart]);
        window.addEventListener('themechange', () => applyChartTheme([growthChart, roleChart]));
    });
</script>

<?php require_once '../includes/footer.php'; ?>
