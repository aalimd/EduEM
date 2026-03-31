<?php
/**
 * Dynamic Course Viewer
 * Secure replacement for static PHP file generation
 * Renders course content from database without executing PHP
 */

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/html_sanitizer.php';
require_once __DIR__ . '/../includes/course_publication.php';
require_once __DIR__ . '/../includes/course_url_resolver.php';

// Require full activation to view courses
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

// Get course ID from URL
$courseId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if (!$courseId) {
    header('Location: courses.php');
    exit;
}

// Fetch course data
try {
    $stmt = $db->prepare("
        SELECT c.*, cat.name as category_name, cat.icon as category_icon
        FROM courses c
        LEFT JOIN categories cat ON c.category_id = cat.id
        WHERE c.id = ? AND c.is_active = 1
    ");
    $stmt->execute([$courseId]);
    $course = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$course) {
        $_SESSION['error_message'] = 'Course not found or not available.';
        header('Location: courses.php');
        exit;
    }

    if (!isCourseStudentLaunchable((string) ($course['directory_name'] ?? ''), (string) ($course['html_content'] ?? ''))) {
        $_SESSION['error_message'] = 'Course content is not available right now.';
        header('Location: courses.php');
        exit;
    }

    $hasSubscriptionAccess = function_exists('hasAccessToCourse')
        ? hasAccessToCourse((int) $user['id'], (int) $courseId)
        : false;
    if (!$hasSubscriptionAccess) {
        $_SESSION['error_message'] = 'An active subscription is required to access this course.';
        header('Location: subscription.php?error=subscription_required&course=' . urlencode((string) ($course['title'] ?? '')));
        exit;
    }

    // Check enrollment
    $stmt = $db->prepare("SELECT id, completion_status FROM enrollments WHERE student_id = ? AND course_id = ?");
    $stmt->execute([$user['id'], $courseId]);
    $enrollment = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$enrollment) {
        $_SESSION['error_message'] = 'You are not enrolled in this course.';
        header('Location: courses.php');
        exit;
    }

    // Update last accessed
    $stmt = $db->prepare("UPDATE enrollments SET last_accessed = NOW() WHERE id = ?");
    $stmt->execute([$enrollment['id']]);

    if (empty($course['html_content']) && !empty($course['directory_name'])) {
        $resolvedCourseUrl = resolveStudentCourseUrl((int) $courseId, (string) $course['directory_name'], (string) ($course['html_content'] ?? ''));
        if (strpos($resolvedCourseUrl, '../courses/') === 0) {
            header('Location: ' . $resolvedCourseUrl);
            exit;
        }
    }

} catch (Exception $e) {
    error_log("Error loading course: " . $e->getMessage());
    $_SESSION['error_message'] = 'Error loading course. Please try again.';
    header('Location: courses.php');
    exit;
}

// Get course content - prefer database content, fallback to file
$htmlContent = '';
if (!empty($course['html_content'])) {
    // Content stored in database (new secure method)
    $htmlContent = $course['html_content'];
}

if ($htmlContent === '') {
    $_SESSION['error_message'] = 'Course content is not available right now.';
    header('Location: courses.php');
    exit;
}

// Sanitize content to prevent XSS.
$htmlContent = sanitizeCourseHtmlContent($htmlContent);

