<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/session.php';

function set_flash(string $type, string $message): void
{
    $_SESSION['_flash'][$type] = $message;
}

function get_flash(string $type): ?string
{
    $message = $_SESSION['_flash'][$type] ?? null;
    unset($_SESSION['_flash'][$type]);
    if (empty($_SESSION['_flash'])) {
        unset($_SESSION['_flash']);
    }
    return is_string($message) ? $message : null;
}
