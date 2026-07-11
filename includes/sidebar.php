<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// Sidebar Component
// Logic to determine active menu
$currentScript = basename($_SERVER['PHP_SELF']);
$currentDir = basename(dirname($_SERVER['PHP_SELF']));
$role = isset($_SESSION['role']) ? strtolower($_SESSION['role']) : 'student';
$databaseUpdatePendingCount = 0;

if ($role === 'admin') {
    $databaseUpdateServicePath = __DIR__ . '/services/database_update_service.php';
    if (file_exists($databaseUpdateServicePath)) {
        require_once $databaseUpdateServicePath;

        try {
            $databaseUpdateService = new DatabaseUpdateService();
            $databaseUpdatePendingCount = $databaseUpdateService->getPendingCount();
        } catch (Throwable $e) {
            $databaseUpdatePendingCount = 0;
        }
    }
}

// 1. Define Role Menus First (to avoid undefined variable errors when using them in Admin menu)
$roleMenus = [
    'student' => [
        ['type' => 'link', 'title' => 'Dashboard', 'icon' => 'fas fa-home', 'link' => 'student/dashboard.php'],
        ['type' => 'link', 'title' => 'My Courses', 'icon' => 'fas fa-book-reader', 'link' => 'student/courses.php'],
        ['type' => 'link', 'title' => 'Clinical Pearls', 'icon' => 'fas fa-bookmark', 'link' => 'student/clinical_pearls.php'],
        ['type' => 'link', 'title' => 'Study Notes', 'icon' => 'fas fa-note-sticky', 'link' => 'student/notes.php'],
        ['type' => 'link', 'title' => 'Progress', 'icon' => 'fas fa-chart-line', 'link' => 'student/progress.php'],
        ['type' => 'link', 'title' => 'My Assessments', 'icon' => 'fas fa-tasks', 'link' => 'student/my_assessments.php'],
        ['type' => 'link', 'title' => 'Certificates', 'icon' => 'fas fa-certificate', 'link' => 'certificates/my_certificates.php'],
        ['type' => 'link', 'title' => 'Subscription', 'icon' => 'fas fa-crown', 'link' => 'student/subscription.php'],
        ['type' => 'link', 'title' => 'Forums', 'icon' => 'fas fa-comments', 'link' => 'forums/index.php'],
        ['type' => 'link', 'title' => 'Profile', 'icon' => 'fas fa-user', 'link' => 'student/profile.php'],
        ['type' => 'link', 'title' => 'Install App', 'icon' => 'fas fa-download', 'link' => '#', 'id' => 'pwa-install-sidebar-btn'],
    ],
    'instructor' => [
        ['type' => 'header', 'title' => 'Teaching Management'],
        ['type' => 'link', 'title' => 'Dashboard', 'icon' => 'fas fa-tachometer-alt', 'link' => 'instructor/dashboard.php'],
        ['type' => 'link', 'title' => 'Manage Courses', 'icon' => 'fas fa-chalkboard-teacher', 'link' => 'instructor/courses.php'],
        ['type' => 'link', 'title' => 'My Students', 'icon' => 'fas fa-users', 'link' => 'instructor/students.php'],
        ['type' => 'link', 'title' => 'Analytics', 'icon' => 'fas fa-chart-pie', 'link' => 'instructor/progress.php'],
        ['type' => 'header', 'title' => 'Resources'],
        ['type' => 'link', 'title' => 'File Management', 'icon' => 'fas fa-folder-open', 'link' => 'uploads/manage.php'],
        ['type' => 'link', 'title' => 'Forums', 'icon' => 'fas fa-comments', 'link' => 'forums/index.php'],
        ['type' => 'link', 'title' => 'Profile', 'icon' => 'fas fa-user-circle', 'link' => 'instructor/profile.php'],
        ['type' => 'link', 'title' => 'Install App', 'icon' => 'fas fa-download', 'link' => '#', 'id' => 'pwa-install-sidebar-btn'],
    ],
    'mentor' => [
        ['type' => 'header', 'title' => 'Mentorship'],
        ['type' => 'link', 'title' => 'Dashboard', 'icon' => 'fas fa-tachometer-alt', 'link' => 'mentor/dashboard.php'],
        ['type' => 'link', 'title' => 'Assigned Students', 'icon' => 'fas fa-user-friends', 'link' => 'mentor/students.php'],
        ['type' => 'link', 'title' => 'Student Progress', 'icon' => 'fas fa-chart-line', 'link' => 'mentor/progress.php'],
        ['type' => 'header', 'title' => 'Communication'],
        ['type' => 'link', 'title' => 'Forums', 'icon' => 'fas fa-comments', 'link' => 'forums/index.php'],
        ['type' => 'link', 'title' => 'Notifications', 'icon' => 'fas fa-bell', 'link' => 'mentor/notifications.php'],
        ['type' => 'link', 'title' => 'Profile', 'icon' => 'fas fa-user', 'link' => 'mentor/profile.php'],
        ['type' => 'link', 'title' => 'Install App', 'icon' => 'fas fa-download', 'link' => '#', 'id' => 'pwa-install-sidebar-btn'],
    ],
    'supervisor' => [
        ['type' => 'header', 'title' => 'Supervision'],
        ['type' => 'link', 'title' => 'Dashboard', 'icon' => 'fas fa-tachometer-alt', 'link' => 'supervisor/dashboard.php'],
        ['type' => 'link', 'title' => 'All Students', 'icon' => 'fas fa-users', 'link' => 'supervisor/students.php'],
        ['type' => 'link', 'title' => 'All Instructors', 'icon' => 'fas fa-chalkboard-teacher', 'link' => 'supervisor/instructors.php'],
        ['type' => 'link', 'title' => 'All Mentors', 'icon' => 'fas fa-hands-helping', 'link' => 'supervisor/mentors.php'],
        ['type' => 'header', 'title' => 'Reports'],
        ['type' => 'link', 'title' => 'System Progress', 'icon' => 'fas fa-chart-bar', 'link' => 'supervisor/progress.php'],
        ['type' => 'link', 'title' => 'Certificates', 'icon' => 'fas fa-certificate', 'link' => 'certificates/admin_certificates.php'],
        ['type' => 'link', 'title' => 'Profile', 'icon' => 'fas fa-user-cog', 'link' => 'supervisor/profile.php'],
        ['type' => 'link', 'title' => 'Install App', 'icon' => 'fas fa-download', 'link' => '#', 'id' => 'pwa-install-sidebar-btn'],
    ],
];

