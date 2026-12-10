<?php
require_once __DIR__ . '/../../../includes/paths.php';
require_once __DIR__ . '/../../../includes/auth.php';
require_login();
$currentUser = current_user();
$currentPage = basename((string) ($_SERVER['SCRIPT_NAME'] ?? ''));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | Auction Bidding System</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(asset_url('css/style.css'), ENT_QUOTES, 'UTF-8') ?>">
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= htmlspecialchars(app_url('index.php'), ENT_QUOTES, 'UTF-8') ?>" aria-label="Auction Bidding System home">Auction Bidding System</a>
    <nav class="main-navigation" aria-label="Main navigation">
        <a href="<?= htmlspecialchars(app_url('index.php?route=dashboard'), ENT_QUOTES, 'UTF-8') ?>"<?= $currentPage === 'dashboard.php' ? ' aria-current="page"' : '' ?>>Dashboard</a>
        <?php if (user_has_role('seller')): ?>
            <a href="<?= htmlspecialchars(app_url('index.php?route=create-auction'), ENT_QUOTES, 'UTF-8') ?>"<?= $currentPage === 'create-auction.php' ? ' aria-current="page"' : '' ?>>Create Item</a>
        <?php endif; ?>
        <a href="<?= htmlspecialchars(app_url('index.php?route=about'), ENT_QUOTES, 'UTF-8') ?>">About</a>
        <a href="<?= htmlspecialchars(app_url('index.php?route=auctions'), ENT_QUOTES, 'UTF-8') ?>"<?= $currentPage === 'auctions.php' ? ' aria-current="page"' : '' ?>>Auctions</a>
        <a href="<?= htmlspecialchars(app_url('index.php?route=results'), ENT_QUOTES, 'UTF-8') ?>"<?= (string) ($_GET['route'] ?? '') === 'results' ? ' aria-current="page"' : '' ?>>Results</a>
        <span class="nav-user"><?= htmlspecialchars($currentUser['username'] ?: $currentUser['email'], ENT_QUOTES, 'UTF-8') ?></span>
        <a class="nav-action" href="<?= htmlspecialchars(app_url('index.php?route=logout'), ENT_QUOTES, 'UTF-8') ?>">Log Out</a>
    </nav>
</header>
