<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../helpers/api.php';
require_once __DIR__ . '/../models/user_model.php';
require_once __DIR__ . '/../models/food_model.php';
require_once __DIR__ . '/../models/table_model.php';

allow_only('GET');

// visitors can search; logged-in customers also get the order form on each dish
$keyword = sanitize($_GET['keyword'] ?? '');
$category = sanitize($_GET['category'] ?? '');
$foods = search_foods($conn, $keyword, $category);
$is_customer = current_user($conn) && $_SESSION['role'] === 'customer';

json_response(true, 'ok', ['html' => food_rows_html($foods, $is_customer ? get_tables($conn) : null)]);
