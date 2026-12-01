<?php
$env = [];
foreach (file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    $line = trim($line);
    if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) continue;
    [$key, $value] = explode('=', $line, 2);
    $env[trim($key)] = trim(trim($value), "\"'");
}

$dsn = 'mysql:host=' . $env['DB_HOST'] . ';port=' . $env['DB_PORT'] . ';dbname=' . $env['DB_NAME'] . ';charset=utf8mb4';

$aiven_ssl_verify = false;
if (class_exists('Pdo\Mysql') && defined('Pdo\Mysql::ATTR_SSL_VERIFY_SERVER_CERT')) {
    $aiven_ssl_verify = constant('Pdo\Mysql::ATTR_SSL_VERIFY_SERVER_CERT');
} elseif (defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT')) {
    $aiven_ssl_verify = PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT;
}

$pdo_options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];
if ($aiven_ssl_verify !== false) {
    $pdo_options[$aiven_ssl_verify] = false;
}

$pdo = new PDO($dsn, $env['DB_USER'], $env['DB_PASSWORD'], $pdo_options);

$sql = file_get_contents(__DIR__ . '/products.sql');
$pdo->exec($sql);

echo "Aiven connection successful. products table is ready.\n";
