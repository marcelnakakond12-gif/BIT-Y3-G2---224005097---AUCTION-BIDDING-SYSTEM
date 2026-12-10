<?php
require_once __DIR__ . '/../../../includes/paths.php';
$pageTitle = 'Dashboard';
include __DIR__ . '/../layouts/auth-header.php';
$escape = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<main class="dashboard-page">
    <section class="dashboard-intro" aria-labelledby="dashboard-title">
        <p class="section-eyebrow">Your auction activity</p>
        <h1 id="dashboard-title">User Dashboard</h1>
        <?php if ($welcomeFlash !== null): ?><p class="flash-message flash-success" role="status" data-auto-dismiss><?= $escape($welcomeFlash) ?></p><?php endif; ?>
        <?php if ($dashboardSuccess !== null): ?><p class="flash-message flash-success" role="status" data-auto-dismiss><?= $escape($dashboardSuccess) ?></p><?php endif; ?>
        <?php if ($dashboardError !== null): ?><p class="flash-message flash-error" role="alert"><?= $escape($dashboardError) ?></p><?php endif; ?>
        <p>Keep track of auctions you are bidding on and items you have listed.</p>
    </section>

    <?php if ($role === 'buyer'): ?>
        <section class="dashboard-section" id="my-bids" aria-labelledby="my-bids-title">
            <div class="listing-heading">
                <div><p class="section-eyebrow">Stay in the lead</p><h2 id="my-bids-title" tabindex="-1">Auctions You're Bidding On</h2></div>
                <a class="all-auctions-link" href="<?= $escape(app_url('index.php?route=auctions')) ?>">Browse auctions <span aria-hidden="true">→</span></a>
            </div>
            <div class="auction-grid">
                <?php if (!$buyerBids): ?>
                    <p class="dashboard-empty-state">No bids yet, <?= $escape($currentUser['username']) ?>. Place a bid on an item to see it here.</p>
                <?php else: foreach ($buyerBids as $bid): ?>
                    <?php
                    $ended = strtotime((string) $bid['end_time']) <= time();
                    $statusText = $ended ? 'Ended' : 'Active';
                    $statusClass = $ended ? 'status-ended' : 'status-active';
                    ?>
                    <article class="auction-card" data-bid-id="<?= (int) $bid['bid_id'] ?>" data-description="<?= $escape($bid['description']) ?>">
                        <div class="auction-image" role="img" aria-label="Item picture placeholder"><span>ITEM PICTURE</span><span class="time-badge"><?= $ended ? 'Auction ended' : 'Ends ' . $escape(date('M j, Y g:i A', strtotime((string) $bid['end_time']))) ?></span></div>
                        <div class="auction-card-content">
                            <div class="auction-card-heading"><h3><?= $escape($bid['title']) ?></h3><span class="auction-status <?= $statusClass ?>"><?= $statusText ?></span></div>
                            <div class="auction-prices">
                                <p>Starting price <strong>Rwf <?= number_format((float) $bid['starting_price'], 2) ?></strong></p>
                                <p>Your bid <strong>Rwf <?= number_format((float) $bid['amount'], 2) ?></strong></p>
                                <p>Current highest bid <strong>Rwf <?= number_format((float) ($bid['highest_bid'] ?? $bid['starting_price']), 2) ?></strong></p>
                            </div>
                            <div class="auction-card-footer"><span><?= (int) $bid['bid_count'] ?> bids</span><button class="dashboard-action-button" type="button" data-bid-action="edit">Edit</button><button class="dashboard-action-button dashboard-delete-button" type="button" data-bid-action="delete">Delete</button></div>
                        </div>
                    </article>
                <?php endforeach; endif; ?>
            </div>
        </section>

        <section class="dashboard-section" id="won-auctions" aria-labelledby="won-auctions-title">
            <div class="listing-heading"><div><p class="section-eyebrow">Your wins</p><h2 id="won-auctions-title">Won Auctions</h2></div><a class="all-auctions-link" href="<?= $escape(app_url('index.php?route=results')) ?>">All results</a></div>
            <div class="auction-grid">
                <?php if (!$wonAuctions): ?><p class="dashboard-empty-state">You have no won auctions yet.</p><?php else: foreach ($wonAuctions as $won): ?>
                    <article class="auction-card"><div class="auction-image" role="img" aria-label="Item picture placeholder"><span>ITEM PICTURE</span><span class="time-badge">Auction ended</span></div><div class="auction-card-content"><div class="auction-card-heading"><h3><?= $escape($won['title']) ?></h3><span class="auction-status status-ended">Ended</span></div><div class="auction-prices"><p>Won amount <strong>Rwf <?= number_format((float) $won['final_price'], 2) ?></strong></p><p>Closed <strong><?= $escape(date('M j, Y g:i A', strtotime((string) $won['closed_at']))) ?></strong></p></div><div class="auction-card-footer"><span>Winner: <?= $escape($won['winner_name'] ?? 'Buyer') ?></span><button class="view-auction-button" type="button">Pay to Collect</button></div></div></article>
                <?php endforeach; endif; ?>
            </div>
        </section>

        <dialog class="dashboard-action-dialog" id="edit-bid-dialog" aria-labelledby="edit-bid-title">
            <button class="dialog-close" type="button" data-close-dialog aria-label="Close edit bid dialog">&times;</button>
            <section class="dashboard-action-panel"><p class="section-eyebrow">Update your offer</p><h2 id="edit-bid-title">Edit Your Bid</h2><p class="dashboard-dialog-item" id="edit-bid-item"></p>
                <form id="edit-bid-form" class="dashboard-action-form" method="post" action="<?= $escape(app_url('index.php?route=dashboard')) ?>">
                    <input type="hidden" name="form_type" value="edit_bid"><input type="hidden" name="csrf_token" value="<?= $escape(session_csrf_token()) ?>"><input type="hidden" name="bid_id" value="">
                    <div class="form-field"><label for="new-bid-amount">New bid amount</label><input type="number" id="new-bid-amount" name="amount" min="0.01" step="0.01" placeholder="Enter a new amount" required></div>
                    <div class="dashboard-dialog-actions"><button class="dashboard-secondary-button" type="button" data-close-dialog>Cancel</button><button class="join-submit" type="submit">Save bid</button></div>
                </form>
            </section>
        </dialog>
        <dialog class="dashboard-action-dialog" id="delete-bid-dialog" aria-labelledby="delete-bid-title">
            <button class="dialog-close" type="button" data-close-dialog aria-label="Close delete bid dialog">&times;</button>
            <section class="dashboard-action-panel"><p class="section-eyebrow">Manage your bids</p><h2 id="delete-bid-title">Leave This Auction?</h2><p class="dashboard-dialog-item" id="delete-bid-item"></p><p class="dashboard-delete-copy">This removes the item from your bidding list.</p>
                <form id="delete-bid-form" class="dashboard-dialog-actions" method="post" action="<?= $escape(app_url('index.php?route=dashboard')) ?>"><input type="hidden" name="form_type" value="delete_bid"><input type="hidden" name="csrf_token" value="<?= $escape(session_csrf_token()) ?>"><input type="hidden" name="bid_id" value=""><button class="dashboard-secondary-button" type="button" data-close-dialog>Cancel</button><button class="dashboard-confirm-delete" type="submit">Delete bid</button></form>
            </section>
        </dialog>
    <?php elseif ($role === 'seller'): ?>
        <section class="dashboard-section" id="owned-auctions" aria-labelledby="owned-auctions-title">
            <div class="listing-heading">
                <div><p class="section-eyebrow">Your listings</p><h2 id="owned-auctions-title">Auctions You Own</h2></div>
                <a class="view-auction-button" href="<?= $escape(app_url('index.php?route=create-auction')) ?>">Create an item</a>
            </div>
            <div class="auction-grid">
                <?php if (!$sellerItems): ?>
                    <p class="dashboard-empty-state">No items yet, <?= $escape($currentUser['username']) ?>. Place an item for auction to see it here.</p>
                <?php else: foreach ($sellerItems as $item): ?>
                    <?php
                    $ended = strtotime((string) $item['end_time']) <= time();
                    $statusText = $ended ? 'Ended' : 'Active';
                    $statusClass = $ended ? 'status-ended' : 'status-active';
                    $endTimeInput = date('Y-m-d\TH:i', strtotime((string) $item['end_time']));
                    ?>
                    <article class="auction-card" data-item-id="<?= (int) $item['item_id'] ?>" data-description="<?= $escape($item['description']) ?>" data-end-time="<?= $escape($endTimeInput) ?>">
                        <div class="auction-image" role="img" aria-label="Item picture placeholder"><span>ITEM PICTURE</span><span class="time-badge"><?= $ended ? 'Auction ended' : 'Ends ' . $escape(date('M j, Y g:i A', strtotime((string) $item['end_time']))) ?></span></div>
                        <div class="auction-card-content">
                            <div class="auction-card-heading"><h3><?= $escape($item['title']) ?></h3><span class="auction-status <?= $statusClass ?>"><?= $statusText ?></span></div>
                            <div class="auction-prices"><p>Starting price <strong>Rwf <?= number_format((float) $item['starting_price'], 2) ?></strong></p><p>Current highest bid <strong>Rwf <?= number_format((float) ($item['highest_bid'] ?? $item['starting_price']), 2) ?></strong></p></div>
                            <div class="auction-card-footer"><span><?= (int) $item['bid_count'] ?> bids</span><?php if ($ended): ?><?php if (empty($item['auction_id'])): ?><form method="post" action="<?= $escape(app_url('index.php?route=close-auction')) ?>"><input type="hidden" name="csrf_token" value="<?= $escape(session_csrf_token()) ?>"><input type="hidden" name="item_id" value="<?= (int) $item['item_id'] ?>"><button class="view-auction-button" type="submit">Win Item</button></form><?php else: ?><span class="seller-settlement-note">Wait for buyer payment</span><?php endif; ?><?php else: ?><button class="auction-details-button" type="button">View details</button><button class="dashboard-action-button" type="button" data-owned-action="edit">Edit</button><button class="dashboard-action-button dashboard-delete-button" type="button" data-owned-action="delete">Delete</button><?php endif; ?></div>
                        </div>
                    </article>
                <?php endforeach; endif; ?>
            </div>
        </section>

        <dialog class="dashboard-action-dialog" id="edit-owned-item-dialog" aria-labelledby="edit-owned-item-title">
            <button class="dialog-close" type="button" data-close-dialog aria-label="Close edit item dialog">&times;</button>
            <section class="dashboard-action-panel"><p class="section-eyebrow">Update your listing</p><h2 id="edit-owned-item-title">Edit Auction Item</h2>
                <form class="join-form owned-item-edit-form" id="edit-owned-item-form" method="post" action="<?= $escape(app_url('index.php?route=dashboard')) ?>">
                    <input type="hidden" name="form_type" value="edit_item"><input type="hidden" name="csrf_token" value="<?= $escape(session_csrf_token()) ?>"><input type="hidden" name="item_id" value="">
                    <div class="form-field"><label for="owned-item-title">Title</label><input type="text" id="owned-item-title" name="title" maxlength="150" required></div>
                    <div class="form-field"><label for="owned-item-description">Description</label><textarea id="owned-item-description" name="description" rows="5" required></textarea></div>
                    <div class="form-field"><label for="owned-item-price">Starting price</label><input type="number" id="owned-item-price" name="starting_price" min="0.01" step="0.01" required></div>
                    <div class="form-field"><label for="owned-item-end-time">End time</label><input type="datetime-local" id="owned-item-end-time" name="end_time" required></div>
                    <div class="dashboard-dialog-actions"><button class="dashboard-secondary-button" type="button" data-close-dialog>Cancel</button><button class="join-submit" type="submit">Save changes</button></div>
                </form>
            </section>
        </dialog>
        <dialog class="dashboard-action-dialog" id="delete-owned-item-dialog" aria-labelledby="delete-owned-item-title">
            <button class="dialog-close" type="button" aria-label="Close delete item dialog" data-close-dialog>&times;</button>
            <section class="dashboard-action-panel"><p class="section-eyebrow">Manage your listing</p><h2 id="delete-owned-item-title">Delete Auction Item?</h2><p class="dashboard-dialog-item" id="delete-owned-item-name"></p><p class="dashboard-delete-copy">This also removes bids placed on this item.</p>
                <form class="dashboard-dialog-actions" id="delete-owned-item-form" method="post" action="<?= $escape(app_url('index.php?route=dashboard')) ?>"><input type="hidden" name="form_type" value="delete_item"><input type="hidden" name="csrf_token" value="<?= $escape(session_csrf_token()) ?>"><input type="hidden" name="item_id" value=""><button class="dashboard-secondary-button" type="button" data-close-dialog>Cancel</button><button class="dashboard-confirm-delete" type="submit">Delete item</button></form>
            </section>
        </dialog>
    <?php endif; ?>
</main>
<script>window.AUCTION_API_URL = <?= json_encode(app_url('index.php?route=auction-api')) ?>; window.AUCTION_CSRF_TOKEN = <?= json_encode(session_csrf_token()) ?>;</script>
<script src="<?= $escape(asset_url('js/auction-ui.js')) ?>"></script>
<script src="<?= $escape(asset_url('js/auction.js')) ?>?v=dashboard-actions-2"></script>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
