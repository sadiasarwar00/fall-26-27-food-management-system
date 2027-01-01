<?php

require_once __DIR__ . '/../config/db.php';

// one order = one order row + its item + a bill (payment) that is still pending
function create_order($conn, $customer_id, $table_no, $food, $quantity, $method) {
    $total = $food['price'] * $quantity;
    mysqli_begin_transaction($conn);
    try {
        db_run($conn, "INSERT INTO orders (customer_id, table_no, total_amount) VALUES (?, ?, ?)", 'iid', [$customer_id, $table_no, $total]);
        $order_id = mysqli_insert_id($conn);
        db_run($conn, "INSERT INTO order_items (order_id, food_id, quantity, price) VALUES (?, ?, ?, ?)", 'iiid', [$order_id, $food['id'], $quantity, $food['price']]);
        db_run($conn, "INSERT INTO payments (order_id, amount, method) VALUES (?, ?, ?)", 'ids', [$order_id, $total, $method]);
        mysqli_commit($conn);
        return $order_id;
    } catch (Throwable $e) {
        mysqli_rollback($conn);
        return false;
    }
}

function get_orders_by_customer($conn, $customer_id) {
    return db_all($conn, "SELECT o.*, GROUP_CONCAT(CONCAT(f.name, ' x', oi.quantity) SEPARATOR ', ') AS items
        FROM orders o JOIN order_items oi ON oi.order_id = o.id JOIN foods f ON f.id = oi.food_id
        WHERE o.customer_id = ? GROUP BY o.id ORDER BY o.id DESC", 'i', [$customer_id]);
}

function get_orders_by_status($conn, $statuses) {
    $marks = implode(',', array_fill(0, count($statuses), '?'));
    return db_all($conn, "SELECT o.*, u.name AS customer, GROUP_CONCAT(CONCAT(f.name, ' x', oi.quantity) SEPARATOR ', ') AS items
        FROM orders o JOIN users u ON u.id = o.customer_id JOIN order_items oi ON oi.order_id = o.id JOIN foods f ON f.id = oi.food_id
        WHERE o.status IN ($marks) GROUP BY o.id ORDER BY o.id", str_repeat('s', count($statuses)), $statuses);
}

function get_order_by_id($conn, $id) {
    return db_one($conn, "SELECT * FROM orders WHERE id = ? LIMIT 1", 'i', [$id]);
}

function set_order_status($conn, $id, $status) {
    db_run($conn, "UPDATE orders SET status = ? WHERE id = ?", 'si', [$status, $id]);
}

function cancel_order($conn, $id, $customer_id) {
    $stmt = db_run($conn, "UPDATE orders SET status = 'cancelled' WHERE id = ? AND customer_id = ? AND status = 'pending'", 'ii', [$id, $customer_id]);
    return mysqli_stmt_affected_rows($stmt) > 0;
}

function sales_by_day($conn, $days = 7) {
    return db_all($conn, "SELECT DATE(created_at) AS day, SUM(amount) AS total, COUNT(*) AS bills
        FROM payments WHERE status = 'paid' GROUP BY DATE(created_at) ORDER BY day DESC LIMIT ?", 'i', [$days]);
}

function orders_by_hour($conn) {
    return db_all($conn, "SELECT HOUR(created_at) AS hour, COUNT(*) AS orders FROM orders
        WHERE status <> 'cancelled' GROUP BY HOUR(created_at) ORDER BY orders DESC LIMIT 5");
}

// ----- validation -----
function validate_order($food, $quantity, $table_no, $method, $tables) {
    $errors = [];
    if (!$food || $food['status'] === 'unavailable') $errors['food'] = 'This food item is not available.';
    if ($quantity < 1 || $quantity > 20) $errors['quantity'] = 'Quantity must be between 1 and 20.';
    if (!in_array($table_no, array_column($tables, 'table_no'))) $errors['table_no'] = 'Choose a valid table.';
    if (!is_payment_method($method)) $errors['method'] = 'Choose a payment method.';
    return $errors;
}

// an order moves one step at a time
function can_move_order($from, $to) {
    $next = ['pending' => 'preparing', 'preparing' => 'ready', 'ready' => 'served'];
    return ($next[$from] ?? '') === $to;
}
