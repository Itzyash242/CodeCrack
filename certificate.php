<?php
require_once __DIR__ . '/config/db.php';
$user = require_login();
$uid = (int)$user['uid'];
$cid = (int)($_GET['course'] ?? 0);
$db = pdo();

$cStmt = $db->prepare('SELECT * FROM courses WHERE id = ?');
$cStmt->execute([$cid]);
$course = $cStmt->fetch();
if (!$course) {
    require __DIR__ . '/404.php';
    exit;
}

$lStmt = $db->prepare('SELECT minutes FROM lessons WHERE course_id = ?');
$lStmt->execute([$cid]);
$lessonRows = $lStmt->fetchAll();
$totalLessons = count($lessonRows);
$totalMin = 0;
foreach ($lessonRows as $lr) $totalMin += (int)$lr['minutes'];

$dStmt = $db->prepare('SELECT COUNT(*) FROM progress p INNER JOIN lessons l ON l.id = p.lesson_id WHERE p.uid = ? AND l.course_id = ?');
$dStmt->execute([$uid, $cid]);
$doneLessons = (int)$dStmt->fetchColumn();

if ($totalLessons <= 0 || $doneLessons < $totalLessons) {
    flash('info', 'Finish every lesson of this course to unlock the final exam.');
    header('Location: course.php?id=' . $cid . '#lessons');
    exit;
}

$passStmt = $db->prepare('SELECT * FROM exam_attempts WHERE uid = ? AND course_id = ? AND passed = 1 ORDER BY id ASC LIMIT 1');
$passStmt->execute([$uid, $cid]);
$pass = $passStmt->fetch();

if (!$pass) {
    flash('info', 'Pass the final exam (' . PASS_MARK . ' / 10) to unlock your certificate.');
    header('Location: exam.php?course=' . $cid);
    exit;
}

$bestStmt = $db->prepare('SELECT MAX(score) AS best_score, MAX(total) AS total_q FROM exam_attempts WHERE uid = ? AND course_id = ?');
$bestStmt->execute([$uid, $cid]);
$bestRow = $bestStmt->fetch();
$bestScore = (int)($bestRow['best_score'] ?? $pass['score']);
$totalQ = (int)($bestRow['total_q'] ?? $pass['total']);
$ts = (string)$pass['attempted_at'];
$hours = round($totalMin / 60, 1);
$serial = 'CC-' . str_pad((string)$uid, 4, '0', STR_PAD_LEFT) . '-' . str_pad((string)$cid, 2, '0', STR_PAD_LEFT) . '-' . fmt_ymd($ts);

$pageTitle = 'Certificate - ' . $course['title'];
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="wrap">
    <div class="cert" id="certificate">
      <div class="cert-banner">
        <p class="cert-bt">COURSE<br>CERTIFICATE</p>
        <svg class="cert-seal" viewBox="0 0 300 300" aria-hidden="true">
          <defs><path id="sealArc" d="M150 150 m-122 0 a122 122 0 1 1 244 0 a122 122 0 1 1 -244 0"/></defs>
          <circle cx="150" cy="150" r="146" fill="#ECEDEF" stroke="#333" stroke-width="3"/>
          <circle cx="150" cy="150" r="104" fill="none" stroke="#333" stroke-width="2"/>
          <text font-family="Georgia,serif" font-size="15.5" letter-spacing="1.5" fill="#333">
            <textPath href="#sealArc" textLength="758" lengthAdjust="spacing">CODECRACK &#183; COURSE CERTIFICATE &#183; CODECRACK &#183; COURSE CERTIFICATE &#183; </textPath>
          </text>
          <text x="150" y="140" text-anchor="middle" font-family="monospace" font-size="38" font-weight="700" fill="#3B4CCA">&lt;/&gt;</text>
          <text x="150" y="186" text-anchor="middle" font-family="Sora,Inter,sans-serif" font-size="25" font-weight="700" fill="#101828">CodeCrack</text>
        </svg>
      </div>
      <p class="cert-brand"><span class="mark">&lt;/&gt;</span> <?= e(SITE_NAME) ?></p>
      <p class="cert-date"><?= e(fmt_dlong($ts)) ?></p>
      <h1 class="cert-name"><?= e($user['uname']) ?></h1>
      <p class="cert-small cert-has">has successfully completed</p>
      <h2 class="cert-course"><?= e($course['title']) ?></h2>
      <p class="cert-small cert-desc">an online course offered by <?= e(SITE_NAME) ?>, with <?= $totalLessons ?> lessons and a final exam</p>
      <p class="cert-small cert-meta"><?= e($course['level']) ?> &middot; <?= $hours ?> hours &middot; Final exam score: <?= $bestScore ?> / <?= $totalQ ?> (<?= pct_of($bestScore, $totalQ) ?>%)</p>
      <div class="cert-sigbox">
        <span class="cert-sign"><?= e(AUTHOR) ?></span>
        <i></i>
        <strong class="cert-author"><?= e(AUTHOR) ?></strong>
        <span class="cert-role">Course Author &amp; Founder, <?= e(SITE_NAME) ?></span>
      </div>
      <div class="cert-foot">
        <p class="cert-serial">Certificate ID: <?= e($serial) ?></p>
        <p><?= e(SITE_NAME) ?> has confirmed the completion of this course by the individual named above.</p>
      </div>
    </div>

    <div class="actions no-print" style="justify-content:center">
      <button class="btn" type="button" data-download-cert>Download certificate (PNG)</button>
      <button class="btn btn-ghost" type="button" data-print>Print or save as PDF</button>
      <a class="btn btn-ghost" href="dashboard.php">Back to dashboard</a>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
