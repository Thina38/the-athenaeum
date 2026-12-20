<?php
declare(strict_types=1);

if (($register ?? null) !== false) {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../config/library.php';
requireGuest();
$returnBook = filter_input(INPUT_GET, 'book', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
header('Cache-Control: no-store');
$isSignInPage = true;
$pageTitle = 'Sign In | The Athenæum';
$email = '';
$error = '';
$remember = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkFormToken();
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $remember = ($_POST['remember'] ?? '') === '1';

    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } elseif ($password === '' || strlen($password) > 4096 || str_contains($password, chr(0))) {
        $error = 'Enter a valid password.';
    } else {
        try {
            $db = getPDO();
            $user = findAccount($db, $email);
            if (!$user || !password_verify($password, $user['password_hash'])) {
                $error = 'Incorrect email or password.';
            } else {
                $selector = $remember ? issueRememberToken($db, (int) $user['user_id']) : null;
                signInUser($user, $selector);
                $destination = $returnBook && $user['role']==='member' ? '/book.php?id='.$returnBook : accountUrl();
                header('Location: ' . $destination, true, 303);
                exit;
            }
        } catch (Throwable $e) {
            error_log('Sign-in unavailable.');
            http_response_code(503);
            $error = 'Sign In is temporarily unavailable. Please try again later.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<?php require __DIR__ . '/head.php'; ?>
<body>
<?php require __DIR__ . '/header.php'; ?>
<main id="main-content" tabindex="-1" class="registration-page">
    <div class="registration-layout">
        <aside class="registration-intro">
            <div class="registration-intro-content">
                <img src="/assets/images/library/reading-room.png" alt="">
                <h2>Where every story belongs.</h2>
                <p>Discover your next favourite book and reconnect with your library.</p>
            </div>
        </aside>
        <section class="registration-panel sign-in-panel" aria-labelledby="sign-in-title">
            <h1 id="sign-in-title">Sign In</h1>
            <p class="registration-subtitle">Welcome back to The Athenæum.</p>
            <?php if ($error !== ''): ?>
                <p role="alert" class="registration-errors"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <form method="post" action="/auth/login.php<?= $returnBook ? '?book='.$returnBook : '' ?>">
                <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                <div class="registration-field">
                    <label for="email">Email address</label>
                    <input id="email" type="email" name="email" autocomplete="username" maxlength="254"
                        value="<?= htmlspecialchars($email, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>
                </div>
                <div class="registration-field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" autocomplete="current-password" required>
                </div>
                <label class="remember-choice">
                    <input type="checkbox" name="remember" value="1" <?= $remember ? 'checked' : '' ?>>
                    Remember Me on this device for <?= REMEMBER_DAYS ?> days
                </label>
                <button class="registration-button" type="submit">Sign In</button>
            </form>
            <p class="registration-login">New to the library? <a href="/auth/register.php">Create an account</a></p>
        </section>
    </div>
</main>
<?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
