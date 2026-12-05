<?php
include_once 'dbconfig.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $mid = (int)($_POST['message_id'] ?? 0);
    $act = $_POST['action'] ?? '';
    if ($act === 'read') $st = mysqli_prepare($con, "UPDATE messages SET is_read=1 WHERE id=?");
    elseif ($act === 'delete') $st = mysqli_prepare($con, "DELETE FROM messages WHERE id=?");
    if (isset($st)) { mysqli_stmt_bind_param($st, "i", $mid); mysqli_stmt_execute($st); flash('success', 'Message updated.'); }
    redirect('admin.php#messages');
}

$stats = [
    'Learners'    => (int)db_value("SELECT COUNT(*) FROM `user` WHERE role='student'"),
    'Enrollments' => (int)db_value("SELECT COUNT(*) FROM enrollments"),
    'Lessons done'=> (int)db_value("SELECT COUNT(*) FROM lesson_progress"),
    'Unread messages' => (int)db_value("SELECT COUNT(*) FROM messages WHERE is_read=0"),
];
$per_course = db_all("SELECT c.title, COUNT(e.id) AS n FROM courses c LEFT JOIN enrollments e ON e.course_id=c.id GROUP BY c.id ORDER BY n DESC, c.id");
$users = db_all("SELECT uname, uemail, mob, created_at FROM `user` WHERE role='student' ORDER BY uid DESC LIMIT 10");
$messages = db_all("SELECT * FROM messages ORDER BY is_read ASC, id DESC LIMIT 25");
$page_title = 'Admin';
include 'header.php';
?>
<section class="section">
  <div class="wrap">
    <h1>Admin dashboard</h1>
    <div class="grid3 stats" style="margin:24px 0 40px">
      <?php foreach ($stats as $label => $n): ?>
        <div class="panel stat"><strong><?= $n ?></strong><span><?= e($label) ?></span></div>
      <?php endforeach; ?>
    </div>

    <h2>Enrollments per course</h2>
    <div class="table-wrap" style="margin-bottom:40px"><table>
      <tr><th>Course</th><th>Enrolled learners</th></tr>
      <?php foreach ($per_course as $r): ?><tr><td><?= e($r['title']) ?></td><td><?= (int)$r['n'] ?></td></tr><?php endforeach; ?>
    </table></div>

    <h2>Latest learners</h2>
    <div class="table-wrap" style="margin-bottom:40px"><table>
      <tr><th>Name</th><th>Email</th><th>Mobile</th><th>Joined</th></tr>
      <?php foreach ($users as $u): ?>
        <tr><td><?= e($u['uname']) ?></td><td><?= e($u['uemail']) ?></td><td><?= e($u['mob']) ?></td><td><?= e(date('d M Y', strtotime($u['created_at']))) ?></td></tr>
      <?php endforeach; if (!$users): ?><tr><td colspan="4" class="muted">No learners yet.</td></tr><?php endif; ?>
    </table></div>

    <h2 id="messages">Contact messages</h2>
    <div class="table-wrap"><table>
      <tr><th>From</th><th>Message</th><th>Date</th><th>Actions</th></tr>
      <?php foreach ($messages as $m): ?>
        <tr class="<?= $m['is_read'] ? '' : 'unread' ?>">
          <td><?= e($m['name']) ?><br><span class="muted"><?= e($m['email']) ?></span></td>
          <td><?= nl2br(e($m['message'])) ?></td>
          <td><?= e(date('d M Y, H:i', strtotime($m['created_at']))) ?></td>
          <td>
            <form class="inline" method="POST"><?= csrf_field() ?><input type="hidden" name="message_id" value="<?= (int)$m['id'] ?>">
              <?php if (!$m['is_read']): ?><button class="btn btn-ghost btn-sm" name="action" value="read">Mark read</button><?php endif; ?>
              <button class="btn btn-danger btn-sm" name="action" value="delete" onclick="return confirm('Delete this message?')">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; if (!$messages): ?><tr><td colspan="4" class="muted">No messages yet.</td></tr><?php endif; ?>
    </table></div>
  </div>
</section>
<?php include 'footer.php'; ?>
