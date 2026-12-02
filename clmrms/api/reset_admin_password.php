<?php
/**
 * One-time helper: resets admin password to admin123
 * Open once: /api/reset_admin_password.php
 * DELETE this file after use.
 */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

header('Content-Type: text/html; charset=utf-8');

try {
    $hash = hash_password('admin123');
    $stmt = db()->prepare('UPDATE staff SET password_hash = ? WHERE username = ?');
    $stmt->execute([$hash, 'admin']);
    if ($stmt->rowCount() === 0) {
        // insert if missing
        $ins = db()->prepare('INSERT INTO staff (username, full_name, role, password_hash, active) VALUES (?,?,?,?,1)');
        $ins->execute(['admin', 'System Administrator', 'admin', $hash]);
        echo '<h2>Admin account created</h2>';
    } else {
        echo '<h2>Admin password reset</h2>';
    }
    echo '<p>Username: <b>admin</b><br>Password: <b>admin123</b></p>';
    echo '<p><a href="../admin/login.php">Go to Admin Login</a></p>';
    echo '<p style="color:red">Delete this file (api/reset_admin_password.php) after use.</p>';
} catch (Throwable $e) {
    echo '<h2>Error</h2><pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
}
