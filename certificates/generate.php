<?php
/**
 * Certificate Generation
 * Generate and display completion certificates
 */

require_once '../includes/auth.php';
require_once '../includes/certificate_functions.php';
requireLogin();

$user = getCurrentUser();
$db = getDB();

// Get certificate by ID or by course/student
$cert_id = isset($_GET['cert_id']) ? (int) $_GET['cert_id'] : 0;
$course_id = isset($_GET['course_id']) ? (int) $_GET['course_id'] : 0;
$student_id = isset($_GET['student_id']) ? (int) $_GET['student_id'] : $user['id'];

// Verify user has permission to view this certificate
if ($user['role'] !== 'admin' && $user['role'] !== 'supervisor' && $user['role'] !== 'instructor' && $student_id !== $user['id']) {
    die('Access denied');
}

// If instructor is viewing, verify they teach this course
if ($user['role'] === 'instructor' && $student_id !== $user['id'] && $course_id > 0) {
    $stmt = $db->prepare("SELECT id FROM courses WHERE id = ? AND instructor_id = ?");
    $stmt->execute([$course_id, $user['id']]);
    if (!$stmt->fetch()) {
        die('Access denied');
    }
}

// Get or create certificate
$certificate = null;

if ($cert_id > 0) {
    // Get by certificate ID
    $certificate = getCertificateById($cert_id);
    if (!$certificate) {
        die('Certificate not found');
    }

    // Verify access
    if ($user['role'] !== 'admin' && $user['role'] !== 'supervisor' && $certificate['user_id'] !== $user['id']) {
        if ($user['role'] === 'instructor') {
            $stmt = $db->prepare("SELECT id FROM courses WHERE id = ? AND instructor_id = ?");
            $stmt->execute([$certificate['course_id'], $user['id']]);
            if (!$stmt->fetch()) {
                die('Access denied');
            }
        } else {
            die('Access denied');
        }
    }
} elseif ($course_id > 0 && $student_id > 0) {
    // Get by course and student, or create if doesn't exist
    $certificate = getCertificateForUserCourse($student_id, $course_id);

    if (!$certificate) {
        // Check if course is completed
        $stmt = $db->prepare("
            SELECT e.id as enrollment_id
            FROM enrollments e
            WHERE e.student_id = ? AND e.course_id = ? AND e.completion_status = 'completed'
        ");
        $stmt->execute([$student_id, $course_id]);
        $enrollment = $stmt->fetch();

        if ($enrollment) {
            // Issue certificate
            try {
                $cert_id = issueCertificate($student_id, $course_id, $enrollment['enrollment_id']);
                $certificate = getCertificateById($cert_id);
            } catch (Exception $e) {
                die('Error issuing certificate: ' . htmlspecialchars($e->getMessage()));
            }
        } else {
            die('Certificate not available - course not completed');
        }
    }
} else {
    die('Invalid certificate request');
}

// Get certificate settings and signatures
$settings = getCertificateSettings();
$signatures = getCertificateSignatures();

// Get instructor info if available
$instructor_name = '';
if ($certificate['course_id']) {
    $stmt = $db->prepare("
        SELECT u.first_name, u.last_name
        FROM courses c
        LEFT JOIN users u ON c.instructor_id = u.id
        WHERE c.id = ?
    ");
    $stmt->execute([$certificate['course_id']]);
    $instructor = $stmt->fetch();
    if ($instructor) {
        $instructor_name = $instructor['first_name'] . ' ' . $instructor['last_name'];
    }
}

// Track view (not download yet)
$certificate_number = $certificate['certificate_number'];
$verification_code = $certificate['verification_code'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate of Completion - <?php echo htmlspecialchars($certificate['course_title']); ?></title>
    <link
        href="https://fonts.googleapis.com/css2?family=<?php echo urlencode($settings['title_font'] ?? 'Playfair Display'); ?>:wght@400;700&family=<?php echo urlencode($settings['body_font'] ?? 'Inter'); ?>:wght@300;400;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: '<?php echo $settings['body_font'] ?? 'Inter'; ?>', sans-serif;
            background: #f8fafc;
            padding: 20px;
        }

        .certificate-container {
            max-width: 1000px;
            margin: 0 auto;
            background:
                <?php echo $settings['background_color'] ?? '#ffffff'; ?>
            ;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            position: relative;
            <?php if (($settings['border_width'] ?? 0) > 0): ?>
                border:
                    <?php echo $settings['border_width']; ?>
                    px
                    <?php echo $settings['border_style'] ?? 'solid'; ?>
                    <?php echo $settings['border_color'] ?? '#1e40af'; ?>
                ;
            <?php endif; ?>
        }

        .certificate-header {
            background: linear-gradient(135deg,
                    <?php echo $settings['primary_color'] ?? '#1e40af'; ?>
                    0%,
                    <?php echo $settings['secondary_color'] ?? '#3b82f6'; ?>
                    100%);
            padding:
                <?php echo $settings['padding'] ?? 40; ?>
                px;
            text-align: center;
            color: white;
        }

        .certificate-title {
            font-family: '<?php echo $settings['title_font'] ?? 'Playfair Display'; ?>', serif;
            font-size:
                <?php echo $settings['title_size'] ?? 48; ?>
                px;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .certificate-subtitle {
            font-size: 24px;
            opacity: 0.9;
            margin-bottom: 30px;
        }

        .certificate-body {
            padding: 60px 40px;
            text-align: center;
        }

        .certificate-text {
            font-size:
                <?php echo $settings['body_size'] ?? 18; ?>
                px;
            line-height: 1.6;
            color:
                <?php echo $settings['text_color'] ?? '#374151'; ?>
            ;
            margin-bottom: 40px;
        }

        .student-name {
            font-family: '<?php echo $settings['title_font'] ?? 'Playfair Display'; ?>', serif;
            font-size: 36px;
            font-weight: 700;
            color:
                <?php echo $settings['primary_color'] ?? '#1e40af'; ?>
            ;
            margin: 30px 0;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .course-info {
            background: #f8fafc;
            padding: 30px;
            margin: 30px 0;
            border-radius: 10px;
            border-left: 5px solid
                <?php echo $settings['accent_color'] ?? '#3b82f6'; ?>
            ;
        }

        .course-title {
            font-size: 24px;
            font-weight: 600;
            color:
                <?php echo $settings['primary_color'] ?? '#1e40af'; ?>
            ;
            margin-bottom: 10px;
        }

        .course-details {
            font-size: 16px;
            color: #6b7280;
            margin-bottom: 5px;
        }

        .certificate-footer {
            background: #1f2937;
            color: white;
            padding: 30px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .certificate-number {
            font-size: 14px;
            opacity: 0.8;
        }

        .completion-date {
            font-size: 16px;
            font-weight: 500;
        }

        .signature-section {
            margin-top: 40px;
            padding-top: 40px;
            border-top: 2px solid #e5e7eb;
            display: flex;
            justify-content: center;
            gap: 60px;
        }

        .signature-item {
            text-align: center;
        }

        .signature-line {
            width: 200px;
            height: 2px;
            background: #374151;
            margin: 10px auto 5px;
        }

        .signature-text {
            font-size: 14px;
            color: #6b7280;
        }

        .signature-name {
            font-weight: 600;
            color: #374151;
            margin-bottom: 2px;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .certificate-container {
                box-shadow: none;
                border-radius: 0;
            }

            .no-print {
                display: none !important;
            }
        }

        .actions {
            text-align: center;
            margin-top: 30px;
            padding: 20px;
            background: #f8fafc;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            margin: 0 10px;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background:
                <?php echo $settings['primary_color'] ?? '#3b82f6'; ?>
            ;
            color: white;
        }

        .btn-primary:hover {
            background:
                <?php echo $settings['secondary_color'] ?? '#2563eb'; ?>
            ;
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .btn-secondary:hover {
            background: #4b5563;
        }

        .organization-name {
            font-size: 14px;
            opacity: 0.8;
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <div class="actions no-print">
        <a href="javascript:window.print()" class="btn btn-primary">
            <i class="fas fa-print mr-2"></i>Print Certificate
        </a>
        <a href="my_certificates.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i>Back to My Certificates
        </a>
    </div>

    <div class="certificate-container">
        <!-- Header -->
        <div class="certificate-header">
            <h1 class="certificate-title">
                <?php echo htmlspecialchars($settings['certificate_title'] ?? 'Certificate of Completion'); ?></h1>
            <p class="certificate-subtitle">
                <?php echo htmlspecialchars($settings['certificate_subtitle'] ?? 'Awarded for Successful Course Completion'); ?>
            </p>
            <?php if ($settings['organization_name']): ?>
                <p class="organization-name"><?php echo htmlspecialchars($settings['organization_name']); ?></p>
            <?php endif; ?>
        </div>

        <!-- Body -->
        <div class="certificate-body">
            <div class="certificate-text">
                This is to certify that
            </div>

            <div class="student-name">
                <?php echo htmlspecialchars($certificate['student_name']); ?>
            </div>

            <div class="certificate-text">
                <?php echo htmlspecialchars($settings['body_text'] ?? 'has successfully completed the course requirements and demonstrated proficiency in'); ?>
            </div>

            <?php if ($settings['show_course_details']): ?>
                <div class="course-info">
                    <div class="course-title">
                        <?php echo htmlspecialchars($certificate['course_title']); ?>
                    </div>
                    <div class="course-details">
                        <?php if ($certificate['course_category']): ?>
                            Category: <?php echo htmlspecialchars($certificate['course_category']); ?>
                        <?php endif; ?>
                        <?php if ($certificate['course_level']): ?>
                            | Level: <?php echo htmlspecialchars(ucfirst($certificate['course_level'])); ?>
                        <?php endif; ?>
                    </div>
                    <?php if ($settings['show_completion_date']): ?>
                        <div class="course-details">
                            Completed on: <?php echo date('F j, Y', strtotime($certificate['completion_date'])); ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if ($settings['footer_text']): ?>
                <div class="certificate-text">
                    <?php echo htmlspecialchars($settings['footer_text']); ?>
                </div>
            <?php endif; ?>

            <!-- Signature Section -->
            <div class="signature-section">
                <?php if (!empty($signatures)): ?>
                    <?php foreach ($signatures as $sig): ?>
                        <div class="signature-item">
                            <?php if ($sig['signature_image']): ?>
                                <img src="../uploads/certificates/signatures/<?php echo htmlspecialchars($sig['signature_image']); ?>"
                                    alt="Signature" style="max-width: 150px; height: auto;">
                            <?php endif; ?>
                            <div class="signature-line"></div>
                            <div class="signature-name">
                                <?php echo htmlspecialchars($sig['name']); ?>
                            </div>
                            <div class="signature-text">
                                <?php echo htmlspecialchars($sig['title']); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php elseif ($instructor_name): ?>
                    <!-- Fallback to instructor if no signatures configured -->
                    <div class="signature-item">
                        <div class="signature-line"></div>
                        <div class="signature-name">
                            <?php echo htmlspecialchars($instructor_name); ?>
                        </div>
                        <div class="signature-text">
                            Course Instructor
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Footer -->
        <div class="certificate-footer">
            <div>
                <?php if ($settings['show_certificate_number']): ?>
                    <div class="certificate-number">
                        Certificate #: <?php echo htmlspecialchars($certificate_number); ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="completion-date">
                Issued: <?php echo date('F j, Y', strtotime($certificate['issue_date'])); ?>
            </div>
        </div>
    </div>

    <script>
        // Auto-print if requested
        if (window.location.search.includes('print=1')) {
            window.onload = function () {
                setTimeout(function () {
                    window.print();
                }, 500);
            };
        }
    </script>
</body>

</html>
