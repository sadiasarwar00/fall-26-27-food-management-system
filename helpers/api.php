<?php
// Shared by the files in ajax/: they answer with JSON and a status code
//   400 wrong data, 401 not logged in, 403 wrong role, 404 not found,
//   405 wrong method, 409 it conflicts with the saved data

function json_response($success, $message = '', $data = [], $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode(['success' => $success, 'message' => $message, 'data' => $data]);
    exit;
}

function json_error($message, $status) {
    json_response(false, $message, [], $status);
}

function allow_only($method) {
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        header('Allow: ' . $method);
        json_error('Method not allowed.', 405);
    }
}

// a POST from a logged-in user of this role, with the right token
function require_api_post($conn, $role) {
    allow_only('POST');
    if (!current_user($conn)) json_error('Please log in.', 401);
    if ($_SESSION['role'] !== $role) json_error('Not allowed.', 403);
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) json_error('Invalid request.', 403);
}
