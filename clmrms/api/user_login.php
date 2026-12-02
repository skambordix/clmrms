<?php
/**
 * User login API (POST).
 * Expects: school_id, password
 * On success sets PHP session and returns JSON {ok:true}
 * On failure returns JSON {ok:false, error:"..."}
 */
require_once __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

$schoolId = trim($_POST['school_id'] ?? $_POST['schoolId'] ?? '');
$password = $_POST['password'] ?? '';

if ($schoolId === '' || $password === '') {
    echo json_encode(['ok' => false, 'error' => 'School ID and password are required.']);
    exit;
}

try {
    $stmt = db()->prepare('SELECT id, school_id, full_name, email, user_type, password_hash, active FROM users WHERE school_id = ? LIMIT 1');
    $stmt->execute([$schoolId]);
    $row = $stmt->fetch();

    if (!$row || !(int)$row['active']) {
        echo json_encode(['ok' => false, 'error' => 'Invalid School ID or password.']);
        exit;
    }

    if (!verify_password($password, $row['password_hash'])) {
        echo json_encode(['ok' => false, 'error' => 'Invalid School ID or password.']);
        exit;
    }

    login_user([
        'id'        => (int)$row['id'],
        'role'      => 'user',
        'school_id' => $row['school_id'],
        'name'      => $row['full_name'],
        'email'     => $row['email'],
        'type'      => $row['user_type'],
    ]);

    echo json_encode([
        'ok' => true,
        'redirect' => '../user/dashboard.php',
        'user' => [
            'id' => (int)$row['id'],
            'schoolId' => $row['school_id'],
            'name' => $row['full_name'],
            'type' => $row['user_type'],
            'email' => $row['email'],
        ],
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Server error. Check database connection.']);
}
