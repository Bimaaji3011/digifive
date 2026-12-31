<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . '/koneksi.php';

define('APP_NAME', 'DigiFive');
define('BASE_URL', rtrim(str_replace('\\\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/')); 
define('PRODUCT_STORAGE', dirname(__DIR__) . '/storage/products');
define('PAYMENT_BANK_NAME', 'Bank DigiFive (Simulasi)');
define('PAYMENT_ACCOUNT_NUMBER', '0000 0000 0000');
define('PAYMENT_ACCOUNT_HOLDER', 'DigiFive (Simulasi)');

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Kategori.php';
require_once __DIR__ . '/../models/Produk.php';
require_once __DIR__ . '/../models/Keranjang.php';
require_once __DIR__ . '/../models/Transaksi.php';
require_once __DIR__ . '/../models/DetailTransaksi.php';
require_once __DIR__ . '/../models/Pembayaran.php';
require_once __DIR__ . '/../models/DownloadProduk.php';
require_once __DIR__ . '/../models/ReviewProduk.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/ProdukController.php';
require_once __DIR__ . '/../controllers/CheckoutController.php';
require_once __DIR__ . '/../controllers/PaymentGatewayController.php';
require_once __DIR__ . '/../controllers/DownloadController.php';
require_once __DIR__ . '/../controllers/ReviewController.php';
require_once __DIR__ . '/../controllers/AdminController.php';

function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
function db_bool(mixed $value): bool {
    return $value === true || $value === 1 || $value === '1' || $value === 't' || $value === 'true';
}
function url(string $path = ''): string {
    return BASE_URL . '/' . ltrim($path, '/');
}
function redirect(string $path): never {
    header('Location: ' . url($path));
    exit;
}
function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}
function require_login(): void {
    if (!current_user()) redirect('index.php?page=login');
}
function require_admin(): void {
    require_login();
    if ((current_user()['role'] ?? 'customer') !== 'admin') {
        http_response_code(403);
        exit('Akses ditolak. Halaman ini hanya untuk admin.');
    }
}

function require_owner(): void {
    require_login();
    if ((current_user()['role'] ?? 'customer') !== 'owner') {
        http_response_code(403);
        exit('Akses ditolak. Halaman ini hanya untuk owner.');
    }
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(419);
        exit('Token formulir tidak valid. Muat ulang halaman dan coba lagi.');
    }
}
function flash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}
