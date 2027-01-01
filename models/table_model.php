<?php

require_once __DIR__ . '/../config/db.php';

function get_tables($conn) {
    return db_all($conn, "SELECT * FROM restaurant_tables ORDER BY table_no");
}

function set_table_status($conn, $id, $status) {
    db_run($conn, "UPDATE restaurant_tables SET status = ? WHERE id = ?", 'si', [$status, $id]);
}

function is_table_status($status) {
    return in_array($status, ['free', 'occupied', 'reserved', 'needs_bill'], true);
}
