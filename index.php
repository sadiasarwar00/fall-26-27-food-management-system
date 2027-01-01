<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/models/user_model.php';
require_once __DIR__ . '/controllers/BaseController.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/AdminController.php';
require_once __DIR__ . '/controllers/CustomerController.php';
require_once __DIR__ . '/controllers/WaiterController.php';
require_once __DIR__ . '/controllers/CashierController.php';

$page = $_GET['page'] ?? 'home';

// one CSRF check for every POST form on the site
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
}

switch ($page) {
    case 'login':
        login_controller($conn);
        break;

    case 'signup':
        signup_controller($conn);
        break;

    case 'logout':
        logout_controller($conn);
        break;

    case 'admin':
        require_role('admin');
        admin_controller($conn);
        break;

    case 'customer':
        require_role('customer');
        customer_controller($conn);
        break;

    case 'waiter':
        require_role('waiter');
        waiter_controller($conn);
        break;

    case 'cashier':
        require_role('cashier');
        cashier_controller($conn);
        break;

    case 'home':
    default:
        home_controller($conn);
        break;
}

mysqli_close($conn);
