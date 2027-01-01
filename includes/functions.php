<?php

require_once __DIR__ . '/../helpers/session.php';
require_once __DIR__ . '/../helpers/validation.php';
require_once __DIR__ . '/../views/partials/food_rows.php';
require_once __DIR__ . '/../views/partials/kitchen.php';
require_once __DIR__ . '/../views/partials/bill_row.php';

// ---------- small helpers ----------
function h($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function sanitize($value) {
    return is_scalar($value) ? trim(strip_tags((string)$value)) : '';   // name[]=x is not a text
}

function money($amount) {
    return '৳' . number_format((float)$amount, 2);
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function is_valid_role($role) {
    return in_array($role, ['admin', 'customer', 'waiter', 'cashier'], true);
}

// colour of a status label (uses the .badge classes in style.css)
function badge_class($status) {
    $map = [
        'available' => 'ok', 'paid' => 'ok', 'served' => 'ok', 'ready' => 'ok', 'free' => 'ok', 'active' => 'ok', 'done' => 'ok',
        'limited' => 'warn', 'pending' => 'warn', 'reserved' => 'warn', 'needs_bill' => 'warn', 'open' => 'warn',
        'preparing' => 'info', 'occupied' => 'info',
        'unavailable' => 'bad', 'cancelled' => 'bad', 'suspended' => 'bad'
    ];
    return $map[$status] ?? 'info';
}

// ---------- MySQLi (procedural) helpers: every query uses a prepared statement ----------
function db_run($conn, $sql, $types = '', $params = []) {
    $stmt = mysqli_prepare($conn, $sql);
    if ($types !== '') {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    return $stmt;
}

function db_all($conn, $sql, $types = '', $params = []) {
    $result = mysqli_stmt_get_result(db_run($conn, $sql, $types, $params));
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function db_one($conn, $sql, $types = '', $params = []) {
    $rows = db_all($conn, $sql, $types, $params);
    return $rows[0] ?? null;
}

function set_security_headers() {
    header("X-Frame-Options: DENY");
    header("X-Content-Type-Options: nosniff");
    header("X-XSS-Protection: 1; mode=block");
}
set_security_headers();
