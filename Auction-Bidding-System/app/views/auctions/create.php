<?php
require_once __DIR__ . '/../../../includes/paths.php';
require_once __DIR__ . '/../../services/validation.php';
$pageTitle = 'Create Auction';
include __DIR__ . '/../layouts/auth-header.php';
?>
<main class="join-page">
        <section id="create-auction" class="join-panel" aria-labelledby="create-auction-title">
            <p class="section-eyebrow">Sell an item</p>
            <h1 id="create-auction-title">Create an auction</h1>
            <p class="join-description">Add the details for the item you want to auction.</p>
            <?php if ($createError !== null && $createError !== ''): ?><p class="flash-message flash-error" role="alert"><?= htmlspecialchars($createError, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>

            <form class="join-form" action="<?= htmlspecialchars(app_url('index.php?route=create-auction#create-auction'), ENT_QUOTES, 'UTF-8') ?>" method="post" data-validate="auction" novalidate>
                <input type="hidden" name="form_type" value="auction">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(session_csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                <div class="form-field">
                    <label for="email">Contact email</label>
                    <input type="email" id="email" name="email" autocomplete="email" placeholder="you@example.com" maxlength="254" value="<?= $submittedForm === 'auction' ? htmlspecialchars(validation_input_string($_POST, 'email'), ENT_QUOTES, 'UTF-8') : '' ?>"<?= validation_invalid_attribute('email', $submittedForm === 'auction' ? $serverValidationErrors : []) ?> required>
                    <small class="field-error" aria-live="polite"><?= validation_error_for('email', $submittedForm === 'auction' ? $serverValidationErrors : []) ?></small>
                </div>
                <div class="form-field">
                    <label for="item-title">Title</label>
                    <input type="text" id="item-title" name="title" minlength="3" maxlength="100" placeholder="Enter an item title" value="<?= $submittedForm === 'auction' ? htmlspecialchars(validation_input_string($_POST, 'title'), ENT_QUOTES, 'UTF-8') : '' ?>"<?= validation_invalid_attribute('title', $submittedForm === 'auction' ? $serverValidationErrors : []) ?> required>
                    <small class="field-error" aria-live="polite"><?= validation_error_for('title', $submittedForm === 'auction' ? $serverValidationErrors : []) ?></small>
                </div>
                <div class="form-field">
                    <label for="item-description">Description</label>
                    <textarea id="item-description" name="description" minlength="20" maxlength="2000" rows="5" placeholder="Describe the item"<?= validation_invalid_attribute('description', $submittedForm === 'auction' ? $serverValidationErrors : []) ?> required><?= $submittedForm === 'auction' ? htmlspecialchars(validation_input_string($_POST, 'description'), ENT_QUOTES, 'UTF-8') : '' ?></textarea>
                    <small class="field-error" aria-live="polite"><?= validation_error_for('description', $submittedForm === 'auction' ? $serverValidationErrors : []) ?></small>
                </div>
                <div class="form-field">
                    <label for="starting-price">Starting price</label>
                    <input type="number" id="starting-price" name="starting_price" min="0.01" step="0.01" placeholder="0.00" value="<?= $submittedForm === 'auction' ? htmlspecialchars(validation_input_string($_POST, 'starting_price'), ENT_QUOTES, 'UTF-8') : '' ?>"<?= validation_invalid_attribute('starting_price', $submittedForm === 'auction' ? $serverValidationErrors : []) ?> required>
                    <small class="field-error" aria-live="polite"><?= validation_error_for('starting_price', $submittedForm === 'auction' ? $serverValidationErrors : []) ?></small>
                </div>
                <div class="form-field">
                    <label for="end-time">End time</label>
                    <input type="datetime-local" id="end-time" name="end_time" value="<?= $submittedForm === 'auction' ? htmlspecialchars(validation_input_string($_POST, 'end_time'), ENT_QUOTES, 'UTF-8') : '' ?>"<?= validation_invalid_attribute('end_time', $submittedForm === 'auction' ? $serverValidationErrors : []) ?> required>
                    <small class="field-error" aria-live="polite"><?= validation_error_for('end_time', $submittedForm === 'auction' ? $serverValidationErrors : []) ?></small>
                </div>
                <button class="join-submit" type="submit">Add item</button>
            </form>
        </section>
    </main>

<script src="<?= htmlspecialchars(asset_url('js/validation.js'), ENT_QUOTES, 'UTF-8') ?>"></script>
<?php include __DIR__ . '/../layouts/footer.php'; ?>

