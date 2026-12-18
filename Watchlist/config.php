<?php
declare(strict_types=1);
date_default_timezone_set('Europe/Istanbul');

$dbHost = '127.0.0.1';
$dbName = 'watchlist_app';
$dbUser = 'watchlist_user';
$dbPass = 'Watchlist2026!';
$tmdbToken = 'eyJhbGciOiJIUzI1NiJ9.eyJhdWQiOiJhYTExNGExMjdhNWY0YTdhZjA0YjUxNmIyNzViMWE0MSIsIm5iZiI6MTc5Njc0NTMwOC41OTUsInN1YiI6IjZiMTgyODVjZmI5ODZhNWQzYjU5YjdkNCIsInNjb3BlcyI6WyJhcGlfcmVhZCJdLCJ2ZXJzaW9uIjoxfQ.AoijX-7EnHAs_x-okKi4EiEsi3n4u6yFPwIf_C9Bg6g'; 

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    error_log('Watchlist DB: ' . $e->getMessage());
    http_response_code(500);
    exit('Veritabanı bağlantısı kurulamadı. config.php içindeki MySQL bilgilerini kontrol edin.');
}
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
