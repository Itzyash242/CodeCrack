<?php
/**
 * CodeCrack - configuration, database connection and shared helpers.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

const SITE_NAME = 'CodeCrack';
const DEMO_MODE = true;   // true: password reset link is shown on screen (no mail server on localhost)
const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'codecrack';

mysqli_report(MYSQLI_REPORT_OFF);
$con = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if (!$con) {
    http_response_code(500);
    die('<h1>Service unavailable</h1><p>The database connection failed. Start MySQL and import <code>schema.sql</code>.</p>');
}
mysqli_set_charset($con, 'utf8mb4');

/* ---------- Output and navigation ---------- */
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function redirect($url) { header("Location: $url"); exit; }

/* ---------- CSRF ---------- */
function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field() { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check() {
    if (!isset($_POST['csrf']) || !hash_equals(csrf_token(), (string)$_POST['csrf'])) {
        http_response_code(400);
        die('Invalid request. Please go back, refresh the page and try again.');
    }
}

/* ---------- Flash messages and old input ---------- */
function flash($type = null, $msg = null) {
    if ($msg !== null) { $_SESSION['flash'] = [$type, $msg]; return null; }
    if (isset($_SESSION['flash'])) { $f = $_SESSION['flash']; unset($_SESSION['flash']); return $f; }
    return null;
}
function keep_old(array $data) { $_SESSION['old'] = $data; }
function old($key) {
    return isset($_SESSION['old'][$key]) ? e($_SESSION['old'][$key]) : '';
}
function clear_old() { unset($_SESSION['old']); }

/* ---------- Auth ---------- */
function is_logged_in() { return isset($_SESSION['uid']); }
function is_admin() { return is_logged_in() && ($_SESSION['role'] ?? '') === 'admin'; }
function require_login() {
    if (!is_logged_in()) {
        flash('error', 'Please log in to continue.');
        redirect('login.php');
    }
}
function require_admin() {
    require_login();
    if (!is_admin()) { http_response_code(403); die('Access denied.'); }
}
function guest_only() { if (is_logged_in()) redirect('dashboard.php'); }

/* ---------- Validation ---------- */
function str_len($s) { return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : strlen($s); }
function password_error($pw) {
    if (strlen($pw) < 8) return 'Password must be at least 8 characters.';
    if (!preg_match('/[A-Za-z]/', $pw) || !preg_match('/[0-9]/', $pw)) return 'Password must contain at least one letter and one number.';
    return '';
}

/* ---------- Small query helpers ---------- */
function db_value($sql, $types = '', ...$params) {
    global $con;
    $st = mysqli_prepare($con, $sql);
    if ($types !== '') mysqli_stmt_bind_param($st, $types, ...$params);
    mysqli_stmt_execute($st);
    $row = mysqli_fetch_row(mysqli_stmt_get_result($st));
    return $row ? $row[0] : null;
}
function db_all($sql, $types = '', ...$params) {
    global $con;
    $st = mysqli_prepare($con, $sql);
    if ($types !== '') mysqli_stmt_bind_param($st, $types, ...$params);
    mysqli_stmt_execute($st);
    return mysqli_fetch_all(mysqli_stmt_get_result($st), MYSQLI_ASSOC);
}
function is_enrolled($uid, $cid) {
    return (bool)db_value("SELECT 1 FROM enrollments WHERE uid=? AND course_id=?", 'ii', $uid, $cid);
}