// 2. Define Main Menus (referencing the Role Menus)
$menus = $roleMenus; // Start with the basic roles

// Add Admin Menu explicitly
$menus['admin'] = [
    ['type' => 'header', 'title' => 'Core Management'],
    ['type' => 'link', 'title' => 'Dashboard', 'icon' => 'fas fa-tachometer-alt', 'link' => 'admin/dashboard.php'],
    ['type' => 'link', 'title' => 'Users Manager', 'icon' => 'fas fa-users-cog', 'link' => 'admin/users.php'],
    ['type' => 'link', 'title' => 'System Settings', 'icon' => 'fas fa-cogs', 'link' => 'admin/system_settings.php'],
    ['type' => 'link', 'title' => 'Announcements', 'icon' => 'fas fa-bullhorn', 'link' => 'admin/announcements.php'],

    ['type' => 'header', 'title' => 'Academic'],
    ['type' => 'link', 'title' => 'All Courses', 'icon' => 'fas fa-book', 'link' => 'admin/courses.php'],
    ['type' => 'link', 'title' => 'Course Access', 'icon' => 'fas fa-lock-open', 'link' => 'admin/course_access.php'],
    ['type' => 'link', 'title' => 'Course Buttons', 'icon' => 'fas fa-mouse-pointer', 'link' => 'admin/course_buttons.php'],
    ['type' => 'link', 'title' => 'Subscriptions', 'icon' => 'fas fa-crown', 'link' => 'admin/subscriptions.php'],
    ['type' => 'link', 'title' => 'Control Center', 'icon' => 'fas fa-layer-group', 'link' => 'admin/subscription_control_center.php'],
    ['type' => 'link', 'title' => 'Reports', 'icon' => 'fas fa-file-alt', 'link' => 'admin/reports.php'],

    ['type' => 'header', 'title' => 'System Tools'],
    ['type' => 'link', 'title' => 'Payments Center', 'icon' => 'fas fa-receipt', 'link' => 'admin/payment_center.php'],
    ['type' => 'link', 'title' => 'Email Templates', 'icon' => 'fas fa-envelope-open-text', 'link' => 'admin/email_templates.php'],
    ['type' => 'link', 'title' => 'Notifications', 'icon' => 'fas fa-bell', 'link' => 'admin/notifications.php'],
    ['type' => 'link', 'title' => 'User Activation', 'icon' => 'fas fa-check-double', 'link' => 'admin/user_activation.php'],

    ['type' => 'header', 'title' => 'Maintenance'],
    ['type' => 'link', 'title' => 'Audit Logs', 'icon' => 'fas fa-history', 'link' => 'admin/audit_logs.php'],
    ['type' => 'link', 'title' => 'Activation Logs', 'icon' => 'fas fa-user-check', 'link' => 'admin/user_activation_logs.php'],
    ['type' => 'link', 'title' => 'Active Sessions', 'icon' => 'fas fa-shield-alt', 'link' => 'admin/sessions.php'],
    ['type' => 'link', 'title' => 'DB Updates', 'icon' => 'fas fa-database', 'link' => 'admin/database_updates.php', 'badge' => $databaseUpdatePendingCount > 0 ? $databaseUpdatePendingCount : null],
    ['type' => 'link', 'title' => 'Backups & Cron', 'icon' => 'fas fa-server', 'link' => 'admin/backup_management.php'],

    ['type' => 'header', 'title' => 'Role Portals (Preview)'],
    // Dynamic Role Menus (Safe to reference $roleMenus now)
    ['type' => 'dropdown', 'title' => 'Student Menu', 'icon' => 'fas fa-user-graduate', 'items' => $roleMenus['student']],
    ['type' => 'dropdown', 'title' => 'Instructor Menu', 'icon' => 'fas fa-chalkboard-teacher', 'items' => $roleMenus['instructor']],
    ['type' => 'dropdown', 'title' => 'Supervisor Menu', 'icon' => 'fas fa-user-tie', 'items' => $roleMenus['supervisor']],
    ['type' => 'dropdown', 'title' => 'Mentor Menu', 'icon' => 'fas fa-hands-helping', 'items' => $roleMenus['mentor']],
    ['type' => 'link', 'title' => 'Install App', 'icon' => 'fas fa-download', 'link' => '#', 'id' => 'pwa-install-sidebar-btn'],
];

