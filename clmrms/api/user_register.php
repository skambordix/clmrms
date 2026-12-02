<?php
/**
 * User registration API (POST).
 * Expects: full_name, school_id, email, user_type, password, password_confirm
 */
require_once __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

$name     = trim($_POST['full_name'] ?? $_POST['fullName'] ?? '');
$schoolId = trim($_POST['school_id'] ?? $_POST['regSchoolId'] ?? $_POST['schoolId'] ?? '');
$email    = trim($_POST['email'] ?? '');
$type     = trim($_POST['user_type'] ?? $_POST['userType'] ?? '');
$pw1      = $_POST['password'] ?? $_POST['pw1'] ?? '';
$pw2      = $_POST['password_confirm'] ?? $_POST['pw2'] ?? '';

if ($name === '' || $schoolId === '' || $email === '' || $type === '' || $pw1 === '') {
    echo json_encode(['ok' => false, 'error' => 'All fields are required.']);
    exit;
}
if (!preg_match('/^\d+$/', $schoolId)) {
    echo json_encode(['ok' => false, 'error' => 'School ID must contain numbers only.']);
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['ok' => false, 'error' => 'Please enter a valid email address.']);
    exit;
}
if (!in_array($type, ['Student', 'Employee'], true)) {
    echo json_encode(['ok' => false, 'error' => 'Please select Student or Employee.']);
    exit;
}
if ($pw1 !== $pw2) {
    echo json_encode(['ok' => false, 'error' => 'Passwords do not match.']);
    exit;
}
if (strlen($pw1) < 6) {
    echo json_encode(['ok' => false, 'error' => 'Password must be at least 6 characters.']);
    exit;
}

try {
    $pdo = db();
    $check = $pdo->prepare('SELECT id FROM users WHERE school_id = ? LIMIT 1');
    $check->execute([$schoolId]);
    if ($check->fetch()) {
        echo json_encode(['ok' => false, 'error' => 'This School ID is already registered.']);
        exit;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO users (school_id, full_name, email, user_type, password_hash) VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([$schoolId, $name, $email, $type, hash_password($pw1)]);

    echo json_encode(['ok' => true, 'message' => 'Account created. You can now log in.']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Server error. Check database connection.']);
}
