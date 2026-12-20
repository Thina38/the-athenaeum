<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/registration.php';

/**
 * Reads a string from submitted form data.
 */
function registrationInput(
    array $data,
    string $key,
    bool $trim = true
): string {
    $value = $data[$key] ?? '';

    if (!is_string($value)) {
        return '';
    }

    return $trim ? trim($value) : $value;
}

/**
 * Escapes text before displaying it in HTML.
 */
function regEscape(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

/**
 * Validates account registration details.
 */
function validateRegistration(array $data): array
{
    $errors = [];

    $namePattern =
        "/\A[\p{L}\p{M}][\p{L}\p{M} .’'-]{0,99}\z/u";

    if (!preg_match($namePattern, $data['first_name'])) {
        $errors[] = 'Please enter a valid first name.';
    }

    if (!preg_match($namePattern, $data['last_name'])) {
        $errors[] = 'Please enter a valid last name.';
    }

    if (!preg_match(
        '/\A[A-Za-z0-9_]{3,50}\z/',
        $data['username']
    )) {
        $errors[] = 'Username must contain 3–50 letters, numbers or underscores.';
    }

    if (
        strlen($data['email']) > 254 ||
        !filter_var($data['email'], FILTER_VALIDATE_EMAIL)
    ) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (
        !preg_match('/\A[^\x00\r\n]{12,}\z/u', $data['password']) ||
        strlen($data['password']) > 72
    ) {
        $errors[] = 'Password must contain at least 12 characters and no more than 72 UTF-8 bytes.';
    }

    if ($data['password'] !== $data['confirm_password']) {
        $errors[] = 'Passwords do not match.';
    }

    if (!in_array(
        $data['role'],
        ['member', 'librarian'],
        true
    )) {
        $errors[] = 'Please select a valid account type.';
    }

    if (
        $data['registration_code'] === '' ||
        strlen($data['registration_code']) > 64
    ) {
        $errors[] = 'Please enter a valid registration code.';
    }

    return $errors;
}

/**
 * Creates a new user account following validation.
 */
function createRegisteredUser(array $data): void
{
    if (!in_array($data['role'], ['member', 'librarian'], true)) {
        throw new InvalidArgumentException('Invalid account type.');
    }

    $passwordHash = password_hash(
        $data['password'],
        PASSWORD_DEFAULT
    );

    $sql = '
        INSERT INTO users (
            role_id,
            first_name,
            last_name,
            username,
            email,
            password_hash
        ) SELECT
            role_id,
            :first_name,
            :last_name,
            :username,
            :email,
            :password_hash
        FROM roles WHERE role_name = :role
    ';

    $statement = getPDO()->prepare($sql);

    $statement->execute([
        'role' => $data['role'],
        'first_name' => $data['first_name'],
        'last_name' => $data['last_name'],
        'username' => $data['username'],
        'email' => $data['email'],
        'password_hash' => $passwordHash,
    ]);
    if ($statement->rowCount() !== 1) {
        throw new RuntimeException('Account type unavailable.');
    }
}