// Fallback for unknown role
$currentMenu = $menus[$role] ?? $menus['student'];
?>

<style>
    #main-sidebar {
        transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1), transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        width: 16rem;
        /* Mobile default: full width off-screen */
    }

    /* Desktop Default State: Collapsed (Icon only) */
    @media (min-width: 768px) {
        #main-sidebar {
            width: 5rem;
            /* 80px default desktop */
        }

        /* Hide text elements by default on desktop */
        .sidebar-text,
        .sidebar-header,
        .sidebar-dropdown-arrow,
        .sidebar-role-label {
            display: none !important;
            opacity: 0;
            pointer-events: none;
        }

        /* Center icons by default on desktop */
        .sidebar-link-content {
            justify-content: center;
            padding: 0;
            margin: 0;
        }

        .sidebar-icon {
            margin-right: 0 !important;
            transform: scale(1.1);
        }

        /* Hide dropdowns completely in collapsed mode */
        .sidebar-dropdown-container {
            display: none !important;
        }

        /* EXPANDED DESKTOP STATE */
        body.sidebar-expanded #main-sidebar {
            width: 16rem;
            /* 256px */
        }

        body.sidebar-expanded .sidebar-text,
        body.sidebar-expanded .sidebar-header,
        body.sidebar-expanded .sidebar-dropdown-arrow,
        body.sidebar-expanded .sidebar-role-label {
            display: block !important;
            opacity: 1;
            pointer-events: auto;
        }

        body.sidebar-expanded .sidebar-link-content {
            justify-content: flex-start;
            padding: 0;
            margin: 0;
        }

        body.sidebar-expanded .sidebar-icon {
            margin-right: 0.75rem !important;
            /* mr-3 */
            transform: none;
        }

        body.sidebar-expanded .sidebar-dropdown-container {
            display: block !important;
        }
    }

    /* Tooltip Styles */
    .sidebar-tooltip {
        position: absolute;
        left: 100%;
        top: 50%;
        transform: translateY(-50%) translateX(10px);
        background: #1e293b;
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        white-space: nowrap;
        z-index: 60;
        opacity: 0;
        visibility: hidden;
        transition: all 0.2s ease;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        pointer-events: none;
    }

    /* Tooltip visible by default on desktop (since default is collapsed) */
    @media (min-width: 768px) {
        .sidebar-link-item:hover .sidebar-tooltip {
            opacity: 1;
            visibility: visible;
            transform: translateY(-50%) translateX(16px);
        }

        .sidebar-link-item:hover .sidebar-tooltip::before {
            content: '';
            position: absolute;
            left: -4px;
            top: 50%;
            transform: translateY(-50%) rotate(45deg);
            width: 8px;
            height: 8px;
            background: #1e293b;
        }

        /* Hide tooltips when expanded */
        body.sidebar-expanded .sidebar-tooltip {
            display: none !important;
        }
    }

    .sidebar-badge-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 1.55rem;
        height: 1.55rem;
        padding: 0 0.45rem;
        border-radius: 999px;
        background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
        color: #fff;
        font-size: 11px;
        font-weight: 800;
        line-height: 1;
        box-shadow: 0 10px 18px rgba(249, 115, 22, 0.22);
    }

    .sidebar-badge-dot {
        display: none;
        width: 0.6rem;
        height: 0.6rem;
        border-radius: 999px;
        background: #f59e0b;
        box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.16);
    }

    @media (min-width: 768px) {
        .sidebar-badge-pill {
            display: none;
        }

        .sidebar-badge-dot {
            display: inline-flex;
        }

        body.sidebar-expanded .sidebar-badge-pill {
            display: inline-flex !important;
        }

        body.sidebar-expanded .sidebar-badge-dot {
            display: none !important;
        }
    }
