<?php
declare(strict_types=1);

class Bid
{
    public function __construct(private PDO $database) {}

    public function create(int $itemId, int $bidderId, float $amount): int
    {
        $statement = $this->database->prepare('INSERT INTO bids (item_id, bidder_id, amount) VALUES (:item_id, :bidder_id, :amount)');
        $statement->execute(['item_id' => $itemId, 'bidder_id' => $bidderId, 'amount' => $amount]);
        return (int) $this->database->lastInsertId();
    }

    public function updateById(int $bidId, int $bidderId, float $amount): bool
    {
        $statement = $this->database->prepare('UPDATE bids SET amount = :amount WHERE bid_id = :bid_id AND bidder_id = :bidder_id');
        return $statement->execute(['amount' => $amount, 'bid_id' => $bidId, 'bidder_id' => $bidderId]);
    }

    public function getByBidderId(int $bidderId): array
    {
        $statement = $this->database->prepare(
            'SELECT b.bid_id, b.item_id, b.bidder_id, b.amount, b.bid_time, i.title, i.description, i.starting_price, i.end_time, COALESCE(stats.bid_count, 0) AS bid_count, stats.highest_bid FROM bids b INNER JOIN items i ON i.item_id = b.item_id LEFT JOIN (SELECT item_id, COUNT(*) AS bid_count, MAX(amount) AS highest_bid FROM bids GROUP BY item_id) stats ON stats.item_id = b.item_id WHERE b.bidder_id = :bidder_id AND i.end_time > NOW() ORDER BY b.bid_time DESC'
        );
        $statement->execute(['bidder_id' => $bidderId]);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBidCountByItemId(int $itemId): int
    {
        $statement = $this->database->prepare('SELECT COUNT(*) FROM bids WHERE item_id = :item_id');
        $statement->execute(['item_id' => $itemId]);
        return (int) $statement->fetchColumn();
    }

    public function getHighestBidByItemId(int $itemId): ?float
    {
        $statement = $this->database->prepare('SELECT MAX(amount) FROM bids WHERE item_id = :item_id');
        $statement->execute(['item_id' => $itemId]);
        $amount = $statement->fetchColumn();
        return $amount === false || $amount === null ? null : (float) $amount;
    }

    public function deleteById(int $bidId, int $bidderId): bool
    {
        $statement = $this->database->prepare('DELETE FROM bids WHERE bid_id = :bid_id AND bidder_id = :bidder_id');
        return $statement->execute(['bid_id' => $bidId, 'bidder_id' => $bidderId]);
    }
}
