<?php
/**
 * Admin / Staff / Director login API (POST).
 * Expects: username, password
 * Role is taken from the staff table.
 */
require_once __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    echo json_encode(['ok' => false, 'error' => 'Username and password are required.']);
    exit;
}

try {
    $stmt = db()->prepare('SELECT id, username, full_name, role, password_hash, active FROM staff WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $row = $stmt->fetch();

    if (!$row || !(int)$row['active']) {
        echo json_encode(['ok' => false, 'error' => 'Invalid username or password.']);
        exit;
    }

    if (!verify_password($password, $row['password_hash'])) {
        echo json_encode(['ok' => false, 'error' => 'Invalid username or password.']);
        exit;
    }

    login_user([
        'id'       => (int)$row['id'],
        'role'     => $row['role'],          // admin | technician | director
        'username' => $row['username'],
        'name'     => $row['full_name'],
    ]);

    $redirect = match ($row['role']) {
        'admin'       => '../admin/dashboard.php',
        'technician'  => '../staff/dashboard.php',
        'director'    => '../director/dashboard.php',
        default       => '../admin/login.php',
    };

    echo json_encode([
        'ok' => true,
        'redirect' => $redirect,
        'role' => $row['role'],
        'user' => [
            'id' => (int)$row['id'],
            'username' => $row['username'],
            'name' => $row['full_name'],
            'role' => $row['role'],
            'staffId' => (int)$row['id'],
        ],
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Server error. Check database connection.']);
}