</style>

<!-- Sidebar Container -->
<aside id="main-sidebar"
    class="fixed left-0 top-16 bottom-0 bg-white/95 dark:bg-slate-900/95 backdrop-blur-2xl border-r border-gray-200 dark:border-slate-800 z-40 transform -translate-x-full md:translate-x-0 shadow-[4px_0_24px_rgba(0,0,0,0.02)] flex flex-col overflow-hidden">

    <!-- Role Label (Fixed Top) -->
    <div class="flex-shrink-0 px-6 py-6 mb-2 sidebar-role-label transition-opacity duration-200">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest truncate">
                <?php echo ucfirst($role); ?> Workspace
            </span>
            <span
                class="px-2 py-0.5 rounded text-[10px] font-semibold bg-gray-100 dark:bg-slate-800 text-gray-500 dark:text-gray-400 border border-gray-200 dark:border-slate-700">
                v2.2
            </span>
        </div>
    </div>

    <!-- Collapsed Top Spacer -->
    <div class="hidden md:block h-6 w-full sidebar-collapsed-spacer" style="display: none;"></div>

    <!-- Menu Items (Scrollable Area) -->
    <nav class="flex-1 overflow-y-auto custom-scrollbar px-3 py-4 space-y-1">
        <?php foreach ($currentMenu as $index => $item): ?>

            <?php if (isset($item['type']) && $item['type'] === 'header'): ?>
                <!-- Section Header -->
                <div class="px-4 mt-8 mb-3 first:mt-2 sidebar-header">
                    <span
                        class="text-[11px] font-extrabold text-slate-400/80 dark:text-slate-500 uppercase tracking-wider block truncate">
                        <?php echo $item['title']; ?>
                    </span>
                </div>
                <!-- Divider for collapsed mode instead of text -->
                <div class="hidden md:hidden border-t border-gray-100 dark:border-slate-800 my-4 mx-2 sidebar-divider"></div>

            <?php elseif (isset($item['type']) && $item['type'] === 'dropdown'): ?>
                <!-- Dropdown Menu -->
                <div class="relative group sidebar-dropdown-container">
                    <button onclick="toggleSidebarDropdown('dropdown-<?php echo $index; ?>')"
                        class="w-full flex items-center justify-between px-4 py-3.5 text-[14px] font-medium rounded-xl text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white transition-all duration-200 group focus:outline-none sidebar-link-item">
                        <div class="flex items-center sidebar-link-content w-full">
                            <i
                                class="<?php echo $item['icon']; ?> w-5 h-5 mr-3 text-center text-gray-400 dark:text-gray-500 group-hover:text-amber-500 transition-colors sidebar-icon"></i>
                            <span class="tracking-wide sidebar-text truncate"><?php echo $item['title']; ?></span>
                        </div>
                        <i id="icon-dropdown-<?php echo $index; ?>"
                            class="fas fa-chevron-down text-xs text-gray-400 transition-transform duration-200 sidebar-dropdown-arrow"></i>
                    </button>

                    <!-- Dropdown Content -->
                    <div id="dropdown-<?php echo $index; ?>"
                        class="hidden pl-4 pr-2 py-2 space-y-1 bg-gray-50/50 dark:bg-slate-800/30 rounded-lg mt-1 mb-2 border border-gray-100 dark:border-slate-700/50 mx-2 sidebar-dropdown-content">
                        <?php foreach ($item['items'] as $subItem): ?>
                            <?php
                            if (isset($subItem['type']) && $subItem['type'] === 'header') {
                                echo '<div class="px-4 py-1 mt-2 mb-1 text-[10px] font-bold text-gray-300 dark:text-gray-600 uppercase">' . $subItem['title'] . '</div>';
                                continue;
                            }
                            ?>
                            <a href="<?php echo toCleanUrl($basePath . ($subItem['link'] ?? '#')); ?>"
                                class="flex items-center px-4 py-2.5 text-[13px] font-medium rounded-lg text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-white dark:hover:bg-slate-800 transition-all border border-transparent hover:border-gray-100 dark:hover:border-slate-700 shadow-sm hover:shadow-md">
                                <i class="<?php echo $subItem['icon'] ?? 'fas fa-circle'; ?> w-4 h-4 mr-3 opacity-70"></i>
                                <?php echo $subItem['title'] ?? 'Link'; ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

            <?php else: ?>
                <!-- Link Item -->
                <?php
                // Strict Active State Logic
                $currentPath = $currentDir . '/' . $currentScript;
                $link = $item['link'] ?? '#';
                $isLinkActive = ($link === $currentPath);

                // Special Module Handling
                if (!$isLinkActive) {
                    if ($currentDir === 'forums' && strpos($link, 'forums/') === 0)
                        $isLinkActive = true;
                    if ($currentDir === 'certificates' && strpos($link, 'certificates/') === 0)
                        $isLinkActive = true;
                    if ($currentDir === 'uploads' && strpos($link, 'uploads/') === 0)
                        $isLinkActive = true;
                }

                $linkHref = (strpos($link, 'scripts/') === 0) ? $basePath . $link : $basePath . $link;
                ?>
                <div class="relative sidebar-link-item group">
                    <a href="<?php echo toCleanUrl($linkHref); ?>"
                        <?php if (isset($item['id'])): ?>id="<?php echo $item['id']; ?>"<?php endif; ?>
                        class="flex items-center px-4 py-3.5 text-[14px] font-medium rounded-xl transition-all duration-200 mb-1 w-full <?php echo $isLinkActive ? 'bg-gradient-to-r from-blue-50 to-white dark:from-blue-900/20 dark:to-slate-900 text-blue-600 dark:text-blue-400 shadow-[0_2px_8px_rgba(37,99,235,0.08)] ring-1 ring-blue-100/50 dark:ring-blue-800/30' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white'; ?> <?php echo (isset($item['id']) && $item['id'] === 'pwa-install-sidebar-btn') ? 'hidden pwa-install-trigger' : ''; ?>">
                        <div class="flex items-center sidebar-link-content w-full">
                            <i
                                class="<?php echo $item['icon']; ?> w-5 h-5 mr-3 text-center transition-transform sidebar-icon <?php echo $isLinkActive ? 'scale-110 text-blue-600 dark:text-blue-400' : 'group-hover:scale-110 text-gray-400 dark:text-gray-500'; ?>"></i>
                            <span class="tracking-wide sidebar-text truncate"><?php echo $item['title']; ?></span>
                        </div>
                        <?php if (!empty($item['badge']) || $isLinkActive): ?>
                            <div class="ml-auto flex items-center gap-2">
                                <?php if (!empty($item['badge'])): ?>
                                    <span class="sidebar-badge-pill"><?php echo (int) $item['badge']; ?></span>
                                    <span class="sidebar-badge-dot"></span>
                                <?php endif; ?>
                                <?php if ($isLinkActive): ?>
                                    <div
                                        class="w-1.5 h-1.5 rounded-full bg-blue-500 shadow-[0_0_8px_rgba(59,130,246,0.6)] sidebar-active-dot sidebar-text">
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </a>
                    <!-- Tooltip (Only visible when collapsed) -->
                    <div class="sidebar-tooltip"><?php echo $item['title']; ?></div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>

    <!-- Logout (Fixed Bottom) -->
    <div
        class="flex-shrink-0 p-4 border-t border-gray-100 dark:border-slate-800 bg-white/80 dark:bg-slate-900/80 backdrop-blur-sm sidebar-footer">
        <a href="<?php echo toCleanUrl($basePath . 'auth/logout.php'); ?>"
            class="flex items-center justify-center px-4 py-3 text-[14px] font-bold text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/10 rounded-xl transition-all border border-transparent hover:border-red-100 dark:hover:border-red-900/20 group w-full sidebar-link-item relative">
            <div class="flex items-center sidebar-link-content">
                <i
                    class="fas fa-sign-out-alt w-5 h-5 mr-2 transition-transform group-hover:-translate-x-1 sidebar-icon"></i>
                <span class="sidebar-text">Sign Out</span>
            </div>
            <!-- Tooltip -->
            <div class="sidebar-tooltip">Sign Out</div>
        </a>
    </div>
