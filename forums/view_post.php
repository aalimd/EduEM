<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * View Discussion Post - Modern Premium Redesign
 * Display forum posts and replies with rose theme
 */

require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$user = getCurrentUser();
$db = getDB();
$post_id = isset($_GET['post_id']) ? (int) $_GET['post_id'] : 0;
$course_id = isset($_GET['course_id']) ? (int) $_GET['course_id'] : 0;

$hasAccess = false;
$course_title = '';
$accessError = '';

// Check if post_id is provided and valid
if ($post_id <= 0 && isset($_GET['post_id'])) {
    // Special case: post_id=0 indicates a database issue with AUTO_INCREMENT
    $accessError = 'Invalid post ID. This may indicate a database configuration issue. Please contact the administrator.';
}

if ($post_id > 0) {
    try {
        $stmt = $db->prepare("
            SELECT fp.course_id, c.title as course_title
            FROM forum_posts fp
            JOIN courses c ON fp.course_id = c.id
            LEFT JOIN enrollments e ON c.id = e.course_id AND e.student_id = ?
            WHERE fp.id = ? AND c.is_active = 1 AND (c.instructor_id = ? OR e.student_id IS NOT NULL)
        ");
        $stmt->execute([$user['id'], $post_id, $user['id']]);
        $accessCheck = $stmt->fetch();
        if ($accessCheck) {
            $hasAccess = true;
            $course_title = $accessCheck['course_title'];
            if (!$course_id)
                $course_id = $accessCheck['course_id'];
        } else {
            $accessError = 'You do not have permission to view this discussion. You may not be enrolled in this course.';
        }
    } catch (PDOException $e) {
        error_log("Error checking post access: " . $e->getMessage());
        $accessError = 'An error occurred while checking access permissions.';
    }
}

if (!$hasAccess) {
    $errorMsg = $accessError ?: 'You do not have permission to view this discussion.';
    echo '<!DOCTYPE html><html><head><title>Access Denied</title>
<meta charset="UTF-8">
    <style>body{font-family:system-ui,sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;background:#f3f4f6;}
    .container{text-align:center;padding:3rem;background:white;border-radius:1rem;box-shadow:0 10px 40px rgba(0,0,0,0.1);max-width:500px;}
    h1{color:#ef4444;margin-bottom:1rem;}p{color:#6b7280;margin-bottom:1.5rem;}
    a{display:inline-block;padding:0.75rem 1.5rem;background:#3b82f6;color:white;text-decoration:none;border-radius:0.5rem;}</style></head>
    <body><div class="container"><h1>Access Denied</h1><p>' . htmlspecialchars($errorMsg, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>
    <a href="index.php">Back to Forums</a></div></body></html>';
    exit;
}

// Get post data
$post = null;
$replies = [];
try {
    $stmt = $db->prepare("
        SELECT fp.id, fp.title, fp.content, fp.created_at, fp.is_pinned, fp.is_locked,
               u.first_name, u.last_name, u.role,
               CASE WHEN u.role = 'admin' THEN 'Admin' WHEN u.role = 'instructor' THEN 'Instructor' ELSE 'Student' END as author_role
        FROM forum_posts fp
        JOIN users u ON fp.user_id = u.id
        WHERE fp.id = ?
    ");
    $stmt->execute([$post_id]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($post)
        $post['author_name'] = trim($post['first_name'] . ' ' . $post['last_name']);

    $stmt = $db->prepare("
        SELECT fr.id, fr.content, fr.created_at, u.first_name, u.last_name, u.role,
               CASE WHEN u.role = 'admin' THEN 'Admin' WHEN u.role = 'instructor' THEN 'Instructor' ELSE 'Student' END as author_role
        FROM forum_replies fr
        JOIN users u ON fr.user_id = u.id
        WHERE fr.post_id = ? ORDER BY fr.created_at ASC
    ");
    $stmt->execute([$post_id]);
    $replies = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($replies as &$r)
        $r['author_name'] = trim($r['first_name'] . ' ' . $r['last_name']);
} catch (PDOException $e) {
    error_log("Failed to load forum post: " . $e->getMessage());
    die('Error loading discussion post');
}

if (!$post)
    die('Discussion post not found');

// Handle reply submission (CSRF enforced by requireLogin() + explicit form token)
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_reply') {
    $content = trim($_POST['content'] ?? '');
    if (!empty($content)) {
        if ($post['is_locked']) {
            $error = "This discussion is locked.";
        } else {
            try {
                $stmt = $db->prepare("INSERT INTO forum_replies (post_id, user_id, content, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())");
                $stmt->execute([$post_id, $user['id'], $content]);
                header("Location: view_post.php?post_id=" . $post_id . "&course_id=" . $course_id);
                exit;
            } catch (PDOException $e) {
                $error = "Failed to post reply.";
            }
        }
    } else {
        $error = "Reply content cannot be empty.";
    }
}

$pageTitle = 'Discussion: ' . htmlspecialchars($post['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
require_once __DIR__ . '/../includes/header.php';
?>

<style>
    .post-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 1.5rem;
    }

    .post-header {
        background: linear-gradient(135deg, #F43F5E 0%, #E11D48 50%, #BE123C 100%);
        border-radius: 1.5rem;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(244, 63, 94, 0.3);
    }

    .post-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.15) 0%, transparent 70%);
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

    .main-post-card {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        margin-bottom: 1.5rem;
    }

    .main-post-content {
        padding: 1.5rem;
    }

    .author-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: linear-gradient(135deg, #F43F5E, #E11D48);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .reply-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #F3F4F6;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6B7280;
        flex-shrink: 0;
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

    .replies-section {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .replies-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #E5E7EB;
        font-weight: 600;
        color: #1F2937;
    }

    .reply-item {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #E5E7EB;
    }

    .reply-item:last-child {
        border-bottom: none;
    }

    .reply-form {
        background: #F9FAFB;
        padding: 1.5rem;
        border-top: 1px solid #E5E7EB;
    }

    .form-textarea {
        width: 100%;
        padding: 0.75rem;
        border: 2px solid #E5E7EB;
        border-radius: 0.75rem;
        font-size: 0.875rem;
        transition: all 0.2s ease;
        resize: vertical;
    }

    .form-textarea:focus {
        outline: none;
        border-color: #F43F5E;
    }

    .btn-reply {
        display: inline-flex;
        align-items: center;
        padding: 0.75rem 1.25rem;
        background: linear-gradient(135deg, #F43F5E, #E11D48);
        color: white;
        border: none;
        border-radius: 0.75rem;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(244, 63, 94, 0.3);
    }

    .btn-reply:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(244, 63, 94, 0.4);
    }

    .locked-message {
        background: #FEE2E2;
        color: #991B1B;
        padding: 1rem;
        text-align: center;
        border-radius: 0.75rem;
    }

    .empty-replies {
        text-align: center;
        padding: 3rem;
        color: #6B7280;
    }

    .empty-replies i {
        font-size: 3rem;
        color: #D1D5DB;
        margin-bottom: 1rem;
    }

    @media (max-width: 768px) {
        .post-header {
            padding: 1.5rem;
        }

        .main-post-content,
        .reply-item,
        .reply-form {
            padding: 1rem;
        }
    }
</style>

<div class="post-container">
    <!-- Post Header -->
    <div class="post-header">
        <div class="breadcrumb">
            <a href="index.php"><i class="fas fa-comments"></i> Forums</a>
            <span>/</span>
            <a
                href="course_forum.php?course_id=<?php echo $course_id; ?>"><?php echo htmlspecialchars($course_title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></a>
            <span>/</span>
            <span>Discussion</span>
        </div>
        <h1 class="text-xl font-bold"><?php echo htmlspecialchars($post['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h1>
    </div>

    <?php if ($error): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6">
            <i class="fas fa-exclamation-circle mr-2"></i><?php echo htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <!-- Main Post -->
    <div class="main-post-card">
        <div class="main-post-content">
            <div class="flex items-start gap-4">
                <div class="author-avatar"><i class="fas fa-user"></i></div>
                <div class="flex-1">
                    <div class="flex items-center gap-2 flex-wrap mb-2">
                        <span
                            class="font-semibold text-gray-900"><?php echo htmlspecialchars($post['author_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                        <?php
                        $roleLabel = preg_replace('/[^a-zA-Z]/', '', (string) ($post['author_role'] ?? 'Student'));
                        $roleClass = strtolower($roleLabel !== '' ? $roleLabel : 'student');
                        ?>
                        <span
                            class="author-badge <?php echo htmlspecialchars($roleClass, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($roleLabel !== '' ? $roleLabel : 'Student', ENT_QUOTES, 'UTF-8'); ?></span>
                        <span class="text-sm text-gray-500">•
                            <?php echo date('M j, Y \a\t g:i A', strtotime($post['created_at'])); ?></span>
                    </div>
                    <div class="text-gray-700 leading-relaxed"><?php echo nl2br(htmlspecialchars($post['content'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Replies Section -->
    <div class="replies-section">
        <div class="replies-header">
            <i class="fas fa-reply text-rose-500 mr-2"></i><?php echo count($replies); ?> Replies
        </div>

        <?php if (empty($replies)): ?>
            <div class="empty-replies">
                <i class="fas fa-comments"></i>
                <p>No replies yet. Be the first to reply!</p>
            </div>
        <?php else: ?>
            <?php foreach ($replies as $reply): ?>
                <div class="reply-item">
                    <div class="flex items-start gap-4">
                        <div class="reply-avatar"><i class="fas fa-user"></i></div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2 flex-wrap mb-2">
                                <span
                                    class="font-semibold text-gray-900"><?php echo htmlspecialchars($reply['author_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                                <?php
                                $replyRoleLabel = preg_replace('/[^a-zA-Z]/', '', (string) ($reply['author_role'] ?? 'Student'));
                                $replyRoleClass = strtolower($replyRoleLabel !== '' ? $replyRoleLabel : 'student');
                                ?>
                                <span
                                    class="author-badge <?php echo htmlspecialchars($replyRoleClass, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($replyRoleLabel !== '' ? $replyRoleLabel : 'Student', ENT_QUOTES, 'UTF-8'); ?></span>
                                <span class="text-sm text-gray-500">•
                                    <?php echo date('M j, Y \a\t g:i A', strtotime($reply['created_at'])); ?></span>
                            </div>
                            <div class="text-gray-700"><?php echo nl2br(htmlspecialchars($reply['content'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')); ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <!-- Reply Form -->
        <?php if ($post['is_locked']): ?>
            <div class="reply-form">
                <div class="locked-message">
                    <i class="fas fa-lock mr-2"></i>This discussion is locked. Replies are not allowed.
                </div>
            </div>
        <?php else: ?>
            <form method="POST" class="reply-form">
                <input type="hidden" name="action" value="add_reply">
                <?php echo function_exists('csrfTokenField') ? csrfTokenField() : ''; ?>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Add a Reply</label>
                <textarea name="content" class="form-textarea mb-3" rows="3" placeholder="Share your thoughts..."
                    required></textarea>
                <div class="flex justify-end">
                    <button type="submit" class="btn-reply"><i class="fas fa-reply mr-2"></i>Post Reply</button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>