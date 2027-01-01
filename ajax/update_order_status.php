<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../helpers/api.php';
require_once __DIR__ . '/../models/user_model.php';
require_once __DIR__ . '/../models/order_model.php';

require_api_post($conn, 'waiter');

$order = get_order_by_id($conn, (int)($_POST['id'] ?? 0));
$to = sanitize($_POST['to'] ?? '');

if (!$order) json_error('Order not found.', 404);
if (!can_move_order($order['status'], $to)) json_error('That change is not allowed.', 409);

set_order_status($conn, $order['id'], $to);
// send back both tables, because the order may move from one to the other
$html = kitchen_html(get_orders_by_status($conn, ['ready']), get_orders_by_status($conn, ['pending', 'preparing']));
json_response(true, 'Order #' . $order['id'] . ' is now ' . $to . '.', ['target' => '#kitchen', 'html' => $html]);
