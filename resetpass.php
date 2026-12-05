<?php
include_once 'dbconfig.php';
guest_only();
$token = (string)($_GET['token'] ?? $_POST['token'] ?? '');
$hash = hash('sha256', $token);
$row = db_all("SELECT id, uid FROM password_resets WHERE token_hash=? AND used=0 AND expires_at > NOW() LIMIT 1", 's', $hash)[0] ?? null;

if (!$row) {
    flash('error', 'This reset link is invalid or has expired. Please request a new one.');
    redirect('forgotpass.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $pw = $_POST['password'] ?? '';
    if ($err = password_error($pw)) {
        flash('error', $err);
        redirect('resetpass.php?token=' . urlencode($token));
    }
    $new = password_hash($pw, PASSWORD_DEFAULT);
    $st = mysqli_prepare($con, "UPDATE `user` SET upwd=? WHERE uid=?");
    mysqli_stmt_bind_param($st, "si", $new, $row['uid']);
    mysqli_stmt_execute($st);
    $st = mysqli_prepare($con, "UPDATE password_resets SET used=1 WHERE uid=?");
    mysqli_stmt_bind_param($st, "i", $row['uid']);
    mysqli_stmt_execute($st);
    flash('success', 'Your password was changed. Please log in.');
    redirect('login.php');
}
$page_title = 'Choose a new password';
include 'header.php';
?>
<section class="section">
  <div class="wrap auth">
    <form class="card form" method="POST">
      <h1>New password</h1>
      <?= csrf_field() ?>
      <input type="hidden" name="token" value="<?= e($token) ?>">
      <label>New password
        <span class="pw"><input id="pw" type="password" name="password" minlength="8" required autocomplete="new-password"><button class="btn btn-ghost btn-sm" type="button" data-toggle-pw="pw">Show</button></span>
        <small>At least 8 characters, with a letter and a number.</small>
      </label>
      <button class="btn" type="submit">Change password</button>
    </form>
  </div>
</section>
<?php include 'footer.php'; ?>
