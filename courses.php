<?php
$page_title = 'Courses';
$page_desc  = 'Browse beginner and intermediate web development courses. Search by topic and filter by level.';
include 'header.php';

$q     = trim($_GET['q'] ?? '');
$level = $_GET['level'] ?? '';
$levels = ['Beginner', 'Intermediate'];
if (!in_array($level, $levels, true)) $level = '';

$sql = "SELECT c.*, (SELECT COUNT(*) FROM lessons l WHERE l.course_id=c.id) AS lesson_count FROM courses c WHERE 1=1";
$types = ''; $params = [];
if ($q !== '') {
    $sql .= " AND (c.title LIKE ? OR c.description LIKE ?)";
    $like = '%' . $q . '%';
    $types .= 'ss'; array_push($params, $like, $like);
}
if ($level !== '') { $sql .= " AND c.level = ?"; $types .= 's'; $params[] = $level; }
$sql .= " ORDER BY c.id";
$courses = db_all($sql, $types, ...$params);

$enrolled = [];
if (is_logged_in()) {
    foreach (db_all("SELECT course_id FROM enrollments WHERE uid=?", 'i', $_SESSION['uid']) as $r) $enrolled[] = (int)$r['course_id'];
}
?>
<section class="section">
  <div class="wrap">
    <h1>Courses</h1>
    <p class="lead">Pick a course and start building. Enrollment is free.</p>

    <form class="filters" method="GET" role="search">
      <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search courses, e.g. PHP or React" aria-label="Search courses">
      <select name="level" aria-label="Filter by level">
        <option value="">All levels</option>
        <?php foreach ($levels as $l): ?><option <?= $level === $l ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?>
      </select>
      <button class="btn" type="submit">Search</button>
    </form>

    <?php if (!$courses): ?>
      <div class="panel"><p>No courses match your search.</p><a class="btn btn-ghost" href="courses.php">Clear filters</a></div>
    <?php else: ?>
    <div class="grid3">
      <?php foreach ($courses as $c): $cid = (int)$c['id']; ?>
        <article class="panel hover">
          <p class="tag"><?= e($c['level']) ?> &middot; <?= e($c['duration']) ?> &middot; <?= (int)$c['lesson_count'] ?> lessons</p>
          <h3><a href="course.php?id=<?= $cid ?>"><?= e($c['title']) ?></a></h3>
          <p><?= e($c['description']) ?></p>
          <div class="actions" style="margin-top:12px">
            <a class="btn btn-ghost btn-sm" href="course.php?id=<?= $cid ?>">Details</a>
            <?php if (in_array($cid, $enrolled, true)): ?>
              <span class="badge">Enrolled</span>
            <?php elseif (is_logged_in()): ?>
              <form method="POST" action="enroll.php">
                <?= csrf_field() ?>
                <input type="hidden" name="course_id" value="<?= $cid ?>">
                <button class="btn btn-sm" type="submit">Enroll now</button>
              </form>
            <?php else: ?>
              <a class="btn btn-sm" href="login.php">Log in to enroll</a>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php include 'footer.php'; ?>
