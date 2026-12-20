<?php
declare(strict_types=1);

function configurationError(string $section, string $reason): RuntimeException
{
    $message = "Check config/$section.local.php. $reason";
    error_log($message);
    return new RuntimeException($message);
}

function loadLocalConfig(string $section): array
{
    if (!in_array($section, ['database', 'registration'], true)) {
        throw new InvalidArgumentException('Unknown configuration section.');
    }
    $path = __DIR__ . '/' . $section . '.local.php';
    if (!is_file($path) || !is_readable($path)) {
        throw configurationError($section, "Missing or unreadable file. Copy and configure $section.local.example.php.");
    }
    try {
        // A local file may itself load a private file outside the document root.
        // Keep paths and PHP diagnostics from that file out of public responses.
        $settings = @require $path;
    } catch (Throwable $e) {
        throw configurationError($section, 'Could not load settings. Check PHP syntax and any external file path.');
    }
    if (!is_array($settings)) {
        throw configurationError($section, 'The configuration must return an array.');
    }
    return $settings;
}
