<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Course Discussion Forum - Modern Premium Redesign
 * Forum posts listing with rose theme
 */

require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$user = getCurrentUser();
$db = getDB();

$course_id = isset($_GET['course_id']) ? (int) $_GET['course_id'] : 0;
$hasAccess = false;
$course = null;
$error = '';

if ($course_id > 0) {
    try {
        $stmt = $db->prepare("
            SELECT c.*,
                   CASE WHEN c.instructor_id = ? THEN 'instructor'
                        WHEN e.student_id IS NOT NULL THEN 'student'
                        ELSE 'none' END as user_role
            FROM courses c
            LEFT JOIN enrollments e ON c.id = e.course_id AND e.student_id = ?
            WHERE c.id = ? AND c.is_active = 1
        ");
        $stmt->execute([$user['id'], $user['id'], $course_id]);
        $course = $stmt->fetch();
        if ($course && $course['user_role'] !== 'none')
            $hasAccess = true;
    } catch (Exception $e) {
        error_log("Error checking course access: " . $e->getMessage());
    }
}

if (!$hasAccess) {
    die('<div style="text-align:center;padding:4rem;"><h1>Access Denied</h1><p>You are not enrolled in this course.</p><a href="index.php">Back to Forums</a></div>');
}

// Handle new post submission (CSRF enforced by requireLogin() + explicit form token)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'new_post') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    if (!empty($title) && !empty($content)) {
        try {
            $stmt = $db->prepare("INSERT INTO forum_posts (course_id, user_id, title, content, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())");
            $stmt->execute([$course_id, $user['id'], $title, $content]);
            header("Location: course_forum.php?course_id=" . $course_id);
            exit;
        } catch (PDOException $e) {
            error_log("Failed to create forum post: " . $e->getMessage());
            $error = "Failed to create post. Please try again.";
        }
    } else {
        $error = "Title and content are required.";
    }
}

$pageTitle = 'Discussion Forum - ' . htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
require_once __DIR__ . '/../includes/header.php';

