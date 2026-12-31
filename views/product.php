<?php if (!$product): ?>
<section class="panel"><h2>Produk tidak ditemukan</h2><a href="<?= e(url()) ?>">Kembali</a></section>
<?php else: ?>
<?php
$reviewCount = count($reviews);
$ratedReviews = array_filter($reviews, static fn($review) => (int)$review['rating'] >= 1 && (int)$review['rating'] <= 5);
$ratingCount = count($ratedReviews);
$averageRating = $ratingCount ? array_sum(array_map(static fn($review) => (int)$review['rating'], $ratedReviews)) / $ratingCount : 0;
$lightroomPhoto = stripos($product['nama_produk'], 'lightroom') !== false || stripos($product['nama_produk'], 'light room') !== false;
$scriptFontPhoto = stripos($product['nama_produk'], 'font') !== false || stripos($product['nama_produk'], 'script') !== false;
$iconIllustrationPhoto = stripos($product['nama_produk'], 'icon') !== false || stripos($product['nama_produk'], 'ilustrasi') !== false;
$templateCvPhoto = stripos($product['nama_produk'], 'cv') !== false || stripos($product['nama_produk'], 'template') !== false;
$ebookPhoto = stripos($product['nama_produk'], 'e-book') !== false || stripos($product['nama_produk'], 'ebook') !== false || stripos($product['nama_kategori'], 'e-book') !== false || stripos($product['nama_kategori'], 'ebook') !== false;
?>
<section class="product-detail-layout">
  <div class="product-detail-art product-art--<?= (int)$product['id_produk'] % 5 ?><?= $lightroomPhoto ? ' product-art--photo' : '' ?><?= $scriptFontPhoto ? ' product-art--photo' : '' ?><?= $iconIllustrationPhoto ? ' product-art--photo' : '' ?><?= $templateCvPhoto ? ' product-art--photo product-detail-art--template-cv' : '' ?><?= $ebookPhoto ? ' product-art--photo' : '' ?>" aria-hidden="true"><?php if ($lightroomPhoto): ?><img src="<?= e(url('foto-lightroom.jpeg')) ?>" alt=""><?php elseif ($scriptFontPhoto): ?><img src="<?= e(url('foto-script-font.jpeg')) ?>" alt=""><?php elseif ($iconIllustrationPhoto): ?><img src="<?= e(url('foto-icon-ilustrasi.jpeg')) ?>" alt=""><?php elseif ($templateCvPhoto): ?><img src="<?= e(url('foto-template-cv.jpg')) ?>" alt=""><?php elseif ($ebookPhoto): ?><img src="<?= e(url('foto-ebook.jpg')) ?>" alt=""><?php else: ?><span><?= e(mb_strtoupper(mb_substr($product['nama_produk'], 0, 2))) ?></span><?php endif; ?></div>
  <div class="product-detail-info">
    <span class="tag"><?= e($product['nama_kategori']) ?></span>
    <h1><?= e($product['nama_produk']) ?></h1>
    <p class="detail-rating"><?php if ($ratingCount): ?><span class="stars">★</span> <?= number_format($averageRating, 1, ',', '.') ?> (<?= $ratingCount ?> rating)<?php else: ?>Belum ada rating<?php endif; ?></p>
    <p class="detail-description"><?= nl2br(e($product['deskripsi_produk'])) ?></p>
    <div class="detail-price"><?= money($product['harga']) ?></div>
    <p class="muted detail-stock">Stok tersedia: <strong><?= (int)$product['jumlah_stok'] ?></strong></p>
    <ul class="detail-benefits">
      <li>Informasi file tersedia setelah pesanan lunas</li>
      <li>Pembayaran diverifikasi admin</li>
      <li>Produk dapat diunduh dari akun</li>
    </ul>
    <form method="post" action="<?= e(url()) ?>" class="detail-cart-form">
      <input type="hidden" name="action" value="add_cart"><input type="hidden" name="id_produk" value="<?= (int)$product['id_produk'] ?>"><?= csrf_field() ?>
      <button class="btn" type="submit">Tambah ke Keranjang</button>
    </form>
  </div>
</section>
<section class="panel reviews-panel" id="reviews"><h2>Ulasan pembeli <span><?= $reviewCount ?></span></h2>
<?php foreach($reviews as $r): ?><div class="review"><strong><?= e($r['nama_user']) ?></strong> <span class="stars"><?= str_repeat('★',max(0,min(5,(int)$r['rating']))) ?></span><p><?= e($r['komentar']) ?></p></div><?php endforeach; ?>
<?php if (!$reviews): ?><p class="muted">Belum ada ulasan.</p><?php endif; ?>
<?php if (current_user()): ?>
<form method="post" action="<?= e(url()) ?>" class="form-narrow">
  <input type="hidden" name="action" value="review"><input type="hidden" name="id_produk" value="<?= (int)$product['id_produk'] ?>"><?= csrf_field() ?>
  <label>Rating</label><select name="rating" required><option value="">Pilih bintang</option><?php for($i=5;$i>=1;$i--): ?><option value="<?= $i ?>"><?= $i ?> bintang</option><?php endfor; ?></select>
  <label>Ulasan</label><textarea name="komentar" required></textarea><button class="btn" type="submit">Kirim Ulasan</button>
  <small class="muted">Ulasan hanya diterima dari pembeli dengan transaksi lunas.</small>
</form>
<?php endif; ?>
</section>
<?php endif; ?>
