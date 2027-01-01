<?php

require_once __DIR__ . '/../config/db.php';

// customer reviews (create, read, update, delete + search)
function get_reviews($conn, $keyword = '') {
    $like = like_pattern($keyword);
    return db_all($conn, "SELECT f.*, u.name FROM feedback f JOIN users u ON u.id = f.customer_id
        WHERE (f.comment LIKE ? OR u.name LIKE ?) ORDER BY f.id DESC", 'ss', [$like, $like]);
}

function get_review($conn, $id, $customer_id) {
    return db_one($conn, "SELECT * FROM feedback WHERE id = ? AND customer_id = ? LIMIT 1", 'ii', [$id, $customer_id]);
}

function add_review($conn, $customer_id, $rating, $comment) {
    db_run($conn, "INSERT INTO feedback (customer_id, rating, comment) VALUES (?, ?, ?)", 'iis', [$customer_id, $rating, $comment]);
}

function update_review($conn, $id, $customer_id, $rating, $comment) {
    db_run($conn, "UPDATE feedback SET rating = ?, comment = ? WHERE id = ? AND customer_id = ?", 'isii', [$rating, $comment, $id, $customer_id]);
}

function delete_review($conn, $id, $customer_id) {
    db_run($conn, "DELETE FROM feedback WHERE id = ? AND customer_id = ?", 'ii', [$id, $customer_id]);
}

// ----- validation -----
function validate_review($rating, $comment) {
    $errors = [];
    if ($rating < 1 || $rating > 5) $errors['rating'] = 'Give a rating from 1 to 5.';
    if (strlen($comment) < 5) $errors['comment'] = 'The review needs at least 5 letters.';
    return $errors;
}
