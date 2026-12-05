<?php
include_once 'dbconfig.php';
require_login();
$page_title = 'Dashboard';
$uid = (int)$_SESSION['uid'];
$courses = db_all("SELECT c.id, c.title, c.level, c.duration, e.created_at,
    (SELECT COUNT(*) FROM lessons l WHERE l.course_id=c.id) AS total,
    (SELECT COUNT(*) FROM lesson_progress lp JOIN lessons l2 ON l2.id=lp.lesson_id WHERE lp.uid=e.uid AND l2.course_id=c.id) AS done
  FROM enrollments e JOIN courses c ON c.id=e.course_id WHERE e.uid=? ORDER BY e.created_at DESC", 'i', $uid);
$sum_total = array_sum(array_column($courses, 'total'));
$sum_done  = array_sum(array_column($courses, 'done'));
$finished  = count(array_filter($courses, fn($c) => $c['total'] > 0 && $c['done'] >= $c['total']));
$overall   = $sum_total ? (int)round($sum_done / $sum_total * 100) : 0;
include 'header.php';
?>
<section class="section">
  <div class="wrap">
    <h1>Welcome back, <?= e($_SESSION['uname']) ?></h1>
    <p class="lead">Signed in as <?= e($_SESSION['uemail']) ?></p>

    <div class="grid3 stats" style="margin:24px 0 40px">
      <div class="panel stat"><strong><?= count($courses) ?></strong><span>Courses enrolled</span></div>
      <div class="panel stat"><strong><?= (int)$sum_done ?></strong><span>Lessons completed</span></div>
      <div class="panel stat"><strong><?= $finished ?></strong><span>Courses finished (<?= $overall ?>% overall)</span></div>
    </div>

    <h2>My courses</h2>
    <?php if (!$courses): ?>
      <div class="panel"><p>You have not enrolled in any course yet.</p><a class="btn" href="courses.php">Browse courses</a></div>
    <?php else: ?>
      <div class="grid3">
        <?php foreach ($courses as $c): $pct = $c['total'] ? (int)round($c['done'] / $c['total'] * 100) : 0; ?>
          <article class="panel hover">
            <p class="tag"><?= e($c['level']) ?> &middot; <?= e($c['duration']) ?></p>
            <h3><a href="course.php?id=<?= (int)$c['id'] ?>"><?= e($c['title']) ?></a></h3>
            <div class="progress" role="progressbar" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100"><span style="width:<?= $pct ?>%"></span></div>
            <p class="muted"><?= (int)$c['done'] ?> of <?= (int)$c['total'] ?> lessons &middot; <?= $pct ?>%<br>Enrolled on <?= e(date('d M Y', strtotime($c['created_at']))) ?></p>
            <a class="btn btn-sm" href="course.php?id=<?= (int)$c['id'] ?>#lessons"><?= $pct >= 100 ? 'Review course' : ($pct > 0 ? 'Continue' : 'Start course') ?></a>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php include 'footer.php'; ?>
