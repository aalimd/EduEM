<?php
// Sidebar Component
// Logic to determine active menu
$currentScript = basename($_SERVER['PHP_SELF']);
$currentDir = basename(dirname($_SERVER['PHP_SELF']));
$role = isset($_SESSION['role']) ? strtolower($_SESSION['role']) : 'student';

// 1. Define Role Menus First (to avoid undefined variable errors when using them in Admin menu)
$roleMenus = [
    'student' => [
        ['type' => 'link', 'title' => 'Dashboard', 'icon' => 'fas fa-home', 'link' => 'student/dashboard.php'],
        ['type' => 'link', 'title' => 'My Courses', 'icon' => 'fas fa-book-reader', 'link' => 'student/courses.php'],
        ['type' => 'link', 'title' => 'Progress', 'icon' => 'fas fa-chart-line', 'link' => 'student/progress.php'],
        ['type' => 'link', 'title' => 'My Assessments', 'icon' => 'fas fa-tasks', 'link' => 'student/my_assessments.php'],
        ['type' => 'link', 'title' => 'Certificates', 'icon' => 'fas fa-certificate', 'link' => 'certificates/my_certificates.php'],
        ['type' => 'link', 'title' => 'Subscription', 'icon' => 'fas fa-crown', 'link' => 'student/subscription.php'],
        ['type' => 'link', 'title' => 'Forums', 'icon' => 'fas fa-comments', 'link' => 'forums/index.php'],
        ['type' => 'link', 'title' => 'Profile', 'icon' => 'fas fa-user', 'link' => 'student/profile.php'],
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

    ['type' => 'header', 'title' => 'Academic'],
    ['type' => 'link', 'title' => 'All Courses', 'icon' => 'fas fa-book', 'link' => 'admin/courses.php'],
    ['type' => 'link', 'title' => 'Course Access', 'icon' => 'fas fa-lock-open', 'link' => 'admin/course_access.php'],
    ['type' => 'link', 'title' => 'Course Buttons', 'icon' => 'fas fa-mouse-pointer', 'link' => 'admin/course_buttons.php'],
    ['type' => 'link', 'title' => 'Subscriptions', 'icon' => 'fas fa-crown', 'link' => 'admin/subscriptions.php'],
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
    ['type' => 'link', 'title' => 'Backups & Cron', 'icon' => 'fas fa-server', 'link' => 'scripts/automated_backup.php'],

    ['type' => 'header', 'title' => 'Role Portals (Preview)'],
    // Dynamic Role Menus (Safe to reference $roleMenus now)
    ['type' => 'dropdown', 'title' => 'Student Menu', 'icon' => 'fas fa-user-graduate', 'items' => $roleMenus['student']],
    ['type' => 'dropdown', 'title' => 'Instructor Menu', 'icon' => 'fas fa-chalkboard-teacher', 'items' => $roleMenus['instructor']],
    ['type' => 'dropdown', 'title' => 'Supervisor Menu', 'icon' => 'fas fa-user-tie', 'items' => $roleMenus['supervisor']],
    ['type' => 'dropdown', 'title' => 'Mentor Menu', 'icon' => 'fas fa-hands-helping', 'items' => $roleMenus['mentor']],
];

// Fallback for unknown role
$currentMenu = $menus[$role] ?? $menus['student'];
?>

<!-- Sidebar Container -->
<aside id="main-sidebar"
    class="fixed left-0 top-16 bottom-0 w-64 bg-white/95 dark:bg-slate-900/95 backdrop-blur-2xl border-r border-gray-200 dark:border-slate-800 z-40 transition-transform duration-300 transform -translate-x-full md:translate-x-0 shadow-[4px_0_24px_rgba(0,0,0,0.02)] flex flex-col">

    <!-- Role Label (Fixed Top) -->
    <div class="flex-shrink-0 px-6 py-6 mb-2">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest">
                <?php echo ucfirst($role); ?> Workspace
            </span>
            <span
                class="px-2 py-0.5 rounded text-[10px] font-semibold bg-gray-100 dark:bg-slate-800 text-gray-500 dark:text-gray-400 border border-gray-200 dark:border-slate-700">
                v2.1
            </span>
        </div>
    </div>

    <!-- Menu Items (Scrollable Area) -->
    <nav class="flex-1 overflow-y-auto custom-scrollbar px-3 pb-4 space-y-1">
        <?php foreach ($currentMenu as $index => $item): ?>

            <?php if (isset($item['type']) && $item['type'] === 'header'): ?>
                <!-- Section Header -->
                <div class="px-4 mt-8 mb-3 first:mt-2">
                    <span class="text-[11px] font-extrabold text-slate-400/80 dark:text-slate-500 uppercase tracking-wider">
                        <?php echo $item['title']; ?>
                    </span>
                </div>

            <?php elseif (isset($item['type']) && $item['type'] === 'dropdown'): ?>
                <!-- Dropdown Menu -->
                <div class="relative group">
                    <button onclick="toggleDropdown('dropdown-<?php echo $index; ?>')"
                        class="w-full flex items-center justify-between px-4 py-3.5 text-[14px] font-medium rounded-xl text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white transition-all duration-200 group focus:outline-none">
                        <div class="flex items-center">
                            <i
                                class="<?php echo $item['icon']; ?> w-5 h-5 mr-3 text-center text-gray-400 dark:text-gray-500 group-hover:text-amber-500 transition-colors"></i>
                            <span class="tracking-wide"><?php echo $item['title']; ?></span>
                        </div>
                        <i id="icon-dropdown-<?php echo $index; ?>"
                            class="fas fa-chevron-down text-xs text-gray-400 transition-transform duration-200"></i>
                    </button>

                    <!-- Dropdown Content -->
                    <div id="dropdown-<?php echo $index; ?>"
                        class="hidden pl-4 pr-2 py-2 space-y-1 bg-gray-50/50 dark:bg-slate-800/30 rounded-lg mt-1 mb-2 border border-gray-100 dark:border-slate-700/50 mx-2">
                        <?php foreach ($item['items'] as $subItem): ?>
                            <?php
                            // Skip headers inside dropdowns for cleaner look, or style them differently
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
                <a href="<?php echo toCleanUrl($linkHref); ?>"
                    class="flex items-center px-4 py-3.5 text-[14px] font-medium rounded-xl transition-all duration-200 group mb-1 <?php echo $isLinkActive ? 'bg-gradient-to-r from-blue-50 to-white dark:from-blue-900/20 dark:to-slate-900 text-blue-600 dark:text-blue-400 shadow-[0_2px_8px_rgba(37,99,235,0.08)] ring-1 ring-blue-100/50 dark:ring-blue-800/30' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white'; ?>">
                    <i
                        class="<?php echo $item['icon']; ?> w-5 h-5 mr-3 text-center transition-transform <?php echo $isLinkActive ? 'scale-110 text-blue-600 dark:text-blue-400' : 'group-hover:scale-110 text-gray-400 dark:text-gray-500'; ?>"></i>
                    <span class="tracking-wide"><?php echo $item['title']; ?></span>
                    <?php if ($isLinkActive): ?>
                        <div class="ml-auto w-1.5 h-1.5 rounded-full bg-blue-500 shadow-[0_0_8px_rgba(59,130,246,0.6)]"></div>
                    <?php endif; ?>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>

    <!-- Logout (Fixed Bottom) -->
    <div
        class="flex-shrink-0 p-4 border-t border-gray-100 dark:border-slate-800 bg-white/80 dark:bg-slate-900/80 backdrop-blur-sm">
        <a href="<?php echo toCleanUrl($basePath . 'auth/logout.php'); ?>"
            class="flex items-center justify-center px-4 py-3 text-[14px] font-bold text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/10 rounded-xl transition-all border border-transparent hover:border-red-100 dark:hover:border-red-900/20 group">
            <i class="fas fa-sign-out-alt w-5 h-5 mr-2 transition-transform group-hover:-translate-x-1"></i>
            Sign Out
        </a>
    </div>
</aside>

<!-- Mobile Overlay -->
<div id="sidebar-overlay"
    class="fixed inset-0 bg-gray-900/60 z-30 hidden md:hidden glass-overlay trigger-close-sidebar backdrop-blur-sm transition-all">
</div>

<script>
    function toggleDropdown(id) {
        const el = document.getElementById(id);
        const icon = document.getElementById('icon-' + id);
        if (el.classList.contains('hidden')) {
            el.classList.remove('hidden');
            icon.classList.add('rotate-180');
        } else {
            el.classList.add('hidden');
            icon.classList.remove('rotate-180');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const sidebar = document.getElementById('main-sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const toggleBtn = document.getElementById('mobile-sidebar-toggle');

        function toggleSidebar() {
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }
        }

        if (toggleBtn) toggleBtn.addEventListener('click', (e) => { e.stopPropagation(); toggleSidebar(); });
        if (overlay) overlay.addEventListener('click', toggleSidebar);
    });
</script>
