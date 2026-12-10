<?php
require_once __DIR__ . '/../includes/paths.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../app/supports/flash.php';
if (isset($_GET['route'])) {
    require __DIR__ . '/../routes/web.php';
    exit;
}
require_once __DIR__ . '/../app/controllers/homeController.php';
$logoutSuccess = get_flash('logout_success');
$logoutError = get_flash('logout_error');
$pageTitle = 'Home';
if (current_user() !== null) {
    include __DIR__ . '/../app/views/layouts/auth-header.php';
} else {
    include __DIR__ . '/../app/views/layouts/guest-header.php';
}
?>
<main class="auction-home">
        <section class="platform-intro" aria-labelledby="platform-title">
            <p class="intro-eyebrow">Discover • Bid • Win</p>
            <h1 id="platform-title">Auction Bidding System</h1>
            <p class="platform-description">Explore unique items, follow live auctions, and place your bid for a chance to win.</p>
            <?php if ($logoutSuccess !== null): ?><p class="flash-message flash-success" role="status" data-auto-dismiss><?= htmlspecialchars($logoutSuccess, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
            <?php if ($logoutError !== null): ?><p class="flash-message flash-error" role="alert" data-auto-dismiss><?= htmlspecialchars($logoutError, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
        </section>

        <section class="auction-listing" id="auctions" aria-labelledby="auction-listing-title">
            <div class="listing-heading">
                <div>
                    <p class="section-eyebrow">Find your next win</p>
                    <h2 id="auction-listing-title">Featured Auctions</h2>
                </div>
                <a class="all-auctions-link" href="<?= htmlspecialchars(app_url('index.php?route=join'), ENT_QUOTES, 'UTF-8') ?>">Browse all auctions <span aria-hidden="true">→</span></a>
            </div>

                        <div class="auction-grid">
                <?php if ($featuredItems === []): ?>
                    <p>No active auctions are available right now.</p>
                <?php else: foreach ($featuredItems as $item): ?>
                    <?php
                    $secondsRemaining = max(0, strtotime((string) $item['end_time']) - time());
                    $daysRemaining = intdiv($secondsRemaining, 86400);
                    $hoursRemaining = intdiv($secondsRemaining % 86400, 3600);
                    $minutesRemaining = intdiv($secondsRemaining % 3600, 60);
                    $timeRemaining = $daysRemaining > 0
                        ? $daysRemaining . 'd ' . $hoursRemaining . 'h left'
                        : ($hoursRemaining > 0 ? $hoursRemaining . 'h ' . $minutesRemaining . 'm left' : $minutesRemaining . 'm left');
                    ?>
                    <article class="auction-card">
                        <div class="auction-image" role="img" aria-label="Item picture placeholder"><span>ITEM PICTURE</span><span class="time-badge"><?= htmlspecialchars($timeRemaining, ENT_QUOTES, 'UTF-8') ?></span></div>
                        <div class="auction-card-content">
                            <div class="auction-card-heading"><h3><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></h3><span class="auction-status status-active">Active</span></div>
                            <div class="auction-prices"><p>Starting price <strong>Rwf <?= number_format((float) $item['starting_price'], 2) ?></strong></p><p>Current highest bid <strong><?= $item['highest_bid'] === null ? '—' : 'Rwf ' . number_format((float) $item['highest_bid'], 2) ?></strong></p></div>
                            <div class="auction-card-footer"><span><?= (int) $item['bid_count'] ?> bids</span><a class="view-auction-button" href="<?= htmlspecialchars(app_url('index.php?route=join'), ENT_QUOTES, 'UTF-8') ?>">Join to continue</a></div>
                        </div>
                    </article>
                <?php endforeach; endif; ?>
            </div>
        </section>
    </main>

<?php include __DIR__ . '/../app/views/layouts/footer.php'; ?>