</aside>

<!-- Mobile Overlay -->
<div id="sidebar-overlay"
    class="fixed inset-0 bg-gray-900/60 z-30 hidden md:hidden glass-overlay trigger-close-sidebar backdrop-blur-sm transition-all">
</div>

<script>
    // --- Safe Toggler for Dropdowns ---
    function toggleSidebarDropdown(id) {
        const el = document.getElementById(id);
        const icon = document.getElementById('icon-' + id);
        if (!el) return;

        if (el.classList.contains('hidden')) {
            el.classList.remove('hidden');
            if (icon) icon.classList.add('rotate-180');
            // Save state
            try { localStorage.setItem('sidebar-dropdown-' + id, 'open'); } catch (e) { }
        } else {
            el.classList.add('hidden');
            if (icon) icon.classList.remove('rotate-180');
            // Save state
            try { localStorage.removeItem('sidebar-dropdown-' + id); } catch (e) { }
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const sidebar = document.getElementById('main-sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const mobileToggleBtn = document.getElementById('mobile-sidebar-toggle');
        const desktopToggleBtn = document.getElementById('desktop-sidebar-toggle');
        const body = document.body;

        // --- 1. Mobile Toggle Logic ---
        function toggleMobileSidebar() {
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }
        }

        if (mobileToggleBtn) mobileToggleBtn.addEventListener('click', (e) => { e.stopPropagation(); toggleMobileSidebar(); });
        if (overlay) overlay.addEventListener('click', toggleMobileSidebar);

        // --- 2. Desktop Collapse Logic ---
        function toggleDesktopCollapse() {
            body.classList.toggle('sidebar-expanded');
            const isExpanded = body.classList.contains('sidebar-expanded');
            try {
                localStorage.setItem('sidebar-expanded', isExpanded);
            } catch (e) { }
        }

        // Initialize State on Load (Default Closed)
        // Check ONLY if explicitly expanded
        try {
            if (localStorage.getItem('sidebar-expanded') === 'true') {
                body.classList.add('sidebar-expanded');
            }
        } catch (e) { }

        if (desktopToggleBtn) desktopToggleBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            toggleDesktopCollapse();
        });

        // --- 3. Keyboard Shortcut (Ctrl+B) ---
        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'b') {
                e.preventDefault();
                // Only collapse on desktop
                if (window.innerWidth >= 768) {
                    toggleDesktopCollapse();
                } else {
                    toggleMobileSidebar();
                }
            }
        });

        // --- 4. Restore Dropdown State ---
        // Restore open dropdowns only if not collapsed (or always try, css hides them anyway)
        document.querySelectorAll('.sidebar-dropdown-content').forEach(el => {
            const id = el.id;
            try {
                if (localStorage.getItem('sidebar-dropdown-' + id) === 'open') {
                    el.classList.remove('hidden');
                    const icon = document.getElementById('icon-' + id);
                    if (icon) icon.classList.add('rotate-180');
                }
            } catch (e) { }
        });

        // --- 5. Auto-Scroll to Active Item (New) ---
        // Try to find the active link (one with blue background gradient)
        // Since gradients are complex, we look for 'text-blue-600' inside navigation but exclude simple hover states
        // Better: look for the active dot we added in PHP
        const activeDot = document.querySelector('.sidebar-active-dot');
        if (activeDot) {
            // Scroll its parent link into view
            activeDot.closest('a')?.scrollIntoView({ block: 'center', behavior: 'smooth' });
        } else {
            // Fallback: look for gradient background active class
            const activeLink = document.querySelector('#main-sidebar a[class*="bg-gradient-to-r"]');
            if (activeLink) activeLink.scrollIntoView({ block: 'center', behavior: 'smooth' });
        }
    });
</script>
