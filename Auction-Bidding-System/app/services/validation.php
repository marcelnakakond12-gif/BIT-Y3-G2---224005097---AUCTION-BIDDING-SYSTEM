<?php
/**
 * Server-side validation for the site's POST forms.
 * The returned errors are keyed by the form's POST field names.
 */

function validation_character_length(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

function validation_input_string(array $input, string $field): string
{
    $value = $input[$field] ?? '';
    return is_scalar($value) ? (string) $value : '';
}

function validation_is_positive_number($value): bool
{
    return is_scalar($value)
        && trim((string) $value) !== ''
        && is_numeric($value)
        && (float) $value > 0;
}

function validation_is_valid_amount(string $value): bool
{
    return preg_match('/^\d+(?:\.\d{1,2})?$/', $value) === 1
        && validation_is_positive_number($value);
}

function validate_bid_form(array $input): array
{
    $amount = trim(validation_input_string($input, 'bid_amount'));
    if ($amount === '') {
        return ['bid_amount' => 'Enter a bid amount.'];
    }
    if (!validation_is_valid_amount($amount)) {
        return ['bid_amount' => 'Bid amount must be a valid number greater than 0.00.'];
    }
    return [];
}

function validate_auction_form(array $input): array
{
    $errors = [];
    $title = trim(validation_input_string($input, 'title'));
    $description = trim(validation_input_string($input, 'description'));
    $startingPrice = trim(validation_input_string($input, 'starting_price'));
    $endTime = validation_input_string($input, 'end_time');

    if ($title === '') {
        $errors['title'] = 'Enter an item title.';
    } elseif (validation_character_length($title) < 3) {
        $errors['title'] = 'Title must be at least 3 characters.';
    } elseif (validation_character_length($title) > 100) {
        $errors['title'] = 'Title must be 100 characters or fewer.';
    }

    if ($description === '') {
        $errors['description'] = 'Enter an item description.';
    } elseif (validation_character_length($description) < 20) {
        $errors['description'] = 'Description must be at least 20 characters.';
    } elseif (validation_character_length($description) > 2000) {
        $errors['description'] = 'Description must be 2000 characters or fewer.';
    }

    if ($startingPrice === '') {
        $errors['starting_price'] = 'Enter a starting price.';
    } elseif (!validation_is_valid_amount($startingPrice)) {
        $errors['starting_price'] = 'Starting price must be a valid number greater than 0.00.';
    }

    if ($endTime === '') {
        $errors['end_time'] = 'Select an end time.';
    } else {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $endTime);
        $dateErrors = DateTimeImmutable::getLastErrors();
        if ($date === false || ($dateErrors !== false && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0)) || $date->format('Y-m-d\TH:i') !== $endTime) {
            $errors['end_time'] = 'Enter a valid end time.';
        } elseif ($date <= new DateTimeImmutable('now')) {
            $errors['end_time'] = 'End time must be in the future.';
        }
    }

    $email = trim(validation_input_string($input, 'email'));
    if ($email === '') {
        $errors['email'] = 'Contact email is required.';
    } elseif (validation_character_length($email) > 254 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Enter a valid email address.';
    }

    return $errors;
}

function validate_login_form(array $input): array
{
    $errors = [];
    $email = trim(validation_input_string($input, 'login_email'));
    $password = validation_input_string($input, 'login_password');

    if ($email === '') {
        $errors['login_email'] = 'Email address is required.';
    } elseif (validation_character_length($email) > 254 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['login_email'] = 'Enter a valid email address.';
    }

    if (trim($password) === '') {
        $errors['login_password'] = 'Password is required.';
    } elseif (validation_character_length($password) < 8) {
        $errors['login_password'] = 'Password must be at least 8 characters.';
    } elseif (validation_character_length($password) > 255) {
        $errors['login_password'] = 'Password must be 255 characters or fewer.';
    }

    return $errors;
}

function validate_registration_form(array $input): array
{
    $errors = [];
    $username = trim(validation_input_string($input, 'username'));
    $email = trim(validation_input_string($input, 'email'));
    $password = validation_input_string($input, 'password');
    $role = validation_input_string($input, 'role');
    $creationDate = validation_input_string($input, 'creation_date');

    if ($username === '') {
        $errors['username'] = 'Username is required.';
    } elseif (validation_character_length($username) < 3) {
        $errors['username'] = 'Username must be at least 3 characters.';
    } elseif (validation_character_length($username) > 50) {
        $errors['username'] = 'Username must be 50 characters or fewer.';
    }

    if ($email === '') {
        $errors['email'] = 'Email address is required.';
    } elseif (validation_character_length($email) > 254 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Enter a valid email address.';
    }

    if (trim($password) === '') {
        $errors['password'] = 'Password is required.';
    } elseif (validation_character_length($password) < 8) {
        $errors['password'] = 'Password must be at least 8 characters.';
    } elseif (validation_character_length($password) > 255) {
        $errors['password'] = 'Password must be 255 characters or fewer.';
    }

    if ($role === '') {
        $errors['role'] = 'Please select a role.';
    } elseif (!in_array($role, ['buyer', 'seller'], true)) {
        $errors['role'] = 'Select a valid role.';
    }

    if ($creationDate === '') {
        $errors['creation_date'] = 'Please select a creation date.';
    } else {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $creationDate);
        $dateErrors = DateTimeImmutable::getLastErrors();
        if ($date === false || ($dateErrors !== false && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0)) || $date->format('Y-m-d') !== $creationDate) {
            $errors['creation_date'] = 'Enter a valid date.';
        }
    }

    return $errors;
}

$serverValidationErrors = [];
$submittedForm = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedForm = validation_input_string($_POST, 'form_type');
    $requestPage = basename((string) ($_SERVER['SCRIPT_NAME'] ?? ''));

    if ($requestPage === 'auctions.php') {
        $submittedForm = 'bid';
        $serverValidationErrors = validate_bid_form($_POST);
    } elseif ($requestPage === 'create-auction.php') {
        $submittedForm = 'auction';
        $serverValidationErrors = validate_auction_form($_POST);
    } elseif ($submittedForm === 'login') {
        $serverValidationErrors = validate_login_form($_POST);
    } elseif ($submittedForm === 'register') {
        $serverValidationErrors = validate_registration_form($_POST);
    } elseif ($submittedForm === 'bid') {
        $serverValidationErrors = validate_bid_form($_POST);
    } elseif ($submittedForm === 'auction') {
        $serverValidationErrors = validate_auction_form($_POST);
    }
}

function validation_error_for(string $field, array $errors): string
{
    return htmlspecialchars($errors[$field] ?? '', ENT_QUOTES, 'UTF-8');
}

function validation_invalid_attribute(string $field, array $errors): string
{
    return isset($errors[$field]) ? ' aria-invalid="true"' : '';
}
