<?php

require_once __DIR__ . '/../config/db.php';

function get_bills($conn, $keyword = '') {
    $like = like_pattern($keyword);
    return db_all($conn, "SELECT p.*, u.name AS customer, o.table_no FROM payments p
        JOIN orders o ON o.id = p.order_id JOIN users u ON u.id = o.customer_id
        WHERE (u.name LIKE ? OR p.method LIKE ? OR p.status LIKE ? OR CAST(p.id AS CHAR) LIKE ?) ORDER BY p.status, p.id DESC",
        'ssss', [$like, $like, $like, $like]);
}

function get_bill($conn, $id) {
    return db_one($conn, "SELECT * FROM payments WHERE id = ? LIMIT 1", 'i', [$id]);
}

// one bill with the customer name and table number, as the bill list shows it
function get_bill_row($conn, $id) {
    return db_one($conn, "SELECT p.*, u.name AS customer, o.table_no FROM payments p
        JOIN orders o ON o.id = p.order_id JOIN users u ON u.id = o.customer_id WHERE p.id = ?", 'i', [$id]);
}

function collect_payment($conn, $id, $method) {
    $stmt = db_run($conn, "UPDATE payments SET status = 'paid', method = ? WHERE id = ? AND status = 'pending'", 'si', [$method, $id]);
    return mysqli_stmt_affected_rows($stmt) > 0;
}

function verify_payment($conn, $id, $method, $transaction_id) {
    db_run($conn, "UPDATE payments SET status = 'paid', verified = 1, method = ?, transaction_id = ? WHERE id = ?",
        'ssi', [$method, $transaction_id, $id]);
}

function get_verified_payments($conn) {
    return db_all($conn, "SELECT * FROM payments WHERE verified = 1 ORDER BY id DESC LIMIT 10");
}

function sales_today($conn) {
    $row = db_one($conn, "SELECT COALESCE(SUM(amount), 0) AS total FROM payments WHERE status = 'paid' AND DATE(created_at) = CURDATE()");
    return (float)$row['total'];
}

function cash_expected_today($conn) {
    $row = db_one($conn, "SELECT COALESCE(SUM(amount), 0) AS total FROM payments WHERE method = 'cash' AND status = 'paid' AND DATE(created_at) = CURDATE()");
    return (float)$row['total'];
}

// ----- cash reconciliation records (create, read, update, delete) -----
function add_reconciliation($conn, $cashier_id, $expected, $actual) {
    db_run($conn, "INSERT INTO cash_reconciliation (cashier_id, expected, actual, difference) VALUES (?, ?, ?, ?)",
        'iddd', [$cashier_id, $expected, $actual, $actual - $expected]);
}

function get_reconciliations($conn, $cashier_id) {
    return db_all($conn, "SELECT * FROM cash_reconciliation WHERE cashier_id = ? ORDER BY id DESC", 'i', [$cashier_id]);
}

function update_reconciliation($conn, $id, $cashier_id, $actual) {
    db_run($conn, "UPDATE cash_reconciliation SET actual = ?, difference = ? - expected WHERE id = ? AND cashier_id = ?",
        'ddii', [$actual, $actual, $id, $cashier_id]);
}

function delete_reconciliation($conn, $id, $cashier_id) {
    db_run($conn, "DELETE FROM cash_reconciliation WHERE id = ? AND cashier_id = ?", 'ii', [$id, $cashier_id]);
}

// ----- validation -----
function validate_verification($bill, $method, $txn, $amount) {
    $errors = [];
    if (!$bill) $errors['bill_id'] = 'Bill not found.';
    if (!is_payment_method($method)) $errors['method'] = 'Choose a payment method.';
    elseif ($method !== 'cash' && strlen($txn) < 4) $errors['transaction_id'] = 'A transaction ID (4+ characters) is required for card and mobile banking.';
    if (!is_numeric($amount) || (float)$amount <= 0) $errors['amount'] = 'Enter the payment amount.';
    elseif ($bill && abs((float)$amount - (float)$bill['amount']) > 0.009) $errors['amount'] = 'The amount does not match the bill (' . money($bill['amount']) . ').';
    return $errors;
}

function validate_cash($actual) {
    return (!is_numeric($actual) || (float)$actual < 0) ? ['actual' => 'Enter the actual cash as a number (0 or more).'] : [];
}
