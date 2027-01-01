<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../helpers/api.php';
require_once __DIR__ . '/../models/user_model.php';
require_once __DIR__ . '/../models/table_model.php';

require_api_post($conn, 'waiter');

$status = sanitize($_POST['status'] ?? '');
if (!is_table_status($status)) json_error('Invalid status.', 400);

set_table_status($conn, (int)($_POST['id'] ?? 0), $status);
json_response(true, 'Table updated.');
