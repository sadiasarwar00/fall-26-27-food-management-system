<?php
require_once __DIR__ . '/../models/food_model.php';
require_once __DIR__ . '/../models/order_model.php';
require_once __DIR__ . '/../models/table_model.php';
require_once __DIR__ . '/../models/feedback_model.php';

function customer_controller($conn)
{
    require_role('customer');

    $action = $_GET['action'] ?? 'dashboard';

    switch ($action) {
        case 'food_search':
            customer_food_search_controller($conn);
            return;
        case 'order_track':
            customer_order_track_controller($conn);
            return;
        case 'offers':
            customer_offers_controller($conn);
            return;
        case 'reviews':
            customer_reviews_controller($conn);
            return;
        case 'dashboard':
        default:
            customer_dashboard_controller($conn);
            return;
    }
}

function customer_dashboard_controller($conn)
{
    $orders = get_orders_by_customer($conn, current_user_id());
    $pending = count(array_filter($orders, fn($o) => in_array($o['status'], ['pending', 'preparing', 'ready'], true)));
    $done = count(array_filter($orders, fn($o) => $o['status'] === 'served'));

    render_view('views/customer/dashboard.php', [
        'page_title' => 'Customer Dashboard',
        'total' => count($orders),
        'pending' => $pending,
        'done' => $done,
        'offer_count' => count(get_offers($conn)),
        'recent' => array_slice($orders, 0, 5)
    ]);
}

function customer_food_search_controller($conn)
{
    $tables = get_tables($conn);

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && ($_POST['action'] ?? '') === 'order') {
        $quantity = (int)($_POST['quantity'] ?? 0);
        $table_no = (int)($_POST['table_no'] ?? 0);
        $method = sanitize($_POST['method'] ?? '');
        $food = get_food_by_id($conn, (int)($_POST['food_id'] ?? 0));

        $errors = validate_order($food, $quantity, $table_no, $method, $tables);

        if (empty($errors) && create_order($conn, current_user_id(), $table_no, $food, $quantity, $method)) {
            set_flash('success', 'Order placed! Follow it in Order Track.');
            redirect('index.php?page=customer&action=order_track');
        }
        set_flash('error', $errors ? implode(' ', $errors) : 'Could not place the order.');
        redirect('index.php?page=customer&action=food_search');
    }

    $keyword = sanitize($_GET['keyword'] ?? '');
    $category = sanitize($_GET['category'] ?? '');

    render_view('views/customer/food_search.php', [
        'page_title' => 'Food Search',
        'foods' => search_foods($conn, $keyword, $category),
        'categories' => get_categories($conn),
        'tables' => $tables,
        'keyword' => $keyword,
        'category' => $category
    ]);
}

function customer_order_track_controller($conn)
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && ($_POST['action'] ?? '') === 'cancel') {
        if (cancel_order($conn, (int)($_POST['order_id'] ?? 0), current_user_id())) {
            set_flash('success', 'Order cancelled.');
        } else {
            set_flash('error', 'Only a pending order can be cancelled.');
        }
        redirect('index.php?page=customer&action=order_track');
    }

    render_view('views/customer/order_track.php', [
        'page_title' => 'Order Track',
        'orders' => get_orders_by_customer($conn, current_user_id())
    ]);
}

function customer_offers_controller($conn)
{
    render_view('views/customer/offers.php', [
        'page_title' => 'Offers & Combos',
        'offers' => get_offers($conn)
    ]);
}

function customer_reviews_controller($conn)
{
    $uid = current_user_id();
    $errors = [];
    $form = [];

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        $act = $_POST['action'] ?? '';
        $id = (int)($_POST['id'] ?? 0);

        if ($act === 'delete') {
            delete_review($conn, $id, $uid);
            set_flash('success', 'Review deleted.');
            redirect('index.php?page=customer&action=reviews');
        }

        $form = ['rating' => (int)($_POST['rating'] ?? 0), 'comment' => sanitize($_POST['comment'] ?? '')];
        $errors = validate_review($form['rating'], $form['comment']);

        if (!$errors) {
            if ($act === 'update') {
                update_review($conn, $id, $uid, $form['rating'], $form['comment']);
                set_flash('success', 'Review updated.');
            } else {
                add_review($conn, $uid, $form['rating'], $form['comment']);
                set_flash('success', 'Thank you for your review!');
            }
            redirect('index.php?page=customer&action=reviews');
        }
    }

    $edit = isset($_GET['edit']) ? get_review($conn, (int)$_GET['edit'], $uid) : null;

    $keyword = sanitize($_GET['keyword'] ?? '');

    render_view('views/customer/reviews.php', [
        'page_title' => 'Reviews',
        'reviews' => get_reviews($conn, $keyword),
        'keyword' => $keyword,
        'edit' => $edit,
        'form' => $form ?: ($edit ?? []),
        'errors' => $errors
    ]);
}
