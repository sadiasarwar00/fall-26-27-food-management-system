<?php

require_once __DIR__ . '/../config/db.php';

function search_foods($conn, $keyword = '', $category = '') {
    $sql = "SELECT * FROM foods WHERE (name LIKE ? OR category LIKE ?)";
    $types = 'ss';
    $params = [like_pattern($keyword), like_pattern($keyword)];

    if ($category !== '' && $category !== 'All') {
        $sql .= " AND category = ?";
        $types .= 's';
        $params[] = $category;
    }
    return db_all($conn, $sql . " ORDER BY category, name", $types, $params);
}

function get_food_by_id($conn, $id) {
    return db_one($conn, "SELECT * FROM foods WHERE id = ? LIMIT 1", 'i', [$id]);
}

function get_categories($conn) {
    return array_column(db_all($conn, "SELECT DISTINCT category FROM foods ORDER BY category"), 'category');
}

function get_offers($conn) {
    return db_all($conn, "SELECT * FROM offers ORDER BY kind, id");
}

function get_top_dishes($conn, $limit = 4) {
    return db_all($conn, "SELECT f.name, SUM(oi.quantity) AS qty FROM order_items oi
        JOIN foods f ON f.id = oi.food_id JOIN orders o ON o.id = oi.order_id
        WHERE o.status <> 'cancelled' GROUP BY f.id, f.name ORDER BY qty DESC LIMIT ?", 'i', [$limit]);
}
