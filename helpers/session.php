<?php
// Login session, page guards, CSRF token and one-time messages

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 1800,
        'path' => '/',
        'domain' => '',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

// ---------- cookie: remember the email on the login form ----------
// Only the email is kept. The password and the role are never stored in a cookie.
function remember_email($email) {
    setcookie('remember_email', $email, [
        'expires'  => time() + 86400 * 30,     // 30 days
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

// a cookie is deleted by giving it a time in the past
function forget_email() {
    setcookie('remember_email', '', ['expires' => time() - 3600, 'path' => '/']);
}

function remembered_email() {
    return sanitize($_COOKIE['remember_email'] ?? '');
}

// ---------- who is logged in ----------
function current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

function logout_user() {
    session_unset();
    session_regenerate_id(true);
}

// Read again from the database on every request,
// so a suspended or deleted user is stopped at once.
function current_user($conn) {
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    $user = get_user_by_id($conn, $_SESSION['user_id']);
    if (!$user || $user['status'] !== 'active') {
        logout_user();
        return null;
    }
    $_SESSION['name'] = $user['name'];
    return $user;
}

// ---------- page guard: the first line of every protected controller ----------
function require_role($role) {
    global $conn;
    if (!current_user($conn)) {
        set_flash('error', 'Please log in first.');
        redirect('index.php?page=login');
    }
    if ($_SESSION['role'] !== $role) {
        redirect('index.php?page=' . rawurlencode($_SESSION['role']));
    }
}

// ---------- CSRF ----------
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    if (empty($_SESSION['csrf_token']) || empty($token) || !is_string($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

// called once in index.php: stops any POST form that has a wrong token
function require_csrf() {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        set_flash('error', 'Invalid form submission. Please try again.');
        redirect($_SERVER['REQUEST_URI']);
    }
}

// ---------- flash messages ----------
function set_flash($type, $message) {
    $_SESSION['flash'][$type] = $message;
}

function get_flash($type) {
    if (!empty($_SESSION['flash'][$type])) {
        $msg = $_SESSION['flash'][$type];
        unset($_SESSION['flash'][$type]);
        return $msg;
    }
    return null;
}
