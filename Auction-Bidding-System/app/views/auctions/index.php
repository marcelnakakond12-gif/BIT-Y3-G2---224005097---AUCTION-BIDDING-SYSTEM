<?php
require_once __DIR__ . '/../../../includes/paths.php';
$pageTitle = 'Auctions';
if (current_user() !== null) {
    include __DIR__ . '/../layouts/auth-header.php';
} else {
    include __DIR__ . '/../layouts/guest-header.php';
}
$escape = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<main class="auction-home">
    <section class="auction-listing" aria-labelledby="available-auctions-title">
        <div class="listing-heading">
            <div><p class="section-eyebrow">Find your next win</p><h1 id="available-auctions-title">Available Auctions</h1></div>
            <?php if ($role === 'seller'): ?><a class="create-btn" href="<?= $escape(app_url('index.php?route=create-auction')) ?>">Create Auction item</a><?php endif; ?>
        </div>
        <?php if ($bidError !== null && $bidError !== ''): ?><p class="flash-message flash-error" role="alert"><?= $escape($bidError) ?></p><?php endif; ?>
        <?php if ($auctionSuccess !== null && $auctionSuccess !== ''): ?><p class="flash-message flash-success" role="status" data-auto-dismiss><?= $escape($auctionSuccess) ?></p><?php endif; ?>
        <div class="filter-bar">
            <div class="filter-group"><label for="project-search">Search:</label><input type="text" id="project-search" placeholder="Search by title..." class="form-control"></div>
            <div class="filter-group"><label for="status-filter">Status:</label><select id="status-filter" class="form-control"><option value="">All Statuses</option><option value="active">Active</option></select></div>
        </div>
        <div class="auction-grid">
            <?php if (!$availableItems): ?>
                <p class="dashboard-empty-state">There are no available auction items right now. Please check back later.</p>
            <?php else: foreach ($availableItems as $item): ?>
                <article class="auction-card" data-item-id="<?= (int) $item['item_id'] ?>" data-description="<?= $escape($item['description']) ?>">
                    <div class="auction-image" role="img" aria-label="Item picture placeholder"><span>ITEM PICTURE</span><span class="time-badge">Ends <?= $escape(date('M j, Y g:i A', strtotime((string) $item['end_time']))) ?></span></div>
                    <div class="auction-card-content">
                        <div class="auction-card-heading"><h3><?= $escape($item['title']) ?></h3><span class="auction-status status-active">Active</span></div>
                        <div class="auction-prices">
                            <p>Starting price <strong>Rwf <?= number_format((float) $item['starting_price'], 2) ?></strong></p>
                            <p>Current highest bid <strong><?= $item['highest_bid'] === null ? '—' : 'Rwf ' . number_format((float) $item['highest_bid'], 2) ?></strong></p>
                        </div>
                        <div class="auction-card-footer"><span><?= (int) $item['bid_count'] ?> bids</span><?php if ($role === 'buyer' && (int) $item['seller_id'] !== (int) $currentUser['id']): ?><button class="view-auction-button" type="button" data-bid-item="<?= (int) $item['item_id'] ?>">Be a Winner</button><?php endif; ?></div>
                    </div>
                </article>
            <?php endforeach; endif; ?>
        </div>
    </section>

    <?php if ($role === 'buyer'): ?>
        <dialog class="bid-dialog" id="place-bid" aria-labelledby="place-bid-title">
            <button class="dialog-close" id="close-bid-dialog" type="button" aria-label="Close bid dialog">&times;</button>
            <p class="section-eyebrow">Make your move</p><h2 id="place-bid-title">Place Your Amount</h2>
            <p class="bid-item-name" id="bid-item-name" aria-live="polite"></p>
            <?php if ($bidError !== null && $bidError !== ''): ?><p class="flash-message flash-error" role="alert"><?= $escape($bidError) ?></p><?php endif; ?>
            <form class="bid-form" id="bid-form" action="<?= $escape(app_url('index.php?route=auctions#place-bid')) ?>" method="post" data-validate="bid" novalidate>
                <input type="hidden" name="form_type" value="bid"><input type="hidden" name="csrf_token" value="<?= $escape(session_csrf_token()) ?>"><input type="hidden" name="item_id" id="bid-item-id" value="<?= $submittedForm === 'bid' ? (int) validation_input_string($_POST, 'item_id') : '' ?>">
                <div class="form-field"><label for="bid-amount">Your bid amount</label><input type="number" id="bid-amount" name="bid_amount" min="0.01" step="0.01" placeholder="Enter amount" value="<?= $submittedForm === 'bid' ? $escape(validation_input_string($_POST, 'bid_amount')) : '' ?>"<?= validation_invalid_attribute('bid_amount', $submittedForm === 'bid' ? $serverValidationErrors : []) ?> required><small class="field-error" aria-live="polite"><?= validation_error_for('bid_amount', $submittedForm === 'bid' ? $serverValidationErrors : []) ?></small></div>
                <button class="join-submit" type="submit">Place bid</button>
            </form>
        </dialog>
    <?php endif; ?>
</main>
<script>window.AUCTION_API_URL = <?= json_encode(app_url('index.php?route=auction-api')) ?>; window.AUCTION_CSRF_TOKEN = <?= json_encode(session_csrf_token()) ?>;</script>
<script src="<?= $escape(asset_url('js/app.js')) ?>"></script>
<script src="<?= $escape(asset_url('js/auction.js')) ?>"></script>
<script src="<?= $escape(asset_url('js/validation.js')) ?>"></script>
<script src="<?= $escape(asset_url('js/auction-ui.js')) ?>"></script>
<?php if ($role === 'buyer' && (($submittedForm === 'bid' && $serverValidationErrors) || ($bidError !== null && $bidError !== ''))): ?><script>document.getElementById('place-bid')?.showModal();</script><?php endif; ?>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
