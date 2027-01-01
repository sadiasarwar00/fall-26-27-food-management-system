<?php

require_once __DIR__ . '/../config/db.php';

// customer requests handled by the waiter (create, read, update, delete + search)
function get_requests($conn, $keyword = '') {
    $like = like_pattern($keyword);
    return db_all($conn, "SELECT * FROM requests WHERE (request LIKE ? OR status LIKE ? OR CAST(table_no AS CHAR) LIKE ?) ORDER BY status, id DESC",
        'sss', [$like, $like, $like]);
}

function add_request($conn, $table_no, $request) {
    db_run($conn, "INSERT INTO requests (table_no, request) VALUES (?, ?)", 'is', [$table_no, $request]);
}

function update_request($conn, $id, $table_no, $request, $status) {
    db_run($conn, "UPDATE requests SET table_no = ?, request = ?, status = ? WHERE id = ?", 'issi', [$table_no, $request, $status, $id]);
}

function delete_request($conn, $id) {
    db_run($conn, "DELETE FROM requests WHERE id = ?", 'i', [$id]);
}

// ----- validation -----
function validate_request($table_no, $request) {
    $errors = [];
    if ($table_no < 1) $errors['table_no'] = 'Enter a table number.';
    if (strlen($request) < 3 || strlen($request) > 120) $errors['request'] = 'The request needs 3 to 120 letters.';
    return $errors;
}
