<?php
include_once 'dbconfig.php';
require_login();
$uid = (int)$_SESSION['uid'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    if ($action === 'details') {
        $name = trim($_POST['name'] ?? '');
        $mobile = trim($_POST['mobile'] ?? '');
        if ($name === '' || str_len($name) > 100) flash('error', 'Enter your full name.');
        elseif (!preg_match('/^[0-9]{10}$/', $mobile)) flash('error', 'Mobile number must be exactly 10 digits.');
        else {
            $st = mysqli_prepare($con, "UPDATE `user` SET uname=?, mob=? WHERE uid=?");
            mysqli_stmt_bind_param($st, "ssi", $name, $mobile, $uid);
            mysqli_stmt_execute($st);
            $_SESSION['uname'] = $name;
            flash('success', 'Your details were updated.');
        }
    } elseif ($action === 'password') {
        $current = $_POST['current'] ?? '';
        $new = $_POST['new'] ?? '';
        $hash = db_value("SELECT upwd FROM `user` WHERE uid=?", 'i', $uid);
        if (!password_verify($current, (string)$hash)) flash('error', 'Your current password is incorrect.');
        elseif ($err = password_error($new)) flash('error', $err);
        else {
            $st = mysqli_prepare($con, "UPDATE `user` SET upwd=? WHERE uid=?");
            $h = password_hash($new, PASSWORD_DEFAULT);
            mysqli_stmt_bind_param($st, "si", $h, $uid);
            mysqli_stmt_execute($st);
            session_regenerate_id(true);
            flash('success', 'Your password was changed.');
        }
    }
    redirect('profile.php');
}

$u = db_all("SELECT uname, uemail, mob, created_at FROM `user` WHERE uid=?", 'i', $uid)[0];
$page_title = 'My profile';
include 'header.php';
?>
<section class="section">
  <div class="wrap">
    <h1>My profile</h1>
    <p class="lead">Member since <?= e(date('d M Y', strtotime($u['created_at']))) ?></p>
    <div class="grid2" style="margin-top:24px">
      <form class="card form" method="POST">
        <h3>Personal details</h3>
        <?= csrf_field() ?><input type="hidden" name="action" value="details">
        <label>Full name<input type="text" name="name" value="<?= e($u['uname']) ?>" maxlength="100" required></label>
        <label>Email<input type="email" value="<?= e($u['uemail']) ?>" disabled><small>Your email cannot be changed.</small></label>
        <label>Mobile number<input type="tel" name="mobile" value="<?= e($u['mob']) ?>" pattern="[0-9]{10}" title="Enter 10 digits" required></label>
        <button class="btn" type="submit">Save changes</button>
      </form>
      <form class="card form" method="POST">
        <h3>Change password</h3>
        <?= csrf_field() ?><input type="hidden" name="action" value="password">
        <label>Current password<input type="password" name="current" required autocomplete="current-password"></label>
        <label>New password<input type="password" name="new" minlength="8" required autocomplete="new-password"><small>At least 8 characters, with a letter and a number.</small></label>
        <button class="btn" type="submit">Update password</button>
      </form>
    </div>
  </div>
</section>
<?php include 'footer.php'; ?>
