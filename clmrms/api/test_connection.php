<?php
/**
 * Quick DB connection test.
 * Open in browser: /api/test_connection.php
 * Delete or protect this file after setup.
 */
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: text/html; charset=utf-8');

try {
    $pdo = db();
    $version = $pdo->query('SELECT VERSION()')->fetchColumn();
    $dbName  = $pdo->query('SELECT DATABASE()')->fetchColumn();

    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);

    echo '<h1>CLMRMS – Database OK</h1>';
    echo '<p><b>Database:</b> ' . htmlspecialchars($dbName) . '</p>';
    echo '<p><b>MySQL version:</b> ' . htmlspecialchars($version) . '</p>';
    echo '<h3>Tables found:</h3><ul>';
    foreach ($tables as $t) {
        echo '<li>' . htmlspecialchars($t) . '</li>';
    }
    echo '</ul>';
    echo '<p style="color:green">Connection successful. You can delete this file after testing.</p>';
} catch (Throwable $e) {
    echo '<h1>Connection failed</h1>';
    echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
}
