<footer class="site-footer" id="contact">
    <div class="footer-content">
        <section class="footer-brand" aria-labelledby="footer-platform-title">
            <h2 id="footer-platform-title">Auction Bidding System</h2>
            <p>Discover unique items and take part in auctions from anywhere.</p>
        </section>
        <section class="footer-contact" aria-labelledby="support-contact-title">
            <h2 id="support-contact-title">Supporter Contact</h2>
            <p>Questions or want to support the platform? Get in touch.</p>
            <p>support@auctionbidding.example</p>
            <p>+27 (0) 00 000 0000</p>
        </section>
    </div>
    <div class="footer-bottom">
        <p>© <span id="copyright-year">2026</span> Auction Bidding System. All rights reserved.</p>
    </div>
</footer>
<script>document.getElementById("copyright-year").textContent = new Date().getFullYear();</script>
<script>
    document.querySelectorAll('[data-auto-dismiss]').forEach((message) => {
        window.setTimeout(() => {
            message.classList.add('flash-message-hidden');
            window.setTimeout(() => message.remove(), 250);
        }, 4000);
    });
</script>
<script src="<?= htmlspecialchars(asset_url('js/modal.js'), ENT_QUOTES, 'UTF-8') ?>"></script>
</body>
</html>
