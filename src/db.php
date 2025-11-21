<?php
// src/db.php
header('Content-Type: application/json; charset=utf-8');

// Read ENV variables
$host = getenv('DB_HOST') ?: 'mysql-38c541ab-mhs-3428.e.aivencloud.com';
$port = getenv('DB_PORT') ?: '13968';
$db   = getenv('DB_NAME') ?: 'nw';
$user = getenv('DB_USER') ?: 'avnadmin';
$pass = getenv('DB_PASS') ?:'';

// SSL CA path (written by docker-entrypoint.sh)
$ca = '/etc/ssl/certs/aiven-ca.pem';

$dsn = "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

if (file_exists($ca)) {
    $options[PDO::MYSQL_ATTR_SSL_CA] = $ca;
    $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
}

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Database connection failed',
        'message' => $e->getMessage()
    ]);
    exit;
}
