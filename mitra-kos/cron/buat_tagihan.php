<?php
// Jalankan setiap hari lewat cron / Task Scheduler:  php cron/buat_tagihan.php
// (Opsional: sistem juga membuat tagihan otomatis saat pengguna login/membuka dashboard.)
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('Hanya untuk CLI.'); }
require __DIR__ . '/../config.php';
require __DIR__ . '/../includes/tagihan_service.php';
$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
echo 'Tagihan baru dibuat: ' . buat_tagihan_otomatis($pdo) . PHP_EOL;
