<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * User Profile API
 * RESTful API for user profile management
 */

require_once __DIR__ . '/../includes/cors_helper.php';
setSecureCORSHeaders();

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/api_response.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

// Get action from query parameter or POST data
$action = $_GET['action'] ?? $_POST['action'] ?? '';
$mutatingActions = ['update_profile', 'change_password', 'delete_account'];
if (in_array($action, $mutatingActions, true) && (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST')) {
    ApiResponse::methodNotAllowed();
}

try {
    // All profile actions require a fully activated session (also enforces CSRF on POST).
    requireFullActivation();

    $user = getCurrentUser();
    $response = ['success' => false, 'message' => 'Invalid action'];

    switch ($action) {
        case 'get_profile':
            // Get user profile information
            if (!$user) {
                $response = ['success' => false, 'message' => 'User not authenticated'];
            } else {
                $db = getDB();
                $stmt = $db->prepare("
                    SELECT
                        id, username, email, first_name, last_name, role,
                        email_verified, admin_approved, is_active, created_at, updated_at
                    FROM users
                    WHERE id = ?
                ");
                $stmt->execute([$user['id']]);
                $profile = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($profile) {
                    // Remove sensitive information
                    unset($profile['password']);

                    // Get additional profile statistics
                    $stmt = $db->prepare("
                        SELECT
                            COUNT(DISTINCT e.id) as enrolled_courses,
                            COUNT(DISTINCT CASE WHEN e.completion_status = 'completed' THEN e.id END) as completed_courses,
                            COUNT(n.id) as total_notifications,
                            COUNT(CASE WHEN n.is_read = 0 THEN 1 END) as unread_notifications
                        FROM users u
                        LEFT JOIN enrollments e ON u.id = e.student_id
                        LEFT JOIN notifications n ON u.id = n.user_id
                        WHERE u.id = ?
                        GROUP BY u.id
                    ");
                    $stmt->execute([$user['id']]);
                    $stats = $stmt->fetch(PDO::FETCH_ASSOC);

                    $response = [
                        'success' => true,
                        'profile' => $profile,
                        'statistics' => $stats
                    ];
                } else {
                    $response = ['success' => false, 'message' => 'Profile not found'];
                }
            }
            break;

        case 'update_profile':
            // Update user profile information
            if (!$user) {
                $response = ['success' => false, 'message' => 'User not authenticated'];
            } else {
                $firstName = trim($_POST['first_name'] ?? '');
                $lastName = trim($_POST['last_name'] ?? '');
                $email = trim($_POST['email'] ?? '');

                // Validate input
                $errors = [];

                if (empty($firstName)) {
                    $errors[] = 'First name is required';
                }

                if (empty($lastName)) {
                    $errors[] = 'Last name is required';
                }

                if (empty($email)) {
                    $errors[] = 'Email is required';
                } elseif (!validateEmail($email)) {
                    $errors[] = 'Invalid email format';
                }

                if (!empty($errors)) {
                    $response = [
                        'success' => false,
                        'message' => 'Validation failed',
                        'errors' => $errors
                    ];
                } else {
                    $db = getDB();

                    // Check if email is already taken by another user
                    $stmt = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
                    $stmt->execute([$email, $user['id']]);
                    $existingUser = $stmt->fetch();

                    if ($existingUser) {
                        $response = ['success' => false, 'message' => 'Email address is already in use'];
                    } else {
                        // Update profile
                        $stmt = $db->prepare("
                            UPDATE users SET
                                first_name = ?,
                                last_name = ?,
                                email = ?,
                                updated_at = NOW()
                            WHERE id = ?
                        ");
                        $result = $stmt->execute([$firstName, $lastName, $email, $user['id']]);

                        if ($result) {
                            // Log the profile update
                            AuditLog::log($user['id'], 'profile_update', 'Updated profile information', [
                                'old_email' => $user['email'],
                                'new_email' => $email,
                                'first_name' => $firstName,
                                'last_name' => $lastName
                            ]);

                            // Update session data
                            $_SESSION['first_name'] = $firstName;
                            $_SESSION['last_name'] = $lastName;
                            $_SESSION['email'] = $email;

                            $response = [
                                'success' => true,
                                'message' => 'Profile updated successfully',
                                'profile' => [
                                    'first_name' => $firstName,
                                    'last_name' => $lastName,
                                    'email' => $email
                                ]
                            ];
                        } else {
                            $response = ['success' => false, 'message' => 'Failed to update profile'];
                        }
                    }
                }
            }
            break;

        case 'change_password':
            // Change user password
            if (!$user) {
                $response = ['success' => false, 'message' => 'User not authenticated'];
            } else {
                $currentPassword = $_POST['current_password'] ?? '';
                $newPassword = $_POST['new_password'] ?? '';
                $confirmPassword = $_POST['confirm_password'] ?? '';

                // Validate input
                $errors = [];

                if (empty($currentPassword)) {
                    $errors[] = 'Current password is required';
                }

                if (empty($newPassword)) {
                    $errors[] = 'New password is required';
                } elseif (!validatePassword($newPassword)) {
                    $errors[] = 'Password must be at least 8 characters and contain uppercase, lowercase, and numeric characters';
                }

                if ($newPassword !== $confirmPassword) {
                    $errors[] = 'New passwords do not match';
                }

                if (!empty($errors)) {
                    $response = [
                        'success' => false,
                        'message' => 'Validation failed',
                        'errors' => $errors
                    ];
                } else {
                    $db = getDB();

                    // Verify current password
                    $stmt = $db->prepare("SELECT password FROM users WHERE id = ?");
                    $stmt->execute([$user['id']]);
                    $userData = $stmt->fetch();

                    if (!$userData || !(function_exists('verifyPassword') ? verifyPassword($currentPassword, (string) $userData['password']) : password_verify($currentPassword, (string) $userData['password']))) {
                        $response = ['success' => false, 'message' => 'Current password is incorrect'];
                    } else {
                        // Hash new password (same pipeline as login / reset)
                        $hashedPassword = function_exists('hashPassword')
                            ? hashPassword($newPassword)
                            : password_hash($newPassword, PASSWORD_DEFAULT);

                        // Update password
                        $stmt = $db->prepare("UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?");
                        $result = $stmt->execute([$hashedPassword, $user['id']]);

                        if ($result) {
                            // Log the password change
                            AuditLog::log($user['id'], 'password_change', 'Password changed successfully');

                            $response = [
                                'success' => true,
                                'message' => 'Password changed successfully'
                            ];
                        } else {
                            $response = ['success' => false, 'message' => 'Failed to change password'];
                        }
                    }
                }
            }
            break;

        case 'delete_account':
            // Request account deletion (GDPR compliance)
            if (!$user) {
                $response = ['success' => false, 'message' => 'User not authenticated'];
            } else {
                $confirmation = $_POST['confirmation'] ?? '';

                if ($confirmation !== 'DELETE') {
                    $response = ['success' => false, 'message' => 'Please type DELETE to confirm account deletion'];
                } else {
                    $db = getDB();

                    // Create GDPR deletion request
                    $stmt = $db->prepare("
                        INSERT INTO gdpr_requests (user_id, request_type, status, created_at)
                        VALUES (?, 'deletion', 'pending', NOW())
                    ");
                    $result = $stmt->execute([$user['id']]);

                    if ($result) {
                        // Log the deletion request
                        AuditLog::log($user['id'], 'account_deletion_request', 'Account deletion requested');

                        $response = [
                            'success' => true,
                            'message' => 'Account deletion request submitted. You will receive a confirmation email within 30 days.'
                        ];
                    } else {
                        $response = ['success' => false, 'message' => 'Failed to submit deletion request'];
                    }
                }
            }
            break;

        case 'health_check':
            // Authenticated liveness only
            $response = [
                'success' => true,
                'status' => 'ok',
                'timestamp' => date('c')
            ];
            break;

        default:
            $response = ['success' => false, 'message' => 'Invalid action'];
    }

} catch (Exception $e) {
    error_log("Profile API error: " . $e->getMessage());
    $response = ['success' => false, 'message' => 'Internal server error'];
}

// Preserve legacy always-HTTP-200 behavior; clients check `success`.
ApiResponse::json($response, 200);
