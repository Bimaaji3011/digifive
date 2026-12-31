<section class="panel">
  <p class="eyebrow">OWNER</p>
  <h1>Dashboard Owner</h1>
  <div class="stats">
    <div>
      <span>Total pelanggan</span>
      <strong><?= (int)($customers ?? 0) ?></strong>
    </div>
    <div>
      <span>Total admin</span>
      <strong><?= (int)($admins ?? 0) ?></strong>
    </div>
    <div>
      <span>Total owner</span>
      <strong><?= (int)($owners ?? 0) ?></strong>
    </div>
  </div>

  <div class="admin-links">
    <a class="btn" href="<?= e(url('index.php?page=owner-reports')) ?>">Lihat Laporan</a>
    <a class="btn btn-light" href="<?= e(url()) ?>">Katalog Produk</a>
  </div>

  <h2>Ringkasan transaksi terbaru</h2>
  <div class="table-scroll">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Pelanggan</th>
          <th>Total</th>
          <th>Status</th>
          <th>Pembayaran</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach (array_slice($transactions, 0, 20) as $t): ?>
          <tr>
            <td>#<?= (int)$t['id_transaksi'] ?></td>
            <td><?= e($t['nama_user']) ?><br><small><?= e($t['email']) ?></small></td>
            <td><?= money($t['total_harga']) ?></td>
            <td><?= e($t['status_transaksi']) ?></td>
            <td><?= e($t['status_pembayaran'] ?? '-') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
