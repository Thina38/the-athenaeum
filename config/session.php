<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/auth.php';

startAppSession();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
restoreAuthentication();

