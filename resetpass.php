<?php
require_once __DIR__ . '/config/db.php';
guest_only();

$token = (string)($_REQUEST['token'] ?? '');
$db = pdo();

$findReset = function (string $tok) use ($db): ?array {
    if ($tok === '') return null;
    $h = hash('sha256', $tok);
    $stmt = $db->prepare('SELECT * FROM password_resets WHERE token_hash = ? AND used = 0 AND expires_at > NOW() ORDER BY id DESC LIMIT 1');
    $stmt->execute([$h]);
    $r = $stmt->fetch();
    return $r ?: null;
};

$row = $findReset($token);
if (!$row) {
    flash('error', 'This reset link is invalid or has expired. Please request a new one.');
    header('Location: forgotpass.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        flash('error', 'Invalid request token.');
        header('Location: resetpass.php?token=' . urlencode($token));
        exit;
    }
    $pw = (string)($_POST['password'] ?? '');
    $err = password_error($pw);
    if ($err !== '') {
        flash('error', $err);
        header('Location: resetpass.php?token=' . urlencode($token));
        exit;
    }
    $uid = (int)$row['uid'];
    $newHash = password_hash($pw, PASSWORD_DEFAULT);

    $db->beginTransaction();
    try {
        $uUpd = $db->prepare('UPDATE users SET upwd = ? WHERE uid = ?');
        $uUpd->execute([$newHash, $uid]);
        $rUpd = $db->prepare('UPDATE password_resets SET used = 1 WHERE uid = ?');
        $rUpd->execute([$uid]);
        $db->commit();
    } catch (Throwable $ex) {
        if ($db->inTransaction()) $db->rollBack();
        throw $ex;
    }

    flash('success', 'Your password was changed. Please log in.');
    header('Location: login.php');
    exit;
}

$pageTitle = 'Choose a new password';
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="wrap auth">
    <form class="card form" method="post" action="resetpass.php">
      <?= csrf_field() ?>
      <h1>New password</h1>
      <input type="hidden" name="token" value="<?= e($token) ?>">
      <label>New password <?= pw_field('pw', 'password', 'new-password', ' minlength="8"') ?><small>At least 8 characters, with a letter and a number.</small></label>
      <button class="btn" type="submit">Change password</button>
    </form>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
