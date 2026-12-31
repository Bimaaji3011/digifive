<section class="panel"><p class="eyebrow">ADMINISTRATOR</p>
<h1>Dashboard Admin</h1><div class="stats">
    <div><span>Total produk</span>
    <strong><?= count($products) ?></strong></div>
    <div><span>Kategori</span>
    <strong><?= count($categories) ?></strong></div>
    <div><span>Transaksi</span>
    <strong><?= count($transactions) ?></strong></div></div>
<div class="admin-links admin-links--vertical">
    <a class="btn" href="<?= e(url('index.php?page=admin-products')) ?>">Kelola Produk</a>
    <a class="btn" href="<?= e(url('index.php?page=admin-categories')) ?>">Kelola Kategori</a>
    <a class="btn" href="<?= e(url('index.php?page=admin-orders')) ?>">Kelola Pesanan</a>
    <a class="btn" href="<?= e(url('index.php?page=admin-payments')) ?>">Verifikasi Pembayaran</a>
    <a class="btn" href="<?= e(url('index.php?page=admin-customers')) ?>">Kelola Pelanggan</a>
</div>
<h2>Transaksi terbaru</h2>
<div class="table-scroll"><table><thead><tr>
    <th>ID</th>
    <th>Pembeli</th>
    <th>Total</th>
    <th>Status</th>
    <th>Pembayaran</th>
</tr></thead><tbody>
<?php foreach(array_slice($transactions,0,20) as $t): ?>
    <tr><td>#<?= (int)$t['id_transaksi'] ?></td>
    <td><?= e($t['nama_user']) ?><br><small><?= e($t['email']) ?></small></td>
    <td><?= money($t['total_harga']) ?></td><td><?= e($t['status_transaksi']) ?></td>
    <td><?= e($t['status_pembayaran']??'-') ?></td></tr><?php endforeach; ?>
</tbody></table></div></section>
