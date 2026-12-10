<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/paths.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../services/validation.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../models/auction_items.php';
require_once __DIR__ . '/../models/bid.php';
require_once __DIR__ . '/../models/auction.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');

function api_reply(int $status, array $body): never
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function api_require_role(string $role): void
{
    if (!current_user()) api_reply(401, ['ok' => false, 'message' => 'Please sign in again.']);
    if (!user_has_role($role)) api_reply(403, ['ok' => false, 'message' => 'You do not have permission to perform this action.']);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') api_reply(405, ['ok' => false, 'message' => 'Method not allowed.']);
$input = json_decode((string) file_get_contents('php://input'), true);
if (!is_array($input)) api_reply(400, ['ok' => false, 'message' => 'Invalid JSON request.']);
if (!session_csrf_token_is_valid($input['csrf_token'] ?? null)) api_reply(419, ['ok' => false, 'message' => 'Your session expired. Refresh and try again.']);
$user = current_user();
$id = (int) ($user['id'] ?? 0);
$role = strtolower((string) ($user['role'] ?? ''));
$action = (string) ($input['action'] ?? '');

try {
    $db = get_database_connection();
    if ($action === 'search') {
        $query = trim((string) ($input['query'] ?? ''));
        $items = (new AuctionItems($db))->getAvailableItems();
        $bidModel = new Bid($db);
        $items = array_values(array_filter($items, static function(array $item) use ($query): bool {
            if ($query === '') return true;
            return function_exists('mb_stripos') ? mb_stripos((string)$item['title'], $query, 0, 'UTF-8') !== false : stripos((string)$item['title'], $query) !== false;
        }));
        foreach ($items as &$item) {
            $item['bid_count'] = $bidModel->getBidCountByItemId((int)$item['item_id']);
            $item['highest_bid'] = $bidModel->getHighestBidByItemId((int)$item['item_id']);
        }
        unset($item);
        api_reply(200, ['ok' => true, 'items' => $items]);
    }

    if (!$user) api_reply(401, ['ok' => false, 'message' => 'Please sign in again.']);

    if ($action === 'place_bid') {
        api_require_role('buyer');
        $itemId = filter_var($input['item_id'] ?? null, FILTER_VALIDATE_INT);
        $amount = trim((string)($input['amount'] ?? ''));
        if (!$itemId || !validation_is_valid_amount($amount)) throw new InvalidArgumentException('Enter a valid bid amount.');
        $items = new AuctionItems($db);
        $item = $items->getAvailableItemById((int)$itemId);
        if (!$item) throw new InvalidArgumentException('This auction is no longer available.');
        if ((int)$item['seller_id'] === $id) throw new InvalidArgumentException('You cannot bid on your own item.');
        $bid = new Bid($db);
        $highest = $bid->getHighestBidByItemId((int)$itemId);
        if (($highest === null && (float)$amount < (float)$item['starting_price']) || ($highest !== null && (float)$amount <= $highest)) throw new InvalidArgumentException('Your bid must meet the starting price and be higher than the current highest bid.');
        $bid->create((int)$itemId, $id, (float)$amount);
        api_reply(200, ['ok' => true, 'message' => 'Your bid was placed successfully.', 'amount' => (float)$amount, 'bid_count' => $bid->getBidCountByItemId((int)$itemId), 'highest_bid' => $bid->getHighestBidByItemId((int)$itemId)]);
    }

    if ($action === 'edit_bid' || $action === 'delete_bid') {
        api_require_role('buyer');
        $bidId = filter_var($input['bid_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$bidId) throw new InvalidArgumentException('Select a valid bid.');
        $bidModel = new Bid($db);
        if ($action === 'delete_bid') {
            if (!$bidModel->deleteById((int)$bidId, $id)) throw new InvalidArgumentException('That bid could not be found.');
            api_reply(200, ['ok' => true, 'message' => 'Your bid was removed.']);
        }
        $amount = trim((string)($input['amount'] ?? ''));
        if (!validation_is_valid_amount($amount)) throw new InvalidArgumentException('Enter a valid bid amount.');
        $statement = $db->prepare('SELECT b.item_id, i.starting_price, i.end_time FROM bids b JOIN items i ON i.item_id=b.item_id WHERE b.bid_id=:bid AND b.bidder_id=:user');
        $statement->execute(['bid' => $bidId, 'user' => $id]);
        $owned = $statement->fetch(PDO::FETCH_ASSOC);
        if (!$owned || strtotime((string)$owned['end_time']) <= time()) throw new InvalidArgumentException('That bid is no longer available to edit.');
        $highest = $bidModel->getHighestBidByItemId((int)$owned['item_id']);
        if ((float)$amount < (float)$owned['starting_price'] || ($highest !== null && (float)$amount < $highest)) throw new InvalidArgumentException('Your bid must meet the starting price and current highest bid.');
        $bidModel->updateById((int)$bidId, $id, (float)$amount);
        api_reply(200, ['ok' => true, 'message' => 'Your bid was updated.', 'amount' => (float)$amount, 'highest_bid' => $bidModel->getHighestBidByItemId((int)$owned['item_id'])]);
    }

    if (in_array($action, ['edit_item', 'delete_item', 'close_auction'], true)) {
        api_require_role('seller');
        $itemId = filter_var($input['item_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$itemId) throw new InvalidArgumentException('Select a valid item.');
        $model = new AuctionItems($db);
        if ($action === 'delete_item') {
            if (!$model->deleteByItemId((int)$itemId, $id)) throw new InvalidArgumentException('That item could not be found.');
            api_reply(200, ['ok' => true, 'message' => 'Your item and its bids were deleted.']);
        }
        if ($action === 'close_auction') {
            (new Auction($db))->closeEndedItem((int)$itemId, $id);
            api_reply(200, ['ok' => true, 'message' => 'The auction result was recorded.']);
        }
        $title = trim((string)($input['title'] ?? ''));
        $description = trim((string)($input['description'] ?? ''));
        $price = trim((string)($input['starting_price'] ?? ''));
        $endInput = (string)($input['end_time'] ?? '');
        $end = DateTimeImmutable::createFromFormat('!Y-m-d\\TH:i', $endInput);
        $errors = DateTimeImmutable::getLastErrors();
        if (validation_character_length($title)<3 || validation_character_length($title)>150 || validation_character_length($description)<20 || validation_character_length($description)>2000 || !validation_is_valid_amount($price) || !$end || ($errors !== false && ($errors['warning_count'] || $errors['error_count'])) || $end->format('Y-m-d\\TH:i') !== $endInput || $end <= new DateTimeImmutable()) throw new InvalidArgumentException('Enter valid item details and a future end time.');
        $owned = $model->getByItemIdAndSellerId((int)$itemId, $id);
        if (!$owned || strtotime((string)$owned['end_time']) <= time()) throw new InvalidArgumentException('That active item could not be found.');
        $model->updateByItemId((int)$itemId, $id, $title, $description, (float)$price, $end->format('Y-m-d H:i:s'));
        api_reply(200, ['ok' => true, 'message' => 'Your item was updated.', 'item' => ['title' => $title, 'description' => $description, 'starting_price' => (float)$price, 'end_time' => $endInput]]);
    }
    api_reply(400, ['ok' => false, 'message' => 'Unknown action.']);
} catch (InvalidArgumentException $e) {
    api_reply(422, ['ok' => false, 'message' => $e->getMessage()]);
} catch (Throwable $e) {
    error_log('Auction API failed: '.$e->getMessage());
    api_reply(500, ['ok' => false, 'message' => 'The action could not be completed. Please try again.']);
}