// Get forum posts
$forumPosts = [];
try {
    $stmt = $db->prepare("
        SELECT fp.id, fp.title, fp.content, fp.created_at, fp.is_pinned, fp.is_locked,
               u.first_name, u.last_name, u.role,
               CASE WHEN u.role = 'admin' THEN 'Admin' WHEN u.role = 'instructor' THEN 'Instructor' ELSE 'Student' END as author_role,
               COALESCE(reply_counts.reply_count, 0) as replies_count
        FROM forum_posts fp
        JOIN users u ON fp.user_id = u.id
        LEFT JOIN (SELECT post_id, COUNT(*) as reply_count FROM forum_replies GROUP BY post_id) reply_counts ON fp.id = reply_counts.post_id
        WHERE fp.course_id = ?
        ORDER BY fp.is_pinned DESC, fp.created_at DESC
    ");
    $stmt->execute([$course_id]);
    $forumPosts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($forumPosts as &$post) {
        $post['author_name'] = trim($post['first_name'] . ' ' . $post['last_name']);
    }
} catch (PDOException $e) {
    error_log("Failed to load forum posts: " . $e->getMessage());
}
?>

<style>
    .forum-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 1.5rem;
    }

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

    .breadcrumb {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        opacity: 0.9;
        margin-bottom: 0.75rem;
    }

    .breadcrumb a {
        color: white;
        opacity: 0.8;
    }

    .breadcrumb a:hover {
        opacity: 1;
    }

    .btn-new-post {
        display: inline-flex;
        align-items: center;
        padding: 0.75rem 1.5rem;
        background: white;
        color: #E11D48;
        border: none;
        border-radius: 0.75rem;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .btn-new-post:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }

    .post-card {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        margin-bottom: 1rem;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        overflow: hidden;
    }

    .post-card:hover {
        border-color: #F43F5E;
        box-shadow: 0 8px 30px rgba(244, 63, 94, 0.15);
    }

    .post-card.pinned {
        border-color: #FCD34D;
        background: linear-gradient(90deg, #FFFBEB 0%, white 100%);
    }

    .post-content {
        padding: 1.5rem;
    }

    .post-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        font-size: 0.875rem;
        color: #6B7280;
        margin-top: 1rem;
    }

    .post-meta-item {
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }

    .post-meta-item i {
        color: #F43F5E;
    }

    .author-badge {
        padding: 0.25rem 0.5rem;
        border-radius: 9999px;
        font-size: 0.65rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .author-badge.instructor {
        background: #DBEAFE;
        color: #1D4ED8;
    }

    .author-badge.student {
        background: #D1FAE5;
        color: #059669;
    }

    .author-badge.admin {
        background: #F3E8FF;
        color: #7C3AED;
    }

    .pinned-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.5rem;
        background: #FEF3C7;
        color: #D97706;
        border-radius: 9999px;
        font-size: 0.65rem;
        font-weight: 600;
    }

    .btn-view {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        background: linear-gradient(135deg, #F43F5E, #E11D48);
        color: white;
        border-radius: 0.5rem;
        font-size: 0.75rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-view:hover {
        transform: translateY(-1px);
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 1.5rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .empty-state i {
        font-size: 4rem;
        color: #F43F5E;
        margin-bottom: 1.5rem;
        opacity: 0.5;
    }

    /* Modal */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        display: none;
        justify-content: center;
        align-items: flex-start;
        padding: 2rem;
        z-index: 1000;
        overflow-y: auto;
    }

    .modal-overlay.active {
        display: flex;
    }

    .modal-content {
        background: white;
        border-radius: 1rem;
        width: 100%;
        max-width: 700px;
        margin-top: 2rem;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    }

    .modal-header {
        padding: 1.5rem;
        border-bottom: 1px solid #E5E7EB;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header h3 {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1F2937;
    }

    .modal-body {
        padding: 1.5rem;
    }

    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-label {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
    }

    .form-input,
    .form-textarea {
        width: 100%;
        padding: 0.75rem;
        border: 2px solid #E5E7EB;
        border-radius: 0.75rem;
        font-size: 0.875rem;
        transition: all 0.2s ease;
    }

    .form-input:focus,
    .form-textarea:focus {
        outline: none;
        border-color: #F43F5E;
    }

    .modal-footer {
        padding: 1rem 1.5rem;
        border-top: 1px solid #E5E7EB;
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
    }

    .btn-cancel {
        padding: 0.75rem 1.25rem;
        background: #F3F4F6;
        color: #374151;
        border-radius: 0.5rem;
        font-weight: 600;
        cursor: pointer;
        border: none;
    }

    .btn-submit {
        padding: 0.75rem 1.25rem;
        background: linear-gradient(135deg, #F43F5E, #E11D48);
        color: white;
        border-radius: 0.5rem;
        font-weight: 600;
        cursor: pointer;
        border: none;
        transition: all 0.2s ease;
    }

    .btn-submit:hover {
        transform: translateY(-1px);
    }

    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem;
        }

        .page-header h1 {
            font-size: 1.25rem;
        }

        .post-content {
            padding: 1rem;
        }
    }
</style>

<div class="forum-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="breadcrumb">
            <a href="index.php"><i class="fas fa-comments"></i> Forums</a>
            <span>/</span>
            <span><?php echo htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
        </div>
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold"><?php echo htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h1>
                <p class="opacity-90 mt-1">Connect with fellow students and instructors</p>
            </div>
            <button onclick="openModal()" class="btn-new-post">
                <i class="fas fa-plus mr-2"></i>New Discussion
            </button>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6">
            <i class="fas fa-exclamation-circle mr-2"></i><?php echo htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <?php if (empty($forumPosts)): ?>
        <div class="empty-state">
            <i class="fas fa-comments"></i>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No Discussions Yet</h3>
            <p class="text-gray-500 mb-6">Be the first to start a conversation!</p>
            <button onclick="openModal()" class="btn-submit"><i class="fas fa-plus mr-2"></i>Start a Discussion</button>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($forumPosts as $post): ?>
                <div class="post-card <?php echo $post['is_pinned'] ? 'pinned' : ''; ?>">
                    <div class="post-content">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 flex-wrap mb-2">
                                    <?php if ($post['is_pinned']): ?>
                                        <span class="pinned-badge"><i class="fas fa-thumbtack mr-1"></i>Pinned</span>
                                    <?php endif; ?>
                                    <?php if ($post['is_locked']): ?>
                                        <span class="pinned-badge" style="background:#FEE2E2;color:#DC2626;"><i
                                                class="fas fa-lock mr-1"></i>Locked</span>
                                    <?php endif; ?>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">
                                    <a href="view_post.php?post_id=<?php echo $post['id']; ?>&course_id=<?php echo $course_id; ?>"
                                        class="hover:text-rose-600">
                                        <?php echo htmlspecialchars($post['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                    </a>
                                </h3>
                                <p class="text-gray-600 text-sm line-clamp-2">
                                    <?php echo htmlspecialchars(substr($post['content'], 0, 150)); ?>...</p>
                                <div class="post-meta">
                                    <div class="post-meta-item">
                                        <i class="fas fa-user"></i>
                                        <span><?php echo htmlspecialchars($post['author_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                                        <?php
                                        $roleLabel = preg_replace('/[^a-zA-Z]/', '', (string) ($post['author_role'] ?? 'Student'));
                                        $roleClass = strtolower($roleLabel !== '' ? $roleLabel : 'student');
                                        ?>
                                        <span
                                            class="author-badge <?php echo htmlspecialchars($roleClass, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($roleLabel !== '' ? $roleLabel : 'Student', ENT_QUOTES, 'UTF-8'); ?></span>
                                    </div>
                                    <div class="post-meta-item"><i
                                            class="fas fa-clock"></i><?php echo date('M j, Y', strtotime($post['created_at'])); ?>
                                    </div>
                                    <div class="post-meta-item"><i
                                            class="fas fa-reply"></i><?php echo $post['replies_count']; ?> replies</div>
                                </div>
                            </div>
                            <a href="view_post.php?post_id=<?php echo $post['id']; ?>&course_id=<?php echo $course_id; ?>"
                                class="btn-view">
                                View<i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- New Post Modal -->
<div id="postModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-edit text-rose-500 mr-2"></i>Start a New Discussion</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600"><i
                    class="fas fa-times text-xl"></i></button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="new_post">
            <?php echo function_exists('csrfTokenField') ? csrfTokenField() : ''; ?>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Discussion Title *</label>
                    <input type="text" name="title" class="form-input" placeholder="What would you like to discuss?"
                        required>
                </div>
                <div class="form-group">
                    <label class="form-label">Message *</label>
                    <textarea name="content" class="form-textarea" rows="6"
                        placeholder="Share your thoughts, questions, or insights..." required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="closeModal()" class="btn-cancel">Cancel</button>
                <button type="submit" class="btn-submit"><i class="fas fa-paper-plane mr-2"></i>Post Discussion</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal() { document.getElementById('postModal').classList.add('active'); }
    function closeModal() { document.getElementById('postModal').classList.remove('active'); }
    document.getElementById('postModal').addEventListener('click', function (e) { if (e.target === this) closeModal(); });
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>