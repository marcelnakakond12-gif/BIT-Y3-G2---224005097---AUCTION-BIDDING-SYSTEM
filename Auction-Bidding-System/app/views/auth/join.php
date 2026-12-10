<?php
require_once __DIR__ . '/../../../includes/paths.php';
require_once __DIR__ . '/../../../includes/session.php';
$pageTitle = 'Join';
include __DIR__ . '/../layouts/guest-header.php';
?>
<main class="join-page">
        <section id="login" class="join-panel" aria-labelledby="login-title">
            <p class="section-eyebrow">Welcome back</p>
            <h2 id="login-title">Log in to your account</h2>
            <p class="join-description">Enter your email and password to continue.</p>
            <?php if ($loginFlash !== null): ?><p class="flash-message flash-error" role="alert"><?= htmlspecialchars($loginFlash, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
            <?php if ($registrationSuccess !== ''): ?><p class="flash-message flash-success" role="status"><?= htmlspecialchars($registrationSuccess, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>

            <form class="join-form" action="#login" method="post" data-validate="login" novalidate>
                <input type="hidden" name="form_type" value="login">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(session_csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                <div class="form-field">
                    <label for="login-email">Email address</label>
                    <input type="email" id="login-email" name="login_email" autocomplete="email" placeholder="you@example.com" value="<?= htmlspecialchars(validation_input_string($_POST, 'login_email'), ENT_QUOTES, 'UTF-8') ?>"<?= validation_invalid_attribute('login_email', $submittedForm === 'login' ? $serverValidationErrors : []) ?> required>
                    <small class="field-error" aria-live="polite"><?= validation_error_for('login_email', $submittedForm === 'login' ? $serverValidationErrors : []) ?></small>
                </div>
                <div class="form-field">
                    <label for="login-password">Password</label>
                    <div class="password-input-wrap">
                        <input type="password" id="login-password" name="login_password" autocomplete="current-password" placeholder="Enter your password"<?= validation_invalid_attribute('login_password', $submittedForm === 'login' ? $serverValidationErrors : []) ?> required>
                        <button class="password-toggle" type="button" aria-label="Show password" aria-pressed="false" aria-controls="login-password">
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <small class="field-error" aria-live="polite"><?= validation_error_for('login_password', $submittedForm === 'login' ? $serverValidationErrors : []) ?></small>
                </div>
                <button class="join-submit" type="submit">Log in</button>
            </form>
            <button class="client-trigger" id="open-registration" type="button" aria-haspopup="dialog" aria-controls="registration-dialog">Be Our Client</button>
        </section>

        <dialog class="registration-dialog" id="registration-dialog" aria-labelledby="join-title">
            <section id="create-account" class="join-panel" aria-labelledby="join-title">
                <button class="dialog-close" type="button" aria-label="Close registration dialog">&times;</button>
                <p class="section-eyebrow">Create your account</p>
                <h2 id="join-title">Join the Auction Bidding System</h2>
                <p class="join-description">Sign up to explore auctions and take part in the bidding.</p>

                <form class="join-form" action="<?= htmlspecialchars(app_url('index.php?route=join#create-account'), ENT_QUOTES, 'UTF-8') ?>" method="post" data-validate="register" novalidate>
                    <input type="hidden" name="form_type" value="register">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(session_csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                    <?php if ($registrationError !== ''): ?><p class="form-error" role="alert"><?= htmlspecialchars($registrationError, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
                    <div class="form-field">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" autocomplete="username" placeholder="Choose a username" value="<?= htmlspecialchars(validation_input_string($_POST, 'username'), ENT_QUOTES, 'UTF-8') ?>"<?= validation_invalid_attribute('username', $submittedForm === 'register' ? $serverValidationErrors : []) ?> required>
                        <small class="field-error" aria-live="polite"><?= validation_error_for('username', $submittedForm === 'register' ? $serverValidationErrors : []) ?></small>
                    </div>
                    <div class="form-field">
                        <label for="email">Email address</label>
                        <input type="email" id="email" name="email" autocomplete="email" placeholder="you@example.com" value="<?= htmlspecialchars(validation_input_string($_POST, 'email'), ENT_QUOTES, 'UTF-8') ?>"<?= validation_invalid_attribute('email', $submittedForm === 'register' ? $serverValidationErrors : []) ?> required>
                        <small class="field-error" aria-live="polite"><?= validation_error_for('email', $submittedForm === 'register' ? $serverValidationErrors : []) ?></small>
                    </div>
                    <div class="form-field">
                        <label for="password">Password</label>
                        <div class="password-input-wrap">
                            <input type="password" id="password" name="password" autocomplete="new-password" placeholder="Create a password"<?= validation_invalid_attribute('password', $submittedForm === 'register' ? $serverValidationErrors : []) ?> required>
                            <button class="password-toggle" type="button" aria-label="Show password" aria-pressed="false" aria-controls="password">
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        <small class="field-error" aria-live="polite"><?= validation_error_for('password', $submittedForm === 'register' ? $serverValidationErrors : []) ?></small>
                    </div>
                    <div class="form-field">
                        <label for="role">Role</label>
                        <select id="role" name="role"<?= validation_invalid_attribute('role', $submittedForm === 'register' ? $serverValidationErrors : []) ?> required>
                            <option value="" disabled<?= validation_input_string($_POST, 'role') === '' ? ' selected' : '' ?>>Select your role</option>
                            <option value="buyer"<?= validation_input_string($_POST, 'role') === 'buyer' ? ' selected' : '' ?>>Buyer</option>
                            <option value="seller"<?= validation_input_string($_POST, 'role') === 'seller' ? ' selected' : '' ?>>Seller</option>
                        </select>
                        <small class="field-error" aria-live="polite"><?= validation_error_for('role', $submittedForm === 'register' ? $serverValidationErrors : []) ?></small>
                    </div>
                    <div class="form-field">
                        <label for="creation-date">Date of creation</label>
                        <input type="date" id="creation-date" name="creation_date" value="<?= htmlspecialchars(validation_input_string($_POST, 'creation_date'), ENT_QUOTES, 'UTF-8') ?>"<?= validation_invalid_attribute('creation_date', $submittedForm === 'register' ? $serverValidationErrors : []) ?> required>
                        <small class="field-error" aria-live="polite"><?= validation_error_for('creation_date', $submittedForm === 'register' ? $serverValidationErrors : []) ?></small>
                    </div>
                    <button class="join-submit" type="submit">Create account</button>
                </form>
            </section>
        </dialog>
    </main>

<style>
    .password-input-wrap { position: relative; }
    .password-input-wrap input { padding-right: 46px; }
    .password-toggle {
        position: absolute;
        top: 50%;
        right: 8px;
        display: grid;
        width: 32px;
        height: 32px;
        padding: 5px;
        place-items: center;
        color: #596579;
        background: transparent;
        border: 0;
        border-radius: 6px;
        cursor: pointer;
        transform: translateY(-50%);
    }
    .password-toggle:hover { color: #1645bd; }
    .password-toggle:focus-visible { outline: 2px solid #2457d6; outline-offset: 1px; }
    .password-toggle svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 1.8; }
</style>

<script src="<?= htmlspecialchars(asset_url('js/validation.js'), ENT_QUOTES, 'UTF-8') ?>"></script>
<script>
    document.querySelectorAll('.password-toggle').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const password = document.getElementById(toggle.getAttribute('aria-controls'));
            const isVisible = password.type === 'password';
            password.type = isVisible ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', String(isVisible));
            toggle.setAttribute('aria-label', isVisible ? 'Hide password' : 'Show password');
        });
    });

    const creationDate = document.getElementById("creation-date");
    if (creationDate && !creationDate.value) creationDate.valueAsDate = new Date();
    <?php if (($submittedForm === 'register' && $serverValidationErrors) || $registrationError !== ''): ?>
    document.getElementById("registration-dialog")?.showModal();
    <?php endif; ?>
</script>
<?php include __DIR__ . '/../layouts/footer.php'; ?>

