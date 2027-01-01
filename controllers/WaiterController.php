<?php
require_once __DIR__ . '/../models/table_model.php';
require_once __DIR__ . '/../models/request_model.php';
require_once __DIR__ . '/../models/order_model.php';

function waiter_controller($conn)
{
    require_role('waiter');

    $action = $_GET['action'] ?? 'dashboard';

    switch ($action) {
        case 'my_tables':
            render_view('views/waiter/my_tables.php', ['page_title' => 'My Tables', 'tables' => get_tables($conn)]);
            return;
        case 'requests':
            waiter_requests_controller($conn);
            return;
        case 'ready':
            render_view('views/waiter/ready_to_serve.php', [
                'page_title' => 'Ready to Serve',
                'ready' => get_orders_by_status($conn, ['ready']),
                'cooking' => get_orders_by_status($conn, ['pending', 'preparing'])
            ]);
            return;
        case 'dashboard':
        default:
            $tables = get_tables($conn);
            render_view('views/waiter/dashboard.php', [
                'page_title' => 'Waiter Dashboard',
                'open_requests' => count(array_filter(get_requests($conn), fn($r) => $r['status'] === 'open')),
                'ready_count' => count(get_orders_by_status($conn, ['ready'])),
                'busy_tables' => count(array_filter($tables, fn($t) => in_array($t['status'], ['occupied', 'needs_bill'], true)))
            ]);
            return;
    }
}

function waiter_requests_controller($conn)
{
    $errors = [];
    $form = [];

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        $act = $_POST['action'] ?? '';
        $id = (int)($_POST['id'] ?? 0);

        if ($act === 'delete') {
            delete_request($conn, $id);
            set_flash('success', 'Request deleted.');
            redirect('index.php?page=waiter&action=requests');
        }

        $form = [
            'table_no' => (int)($_POST['table_no'] ?? 0),
            'request' => sanitize($_POST['request'] ?? ''),
            'status' => ($_POST['status'] ?? 'open') === 'done' ? 'done' : 'open'
        ];
        $errors = validate_request($form['table_no'], $form['request']);

        if (!$errors) {
            if ($act === 'update') {
                update_request($conn, $id, $form['table_no'], $form['request'], $form['status']);
                set_flash('success', 'Request updated.');
            } else {
                add_request($conn, $form['table_no'], $form['request']);
                set_flash('success', 'Request added.');
            }
            redirect('index.php?page=waiter&action=requests');
        }
    }

    $keyword = sanitize($_GET['keyword'] ?? '');
    $all = get_requests($conn, $keyword);
    $edit = null;
    foreach ($all as $r) {
        if (isset($_GET['edit']) && (int)$_GET['edit'] === (int)$r['id']) $edit = $r;
    }

    render_view('views/waiter/requests.php', [
        'page_title' => 'Customer Requests',
        'requests' => $all,
        'keyword' => $keyword,
        'edit' => $edit,
        'form' => $form ?: ($edit ?? []),
        'errors' => $errors
    ]);
}
