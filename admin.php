<?php
require_once __DIR__ . '/config/db.php';
require_admin();
$db = pdo();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        flash('error', 'Invalid request token.');
        header('Location: admin.php#messages');
        exit;
    }
    $mid = (int)($_POST['message_id'] ?? 0);
    $act = (string)($_POST['action'] ?? '');
    if ($mid > 0) {
        if ($act === 'read') {
            $upd = $db->prepare('UPDATE contact_messages SET is_read = 1 WHERE id = ?');
            $upd->execute([$mid]);
            flash('success', 'Message updated.');
        } elseif ($act === 'delete') {
            $del = $db->prepare('DELETE FROM contact_messages WHERE id = ?');
            $del->execute([$mid]);
            flash('success', 'Message updated.');
        }
    }
    header('Location: admin.php#messages');
    exit;
}

$learnersCount = (int)$db->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
$enrollmentsCount = (int)$db->query('SELECT COUNT(*) FROM enrollments')->fetchColumn();
$progressCount = (int)$db->query('SELECT COUNT(*) FROM progress')->fetchColumn();
$lessonsAvailCount = (int)$db->query('SELECT COUNT(*) FROM lessons')->fetchColumn();
$unreadCount = (int)$db->query('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0')->fetchColumn();

$stats = [
    ['Learners', $learnersCount],
    ['Enrollments', $enrollmentsCount],
    ['Lessons done', $progressCount],
    ['Lessons available', $lessonsAvailCount],
    ['Unread messages', $unreadCount],
];

$perCourseStmt = $db->query(
    'SELECT c.id, c.title,
            COUNT(DISTINCT l.id) AS lesson_total,
            COUNT(DISTINCT e.id) AS enrolled_total,
            (SELECT COUNT(*) FROM enrollments e2
             WHERE e2.course_id = c.id
               AND (SELECT COUNT(*) FROM lessons l2 WHERE l2.course_id = c.id) > 0
               AND (SELECT COUNT(*) FROM progress p2 INNER JOIN lessons l3 ON l3.id = p2.lesson_id WHERE p2.uid = e2.uid AND l3.course_id = c.id) >= (SELECT COUNT(*) FROM lessons l4 WHERE l4.course_id = c.id)
            ) AS completed_total
     FROM courses c
     LEFT JOIN lessons l ON l.course_id = c.id
     LEFT JOIN enrollments e ON e.course_id = c.id
     GROUP BY c.id
     ORDER BY enrolled_total DESC, c.id ASC'
);
$perCourse = $perCourseStmt->fetchAll();

$latestUsers = $db->query("SELECT uname, uemail, mob, created_at FROM users WHERE role = 'student' ORDER BY uid DESC LIMIT 10")->fetchAll();
$msgs = $db->query('SELECT * FROM contact_messages ORDER BY is_read ASC, id DESC LIMIT 25')->fetchAll();

$pageTitle = 'Admin';
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="wrap">
    <h1>Admin dashboard</h1>
    <div class="grid3 stats" style="margin:24px 0 40px">
      <?php foreach ($stats as $s): ?>
        <div class="panel stat"><strong><?= (int)$s[1] ?></strong><span><?= e($s[0]) ?></span></div>
      <?php endforeach; ?>
    </div>

    <h2>Enrollments per course</h2>
    <div class="table-wrap" style="margin-bottom:40px">
      <table>
        <tr><th>Course</th><th>Lessons</th><th>Enrolled learners</th><th>Completed</th></tr>
        <?php foreach ($perCourse as $r): ?>
          <tr>
            <td><?= e($r['title']) ?></td>
            <td><?= (int)$r['lesson_total'] ?></td>
            <td><?= (int)$r['enrolled_total'] ?></td>
            <td><?= (int)$r['completed_total'] ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>

    <h2>Latest learners</h2>
    <div class="table-wrap" style="margin-bottom:40px">
      <table>
        <tr><th>Name</th><th>Email</th><th>Mobile</th><th>Joined</th></tr>
        <?php if (!$latestUsers): ?>
          <tr><td colspan="4" class="muted">No learners yet.</td></tr>
        <?php else: ?>
          <?php foreach ($latestUsers as $u): ?>
            <tr>
              <td><?= e($u['uname']) ?></td>
              <td><?= e($u['uemail']) ?></td>
              <td><?= e($u['mob']) ?></td>
              <td><?= e(fmt_dmy((string)$u['created_at'])) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </table>
    </div>

    <h2 id="messages">Contact messages</h2>
    <div class="table-wrap">
      <table>
        <tr><th>From</th><th>Message</th><th>Date</th><th>Actions</th></tr>
        <?php if (!$msgs): ?>
          <tr><td colspan="4" class="muted">No messages yet.</td></tr>
        <?php else: ?>
          <?php foreach ($msgs as $m): ?>
            <tr class="<?= empty($m['is_read']) ? 'unread' : '' ?>">
              <td><?= e($m['name']) ?><br><span class="muted"><?= e($m['email']) ?></span></td>
              <td><?= nl2br(e($m['message'])) ?></td>
              <td><?= e(fmt_dmy_hi((string)$m['created_at'])) ?></td>
              <td>
                <form class="inline" method="post" action="admin.php">
                  <?= csrf_field() ?>
                  <input type="hidden" name="message_id" value="<?= (int)$m['id'] ?>">
                  <?php if (empty($m['is_read'])): ?>
                    <button class="btn btn-ghost btn-sm" type="submit" name="action" value="read">Mark read</button>
                  <?php endif; ?>
                  <button class="btn btn-danger btn-sm" type="submit" name="action" value="delete" onclick="return confirm('Delete this message?')">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </table>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
