<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/paths.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../services/validation.php';
require_once __DIR__ . '/../supports/flash.php';
require_once __DIR__ . '/../supports/redirect.php';

if (($route ?? '') === 'logout') {
    if (current_user() === null) {
        redirect_to(app_url('index.php'));
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $pageTitle = 'Log Out';
        require __DIR__ . '/../views/auth/logout.php';
        exit;
    }

    if (!session_csrf_token_is_valid($_POST['csrf_token'] ?? null)) {
        set_flash('logout_error', 'Your session expired. Please try again.');
        redirect_to(app_url('index.php'));
    }

    destroy_user_session();
    set_flash('logout_success', 'You have logged out successfully.');
    header('Location: ' . app_url('index.php'), true, 303);
    exit;
}

$registrationError = '';
$registrationSuccess = $_SESSION['registration_success'] ?? '';
unset($_SESSION['registration_success']);
$loginFlash = get_flash('error');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $submittedForm === 'login') {
    if (!session_csrf_token_is_valid($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Your session expired. Please try again.');
        redirect_to(app_url('index.php?route=join#login'));
    }

    if (!$serverValidationErrors) {
        try {
            require_once __DIR__ . '/../../config/database.php';
            $authenticatedUser = authenticate_user(
                get_database_connection(),
                validation_input_string($_POST, 'login_email'),
                validation_input_string($_POST, 'login_password')
            );

            if ($authenticatedUser === null) {
                set_flash('error', 'Email or password is incorrect. Please try again.');
                redirect_to(app_url('index.php?route=join#login'));
            }

            start_user_session($authenticatedUser);
            set_flash('success', 'Welcome, ' . ($authenticatedUser['username'] ?: $authenticatedUser['email']) . '!');
            redirect_to_dashboard();
        } catch (Throwable $exception) {
            error_log('Login could not be completed: ' . $exception->getMessage());
            set_flash('error', 'Login is temporarily unavailable. Please try again.');
            redirect_to(app_url('index.php?route=join#login'));
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $submittedForm === 'register') {
    if (!session_csrf_token_is_valid($_POST['csrf_token'] ?? null)) {
        $registrationError = 'Your session expired. Please submit the form again.';
    } elseif (!$serverValidationErrors) {
        try {
            require_once __DIR__ . '/../../config/database.php';
            require_once __DIR__ . '/../models/users.php';

            $passwordHash = password_hash(validation_input_string($_POST, 'password'), PASSWORD_DEFAULT);
            if ($passwordHash === false) {
                throw new RuntimeException('Password hashing failed.');
            }

            $userModel = new Users(get_database_connection());
            $userModel->create([
                'username' => trim(validation_input_string($_POST, 'username')),
                'email' => trim(validation_input_string($_POST, 'email')),
                'password_hash' => $passwordHash,
                'role' => validation_input_string($_POST, 'role'),
            ]);

            $_SESSION['registration_success'] = 'Your account was created. You can now log in.';
            header('Location: ' . app_url('index.php?route=join#login'), true, 303);
            exit;
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                $registrationError = 'An account with that email address already exists.';
            } else {
                error_log('Registration could not be completed: ' . $exception->getMessage());
                $registrationError = 'Registration is temporarily unavailable. Please try again later.';
            }
        } catch (Throwable $exception) {
            error_log('Registration could not be completed: ' . $exception->getMessage());
            $registrationError = 'Registration is temporarily unavailable. Please try again later.';
        }
    }
}

require __DIR__ . '/../views/auth/join.php';
