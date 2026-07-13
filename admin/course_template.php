<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// Standard Course Template - EM Edu Platform
// This template ensures all courses have identical structure, functions, and appearance

// Protect this course content (admin path → includes/ is one level up)
require_once __DIR__ . '/../includes/course_auth.php';
require_once __DIR__ . '/../includes/html_sanitizer.php';

// Set the content type to HTML
header('Content-Type: text/html; charset=utf-8');

// Add security headers
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: no-referrer');

$defaultCourseHtml = '<h2>Welcome to the Course!</h2><p class="text-lg text-gray-700 mb-4">This course is ready for content. You can edit this content from the admin panel.</p>';
$rawCourseHtml = $course['html_content'] ?? '';
$renderCourseHtml = trim((string) $rawCourseHtml) !== ''
    ? sanitizeCourseHtmlContent((string) $rawCourseHtml)
    : $defaultCourseHtml;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($course['title'] ?? 'Course', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> - <?php echo htmlspecialchars(function_exists('getAppBrandName') ? getAppBrandName() : 'EM Edu Platform', ENT_QUOTES); ?></title>
    <?php if (function_exists('renderFaviconTags')) { renderFaviconTags(); } ?>

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="<?php echo htmlspecialchars(function_exists('asset_relative_url') ? asset_relative_url('assets/vendor/fontawesome/css/all.min.css', '../') : '../assets/vendor/fontawesome/css/all.min.css', ENT_QUOTES); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(function_exists('asset_relative_url') ? asset_relative_url('assets/css/site-fonts.css', '../') : '../assets/css/site-fonts.css', ENT_QUOTES); ?>">
    <script src="<?php echo htmlspecialchars(function_exists('asset_relative_url') ? asset_relative_url('assets/vendor/tailwind/tailwind-browser-3.4.17.min.js', '../') : '../assets/vendor/tailwind/tailwind-browser-3.4.17.min.js', ENT_QUOTES); ?>"></script>
    <script src="<?php echo htmlspecialchars(function_exists('asset_relative_url') ? asset_relative_url('assets/script.js', '../') : '../assets/script.js', ENT_QUOTES); ?>"></script>
    <style>
        /* CSS Custom Properties for theming */
        :root {
            --primary: #0d9488;
            --secondary: #0f766e;
            --success: #16a34a;
            --warning: #d97706;
            --info: #0891b2;
            --light: #f8fafc;
            --dark: #1e293b;
            --accent: #6366f1;
            --course-id: <?php echo (int)(CURRENT_COURSE_ID ?? 0); ?>;
        }

        /* Base styles */
        html {
            scroll-behavior: smooth;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--light);
            color: var(--dark);
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }

        /* Course header */
        .course-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 3rem 2rem;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .course-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .course-header p {
            font-size: 1.25rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Progress bar */
        .progress-container {
            position: sticky;
            top: 0;
            z-index: 100;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            padding: 0.5rem 2rem;
        }

        .progress-bar {
            width: 100%;
            height: 6px;
            background: #e5e7eb;
            border-radius: 3px;
            overflow: hidden;
            margin-bottom: 0.5rem;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            width: 0%;
            transition: width 0.3s ease;
        }

        /* Course content */
        .course-content {
            max-width: 800px;
            margin: 0 auto;
            padding: 3rem 2rem;
        }

        /* Complete button */
        .complete-btn {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            width: 180px;
            height: 50px;
            font-size: 1rem;
            font-weight: 700;
            border-radius: 25px;
            cursor: pointer;
            z-index: 1002;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4), 0 4px 10px rgba(0,0,0,0.2);
            border: 2px solid rgba(255,255,255,0.2);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            overflow: hidden;
        }

        .complete-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .complete-btn:hover::before {
            left: 100%;
        }

        .complete-btn:hover {
            background: linear-gradient(135deg, #059669, #047857);
            transform: translateX(-50%) translateY(-3px) scale(1.05);
            box-shadow: 0 12px 35px rgba(16, 185, 129, 0.6), 0 6px 15px rgba(0,0,0,0.3);
        }

        .complete-btn:active {
            transform: translateX(-50%) translateY(-1px) scale(1.02);
            transition: all 0.1s ease;
        }

        .complete-btn:disabled {
            background: linear-gradient(135deg, #6b7280, #4b5563);
            transform: translateX(-50%);
            cursor: not-allowed;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            opacity: 0.7;
        }

        /* Navigation */
        .nav-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: var(--accent);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.25);
            transition: all 0.3s ease;
            text-decoration: none;
            z-index: 1001;
        }

        .nav-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 18px rgba(0,0,0,0.35);
        }

        /* Author box */
        .author-box {
            position: fixed;
            bottom: 20px;
            left: 20px;
            background: rgba(255, 255, 255, 0.95);
            color: var(--dark);
            padding: 0.75rem 1.25rem;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.9rem;
            z-index: 1001;
            transition: all 0.3s ease;
        }

        .author-box:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.25);
        }

        .author-box span {
            font-weight: 600;
        }

        .author-close-btn {
            background: none;
            border: none;
            font-size: 1.2rem;
            color: #64748b;
            cursor: pointer;
            padding: 0;
            line-height: 1;
        }
    </style>
