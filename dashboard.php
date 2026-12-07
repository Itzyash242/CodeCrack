<?php
require_once __DIR__ . '/config/db.php';
$user = require_login();
$uid = (int)$user['uid'];
$db = pdo();

$enrStmt = $db->prepare(
    'SELECT c.*, e.created_at AS enrolled_at,
            (SELECT COUNT(*) FROM lessons l WHERE l.course_id = c.id) AS total_lessons,
            (SELECT COUNT(*) FROM progress p INNER JOIN lessons l2 ON l2.id = p.lesson_id WHERE p.uid = ? AND l2.course_id = c.id) AS done_lessons,
            EXISTS(SELECT 1 FROM exam_attempts ea WHERE ea.uid = ? AND ea.course_id = c.id AND ea.passed = 1) AS exam_passed,
            (SELECT l3.id FROM lessons l3 WHERE l3.course_id = c.id ORDER BY l3.position ASC, l3.id ASC LIMIT 1) AS first_id,
            (SELECT l4.id FROM lessons l4 WHERE l4.course_id = c.id AND NOT EXISTS (SELECT 1 FROM progress p2 WHERE p2.uid = ? AND p2.lesson_id = l4.id) ORDER BY l4.position ASC, l4.id ASC LIMIT 1) AS next_id
     FROM enrollments e
     INNER JOIN courses c ON c.id = e.course_id
     WHERE e.uid = ?
     ORDER BY e.created_at DESC, e.id DESC'
);
$enrStmt->execute([$uid, $uid, $uid, $uid]);
$courses = $enrStmt->fetchAll();

$sumTotal = 0;
$sumDone = 0;
$finished = 0;
foreach ($courses as $r) {
    $t = (int)$r['total_lessons'];
    $d = (int)$r['done_lessons'];
    $sumTotal += $t;
    $sumDone += $d;
    if ($t > 0 && $d >= $t) $finished++;
}
$overall = pct_of($sumDone, $sumTotal);

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="wrap">
    <h1>Welcome back, <?= e($user['uname']) ?></h1>
    <p class="lead">Signed in as <?= e($user['uemail']) ?></p>

    <div class="grid3 stats" style="margin:24px 0 40px">
      <div class="panel stat"><strong><?= count($courses) ?></strong><span>Courses enrolled</span></div>
      <div class="panel stat"><strong><?= $sumDone ?></strong><span>Lessons completed</span></div>
      <div class="panel stat"><strong><?= $finished ?></strong><span>Courses finished (<?= $overall ?>% overall)</span></div>
    </div>

    <h2>My courses</h2>
    <?php if (!$courses): ?>
      <div class="panel">
        <p>You have not enrolled in any course yet.</p>
        <a class="btn" href="courses.php">Browse courses</a>
      </div>
    <?php else: ?>
      <div class="grid3">
        <?php foreach ($courses as $r): ?>
          <?php
            $cid = (int)$r['id'];
            $t = (int)$r['total_lessons'];
            $d = (int)$r['done_lessons'];
            $pct = pct_of($d, $t);
            $targetLesson = (int)($r['next_id'] ?: $r['first_id'] ?: 0);
          ?>
          <article class="panel hover">
            <p class="tag"><?= e($r['level']) ?> &middot; <?= e($r['duration']) ?></p>
            <h3><a href="course.php?id=<?= $cid ?>"><?= e($r['title']) ?></a></h3>
            <?= progress_bar($pct) ?>
            <p class="muted"><?= $d ?> of <?= $t ?> lessons &middot; <?= $pct ?>%<br>Enrolled on <?= e(fmt_dmy((string)$r['enrolled_at'])) ?></p>
            <?php if ($pct >= 100): ?>
              <?php if (!empty($r['exam_passed'])): ?>
                <a class="btn btn-sm" href="certificate.php?course=<?= $cid ?>">View certificate</a>
              <?php else: ?>
                <a class="btn btn-sm" href="exam.php?course=<?= $cid ?>">Take final exam (10 MCQ)</a>
              <?php endif; ?>
              <a class="btn btn-sm btn-ghost" href="lesson.php?id=<?= (int)$r['first_id'] ?>">Review</a>
            <?php else: ?>
              <a class="btn btn-sm" href="lesson.php?id=<?= $targetLesson ?>"><?= $pct > 0 ? 'Continue' : 'Start course' ?> &rarr;</a>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
