<?php
include_once 'dbconfig.php';
guest_only();
$sent = false; $demo_link = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(trim($_POST['email'] ?? ''));
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $uid = db_value("SELECT uid FROM `user` WHERE uemail=?", 's', $email);
        if ($uid) {
            $token = bin2hex(random_bytes(32));
            $hash = hash('sha256', $token);
            $st = mysqli_prepare($con, "INSERT INTO password_resets (uid, token_hash, expires_at) VALUES (?,?, DATE_ADD(NOW(), INTERVAL 30 MINUTE))");
            mysqli_stmt_bind_param($st, "is", $uid, $hash);
            mysqli_stmt_execute($st);
            $base = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
            $link = $base . '/resetpass.php?token=' . $token;
            if (DEMO_MODE) $demo_link = $link;
            else @mail($email, SITE_NAME . ' password reset', "Use this link within 30 minutes to reset your password:\n$link\n\nIgnore this email if you did not ask for it.");
        }
        // Same response whether or not the account exists, so emails cannot be guessed.
        $sent = true;
    } else {
        flash('error', 'Enter a valid email address.');
        redirect('forgotpass.php');
    }
}
$page_title = 'Reset password';
include 'header.php';
?>
<section class="section">
  <div class="wrap auth">
    <form class="card form" method="POST">
      <h1>Reset password</h1>
      <?php if ($sent): ?>
        <div class="notice success">If an account exists for that email, reset instructions are on their way. The link is valid for 30 minutes.</div>
        <?php if ($demo_link): ?>
          <div class="notice info">Demo mode: no mail server is configured, so your reset link is shown here:<br><a href="<?= e($demo_link) ?>">Open reset link</a></div>
        <?php endif; ?>
      <?php endif; ?>
      <?= csrf_field() ?>
      <label>Email<input type="email" name="email" required autocomplete="email"></label>
      <button class="btn" type="submit">Send reset link</button>
      <p class="muted" style="margin:0"><a href="login.php">Back to log in</a></p>
    </form>
  </div>
</section>
<?php include 'footer.php'; ?>
