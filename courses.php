<?php
require_once __DIR__ . '/config/db.php';
$user = current_user();
$db = pdo();

$q = trim((string)($_GET['q'] ?? ''));
$level = (string)($_GET['level'] ?? '');
$levels = ['Beginner', 'Intermediate'];
if (!in_array($level, $levels, true)) {
    $level = '';
}

$sql = 'SELECT c.*, COUNT(l.id) AS lesson_count FROM courses c LEFT JOIN lessons l ON l.course_id = c.id WHERE 1=1';
$params = [];
if ($q !== '') {
    $sql .= ' AND (c.title LIKE ? OR c.description LIKE ?)';
    $like = '%' . $q . '%';
    $params[] = $like;
    $params[] = $like;
}
if ($level !== '') {
    $sql .= ' AND c.level = ?';
    $params[] = $level;
}
$sql .= ' GROUP BY c.id ORDER BY c.id ASC';
$stmt = $db->prepare($sql);
$stmt->execute($params);
$list = $stmt->fetchAll();

$enrolled = [];
if ($user) {
    $eStmt = $db->prepare('SELECT course_id FROM enrollments WHERE uid = ?');
    $eStmt->execute([(int)$user['uid']]);
    foreach ($eStmt->fetchAll() as $row) {
        $enrolled[(int)$row['course_id']] = true;
    }
}

$pageTitle = 'Courses';
$pageDesc = 'Browse beginner and intermediate web development courses. Search by topic and filter by level.';
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="wrap">
    <h1>Courses</h1>
    <p class="lead">Pick a course and start building. Enrollment is free.</p>
    <form class="filters" method="get" action="courses.php" role="search">
      <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search courses, e.g. PHP or React" aria-label="Search courses">
      <select name="level" aria-label="Filter by level">
        <option value="">All levels</option>
        <?php foreach ($levels as $l): ?>
          <option<?= $level === $l ? ' selected' : '' ?>><?= e($l) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn" type="submit">Search</button>
    </form>

    <?php if (!$list): ?>
      <div class="panel">
        <p>No courses match your search.</p>
        <a class="btn btn-ghost" href="courses.php">Clear filters</a>
      </div>
    <?php else: ?>
      <div class="grid3">
        <?php foreach ($list as $c): ?>
          <?php $cid = (int)$c['id']; ?>
          <article class="panel hover">
            <p class="tag"><?= e($c['level']) ?> &middot; <?= e($c['duration']) ?> &middot; <?= (int)$c['lesson_count'] ?> lessons</p>
            <h3><a href="course.php?id=<?= $cid ?>"><?= e($c['title']) ?></a></h3>
            <p><?= e($c['description']) ?></p>
            <div class="actions" style="margin-top:12px">
              <a class="btn btn-ghost btn-sm" href="course.php?id=<?= $cid ?>">Details</a>
              <?php if (!empty($enrolled[$cid])): ?>
                <span class="badge">Enrolled</span>
              <?php elseif ($user): ?>
                <form method="post" action="enroll.php" class="inline">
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
<?php require __DIR__ . '/includes/footer.php'; ?>
