<?php
declare(strict_types=1);

require_once __DIR__ . '/local-config.php';

function getPDO(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $config = loadLocalConfig('database');
    foreach (['host', 'database', 'charset', 'username', 'password'] as $field) {
        $value = $config[$field] ?? null;
        if (!is_string($value) || trim($value) === '') {
            throw configurationError('database', "Supply a non-empty $field setting.");
        }
    }
    foreach (['host', 'database', 'charset'] as $field) {
        if (strpbrk($config[$field], ";\0\r\n") !== false) {
            throw configurationError('database', "Invalid $field setting.");
        }
    }
    $port = filter_var($config['port'] ?? null, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 65535],
    ]);
    if (!$port) {
        throw configurationError('database', 'Port must be an integer between 1 and 65535.');
    }

    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s',
        $config['host'], $port, $config['database'], $config['charset']);
    try {
        $pdo = new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $e) {
        throw configurationError('database', 'Connection failed. Verify the server, database and application account.');
    }
    return $pdo;
}
