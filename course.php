<?php
include_once 'dbconfig.php';
$cid = (int)($_GET['id'] ?? 0);
$rows = db_all("SELECT * FROM courses WHERE id=?", 'i', $cid);
if (!$rows) {
    http_response_code(404);
    include '404.php';
    exit;
}
$course = $rows[0];
$page_title = $course['title'];
$page_desc  = $course['description'];

$lessons = db_all("SELECT * FROM lessons WHERE course_id=? ORDER BY position", 'i', $cid);
$total_min = array_sum(array_column($lessons, 'minutes'));
$enrolled = is_logged_in() && is_enrolled($_SESSION['uid'], $cid);
$done = [];
if ($enrolled) {
    foreach (db_all("SELECT lp.lesson_id FROM lesson_progress lp JOIN lessons l ON l.id=lp.lesson_id WHERE lp.uid=? AND l.course_id=?", 'ii', $_SESSION['uid'], $cid) as $r) $done[(int)$r['lesson_id']] = true;
}
$pct = count($lessons) ? (int)round(count($done) / count($lessons) * 100) : 0;
include 'header.php';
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
            <?php foreach ($lessons as $l): $isDone = isset($done[(int)$l['id']]); ?>
              <li class="<?= $isDone ? 'done' : '' ?>">
                <span><span class="num"><?= (int)$l['position'] ?>.</span><span class="ltitle"><?= e($l['title']) ?></span>
                  <span class="muted"> &middot; <?= (int)$l['minutes'] ?> min</span></span>
                <?php if ($enrolled): ?>
                  <form method="POST" action="progress.php">
                    <?= csrf_field() ?>
                    <input type="hidden" name="course_id" value="<?= $cid ?>">
                    <input type="hidden" name="lesson_id" value="<?= (int)$l['id'] ?>">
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
        <p class="muted" style="margin:0"><?= count($lessons) ?> lessons &middot; about <?= round($total_min / 60, 1) ?> hours</p>
        <?php if ($enrolled): ?>
          <div>
            <strong><?= $pct ?>% complete</strong>
            <div class="progress" role="progressbar" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100"><span style="width:<?= $pct ?>%"></span></div>
            <small class="muted"><?= count($done) ?> of <?= count($lessons) ?> lessons done</small>
          </div>
          <form method="POST" action="unenroll.php" data-confirm="Leave this course? Your progress for it will be removed.">
            <?= csrf_field() ?>
            <input type="hidden" name="course_id" value="<?= $cid ?>">
            <button class="btn btn-danger" type="submit">Unenroll</button>
          </form>
        <?php elseif (is_logged_in()): ?>
          <form method="POST" action="enroll.php">
            <?= csrf_field() ?>
            <input type="hidden" name="course_id" value="<?= $cid ?>">
            <button class="btn" type="submit">Enroll for free</button>
          </form>
        <?php else: ?>
          <a class="btn" href="login.php">Log in to enroll</a>
          <p class="muted" style="margin:0">New here? <a href="reg.php">Create a free account</a></p>
        <?php endif; ?>
      </aside>
    </div>
  </div>
</section>
<?php include 'footer.php'; ?>
