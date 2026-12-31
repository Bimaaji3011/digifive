<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e(APP_NAME) ?> - Penjualan Produk Digital</title>
<link rel="icon" type="image/png" href="<?= e(url('logo_D-removebg-preview.png')) ?>?v=<?= filemtime(__DIR__ . '/../public/logo_D-removebg-preview.png') ?>">
<link rel="stylesheet" href="<?= e(url('style.css')) ?>?v=<?= filemtime(__DIR__ . '/../public/style.css') ?>">
</head>
<?php
$adminPages = ['admin', 'admin-categories', 'admin-products', 'admin-orders', 'admin-customers', 'admin-payments', 'owner', 'owner-reports'];
$accountPages = ['cart', 'history', 'downloads'];
$workspaceGroup = in_array($page, $adminPages, true) ? 'admin' : (in_array($page, $accountPages, true) ? 'account' : '');
?>
<body class="<?= $page === 'home' ? 'page-home' : 'page-' . e($page) ?>">
<?php if ($page === 'home'): ?>
<header class="topbar topbar--home">
  <a class="brand" href="<?= e(url()) ?>"><img class="brand-mark" src="<?= e(url('logo_D-removebg-preview.png')) ?>" alt=""><?= e(APP_NAME) ?></a>
  <nav class="home-nav" aria-label="Navigasi utama">
    <a class="is-active" href="<?= e(url()) ?>">Beranda</a>
    <a href="#categories">Kategori</a>
    <a href="#benefits">Tentang</a>
  </nav>
  <form method="get" action="<?= e(url('index.php')) ?>" class="top-search">
    <input type="hidden" name="page" value="home">
    <?php if (!empty($_GET['kategori'])): ?><input type="hidden" name="kategori" value="<?= (int)$_GET['kategori'] ?>"><?php endif; ?>
    <label class="visually-hidden" for="top-query">Cari produk digital</label>
    <input id="top-query" type="search" name="q" maxlength="100" value="<?= e(is_string($_GET['q'] ?? null) ? $_GET['q'] : '') ?>" placeholder="Cari produk digital...">
    <button type="submit" aria-label="Cari">⌕</button>
  </form>
  <div class="home-actions">
    <a class="cart-link" href="<?= e(url('index.php?page=cart')) ?>" aria-label="Keranjang, <?= $cartCount ?> produk"><span aria-hidden="true">🛒</span><span class="cart-count"><?= $cartCount ?></span></a>
    <details class="account-menu">
      <summary aria-label="Menu akun"><span class="avatar-mini"><?= current_user() ? e(mb_strtoupper(mb_substr(current_user()['nama_user'], 0, 1))) : '•' ?></span></summary>
      <div class="account-dropdown">
        <?php if (current_user()): ?>
          <strong><?= e(current_user()['nama_user']) ?></strong>
          <a href="<?= e(url('index.php?page=history')) ?>">Transaksi</a>
          <a href="<?= e(url('index.php?page=downloads')) ?>">Download</a>
          <?php if ((current_user()['role']??'') === 'admin'): ?>
            <a href="<?= e(url('index.php?page=admin')) ?>">Dashboard admin</a>
          <?php endif; ?>
          <?php if ((current_user()['role']??'') === 'owner'): ?>
            <a href="<?= e(url('index.php?page=owner')) ?>">Dashboard owner</a>
            <a href="<?= e(url('index.php?page=owner-reports')) ?>">Laporan owner</a>
          <?php endif; ?>
          <form method="post" action="<?= e(url()) ?>"><input type="hidden" name="action" value="logout"><?= csrf_field() ?><button type="submit">Logout</button></form>
        <?php else: ?>
          <strong>Selamat datang</strong>
          <a href="<?= e(url('index.php?page=login')) ?>">Login</a>
          <a href="<?= e(url('index.php?page=register')) ?>">Daftar</a>
        <?php endif; ?>
      </div>
    </details>
  </div>
