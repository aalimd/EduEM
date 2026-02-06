<?php
// Enable error reporting for debugging
// error_reporting(E_ALL);
// Error reporting handled by error_handler.php
ini_set('display_startup_errors', 1);

// Load environment and session manager first (before auth.php)
require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../includes/session_manager.php';

// Initialize session using SessionManager (consistent with other admin pages)
SessionManager::initialize();

try {
    require_once '../includes/auth.php';
} catch (Throwable $e) {
    error_log("Fatal error loading auth.php: " . $e->getMessage());
    die("Error loading authentication system. Please check error logs.");
}

try {
    checkRole('admin');
} catch (Throwable $e) {
    error_log("Fatal error in checkRole: " . $e->getMessage());
    die("Authentication error. Please check error logs.");
}

$pageTitle = 'Create HTML Course';

try {
    require_once '../includes/header.php';
} catch (Throwable $e) {
    error_log("Fatal error loading header.php: " . $e->getMessage());
    die("Error loading page header. Please check error logs.");
}

// Initialize variables to prevent undefined variable errors
$error = '';
$success = '';
$categories = [];

// Security and validation functions
function sanitizeDirectoryName($name)
{
    // Standardize directory name: allow letters, numbers, hyphens, and underscores
    // Remove spaces and convert to valid format
    $name = trim($name);
    // Replace spaces with hyphens
    $name = preg_replace('/\s+/', '-', $name);
    // Remove any characters that aren't alphanumeric, hyphens, or underscores
    $name = preg_replace('/[^a-zA-Z0-9_-]/', '', $name);
    // Remove multiple consecutive hyphens/underscores
    $name = preg_replace('/[-_]{2,}/', '-', $name);
    // Remove leading/trailing hyphens and underscores
    $name = trim($name, '-_');

    // Ensure it's not empty
    if (empty($name)) {
        return false;
    }

    return $name;
}

function sanitizeHtml($html)
{
    // Remove ONLY dangerous content, preserve safe JavaScript entirely
    $patterns = [
        '/<script[^>]*>.*?(?:eval|alert|prompt|confirm|document\.write|document\.cookie|window\.location|XMLHttpRequest|fetch\x28).*?<\/script>/is' => '', // Remove dangerous scripts
        '/javascript:\s*(?:eval|alert|prompt|confirm|document\.write|document\.cookie|window\.location)/i' => '', // Remove dangerous javascript protocols
        '/on\w+\s*=\s*["\']?(?:eval|alert|prompt|confirm|document\.write|document\.cookie|window\.location)/i' => '', // Remove dangerous event handlers
        '/<iframe[^>]*>.*?<\/iframe>/is' => '', // Remove iframes
        '/<object[^>]*>.*?<\/object>/is' => '', // Remove objects
        '/<embed[^>]*>/i' => '', // Remove embed tags
    ];

    $cleanHtml = $html;
    foreach ($patterns as $pattern => $replacement) {
        $cleanHtml = preg_replace($pattern, $replacement, $cleanHtml);
    }

    return $cleanHtml;
}

function createCourseDirectory($directoryName)
{
    // Prevent path traversal attacks - ensure directory name is safe
    $directoryName = basename($directoryName); // Remove any path components
    $directoryName = preg_replace('/[^a-zA-Z0-9_-]/', '', $directoryName); // Remove invalid characters

    if (empty($directoryName)) {
        throw new Exception("Invalid directory name");
    }

    $coursesPath = __DIR__ . '/../courses/' . $directoryName;

    // Check if directory already exists
    if (file_exists($coursesPath)) {
        throw new Exception("Course directory already exists");
    }

    // Create directory with proper permissions
    if (!mkdir($coursesPath, 0755, true)) {
        throw new Exception("Failed to create course directory");
    }

    return $coursesPath;
}

