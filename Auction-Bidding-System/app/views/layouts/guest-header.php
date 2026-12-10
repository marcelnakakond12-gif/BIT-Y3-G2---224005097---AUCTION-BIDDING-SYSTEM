<?php $currentPage = basename((string) ($_SERVER['SCRIPT_NAME'] ?? '')); ?>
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
        <a href="<?= htmlspecialchars(app_url('index.php'), ENT_QUOTES, 'UTF-8') ?>"<?= $currentPage === 'index.php' ? ' aria-current="page"' : '' ?>>Home</a>
        <a href="<?= htmlspecialchars(app_url('index.php?route=about'), ENT_QUOTES, 'UTF-8') ?>"<?= $currentPage === 'about.php' ? ' aria-current="page"' : '' ?>>About</a>
        <a class="nav-action" href="<?= htmlspecialchars(app_url('index.php?route=join'), ENT_QUOTES, 'UTF-8') ?>"<?= $currentPage === 'join.php' ? ' aria-current="page"' : '' ?>>Join</a>
    </nav>
</header>
