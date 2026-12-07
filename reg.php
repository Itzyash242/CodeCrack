<?php
require_once __DIR__ . '/config/db.php';
guest_only();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        flash('error', 'Invalid request token.');
        header('Location: reg.php');
        exit;
    }
    $name = trim((string)($_POST['name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $mobile = trim((string)($_POST['mobile'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    $error = '';
    if ($name === '' || mb_strlen($name) > 100) {
        $error = 'Enter your full name.';
    } elseif (!valid_email($email) || mb_strlen($email) > 150) {
        $error = 'Enter a valid email address.';
    } elseif (!preg_match('/^[0-9]{10}$/', $mobile)) {
        $error = 'Mobile number must be exactly 10 digits.';
    } else {
        $error = password_error($password);
    }

    $db = pdo();
    if ($error === '') {
        $chk = $db->prepare('SELECT uid FROM users WHERE uemail = ?');
        $chk->execute([$email]);
        if ($chk->fetch()) {
            $error = 'An account with this email already exists. Try logging in.';
        }
    }

    if ($error !== '') {
        $_SESSION['cc_old'] = ['name' => $name, 'email' => $email, 'mobile' => $mobile];
        flash('error', $error);
        header('Location: reg.php');
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $ins = $db->prepare("INSERT INTO users (uname, uemail, upwd, mob, role) VALUES (?, ?, ?, ?, 'student')");
    $ins->execute([$name, $email, $hash, $mobile]);

    unset($_SESSION['cc_old']);
    $_SESSION['cc_old'] = ['email' => $email];
    flash('success', 'Account created. Please log in.');
    header('Location: login.php');
    exit;
}

$old = $_SESSION['cc_old'] ?? [];
unset($_SESSION['cc_old']);
$pageTitle = 'Create account';
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="wrap auth">
    <form class="card form" method="post" action="reg.php">
      <?= csrf_field() ?>
      <h1>Create account</h1>
      <label>Full name<input type="text" name="name" value="<?= e($old['name'] ?? '') ?>" maxlength="100" required autocomplete="name"></label>
      <label>Email<input type="email" name="email" value="<?= e($old['email'] ?? '') ?>" required autocomplete="email"></label>
      <label>Mobile number<input type="tel" name="mobile" value="<?= e($old['mobile'] ?? '') ?>" pattern="[0-9]{10}" title="Enter 10 digits" required autocomplete="tel"></label>
      <label>Password <?= pw_field('pw', 'password', 'new-password', ' minlength="8"') ?><small>At least 8 characters, with a letter and a number.</small></label>
      <button class="btn" type="submit">Create account</button>
      <p class="muted" style="margin:0">Already registered? <a href="login.php">Log in</a></p>
    </form>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
