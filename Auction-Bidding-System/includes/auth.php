<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/../app/models/users.php';

function auth_public_path(): string
{
    $path = rtrim(dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/')), '/\\');
    if (basename($path) === 'pages') {
        $path = rtrim(dirname($path), '/\\');
    }
    return $path;
}

function redirect_to_login(): void
{
    require_once __DIR__ . '/paths.php';
    header('Location: ' . app_url('index.php?route=join#login'), true, 303);
    exit;
}

function require_login(): void
{
    if (current_user() === null) {
        redirect_to_login();
    }
}

function user_has_role(string $role): bool
{
    $user = current_user();
    if ($user === null) {
        return false;
    }

    $actualRole = strtolower((string) $user['role']);
    $requestedRole = strtolower($role);
    if (in_array($requestedRole, ['buyer', 'bidder'], true)) {
        return in_array($actualRole, ['buyer', 'bidder'], true);
    }
    return $actualRole === $requestedRole;
}

function require_role(string $role): void
{
    require_login();
    if (!user_has_role($role)) {
        http_response_code(403);
        exit('You do not have permission to access this feature.');
    }
}

/**
 * Authenticate against users(user_id, username, email, password_hash, role).
 * Passwords in the table must be created with password_hash().
 */
function authenticate_user(PDO $database, string $email, string $password): ?array
{
    $users = new Users($database);
    $user = $users->getByEmail($email);
    if (!$user) {
        return null;
    }

    $credentials = $users->getEmailAndPasswordById((int) $user['user_id']);
    if (!$credentials || !is_string($credentials['password_hash'] ?? null)
        || !password_verify($password, $credentials['password_hash'])
        || !hash_equals((string) $user['email'], (string) ($credentials['email'] ?? ''))) {
        return null;
    }

    $role = strtolower((string) ($user['role'] ?? ''));
    if (!in_array($role, ['seller', 'buyer', 'bidder'], true)) {
        return null;
    }

    return [
        'id' => $user['user_id'],
        'username' => (string) ($user['username'] ?? ''),
        'email' => (string) $user['email'],
        'role' => $role,
    ];
}
