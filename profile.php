<?php
require_once __DIR__ . '/config/db.php';
$u = require_login();
$uid = (int)$u['uid'];
$db = pdo();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        flash('error', 'Invalid request token.');
        header('Location: profile.php');
        exit;
    }
    $formType = (string)($_POST['form_type'] ?? '');

    if ($formType === 'details') {
        $name = trim((string)($_POST['name'] ?? ''));
        $mobile = trim((string)($_POST['mobile'] ?? ''));
        if ($name === '' || mb_strlen($name) > 100) {
            flash('error', 'Enter your full name.');
        } elseif (!preg_match('/^[0-9]{10}$/', $mobile)) {
            flash('error', 'Mobile number must be exactly 10 digits.');
        } else {
            $upd = $db->prepare('UPDATE users SET uname = ?, mob = ? WHERE uid = ?');
            $upd->execute([$name, $mobile, $uid]);
            flash('success', 'Your details were updated.');
        }
        header('Location: profile.php');
        exit;
    }

    if ($formType === 'password') {
        $current = (string)($_POST['current'] ?? '');
        $nw = (string)($_POST['new'] ?? '');
        $pStmt = $db->prepare('SELECT upwd FROM users WHERE uid = ?');
        $pStmt->execute([$uid]);
        $row = $pStmt->fetch();
        $pwErr = password_error($nw);
        if (!$row || !password_verify($current, $row['upwd'])) {
            flash('error', 'Your current password is incorrect.');
        } elseif ($pwErr !== '') {
            flash('error', $pwErr);
        } else {
            $upd = $db->prepare('UPDATE users SET upwd = ? WHERE uid = ?');
            $upd->execute([password_hash($nw, PASSWORD_DEFAULT), $uid]);
            flash('success', 'Your password was changed.');
        }
        header('Location: profile.php');
        exit;
    }
}

$pageTitle = 'My profile';
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="wrap">
    <h1>My profile</h1>
    <p class="lead">Member since <?= e(fmt_dmy((string)$u['created_at'])) ?></p>
    <div class="grid2" style="margin-top:24px">
      <form class="card form" method="post" action="profile.php">
        <?= csrf_field() ?>
        <input type="hidden" name="form_type" value="details">
        <h3>Personal details</h3>
        <label>Full name<input type="text" name="name" value="<?= e($u['uname']) ?>" maxlength="100" required></label>
        <label>Email<input type="email" value="<?= e($u['uemail']) ?>" disabled><small>Your email cannot be changed.</small></label>
        <label>Mobile number<input type="tel" name="mobile" value="<?= e($u['mob']) ?>" pattern="[0-9]{10}" title="Enter 10 digits" required></label>
        <button class="btn" type="submit">Save changes</button>
      </form>

      <form class="card form" method="post" action="profile.php">
        <?= csrf_field() ?>
        <input type="hidden" name="form_type" value="password">
        <h3>Change password</h3>
        <label>Current password<input type="password" name="current" required autocomplete="current-password"></label>
        <label>New password<input type="password" name="new" minlength="8" required autocomplete="new-password"><small>At least 8 characters, with a letter and a number.</small></label>
        <button class="btn" type="submit">Update password</button>
      </form>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
