<?php
declare(strict_types=1);

$dbConfig = [
    'host'    => 'localhost',
    'dbname'  => 'green_passenger_hub',
    'user'    => 'root',
    'pass'    => '',
    'charset' => 'utf8mb4',
];

$dsn = sprintf(
    'mysql:host=%s;dbname=%s;charset=%s',
    $dbConfig['host'],
    $dbConfig['dbname'],
    $dbConfig['charset']
);

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $dbConfig['user'], $dbConfig['pass'], $options);
} catch (PDOException $e) {
    error_log('[green_passenger_hub] Database connection error: ' . $e->getMessage());
    http_response_code(500);
    $safeErrorCode = htmlspecialchars((string)$e->getCode(), ENT_QUOTES, 'UTF-8');
    exit(
        '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Koneksi Database Gagal</title></head>'
        . '<body style="font-family:system-ui,sans-serif;background:#f8fafc;padding:24px;">'
        . '<div style="max-width:600px;margin:20px auto;padding:20px;background:#fef2f2;color:#991b1b;border:1px solid #fecaca;border-radius:12px;">'
        . '<h2 style="margin-top:0;">Koneksi Database Gagal</h2>'
        . '<p>Aplikasi tidak dapat terhubung ke server MySQL/MariaDB lokal (kode error: <code>' . $safeErrorCode . '</code>).</p>'
        . '<ul style="margin-bottom:0;">'
        . '<li>Pastikan service MariaDB/MySQL (atau XAMPP) sudah aktif.</li>'
        . '<li>Pastikan database <code>green_passenger_hub</code> sudah dibuat dengan mengimpor <code>database.sql</code>.</li>'
        . '<li>Periksa konfigurasi host, user, dan password pada file <code>config.php</code>.</li>'
        . '</ul></div></body></html>'
    );
}
