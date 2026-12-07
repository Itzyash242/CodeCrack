<?php
require_once __DIR__ . '/config/db.php';
guest_only();

$sent = false;
$demoLink = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        flash('error', 'Invalid request token.');
        header('Location: forgotpass.php');
        exit;
    }
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    if (!valid_email($email)) {
        flash('error', 'Enter a valid email address.');
        header('Location: forgotpass.php');
        exit;
    }

    $db = pdo();
    $uStmt = $db->prepare('SELECT uid FROM users WHERE uemail = ?');
    $uStmt->execute([$email]);
    $user = $uStmt->fetch();

    if ($user) {
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);
        $expiresAt = date('Y-m-d H:i:s', time() + 1800);
        $ins = $db->prepare('INSERT INTO password_resets (uid, token_hash, expires_at, used) VALUES (?, ?, ?, 0)');
        $ins->execute([(int)$user['uid'], $tokenHash, $expiresAt]);

        if (DEMO_RESET_LINK) {
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $dir = rtrim(dirname($_SERVER['PHP_SELF'] ?? '/'), '/\');
            $demoLink = $scheme . '://' . $host . $dir . '/resetpass.php?token=' . urlencode($token);
        }
    }
    $sent = true;
}

$pageTitle = 'Reset password';
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="wrap auth">
    <form class="card form" method="post" action="forgotpass.php">
      <?= csrf_field() ?>
      <h1>Reset password</h1>
      <?php if ($sent): ?>
        <div class="notice success">If an account exists for that email, reset instructions are on their way. The link is valid for 30 minutes.</div>
        <?php if ($demoLink): ?>
          <div class="notice info">Demo mode: no mail server is configured, so your reset link is shown here:<br><a href="<?= e($demoLink) ?>">Open reset link</a></div>
        <?php endif; ?>
      <?php endif; ?>
      <label>Email<input type="email" name="email" required autocomplete="email"></label>
      <button class="btn" type="submit">Send reset link</button>
      <p class="muted" style="margin:0"><a href="login.php">Back to log in</a></p>
    </form>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