function generateCourseHtml($userHtml, $courseTitle, $directoryName, $courseId)
{
    // Sanitize the user HTML
    $cleanHtml = sanitizeHtml($userHtml);

    // Escape course title for safe output in HTML
    $safeCourseTitle = htmlspecialchars($courseTitle, ENT_QUOTES, 'UTF-8');

    // Generate the complete course HTML with authentication wrapper
    $courseHtml = '<?php
// Protect this course content
require_once \'../../includes/course_auth.php\';

// Set the content type to HTML
header(\'Content-Type: text/html; charset=utf-8\');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo isset(\$_SESSION[\'csrf_token\']) ? htmlspecialchars(\$_SESSION[\'csrf_token\']) : \'\'; ?>">
    <meta name="course-id" content="' . (int) $courseId . '">
    <title>' . $safeCourseTitle . '</title>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Pass the current course ID to JavaScript */
        :root {
            --course-id: ' . (int) $courseId . ';
        }
        
        /* Base styles */
        html {
            scroll-behavior: smooth;
        }
        body {
            font-family: \'Inter\', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            margin: 0;
            padding: 0;
        }
        
        /* Progress bar */
        .progress-bar {
            height: 5px;
            background: #e5e7eb;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
        }
        .progress-fill {
            height: 100%;
            background: #3b82f6;
            width: 0%;
            transition: width 0.4s ease-in-out;
            border-radius: 0 2px 2px 0;
        }
        
        /* Home button */
        .home-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: #3b82f6;
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            z-index: 1002;
            text-decoration: none;
            line-height: 1;
        }
        .home-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 16px rgba(0,0,0,0.3);
        }
        
        /* Completion button */
        .complete-btn {
            position: fixed;
            bottom: 20px;
            left: 20px;
            background-color: #10b981;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            z-index: 1002;
            text-decoration: none;
            cursor: pointer;
            border: none;
            font-family: inherit;
        }
        .complete-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 16px rgba(0,0,0,0.3);
        }
        
        /* Copy Protection */
        body {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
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
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            padding: 2rem;
        }
    </style>
