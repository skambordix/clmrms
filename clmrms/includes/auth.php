<?php
/**
 * Session and role helpers for CLMRMS.
 * Include this on every protected page after db.php.
 */
require_once __DIR__ . '/db.php';

$config = require __DIR__ . '/../config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_name($config['session_name']);
    session_set_cookie_params([
        'lifetime' => $config['session_lifetime'],
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/**
 * Current logged-in user array or null.
 * Keys: id, role, username/school_id, name, type (for users)
 */
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

/** Roles: user | admin | technician | director */
function current_role(): ?string
{
    $u = current_user();
    return $u['role'] ?? null;
}

function require_login(string $redirect = null): void
{
    if (!is_logged_in()) {
        $redirect = $redirect ?: '../user/login.php';
        header('Location: ' . $redirect);
        exit;
    }
}

function require_role(array $allowed, string $redirect = null): void
{
    require_login($redirect);
    if (!in_array(current_role(), $allowed, true)) {
        http_response_code(403);
        die('Access denied for this role.');
    }
}

function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = $user;
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'] ?? '', $p['secure'] ?? false, $p['httponly'] ?? true);
    }
    session_destroy();
}

/**
 * Verify password against hash stored in DB.
 */
function verify_password(string $plain, string $hash): bool
{
    return password_verify($plain, $hash);
}

function hash_password(string $plain): string
{
    return password_hash($plain, PASSWORD_DEFAULT);
}
