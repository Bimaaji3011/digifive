<section class="panel">
<h1>Manajemen Pesanan</h1>
<p class="muted">Pantau seluruh transaksi pelanggan dan status pembayarannya.</p>
<div class="table-scroll">
<table>
<thead>
<tr><th>ID</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Status pesanan</th><th>Status pembayaran</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php foreach ($transactions as $t): ?>
          <tr>
            <td>#<?= (int)$t['id_transaksi'] ?></td>
            <td><?= e($t['nama_user']) ?><br><small><?= e($t['email']) ?></small></td>
            <td><?= e($t['tgl_transaksi'] ?? $t['tgl_create'] ?? '-') ?></td>
            <td><?= money($t['total_harga']) ?></td>
            <td><span class="tag"><?= e($t['status_transaksi']) ?></span></td>
            <td><?= e($t['status_pembayaran'] ?? 'Belum ada') ?></td>
            <td>
              <?php if (($t['status_pembayaran'] ?? '') === 'Menunggu Verifikasi'): ?>
                <a class="btn btn-small" href="<?= e(url('index.php?page=admin-payments')) ?>">Verifikasi</a>
              <?php else: ?>
                -
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php if (!$transactions): ?><p>Belum ada pesanan.</p><?php endif; ?>
</section>
