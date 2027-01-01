<?php
require_once __DIR__ . '/../models/payment_model.php';

function cashier_controller($conn)
{
    require_role('cashier');

    $action = $_GET['action'] ?? 'dashboard';

    switch ($action) {
        case 'bills':
            $keyword = sanitize($_GET['keyword'] ?? '');
            render_view('views/cashier/bills.php', ['page_title' => 'Bills to Collect', 'bills' => get_bills($conn, $keyword), 'keyword' => $keyword]);
            return;
        case 'verification':
            cashier_verification_controller($conn);
            return;
        case 'reconciliation':
            cashier_reconciliation_controller($conn);
            return;
        case 'dashboard':
        default:
            $waiting = array_filter(get_bills($conn), fn($b) => $b['status'] === 'pending');
            render_view('views/cashier/dashboard.php', [
                'page_title' => 'Cashier Dashboard',
                'waiting' => count($waiting),
                'collected' => sales_today($conn),
                'cash' => cash_expected_today($conn)
            ]);
            return;
    }
}

function cashier_verification_controller($conn)
{
    $errors = [];
    $form = ['bill_id' => '', 'method' => 'cash', 'transaction_id' => '', 'amount' => ''];

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        foreach ($form as $field => $value) {
            $form[$field] = sanitize($_POST[$field] ?? '');
        }
        $bill = get_bill($conn, (int)$form['bill_id']);
        $errors = validate_verification($bill, $form['method'], $form['transaction_id'], $form['amount']);

        if (!$errors) {
            verify_payment($conn, $bill['id'], $form['method'], $form['method'] === 'cash' ? null : $form['transaction_id']);
            set_flash('success', 'Bill #' . $bill['id'] . ' verified and marked paid.');
            redirect('index.php?page=cashier&action=verification');
        }
    }

    render_view('views/cashier/verification.php', [
        'page_title' => 'Payment Verification',
        'verified' => get_verified_payments($conn),
        'errors' => $errors,
        'form' => $form
    ]);
}

function cashier_reconciliation_controller($conn)
{
    $uid = current_user_id();
    $errors = [];
    $typed = null;

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        $act = $_POST['action'] ?? '';
        $id = (int)($_POST['id'] ?? 0);

        if ($act === 'delete') {
            delete_reconciliation($conn, $id, $uid);
            set_flash('success', 'Record deleted.');
            redirect('index.php?page=cashier&action=reconciliation');
        }

        $typed = sanitize($_POST['actual'] ?? '');
        $errors = validate_cash($typed);

        if (!$errors) {
            if ($act === 'update') {
                update_reconciliation($conn, $id, $uid, (float)$typed);
                set_flash('success', 'Record updated.');
            } else {
                add_reconciliation($conn, $uid, cash_expected_today($conn), (float)$typed);
                set_flash('success', 'Reconciliation saved.');
            }
            redirect('index.php?page=cashier&action=reconciliation');
        }
    }

    $records = get_reconciliations($conn, $uid);
    $edit = null;
    foreach ($records as $r) {
        if (isset($_GET['edit']) && (int)$_GET['edit'] === (int)$r['id']) $edit = $r;
    }

    render_view('views/cashier/reconciliation.php', [
        'page_title' => 'Cash Reconciliation',
        'expected' => cash_expected_today($conn),
        'records' => $records,
        'edit' => $edit,
        'actual' => $typed ?? ($edit['actual'] ?? ''),
        'errors' => $errors
    ]);
}
