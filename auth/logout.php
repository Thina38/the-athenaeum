<?php
declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit;
}
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/auth.php';
startAppSession();
checkFormToken();
try {
    signOutUser();
} catch (Throwable $e) {
    http_response_code(503);
    exit('Signed out locally. The saved sign-in could not be revoked.');
}
header('Location: /index.php', true, 303);
exit;
