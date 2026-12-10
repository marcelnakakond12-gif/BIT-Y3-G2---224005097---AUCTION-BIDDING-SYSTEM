<?php
require_once __DIR__ . '/../../../includes/paths.php';
require_once __DIR__ . '/../../../includes/session.php';
$pageTitle = 'Results';
$currentUser = current_user();
if ($currentUser !== null) include __DIR__ . '/../layouts/auth-header.php';
else include __DIR__ . '/../layouts/guest-header.php';
$escape = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<main class="auction-home results-page">
    <section class="auction-listing" aria-labelledby="results-title">
        <div class="listing-heading"><div><p class="section-eyebrow">Completed auctions</p><h1 id="results-title">Results</h1></div></div>
        <div class="auction-grid">
            <?php if (!$results): ?><p class="dashboard-empty-state">There are no completed auction results yet.</p><?php else: foreach ($results as $result): ?>
                <article class="auction-card">
                    <div class="auction-image" role="img" aria-label="Item picture placeholder"><span>ITEM PICTURE</span><span class="time-badge">Auction ended</span></div>
                    <div class="auction-card-content">
                        <div class="auction-card-heading"><h2><?= $escape($result['title']) ?></h2><span class="auction-status status-ended">Ended</span></div>
                        <p class="results-description"><?= nl2br($escape($result['description'])) ?></p>
                        <div class="auction-prices"><p>Winner <strong><?= $escape($result['winner_name'] ?? 'No winner') ?></strong></p><p>Won amount <strong><?= $result['final_price'] === null ? 'No winning bid' : 'Rwf ' . number_format((float) $result['final_price'], 2) ?></strong></p><p>Closed date <strong><?= $escape(date('M j, Y g:i A', strtotime((string) $result['closed_at']))) ?></strong></p></div>
                        <?php if (($role ?? '') === 'buyer' && (int) ($result['winner_id'] ?? 0) === (int) ($currentUser['id'] ?? 0)): ?><div class="auction-card-footer"><button class="view-auction-button" type="button">Pay to Collect</button></div><?php endif; ?>
                    </div>
                </article>
            <?php endforeach; endif; ?>
        </div>
    </section>
</main>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
