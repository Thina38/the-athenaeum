<?php
declare(strict_types=1);

require_once __DIR__ . '/local-config.php';

function getRegistrationCodes(): array
{
    $codes = loadLocalConfig('registration');
    foreach (['member', 'librarian'] as $role) {
        $code = $codes[$role] ?? null;
        if (!is_string($code) || trim($code) === '' || trim($code) !== $code || strlen($code) > 64) {
            throw configurationError('registration', "Set a non-empty $role code of up to 64 bytes without surrounding spaces.");
        }
    }
    if (hash_equals($codes['member'], $codes['librarian'])) {
        throw configurationError('registration', 'Account types require distinct codes.');
    }
    return $codes;
}