$pageTitle = htmlspecialchars($course['title']);
?>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <meta name="csrf-token" content="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
            <meta name="course-id" content="<?php echo $courseId; ?>">
            <title>
                <?php echo $pageTitle; ?>
            </title>
            <!-- Font Awesome for icons -->
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
            <!-- Google Fonts: Inter -->
            <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
                rel="stylesheet">
            <!-- Tailwind CSS -->
            <script src="https://cdn.tailwindcss.com"></script>
            <script>
                (function () {
                    const root = document.documentElement;
                    let theme = localStorage.getItem('theme');
                    if (theme !== 'dark' && theme !== 'light') {
                        theme = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                    }
                    root.setAttribute('data-theme', theme);
                })();
            </script>
            <style>
                :root {
                    --course-id: <?php echo $courseId; ?>;
                    --page-bg: #f8fafc;
                    --page-text: #1e293b;
                    --surface-bg: #ffffff;
                    --surface-text: #1e293b;
                    --surface-border: #e2e8f0;
                    --surface-shadow: 0 10px 30px rgba(15, 23, 42, 0.1);
                    --progress-track: #e5e7eb;
                    --progress-fill: #3b82f6;
                    --home-btn: #3b82f6;
                    --complete-btn: #10b981;
                    --complete-btn-done: #6b7280;
                    --link-color: #2563eb;
                    --code-bg: #f1f5f9;
                }

                [data-theme="dark"] {
                    --page-bg: #0b1220;
                    --page-text: #e2e8f0;
                    --surface-bg: #111b2e;
                    --surface-text: #e2e8f0;
                    --surface-border: #334155;
                    --surface-shadow: 0 14px 32px rgba(2, 6, 23, 0.42);
                    --progress-track: #334155;
                    --progress-fill: #60a5fa;
                    --home-btn: #2563eb;
                    --complete-btn: #059669;
                    --complete-btn-done: #475569;
                    --link-color: #93c5fd;
                    --code-bg: #1e293b;
                }

                html {
                    scroll-behavior: smooth;
                }

                body {
                    font-family: 'Inter', sans-serif;
                    background-color: var(--page-bg);
                    color: var(--page-text);
                    -webkit-font-smoothing: antialiased;
                    margin: 0;
                    padding: 0;
                    transition: background-color 0.25s ease, color 0.25s ease;
                }

                /* Progress bar */
                .progress-bar {
                    height: 5px;
                    background: var(--progress-track);
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    z-index: 1000;
                }

                .progress-fill {
                    height: 100%;
                    background: var(--progress-fill);
                    width: 0%;
                    transition: width 0.4s ease-in-out;
                    border-radius: 0 2px 2px 0;
                }

                /* Home button */
                .home-btn {
                    position: fixed;
                    bottom: 20px;
                    right: 20px;
                    background-color: var(--home-btn);
                    color: white;
                    width: 50px;
                    height: 50px;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 1.5rem;
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
                    transition: all 0.3s ease;
                    z-index: 1002;
                    text-decoration: none;
                }

                .home-btn:hover {
                    transform: scale(1.1);
                    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
                }

                /* Completion button */
                .complete-btn {
                    position: fixed;
                    bottom: 20px;
                    left: 20px;
                    background-color: var(--complete-btn);
                    color: white;
                    padding: 12px 20px;
                    border-radius: 8px;
                    display: flex;
                    align-items: center;
                    font-size: 1rem;
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
                    transition: all 0.3s ease;
                    z-index: 1002;
                    cursor: pointer;
                    border: none;
                    font-family: inherit;
                }

                .complete-btn:hover {
                    transform: scale(1.05);
                    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
                }

                .complete-btn.completed {
                    background-color: var(--complete-btn-done);
                    cursor: default;
                }

                /* Responsive container */
                .content-wrapper {
                    max-width: 1200px;
                    margin: 0 auto;
                    padding: 2rem 1rem;
                    padding-top: 1rem;
                }

                /* User content styling */
                .user-content {
                    background: var(--surface-bg);
                    color: var(--surface-text);
                    border: 1px solid var(--surface-border);
                    border-radius: 16px;
                    box-shadow: var(--surface-shadow);
                    overflow: hidden;
                    padding: 2rem;
                }

                .user-content :where(h1, h2, h3, h4, h5, h6, p, li, td, th, label, blockquote, strong, em) {
                    color: inherit;
                }

                .user-content a {
                    color: var(--link-color);
                }

                .user-content hr {
                    border-color: var(--surface-border);
                }

                .user-content table {
                    width: 100%;
                    border-collapse: collapse;
                }

                .user-content th,
                .user-content td {
                    border: 1px solid var(--surface-border);
                    padding: 0.65rem;
                }

                .user-content code {
                    background: var(--code-bg);
                    color: var(--surface-text);
                    padding: 0.15rem 0.35rem;
                    border-radius: 0.35rem;
                }

                .user-content pre {
                    background: var(--code-bg);
                    color: var(--surface-text);
                    padding: 0.85rem;
                    border-radius: 0.65rem;
                    overflow: auto;
                }
            </style>
        </head>

        <body>
            <div class="progress-bar">
                <div class="progress-fill" id="progressFill"></div>
            </div>

            <div class="content-wrapper">
                <div class="user-content">
                    <?php echo $htmlContent; ?>
                </div>
            </div>

            <button
                class="complete-btn <?php echo $enrollment['completion_status'] === 'completed' ? 'completed' : ''; ?>"
                id="completeBtn" <?php echo $enrollment['completion_status'] === 'completed' ? 'disabled' : ''; ?>>
                <i class="fas fa-check mr-2"></i>
                <?php echo $enrollment['completion_status'] === 'completed' ? 'Completed' : 'Mark as Complete'; ?>
            </button>

            <a href="courses.php" class="home-btn" title="Back to Courses">
                <i class="fas fa-home"></i>
            </a>

            <script>
                const COURSE_ID = <?php echo $courseId; ?>;
                const isCompleted = <?php echo $enrollment['completion_status'] === 'completed' ? 'true' : 'false'; ?>;

                function applyTheme(themeValue) {
                    if (themeValue === 'dark' || themeValue === 'light') {
                        document.documentElement.setAttribute('data-theme', themeValue);
                    }
                }

                window.addEventListener('storage', function (event) {
                    if (event.key === 'theme') {
                        applyTheme(event.newValue);
                    }
                });

                // Progress tracking
                function updateProgress() {
                    const progressFill = document.getElementById('progressFill');
                    if (!progressFill) return;

                    // Check for slides
                    const slides = document.querySelectorAll('.slide');
                    const activeSlide = document.querySelector('.slide.active');

                    if (slides.length > 0 && activeSlide) {
                        let currentSlide = 1;
                        for (let i = 0; i < slides.length; i++) {
                            if (slides[i] === activeSlide) {
                                currentSlide = i + 1;
                                break;
                            }
                        }
                        const percentage = ((currentSlide - 1) / (slides.length - 1)) * 100;
                        progressFill.style.width = Math.max(0, Math.min(100, percentage)) + '%';
                    } else {
                        // Scroll-based progress
                        const scrollTop = window.pageYOffset;
                        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
                        const percentage = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
                        progressFill.style.width = Math.max(0, Math.min(100, percentage)) + '%';
                    }
                }

                // Initialize progress
                window.addEventListener('scroll', updateProgress);
                document.addEventListener('DOMContentLoaded', updateProgress);

                // Course completion
                document.getElementById('completeBtn')?.addEventListener('click', function () {
                    if (isCompleted || this.classList.contains('completed')) return;

                    const formData = new FormData();
                    formData.append('course_id', COURSE_ID);

                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
                    formData.append('csrf_token', csrfToken);

                    fetch('mark_complete.php', {
                        method: 'POST',
                        body: formData,
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert('Course marked as completed!');
                                this.classList.add('completed');
                                this.innerHTML = '<i class="fas fa-check mr-2"></i>Completed';
                                this.disabled = true;
                            } else {
                                alert('Error: ' + (data.message || 'Could not mark course as complete.'));
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Failed to mark course as completed. Please try again.');
                        });
                });

                // Initialize slides if present (for slide-based courses)
                document.addEventListener('DOMContentLoaded', function () {
                    const slides = document.querySelectorAll('.slide');
                    if (slides.length > 0 && !document.querySelector('.slide.active')) {
                        const firstSlide = document.getElementById('slide1');
                        if (firstSlide) {
                            firstSlide.classList.add('active');
                            firstSlide.style.display = 'flex';
                        }
                    }
                    updateProgress();
                });
            </script>
        </body>

        </html>
