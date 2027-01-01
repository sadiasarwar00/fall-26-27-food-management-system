<?php
require_once __DIR__ . '/../models/user_model.php';
require_once __DIR__ . '/../models/food_model.php';

function home_controller($conn)
{
    render_view('views/landing.php', [
        'page_title' => 'Welcome',
        'foods' => search_foods($conn),
        'categories' => get_categories($conn)
    ]);
}

function login_controller($conn)
{
    if (!empty($_SESSION['user_id'])) {
        redirect_to_dashboard();
    }

    $errors = [];
    $old_email = remembered_email();      // from the cookie, or ''
    $remember = $old_email !== '';
    $old_role = sanitize($_GET['type'] ?? 'customer');   // the Admin Login button sends type=admin

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        $old_email = sanitize($_POST['email'] ?? '');
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        $remember = isset($_POST['remember']);
        $old_role = sanitize($_POST['role'] ?? '');
        $errors = validate_login($old_email, $password, $old_role);

        if (!$errors) {
            $user = attempt_login($conn, $old_email, $password);

            if (!$user) {
                $errors['form'] = 'Incorrect email or password.';
            } elseif ($user['role'] !== $old_role) {
                $errors['form'] = 'Wrong user type for this account. Choose the right one.';
            } elseif ($user['status'] !== 'active') {
                $errors['form'] = 'Your account is ' . $user['status'] . '. Contact the admin.';
            } else {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];

                if ($remember) {
                    remember_email($user['email']);
                } else {
                    forget_email();
                }

                set_flash('success', 'Welcome back, ' . $user['name'] . '!');
                redirect('index.php?page=' . rawurlencode($user['role']));
            }
        }
    }

    render_view('views/auth/login.php', [
        'page_title' => 'Login',
        'errors' => $errors,
        'old_email' => $old_email,
        'old_role' => $old_role,
        'remember' => $remember
    ]);
}

function signup_controller($conn)
{
    if (!empty($_SESSION['user_id'])) {
        redirect_to_dashboard();
    }

    $errors = [];
    $old = ['name' => '', 'email' => '', 'phone' => '', 'role' => sanitize($_GET['type'] ?? 'customer')];

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        foreach ($old as $field => $value) {
            $old[$field] = sanitize($_POST[$field] ?? '');
        }
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        $errors = validate_signup($conn, $old, $password);

        if (!$errors) {
            create_user($conn, $old['name'], $old['email'], $password, $old['role'], $old['phone']);
            set_flash('success', 'Account created successfully! Please log in.');
            redirect('index.php?page=login');
        }
    }

    render_view('views/auth/signup.php', [
        'page_title' => 'Sign Up',
        'errors' => $errors,
        'old' => $old
    ]);
}

function logout_controller($conn)
{
    logout_user();
    set_flash('success', 'You have logged out.');
    redirect('index.php?page=login');
}
