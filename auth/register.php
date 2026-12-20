<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/library.php';
requireGuest();
require_once __DIR__ . '/../includes/registration-functions.php';

header('Cache-Control: no-store');

$isRegistrationPage = true;

$errors = [];

$data = [
    'first_name' => '',
    'last_name' => '',
    'username' => '',
    'email' => '',
    'role' => 'member',
    'password' => '',
    'confirm_password' => '',
    'registration_code' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach (array_keys($data) as $key) {
        $trim = !in_array(
            $key,
            ['password', 'confirm_password'],
            true
        );

        $data[$key] = registrationInput($_POST, $key, $trim);
    }

    if (!verifyCsrfToken(
        registrationInput($_POST, 'csrf_token')
    )) {
        $errors[] = 'Your session has expired. Please try again.';
    } else {
        $errors = validateRegistration($data);
    }

    if (empty($errors)) {
        try {
            $codes = getRegistrationCodes();
            $expectedCode = $codes[$data['role']] ?? null;

            if (
                !is_string($expectedCode) ||
                !hash_equals(
                    $expectedCode,
                    $data['registration_code']
                )
            ) {
                $errors[] = 'Invalid registration code for the selected account type.';
            } else {
                createRegisteredUser($data);

                $_SESSION['registration_success'] = true;

                unset($_SESSION['csrf_token']);

                header('Location: /auth/register.php', true, 303);
                exit;
            }
        } catch (PDOException $exception) {

            if (
                (int) ($exception->errorInfo[1] ?? 0) === 1062
            ) {
                $errors[] = 'The username or email address is already in use.';
            } else {
                error_log('Registration database error.');

                $errors[] = 'Registration is currently unavailable. Please try again later.';
            }
        } catch (Throwable $exception) {
            error_log('Registration system error.');

            $errors[] = 'Registration is currently unavailable. Please try again later.';
        }
    }
}

$registrationSuccess =
    !empty($_SESSION['registration_success']);

unset($_SESSION['registration_success']);

$csrfToken = getCsrfToken();

$pageTitle = 'Create an account | The Athenæum';
?>
<!DOCTYPE html>
<html lang="en">

<?php require __DIR__ . '/../includes/head.php'; ?>

<body>
    <?php require __DIR__ . '/../includes/header.php'; ?>
    <main id="main-content" tabindex="-1" class="registration-page">

        <div class="registration-layout">

            <aside class="registration-intro">

                <div class="registration-intro-content">

                    <img src="/assets/images/library/reading-room.png" alt="">
                    <h2>Where every story belongs.</h2>

                    <p>
                        Discover your next favourite book and
                        become part of our library community.
                    </p>

                    <ul>
                        <li><i data-lucide="book-open" aria-hidden="true"></i>Explore our collection</li>
                        <li><i data-lucide="bookmark" aria-hidden="true"></i>Reserve your next read</li>
                    </ul>

                </div>

            </aside>

            <section class="registration-panel"
                aria-labelledby="registration-title">

                <h1 id="registration-title">
                    Create an account
                </h1>

                <p class="registration-subtitle">
                    Join The Athenæum community.
                </p>

                <?php if ($registrationSuccess): ?>

                    <div class="registration-success" role="status">

                        <h2>Welcome to The Athenæum!</h2>

                        <p>
                            Your account has been created successfully.
                            You can now proceed to sign in.
                        </p>

                    </div>

                    <a href="/auth/login.php"
                        class="registration-button">
                        Continue to sign in
                    </a>

                <?php else: ?>

                    <?php if (!empty($errors)): ?>

                        <div class="registration-errors"
                            role="alert"
                            tabindex="-1">

                            <p>Please review the following:</p>

                            <ul>
                                <?php foreach ($errors as $error): ?>

                                    <li><?= regEscape($error) ?></li>

                                <?php endforeach; ?>
                            </ul>

                        </div>

                    <?php endif; ?>

                    <form id="registration-form"
                        method="POST"
                        action="/auth/register.php">

                        <input type="hidden"
                            name="csrf_token"
                            value="<?= regEscape($csrfToken) ?>">

                        <div class="registration-name-row">

                            <div class="registration-field">

                                <label for="first_name">First name</label>

                                <input type="text"
                                    id="first_name"
                                    name="first_name"
                                    placeholder="First name"
                                    autocomplete="given-name"
                                    maxlength="100"
                                    value="<?= regEscape($data['first_name']) ?>"
                                    required>

                            </div>

                            <div class="registration-field">

                                <label for="last_name">Last name</label>

                                <input type="text"
                                    id="last_name"
                                    name="last_name"
                                    placeholder="Last name"
                                    autocomplete="family-name"
                                    maxlength="100"
                                    value="<?= regEscape($data['last_name']) ?>"
                                    required>

                            </div>

                        </div>

                        <div class="registration-field">

                            <label for="username">Username</label>

                            <input type="text"
                                id="username"
                                name="username"
                                placeholder="Choose a username"
                                autocomplete="username"
                                minlength="3"
                                maxlength="50"
                                pattern="[A-Za-z0-9_]{3,50}"
                                aria-describedby="username-help"
                                value="<?= regEscape($data['username']) ?>"
                                required>

                            <small id="username-help">
                                3–50 letters, numbers or underscores.
                            </small>

                        </div>

                        <div class="registration-field">

                            <label for="email">Email address</label>

                            <input type="email"
                                id="email"
                                name="email"
                                placeholder="name@example.com"
                                autocomplete="email"
                                maxlength="254"
                                value="<?= regEscape($data['email']) ?>"
                                required>

                        </div>

                        <div class="registration-field">

                            <label for="password">Password</label>

                            <input type="password"
                                id="password"
                                name="password"
                                autocomplete="new-password"
                                minlength="12"
                                maxlength="72"
                                aria-describedby="password-help"
                                required>

                            <small id="password-help">
                                At least 12 characters.
                                Maximum 72 UTF-8 bytes.
                            </small>

                        </div>

                        <div class="registration-field">

                            <label for="confirm_password">
                                Confirm password
                            </label>

                            <input type="password"
                                id="confirm_password"
                                name="confirm_password"
                                autocomplete="new-password"
                                required>

                        </div>

                        <div class="registration-field">

                            <label for="role">Account type</label>

                            <select id="role" name="role" required>

                                <option value="">
                                    Choose your account type
                                </option>

                                <option value="member"
                                    <?= $data['role'] === 'member' ? 'selected' : '' ?>>
                                    Member
                                </option>

                                <option value="librarian"
                                    <?= $data['role'] === 'librarian' ? 'selected' : '' ?>>
                                    Librarian
                                </option>

                            </select>

                        </div>

                        <div class="registration-field">

                            <label for="registration_code">
                                Registration code
                            </label>

                            <input type="password"
                                id="registration_code"
                                name="registration_code"
                                placeholder="Enter the provided code"
                                autocomplete="off"
                                maxlength="64"
                                aria-describedby="registration-code-help"
                                required>

                            <small id="registration-code-help">
                                Enter the code provided by the library.
                            </small>

                        </div>

                        <button type="submit"
                            class="registration-button">
                            Create account
                        </button>

                    </form>

                    <p class="registration-login">
                        Already have an account?
                        <a href="/auth/login.php">Sign in</a>
                    </p>

                <?php endif; ?>

            </section>

        </div>

    </main>

    <?php require __DIR__ . '/../includes/footer.php'; ?>
</body>

</html>