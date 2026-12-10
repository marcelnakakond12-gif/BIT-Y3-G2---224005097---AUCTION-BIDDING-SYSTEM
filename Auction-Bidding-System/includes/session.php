<?php
/** Start a hardened session once and make session operations available. */
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    $sessionPath = rtrim(dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/')), '/\\');
    if (basename($sessionPath) === 'pages') {
        $sessionPath = rtrim(dirname($sessionPath), '/\\');
    }
    if ($sessionPath === '') {
        $sessionPath = '/';
    }

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => $sessionPath,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function current_user(): ?array
{
    $user = $_SESSION['user'] ?? null;
    return is_array($user) && isset($user['id'], $user['email'], $user['role']) ? $user : null;
}

function start_user_session(array $user): void
{
    session_regenerate_id(true);
    unset($_SESSION['csrf_token']);
    $_SESSION['user'] = [
        'id' => $user['id'],
        'username' => (string) ($user['username'] ?? ''),
        'email' => (string) $user['email'],
        'role' => (string) $user['role'],
    ];
}

function session_csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function session_csrf_token_is_valid($token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && is_string($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function destroy_user_session(): void
{
    $_SESSION = [];
    if (session_status() === PHP_SESSION_ACTIVE) {
        // Replace the authenticated session with a clean anonymous session so
        // a one-time logout flash message can be stored after this call.
        session_regenerate_id(true);
    }
}
