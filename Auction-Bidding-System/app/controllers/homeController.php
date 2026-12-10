<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/auction_items.php';
require_once __DIR__ . '/../../config/database.php';

$featuredItems = (new AuctionItems(get_database_connection()))->getFeaturedItems();
