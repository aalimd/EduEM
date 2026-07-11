<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * My Courses - Modern Redesign
 * Premium course cards with progress visualization
 */

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/course_publication.php';

$pageTitle = 'My Courses';
$user = getCurrentUser();

requireFullActivation();
$user = getCurrentUser();

if (!$user || ($user['role'] ?? '') !== 'student') {
    $redirects = [
        'admin' => '../admin/dashboard.php',
        'instructor' => '../instructor/dashboard.php',
        'supervisor' => '../supervisor/dashboard.php',
        'mentor' => '../mentor/dashboard.php',
    ];
    $target = $redirects[$user['role'] ?? ''] ?? '../auth/login.php';
    header('Location: ' . $target);
    exit;
}

$db = getDB();
$csrfToken = generateCSRFToken();

// Handle enrollment/unenrollment
$success_message = '';
$error_message = '';
$notice_variant = 'info';
$highlightCourseId = isset($_GET['course_id']) ? max(0, (int) $_GET['course_id']) : 0;
$highlightCourseTitle = trim((string) ($_GET['course'] ?? ''));
$autoFocusTargetCourse = false;

if (isset($_SESSION['success_message']) && $success_message === '') {
    $success_message = (string) $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}

if (isset($_SESSION['error_message']) && $error_message === '') {
    $error_message = (string) $_SESSION['error_message'];
    $notice_variant = 'error';
    unset($_SESSION['error_message']);
}

if ($error_message === '' && isset($_GET['error'])) {
    $courseLabel = $highlightCourseTitle !== '' ? '"' . $highlightCourseTitle . '"' : 'this course';
    switch ((string) $_GET['error']) {
        case 'enrollment_required':
            $error_message = 'Enroll in ' . $courseLabel . ' to continue.';
            $notice_variant = 'warning';
            $autoFocusTargetCourse = true;
            break;
        case 'subscription_required':
            $error_message = 'An active subscription is required before you can open ' . $courseLabel . '.';
            $notice_variant = 'warning';
            break;
        case 'verification_required':
            $error_message = 'Please verify and activate your account before accessing course content.';
            $notice_variant = 'warning';
            break;
        case 'access_denied':
            $error_message = $highlightCourseTitle !== '' ? 'You do not currently have access to "' . $highlightCourseTitle . '".' : 'You do not have access to this course.';
            $notice_variant = 'error';
            break;
        case 'invalid_request':
            $error_message = 'Invalid request. Please try again.';
            $notice_variant = 'error';
            break;
        case 'system_error':
            $error_message = 'A system error occurred. Please try again.';
            $notice_variant = 'error';
            break;
        case 'missing_course':
            $error_message = 'Please select a course first.';
            $notice_variant = 'warning';
            break;
        case 'invalid_course':
        case 'course_not_found':
            $error_message = $highlightCourseTitle !== '' ? 'We could not find "' . $highlightCourseTitle . '".' : 'Course not found.';
            $notice_variant = 'error';
            break;
    }
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action'])) {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error_message = 'Security validation failed. Please try again.';
    } else {
        try {
            switch ($_POST['action']) {
                case 'enroll':
                    $courseId = (int) $_POST['course_id'];
                    $result = enrollUser($user['id'], $courseId);
                    if ($result['success']) {
                        $returnToCourse = isset($_POST['return_to_course']) && (int) $_POST['return_to_course'] === 1;
                        if ($returnToCourse) {
                            $stmt = $db->prepare("SELECT id, directory_name, html_content FROM courses WHERE id = ? AND is_active = 1 LIMIT 1");
                            $stmt->execute([$courseId]);
                            $courseRow = $stmt->fetch(PDO::FETCH_ASSOC);
                            if ($courseRow) {
                                $courseUrl = resolveStudentCourseUrl(
                                    (int) ($courseRow['id'] ?? 0),
                                    (string) ($courseRow['directory_name'] ?? ''),
                                    (string) ($courseRow['html_content'] ?? '')
                                );
                                if ($courseUrl !== '') {
                                    header('Location: ' . $courseUrl);
                                    exit;
                                }
                            }
                        }

                        $success_message = $result['message'];
                    } else {
                        $error_message = $result['message'];
                        $notice_variant = 'error';
                    }
                    break;

                case 'unenroll':
                    $courseId = (int) $_POST['course_id'];
                    $stmt = $db->prepare("SELECT id, completion_status FROM enrollments WHERE student_id = ? AND course_id = ?");
                    $stmt->execute([$user['id'], $courseId]);
                    $enrollment = $stmt->fetch(PDO::FETCH_ASSOC);

                    if (!$enrollment) {
                        $error_message = 'Not enrolled in this course';
                        break;
                    }

                    if (($enrollment['completion_status'] ?? '') === 'completed') {
                        $error_message = 'Cannot unenroll from completed course';
                        break;
                    }

                    $db->beginTransaction();

                    // Keep unenroll resilient even if FK cascade differs between environments.
                    $stmt = $db->prepare("DELETE FROM progress WHERE enrollment_id = ?");
                    $stmt->execute([(int) $enrollment['id']]);

                    $stmt = $db->prepare("DELETE FROM enrollments WHERE id = ?");
                    $stmt->execute([(int) $enrollment['id']]);

                    if ($stmt->rowCount() > 0) {
                        $db->commit();
                        $success_message = 'Successfully unenrolled from the course';
                    } else {
                        $db->rollBack();
                        $error_message = 'Could not unenroll from this course';
                        $notice_variant = 'error';
                    }
                    break;
            }
        } catch (Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $error_message = function_exists('publicErrorMessage')
                ? publicErrorMessage($e, 'Unable to complete that course action. Please try again.')
                : 'Unable to complete that course action. Please try again.';
            $notice_variant = 'error';
        }
    }
}

