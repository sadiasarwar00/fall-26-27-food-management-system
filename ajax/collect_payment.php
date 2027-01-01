<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../helpers/api.php';
require_once __DIR__ . '/../models/user_model.php';
require_once __DIR__ . '/../models/payment_model.php';

require_api_post($conn, 'cashier');

$id = (int)($_POST['id'] ?? 0);
$method = sanitize($_POST['method'] ?? '');
if (!is_payment_method($method)) json_error('Choose a payment method.', 400);
if (!get_bill($conn, $id)) json_error('Bill not found.', 404);

if (!collect_payment($conn, $id, $method)) json_error('This bill is already paid.', 409);
// send back the new row, so the page can swap it without reloading
json_response(true, 'Payment collected.', ['target' => '#bill-' . $id, 'html' => bill_row_html(get_bill_row($conn, $id))]);