</head>
<body>
    <!-- Progress Bar -->
    <div class="progress-container">
        <div class="progress-bar">
            <div class="progress-fill" id="progressFill"></div>
        </div>
    </div>

    <!-- Course Header -->
    <header class="course-header">
        <h1><?php echo htmlspecialchars($course['title'] ?? 'Course Title', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h1>
        <p><?php echo htmlspecialchars($course['description'] ?? 'Course description', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
    </header>

    <!-- Course Content -->
    <main class="course-content">
        <div class="prose max-w-none">
            <!-- Course content goes here -->
            <?php echo $renderCourseHtml; ?>
        </div>
    </main>

    <!-- Author Box -->
    <div id="author-box" class="author-box">
        <span>Made by AAliMD 🇸🇦 – <?php echo htmlspecialchars(function_exists('getAppBrandName') ? getAppBrandName() : 'EM Edu Platform', ENT_QUOTES); ?></span>
        <button type="button" class="author-close-btn" onclick="closeAuthorBox()" aria-label="Hide credits">&times;</button>
    </div>

    <!-- Navigation -->
    <a href="../../student/courses.php" class="nav-btn" title="Back to Courses">
        <i class="fas fa-arrow-left"></i>
    </a>

    <!-- Complete Button -->
    <button class="complete-btn" onclick="handleCourseCompletion()">
        <i class="fas fa-check"></i> Mark as Complete
    </button>

    <script>
        // Standard course completion function (same as manually created courses)
        function handleCourseCompletion() {
            // Get course ID from global variable
            let courseId = <?php echo (int)(CURRENT_COURSE_ID ?? 0); ?>;
            const csrfToken = '<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES); ?>';

            // Validate course ID
            if (!courseId) {
                alert('Course ID not found. Please refresh the page and try again.');
                return;
            }

            // Validate CSRF token
            if (!csrfToken) {
                alert('Security token not found. Please refresh the page and try again.');
                return;
            }

            // Create FormData object to send the completion data
            const formData = new FormData();
            formData.append('course_id', courseId);
            formData.append('csrf_token', csrfToken);

            // Show loading state
            const completionButtons = document.querySelectorAll('.complete-btn');
            completionButtons.forEach(button => {
                button.disabled = true;
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Completing...';
            });

            // Send the data using fetch API
            fetch('../student/mark_complete.php', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => {
                if (response.ok) {
                    return response.json();
                }
                throw new Error('Network response was not ok.');
            })
            .then(data => {
                if (data.success) {
                    // Show success message
                    showSuccessMessage('Course completed successfully!');
                    // Hide the completion button
                    completionButtons.forEach(button => button.style.display = 'none');
                } else {
                    throw new Error(data.message || 'Failed to complete course');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error: ' + error.message);
                // Re-enable buttons
                completionButtons.forEach(button => {
                    button.disabled = false;
                    button.innerHTML = '<i class="fas fa-check"></i> Mark as Complete';
                });
            });
        }

        // Function to show success message
        function showSuccessMessage(message) {
            // Create success message element
            const successDiv = document.createElement('div');
            successDiv.className = 'success-message';
            successDiv.innerHTML = `
                <div style="
                    position: fixed;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                    background: linear-gradient(135deg, #10b981, #059669);
                    color: white;
                    padding: 2rem 3rem;
                    border-radius: 16px;
                    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
                    z-index: 1003;
                    text-align: center;
                    max-width: 400px;
                    width: 90%;
                ">
                    <div style="font-size: 4rem; margin-bottom: 1rem;">✓</div>
                    <h2 style="margin-bottom: 1rem; font-size: 1.5rem;">Course Completed!</h2>
                    <p style="margin-bottom: 1.5rem;" id="successMessage">${message}</p>
                    <a href="../../student/courses.php" style="
                        display: inline-block;
                        background: linear-gradient(135deg, #ffffff, #f8fafc);
                        color: #059669;
                        padding: 0.875rem 2.5rem;
                        border-radius: 12px;
                        text-decoration: none;
                        font-weight: 700;
                        font-size: 0.95rem;
                        border: 2px solid #10b981;
                        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.2);
                        text-transform: uppercase;
                        letter-spacing: 0.5px;
                    ">Back to Courses</a>
                </div>
                <div style="
                    position: fixed;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background: rgba(0,0,0,0.5);
                    z-index: 1002;
                " onclick="this.parentNode.remove()"></div>
            `;
            document.body.appendChild(successDiv);
        }

        // Progress tracking
        let progress = 0;
        const progressFill = document.getElementById('progressFill');

        function updateProgress() {
            const scrollTop = window.pageYOffset;
            const docHeight = document.body.scrollHeight - window.innerHeight;
            const scrollPercent = Math.max(0, Math.min(100, (docHeight > 0 ? (scrollTop / docHeight) * 100 : 100)));

            progress = scrollPercent;
            progressFill.style.width = progress + '%';

            // Store progress in localStorage
            localStorage.setItem('course_progress_' + <?php echo (int)(CURRENT_COURSE_ID ?? 0); ?>, progress);
        }

        // Load saved progress
        const savedProgress = localStorage.getItem('course_progress_' + <?php echo (int)(CURRENT_COURSE_ID ?? 0); ?>);
        if (savedProgress) {
            progress = parseFloat(savedProgress);
            progressFill.style.width = progress + '%';
        }

        // Close author box
        function closeAuthorBox() {
            const box = document.getElementById('author-box');
            if (box) {
                box.style.display = 'none';
            }
        }

        // Initialize
        setTimeout(updateProgress, 100);
        window.addEventListener('scroll', updateProgress);
        window.addEventListener('resize', updateProgress);
    </script>
</body>
</html>
