<?php
require_once __DIR__ . '/config/db.php';
guest_only();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        flash('error', 'Invalid request token.');
        header('Location: login.php');
        exit;
    }
    $now = time();
    $lock = (int)($_SESSION['cc_lock'] ?? 0);
    if ($lock > $now) {
        flash('error', 'Too many failed attempts. Try again in ' . ceil(($lock - $now) / 60) . ' minute(s).');
        header('Location: login.php');
        exit;
    }

    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');

    $stmt = pdo()->prepare('SELECT uid, uname, uemail, upwd, role FROM users WHERE uemail = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['upwd'])) {
        session_regenerate_id(true);
        unset($_SESSION['cc_fails'], $_SESSION['cc_lock'], $_SESSION['cc_old']);
        $_SESSION['cc_uid'] = (int)$user['uid'];
        flash('success', 'Welcome back, ' . $user['uname'] . '.');
        header('Location: ' . ($user['role'] === 'admin' ? 'admin.php' : 'dashboard.php'));
        exit;
    }

    $fails = (int)($_SESSION['cc_fails'] ?? 0) + 1;
    if ($fails >= 5) {
        $_SESSION['cc_lock'] = $now + 300;
        $fails = 0;
    }
    $_SESSION['cc_fails'] = $fails;
    $_SESSION['cc_old'] = ['email' => $email];
    flash('error', 'Incorrect email or password.');
    header('Location: login.php');
    exit;
}

$oldEmail = (string)($_SESSION['cc_old']['email'] ?? '');
unset($_SESSION['cc_old']);
$pageTitle = 'Log in';
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="wrap auth">
    <form class="card form" method="post" action="login.php">
      <?= csrf_field() ?>
      <h1>Log in</h1>
      <label>Email<input type="email" name="email" value="<?= e($oldEmail) ?>" required autocomplete="email"></label>
      <label>Password <?= pw_field('pw', 'password', 'current-password') ?></label>
      <button class="btn" type="submit">Log in</button>
      <p class="muted" style="margin:0"><a href="forgotpass.php">Forgot your password?</a></p>
      <p class="muted" style="margin:0">New here? <a href="reg.php">Create an account</a></p>
    </form>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