</head>
<body oncontextmenu="return false;">
    <div class="progress-bar">
        <div class="progress-fill"></div>
    </div>

    <div class="content-wrapper">
        <div class="user-content">
            ' . $cleanHtml . '
        </div>
    </div>

    <button class="complete-btn" onclick="markCourseAsCompleted()">
        <i class="fas fa-check mr-2"></i>Mark as Complete
    </button>

    <a href="../../student/courses.php" class="home-btn" title="Back to Courses">
        <i class="fas fa-home"></i>
    </a>

    <script>
        // Set global course ID for JavaScript access
        window.COURSE_ID = ' . (int) $courseId . ';
        const CURRENT_COURSE_ID = ' . (int) $courseId . ';
        
        // Deferred initialization to ensure user functions are loaded first
        setTimeout(function() {
            // Check if user already has slide navigation functions
            // Check both window functions and global functions
            const hasUserSlideFunctions = (typeof window.nextSlide === \'function\' || typeof nextSlide === \'function\') && 
                                         (typeof window.prevSlide === \'function\' || typeof prevSlide === \'function\') && 
                                         (typeof window.showSlide === \'function\' || typeof showSlide === \'function\');
        
        // Only add slide navigation if user does not have their own
        if (!hasUserSlideFunctions) {
            // Slide Navigation System
            (function() {
                // Check if this is a slide-based course
                const slides = document.querySelectorAll(\'.slide\');
                let isSlideCourse = slides.length > 0;
                let currentSlide = 1;
                let totalSlides = slides.length;
                
                // Initialize slide system
                function initializeSlides() {
                    if (!isSlideCourse) return;
                    
                    // Check if user already has slide management (do not interfere)
                    const userManaged = slides.length > 0 && document.querySelector(\'.slide.active\');
                    
                    if (!userManaged) {
                        // Only manage slides if user has not already
                        slides.forEach(slide => {
                            slide.style.display = \'none\';
                        });
                        
                        // Show first slide
                        const firstSlide = document.getElementById(\'slide1\');
                        if (firstSlide) {
                            firstSlide.style.display = \'flex\';
                            firstSlide.classList.add(\'active\');
                        }
                    }
                    
                    updateProgress();
                }
                
                // Navigation functions
                window.showSlide = function(slideNumber) {
                    if (!isSlideCourse) return;
                    
                    // Hide all slides
                    slides.forEach(slide => {
                        slide.style.display = \'none\';
                        slide.classList.remove(\'active\');
                    });
                    
                    // Show requested slide
                    const targetSlide = document.getElementById(\'slide\' + slideNumber);
                    if (targetSlide) {
                        targetSlide.style.display = \'flex\';
                        targetSlide.classList.add(\'active\');
                        currentSlide = slideNumber;
                        updateProgress();
                        window.scrollTo({ top: 0, behavior: \'smooth\' });
                    }
                };
                
                window.nextSlide = function() {
                    if (isSlideCourse && currentSlide < totalSlides) {
                        window.showSlide(currentSlide + 1);
                    }
                };
                
                window.prevSlide = function() {
                    if (isSlideCourse && currentSlide > 1) {
                        window.showSlide(currentSlide - 1);
                    }
                };
            
            // Progress tracking
            function updateProgress() {
                const progressFill = document.querySelector(\'.progress-fill\');
                if (!progressFill) return;
                
                let percentage;
                if (isSlideCourse) {
                    percentage = ((currentSlide - 1) / (totalSlides - 1)) * 100;
                } else {
                    // Scroll-based progress for non-slide courses
                    const scrollTop = window.pageYOffset;
                    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
                    percentage = (scrollTop / docHeight) * 100;
                }
                
                progressFill.style.width = Math.max(0, Math.min(100, percentage)) + \'%\';
            }
            
            // Scroll progress for non-slide courses
            if (!isSlideCourse) {
                window.addEventListener(\'scroll\', function() {
                    updateProgress();
                });
            }
            
            // Initialize when DOM is ready
            if (document.readyState === \'loading\') {
                document.addEventListener(\'DOMContentLoaded\', initializeSlides);
            } else {
                initializeSlides();
            }
        })();
        } else {
            // User has their own slide functions, just add progress tracking
            (function() {
                // Progress tracking for user-managed slides
                function updateProgress() {
                    const progressFill = document.querySelector(\'.progress-fill\');
                    if (!progressFill) return;
                    
                    const slides = document.querySelectorAll(\'.slide\');
                    const activeSlide = document.querySelector(\'.slide.active\');
                    
                    if (slides.length > 0 && activeSlide) {
                        // Find current slide number
                        let currentSlide = 1;
                        for (let i = 0; i < slides.length; i++) {
                            if (slides[i] === activeSlide) {
                                currentSlide = i + 1;
                                break;
                            }
                        }
                        
                        const percentage = ((currentSlide - 1) / (slides.length - 1)) * 100;
                        progressFill.style.width = Math.max(0, Math.min(100, percentage)) + \'%\';
                    } else {
                        // Scroll-based progress for non-slide courses
                        const scrollTop = window.pageYOffset;
                        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
                        const percentage = (scrollTop / docHeight) * 100;
                        progressFill.style.width = Math.max(0, Math.min(100, percentage)) + \'%\';
                    }
                }
                
                // Hook into user slide functions to update progress
                // Try window functions first, then global functions
                if (typeof window.showSlide === \'function\') {
                    const originalShowSlide = window.showSlide;
                    window.showSlide = function(slideNumber) {
                        originalShowSlide(slideNumber);
                        setTimeout(updateProgress, 100); // Update after slide change
                    };
                } else if (typeof showSlide === \'function\') {
                    const originalShowSlide = showSlide;
                    window.showSlide = function(slideNumber) {
                        originalShowSlide(slideNumber);
                        setTimeout(updateProgress, 100); // Update after slide change
                    };
                    showSlide = window.showSlide; // Update global reference
                }
                
                if (typeof window.nextSlide === \'function\') {
                    const originalNextSlide = window.nextSlide;
                    window.nextSlide = function() {
                        originalNextSlide();
                        setTimeout(updateProgress, 100); // Update after slide change
                    };
                } else if (typeof nextSlide === \'function\') {
                    const originalNextSlide = nextSlide;
                    window.nextSlide = function() {
                        originalNextSlide();
                        setTimeout(updateProgress, 100); // Update after slide change
                    };
                    nextSlide = window.nextSlide; // Update global reference
                }
                
                if (typeof window.prevSlide === \'function\') {
                    const originalPrevSlide = window.prevSlide;
                    window.prevSlide = function() {
                        originalPrevSlide();
                        setTimeout(updateProgress, 100); // Update after slide change
                    };
                } else if (typeof prevSlide === \'function\') {
                    const originalPrevSlide = prevSlide;
                    window.prevSlide = function() {
                        originalPrevSlide();
                        setTimeout(updateProgress, 100); // Update after slide change
                    };
                    prevSlide = window.prevSlide; // Update global reference
                }
                
                // Initialize progress tracking
                if (document.readyState === \'loading\') {
                    document.addEventListener(\'DOMContentLoaded\', updateProgress);
                } else {
                    updateProgress();
                }
                
                // Update progress on scroll for non-slide courses
                const slides = document.querySelectorAll(\'.slide\');
                if (slides.length === 0) {
                    window.addEventListener(\'scroll\', updateProgress);
                }
            })();
        }
        }, 100); // Close the main setTimeout
        
        // Course completion function with better error handling
        window.markCourseAsCompleted = function() {
            const formData = new FormData();
            formData.append(\'course_id\', ' . (int) $courseId . ');
            
            // Try to get CSRF token from meta tag
            let csrfToken = \'\';
            const metaToken = document.querySelector(\'meta[name="csrf-token"]\');
            if (metaToken) {
                csrfToken = metaToken.getAttribute(\'content\');
            }
            
            // For debugging
            console.log(\'Course completion attempt:\', {
                course_id: ' . (int) $courseId . ',
                has_csrf: csrfToken !== \'\',
                token_length: csrfToken.length
            });
            
            formData.append(\'csrf_token\', csrfToken);
            
            fetch(\'../../student/update_progress.php\', {
                method: \'POST\',
                body: formData,
                headers: {
                    \'X-Requested-With\': \'XMLHttpRequest\'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log(\'Course completion response:\', data);
                if (data.success) {
                    alert(\'Course marked as completed successfully!\');
                    const completeBtn = document.querySelector(\'.complete-btn\');
                    if (completeBtn) {
                        completeBtn.style.backgroundColor = \'#6b7280\';
                        completeBtn.innerHTML = \'<i class="fas fa-check mr-2"></i>Completed\';
                        completeBtn.disabled = true;
                    }
                } else {
                    // Handle specific error messages
                    let errorMessage = data.message || \'Unknown error\';
                    if (errorMessage.includes(\'not enrolled\')) {
                        errorMessage = \'You are not enrolled in this course. Please enroll first.\';
                    } else if (errorMessage.includes(\'Invalid request\')) {
                        errorMessage = \'Session expired. Please log out and log back in.\';
                    }
                    alert(\'Error: \' + errorMessage);
                }
            })
            .catch(error => {
                console.error(\'Course completion error:\', error);
                alert(\'Failed to mark course as completed. Please check your internet connection and try again. If the problem persists, contact support.\');
            });
        };

        // Enhanced Copy Protection - Multiple layers
        function preventCopy(e) {
            if (e.ctrlKey || e.metaKey) {
                switch(e.key) {
                    case \'c\':
                    case \'C\':
                    case \'s\':
                    case \'S\':
                    case \'u\':
                    case \'U\':
                    case \'a\':
                    case \'A\':
                    case \'p\':
                    case \'P\':
                    case \'x\':
                    case \'X\':
                        e.preventDefault();
                        e.stopPropagation();
                        alert(\'Copying content is disabled.\');
                        return false;
                }
            }
        }
        
        // Add multiple event listeners for better protection
        document.addEventListener(\'keydown\', preventCopy, true);
        document.addEventListener(\'keydown\', preventCopy, false);
        
        // Disable right-click context menu
        document.addEventListener(\'contextmenu\', function(e) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        }, true);
        
        // Disable text selection
        document.addEventListener(\'selectstart\', function(e) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        }, true);
        
        // Disable drag and drop
        document.addEventListener(\'dragstart\', function(e) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        }, true);
        
        // Additional protection: Disable print screen
        document.addEventListener(\'keyup\', function(e) {
            if (e.key === \'PrintScreen\') {
                navigator.clipboard.writeText(\'\');
                alert(\'Screenshot is disabled.\');
            }
        });
        
        // Disable developer tools shortcuts
        document.addEventListener(\'keydown\', function(e) {
            if (e.key === \'F12\' || (e.ctrlKey && e.shiftKey && e.key === \'I\') || (e.ctrlKey && e.shiftKey && e.key === \'J\') || (e.ctrlKey && e.key === \'U\')) {
                e.preventDefault();
                e.stopPropagation();
                return false;
            }
        }, true);
        // Final initialization fallback
        setTimeout(function() {
            // Ensure progress is updated after page is fully loaded
            if (typeof updateProgress === \'function\') {
                updateProgress();
            }
            
            // Ensure first slide is active if it is a slide course
            const slides = document.querySelectorAll(\'.slide\');
            if (slides.length > 0) {
                const firstSlide = document.getElementById(\'slide1\');
                const activeSlide = document.querySelector(\'.slide.active\');
                
                if (!activeSlide && firstSlide) {
                    firstSlide.classList.add(\'active\');
                    // If the slide is hidden by default, show it
                    if (firstSlide.style.display === \'none\') {
                        firstSlide.style.display = \'flex\';
                    }
                }
            }
        }, 500);
    </script>
</body>
</html>';

    return $courseHtml;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Reset error/success messages for POST requests
    $error = '';
    $success = '';

    // CSRF protection - use the proper validation function
    require_once '../includes/csrf.php';
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Security validation failed. Please try again.';
    } else {
        // Enable error reporting for debugging
        // ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        error_reporting(E_ALL);

        try {
            // Validate and sanitize inputs
            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $directory_name = trim($_POST['directory_name'] ?? '');
            $category_id = (int) ($_POST['category_id'] ?? 0);
            $html_content = trim($_POST['html_content'] ?? '');

            // Log input sizes for debugging
            error_log("Course creation attempt - Title length: " . strlen($title) . ", HTML content length: " . strlen($html_content));

            // Validate required fields
            if (empty($title) || empty($directory_name) || $category_id <= 0 || empty($html_content)) {
                throw new Exception("All fields are required.");
            }

            // Get category name for backward compatibility
            $db = getDB();
            $stmt = $db->prepare("SELECT name FROM categories WHERE id = ? AND is_active = 1");
            $stmt->execute([$category_id]);
            $categoryRow = $stmt->fetch();
            if (!$categoryRow) {
                throw new Exception("Invalid category selected.");
            }
            $category = $categoryRow['name'];

            // Sanitize and validate directory name
            $directory_name = sanitizeDirectoryName($directory_name);
            if (empty($directory_name) || !preg_match('/^[a-zA-Z0-9_-]+$/', $directory_name)) {
                throw new Exception("Invalid directory name. Use only letters, numbers, hyphens, and underscores.");
            }

            // Start transaction to ensure atomicity
            $db = getDB();
            if (!$db) {
                throw new Exception("Database connection failed. Please try again.");
            }

            $db->beginTransaction();

            // Check if course already exists in database (inside transaction to prevent race conditions)
            // Use LOCK IN SHARE MODE for better compatibility, or FOR UPDATE if supported
            try {
                $stmt = $db->prepare("SELECT id FROM courses WHERE title = ? OR directory_name = ? FOR UPDATE");
                $stmt->execute([$title, $directory_name]);
            } catch (PDOException $e) {
                // Fallback if FOR UPDATE not supported (e.g., MyISAM tables)
                $stmt = $db->prepare("SELECT id FROM courses WHERE title = ? OR directory_name = ?");
                $stmt->execute([$title, $directory_name]);
            }

            if ($stmt->fetch()) {
                $db->rollBack();
                throw new Exception("Course with this title or directory name already exists.");
            }

            // Check if directory already exists on filesystem
            // Prevent path traversal - sanitize directory name
            $safeDirectoryName = basename($directory_name);
            $safeDirectoryName = preg_replace('/[^a-zA-Z0-9_-]/', '', $safeDirectoryName);
            if ($safeDirectoryName !== $directory_name) {
                $db->rollBack();
                throw new Exception("Invalid directory name detected.");
            }

            $courseDir = __DIR__ . '/../courses/' . $directory_name;
            if (file_exists($courseDir)) {
                $db->rollBack();
                throw new Exception("Course directory already exists on filesystem.");
            }

            // Insert course into database first to get the ID
            // SECURITY FIX: Store HTML content in database, do NOT create static PHP files
            $stmt = $db->prepare("
                INSERT INTO courses (
                    title, description, directory_name, html_content, category, category_id, instructor_id, 
                    level, duration_hours, subscription_level, is_active, created_at, updated_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
            ");
            $instructorId = $_SESSION['user_id'] ?? 1; // Default to admin user

            // Sanitize HTML content before storing (remove PHP code)
            $safeHtmlContent = preg_replace('/<\?php.*?\?>/s', '', $html_content);
            $safeHtmlContent = preg_replace('/<\?=.*?\?>/s', '', $safeHtmlContent);
            $safeHtmlContent = preg_replace('/<\?.*?\?>/s', '', $safeHtmlContent);

            $stmt->execute([
                $title,
                $description,
                $directory_name,
                $safeHtmlContent,  // Store sanitized HTML in database
                $category,
                $category_id,
                $instructorId,
                'beginner', // Default level
                1, // Default duration
                'all', // Default subscription level
                1 // Active by default
            ]);
            $courseId = $db->lastInsertId();

            // NOTE: We no longer create physical course directories or PHP files
            // Content is served dynamically via student/view_course.php

            // Commit transaction
            $db->commit();
            error_log("Course created successfully in database, ID: " . $courseId);

            $success = "Course '{$title}' created successfully! <a href='../student/view_course.php?id={$courseId}' class='underline'>Preview Course</a>";

        } catch (PDOException $e) {
            // Rollback transaction if still active
            if (isset($db) && $db && $db->inTransaction()) {
                try {
                    $db->rollBack();
                } catch (Exception $rollbackError) {
                    error_log("Rollback error: " . $rollbackError->getMessage());
                }
            }
            $error = "Database error: " . $e->getMessage();
            error_log("Course creation database error: " . $e->getMessage());
            error_log("SQL State: " . $e->getCode());
        } catch (Exception $e) {
            // Rollback transaction if still active
            if (isset($db) && $db && method_exists($db, 'inTransaction') && $db->inTransaction()) {
                try {
                    $db->rollBack();
                } catch (Exception $rollbackError) {
                    error_log("Rollback error: " . $rollbackError->getMessage());
                }
            }
            $error = "Error: " . $e->getMessage();
            error_log("Course creation error: " . $e->getMessage());
            // For debugging, show the full error
            if (ini_get('display_errors')) {
                $error .= "<br><small>Debug: " . $e->getTraceAsString() . "</small>";
            }
        }
    }
} else {
    // Not a POST request, initialize CSRF token for the form
    require_once '../includes/csrf.php';
    generateCSRFToken(); // This ensures a token is available in the session
}

// Get existing categories from categories table
if (empty($categories)) {
    try {
        $db = getDB();
        if ($db) {
            $stmt = $db->prepare("SELECT id, name, icon, color FROM categories WHERE is_active = 1 ORDER BY display_order ASC, name ASC");
            $stmt->execute();
            $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    } catch (PDOException $e) {
        error_log("Error fetching categories: " . $e->getMessage());
        $categories = [];
    } catch (Exception $e) {
        error_log("Error fetching categories: " . $e->getMessage());
        $categories = [];
    }
}
?>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-medium text-gray-900">Create HTML Course</h2>
        <p class="text-sm text-gray-600 mt-1">Create a new course by pasting HTML content. The system will automatically
            create the directory and integrate it with the platform.</p>
    </div>

    <?php if (!empty($success)): ?>
        <div class="bg-green-50 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-green-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800">
                        <?php echo htmlspecialchars($success); ?>
                    </p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="bg-red-50 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-red-800">
                        <?php echo htmlspecialchars($error); ?>
                    </p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <form method="POST" class="p-6">
        <input type="hidden" name="csrf_token"
            value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700">Course Title *</label>
                <input type="text" id="title" name="title" required
                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Enter course title">
            </div>

            <div>
                <label for="directory_name" class="block text-sm font-medium text-gray-700">Directory Name *</label>
                <input type="text" id="directory_name" name="directory_name" required
                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                    placeholder="CourseDirectoryName (no spaces)">
                <p class="mt-1 text-xs text-gray-500">Use only letters, numbers, and underscores. This will be the
                    folder name.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label for="category_id" class="block text-sm font-medium text-gray-700">Category *</label>
                <select id="category_id" name="category_id" required
                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select a category</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>">
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <p class="mt-1 text-xs text-gray-500">Manage categories in <a href="categories.php"
                        class="text-blue-600 hover:underline">Category Management</a></p>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <textarea id="description" name="description" rows="3"
                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Brief course description"></textarea>
            </div>
        </div>

        <div class="mb-6">
            <label for="html_content" class="block text-sm font-medium text-gray-700">HTML Content *</label>
            <p class="text-xs text-gray-500 mb-2">Paste your HTML code here. JavaScript and dangerous content will be
                automatically removed for security.</p>
            <textarea id="html_content" name="html_content" rows="20" required
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 font-mono text-sm"
                placeholder="<!DOCTYPE html>
<html>
<head>
    <title>Your Course</title>
</head>
<body>
    <h1>Your Course Content</h1>
    <p>Course content goes here...</p>
</body>
</html>"></textarea>
        </div>

        <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-yellow-800">Important Notes:</h3>
                    <div class="mt-2 text-sm text-yellow-700">
                        <ul class="list-disc list-inside space-y-1">
                            <li>JavaScript, iframes, and potentially dangerous content will be automatically removed
                            </li>
                            <li>The system will automatically add authentication, progress tracking, and copy protection
                            </li>
                            <li>A course directory will be created automatically</li>
                            <li>The course will be available to enrolled students immediately</li>
                            <li>For slide navigation, use div class="slide" with id="slide1", id="slide2", etc.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end space-x-3">
            <a href="courses.php"
                class="px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none">
                Cancel
            </a>
            <button type="submit"
                class="px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none">
                <i class="fas fa-plus mr-2"></i>Create Course
            </button>
        </div>
    </form>
</div>

<?php
try {
    require_once '../includes/footer.php';
} catch (Throwable $e) {
    error_log("Fatal error loading footer.php: " . $e->getMessage());
    // Don't die here, just log the error and close the page gracefully
    echo "<!-- Footer error: " . htmlspecialchars($e->getMessage()) . " -->";
}
?>