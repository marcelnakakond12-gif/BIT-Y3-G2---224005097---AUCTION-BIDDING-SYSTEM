<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/paths.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../services/validation.php';
require_once __DIR__ . '/../supports/flash.php';
require_once __DIR__ . '/../supports/redirect.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../models/auction_items.php';
require_once __DIR__ . '/../models/bid.php';
require_once __DIR__ . '/../models/auction.php';

$route = (string) ($_GET['route'] ?? 'auctions');
$database = get_database_connection();

if ($route === 'results') {
    $currentUser = current_user();
    $role = strtolower((string) ($currentUser['role'] ?? ''));
    $results = (new Auction($database))->getResults();
    $pageTitle = 'Results';
    require __DIR__ . '/../views/wonAuctions/index.php';
    return;
}

if ($route === 'close-auction' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_role('seller');
    if (!session_csrf_token_is_valid($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Your session expired. Please try again.');
        redirect_to(app_url('index.php?route=dashboard'));
    }
    try {
        $itemId = filter_var($_POST['item_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$itemId) throw new InvalidArgumentException('Select a valid item.');
        (new Auction($database))->closeEndedItem((int) $itemId, (int) current_user()['id']);
        set_flash('dashboard_success', 'The auction result was recorded and its bids were cleared.');
    } catch (Throwable $exception) {
        set_flash('error', $exception->getMessage());
    }
    redirect_to(app_url('index.php?route=dashboard'));
}

if ($route === 'create-auction') {
    require_role('seller');
    $createError = get_flash('create_error');
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $submittedForm === 'auction') {
        if (!session_csrf_token_is_valid($_POST['csrf_token'] ?? null)) {
            $createError = 'Your session expired. Please submit the form again.';
        } elseif (!$serverValidationErrors) {
            try {
                $endTime = DateTimeImmutable::createFromFormat('!Y-m-d\\TH:i', validation_input_string($_POST, 'end_time'));
                (new AuctionItems($database))->create(
                    (int) current_user()['id'],
                    trim(validation_input_string($_POST, 'title')),
                    trim(validation_input_string($_POST, 'description')),
                    (float) validation_input_string($_POST, 'starting_price'),
                    $endTime->format('Y-m-d H:i:s')
                );
                set_flash('success', 'Your item was added successfully.');
                redirect_to(app_url('index.php?route=auctions'));
            } catch (Throwable $exception) {
                error_log('Auction item could not be created: ' . $exception->getMessage());
                $createError = 'The item could not be saved. Please try again.';
            }
        }
    }
    $pageTitle = 'Create Auction';
    require __DIR__ . '/../views/auctions/create.php';
    return;
}

if ($route === 'auctions') {
    $currentUser = current_user();
    $role = strtolower((string) ($currentUser['role'] ?? ''));
    $bidError = get_flash('bid_error');
    $auctionSuccess = get_flash('success');

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $submittedForm === 'bid') {
        require_role('buyer');
        if (!session_csrf_token_is_valid($_POST['csrf_token'] ?? null)) {
            set_flash('bid_error', 'Your session expired. Please try again.');
            redirect_to(app_url('index.php?route=auctions'));
        }
        if (!$serverValidationErrors) {
            try {
                $itemId = filter_var($_POST['item_id'] ?? null, FILTER_VALIDATE_INT);
                $amount = (float) validation_input_string($_POST, 'bid_amount');
                $items = new AuctionItems($database);
                $item = $itemId ? $items->getAvailableItemById((int) $itemId) : false;
                if (!$item) {
                    throw new InvalidArgumentException('This auction is no longer available.');
                }
                if ((int) $item['seller_id'] === (int) $currentUser['id']) {
                    throw new InvalidArgumentException('You cannot bid on your own item.');
                }

                $bidModel = new Bid($database);
                $highestBid = $bidModel->getHighestBidByItemId((int) $itemId);
                if (($highestBid === null && $amount < (float) $item['starting_price'])
                    || ($highestBid !== null && $amount <= $highestBid)) {
                    throw new InvalidArgumentException('Your bid must meet the starting price and be higher than the current highest bid.');
                }

                $bidModel->create((int) $itemId, (int) $currentUser['id'], $amount);
                set_flash('dashboard_success', 'Your bid was placed successfully.');
                redirect_to(app_url('index.php?route=dashboard'));
            } catch (InvalidArgumentException $exception) {
                $bidError = $exception->getMessage();
            } catch (Throwable $exception) {
                error_log('Bid could not be placed: ' . $exception->getMessage());
                $bidError = 'Your bid could not be placed. Please try again.';
            }
        }
    }

    $now = new DateTimeImmutable('now');
    $availableItems = array_values(array_filter((new AuctionItems($database))->getAvailableItems(), static fn (array $item): bool => new DateTimeImmutable((string) $item['end_time']) > $now));
    $bidModel = new Bid($database);
    foreach ($availableItems as &$item) {
        $item['bid_count'] = $bidModel->getBidCountByItemId((int) $item['item_id']);
        $item['highest_bid'] = $bidModel->getHighestBidByItemId((int) $item['item_id']);
    }
    unset($item);

    $pageTitle = 'Auctions';
    require __DIR__ . '/../views/auctions/index.php';
    return;
}

http_response_code(404);
echo 'Page not found.';
