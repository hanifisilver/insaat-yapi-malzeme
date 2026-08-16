<?php
/**
 * Esas Grup - PDO baglantisi (LOKAL XAMPP)
 */

function app_config(): array
{
    static $config = null;
    if (is_array($config)) {
        return $config;
    }

    $config = [
        'debug' => true,
        'db' => [
            'host' => '127.0.0.1',
            'port' => '3306',
            'name' => 'EsasGrup',
            'user' => 'root',
            'pass' => '',
            'charset' => 'utf8mb4',
        ],
    ];

    $path = __DIR__ . '/config.php';
    if (is_file($path)) {
        $loaded = include $path;
        if (is_array($loaded)) {
            $config = array_replace_recursive($config, $loaded);
        }
    }

    return $config;
}

function app_debug(): bool
{
    $cfg = app_config();
    return !empty($cfg['debug']);
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $db = app_config()['db'];

    $host = (string) $db['host'];
    $port = (string) $db['port'];
    $name = (string) $db['name'];
    $user = (string) $db['user'];
    $pass = (string) $db['pass'];
    $charset = (string) $db['charset'];

    $dsn = 'mysql:host=' . $host . ';port=' . $port . ';dbname=' . $name . ';charset=' . $charset;

    try {
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $e) {
        throw new RuntimeException(
            'Veritabanina baglanilamadi: ' . $e->getMessage(),
            (int) $e->getCode(),
            $e
        );
    }

    return $pdo;
}