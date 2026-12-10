<?php
declare(strict_types=1);

function redirect_to(string $url): void
{
    header('Location: ' . $url, true, 303);
    exit;
}

function redirect_to_dashboard(): void
{
    require_once __DIR__ . '/../../includes/paths.php';
    redirect_to(app_url('index.php?route=dashboard'));
}
