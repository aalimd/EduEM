<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Course Forums Index - Modern Premium Redesign
 * Forums listing with rose theme
 */

require_once __DIR__ . '/../includes/auth.php';

// Auth + activation MUST run before any HTML output (header.php).
requireFullActivation();

$pageTitle = 'Course Forums';
$user = getCurrentUser();

require_once __DIR__ . '/../includes/header.php';

$db = getDB();
$error = '';
$forums = [];

// Get courses with forum activity
try {
    $stmt = $db->prepare("
        SELECT
            c.id as course_id,
            c.title as course_title,
            c.category,
            c.directory_name,
            COUNT(DISTINCT fp.id) as total_posts,
            COUNT(DISTINCT fr.id) as total_replies,
            MAX(fp.created_at) as last_activity
        FROM courses c
        JOIN enrollments e ON c.id = e.course_id
        LEFT JOIN forum_posts fp ON c.id = fp.course_id
        LEFT JOIN forum_replies fr ON fp.id = fr.post_id
        WHERE e.student_id = ? AND c.is_active = 1
        GROUP BY c.id, c.title, c.category, c.directory_name
        ORDER BY last_activity DESC, c.title ASC
    ");
    $stmt->execute([$user['id']]);
    $forums = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error fetching forums: " . $e->getMessage());
    $error = "Failed to load course forums.";
}

$totalPosts = array_sum(array_column($forums, 'total_posts'));
$totalReplies = array_sum(array_column($forums, 'total_replies'));
?>

<style>
    .forums-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 1.5rem;
    }

    /* Page Header */
    .page-header {
        background: linear-gradient(135deg, #F43F5E 0%, #E11D48 50%, #BE123C 100%);
        border-radius: 1.5rem;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(244, 63, 94, 0.3);
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.15) 0%, transparent 70%);
        animation: float 8s infinite ease-in-out;
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-20px);
        }
    }

    /* Stats Cards */
    .stat-card {
        background: white;
        border-radius: 1rem;
        padding: 1.25rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        text-align: center;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 0.75rem;
        font-size: 1.25rem;
    }

    .stat-icon.rose {
        background: linear-gradient(135deg, #F43F5E, #E11D48);
        color: white;
    }

    .stat-icon.blue {
        background: linear-gradient(135deg, #3B82F6, #1D4ED8);
        color: white;
    }

    .stat-icon.green {
        background: linear-gradient(135deg, #10B981, #059669);
        color: white;
    }

    .stat-value {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1F2937;
    }

    .stat-label {
        font-size: 0.75rem;
        color: #6B7280;
        text-transform: uppercase;
    }

    /* Forum Card */
    .forum-card {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .forum-card:hover {
        border-color: #F43F5E;
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(244, 63, 94, 0.15);
    }

    .forum-card-body {
        padding: 1.5rem;
    }

    .forum-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        background: linear-gradient(135deg, #F43F5E, #E11D48);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .forum-stats {
        display: flex;
        gap: 1rem;
        margin: 1rem 0;
    }

    .forum-stat {
        display: flex;
        align-items: center;
        gap: 0.375rem;
        font-size: 0.875rem;
        color: #6B7280;
    }

    .forum-stat i {
        color: #F43F5E;
    }

    .activity-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 500;
        background: #F3F4F6;
        color: #6B7280;
    }

    .activity-badge.active {
        background: #D1FAE5;
        color: #059669;
    }

    .btn-forum {
        display: inline-flex;
        align-items: center;
        padding: 0.625rem 1.25rem;
        background: linear-gradient(135deg, #F43F5E, #E11D48);
        color: white;
        border: none;
        border-radius: 0.75rem;
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(244, 63, 94, 0.3);
    }

    .btn-forum:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(244, 63, 94, 0.4);
        color: white;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 1.5rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .empty-state-icon {
        width: 100px;
        height: 100px;
        background: #FEE2E2;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2.5rem;
        color: #F43F5E;
    }

    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem;
        }

        .page-header h1 {
            font-size: 1.5rem;
        }

        .stat-card {
            padding: 1rem;
        }

        .stat-value {
            font-size: 1.5rem;
        }

        .forum-card-body {
            padding: 1rem;
        }
    }

    /* ========== DARK MODE FIXES ========== */
    [data-theme="dark"] .stat-card {
        background: #1e293b;
        border: 1px solid #334155;
    }

    [data-theme="dark"] .stat-value {
        color: #f1f5f9;
    }

    [data-theme="dark"] .stat-label {
        color: #94a3b8;
    }

    [data-theme="dark"] .forum-card {
        background: #1e293b;
        border-color: #334155;
    }

    [data-theme="dark"] .forum-card:hover {
        border-color: #F43F5E;
    }

    [data-theme="dark"] .forum-card-body {
        background: #1e293b;
    }

    [data-theme="dark"] .forum-card h3 a {
        color: #f1f5f9;
    }

    [data-theme="dark"] .forum-card h3 a:hover {
        color: #fb7185;
    }

    [data-theme="dark"] .forum-stat {
        color: #94a3b8;
    }

    [data-theme="dark"] .activity-badge {
        background: #334155;
        color: #94a3b8;
    }

    [data-theme="dark"] .activity-badge.active {
        background: rgba(16, 185, 129, 0.2);
        color: #34d399;
    }

    [data-theme="dark"] .empty-state {
        background: #1e293b;
        border: 1px solid #334155;
    }

    [data-theme="dark"] .empty-state h3 {
        color: #f1f5f9;
    }

    [data-theme="dark"] .empty-state p {
        color: #94a3b8;
    }

    [data-theme="dark"] .empty-state-icon {
        background: rgba(244, 63, 94, 0.2);
    }

    [data-theme="dark"] .text-gray-500 {
        color: #94a3b8 !important;
    }

    [data-theme="dark"] .text-gray-700,
    [data-theme="dark"] .text-gray-900 {
        color: #f1f5f9 !important;
    }
</style>

<div class="forums-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold"><i class="fas fa-comments mr-3"></i>Course Forums</h1>
                <p class="text-lg opacity-90 mt-2">Discuss topics and collaborate with fellow students</p>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-users text-6xl opacity-30"></i>
            </div>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6">
            <i class="fas fa-exclamation-circle mr-2"></i><?php echo htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <!-- Stats Overview -->
    <div class="grid grid-cols-3 gap-4 mb-8">
        <div class="stat-card">
            <div class="stat-icon rose"><i class="fas fa-graduation-cap"></i></div>
            <div class="stat-value"><?php echo count($forums); ?></div>
            <div class="stat-label">Forums</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-file-alt"></i></div>
            <div class="stat-value"><?php echo $totalPosts; ?></div>
            <div class="stat-label">Posts</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-reply"></i></div>
            <div class="stat-value"><?php echo $totalReplies; ?></div>
            <div class="stat-label">Replies</div>
        </div>
    </div>

    <?php if (empty($forums)): ?>
        <div class="empty-state">
            <div class="empty-state-icon"><i class="fas fa-comments"></i></div>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No Course Forums Available</h3>
            <p class="text-gray-500 mb-6">Enroll in courses to access their discussion forums.</p>
            <a href="<?php echo $basePath ?? '../'; ?>student/courses.php" class="btn-forum">
                <i class="fas fa-search mr-2"></i>Browse Courses
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($forums as $forum): ?>
                <div class="forum-card">
                    <div class="forum-card-body">
                        <div class="flex items-start gap-4">
                            <div class="forum-icon"><i class="fas fa-comments"></i></div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-bold text-gray-900 mb-1">
                                    <a href="course_forum.php?course_id=<?php echo $forum['course_id']; ?>"
                                        class="hover:text-rose-600 transition-colors">
                                        <?php echo htmlspecialchars($forum['course_title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                    </a>
                                </h3>
                                <p class="text-sm text-gray-500">
                                    <?php echo htmlspecialchars($forum['category'] ?? 'General', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </p>
                            </div>
                        </div>

                        <div class="forum-stats">
                            <div class="forum-stat"><i class="fas fa-file-alt"></i> <?php echo (int) $forum['total_posts']; ?>
                                posts</div>
                            <div class="forum-stat"><i class="fas fa-reply"></i> <?php echo (int) $forum['total_replies']; ?>
                                replies</div>
                        </div>

                        <div class="flex items-center justify-between">
                            <?php if (!empty($forum['last_activity'])): ?>
                                <span class="activity-badge active">
                                    <i class="fas fa-clock mr-1"></i><?php echo date('M j', strtotime($forum['last_activity'])); ?>
                                </span>
                            <?php else: ?>
                                <span class="activity-badge">No activity yet</span>
                            <?php endif; ?>

                            <a href="course_forum.php?course_id=<?php echo $forum['course_id']; ?>" class="btn-forum">
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>