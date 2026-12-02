<?php
/**
 * PDO database connection (singleton).
 * Usage: $pdo = db();
 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $cfg = require __DIR__ . '/../config/database.php';

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        $cfg['host'],
        $cfg['port'],
        $cfg['dbname'],
        $cfg['charset']
    );

    try {
        $pdo = new PDO($dsn, $cfg['username'], $cfg['password'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        // Friendly message for setup; hide details in production
        http_response_code(500);
        die(
            '<h2>Database connection failed</h2>' .
            '<p>Check <code>config/database.php</code> and make sure MySQL is running and the database exists.</p>' .
            '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>'
        );
    }

    return $pdo;
}
