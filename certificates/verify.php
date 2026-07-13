<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Public Certificate Verification
 * No login required - anyone can verify a certificate
 */

// Minimal bootstrap - we need DB but not full auth
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/certificate_functions.php';
require_once __DIR__ . '/../includes/security.php';

$searchTerm = trim((string) ($_GET['code'] ?? $_POST['code'] ?? ''));
// Cap length to reduce abuse payloads
if (strlen($searchTerm) > 128) {
    $searchTerm = substr($searchTerm, 0, 128);
}
$result = null;
$searched = false;

if ($searchTerm !== '') {
    $clientIP = getClientIP();
    // Rate-limit public certificate lookups (enumeration protection)
    if (!checkRateLimit('cert_verify_' . $clientIP, 30, 300)) {
        http_response_code(429);
        header('Content-Type: text/plain; charset=utf-8');
        exit('Too many verification attempts. Please try again later.');
    }

    $searched = true;
    // Try by certificate number first, then by verification code
    $result = verifyCertificate($searchTerm);
    if (!$result) {
        $result = verifyCertificate('', $searchTerm);
    }
}

$settings = getCertificateSettings();
$primaryColor = sanitizeCssColor($settings['primary_color'] ?? '#1e40af', '#1e40af');
$accentColor = sanitizeCssColor($settings['accent_color'] ?? '#60a5fa', '#60a5fa');
$orgName = $settings['organization_name'] ?? (function_exists('getAppBrandName') ? getAppBrandName() : 'EM Edu Platform');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Certificate -
        <?php echo htmlspecialchars($orgName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
    </title>
    <?php if (function_exists('renderFaviconTags')) { renderFaviconTags(); } ?>

    <link rel="stylesheet" href="../assets/css/site-fonts.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            color: #e2e8f0;
        }

        .container {
            max-width: 640px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        /* Header */
        .verify-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .shield-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg,
                    <?php echo $primaryColor; ?>
                    ,
                    <?php echo $accentColor; ?>
                );
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 32px;
            color: white;
            box-shadow: 0 8px 30px rgba(59, 130, 246, 0.3);
        }

        .verify-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            color: white;
            margin-bottom: 8px;
        }

        .verify-header p {
            color: #94a3b8;
            font-size: 15px;
        }

        .org-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.08);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            color: #94a3b8;
            margin-top: 12px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* Search Form */
        .search-card {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 28px;
            backdrop-filter: blur(10px);
            margin-bottom: 24px;
        }

        .search-card label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #94a3b8;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .input-group {
            display: flex;
            gap: 10px;
        }

        .input-group input {
            flex: 1;
            padding: 14px 18px;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 10px;
            color: white;
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            outline: none;
            transition: border-color 0.3s;
        }

        .input-group input:focus {
            border-color:
                <?php echo $accentColor; ?>
            ;
            box-shadow: 0 0 0 3px
                <?php echo $accentColor; ?>
                33;
        }

        .input-group input::placeholder {
            color: #64748b;
        }

        .input-group button {
            padding: 14px 24px;
            background: linear-gradient(135deg,
                    <?php echo $primaryColor; ?>
                    ,
                    <?php echo $accentColor; ?>
                );
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.3s;
        }

        .input-group button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
        }

        /* Result */
        .result-card {
            border-radius: 16px;
            overflow: hidden;
            animation: slideUp 0.4s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .result-card.valid {
            background: rgba(16, 185, 129, 0.08);
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .result-card.invalid {
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .result-status {
            padding: 24px 28px;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .status-icon {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }

        .valid .status-icon {
            background: rgba(16, 185, 129, 0.2);
            color: #34d399;
        }

        .invalid .status-icon {
            background: rgba(239, 68, 68, 0.2);
            color: #f87171;
        }

        .status-text h3 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .valid .status-text h3 {
            color: #34d399;
        }

        .invalid .status-text h3 {
            color: #f87171;
        }

        .status-text p {
            font-size: 13px;
            color: #94a3b8;
        }

        /* Certificate Details */
        .cert-details {
            padding: 0 28px 24px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            font-size: 14px;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: #94a3b8;
            font-weight: 500;
        }

        .detail-value {
            color: #e2e8f0;
            font-weight: 600;
            text-align: right;
        }

        /* Footer */
        .verify-footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.06);
        }

        .verify-footer p {
            font-size: 12px;
            color: #64748b;
        }

        .verify-footer a {
            color:
                <?php echo $accentColor; ?>
            ;
            text-decoration: none;
        }

        @media (max-width: 480px) {
            .container {
                padding: 24px 16px;
            }

            .search-card {
                padding: 20px;
            }

            .input-group {
                flex-direction: column;
            }

            .input-group button {
                padding: 14px;
            }

            .verify-header h1 {
                font-size: 24px;
            }

            .detail-row {
                flex-direction: column;
                gap: 4px;
            }

            .detail-value {
                text-align: left;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header -->
        <div class="verify-header">
            <div class="shield-icon"><i class="fas fa-shield-alt"></i></div>
            <h1>Certificate Verification</h1>
            <p>Verify the authenticity of a certificate</p>
            <div class="org-badge">
                <i class="fas fa-university"></i>
                <?php echo htmlspecialchars($orgName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
            </div>
        </div>

        <!-- Search -->
        <div class="search-card">
            <form method="get" action="">
                <label for="code">Certificate Number or Verification Code</label>
                <div class="input-group">
                    <input type="text" id="code" name="code" value="<?php echo htmlspecialchars($searchTerm, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                        placeholder="e.g. CERT-0001-000012-20260220-1234" required autofocus>
                    <button type="submit"><i class="fas fa-search"></i> Verify</button>
                </div>
            </form>
        </div>

        <!-- Result -->
        <?php if ($searched): ?>
            <?php if ($result): ?>
                <div class="result-card valid">
                    <div class="result-status">
                        <div class="status-icon"><i class="fas fa-check-circle"></i></div>
                        <div class="status-text">
                            <h3>Certificate Verified</h3>
                            <p>This certificate is authentic and valid</p>
                        </div>
                    </div>
                    <div class="cert-details">
                        <div class="detail-row">
                            <span class="detail-label">Student Name</span>
                            <span class="detail-value">
                                <?php echo htmlspecialchars($result['student_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                            </span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Course</span>
                            <span class="detail-value">
                                <?php echo htmlspecialchars($result['course_title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                            </span>
                        </div>
                        <?php if ($result['course_category']): ?>
                            <div class="detail-row">
                                <span class="detail-label">Category</span>
                                <span class="detail-value">
                                    <?php echo htmlspecialchars($result['course_category'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </span>
                            </div>
                        <?php endif; ?>
                        <div class="detail-row">
                            <span class="detail-label">Completion Date</span>
                            <span class="detail-value">
                                <?php echo date('F j, Y', strtotime($result['completion_date'])); ?>
                            </span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Issue Date</span>
                            <span class="detail-value">
                                <?php echo date('F j, Y', strtotime($result['issue_date'])); ?>
                            </span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Certificate #</span>
                            <span class="detail-value">
                                <?php echo htmlspecialchars($result['certificate_number'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="result-card invalid">
                    <div class="result-status">
                        <div class="status-icon"><i class="fas fa-times-circle"></i></div>
                        <div class="status-text">
                            <h3>Certificate Not Found</h3>
                            <p>No valid certificate matches the provided information</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Footer -->
        <div class="verify-footer">
            <p>&copy;
                <?php echo date('Y'); ?>
                <?php echo htmlspecialchars($orgName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
            </p>
        </div>
    </div>
</body>

</html>
