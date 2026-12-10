<?php
require_once __DIR__ . '/../../../includes/paths.php';
require_once __DIR__ . '/../../../includes/session.php';
$pageTitle = 'About';
if (current_user() !== null) {
    include __DIR__ . '/../layouts/auth-header.php';
} else {
    include __DIR__ . '/../layouts/guest-header.php';
}
?>
<main class="about-page">
        <section class="about-welcome" aria-labelledby="about-title">
            <p class="section-eyebrow">Discover • Bid • Win</p>
            <h1 id="about-title">Welcome to the Auction Bidding System</h1>
            <p>A place for buyers to discover interesting items and for sellers to connect with bidders through clear, time-limited auctions.</p>
        </section>

        <section class="about-how" aria-labelledby="how-it-works-title">
            <h2 id="how-it-works-title">How the Platform Works</h2>
            <p>Sellers create listings with item details, pricing, and auction dates. Buyers review listings and place valid bids before the closing time. The highest eligible bidder wins and follows the payment instructions.</p>
        </section>

        <div class="participation-grid">
            <section class="participation-card" aria-labelledby="buyer-steps-title">
                <p class="section-eyebrow">For buyers</p>
                <h2 id="buyer-steps-title">How to Bid</h2>
                <ol class="participation-steps">
                    <li>Register and log in to your account.</li>
                    <li>Browse available auction items.</li>
                    <li>Read the item description carefully.</li>
                    <li>Check the starting price and current highest bid.</li>
                    <li>Check the minimum bid increment.</li>
                    <li>Check the auction closing date and time.</li>
                    <li>Enter a valid bid amount.</li>
                    <li>Confirm your bid.</li>
                    <li>Monitor your bidding status.</li>
                    <li>If you win, follow the payment instructions.</li>
                </ol>
            </section>

            <section class="participation-card" aria-labelledby="seller-steps-title">
                <p class="section-eyebrow">For sellers</p>
                <h2 id="seller-steps-title">How to Create an Auction</h2>
                <ol class="participation-steps">
                    <li>Register and log in.</li>
                    <li>Navigate to Create Auction.</li>
                    <li>Provide the item name.</li>
                    <li>Upload clear product images.</li>
                    <li>Write an accurate product description.</li>
                    <li>Set the starting price.</li>
                    <li>Set the minimum bid increment.</li>
                    <li>Set the auction opening and closing dates.</li>
                    <li>Review the information.</li>
                    <li>Submit the auction for publication.</li>
                </ol>
            </section>
        </div>
    </main>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

