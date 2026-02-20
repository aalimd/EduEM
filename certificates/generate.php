<?php
/**
 * Certificate Generation - Premium Design
 * Generate and display completion certificates with ornamental design,
 * QR verification, PDF download, and mobile responsiveness.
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

// Backfill missing snapshot data for certificates created before the fix
if (
    empty($certificate['student_name']) || empty($certificate['course_title']) ||
    empty($certificate['completion_date']) || $certificate['completion_date'] === '0000-00-00'
) {

    // Fetch student name if missing
    if (empty($certificate['student_name'])) {
        $stmt = $db->prepare("SELECT first_name, last_name FROM users WHERE id = ?");
        $stmt->execute([$certificate['user_id']]);
        $studentRow = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($studentRow) {
            $certificate['student_name'] = trim(($studentRow['first_name'] ?? '') . ' ' . ($studentRow['last_name'] ?? ''));
        }
    }

    // Fetch course details if missing
    if (empty($certificate['course_title'])) {
        $stmt = $db->prepare("SELECT title, category FROM courses WHERE id = ?");
        $stmt->execute([$certificate['course_id']]);
        $courseRow = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($courseRow) {
            $certificate['course_title'] = $courseRow['title'];
            if (empty($certificate['course_category'])) {
                $certificate['course_category'] = $courseRow['category'] ?? null;
            }
        }
    }

    // Fetch completion date if missing or invalid
    if (empty($certificate['completion_date']) || $certificate['completion_date'] === '0000-00-00') {
        $stmt = $db->prepare("SELECT completion_date FROM enrollments WHERE student_id = ? AND course_id = ?");
        $stmt->execute([$certificate['user_id'], $certificate['course_id']]);
        $enrollRow = $stmt->fetch(PDO::FETCH_ASSOC);
        $certificate['completion_date'] = ($enrollRow && $enrollRow['completion_date'])
            ? $enrollRow['completion_date']
            : date('Y-m-d');
    }

    // Update the certificate record so this backfill only happens once
    try {
        $stmt = $db->prepare("
            UPDATE certificates_issued 
            SET student_name = ?, course_title = ?, course_category = ?, completion_date = ?
            WHERE id = ?
        ");
        $stmt->execute([
            $certificate['student_name'],
            $certificate['course_title'],
            $certificate['course_category'] ?? null,
            $certificate['completion_date'],
            $certificate['id']
        ]);
    } catch (Exception $e) {
        error_log("Certificate backfill update failed: " . $e->getMessage());
    }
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

// Build verification URL
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$basePath = function_exists('getBasePath') ? getBasePath() : '/';
$verifyUrl = $protocol . '://' . $host . $basePath . 'certificates/verify.php?code=' . urlencode($certificate_number);

$primaryColor = $settings['primary_color'] ?? '#1e40af';
$secondaryColor = $settings['secondary_color'] ?? '#3b82f6';
$accentColor = $settings['accent_color'] ?? '#60a5fa';
$textColor = $settings['text_color'] ?? '#374151';
$bgColor = $settings['background_color'] ?? '#ffffff';
$titleFont = $settings['title_font'] ?? 'Playfair Display';
$bodyFont = $settings['body_font'] ?? 'Inter';
$titleSize = $settings['title_size'] ?? 42;
$bodySize = $settings['body_size'] ?? 16;
$orgName = $settings['organization_name'] ?? 'Edu EM Platform';
$showQR = $settings['show_qr_code'] ?? 1;
$showCertNum = $settings['show_certificate_number'] ?? 1;
$showDate = $settings['show_completion_date'] ?? 1;
$showDetails = $settings['show_course_details'] ?? 1;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate - <?php echo htmlspecialchars($certificate['course_title']); ?></title>
    <link
        href="https://fonts.googleapis.com/css2?family=<?php echo urlencode($titleFont); ?>:wght@400;600;700&family=<?php echo urlencode($bodyFont); ?>:wght@300;400;500;600&family=Great+Vibes&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- QR Code library -->
    <script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
    <!-- PDF generation -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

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
            font-family: '<?php echo $bodyFont; ?>', 'Inter', sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
        }

        /* ====== ACTION BAR ====== */
        .action-bar {
            background: #1f2937;
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .action-btn.primary {
            background: linear-gradient(135deg, #F59E0B, #D97706);
            color: white;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
        }

        .action-btn.primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.5);
        }

        .action-btn.secondary {
            background: #374151;
            color: #e5e7eb;
        }

        .action-btn.secondary:hover {
            background: #4b5563;
        }

        .action-btn.download {
            background: linear-gradient(135deg, #10B981, #059669);
            color: white;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
        }

        .action-btn.download:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);
        }

        .action-btn:disabled {
            opacity: 0.6;
            cursor: wait;
        }

        /* ====== CERTIFICATE WRAPPER ====== */
        .certificate-wrapper {
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }

        /* ====== CERTIFICATE CONTAINER ====== */
        .certificate {
            width: 1000px;
            max-width: 100%;
            background:
                <?php echo $bgColor; ?>
            ;
            position: relative;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        /* ====== ORNAMENTAL BORDER ====== */
        .certificate::before {
            content: '';
            position: absolute;
            inset: 12px;
            border: 3px solid
                <?php echo $primaryColor; ?>
            ;
            pointer-events: none;
            z-index: 2;
        }

        .certificate::after {
            content: '';
            position: absolute;
            inset: 18px;
            border: 1px solid
                <?php echo $accentColor; ?>
            ;
            pointer-events: none;
            z-index: 2;
        }

        /* Corner flourishes */
        .corner {
            position: absolute;
            width: 80px;
            height: 80px;
            z-index: 3;
        }

        .corner svg {
            width: 100%;
            height: 100%;
        }

        .corner.tl {
            top: 6px;
            left: 6px;
        }

        .corner.tr {
            top: 6px;
            right: 6px;
            transform: scaleX(-1);
        }

        .corner.bl {
            bottom: 6px;
            left: 6px;
            transform: scaleY(-1);
        }

        .corner.br {
            bottom: 6px;
            right: 6px;
            transform: scale(-1, -1);
        }

        /* ====== HEADER SECTION ====== */
        .cert-header {
            text-align: center;
            padding: 50px 60px 30px;
            position: relative;
        }

        .cert-header .org-name {
            font-family: '<?php echo $bodyFont; ?>', sans-serif;
            font-size: 13px;
            letter-spacing: 4px;
            text-transform: uppercase;
            color:
                <?php echo $accentColor; ?>
            ;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .cert-title {
            font-family: '<?php echo $titleFont; ?>', 'Playfair Display', serif;
            font-size:
                <?php echo $titleSize; ?>
                px;
            font-weight: 700;
            color:
                <?php echo $primaryColor; ?>
            ;
            margin-bottom: 8px;
            line-height: 1.2;
        }

        .cert-subtitle {
            font-family: '<?php echo $bodyFont; ?>', sans-serif;
            font-size: 15px;
            color: #9ca3af;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* Decorative divider */
        .divider {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin: 24px auto;
            max-width: 350px;
        }

        .divider .line {
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent,
                    <?php echo $accentColor; ?>
                    , transparent);
        }

        .divider .diamond {
            width: 8px;
            height: 8px;
            background:
                <?php echo $primaryColor; ?>
            ;
            transform: rotate(45deg);
        }

        /* ====== BODY ====== */
        .cert-body {
            text-align: center;
            padding: 0 80px 30px;
        }

        .cert-preamble {
            font-size:
                <?php echo $bodySize; ?>
                px;
            color:
                <?php echo $textColor; ?>
            ;
            margin-bottom: 10px;
            line-height: 1.6;
        }

        .cert-student-name {
            font-family: 'Great Vibes', '<?php echo $titleFont; ?>', cursive;
            font-size: 48px;
            color:
                <?php echo $primaryColor; ?>
            ;
            margin: 16px 0;
            line-height: 1.3;
        }

        .cert-body-text {
            font-size:
                <?php echo $bodySize; ?>
                px;
            color:
                <?php echo $textColor; ?>
            ;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        /* Course info box */
        .course-box {
            background: linear-gradient(135deg, rgba(30, 64, 175, 0.04), rgba(59, 130, 246, 0.04));
            border: 1px solid
                <?php echo $accentColor; ?>
                33;
            border-radius: 12px;
            padding: 20px 30px;
            margin: 20px auto;
            max-width: 550px;
        }

        .course-box .course-name {
            font-family: '<?php echo $titleFont; ?>', serif;
            font-size: 22px;
            font-weight: 600;
            color:
                <?php echo $primaryColor; ?>
            ;
            margin-bottom: 8px;
        }

        .course-box .course-meta {
            font-size: 14px;
            color: #6b7280;
        }

        .cert-footer-text {
            font-size: 14px;
            font-style: italic;
            color: #9ca3af;
            margin-top: 16px;
        }

        /* ====== SIGNATURES ====== */
        .signature-row {
            display: flex;
            justify-content: center;
            gap: 80px;
            padding: 20px 60px 10px;
        }

        .sig-item {
            text-align: center;
            min-width: 180px;
        }

        .sig-item img {
            max-width: 140px;
            height: auto;
            margin-bottom: 4px;
        }

        .sig-line {
            width: 180px;
            height: 2px;
            background: linear-gradient(90deg, transparent,
                    <?php echo $primaryColor; ?>
                    , transparent);
            margin: 6px auto;
        }

        .sig-name {
            font-weight: 600;
            font-size: 14px;
            color:
                <?php echo $textColor; ?>
            ;
        }

        .sig-title {
            font-size: 12px;
            color: #9ca3af;
        }

        /* ====== FOOTER ====== */
        .cert-footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            padding: 20px 40px 30px;
            border-top: 1px solid
                <?php echo $accentColor; ?>
                22;
            margin: 0 30px;
        }

        .cert-meta {
            font-size: 12px;
            color: #9ca3af;
            line-height: 1.8;
        }

        .cert-meta strong {
            color:
                <?php echo $textColor; ?>
            ;
        }

        .qr-container {
            text-align: center;
        }

        .qr-container canvas,
        .qr-container img {
            width: 80px !important;
            height: 80px !important;
        }

        .qr-label {
            font-size: 9px;
            color: #9ca3af;
            margin-top: 4px;
        }

        /* ====== PRINT STYLES ====== */
        @media print {
            body {
                background: white;
            }

            .action-bar {
                display: none !important;
            }

            .certificate-wrapper {
                padding: 0;
            }

            .certificate {
                box-shadow: none;
                width: 100%;
                page-break-inside: avoid;
            }
        }

        /* ====== MOBILE RESPONSIVE ====== */
        @media (max-width: 768px) {
            .certificate-wrapper {
                padding: 16px 8px;
            }

            .cert-header {
                padding: 36px 24px 20px;
            }

            .cert-title {
                font-size: 28px;
            }

            .cert-subtitle {
                font-size: 12px;
            }

            .cert-body {
                padding: 0 24px 20px;
            }

            .cert-student-name {
                font-size: 32px;
            }

            .cert-preamble,
            .cert-body-text {
                font-size: 14px;
            }

            .course-box {
                padding: 16px 20px;
            }

            .course-box .course-name {
                font-size: 18px;
            }

            .signature-row {
                gap: 30px;
                padding: 16px 24px;
                flex-wrap: wrap;
            }

            .sig-item {
                min-width: 140px;
            }

            .sig-line {
                width: 140px;
            }

            .cert-footer {
                flex-direction: column;
                align-items: center;
                gap: 16px;
                text-align: center;
            }

            .corner {
                width: 50px;
                height: 50px;
            }

            .action-bar {
                gap: 8px;
                padding: 12px 16px;
            }

            .action-btn {
                padding: 8px 14px;
                font-size: 13px;
            }
        }

        @media (max-width: 480px) {
            .cert-title {
                font-size: 24px;
            }

            .cert-student-name {
                font-size: 26px;
            }

            .signature-row {
                gap: 20px;
            }
        }
    </style>
</head>

<body>
    <!-- Action Bar -->
    <div class="action-bar no-print">
        <button onclick="window.print()" class="action-btn primary">
            <i class="fas fa-print"></i> Print
        </button>
        <button onclick="downloadPDF()" id="downloadBtn" class="action-btn download">
            <i class="fas fa-file-pdf"></i> Download PDF
        </button>
        <a href="my_certificates.php" class="action-btn secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    <!-- Certificate -->
    <div class="certificate-wrapper">
        <div class="certificate" id="certificateEl">

            <!-- Corner Flourishes -->
            <div class="corner tl">
                <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5 5 L5 30 Q5 5 30 5 Z" fill="<?php echo $primaryColor; ?>" opacity="0.15" />
                    <path d="M8 8 L8 50 Q12 12 50 8 Z" fill="none" stroke="<?php echo $primaryColor; ?>"
                        stroke-width="1" opacity="0.4" />
                    <path d="M5 5 Q5 45 20 60" fill="none" stroke="<?php echo $accentColor; ?>" stroke-width="0.5"
                        opacity="0.3" />
                    <circle cx="12" cy="12" r="3" fill="<?php echo $primaryColor; ?>" opacity="0.3" />
                </svg>
            </div>
            <div class="corner tr">
                <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5 5 L5 30 Q5 5 30 5 Z" fill="<?php echo $primaryColor; ?>" opacity="0.15" />
                    <path d="M8 8 L8 50 Q12 12 50 8 Z" fill="none" stroke="<?php echo $primaryColor; ?>"
                        stroke-width="1" opacity="0.4" />
                    <path d="M5 5 Q5 45 20 60" fill="none" stroke="<?php echo $accentColor; ?>" stroke-width="0.5"
                        opacity="0.3" />
                    <circle cx="12" cy="12" r="3" fill="<?php echo $primaryColor; ?>" opacity="0.3" />
                </svg>
            </div>
            <div class="corner bl">
                <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5 5 L5 30 Q5 5 30 5 Z" fill="<?php echo $primaryColor; ?>" opacity="0.15" />
                    <path d="M8 8 L8 50 Q12 12 50 8 Z" fill="none" stroke="<?php echo $primaryColor; ?>"
                        stroke-width="1" opacity="0.4" />
                    <path d="M5 5 Q5 45 20 60" fill="none" stroke="<?php echo $accentColor; ?>" stroke-width="0.5"
                        opacity="0.3" />
                    <circle cx="12" cy="12" r="3" fill="<?php echo $primaryColor; ?>" opacity="0.3" />
                </svg>
            </div>
            <div class="corner br">
                <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5 5 L5 30 Q5 5 30 5 Z" fill="<?php echo $primaryColor; ?>" opacity="0.15" />
                    <path d="M8 8 L8 50 Q12 12 50 8 Z" fill="none" stroke="<?php echo $primaryColor; ?>"
                        stroke-width="1" opacity="0.4" />
                    <path d="M5 5 Q5 45 20 60" fill="none" stroke="<?php echo $accentColor; ?>" stroke-width="0.5"
                        opacity="0.3" />
                    <circle cx="12" cy="12" r="3" fill="<?php echo $primaryColor; ?>" opacity="0.3" />
                </svg>
            </div>

            <!-- Header -->
            <div class="cert-header">
                <?php if ($orgName): ?>
                    <div class="org-name"><?php echo htmlspecialchars($orgName); ?></div>
                <?php endif; ?>
                <h1 class="cert-title">
                    <?php echo htmlspecialchars($settings['certificate_title'] ?? 'Certificate of Completion'); ?>
                </h1>
                <div class="cert-subtitle">
                    <?php echo htmlspecialchars($settings['certificate_subtitle'] ?? 'Awarded for Successful Course Completion'); ?>
                </div>
                <div class="divider">
                    <span class="line"></span>
                    <span class="diamond"></span>
                    <span class="line"></span>
                </div>
            </div>

            <!-- Body -->
            <div class="cert-body">
                <div class="cert-preamble">This is to certify that</div>

                <div class="cert-student-name">
                    <?php echo htmlspecialchars($certificate['student_name']); ?>
                </div>

                <div class="cert-body-text">
                    <?php echo htmlspecialchars($settings['body_text'] ?? 'has successfully completed the course requirements and demonstrated proficiency in'); ?>
                </div>

                <?php if ($showDetails): ?>
                    <div class="course-box">
                        <div class="course-name">
                            <?php echo htmlspecialchars($certificate['course_title']); ?>
                        </div>
                        <div class="course-meta">
                            <?php if ($certificate['course_category']): ?>
                                <?php echo htmlspecialchars($certificate['course_category']); ?>
                            <?php endif; ?>
                            <?php if ($certificate['course_level']): ?>
                                &bull; <?php echo htmlspecialchars(ucfirst($certificate['course_level'])); ?>
                            <?php endif; ?>
                            <?php if ($showDate && $certificate['completion_date']): ?>
                                &bull; Completed <?php echo date('F j, Y', strtotime($certificate['completion_date'])); ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($settings['footer_text']): ?>
                    <div class="cert-footer-text">
                        <?php echo htmlspecialchars($settings['footer_text']); ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Signatures -->
            <div class="signature-row">
                <?php if (!empty($signatures)): ?>
                    <?php foreach ($signatures as $sig): ?>
                        <div class="sig-item">
                            <?php if ($sig['signature_image']): ?>
                                <img src="../uploads/certificates/signatures/<?php echo htmlspecialchars($sig['signature_image']); ?>"
                                    alt="Signature">
                            <?php endif; ?>
                            <div class="sig-line"></div>
                            <div class="sig-name"><?php echo htmlspecialchars($sig['name']); ?></div>
                            <div class="sig-title"><?php echo htmlspecialchars($sig['title']); ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php elseif ($instructor_name): ?>
                    <div class="sig-item">
                        <div class="sig-line"></div>
                        <div class="sig-name"><?php echo htmlspecialchars($instructor_name); ?></div>
                        <div class="sig-title">Course Instructor</div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Footer with QR & Meta -->
            <div class="cert-footer">
                <div class="cert-meta">
                    <?php if ($showCertNum): ?>
                        <div><strong>Certificate #:</strong> <?php echo htmlspecialchars($certificate_number); ?></div>
                    <?php endif; ?>
                    <div><strong>Issued:</strong> <?php echo date('F j, Y', strtotime($certificate['issue_date'])); ?>
                    </div>
                    <div><strong>Verification:</strong> <?php echo htmlspecialchars($verification_code); ?></div>
                </div>
                <?php if ($showQR): ?>
                    <div class="qr-container" id="qrContainer">
                        <div class="qr-label">Scan to verify</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // ====== QR Code Generation ======
        <?php if ($showQR): ?>
                (function () {
                    try {
                        var qr = qrcode(0, 'M');
                        qr.addData(<?php echo json_encode($verifyUrl); ?>);
                        qr.make();
                        var container = document.getElementById('qrContainer');
                        if (container) {
                            var img = document.createElement('img');
                            img.src = qr.createDataURL(4, 0);
                            img.alt = 'QR Verification Code';
                            container.insertBefore(img, container.firstChild);
                        }
                    } catch (e) {
                        console.warn('QR generation skipped:', e);
                    }
                })();
        <?php endif; ?>

        // ====== PDF Download ======
        function downloadPDF() {
            var btn = document.getElementById('downloadBtn');
            var originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating...';

            var el = document.getElementById('certificateEl');

            html2canvas(el, {
                scale: 2,
                useCORS: true,
                allowTaint: true,
                backgroundColor: '<?php echo $bgColor; ?>',
                logging: false
            }).then(function (canvas) {
                var { jsPDF } = window.jspdf;
                var pdf = new jsPDF({
                    orientation: 'landscape',
                    unit: 'mm',
                    format: 'a4'
                });

                var pageWidth = pdf.internal.pageSize.getWidth();
                var pageHeight = pdf.internal.pageSize.getHeight();
                var imgRatio = canvas.width / canvas.height;
                var pdfRatio = pageWidth / pageHeight;
                var imgWidth, imgHeight, offsetX, offsetY;

                if (imgRatio > pdfRatio) {
                    imgWidth = pageWidth;
                    imgHeight = pageWidth / imgRatio;
                    offsetX = 0;
                    offsetY = (pageHeight - imgHeight) / 2;
                } else {
                    imgHeight = pageHeight;
                    imgWidth = pageHeight * imgRatio;
                    offsetX = (pageWidth - imgWidth) / 2;
                    offsetY = 0;
                }

                var imgData = canvas.toDataURL('image/jpeg', 0.95);
                pdf.addImage(imgData, 'JPEG', offsetX, offsetY, imgWidth, imgHeight);

                var filename = 'Certificate_' + <?php echo json_encode(preg_replace('/[^a-zA-Z0-9]/', '_', $certificate['course_title'])); ?> + '.pdf';
                pdf.save(filename);

                btn.disabled = false;
                btn.innerHTML = originalText;

                // Track download
                fetch('<?php echo $basePath; ?>certificates/track_download.php?cert_id=<?php echo (int) $certificate['id']; ?>', { method: 'POST' }).catch(function () { });
            }).catch(function (err) {
                console.error('PDF error:', err);
                btn.disabled = false;
                btn.innerHTML = originalText;
                alert('Error generating PDF. Please try the Print option instead.');
            });
        }

        // Auto-print if requested
        if (window.location.search.includes('print=1')) {
            window.onload = function () {
                setTimeout(function () { window.print(); }, 500);
            };
        }
    </script>
</body>

</html>