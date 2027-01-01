<?php
// Shared checks used by the validate_...() functions in the models.
// clean on the way in (sanitize), validate in the model, escape in the view (h).

function is_valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// 11 digits that start with 01
function is_valid_phone($phone) {
    return preg_match('/^01[0-9]{9}$/', $phone) === 1;
}

// 6+ characters with a letter and a number
function is_strong_password($password) {
    return strlen($password) >= 6 && preg_match('/[A-Za-z]/', $password) && preg_match('/[0-9]/', $password);
}

// turns "code" into "%code%"; % and _ typed by the user are treated as plain letters
function like_pattern($keyword) {
    return '%' . addcslashes($keyword, '%_\\') . '%';
}

// the red message under a field
function field_error($errors, $name) {
    return isset($errors[$name]) ? '<span class="error">' . h($errors[$name]) . '</span>' : '';
}

function is_payment_method($method) {
    return in_array($method, ['cash', 'card', 'mobile_banking'], true);
}
