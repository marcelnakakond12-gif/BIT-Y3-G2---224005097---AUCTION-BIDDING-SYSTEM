<?php
declare(strict_types=1);

$route = (string) ($_GET['route'] ?? 'home');
if ($route === 'auction-api') {
    require __DIR__ . '/../app/controllers/auctionApiController.php';
    return;
}
if (in_array($route, ['join', 'logout'], true)) {
    require __DIR__ . '/../app/controllers/authController.php';
    return;
}

if ($route === 'dashboard') {
    require __DIR__ . '/../app/controllers/dashboardController.php';
    return;
}

if (in_array($route, ['auctions', 'create-auction', 'results', 'close-auction'], true)) {
    require __DIR__ . '/../app/controllers/auctionController.php';
    return;
}

if ($route === 'about') {
    require_once __DIR__ . '/../includes/paths.php';
    require_once __DIR__ . '/../includes/session.php';
    require __DIR__ . '/../app/views/about/index.php';
    return;
}

http_response_code(404);
echo 'Page not found.';
