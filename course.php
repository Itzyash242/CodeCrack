<?php
require_once __DIR__ . '/config/db.php';
$user = current_user();
$cid = (int)($_GET['id'] ?? 0);
$db = pdo();

$cStmt = $db->prepare('SELECT * FROM courses WHERE id = ?');
$cStmt->execute([$cid]);
$course = $cStmt->fetch();
if (!$course) {
    require __DIR__ . '/404.php';
    exit;
}

$lStmt = $db->prepare('SELECT * FROM lessons WHERE course_id = ? ORDER BY position ASC, id ASC');
$lStmt->execute([$cid]);
$lessons = $lStmt->fetchAll();

$totalMin = 0;
foreach ($lessons as $l) $totalMin += (int)$l['minutes'];

$enrolled = false;
$done = [];
$examPassed = false;
if ($user) {
    $uid = (int)$user['uid'];
    $eStmt = $db->prepare('SELECT id FROM enrollments WHERE uid = ? AND course_id = ?');
    $eStmt->execute([$uid, $cid]);
    $enrolled = (bool)$eStmt->fetch();

    if ($enrolled) {
        $pStmt = $db->prepare('SELECT p.lesson_id FROM progress p INNER JOIN lessons l ON l.id = p.lesson_id WHERE p.uid = ? AND l.course_id = ?');
        $pStmt->execute([$uid, $cid]);
        foreach ($pStmt->fetchAll() as $p) $done[(int)$p['lesson_id']] = true;

        $exStmt = $db->prepare('SELECT 1 FROM exam_attempts WHERE uid = ? AND course_id = ? AND passed = 1 LIMIT 1');
        $exStmt->execute([$uid, $cid]);
        $examPassed = (bool)$exStmt->fetch();
    }
}

$doneCount = count($done);
$pct = pct_of($doneCount, count($lessons));
$complete = $enrolled && count($lessons) > 0 && $doneCount >= count($lessons);

$nextId = null;
foreach ($lessons as $l) {
    if (empty($done[(int)$l['id']])) { $nextId = (int)$l['id']; break; }
}
$firstId = !empty($lessons) ? (int)$lessons[0]['id'] : 0;
$hours = round($totalMin / 60, 1);

$pageTitle = $course['title'];
$pageDesc = $course['description'];
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="wrap">
    <p class="crumbs"><a href="courses.php">Courses</a> / <?= e($course['title']) ?></p>
    <div class="course-layout">
      <div>
        <p class="tag"><?= e($course['level']) ?> &middot; <?= e($course['duration']) ?></p>
        <h1><?= e($course['title']) ?></h1>
        <p class="lead"><?= e($course['description']) ?></p>
        <h2>About this course</h2>
        <p><?= e($course['overview']) ?></p>
        <h2 id="lessons">Lessons</h2>
        <div class="panel">
          <ol class="lessons">
            <?php foreach ($lessons as $l): ?>
              <?php $lid = (int)$l['id']; $isDone = !empty($done[$lid]); ?>
              <li class="<?= $isDone ? 'done' : '' ?>">
                <span>
                  <span class="num"><?= (int)$l['position'] ?>.</span>
                  <?php if ($enrolled): ?>
                    <a class="ltitle" href="lesson.php?id=<?= $lid ?>"><?= e($l['title']) ?></a>
                  <?php else: ?>
                    <span class="ltitle"><?= e($l['title']) ?></span>
                  <?php endif; ?>
                  <span class="muted"> &middot; <?= (int)$l['minutes'] ?> min</span>
                  <?php if (!empty($l['summary'])): ?>
                    <small class="muted lsum"><?= e($l['summary']) ?></small>
                  <?php endif; ?>
                </span>
                <?php if ($enrolled): ?>
                  <form method="post" action="progress.php" class="inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="course_id" value="<?= $cid ?>">
                    <input type="hidden" name="lesson_id" value="<?= $lid ?>">
                    <button class="btn btn-sm <?= $isDone ? 'btn-ghost' : '' ?>" type="submit"><?= $isDone ? 'Completed &#10003;' : 'Mark complete' ?></button>
                  </form>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ol>
        </div>
      </div>

      <aside class="panel stack">
        <h3>Course summary</h3>
        <p class="muted" style="margin:0"><?= count($lessons) ?> lessons &middot; 10-question final exam &middot; about <?= $hours ?> hours</p>
        <?php if ($enrolled): ?>
          <div>
            <strong><?= $pct ?>% complete</strong>
            <?= progress_bar($pct) ?>
            <small class="muted"><?= $doneCount ?> of <?= count($lessons) ?> lessons done</small>
          </div>
          <?php if ($complete): ?>
            <?php if ($examPassed): ?>
              <a class="btn" href="certificate.php?course=<?= $cid ?>">View certificate</a>
            <?php else: ?>
              <a class="btn" href="exam.php?course=<?= $cid ?>">Take final exam (10 MCQ)</a>
            <?php endif; ?>
            <a class="btn btn-ghost" href="lesson.php?id=<?= $firstId ?>">Review from lesson 1</a>
          <?php elseif ($nextId): ?>
            <a class="btn" href="lesson.php?id=<?= $nextId ?>"><?= $doneCount ? 'Continue learning' : 'Start course' ?> &rarr;</a>
          <?php endif; ?>
          <form method="post" action="unenroll.php" data-confirm="Leave this course? Your progress for it will be removed.">
            <?= csrf_field() ?>
            <input type="hidden" name="course_id" value="<?= $cid ?>">
            <button class="btn btn-danger" type="submit">Unenroll</button>
          </form>
        <?php elseif ($user): ?>
          <form method="post" action="enroll.php">
            <?= csrf_field() ?>
            <input type="hidden" name="course_id" value="<?= $cid ?>">
            <button class="btn" type="submit">Enroll for free</button>
          </form>
        <?php else: ?>
          <a class="btn" href="login.php">Log in to enroll</a>
          <p class="muted" style="margin:0">Enroll to open the lessons, practice tasks and quick checks.</p>
          <p class="muted" style="margin:0">New here? <a href="reg.php">Create a free account</a></p>
        <?php endif; ?>
      </aside>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
