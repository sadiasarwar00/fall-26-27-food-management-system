<?php
require_once __DIR__ . '/../models/user_model.php';
require_once __DIR__ . '/../models/food_model.php';
require_once __DIR__ . '/../models/order_model.php';
require_once __DIR__ . '/../models/payment_model.php';

function admin_controller($conn)
{
    require_role('admin');

    $action = $_GET['action'] ?? 'dashboard';

    switch ($action) {
        case 'sales':
            render_view('views/admin/sales.php', ['page_title' => 'Sales Overview', 'days' => sales_by_day($conn, 7)]);
            return;
        case 'staff':
            admin_staff_controller($conn);
            return;
        case 'reports':
            render_view('views/admin/reports.php', [
                'page_title' => 'Reports',
                'dishes' => get_top_dishes($conn, 5),
                'hours' => orders_by_hour($conn)
            ]);
            return;
        case 'dashboard':
        default:
            $top = get_top_dishes($conn, 1);
            render_view('views/admin/dashboard.php', [
                'page_title' => 'Admin Dashboard',
                'sales' => sales_today($conn),
                'staff' => count_staff($conn),
                'top' => $top[0] ?? null
            ]);
            return;
    }
}

function admin_staff_controller($conn)
{
    $errors = [];
    $form = [];                       // what the admin typed, shown again after a mistake

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        $act = $_POST['action'] ?? '';
        $id = (int)($_POST['id'] ?? 0);

        if ($act === 'delete') {
            delete_user($conn, $id);
            set_flash('success', 'Staff member deleted.');
            redirect('index.php?page=admin&action=staff');
        }
        if ($act === 'status') {
            set_user_status($conn, $id, ($_POST['to'] ?? '') === 'suspended' ? 'suspended' : 'active');
            set_flash('success', 'Status changed.');
            redirect('index.php?page=admin&action=staff');
        }

        foreach (['name', 'phone', 'shift', 'email', 'role'] as $field) {
            $form[$field] = sanitize($_POST[$field] ?? '');
        }
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        $errors = validate_staff($conn, $form, $password, $act === 'add');

        if (!$errors) {
            if ($act === 'add') {
                create_user($conn, $form['name'], $form['email'], $password, $form['role'], $form['phone'], $form['shift']);
                set_flash('success', 'Staff member added.');
            } else {
                update_staff($conn, $id, $form['name'], $form['phone'], $form['shift']);
                set_flash('success', 'Staff member updated.');
            }
            redirect('index.php?page=admin&action=staff');
        }
    }

    $keyword = sanitize($_GET['keyword'] ?? '');
    $staff = get_staff($conn, $keyword);
    $edit = null;
    foreach ($staff as $s) {
        if (isset($_GET['edit']) && (int)$_GET['edit'] === (int)$s['id']) $edit = $s;
    }

    render_view('views/admin/staff.php', [
        'page_title' => 'Staff Overview',
        'staff' => $staff,
        'keyword' => $keyword,
        'edit' => $edit,
        'form' => $form ?: ($edit ?? []),
        'errors' => $errors
    ]);
}
