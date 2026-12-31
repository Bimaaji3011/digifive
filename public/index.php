<?php
require_once __DIR__ . '/../config/bootstrap.php';

$auth = new AuthController($db);
$checkout = new CheckoutController($db);
$payment = new PaymentGatewayController($db);
$review = new ReviewController($db);
$admin = new AdminController($db);
$download = new DownloadController($db);

$action = $_POST['action'] ?? '';
if ($action === 'register') $auth->register();
if ($action === 'login') $auth->login();
if ($action === 'logout') $auth->logout();
if ($action === 'add_cart') $checkout->addToCart();
if ($action === 'remove_cart') $checkout->removeFromCart();
if ($action === 'clear_cart') $checkout->clearCart();
if ($action === 'checkout') $checkout->checkout();
if ($action === 'redeem_download') $download->redeem();
if ($action === 'download_file') $download->download((int)($_POST['id_download'] ?? 0));
if ($action === 'review') $review->create();
if ($action === 'admin_verify_payment') $payment->adminVerify();
if ($action === 'admin_create_category') $admin->createCategory();
if ($action === 'admin_update_category') $admin->updateCategory();
if ($action === 'admin_category_status') $admin->setCategoryStatus();
if ($action === 'admin_delete_category') $admin->deleteCategory();
if ($action === 'admin_create_product') $admin->createProduct();
if ($action === 'admin_update_product') $admin->updateProduct();
if ($action === 'admin_delete_product') $admin->deleteProduct();
if ($action === 'admin_customer_status') $admin->setCustomerStatus();
$page = $_GET['page'] ?? 'home';
$user = current_user();
$cartCount = 0;
if ($user) {
    try {
        $cartCount = (new Keranjang($db))->count((int)$user['id_user']);
    } catch (RuntimeException $e) {
        error_log($e->getMessage());
        http_response_code(500);
        exit('Keranjang tidak dapat dimuat karena terjadi kesalahan database.');
    }
}
$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
function money($value): string { return 'Rp ' . number_format((float)$value,0,',','.'); }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="'.e(csrf_token()).'">'; }

require __DIR__ . '/../views/header.php';

if ($page === 'home') {
    [$products,$categories]=(new ProdukController($db))->catalog();
    require __DIR__ . '/../views/catalog.php';
} elseif ($page === 'product') {
    [$product,$reviews]=(new ProdukController($db))->detail((int)($_GET['id']??0));
    require __DIR__ . '/../views/product.php';
} elseif ($page === 'register') {
    require __DIR__ . '/../views/register.php';
} elseif ($page === 'login') {
    require __DIR__ . '/../views/login.php';
} elseif ($page === 'cart') {
    $items = $user ? (new Keranjang($db))->items((int)$user['id_user']) : [];
    $total = 0;
    foreach ($items as $item) $total += (float)$item['p']['harga'] * $item['qty'];
    require __DIR__ . '/../views/cart.php';
} elseif ($page === 'history') {
    require_login();
    $transactions=(new Transaksi($db))->byUser((int)$user['id_user']);
    require __DIR__ . '/../views/history.php';
} elseif ($page === 'downloads') {
    require_login();
    $downloadModel = new DownloadProduk($db);
    try {
        $downloadModel->issueCodesForUser((int)$user['id_user']);
        $downloads = $downloadModel->forUser((int)$user['id_user']);
    } catch (RuntimeException $e) {
        error_log($e->getMessage());
        http_response_code(500);
        exit('Produk unduhan tidak dapat dimuat karena terjadi kesalahan database.');
    }
    require __DIR__ . '/../views/downloads.php';
} elseif ($page === 'admin') {
    require_admin();
    $transactions=(new Transaksi($db))->all();
    $categories=(new Kategori($db))->all();
    $products=(new Produk($db))->allForAdmin();
    require __DIR__ . '/../views/admin.php';
} elseif ($page === 'owner') {
    require_owner();
    $transactions=(new Transaksi($db))->all();
    $categories=(new Kategori($db))->all();
    $products=(new Produk($db))->allForAdmin();
    $customers = ($row = pg_fetch_assoc(pg_query($db, 'SELECT COUNT(*) AS total FROM public."user" WHERE "role(admin/customer)" = \'customer\''))) ? (int)$row['total'] : 0;
    $admins = ($row = pg_fetch_assoc(pg_query($db, 'SELECT COUNT(*) AS total FROM public."user" WHERE "role(admin/customer)" = \'admin\''))) ? (int)$row['total'] : 0;
    $owners = ($row = pg_fetch_assoc(pg_query($db, 'SELECT COUNT(*) AS total FROM public."user" WHERE "role(admin/customer)" = \'owner\''))) ? (int)$row['total'] : 0;
    require __DIR__ . '/../views/owner.php';
} elseif ($page === 'admin-categories') {
    require_admin(); $categories=(new Kategori($db))->all();
    require __DIR__ . '/../views/admin_categories.php';
} elseif ($page === 'admin-products') {
    require_admin(); $categories=(new Kategori($db))->allActive(); $products=(new Produk($db))->allForAdmin();
    require __DIR__ . '/../views/admin_products.php';
} elseif ($page === 'admin-payments') {
    require_admin(); $payments=(new Pembayaran($db))->allPending();
    require __DIR__ . '/../views/admin_payments.php';
} elseif ($page === 'admin-orders') {
    require_admin(); $transactions=(new Transaksi($db))->all();
    require __DIR__ . '/../views/admin_orders.php';
} elseif ($page === 'admin-customers') {
    require_admin(); $customers=(new User($db))->customers();
    require __DIR__ . '/../views/admin_customers.php';
} elseif ($page === 'owner-reports') {
    require_owner();
    $defaultEnd = new DateTimeImmutable('today');
    $defaultStart = $defaultEnd->modify('-29 days');
    $startDate = is_string($_GET['start'] ?? null) ? $_GET['start'] : $defaultStart->format('Y-m-d');
    $endDate = is_string($_GET['end'] ?? null) ? $_GET['end'] : $defaultEnd->format('Y-m-d');
    $dateFormatValid = preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate) === 1
        && preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate) === 1;
    $start = $dateFormatValid ? DateTimeImmutable::createFromFormat('!Y-m-d', $startDate) : false;
    $end = $dateFormatValid ? DateTimeImmutable::createFromFormat('!Y-m-d', $endDate) : false;
    $reportError = !$start || !$end || $start->format('Y-m-d') !== $startDate || $end->format('Y-m-d') !== $endDate || $start > $end;
    $reportDatabaseError = false;
    if ($reportError) {
        http_response_code(400);
        $reports = null;
    } else {
        $reports=(new Transaksi($db))->reports($startDate,$endDate);
        $reportDatabaseError = $reports === null;
    }
    require __DIR__ . '/../views/owner_reports.php';
} else {
    http_response_code(404);
    echo '<section class="panel"><h2>Halaman tidak ditemukan</h2><a href="'.url().'">Kembali ke katalog</a></section>';
}
require __DIR__ . '/../views/footer.php';
