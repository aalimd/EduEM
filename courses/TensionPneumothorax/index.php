<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Tension Pneumothorax — "Pulse" design prototype (v2)
 * Self-contained editorial reader: no shared shell CSS/JS dependencies.
 * Approval pending — delete this folder to remove entirely.
 */

require_once __DIR__ . '/../../includes/course_auth.php';
require_once __DIR__ . '/content.php';

header('Content-Type: text/html; charset=utf-8');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');

$cspNonce = base64_encode(random_bytes(16));
$cspHeader = "default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; "
    . "script-src 'self' 'nonce-{$cspNonce}'; object-src 'none'; img-src 'self' data: https:; "
    . "style-src 'self' 'unsafe-inline'; font-src 'self'; connect-src 'self'";
header('Content-Security-Policy: ' . $cspHeader);

$courseId = (int) ($course_id ?? 0);
$csrfToken = function_exists('generateCSRFToken') ? generateCSRFToken() : '';
$appBase = rtrim((string) (function_exists('getBasePath') ? getBasePath() : ''), '/');
?><!DOCTYPE html>
<html lang="en" data-theme="dark" data-app-base="<?= htmlspecialchars($appBase, ENT_QUOTES) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="csrf-token" content="<?= htmlspecialchars($csrfToken, ENT_QUOTES) ?>">
<meta name="course-id" content="<?= $courseId ?>">
<title>Tension Pneumothorax — Pulse Reader</title>
<?php if (function_exists('renderFaviconTags')) { renderFaviconTags(); } ?>
<link rel="stylesheet" href="pulse.css">
</head>
<body data-pl data-stage="tension">

<nav class="pl-spine" aria-label="Chapters">
    <div class="pl-spine__track"><div class="pl-spine__fill" id="plFill"></div></div>
    <?php foreach ($spineLabels as $sid => $label): ?>
        <button type="button" class="pl-spine__dot" data-pl-jump="<?= $sid ?>"
            title="<?= htmlspecialchars($label) ?>"><?= htmlspecialchars(substr($sid, 2)) ?></button>
    <?php endforeach; ?>
</nav>

<header class="pl-top">
    <span class="pl-top__brand"><b>PULSE</b> · EM Edu Reader</span>
    <nav class="pl-top__actions">
        <a class="pl-btn" href="<?= htmlspecialchars($appBase) ?>/student/courses.php">Exit</a>
        <button type="button" class="pl-btn" id="plThemeBtn" aria-label="Toggle theme">◐ Theme</button>
    </nav>
</header>

<section class="pl-hero">
    <p class="pl-hero__kicker">Emergency Medicine · Chapter Protocol</p>
    <h1>The diagnosis you make<br>with your <em>hands.</em></h1>
    <p class="pl-hero__lede">
        Tension pneumothorax kills by pressure, not by air loss. Imaging waits; the patient doesn't.
        Eleven chapters: physiology, recognition, one decisive needle, and everything in the ten minutes after.
    </p>
    <div class="pl-hero__meta">
        <span><b><?= count($chapters) ?></b> chapters</span>
        <span><b>~18</b> min read</span>
        <span><b>02</b> interactive labs</span>
        <span><b><?= count($quiz) ?></b> exam questions</span>
        <span><b>ATLS 10th</b> aligned</span>
    </div>

    <aside class="pl-vitals" id="plVitals">
        <div class="pl-vitals__head"><span class="pl-vitals__beat"></span> Bedside Monitor</div>
        <svg class="pl-vitals__wave" viewBox="0 0 220 34" preserveAspectRatio="none" aria-hidden="true">
            <path class="pl-wavepath" id="plWave" d=""></path>
        </svg>
        <div class="pl-vitals__grid">
            <div class="pl-vital"><small>HR bpm</small><strong id="vHr">132</strong></div>
            <div class="pl-vital"><small>BP mmHg</small><strong id="vBp">82/58</strong></div>
            <div class="pl-vital"><small>SpO₂ %</small><strong id="vSp">91</strong></div>
            <div class="pl-vital"><small>RR /min</small><strong id="vRr">30</strong></div>
        </div>
        <div class="pl-vitals__status" id="vStatus">TENSION PHYSIOLOGY</div>
    </aside>
</section>

<?php foreach ($chapters as $ch): ?>
<section class="pl-chapter pl-rv" id="<?= $ch['id'] ?>">
    <div class="pl-chapter__head">
        <span class="pl-chapter__num"><?= $ch['n'] ?></span>
        <div class="pl-chapter__title"><h2><?= $ch['title'] ?></h2><p><?= $ch['kicker'] ?></p></div>
    </div>
    <div class="pl-prose">
        <?= $ch['html'] ?>
        <?php if ($ch['id'] === 'ch11'): ?>
        <div class="pl-cards">
            <?php foreach ($cards as $c): ?>
            <div class="pl-card" role="button" tabindex="0" aria-pressed="false">
                <div class="pl-card__inner">
                    <div class="pl-card__face"><small>Prompt</small><p><?= htmlspecialchars($c[0]) ?></p></div>
                    <div class="pl-card__face pl-card__face--back"><small>Answer</small><p><?= htmlspecialchars($c[1]) ?></p></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php endforeach; ?>

<section class="pl-chapter pl-rv" id="quiz">
    <div class="pl-chapter__head">
        <span class="pl-chapter__num">✓</span>
        <div class="pl-chapter__title"><h2>Knowledge check</h2><p><?= str_pad((string) count($quiz), 2, '0', STR_PAD_LEFT) ?> questions</p></div>
    </div>
    <div class="pl-prose pl-quiz">
        <?php foreach ($quiz as $qi => $q): ?>
        <article class="pl-q" data-ans="<?= $q['ans'] ?>">
            <h3><?= ($qi + 1) . '. ' . htmlspecialchars($q['q']) ?></h3>
            <div class="pl-q__opts">
                <?php foreach ($q['opts'] as $oi => $opt): ?>
                <button type="button" class="pl-opt" data-oi="<?= $oi ?>"><em><?= chr(65 + $oi) ?></em><span><?= htmlspecialchars($opt) ?></span></button>
                <?php endforeach; ?>
            </div>
            <p class="pl-q__why"><?= htmlspecialchars($q['why']) ?></p>
        </article>
        <?php endforeach; ?>
    </div>
</section>

<footer class="pl-finish pl-rv">
    <h2>Chapter complete.</h2>
    <p>Record completion to sync progress, unlock Quick Review, and make the certificate available when supported.</p>
    <?php if ($courseId > 0): ?>
        <button type="button" class="pl-complete" id="plComplete">Record completion</button>
    <?php else: ?>
        <span class="pl-preview-note">PREVIEW BUILD — course record pending registration</span>
    <?php endif; ?>
</footer>

<script nonce="<?= $cspNonce ?>" src="pulse.js"></script>
</body>
</html>
