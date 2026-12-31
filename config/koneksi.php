<?php
declare(strict_types=1);

$host = getenv('DB_HOST') ?: 'localhost';
$port = getenv('DB_PORT') ?: '5432';
$dbname = getenv('DB_NAME') ?: 'digiverse';
$user = getenv('DB_USER') ?: 'postgres';
$password = getenv('DB_PASSWORD') ?: '645343'; 

$connString = "host={$host} port={$port} dbname={$dbname} user={$user} password={$password}";
$db = pg_connect($connString);

if (!$db) {
    http_response_code(500);
    exit('Koneksi database gagal. Periksa config/koneksi.php dan pastikan PostgreSQL aktif.');
}
