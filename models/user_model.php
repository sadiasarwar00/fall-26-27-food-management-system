<?php

require_once __DIR__ . '/../config/db.php';

function get_user_by_email($conn, $email) {
    return db_one($conn, "SELECT * FROM users WHERE email = ? LIMIT 1", 's', [$email]);
}

function get_user_by_id($conn, $id) {
    return db_one($conn, "SELECT * FROM users WHERE id = ? LIMIT 1", 'i', [$id]);
}

function create_user($conn, $name, $email, $password, $role, $phone, $shift = '') {
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    db_run($conn, "INSERT INTO users (name, email, password, role, phone, shift) VALUES (?, ?, ?, ?, ?, ?)",
        'ssssss', [$name, $email, $hashed, $role, $phone, $shift]);
    return mysqli_insert_id($conn);
}

function attempt_login($conn, $email, $password) {
    $user = get_user_by_email($conn, $email);
    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}

// waiters and cashiers (the staff the admin manages), with search
function get_staff($conn, $keyword = '') {
    $like = like_pattern($keyword);
    return db_all($conn, "SELECT * FROM users WHERE role IN ('waiter','cashier') AND (name LIKE ? OR email LIKE ? OR role LIKE ? OR shift LIKE ?) ORDER BY id DESC",
        'ssss', [$like, $like, $like, $like]);
}

function update_staff($conn, $id, $name, $phone, $shift) {
    db_run($conn, "UPDATE users SET name = ?, phone = ?, shift = ? WHERE id = ? AND role IN ('waiter','cashier')",
        'sssi', [$name, $phone, $shift, $id]);
}

function set_user_status($conn, $id, $status) {
    db_run($conn, "UPDATE users SET status = ? WHERE id = ? AND role <> 'admin'", 'si', [$status, $id]);
}

function delete_user($conn, $id) {
    db_run($conn, "DELETE FROM users WHERE id = ? AND role <> 'admin'", 'i', [$id]);
}

function count_staff($conn) {
    $row = db_one($conn, "SELECT COUNT(*) AS total, COALESCE(SUM(status = 'active'), 0) AS active FROM users WHERE role IN ('waiter','cashier')");
    return ['total' => (int)$row['total'], 'active' => (int)$row['active']];
}

// ----- validation: each function returns [field => message], empty when all is right -----
function validate_login($email, $password, $role) {
    $errors = [];
    if (!is_valid_role($role)) $errors['role'] = 'Choose your user type.';
    if (!is_valid_email($email)) $errors['email'] = 'A valid email is required.';
    if ($password === '') $errors['password'] = 'Password is required.';
    return $errors;
}

function validate_signup($conn, $user, $password) {
    $errors = [];
    if (strlen($user['name']) < 3) $errors['name'] = 'Name must be at least 3 letters.';
    if (!is_valid_email($user['email'])) $errors['email'] = 'A valid email is required.';
    elseif (get_user_by_email($conn, $user['email'])) $errors['email'] = 'This email is already registered.';
    if (!is_valid_phone($user['phone'])) $errors['phone'] = 'Phone must be 11 digits starting with 01.';
    if (!is_strong_password($password)) $errors['password'] = 'Password needs 6+ characters, a letter and a number.';
    // admin cannot sign up
    if (!in_array($user['role'], ['customer', 'waiter', 'cashier'], true)) $errors['role'] = 'Invalid user type selected.';
    return $errors;
}

// $is_new = true when the admin adds a staff member, false when editing one
function validate_staff($conn, $staff, $password, $is_new) {
    $errors = [];
    if (strlen($staff['name']) < 3) $errors['name'] = 'Name must be at least 3 letters.';
    if (!is_valid_phone($staff['phone'])) $errors['phone'] = 'Phone must be 11 digits starting with 01.';
    if ($is_new) {
        if (!is_valid_email($staff['email'])) $errors['email'] = 'A valid email is required.';
        elseif (get_user_by_email($conn, $staff['email'])) $errors['email'] = 'This email is already registered.';
        if (!in_array($staff['role'], ['waiter', 'cashier'], true)) $errors['role'] = 'Role must be waiter or cashier.';
        if (!is_strong_password($password)) $errors['password'] = 'Password needs 6+ characters, a letter and a number.';
    }
    return $errors;
}
