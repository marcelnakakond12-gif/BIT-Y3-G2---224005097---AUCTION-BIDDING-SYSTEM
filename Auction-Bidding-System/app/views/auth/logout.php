<?php
require_once __DIR__ . '/../../../includes/paths.php';
$pageTitle = 'Log Out';
include __DIR__ . '/../layouts/auth-header.php';
?>
<main class="join-page">
    <section class="join-panel" aria-labelledby="logout-title">
        <p class="section-eyebrow">Your account</p>
        <h1 id="logout-title">Confirm to log out</h1>
        <p class="join-description">Are you sure you want to log out?</p>
        <form class="logout-confirmation-form" action="<?= htmlspecialchars(app_url('index.php?route=logout'), ENT_QUOTES, 'UTF-8') ?>" method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(session_csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
            <button class="join-submit" type="submit">Log Out</button>
            <a class="dashboard-secondary-button" href="<?= htmlspecialchars(app_url('index.php?route=dashboard'), ENT_QUOTES, 'UTF-8') ?>">Cancel</a>
        </form>
    </section>
</main>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