// Get enrolled courses with progress
$enrolledCourses = [];
$enrolledStats = ['total' => 0, 'completed' => 0, 'in_progress' => 0];
try {
    $stmt = $db->prepare("
        SELECT 
            c.id, c.title, c.description, c.directory_name, c.category,
            CASE WHEN c.html_content IS NULL OR c.html_content = '' THEN '' ELSE '1' END AS has_html_content,
            e.enrollment_date, e.completion_status as enrollment_status,
            e.progress_percentage as progress,
            u.first_name as instructor_first, u.last_name as instructor_last
        FROM enrollments e 
        JOIN courses c ON e.course_id = c.id 
        LEFT JOIN users u ON c.instructor_id = u.id 
        WHERE e.student_id = ? AND c.is_active = 1 
        ORDER BY e.enrollment_date DESC
    ");
    $stmt->execute([$user['id']]);
    $enrolledCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (function_exists('hasAccessToCourse')) {
        $enrolledCourses = array_values(array_filter($enrolledCourses, function ($course) use ($user) {
            return hasAccessToCourse((int) $user['id'], (int) ($course['id'] ?? 0));
        }));
    }

    $enrolledCourses = array_values(array_filter($enrolledCourses, function ($course) {
        return isCourseStudentLaunchable((string) ($course['directory_name'] ?? ''), (string) ($course['has_html_content'] ?? ''));
    }));

    if ($highlightCourseId > 0) {
        usort($enrolledCourses, function ($left, $right) use ($highlightCourseId) {
            $leftMatch = (int) ($left['id'] ?? 0) === $highlightCourseId ? 0 : 1;
            $rightMatch = (int) ($right['id'] ?? 0) === $highlightCourseId ? 0 : 1;
            return $leftMatch <=> $rightMatch;
        });
    }

    $enrolledStats['total'] = count($enrolledCourses);
    foreach ($enrolledCourses as $c) {
        if ($c['enrollment_status'] === 'completed')
            $enrolledStats['completed']++;
        else
            $enrolledStats['in_progress']++;
    }
} catch (Exception $e) {
    error_log("Error fetching enrolled courses: " . $e->getMessage());
}

// Pagination for available courses
$page = max(1, (int) ($_GET['page'] ?? 1));
$limit = 12;
$offset = ($page - 1) * $limit;
$search = isset($_GET['search']) ? trim((string) $_GET['search']) : '';
if (function_exists('mb_strlen') && function_exists('mb_substr')) {
    if (mb_strlen($search) > 200) {
        $search = mb_substr($search, 0, 200);
    }
} elseif (strlen($search) > 200) {
    $search = substr($search, 0, 200);
}
$categoryId = isset($_GET['category_id']) ? (int) $_GET['category_id'] : 0;

$availableCourses = [];
$totalCourses = 0;
$categories = [];

try {
    // Get categories from categories table (only active ones)
    $stmt = $db->query("SELECT id, name, icon, color FROM categories WHERE is_active = 1 ORDER BY display_order ASC, name ASC");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Build query with filters
    $whereClause = "WHERE c.is_active = 1 AND c.id NOT IN (SELECT course_id FROM enrollments WHERE student_id = ?)";
    $params = [$user['id']];

    if ($search) {
        $whereClause .= " AND (c.title LIKE ? OR c.description LIKE ?)";
        $params[] = "%{$search}%";
        $params[] = "%{$search}%";
    }
    if ($categoryId > 0) {
        $whereClause .= " AND c.category_id = ?";
        $params[] = $categoryId;
    }

    $stmt = $db->prepare("
        SELECT c.id, c.title, c.description, c.directory_name, c.category,
            CASE WHEN c.html_content IS NULL OR c.html_content = '' THEN '' ELSE '1' END AS has_html_content,
            COUNT(e.id) as enrollment_count,
            u.first_name as instructor_first, u.last_name as instructor_last
        FROM courses c
        LEFT JOIN users u ON c.instructor_id = u.id
        LEFT JOIN enrollments e ON c.id = e.course_id
        {$whereClause}
        GROUP BY c.id
        ORDER BY c.title
    ");
    $stmt->execute($params);
    $availableCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (function_exists('hasAccessToCourse')) {
        $availableCourses = array_values(array_filter($availableCourses, function ($course) use ($user) {
            return hasAccessToCourse($user['id'], $course['id']);
        }));
    }

    $availableCourses = array_values(array_filter($availableCourses, function ($course) {
        return isCourseStudentLaunchable((string) ($course['directory_name'] ?? ''), (string) ($course['has_html_content'] ?? ''));
    }));

    if ($highlightCourseId > 0) {
        usort($availableCourses, function ($left, $right) use ($highlightCourseId) {
            $leftMatch = (int) ($left['id'] ?? 0) === $highlightCourseId ? 0 : 1;
            $rightMatch = (int) ($right['id'] ?? 0) === $highlightCourseId ? 0 : 1;
            return $leftMatch <=> $rightMatch;
        });
    }

    $totalCourses = count($availableCourses);
    $totalPages = max(1, (int) ceil($totalCourses / $limit));
    if ($page > $totalPages) {
        $page = $totalPages;
    }
    $offset = ($page - 1) * $limit;
    $availableCourses = array_slice($availableCourses, $offset, $limit);

} catch (Exception $e) {
    $error_message = "Database error. Please try again.";
    $totalPages = 1;
}

require_once __DIR__ . '/../includes/header.php';
?>

<style>
    /* Premium Courses Page Styles */
    .courses-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 1.5rem;
    }

    /* Page Header */
    .page-header {
        background: linear-gradient(135deg, #3B82F6 0%, #1D4ED8 50%, #1E40AF 100%);
        border-radius: 1.5rem;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(59, 130, 246, 0.3);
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

    .page-header h1 {
        font-size: 2rem;
        font-weight: 700;
        position: relative;
        z-index: 1;
    }

    .header-stats {
        display: flex;
        gap: 1.5rem;
        margin-top: 1.5rem;
        flex-wrap: wrap;
    }

    .header-stat {
        background: rgba(255, 255, 255, 0.2);
        padding: 1rem 1.5rem;
        border-radius: 1rem;
        backdrop-filter: blur(10px);
        text-align: center;
        min-width: 100px;
    }

    .header-stat-value {
        font-size: 1.75rem;
        font-weight: 700;
    }

    .header-stat-label {
        font-size: 0.875rem;
        opacity: 0.9;
    }

    /* Search & Filters */
    .filters-bar {
        background: white;
        border-radius: 1rem;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .search-input {
        width: 100%;
        padding: 0.875rem 1rem 0.875rem 3rem;
        border: 2px solid #D1D5DB;
        border-radius: 0.75rem;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #F9FAFB;
    }

    .search-input:focus {
        outline: none;
        border-color: #3B82F6;
        background: white;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
    }

    .filter-btn {
        padding: 0.75rem 1.25rem;
        border: 2px solid #D1D5DB;
        border-radius: 0.75rem;
        background: white;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .filter-btn:hover {
        border-color: #3B82F6;
        background: #EFF6FF;
        color: #1D4ED8;
    }

    .filter-btn.active {
        border-color: #3B82F6;
        background: #3B82F6;
        color: white;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    /* Course Cards */
    .course-card {
        background: white;
        border-radius: 1.25rem;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.4s ease;
        position: relative;
    }

    .course-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .course-card-header {
        height: 120px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .course-card-header.enrolled {
        background: linear-gradient(135deg, #3B82F6, #1D4ED8);
    }

    .course-card-header.available {
        background: linear-gradient(135deg, #10B981, #059669);
    }

    .course-card-header.completed {
        background: linear-gradient(135deg, #8B5CF6, #7C3AED);
    }

    .course-header-icon {
        font-size: 3rem;
        color: rgba(255, 255, 255, 0.3);
        transition: transform 0.3s ease;
        z-index: 1;
    }

    .course-card-header.completed .course-header-icon {
        font-size: 3rem;
        color: rgba(255, 255, 255, 0.22);
    }

    .course-card:hover .course-header-icon {
        transform: scale(1.05);
    }

    .course-card-header.completed .course-header-icon {
        position: absolute;
        left: 50%;
        top: 54%;
        transform: translate(-50%, -50%);
        transform-origin: center;
    }

    .course-card:hover .course-card-header.completed .course-header-icon {
        transform: translate(-50%, -50%) scale(1.04);
    }

    .completion-mark {
        position: absolute;
        top: 0.72rem;
        right: 0.72rem;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.4rem 0.74rem;
        border-radius: 9999px;
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.02em;
        color: #ecfdf5;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.96), rgba(5, 150, 105, 0.96));
        border: 1px solid rgba(236, 253, 245, 0.65);
        box-shadow: 0 8px 20px rgba(5, 150, 105, 0.35);
        z-index: 2;
        user-select: none;
    }

    .completion-mark i {
        font-size: 0.72rem;
        color: #ffffff;
        opacity: 1;
        transform: none !important;
    }

    .course-card-body {
        padding: 1.5rem;
    }

    .course-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1F2937;
        margin-bottom: 0.5rem;
        line-height: 1.4;
    }

    .course-instructor {
        font-size: 0.875rem;
        color: #6B7280;
        margin-bottom: 0.75rem;
    }

    .course-description {
        font-size: 0.875rem;
        color: #6B7280;
        line-height: 1.5;
        margin-bottom: 1rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .course-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1rem;
    }

    .course-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.375rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .badge-in-progress {
        background: #FEF3C7;
        color: #92400E;
    }

    .badge-completed {
        background: #D1FAE5;
        color: #065F46;
    }

    .badge-category {
        background: #E0E7FF;
        color: #3730A3;
    }

    /* Progress Bar */
    .progress-container {
        margin-bottom: 1rem;
    }

    .progress-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
    }

    .progress-bar {
        height: 8px;
        background: #E5E7EB;
        border-radius: 9999px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        border-radius: 9999px;
        transition: width 1s ease-out;
    }

    .progress-fill.blue {
        background: linear-gradient(90deg, #3B82F6, #1D4ED8);
    }

    .progress-fill.green {
        background: linear-gradient(90deg, #10B981, #059669);
    }

    .progress-fill.purple {
        background: linear-gradient(90deg, #8B5CF6, #7C3AED);
    }

    /* Action Buttons */
    .btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 0.75rem 1rem;
        border-radius: 0.75rem;
        font-weight: 600;
        font-size: 0.875rem;
        transition: all 0.3s ease;
        text-decoration: none;
        cursor: pointer;
        border: none;
    }

    .btn-blue {
        background: linear-gradient(135deg, #3B82F6, #1D4ED8);
        color: white;
    }

    .btn-blue:hover {
        transform: scale(1.02);
        box-shadow: 0 8px 20px rgba(59, 130, 246, 0.4);
    }

    .btn-green {
        background: linear-gradient(135deg, #10B981, #059669);
        color: white;
    }

    .btn-green:hover {
        transform: scale(1.02);
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.4);
    }

    .btn-outline-red {
        background: transparent;
        border: 2px solid #EF4444;
        color: #EF4444;
    }

    .btn-outline-red:hover {
        background: #EF4444;
        color: white;
    }

    /* Section Header */
    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1F2937;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    /* Pagination */
    .pagination {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        margin-top: 2rem;
    }

    .page-btn {
        padding: 0.75rem 1rem;
        border-radius: 0.75rem;
        font-weight: 500;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .page-btn.active {
        background: #3B82F6;
        color: white;
    }

    .page-btn:not(.active) {
        background: white;
        color: #374151;
        border: 2px solid #E5E7EB;
    }

    .page-btn:not(.active):hover {
        border-color: #3B82F6;
        color: #3B82F6;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 1.25rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .empty-state i {
        font-size: 4rem;
        color: #D1D5DB;
        margin-bottom: 1.5rem;
    }

    /* Alert Messages */
    .alert {
        padding: 1rem 1.5rem;
        border-radius: 1rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        animation: slideIn 0.3s ease;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .alert-success {
        background: linear-gradient(135deg, #D1FAE5, #A7F3D0);
        color: #065F46;
        border: 1px solid #10B981;
    }

    .alert-error {
        background: linear-gradient(135deg, #FEE2E2, #FECACA);
        color: #991B1B;
        border: 1px solid #EF4444;
    }

    .alert-warning {
        background: linear-gradient(135deg, #FEF3C7, #FDE68A);
        color: #92400E;
        border: 1px solid #F59E0B;
    }

    .alert-info {
        background: linear-gradient(135deg, #DBEAFE, #BFDBFE);
        color: #1D4ED8;
        border: 1px solid #60A5FA;
    }

    .course-card.target-card {
        position: relative;
        border: 2px solid rgba(16, 185, 129, 0.45);
        box-shadow: 0 18px 40px rgba(16, 185, 129, 0.18);
    }

    .course-card.target-card::after {
        content: 'Resume here';
        position: absolute;
        top: 1rem;
        right: 1rem;
        padding: 0.28rem 0.72rem;
        border-radius: 999px;
        background: linear-gradient(135deg, #059669, #0F766E);
        color: white;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        box-shadow: 0 10px 24px rgba(15, 118, 110, 0.18);
    }

    @media (max-width: 768px) {
        .page-header h1 {
            font-size: 1.5rem;
        }

        .header-stats {
            gap: 0.75rem;
        }

        .header-stat {
            min-width: 80px;
            padding: 0.75rem 1rem;
        }

        .completion-mark {
            top: 0.58rem;
            right: 0.58rem;
            padding: 0.3rem 0.62rem;
            font-size: 0.68rem;
        }

        .course-card-header.completed .course-header-icon {
            top: 55%;
            font-size: 2.45rem;
        }
    }

    /* ========== DARK MODE FIXES ========== */
    [data-theme="dark"] .filters-bar {
        background: #1e293b;
        border: 1px solid #334155;
    }

    [data-theme="dark"] .search-input {
        background: #0f172a;
        border-color: #475569;
        color: #e2e8f0;
    }

    [data-theme="dark"] .search-input::placeholder {
        color: #64748b;
    }

    [data-theme="dark"] .filter-btn {
        background: #1e293b;
        border-color: #475569;
        color: #e2e8f0;
    }

    [data-theme="dark"] .filter-btn:hover {
        background: #334155;
        border-color: #3B82F6;
        color: #60a5fa;
    }

    [data-theme="dark"] .filter-btn.active {
        background: #3B82F6;
        border-color: #3B82F6;
        color: white;
    }

    [data-theme="dark"] .course-card {
        background: #1e293b;
        border: 1px solid #334155;
    }

    [data-theme="dark"] .course-card-body {
        background: #1e293b;
    }

    [data-theme="dark"] .course-card.target-card {
        border-color: rgba(52, 211, 153, 0.65);
        box-shadow: 0 20px 40px rgba(16, 185, 129, 0.16);
    }

    [data-theme="dark"] .course-title {
        color: #f1f5f9;
    }

    [data-theme="dark"] .course-instructor,
    [data-theme="dark"] .course-description {
        color: #94a3b8;
    }

    [data-theme="dark"] .course-badge {
        background: #334155;
        color: #e2e8f0;
    }

    [data-theme="dark"] .badge-in-progress {
        background: rgba(245, 158, 11, 0.2);
        color: #fbbf24;
    }

    [data-theme="dark"] .badge-completed {
        background: rgba(16, 185, 129, 0.2);
        color: #34d399;
    }

    [data-theme="dark"] .badge-category {
        background: rgba(99, 102, 241, 0.2);
        color: #a5b4fc;
    }

    [data-theme="dark"] .alert-success {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.18), rgba(5, 150, 105, 0.2));
        color: #a7f3d0;
        border-color: rgba(16, 185, 129, 0.45);
    }

    [data-theme="dark"] .alert-error {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.18), rgba(185, 28, 28, 0.22));
        color: #fecaca;
        border-color: rgba(239, 68, 68, 0.45);
    }

    [data-theme="dark"] .alert-warning {
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.18), rgba(180, 83, 9, 0.22));
        color: #fde68a;
        border-color: rgba(245, 158, 11, 0.42);
    }

    [data-theme="dark"] .alert-info {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.16), rgba(29, 78, 216, 0.24));
        color: #bfdbfe;
        border-color: rgba(96, 165, 250, 0.42);
    }

    [data-theme="dark"] .progress-bar {
        background: #334155;
    }

    [data-theme="dark"] .progress-header {
        color: #94a3b8;
    }

    [data-theme="dark"] .progress-header .font-semibold {
        color: #60a5fa;
    }

    [data-theme="dark"] .section-title {
        color: #f1f5f9;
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

    [data-theme="dark"] .empty-state i {
        color: #475569;
    }

    [data-theme="dark"] .page-btn:not(.active) {
        background: #1e293b;
        border-color: #475569;
        color: #e2e8f0;
    }

    [data-theme="dark"] .page-btn:not(.active):hover {
        background: #334155;
        border-color: #3B82F6;
        color: #60a5fa;
    }

    [data-theme="dark"] .text-gray-500,
    [data-theme="dark"] .text-gray-600 {
        color: #94a3b8 !important;
    }

    [data-theme="dark"] .text-xs.text-gray-500 {
        color: #64748b !important;
    }
</style>

<div class="courses-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1><i class="fas fa-book-reader mr-3"></i>My Courses</h1>
                <p class="text-lg opacity-90 mt-2">Manage your learning journey</p>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-graduation-cap text-6xl opacity-30"></i>
            </div>
        </div>
        <div class="header-stats">
            <div class="header-stat">
                <div class="header-stat-value"><?php echo $enrolledStats['total']; ?></div>
                <div class="header-stat-label">Enrolled</div>
            </div>
            <div class="header-stat">
                <div class="header-stat-value"><?php echo $enrolledStats['completed']; ?></div>
                <div class="header-stat-label">Completed</div>
            </div>
            <div class="header-stat">
                <div class="header-stat-value"><?php echo $enrolledStats['in_progress']; ?></div>
                <div class="header-stat-label">In Progress</div>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    <?php if ($success_message): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle text-xl"></i>
            <span><?php echo htmlspecialchars($success_message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
        </div>
    <?php endif; ?>

    <?php if ($error_message): ?>
        <div class="alert alert-<?php echo htmlspecialchars(in_array($notice_variant, ['error', 'warning', 'info'], true) ? $notice_variant : 'error'); ?>" id="course-access-alert">
            <i class="fas fa-exclamation-circle text-xl"></i>
            <span><?php echo htmlspecialchars($error_message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
        </div>
    <?php endif; ?>

    <!-- Enrolled Courses Section -->
    <?php if (!empty($enrolledCourses)): ?>
        <div class="mb-12">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="fas fa-bookmark text-blue-500"></i>
                    My Enrolled Courses
                </h2>
                <span class="text-gray-500"><?php echo count($enrolledCourses); ?> courses</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <?php foreach ($enrolledCourses as $course):
                    $progress = (int) ($course['progress'] ?? 0);
                    $isCompleted = $course['enrollment_status'] === 'completed';
                    $courseUrl = resolveStudentCourseUrl((int) $course['id'], $course['directory_name'] ?? '');
                    $isTargetCourse = $highlightCourseId > 0 && (int) ($course['id'] ?? 0) === $highlightCourseId;
                    ?>
                    <div class="course-card <?php echo $isTargetCourse ? 'target-card' : ''; ?>"<?php echo $isTargetCourse ? ' data-target-course="1"' : ''; ?>>
                        <div class="course-card-header <?php echo $isCompleted ? 'completed' : 'enrolled'; ?>">
                            <i class="course-header-icon fas <?php echo $isCompleted ? 'fa-trophy' : 'fa-book-open'; ?>"></i>
                            <?php if ($isCompleted): ?>
                                <div class="completion-mark">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Completed</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="course-card-body">
                            <h3 class="course-title"><?php echo htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h3>
                            <p class="course-instructor">
                                <i class="fas fa-user-tie mr-1"></i>
                                <?php echo $course['instructor_first'] ? htmlspecialchars($course['instructor_first'] . ' ' . $course['instructor_last'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : 'Not assigned'; ?>
                            </p>
                            <p class="course-description">
                                <?php echo htmlspecialchars($course['description'] ?? 'No description available.', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                            </p>

                            <div class="course-meta">
                                <span
                                    class="course-badge <?php echo $isCompleted ? 'badge-completed' : 'badge-in-progress'; ?>">
                                    <?php echo $isCompleted ? 'Completed' : 'In Progress'; ?>
                                </span>
                                <span class="text-xs text-gray-500">
                                    <?php echo date('M j, Y', strtotime($course['enrollment_date'])); ?>
                                </span>
                            </div>

                            <?php if (!$isCompleted): ?>
                                <div class="progress-container">
                                    <div class="progress-header">
                                        <span class="text-gray-600">Progress</span>
                                        <span class="font-semibold text-blue-600"><?php echo $progress; ?>%</span>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill blue" style="width: <?php echo $progress; ?>%"></div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="flex gap-2">
                                <a href="<?php echo htmlspecialchars($courseUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                                    class="btn-primary btn-blue flex-1">
                                    <i class="fas <?php echo $isCompleted ? 'fa-redo' : 'fa-play'; ?> mr-2"></i>
                                    <?php echo $isCompleted ? 'Review' : 'Continue'; ?>
                                </a>
                                <?php if (!$isCompleted): ?>
                                    <form method="POST" class="inline" onsubmit="return confirm('Unenroll from this course?')">
                                        <input type="hidden" name="action" value="unenroll">
                                        <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                                        <input type="hidden" name="csrf_token"
                                            value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
                                        <button type="submit" class="btn-primary btn-outline-red"
                                            style="width: auto; padding: 0.75rem;">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Available Courses Section -->
    <div>
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-compass text-green-500"></i>
                Browse Courses
            </h2>
            <span class="text-gray-500"><?php echo $totalCourses; ?> available</span>
        </div>

        <!-- Search & Filters -->
        <div class="filters-bar">
            <form method="GET" class="flex flex-col md:flex-row gap-4">
                <div class="relative flex-1">
                    <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="search" placeholder="Search courses..."
                        value="<?php echo htmlspecialchars($search, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" class="search-input">
                </div>
                <div class="flex gap-2 flex-wrap">
                    <a href="?" class="filter-btn <?php echo $categoryId <= 0 ? 'active' : ''; ?>">All</a>
                    <?php foreach ($categories as $cat): ?>
                        <a href="?category_id=<?php echo (int) $cat['id']; ?>"
                            class="filter-btn <?php echo $categoryId === (int) $cat['id'] ? 'active' : ''; ?>"
                            style="<?php echo $categoryId === (int) $cat['id'] ? 'background-color: ' . htmlspecialchars($cat['color'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '; color: white;' : ''; ?>">
                            <i class="fas <?php echo htmlspecialchars($cat['icon'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> mr-1"></i>
                            <?php echo htmlspecialchars($cat['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </form>
        </div>

        <?php if (empty($availableCourses)): ?>
            <div class="empty-state">
                <i class="fas fa-search"></i>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">No Courses Found</h3>
                <p class="text-gray-500 mb-4">Try adjusting your search or filters</p>
                <a href="?" class="btn-primary btn-blue" style="width: auto; display: inline-flex;">
                    <i class="fas fa-refresh mr-2"></i>Clear Filters
                </a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <?php foreach ($availableCourses as $course): ?>
                    <?php $isTargetCourse = $highlightCourseId > 0 && (int) ($course['id'] ?? 0) === $highlightCourseId; ?>
                    <div class="course-card <?php echo $isTargetCourse ? 'target-card' : ''; ?>"<?php echo $isTargetCourse ? ' data-target-course="1"' : ''; ?>>
                        <div class="course-card-header available">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="course-card-body">
                            <h3 class="course-title"><?php echo htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h3>
                            <p class="course-instructor">
                                <i class="fas fa-user-tie mr-1"></i>
                                <?php echo $course['instructor_first'] ? htmlspecialchars($course['instructor_first'] . ' ' . $course['instructor_last'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : 'Not assigned'; ?>
                            </p>
                            <p class="course-description">
                                <?php echo htmlspecialchars($course['description'] ?? 'No description available.', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                            </p>

                            <div class="course-meta">
                                <?php if ($course['category']): ?>
                                    <span class="course-badge badge-category">
                                        <i class="fas fa-tag mr-1"></i><?php echo htmlspecialchars($course['category'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                    </span>
                                <?php endif; ?>
                                <span class="text-xs text-gray-500">
                                    <i class="fas fa-users mr-1"></i><?php echo number_format($course['enrollment_count']); ?>
                                    enrolled
                                </span>
                            </div>

                            <form method="POST">
                                <input type="hidden" name="action" value="enroll">
                                <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                                <input type="hidden" name="return_to_course" value="<?php echo $isTargetCourse && $autoFocusTargetCourse ? '1' : '0'; ?>">
                                <input type="hidden" name="csrf_token"
                                    value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
                                <button type="submit" class="btn-primary btn-green">
                                    <i class="fas fa-plus mr-2"></i>Enroll Now
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?><?php echo $categoryId > 0 ? '&category_id=' . $categoryId : ''; ?>"
                            class="page-btn">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    <?php endif; ?>

                    <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                        <a href="?page=<?php echo $i; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?><?php echo $categoryId > 0 ? '&category_id=' . $categoryId : ''; ?>"
                            class="page-btn <?php echo $i === $page ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?php echo $page + 1; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?><?php echo $categoryId > 0 ? '&category_id=' . $categoryId : ''; ?>"
                            class="page-btn">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
</div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const targetCard = document.querySelector('[data-target-course="1"]');
        if (!targetCard) {
            return;
        }

        targetCard.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    });
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
