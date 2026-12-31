<?php
$categorySymbols = ['software' => '▦', 'desain' => '✿', 'design' => '✿', 'template' => '◆', 'game' => '●', 'e-book' => '▤', 'ebook' => '▤', 'audio' => '♫', 'musik' => '♫', 'aset grafis & ilustrasi' => '▧', 'font' => 'Aa', 'preset & filter' => '◈'];
$categoryImages = [
    'aset grafis & ilustrasi' => 'foto-icon-ilustrasi.jpeg',
    'e-book' => 'foto-ebook.jpg',
    'ebook' => 'foto-ebook.jpg',
    'font' => 'foto-script-font.jpeg',
    'preset & filter' => 'foto-lightroom.jpeg',
    'template digital' => 'foto-template-cv.jpg',
];
$latestProducts = array_slice($products, 0, 4);
$visibleCategories = array_slice($categories, 0, 5);
?>
<div class="home-layout">
    <div class="home-main">
        <section class="home-hero">
            <div class="hero-copy">
                <p class="eyebrow">DIGIFIVE</p>
                <h1>Jelajahi Dunia Produk Digital dengan <span>Mudah &amp; Aman</span></h1>
                <p>Temukan produk digital berkualitas untuk mendukung kreativitas dan produktivitasmu.</p>
                <a class="btn hero-button" href="#popular">Mulai Belanja <span aria-hidden="true">→</span></a>
            </div>
            <div class="hero-art" aria-hidden="true">
                <span class="hero-float hero-float--file">▦</span>
                <span class="hero-float hero-float--cloud">⌘</span>
                <span class="hero-float hero-float--play">▶</span>
                <div class="hero-orbit"></div>
                <div class="hero-laptop"><div class="hero-screen">&lt;/&gt;</div></div>
            </div>
            <span class="hero-dots" aria-hidden="true"><i></i><i></i><i></i></span>
        </section>

        <section id="categories" class="home-section">
            <div class="section-head">
                <h2>Kategori Produk</h2>
                <a href="<?= e(url()) ?>">Lihat Semua <span aria-hidden="true">→</span></a>
            </div>
            <div class="category-grid">
                <?php foreach ($visibleCategories as $category):
                    $categoryName = $category['nama_kategori'];
                    $categoryKey = mb_strtolower($categoryName);
                    $categoryIcon = $categorySymbols[$categoryKey] ?? '✦';
                    $categoryImage = $categoryImages[$categoryKey] ?? null;
                    if ($categoryImage === null && stripos($categoryKey, 'preset') !== false && stripos($categoryKey, 'filter') !== false) {
                        $categoryImage = 'foto-lightroom.jpeg';
                    }
                ?>
                    <a class="category-tile" href="<?= e(url('index.php?kategori=' . (int)$category['id_kategori'])) ?>">
                        <?php if ($categoryImage): ?>
                            <span class="category-icon category-icon--photo" aria-hidden="true">
                                <img src="<?= e(url($categoryImage)) ?>" alt="">
                            </span>
                        <?php else: ?>
                            <span class="category-icon" aria-hidden="true"><?= e($categoryIcon) ?></span>
                        <?php endif; ?>
                        <strong><?= e($categoryName) ?></strong>
                        <small>Jelajahi</small>
                    </a>
                <?php endforeach; ?>
                <?php if (!$categories): ?><p class="muted">Kategori akan segera hadir.</p><?php endif; ?>
            </div>
        </section>

        <section id="popular" class="home-section">
            <div class="section-head">
                <h2><?= !empty($_GET['q']) || !empty($_GET['kategori']) ? 'Hasil Katalog' : 'Produk Pilihan' ?></h2>
                <span><?= count($products) ?> produk</span>
            </div>
            <div class="product-grid">
                <?php foreach ($products as $index => $product): ?>
                    <?php $lightroomPhoto = stripos($product['nama_produk'], 'lightroom') !== false || stripos($product['nama_produk'], 'light room') !== false; ?>
                    <?php $scriptFontPhoto = stripos($product['nama_produk'], 'font') !== false || stripos($product['nama_produk'], 'script') !== false; ?>
                    <?php $iconIllustrationPhoto = stripos($product['nama_produk'], 'icon') !== false || stripos($product['nama_produk'], 'ilustrasi') !== false; ?>
                    <?php $templateCvPhoto = stripos($product['nama_produk'], 'cv') !== false || stripos($product['nama_produk'], 'template') !== false; ?>
                    <?php $ebookPhoto = stripos($product['nama_produk'], 'e-book') !== false || stripos($product['nama_produk'], 'ebook') !== false || stripos($product['nama_kategori'], 'e-book') !== false || stripos($product['nama_kategori'], 'ebook') !== false; ?>
                    <article class="product-card home-product-card">
                        <a class="product-art product-art--<?= $index % 5 ?><?= $lightroomPhoto ? ' product-art--photo' : '' ?><?= $scriptFontPhoto ? ' product-art--photo' : '' ?><?= $iconIllustrationPhoto ? ' product-art--photo' : '' ?><?= $templateCvPhoto ? ' product-art--photo product-art--template-cv' : '' ?><?= $ebookPhoto ? ' product-art--photo' : '' ?>" href="<?= e(url('index.php?page=product&id=' . (int)$product['id_produk'])) ?>" aria-label="Lihat <?= e($product['nama_produk']) ?>">
                            <?php if ($lightroomPhoto): ?>
                                <img src="<?= e(url('foto-lightroom.jpeg')) ?>" alt="">
                            <?php elseif ($scriptFontPhoto): ?>
                                <img src="<?= e(url('foto-script-font.jpeg')) ?>" alt="Stylish Font Maker">
                            <?php elseif ($iconIllustrationPhoto): ?>
                                <img src="<?= e(url('foto-icon-ilustrasi.jpeg')) ?>" alt="Paket Icon dan Ilustrasi">
                            <?php elseif ($templateCvPhoto): ?>
                                <img src="<?= e(url('foto-template-cv.jpg')) ?>" alt="Template CV Profesional">
                            <?php elseif ($ebookPhoto): ?>
                                <img src="<?= e(url('foto-ebook.jpg')) ?>" alt="E-book digital">
                            <?php else: ?>
                                <span><?= e(mb_strtoupper(mb_substr($product['nama_produk'], 0, 2))) ?></span>
                            <?php endif; ?>
                        </a>
                        <span class="tag"><?= e($product['nama_kategori']) ?></span>
                        <h3><a href="<?= e(url('index.php?page=product&id=' . (int)$product['id_produk'])) ?>"><?= e($product['nama_produk']) ?></a></h3>
                        <p class="muted"><?= e(mb_strimwidth($product['deskripsi_produk'], 0, 55, '...')) ?></p>
                        <div class="product-price"><?= money($product['harga']) ?></div>
                        <a class="product-detail-link" href="<?= e(url('index.php?page=product&id=' . (int)$product['id_produk'])) ?>" title="Lihat detail sebelum membeli" aria-label="Lihat detail <?= e($product['nama_produk']) ?> sebelum membeli">
                            <span class="product-detail-button" aria-hidden="true">↗</span>
                        </a>
                    </article>
                <?php endforeach; ?>
                <?php if (!$products): ?>
                    <p class="empty-products"><?= !empty($_GET['q']) ? 'Produk tidak ditemukan. Coba kata kunci lain.' : 'Belum ada produk aktif. Admin dapat menambahkan produk dari dashboard.' ?></p>
                <?php endif; ?>
            </div>
        </section>

        <section id="benefits" class="benefit-strip" aria-label="Keunggulan DigiFive">
            <div><span aria-hidden="true">⬟</span><p><strong>Transaksi Aman</strong><small>Pembayaran terjamin</small></p></div>
            <div><span aria-hidden="true">ϟ</span><p><strong>Proses Cepat</strong><small>Download setelah pembayaran</small></p></div>
            <div><span aria-hidden="true">◉</span><p><strong>Bantuan 24/7</strong><small>Siap membantu kapan saja</small></p></div>
        </section>
    </div>

    <aside class="home-sidebar">
        <section class="sidebar-account">
            <div class="sidebar-account-heading"><span class="avatar-large" aria-hidden="true"><?= current_user() ? e(mb_strtoupper(mb_substr(current_user()['nama_user'], 0, 1))) : '•' ?></span><strong><?= current_user() ? e(current_user()['nama_user']) : 'Tamu' ?></strong><span aria-hidden="true">⌄</span></div>
            <?php if (current_user()): ?>
                <a href="<?= e(url('index.php?page=history')) ?>">Transaksi Saya <span>→</span></a>
                <a href="<?= e(url('index.php?page=downloads')) ?>">Produk Unduhan <span>→</span></a>
                <form method="post" action="<?= e(url()) ?>"><input type="hidden" name="action" value="logout"><?= csrf_field() ?><button type="submit">Logout</button></form>
            <?php else: ?>
                <a href="<?= e(url('index.php?page=login')) ?>">Login <span>→</span></a>
                <a href="<?= e(url('index.php?page=register')) ?>">Daftar <span>→</span></a>
            <?php endif; ?>
        </section>

        <section class="discover-banner">
            <div><h2>Temukan Produk Digital</h2><p>Perangkat kreatif dan produktivitas untuk kebutuhanmu.</p><a href="#popular">Jelajahi Produk <span aria-hidden="true">→</span></a></div>
            <span class="banner-art" aria-hidden="true">✦</span>
        </section>

        <section class="latest-panel">
            <div class="section-head"><h2>Produk Terbaru</h2><a href="#popular">Lihat Semua <span aria-hidden="true">→</span></a></div>
            <?php foreach ($latestProducts as $index => $product): ?>
                <?php $lightroomPhoto = stripos($product['nama_produk'], 'lightroom') !== false || stripos($product['nama_produk'], 'light room') !== false; ?>
                <?php $scriptFontPhoto = stripos($product['nama_produk'], 'font') !== false || stripos($product['nama_produk'], 'script') !== false; ?>
                <?php $iconIllustrationPhoto = stripos($product['nama_produk'], 'icon') !== false || stripos($product['nama_produk'], 'ilustrasi') !== false; ?>
                <?php $templateCvPhoto = stripos($product['nama_produk'], 'cv') !== false || stripos($product['nama_produk'], 'template') !== false; ?>
                <?php $ebookPhoto = stripos($product['nama_produk'], 'e-book') !== false || stripos($product['nama_produk'], 'ebook') !== false || stripos($product['nama_kategori'], 'e-book') !== false || stripos($product['nama_kategori'], 'ebook') !== false; ?>
                <a class="latest-item" href="<?= e(url('index.php?page=product&id=' . (int)$product['id_produk'])) ?>">
                    <span class="latest-art<?= $templateCvPhoto ? ' latest-art--template-cv' : '' ?> product-art--<?= $index % 5 ?>"><?= $lightroomPhoto ? '<img src="' . e(url('foto-lightroom.jpeg')) . '" alt="">' : ($scriptFontPhoto ? '<img src="' . e(url('foto-script-font.jpeg')) . '" alt="">' : ($iconIllustrationPhoto ? '<img src="' . e(url('foto-icon-ilustrasi.jpeg')) . '" alt="">' : ($templateCvPhoto ? '<img src="' . e(url('foto-template-cv.jpg')) . '" alt="">' : ($ebookPhoto ? '<img src="' . e(url('foto-ebook.jpg')) . '" alt="">' : e(mb_strtoupper(mb_substr($product['nama_produk'], 0, 2))))))) ?></span>
                    <span class="latest-copy"><strong><?= e($product['nama_produk']) ?></strong><small><?= e($product['nama_kategori']) ?></small><b><?= money($product['harga']) ?></b></span>
                </a>
            <?php endforeach; ?>
            <?php if (!$latestProducts): ?><p class="muted">Belum ada produk.</p><?php endif; ?>
        </section>
    </aside>
</div>
