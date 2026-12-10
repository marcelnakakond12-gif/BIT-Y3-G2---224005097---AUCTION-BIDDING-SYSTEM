
--Better to navigate the platform and Start with your own users data

-- Password for all accounts: 12345678

-- USERS
INSERT INTO users
(user_id, username, email, password_hash, role, created_at)
VALUES
(1, 'John', 'john@gmail.com',
'$2y$12$29Zf2ucTFedDMX5MEGr0MeppvFdh0arqFXRVtVoQ/pY8jMvS0A..6',
'seller', '2026-11-20 09:00:00'),

(2, 'David', 'david@gmail.com',
'$2y$12$29Zf2ucTFedDMX5MEGr0MeppvFdh0arqFXRVtVoQ/pY8jMvS0A..6',
'seller', '2026-11-20 10:00:00'),

(3, 'Alice', 'alice@gmail.com',
'$2y$12$29Zf2ucTFedDMX5MEGr0MeppvFdh0arqFXRVtVoQ/pY8jMvS0A..6',
'buyer', '2026-11-21 09:00:00'),

(4, 'Peter', 'peter@gmail.com',
'$2y$12$29Zf2ucTFedDMX5MEGr0MeppvFdh0arqFXRVtVoQ/pY8jMvS0A..6',
'buyer', '2026-11-21 10:00:00');

-- ITEMS
INSERT INTO items (item_id, seller_id, title, description, starting_price, end_time)
VALUES
(1, 1, 'iPhone 14', '128GB storage, good condition', 200000.00, '2026-12-01 18:00:00'),
(2, 1, 'HP Laptop', 'Core i5, 8GB RAM, 256GB SSD', 300000.00, '2026-12-02 18:00:00'),
(3, 2, 'Mountain Bicycle', 'Strong mountain bicycle, good condition', 80000.00, '2026-12-03 18:00:00'),
(4, 2, 'Canon Camera', 'Digital camera with 18-55mm lens', 150000.00, '2026-12-04 18:00:00');


-- BIDS
INSERT INTO bids (bid_id, item_id, bidder_id, amount, bid_time)
VALUES
(1, 1, 3, 250000.00, '2026-11-25 10:00:00'),
(2, 2, 4, 350000.00, '2026-11-26 11:00:00'),
(3, 3, 3, 95000.00, '2026-11-27 12:00:00'),
(4, 4, 4, 175000.00, '2026-11-28 13:00:00');


-- AUCTIONS
INSERT INTO auctions (auction_id, item_id, winner_id, final_price, closed_at)
VALUES
(1, 1, 3, 250000.00, '2026-12-01 18:05:00'),
(2, 2, 4, 350000.00, '2026-12-02 18:05:00'),
(3, 3, 3, 95000.00, '2026-12-03 18:05:00'),
(4, 4, 4, 175000.00, '2026-12-04 18:05:00');