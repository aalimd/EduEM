/**
 * Standardized Course Completion Handler
 * This file provides a consistent way to mark courses as completed across all courses
 * 
 * Usage:
 * 1. Include this file in your course: <script src="../../assets/course_completion.js"></script>
 * 2. Call handleCourseCompletion() when user clicks complete button
 * 
 * Example:
 * <button class="complete-btn" onclick="handleCourseCompletion()">Mark as Complete</button>
 */

(function () {
    'use strict';

    /**
     * Get the correct path to update_progress.php based on current location
     * Courses are in courses/CourseName/index.php, so we need to go up 2 levels
     */
    function getUpdateProgressPath() {
        // Try to detect the path automatically
        const currentPath = window.location.pathname;

        // If we're in courses/CourseName/index.php, go up 2 levels
        if (currentPath.includes('/courses/')) {
            return '../../student/update_progress.php';
        }

        // Fallback: try relative path (for courses that include this from different locations)
        return '../../student/update_progress.php';
    }

    /**
     * Standardized function to mark course as completed
     * This function handles all the logic for course completion
     */
    window.handleCourseCompletion = function () {
        // Get course ID from PHP variable (should be set in course file)
        const courseId = window.COURSE_ID || (typeof CURRENT_COURSE_ID !== 'undefined' ? CURRENT_COURSE_ID : null);

        // Get CSRF token from meta tag or PHP variable
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
            (typeof CSRF_TOKEN !== 'undefined' ? CSRF_TOKEN : null);

        // Validate course ID
        if (!courseId || courseId === 0) {
            console.error('Course ID not found. Please ensure COURSE_ID is set in the course file.');
            alert('Course ID not found. Please refresh the page and try again.');
            return;
        }

        // Validate CSRF token
        if (!csrfToken) {
            console.error('CSRF token not found. Please ensure CSRF token is set in meta tag.');
            alert('Security token not found. Please refresh the page and try again.');
            return;
        }

        // Get all completion buttons and disable them
        const completionButtons = document.querySelectorAll('.complete-btn, button[onclick*="handleCourseCompletion"], button[onclick*="markCourseAsCompleted"]');
        const originalButtonTexts = [];

        completionButtons.forEach((button, index) => {
            originalButtonTexts[index] = button.innerHTML;
            button.disabled = true;
            button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Completing...';
        });

        // Create FormData object to send the completion data
        const formData = new FormData();
        formData.append('course_id', courseId);
        formData.append('csrf_token', csrfToken);

        // Get the correct path to update_progress.php
        const updateProgressPath = getUpdateProgressPath();

        // Send the data using fetch API - use relative path for XAMPP compatibility
        fetch(updateProgressPath, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin', // Include cookies for session
            headers: {
                'X-Requested-With': 'XMLHttpRequest' // Critical: This tells the server it's an AJAX request
            }
        })
            .then(response => {
                // Check if response is JSON
                const contentType = response.headers.get('content-type');
                if (contentType && contentType.indexOf('application/json') !== -1) {
                    return response.json();
                } else {
                    // If not JSON, check if it's an error response
                    if (!response.ok) {
                        return response.text().then(text => {
                            // If it's HTML (error page), throw a meaningful error
                            if (text.trim().startsWith('<!') || text.trim().startsWith('<html')) {
                                throw new Error('Server returned an error page. Please refresh the page and try again.');
                            }
                            // Try to parse as JSON even if content-type is wrong
                            try {
                                const jsonData = JSON.parse(text);
                                return jsonData;
                            } catch (e) {
                                throw new Error('Server returned an error page instead of JSON. Please refresh the page and try again.');
                            }
                        });
                    }
                    // Try to parse as text first
                    return response.text().then(text => {
                        if (text.trim().startsWith('<!') || text.trim().startsWith('<html')) {
                            throw new Error('Server returned an error page instead of JSON. Please refresh the page and try again.');
                        }
                        try {
                            return JSON.parse(text);
                        } catch (e) {
                            throw new Error('Invalid server response format. Please refresh the page and try again.');
                        }
                    });
                }
            })
            .then(data => {
                if (data.success) {
                    // Show success message
                    showCompletionSuccess();
                } else {
                    // Handle error
                    console.error('Error marking course as completed:', data.message);
                    window.showCompletionError(data.message || 'Failed to mark course as completed. Please try again.');

                    // Re-enable buttons
                    completionButtons.forEach((button, index) => {
                        button.disabled = false;
                        button.innerHTML = originalButtonTexts[index];
                    });
                }
            })
            .catch(error => {
                console.error('Network error:', error);
                window.showCompletionError(error.message || 'An unexpected error occurred. Please try again.');

                // Re-enable buttons
                completionButtons.forEach((button, index) => {
                    button.disabled = false;
                    button.innerHTML = originalButtonTexts[index];
                });
            });
    };

    /**
     * Show completion success message
     * Can be overridden by individual courses if needed
     */
    window.showCompletionSuccess = function () {
        // Hide completion buttons
        const completionButtons = document.querySelectorAll('.complete-btn, button[onclick*="handleCourseCompletion"]');
        completionButtons.forEach(button => {
            button.style.display = 'none';
        });

        // Show success toast
        const toast = document.createElement('div');
        toast.className = 'completion-toast completion-toast--success';
        toast.innerHTML = '<div class="completion-toast__icon">🎉</div><div class="completion-toast__content"><strong>Course Completed!</strong><p>Your progress has been saved. Certificate available in your dashboard.</p></div>';
        document.body.appendChild(toast);
        requestAnimationFrame(() => toast.classList.add('completion-toast--visible'));
        setTimeout(() => {
            toast.classList.remove('completion-toast--visible');
            setTimeout(() => toast.remove(), 300);
        }, 4000);
    };

    /**
     * Show completion error toast
     */
    window.showCompletionError = function (message) {
        const toast = document.createElement('div');
        toast.className = 'completion-toast completion-toast--error';
        toast.innerHTML = '<div class="completion-toast__icon">⚠️</div><div class="completion-toast__content"><strong style="color: var(--danger);">Error</strong><p>' + message + '</p></div>';
        document.body.appendChild(toast);
        requestAnimationFrame(() => toast.classList.add('completion-toast--visible'));
        setTimeout(() => {
            toast.classList.remove('completion-toast--visible');
            setTimeout(() => toast.remove(), 300);
        }, 5000);
    };

    /**
     * Legacy function name support
     * Some courses may use markCourseAsCompleted instead of handleCourseCompletion
     */
    window.markCourseAsCompleted = function (courseId, csrfToken) {
        // If called with parameters, use them; otherwise use defaults
        if (courseId && csrfToken) {
            window.COURSE_ID = courseId;
            // Set CSRF token in meta tag if not present
            if (!document.querySelector('meta[name="csrf-token"]')) {
                const meta = document.createElement('meta');
                meta.name = 'csrf-token';
                meta.content = csrfToken;
                document.head.appendChild(meta);
            }
        }

        // Call the standardized function
        window.handleCourseCompletion();
    };

    // Log that the completion handler is loaded
    console.log('Course completion handler loaded successfully');
})();