</header>
<?php else: ?>
<header class="topbar topbar--app">
  <a class="brand" href="<?= e(url()) ?>"><img class="brand-mark" src="<?= e(url('logo_D-removebg-preview.png')) ?>" alt=""><?= e(APP_NAME) ?></a>
  <nav class="app-nav">
    <a href="<?= e(url()) ?>">Katalog</a>
    <a href="<?= e(url('index.php?page=cart')) ?>">Keranjang <span class="cart-count-inline"><?= $cartCount ?></span></a>
    <?php if (current_user()): ?>
      <details class="account-menu">
        <summary><span class="avatar-mini"><?= e(mb_strtoupper(mb_substr(current_user()['nama_user'], 0, 1))) ?></span><span class="app-user-name"><?= e(current_user()['nama_user']) ?></span></summary>
        <div class="account-dropdown">
          <strong><?= e(current_user()['email'] ?? current_user()['nama_user']) ?></strong>
          <a href="<?= e(url('index.php?page=history')) ?>">Dashboard pelanggan</a>
          <a href="<?= e(url('index.php?page=downloads')) ?>">Download</a>
          <?php if ((current_user()['role']??'') === 'admin'): ?><a href="<?= e(url('index.php?page=admin')) ?>">Dashboard admin</a><?php endif; ?>
          <?php if ((current_user()['role']??'') === 'owner'): ?><a href="<?= e(url('index.php?page=owner')) ?>">Dashboard owner</a><?php endif; ?>
          <form method="post" action="<?= e(url()) ?>"><input type="hidden" name="action" value="logout"><?= csrf_field() ?><button type="submit">Logout</button></form>
        </div>
      </details>
    <?php else: ?>
      <a href="<?= e(url('index.php?page=login')) ?>">Login</a>
      <a class="btn btn-small" href="<?= e(url('index.php?page=register')) ?>">Daftar</a>
    <?php endif; ?>
  </nav>
</header>
<?php endif; ?>
<main class="wrap<?= $workspaceGroup !== '' ? ' wrap--workspace' : '' ?>">
<?php if ($workspaceGroup !== ''): ?>
<div class="workspace-shell">
  <aside class="workspace-sidebar">
    <a class="workspace-brand" href="<?= e(url()) ?>"><img class="brand-mark" src="<?= e(url('logo_D-removebg-preview.png')) ?>" alt=""><?= e(APP_NAME) ?></a>
    <?php if ($workspaceGroup === 'admin'): ?>
      <p class="workspace-label"><?= (current_user()['role'] ?? '') === 'owner' ? 'OWNER' : 'ADMINISTRATOR' ?></p>
      <nav aria-label="Navigasi dashboard">
        <?php if ((current_user()['role'] ?? '') === 'owner'): ?>
          <a class="<?= $page === 'owner' ? 'is-current' : '' ?>" href="<?= e(url('index.php?page=owner')) ?>">◉ <span>Dashboard Owner</span></a>
          <a class="<?= $page === 'owner-reports' ? 'is-current' : '' ?>" href="<?= e(url('index.php?page=owner-reports')) ?>">▤ <span>Laporan Lengkap</span></a>
        <?php endif; ?>
        <?php if ((current_user()['role'] ?? '') === 'admin'): ?>
          <a class="<?= $page === 'admin' ? 'is-current' : '' ?>" href="<?= e(url('index.php?page=admin')) ?>">⌂ <span>Dashboard Admin</span></a>
          <a class="<?= $page === 'admin-products' ? 'is-current' : '' ?>" href="<?= e(url('index.php?page=admin-products')) ?>">▦ <span>Kelola Produk</span></a>
          <a class="<?= $page === 'admin-categories' ? 'is-current' : '' ?>" href="<?= e(url('index.php?page=admin-categories')) ?>">◇ <span>Kategori</span></a>
          <a class="<?= $page === 'admin-orders' ? 'is-current' : '' ?>" href="<?= e(url('index.php?page=admin-orders')) ?>">▣ <span>Pesanan</span></a>
          <a class="<?= $page === 'admin-payments' ? 'is-current' : '' ?>" href="<?= e(url('index.php?page=admin-payments')) ?>">✓ <span>Pembayaran</span></a>
          <a class="<?= $page === 'admin-customers' ? 'is-current' : '' ?>" href="<?= e(url('index.php?page=admin-customers')) ?>">♙ <span>Pelanggan</span></a>
        <?php endif; ?>
      </nav>
    <?php else: ?>
      <p class="workspace-label">AKUN SAYA</p>
      <nav aria-label="Navigasi akun">
        <a class="<?= $page === 'history' ? 'is-current' : '' ?>" href="<?= e(url('index.php?page=history')) ?>">⌂ <span>Dashboard</span></a>
        <a class="<?= $page === 'cart' ? 'is-current' : '' ?>" href="<?= e(url('index.php?page=cart')) ?>">🛒 <span>Keranjang</span></a>
        <a class="<?= $page === 'downloads' ? 'is-current' : '' ?>" href="<?= e(url('index.php?page=downloads')) ?>">↓ <span>Download</span></a>
      </nav>
    <?php endif; ?>
    <a class="workspace-back" href="<?= e(url()) ?>">← <span>Kembali ke katalog</span></a>
  </aside>
  <div class="workspace-content">
<?php endif; ?>
<?php if ($flash): ?><div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
