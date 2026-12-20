<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

const REMEMBER_COOKIE = 'athenaeum_remember';
const REMEMBER_DAYS = 30;

function authCookie(string $name, string $value, int $expires): void
{
    setcookie($name, $value, [
        'expires' => $expires, 'path' => '/',
        'secure' => session_get_cookie_params()['secure'],
        'httponly' => true, 'samesite' => 'Lax',
    ]);
}

function currentUser(): ?array
{
    return $_SESSION['account'] ?? null;
}

function accountUrl(): string
{
    return match (currentUser()['role'] ?? null) {
        'librarian' => '/admin/index.php',
        'member' => '/member/index.php',
        default => '/auth/register.php',
    };
}

function accountLabel(): string
{
    return match (currentUser()['role'] ?? null) {
        'librarian' => 'Librarian Dashboard',
        'member' => 'Member Area',
        default => 'Become a Member',
    };
}

function requireGuest(): void
{
    if (currentUser()) {
        header('Location: ' . accountUrl(), true, 303);
        exit;
    }
}

function requireRole(string $role): void
{
    if (!currentUser()) {
        header('Location: /auth/login.php', true, 303);
        exit;
    }
    if (currentUser()['role'] !== $role) {
        http_response_code(403);
        exit('Forbidden Action');
    }
}

// Only these two active roles may establish a session.
function findAccount(PDO $db, int|string $identity): ?array
{
    $field = is_int($identity) ? 'u.user_id' : 'u.email';
    $query = $db->prepare("SELECT u.user_id, u.username, u.role_id, u.first_name, u.password_hash, r.role_name AS role
        FROM users u JOIN roles r ON r.role_id = u.role_id
        WHERE $field = ? AND u.is_active = 1 AND r.role_name IN ('member','librarian')");
    $query->execute([$identity]);
    $user = $query->fetch(PDO::FETCH_ASSOC);
    return $user && in_array($user['role'], ['member', 'librarian'], true) ? $user : null;
}

function setAccount(array $user): void
{
    $_SESSION['user_id'] = (int) $user['user_id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role_id'] = (int) $user['role_id'];
    $_SESSION['account'] = [
        'user_id' => (int) $user['user_id'],
        'first_name' => $user['first_name'],
        'role' => $user['role'],
    ];
}

function signInUser(array $user, ?string $selector = null): void
{
    if (!session_regenerate_id(true)) {
        throw new RuntimeException('Session unavailable.');
    }
    $_SESSION = ['csrf' => bin2hex(random_bytes(32)), 'remember_selector' => $selector];
    setAccount($user);
}

function issueRememberToken(PDO $db, int $userId): string
{
    $selector = bin2hex(random_bytes(16));
    $validator = bin2hex(random_bytes(32));
    $expires = time() + REMEMBER_DAYS * 86400;
    $query = $db->prepare('INSERT INTO remember_tokens
        (user_id, selector, token_hash, created_at, expires_at) VALUES (?, ?, ?, ?, ?)');
    $query->execute([$userId, $selector, hash('sha256', $validator),
        gmdate('Y-m-d H:i:s'), gmdate('Y-m-d H:i:s', $expires)]);
    authCookie(REMEMBER_COOKIE, "$selector:$validator", $expires);
    return $selector;
}

function restoreRememberToken(PDO $db, string $cookie): bool
{
    if (!preg_match('/\A([a-f0-9]{32}):([a-f0-9]{64})\z/', $cookie, $parts)) {
        return false;
    }
    [, $selector, $validator] = $parts;
    $query = $db->prepare('SELECT user_id, token_hash, expires_at FROM remember_tokens
        WHERE selector = ? AND expires_at > ?');
    $query->execute([$selector, gmdate('Y-m-d H:i:s')]);
    $token = $query->fetch(PDO::FETCH_ASSOC);
    if (!$token || !hash_equals($token['token_hash'], hash('sha256', $validator))) {
        return false;
    }
    $user = findAccount($db, (int) $token['user_id']);
    if (!$user) {
        revokeRememberToken($db, $selector, (int) $token['user_id']);
        return false;
    }
    // Rotate once, without extending the original expiry.
    $next = bin2hex(random_bytes(32));
    $update = $db->prepare('UPDATE remember_tokens SET token_hash = ?
        WHERE selector = ? AND token_hash = ? AND expires_at > ?');
    $update->execute([hash('sha256', $next), $selector, $token['token_hash'], gmdate('Y-m-d H:i:s')]);
    if ($update->rowCount() !== 1) {
        return false;
    }
    signInUser($user, $selector);
    authCookie(REMEMBER_COOKIE, "$selector:$next", strtotime($token['expires_at'] . ' UTC'));
    return true;
}

function restoreAuthentication(): void
{
    $cookie = $_COOKIE[REMEMBER_COOKIE] ?? null;
    unset($_SESSION['account'], $_SESSION['username'], $_SESSION['role_id']);
    try {
        if (isset($_SESSION['user_id'])) {
            // Recheck active status and role before rendering or authorising any request.
            $user = findAccount(getPDO(), (int) $_SESSION['user_id']);
            if ($user) {
                setAccount($user);
                return;
            }
            if (isset($_SESSION['remember_selector'])) {
                revokeRememberToken(getPDO(), $_SESSION['remember_selector'], (int) $_SESSION['user_id']);
            }
            $_SESSION = ['csrf' => bin2hex(random_bytes(32))];
            session_regenerate_id(true);
        } elseif ($cookie === null || (is_string($cookie) && restoreRememberToken(getPDO(), $cookie))) {
            return;
        }
        authCookie(REMEMBER_COOKIE, '', 1);
    } catch (Throwable $e) {
        // Fail closed on database errors while allowing normal public browsing.
        unset($_SESSION['user_id'], $_SESSION['remember_selector']);
        error_log('Account verification unavailable.');
    }
}

function revokeRememberToken(PDO $db, string $selector, int $userId): void
{
    // Invalidate the stored verifier without deleting historical records.
    $query = $db->prepare('UPDATE remember_tokens SET token_hash = ? WHERE selector = ? AND user_id = ?');
    $query->execute([bin2hex(random_bytes(32)), $selector, $userId]);
}

function signOutUser(): void
{
    $selector = $_SESSION['remember_selector'] ?? null;
    try {
        if ($selector !== null) {
            revokeRememberToken(getPDO(), $selector, (int) $_SESSION['user_id']);
        }
    } finally {
        $_SESSION = [];
        authCookie(REMEMBER_COOKIE, '', 1);
        authCookie(session_name(), '', 1);
        session_destroy();
    }
}
