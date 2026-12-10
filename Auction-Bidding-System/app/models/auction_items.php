<?php
declare(strict_types=1);

class AuctionItems
{
    public function __construct(private PDO $database) {}

    public function create(int $sellerId, string $title, string $description, float $startingPrice, string $endTime): int
    {
        $statement = $this->database->prepare('INSERT INTO items (seller_id, title, description, starting_price, end_time) VALUES (:seller_id, :title, :description, :starting_price, :end_time)');
        $statement->execute(['seller_id' => $sellerId, 'title' => $title, 'description' => $description, 'starting_price' => $startingPrice, 'end_time' => $endTime]);
        return (int) $this->database->lastInsertId();
    }

    public function updateByItemId(int $itemId, int $sellerId, string $title, string $description, float $startingPrice, string $endTime): bool
    {
        $statement = $this->database->prepare('UPDATE items SET title = :title, description = :description, starting_price = :starting_price, end_time = :end_time WHERE item_id = :item_id AND seller_id = :seller_id');
        return $statement->execute(['title' => $title, 'description' => $description, 'starting_price' => $startingPrice, 'end_time' => $endTime, 'item_id' => $itemId, 'seller_id' => $sellerId]);
    }

    public function deleteByItemId(int $itemId, int $sellerId): bool
    {
        $this->database->beginTransaction();
        try {
            $bids = $this->database->prepare('DELETE FROM bids WHERE item_id = :item_id AND EXISTS (SELECT 1 FROM items WHERE item_id = :owned_item_id AND seller_id = :seller_id)');
            $bids->execute(['item_id' => $itemId, 'owned_item_id' => $itemId, 'seller_id' => $sellerId]);
            $item = $this->database->prepare('DELETE FROM items WHERE item_id = :item_id AND seller_id = :seller_id');
            $item->execute(['item_id' => $itemId, 'seller_id' => $sellerId]);
            $deleted = $item->rowCount() === 1;
            $this->database->commit();
            return $deleted;
        } catch (Throwable $exception) {
            $this->database->rollBack();
            throw $exception;
        }
    }

    public function getBySellerId(int $sellerId): array
    {
        $statement = $this->database->prepare(
            'SELECT i.*, COALESCE(b.bid_count, 0) AS bid_count, b.highest_bid, a.auction_id FROM items i LEFT JOIN auctions a ON a.item_id = i.item_id LEFT JOIN (SELECT item_id, COUNT(*) AS bid_count, MAX(amount) AS highest_bid FROM bids GROUP BY item_id) b ON b.item_id = i.item_id WHERE i.seller_id = :seller_id ORDER BY i.item_id DESC'
        );
        $statement->execute(['seller_id' => $sellerId]);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByItemIdAndSellerId(int $itemId, int $sellerId): array|false
    {
        $statement = $this->database->prepare('SELECT * FROM items WHERE item_id = :item_id AND seller_id = :seller_id');
        $statement->execute(['item_id' => $itemId, 'seller_id' => $sellerId]);
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function getAvailableItems(): array
    {
        $statement = $this->database->query('SELECT item_id, seller_id, title, description, starting_price, end_time FROM items WHERE end_time > NOW() ORDER BY end_time ASC');
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getFeaturedItems(): array
    {
        $statement = $this->database->query(
            'SELECT i.item_id, i.seller_id, i.title, i.description, i.starting_price, i.end_time, COALESCE(b.bid_count, 0) AS bid_count, b.highest_bid FROM items i LEFT JOIN (SELECT item_id, COUNT(*) AS bid_count, MAX(amount) AS highest_bid FROM bids GROUP BY item_id) b ON b.item_id = i.item_id WHERE i.end_time > NOW() ORDER BY i.end_time ASC LIMIT 6'
        );
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAvailableItemById(int $itemId): array|false
    {
        $statement = $this->database->prepare('SELECT item_id, seller_id, title, description, starting_price, end_time FROM items WHERE item_id = :item_id AND end_time > NOW()');
        $statement->execute(['item_id' => $itemId]);
        return $statement->fetch(PDO::FETCH_ASSOC);
    }
}
