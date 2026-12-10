<?php
declare(strict_types=1);

class Auction
{
    public function __construct(private PDO $database) {}

    public function createEndedAuction(int $itemId, ?int $winnerId, ?float $finalPrice, string $closedAt): int
    {
        $statement = $this->database->prepare('INSERT INTO auctions (item_id, winner_id, final_price, closed_at) VALUES (:item_id, :winner_id, :final_price, :closed_at)');
        $statement->execute(['item_id' => $itemId, 'winner_id' => $winnerId, 'final_price' => $finalPrice, 'closed_at' => $closedAt]);
        return (int) $this->database->lastInsertId();
    }

    public function getByWinnerId(int $winnerId): array
    {
        $statement = $this->database->prepare('SELECT * FROM auctions WHERE winner_id = :winner_id');
        $statement->execute(['winner_id' => $winnerId]);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getResults(): array
    {
        return $this->database->query('SELECT a.auction_id, a.item_id, a.winner_id, a.final_price, a.closed_at, i.title, i.description, i.end_time, u.username AS winner_name FROM auctions a INNER JOIN items i ON i.item_id = a.item_id LEFT JOIN users u ON u.user_id = a.winner_id ORDER BY a.closed_at DESC')->fetchAll(PDO::FETCH_ASSOC);
    }

    public function closeEndedItem(int $itemId, int $sellerId): bool
    {
        $this->database->beginTransaction();
        try {
            $item = $this->database->prepare('SELECT item_id FROM items WHERE item_id = :item_id AND seller_id = :seller_id AND end_time <= NOW() FOR UPDATE');
            $item->execute(['item_id' => $itemId, 'seller_id' => $sellerId]);
            if (!$item->fetchColumn()) {
                throw new InvalidArgumentException('This item is not an ended item owned by you.');
            }
            $winner = $this->database->prepare('SELECT bidder_id, amount FROM bids WHERE item_id = :item_id ORDER BY amount DESC, bid_time ASC, bid_id ASC LIMIT 1');
            $winner->execute(['item_id' => $itemId]);
            $bid = $winner->fetch(PDO::FETCH_ASSOC);
            $insert = $this->database->prepare('INSERT INTO auctions (item_id, winner_id, final_price, closed_at) VALUES (:item_id, :winner_id, :final_price, NOW()) ON DUPLICATE KEY UPDATE item_id = VALUES(item_id)');
            $insert->execute(['item_id' => $itemId, 'winner_id' => $bid ? (int) $bid['bidder_id'] : null, 'final_price' => $bid ? $bid['amount'] : null]);
            $delete = $this->database->prepare('DELETE FROM bids WHERE item_id = :item_id');
            $delete->execute(['item_id' => $itemId]);
            $this->database->commit();
            return true;
        } catch (Throwable $exception) {
            if ($this->database->inTransaction()) $this->database->rollBack();
            throw $exception;
        }
    }

    public function getByWinnerIdWithItems(int $winnerId): array
    {
        $statement = $this->database->prepare('SELECT a.*, i.title, i.description, u.username AS winner_name FROM auctions a INNER JOIN items i ON i.item_id = a.item_id LEFT JOIN users u ON u.user_id = a.winner_id WHERE a.winner_id = :winner_id ORDER BY a.closed_at DESC');
        $statement->execute(['winner_id' => $winnerId]);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteByAuctionId(int $auctionId): bool
    {
        $statement = $this->database->prepare('DELETE FROM auctions WHERE auction_id = :auction_id');
        return $statement->execute(['auction_id' => $auctionId]);
    }
}
