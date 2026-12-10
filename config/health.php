<?php
header('Content-Type: application/json');
$hostPort = explode(':', getenv('WORDPRESS_DB_HOST') ?: 'wp-db:3306');
$host = $hostPort[0];
$port = $hostPort[1] ?? '3306';
$db   = getenv('WORDPRESS_DB_NAME') ?: 'wordpress';
$user = getenv('WORDPRESS_DB_USER') ?: 'wp_user';
$pass = getenv('WORDPRESS_DB_PASSWORD') ?: '';

try {
    $mysqli = mysqli_init();
    $mysqli->options(MYSQLI_OPT_CONNECT_TIMEOUT, 3);
    $mysqli->options(MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, false);
    $flags = (getenv("DB_SSL") === "true") ? (MYSQLI_CLIENT_SSL | MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT) : 0;
    $mysqli->real_connect($host, $user, $pass, $db, (int)$port, null, $flags);
    $mysqli->query('SELECT 1');
    $mysqli->close();
    http_response_code(200);
    echo json_encode(['status' => 'ok', 'service' => 'desc-public-website']);
} catch (Throwable $e) {
    http_response_code(503);
    echo json_encode(['status' => 'degraded', 'service' => 'desc-public-website']);
}
