<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('SITE_NAME', 'CodeCrack');
define('AUTHOR', 'Rana Yashkumar');
define('PASS_MARK', 7);
define('DEMO_RESET_LINK', true);
define('DEFAULT_META_DESC', 'CodeCrack is a practical coding school. Learn web development with project-based courses, track your progress and build a portfolio.');

function pdo(): PDO {
    static $db = null;
    if ($db === null) {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $name = getenv('DB_NAME') ?: 'codecrack';
        $user = getenv('DB_USER') ?: 'root';
        $pass = getenv('DB_PASS') ?: '';
        $dsn = "mysql:host={$host};dbname={$name};charset=utf8mb4";
        $db = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $db;
}

function e($v): string {
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function flash(string $type, string $msg): void {
    $_SESSION['cc_flash'] = [$type, $msg];
}

function take_flash(): ?array {
    if (empty($_SESSION['cc_flash'])) return null;
    $f = $_SESSION['cc_flash'];
    unset($_SESSION['cc_flash']);
    return $f;
}

function csrf_token(): string {
    if (empty($_SESSION['cc_csrf'])) {
        $_SESSION['cc_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['cc_csrf'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool {
    $t = $_POST['csrf_token'] ?? '';
    return is_string($t) && !empty($_SESSION['cc_csrf']) && hash_equals($_SESSION['cc_csrf'], $t);
}

function current_user(): ?array {
    $uid = (int)($_SESSION['cc_uid'] ?? 0);
    if ($uid <= 0) return null;
    $stmt = pdo()->prepare('SELECT uid, uname, uemail, mob, role, created_at FROM users WHERE uid = ?');
    $stmt->execute([$uid]);
    $u = $stmt->fetch();
    return $u ?: null;
}

function require_login(): array {
    $u = current_user();
    if (!$u) {
        flash('error', 'Please log in to continue.');
        header('Location: login.php');
        exit;
    }
    return $u;
}

function require_admin(): array {
    $u = require_login();
    if ($u['role'] !== 'admin') {
        http_response_code(403);
        echo '<p style="padding:24px">Access denied.</p>';
        exit;
    }
    return $u;
}

function guest_only(): void {
    if (current_user()) {
        header('Location: dashboard.php');
        exit;
    }
}

function password_error(string $pw): string {
    if (strlen($pw) < 8) return 'Password must be at least 8 characters.';
    if (!preg_match('/[A-Za-z]/', $pw) || !preg_match('/[0-9]/', $pw)) {
        return 'Password must contain at least one letter and one number.';
    }
    return '';
}

function valid_email(string $s): bool {
    return (bool)filter_var($s, FILTER_VALIDATE_EMAIL);
}

function pct_of(int $done, int $total): int {
    return $total > 0 ? (int)round(($done / $total) * 100) : 0;
}

function progress_bar(int $pct): string {
    $pct = max(0, min(100, $pct));
    return '<div class="progress" role="progressbar" aria-valuenow="' . $pct . '" aria-valuemin="0" aria-valuemax="100"><span style="width:' . $pct . '%"></span></div>';
}

function pw_field(string $id, string $name, string $autocomplete, string $extra = ''): string {
    return '<span class="pw"><input id="' . e($id) . '" type="password" name="' . e($name) . '"' . $extra . ' required autocomplete="' . e($autocomplete) . '">' .
           '<button class="btn btn-ghost btn-sm" type="button" data-toggle-pw="' . e($id) . '">Show</button></span>';
}

function fmt_dmy(string $ts): string {
    $t = strtotime($ts) ?: time();
    return date('d M Y', $t);
}

function fmt_dmy_hi(string $ts): string {
    $t = strtotime($ts) ?: time();
    return date('d M Y, H:i', $t);
}

function fmt_dlong(string $ts): string {
    $t = strtotime($ts) ?: time();
    return date('F j, Y', $t);
}

function fmt_ymd(string $ts): string {
    $t = strtotime($ts) ?: time();
    return date('Ymd', $t);
}
