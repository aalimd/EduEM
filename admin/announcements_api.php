<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once '../bootstrap.php';
requireLoginAndRole('admin');

require_once '../includes/services/announcement_service.php';
require_once __DIR__ . '/control_center/api_helpers.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$requestMethod = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
if (!in_array($requestMethod, ['GET', 'POST'], true)) {
    ccApiError('Method not allowed', 405);
}

$service = new AnnouncementService();
$action = trim((string) ($requestMethod === 'POST' ? ($_POST['action'] ?? '') : ($_GET['action'] ?? '')));
if ($action === '') {
    ccApiError('Missing action parameter', 400);
}

if ($requestMethod === 'GET') {
    if ($action !== 'announcements_overview') {
        ccApiError('Unsupported action', 400);
    }

    $filters = [
        'bucket' => ccApiReadString('bucket', 'active', false),
        'placement' => ccApiReadString('placement', '', false),
        'type' => ccApiReadString('type', '', false),
        'language' => ccApiReadString('language', '', false),
        'search' => ccApiReadString('search', '', false),
    ];
    $limit = ccApiReadInt('limit', 200, 1, 500);

    ccApiSuccess([
        'overview' => $service->getOverview($filters, $limit),
        'placement_options' => $service->getPlacementOptions(),
        'type_options' => $service->getTypeOptions(),
        'style_options' => $service->getStyleOptions(),
        'dismiss_options' => $service->getDismissModeOptions(),
        'icon_options' => $service->getIconOptions(),
        'allowed_external_domains' => $service->getAllowedExternalDomains(),
    ]);
}

requireCSRFToken();

$adminId = (int) ($_SESSION['user_id'] ?? 0);
if ($adminId <= 0) {
    ccApiError('Unauthorized user context', 401);
}
$idempotencyKey = ccApiIdempotencyKey(true);

if ($action === 'announcement_create') {
    $result = $service->createAnnouncement($_POST, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to create announcement.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'announcement_update') {
    $announcementId = (int) ($_POST['announcement_id'] ?? 0);
    if ($announcementId <= 0) {
        ccApiError('announcement_id is required', 400);
    }

    $result = $service->updateAnnouncement($announcementId, $_POST, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to update announcement.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'announcement_publish') {
    $announcementId = (int) ($_POST['announcement_id'] ?? 0);
    $targetStatus = ccApiReadString('target_status', 'published', true);
    $expectedUpdatedAt = ccApiReadString('expected_updated_at', '', true);
    $result = $service->setAnnouncementStatus($announcementId, $targetStatus, $adminId, $idempotencyKey, $expectedUpdatedAt);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to update announcement status.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'announcement_archive') {
    $announcementId = (int) ($_POST['announcement_id'] ?? 0);
    $expectedUpdatedAt = ccApiReadString('expected_updated_at', '', true);
    $result = $service->setAnnouncementStatus($announcementId, 'archived', $adminId, $idempotencyKey, $expectedUpdatedAt);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to archive announcement.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'announcement_duplicate') {
    $announcementId = (int) ($_POST['announcement_id'] ?? 0);
    $result = $service->duplicateAnnouncement($announcementId, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to duplicate announcement.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'announcement_delete') {
    $announcementId = (int) ($_POST['announcement_id'] ?? 0);
    $expectedUpdatedAt = ccApiReadString('expected_updated_at', '', true);
    $result = $service->deleteAnnouncement($announcementId, $adminId, $idempotencyKey, $expectedUpdatedAt);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to delete announcement.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'announcement_reorder') {
    $announcementId = (int) ($_POST['announcement_id'] ?? 0);
    $placementKey = ccApiReadString('placement_key', '', true);
    $direction = ccApiReadString('direction', '', true);
    $result = $service->reorderAnnouncement($announcementId, $placementKey, $direction, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to reorder announcement.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

ccApiError('Unsupported action', 400);
