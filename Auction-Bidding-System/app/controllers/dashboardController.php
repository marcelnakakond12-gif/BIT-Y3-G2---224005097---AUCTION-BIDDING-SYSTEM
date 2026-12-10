<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/paths.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../app/services/validation.php';
require_once __DIR__ . '/../supports/flash.php';
require_once __DIR__ . '/../supports/redirect.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../models/bid.php';
require_once __DIR__ . '/../models/auction_items.php';
require_once __DIR__ . '/../models/auction.php';

require_login();
$currentUser = current_user();
$userId = (int) $currentUser['id'];
$role = strtolower((string) $currentUser['role']);
$dashboardError = get_flash('error');
$welcomeFlash = get_flash('success');
$dashboardSuccess = get_flash('dashboard_success');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formType = validation_input_string($_POST, 'form_type');
    if (!session_csrf_token_is_valid($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Your session expired. Please try again.');
        redirect_to(app_url('index.php?route=dashboard'));
    }

    try {
        $database = get_database_connection();
        if ($role === 'buyer' && $formType === 'edit_bid') {
            $amount = trim(validation_input_string($_POST, 'amount'));
            $bidId = filter_var($_POST['bid_id'] ?? null, FILTER_VALIDATE_INT);
            if (!$bidId || !validation_is_valid_amount($amount)) {
                throw new InvalidArgumentException('Enter a valid bid amount.');
            }
            $bidModel = new Bid($database);
            $ownedBid = array_filter($bidModel->getByBidderId($userId), static fn (array $bid): bool => (int) $bid['bid_id'] === (int) $bidId);
            if (!$ownedBid) {
                throw new RuntimeException('That bid could not be found. Refresh the dashboard and try again.');
            }
            $bidModel->updateById((int) $bidId, $userId, (float) $amount);
            set_flash('dashboard_success', 'Your bid was updated.');
        } elseif ($role === 'buyer' && $formType === 'delete_bid') {
            $bidId = filter_var($_POST['bid_id'] ?? null, FILTER_VALIDATE_INT);
            if (!$bidId || !(new Bid($database))->deleteById((int) $bidId, $userId)) {
                throw new RuntimeException('That bid could not be found. Refresh the dashboard and try again.');
            }
            set_flash('dashboard_success', 'Your bid was removed.');
        } elseif ($role === 'seller' && $formType === 'edit_item') {
            $itemId = filter_var($_POST['item_id'] ?? null, FILTER_VALIDATE_INT);
            $title = trim(validation_input_string($_POST, 'title'));
            $description = trim(validation_input_string($_POST, 'description'));
            $price = trim(validation_input_string($_POST, 'starting_price'));
            $endTimeInput = validation_input_string($_POST, 'end_time');
            $endTime = DateTimeImmutable::createFromFormat('!Y-m-d\\TH:i', $endTimeInput);
            $dateErrors = DateTimeImmutable::getLastErrors();
            if (!$itemId || validation_character_length($title) < 3 || validation_character_length($title) > 150
                || validation_character_length($description) < 20 || validation_character_length($description) > 2000
                || !validation_is_valid_amount($price) || $endTime === false
                || ($dateErrors !== false && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0))
                || $endTime->format('Y-m-d\\TH:i') !== $endTimeInput) {
                throw new InvalidArgumentException('Enter valid item details and try again.');
            }
            $itemModel = new AuctionItems($database);
            $ownedItem = $itemModel->getByItemIdAndSellerId((int) $itemId, $userId);
            if (!$ownedItem) {
                throw new RuntimeException('That item could not be found. Refresh the dashboard and try again.');
            }
            if (strtotime((string) $ownedItem['end_time']) <= time()) {
                throw new InvalidArgumentException('Ended auction items can no longer be edited.');
            }
            $itemModel->updateByItemId((int) $itemId, $userId, $title, $description, (float) $price, $endTime->format('Y-m-d H:i:s'));
            set_flash('dashboard_success', 'Your item was updated.');
        } elseif ($role === 'seller' && $formType === 'delete_item') {
            $itemId = filter_var($_POST['item_id'] ?? null, FILTER_VALIDATE_INT);
            if (!$itemId || !(new AuctionItems($database))->deleteByItemId((int) $itemId, $userId)) {
                throw new RuntimeException('That item could not be found. Refresh the dashboard and try again.');
            }
            set_flash('dashboard_success', 'Your item and its bids were deleted.');
        } else {
            throw new InvalidArgumentException('That dashboard action is not available.');
        }
    } catch (InvalidArgumentException $exception) {
        set_flash('error', $exception->getMessage());
    } catch (Throwable $exception) {
        error_log('Dashboard action failed: ' . $exception->getMessage());
        set_flash('error', 'The change could not be completed. Please try again.');
    }

    redirect_to(app_url('index.php?route=dashboard'));
}

try {
    $database = get_database_connection();
    $buyerBids = $role === 'buyer' ? (new Bid($database))->getByBidderId($userId) : [];
    $sellerItems = $role === 'seller' ? (new AuctionItems($database))->getBySellerId($userId) : [];
    $wonAuctions = $role === 'buyer' ? (new Auction($database))->getByWinnerIdWithItems($userId) : [];
} catch (Throwable $exception) {
    error_log('Dashboard could not be loaded: ' . $exception->getMessage());
    $buyerBids = [];
    $sellerItems = [];
    $wonAuctions = [];
    $dashboardError = 'Your dashboard could not be loaded right now. Please try again later.';
}

require __DIR__ . '/../views/dashboard/index.php';
