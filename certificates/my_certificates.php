<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * My Certificates - Modern Premium Redesign
 * Display certificates with golden theme
 */

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/certificate_functions.php';
require_once __DIR__ . '/../includes/csrf.php';

$csrfToken = generateCSRFToken();

$pageTitle = 'My Certificates';
$user = getCurrentUser();
requireFullActivation();

// Get user's certificates
$certificates = getUserCertificates($user['id']);

require_once __DIR__ . '/../includes/header.php';
?>

<style>
    .certificates-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 1.5rem;
    }

    /* Page Header */
    .page-header {
        background: linear-gradient(135deg, #F59E0B 0%, #D97706 50%, #B45309 100%);
        border-radius: 1.5rem;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(245, 158, 11, 0.3);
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

    /* Stats Banner */
    .stats-banner {
        background: white;
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .stats-banner .trophy {
        font-size: 3rem;
        color: #F59E0B;
    }

    .stats-banner .count {
        font-size: 3rem;
        font-weight: 700;
        background: linear-gradient(135deg, #F59E0B, #B45309);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Certificate Card */
    .cert-card {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .cert-card:hover {
        border-color: #F59E0B;
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(245, 158, 11, 0.2);
    }

    .cert-preview {
        background: linear-gradient(135deg, #F59E0B 0%, #D97706 50%, #B45309 100%);
        padding: 2rem;
        text-align: center;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .cert-preview::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -30%;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.15) 0%, transparent 70%);
    }

    .cert-icon {
        width: 70px;
        height: 70px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 2rem;
        backdrop-filter: blur(10px);
    }

    .cert-body {
        padding: 1.5rem;
    }

    .cert-detail {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 0;
        border-bottom: 1px solid #F3F4F6;
    }

    .cert-detail:last-child {
        border-bottom: none;
    }

    .cert-detail-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.875rem;
    }

    .cert-detail-icon.date {
        background: #DBEAFE;
        color: #1D4ED8;
    }

    .cert-detail-icon.number {
        background: #F3E8FF;
        color: #7C3AED;
    }

    .cert-detail-icon.downloads {
        background: #D1FAE5;
        color: #059669;
    }

    .cert-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.5rem;
        margin-top: 1rem;
    }

    .btn-download {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.625rem;
        background: linear-gradient(135deg, #10B981, #059669);
        color: white;
        border-radius: 0.75rem;
        font-weight: 600;
        font-size: 0.8rem;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        border: none;
        cursor: pointer;
    }

    .btn-download:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
        color: white;
    }

    .btn-email {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.625rem;
        background: linear-gradient(135deg, #3B82F6, #1D4ED8);
        color: white;
        border-radius: 0.75rem;
        font-weight: 600;
        font-size: 0.8rem;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        border: none;
        cursor: pointer;
    }

    .btn-email:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(59, 130, 246, 0.4);
        color: white;
    }

    .btn-email:disabled,
    .btn-download:disabled {
        opacity: 0.6;
        cursor: wait;
        transform: none;
    }

    .btn-view {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.75rem;
        background: #F3F4F6;
        color: #374151;
        border-radius: 0.75rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-view:hover {
        background: #E5E7EB;
        color: #1F2937;
    }

    .btn-print {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.75rem;
        background: linear-gradient(135deg, #F59E0B, #D97706);
        color: white;
        border-radius: 0.75rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
    }

    .btn-print:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(245, 158, 11, 0.4);
        color: white;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 1.5rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .empty-state-icon {
        width: 100px;
        height: 100px;
        background: #FEF3C7;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2.5rem;
        color: #F59E0B;
    }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        padding: 0.75rem 1.5rem;
        background: linear-gradient(135deg, #F59E0B, #D97706);
        color: white;
        border-radius: 0.75rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
        color: white;
    }

    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem;
        }

        .page-header h1 {
            font-size: 1.5rem;
        }

        .stats-banner {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }

        .stats-banner .count {
            font-size: 2.5rem;
        }

        .cert-preview {
            padding: 1.5rem;
        }

        .cert-icon {
            width: 60px;
            height: 60px;
            font-size: 1.5rem;
        }
    }

    /* Dark Mode Support */
    [data-theme="dark"] .stats-banner,
    [data-theme="dark"] .cert-card,
    [data-theme="dark"] .cert-body,
    [data-theme="dark"] .empty-state {
        background: #1e293b;
    }

    [data-theme="dark"] .empty-state-icon {
        background: rgba(245, 158, 11, 0.15);
    }

    [data-theme="dark"] .cert-detail {
        border-bottom-color: #334155;
    }

    [data-theme="dark"] .btn-view {
        background: #334155;
        color: #e2e8f0;
    }

    [data-theme="dark"] .btn-view:hover {
        background: #475569;
    }
</style>

<div class="certificates-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold"><i class="fas fa-certificate mr-3"></i>My Certificates</h1>
                <p class="text-lg opacity-90 mt-2">View and download your earned certificates</p>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-award text-6xl opacity-30"></i>
            </div>
        </div>
    </div>

    <?php if (empty($certificates)): ?>
        <div class="empty-state">
            <div class="empty-state-icon"><i class="fas fa-certificate"></i></div>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No Certificates Yet</h3>
            <p class="text-gray-500 mb-6">Complete courses to earn certificates!</p>
            <a href="../student/courses.php" class="btn-primary">
                <i class="fas fa-book-open mr-2"></i>Browse Courses
            </a>
        </div>
    <?php else: ?>
        <!-- Stats Banner -->
        <div class="stats-banner">
            <div class="flex items-center gap-4">
                <div class="trophy"><i class="fas fa-trophy"></i></div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Total Certificates Earned</h3>
                    <p class="text-gray-500">Keep learning to earn more!</p>
                </div>
            </div>
            <div class="count"><?php echo count($certificates); ?></div>
        </div>

        <!-- Certificates Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($certificates as $cert): ?>
                <div class="cert-card">
                    <div class="cert-preview">
                        <div class="cert-icon"><i class="fas fa-award"></i></div>
                        <h3 class="text-xl font-bold mb-1"><?php echo htmlspecialchars($cert['course_title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h3>
                        <p class="opacity-90 text-sm"><?php echo htmlspecialchars($cert['course_category'] ?? 'General', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
                    </div>
                    <div class="cert-body">
                        <div class="cert-detail">
                            <div class="cert-detail-icon date"><i class="fas fa-calendar-check"></i></div>
                            <div>
                                <div class="text-xs text-gray-500">Completed</div>
                                <div class="font-semibold text-gray-900">
                                    <?php echo date('M j, Y', strtotime($cert['completion_date'])); ?>
                                </div>
                            </div>
                        </div>
                        <div class="cert-detail">
                            <div class="cert-detail-icon number"><i class="fas fa-hashtag"></i></div>
                            <div>
                                <div class="text-xs text-gray-500">Certificate #</div>
                                <div class="font-mono text-sm text-gray-900">
                                    <?php echo htmlspecialchars($cert['certificate_number'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </div>
                            </div>
                        </div>
                        <?php if ($cert['download_count'] > 0): ?>
                            <div class="cert-detail">
                                <div class="cert-detail-icon downloads"><i class="fas fa-download"></i></div>
                                <div>
                                    <div class="text-xs text-gray-500">Downloads</div>
                                    <div class="font-semibold text-gray-900"><?php echo $cert['download_count']; ?>
                                        time<?php echo $cert['download_count'] > 1 ? 's' : ''; ?></div>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div class="cert-actions">
                            <a href="../certificates/generate.php?cert_id=<?php echo $cert['id']; ?>" target="_blank"
                                class="btn-view">
                                <i class="fas fa-eye mr-1"></i>View
                            </a>
                            <a href="../certificates/generate.php?cert_id=<?php echo $cert['id']; ?>&print=1" target="_blank"
                                class="btn-print">
                                <i class="fas fa-print mr-1"></i>Print
                            </a>
                            <a href="../certificates/generate.php?cert_id=<?php echo $cert['id']; ?>" target="_blank"
                                class="btn-download">
                                <i class="fas fa-file-pdf mr-1"></i>PDF
                            </a>
                            <button onclick="emailCertificate(<?php echo $cert['id']; ?>, this)" class="btn-email">
                                <i class="fas fa-envelope mr-1"></i>Email
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
    function emailCertificate(certId, btn) {
        if (!confirm('Send this certificate to your email?')) return;
        var originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i>Sending...';

        var formData = new FormData();
        formData.append('cert_id', certId);
        formData.append('csrf_token', '<?php echo $csrfToken; ?>');

        fetch('../certificates/email_certificate.php', {
            method: 'POST',
            body: formData
        })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                btn.disabled = false;
                btn.innerHTML = originalText;
                if (data.success) {
                    alert('Certificate sent to your email!');
                } else {
                    alert(data.error || 'Failed to send email.');
                }
            })
            .catch(function () {
                btn.disabled = false;
                btn.innerHTML = originalText;
                alert('Network error. Please try again.');
            });
    }
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>