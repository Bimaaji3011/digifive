<section class="panel">
  <p class="eyebrow">OWNER</p>
  <h1>Laporan Penjualan</h1>
  <form method="get" action="<?= e(url('index.php')) ?>" class="report-filter">
    <input type="hidden" name="page" value="owner-reports">
    <div>
      <label for="report-start">Dari tanggal</label>
      <input id="report-start" type="date" name="start" value="<?= e($startDate) ?>" required>
    </div>
    <div>
      <label for="report-end">Sampai tanggal</label>
      <input id="report-end" type="date" name="end" value="<?= e($endDate) ?>" required>
    </div>
    <button class="btn" type="submit">Tampilkan</button>
  </form>

  <?php if ($reportError): ?>
    <p class="alert error">Rentang tanggal tidak valid. Masukkan tanggal yang benar dan pastikan tanggal awal tidak melewati tanggal akhir.</p>
  <?php elseif ($reportDatabaseError): ?>
    <p class="alert error">Laporan gagal dimuat karena terjadi kesalahan database. Silakan coba lagi nanti.</p>
  <?php else: ?>
    <?php
      $totalTransactions = array_sum(array_map(static fn($row) => (int)$row['jumlah_transaksi'], $reports['daily']));
      $paidTransactions = array_sum(array_map(static fn($row) => (int)$row['jumlah_lunas'], $reports['daily']));
      $totalRevenue = array_sum(array_map(static fn($row) => (float)$row['pendapatan'], $reports['daily']));
    ?>
    <div class="stats">
      <div><span>Total transaksi</span><strong><?= $totalTransactions ?></strong></div>
      <div><span>Transaksi lunas</span><strong><?= $paidTransactions ?></strong></div>
      <div><span>Total pendapatan</span><strong><?= money($totalRevenue) ?></strong></div>
    </div>

    <?php
      $chartRows = array_reverse(array_slice($reports['daily'], 0, 10));
      $maxRevenue = max(1, ...array_map(static fn($row) => (float)$row['pendapatan'], $chartRows));
    ?>
    <section class="report-chart panel" aria-label="Grafik pendapatan harian">
      <div class="report-chart-heading"><div><h2>Grafik Penjualan</h2><p class="muted">Pendapatan dari transaksi lunas per hari</p></div><span><?= count($chartRows) ?> hari terakhir</span></div>
      <?php if ($chartRows): ?>
        <div class="report-bars">
          <?php foreach ($chartRows as $row): $barHeight = max(4, ((float)$row['pendapatan'] / $maxRevenue) * 100); ?>
            <div class="report-bar-item" title="<?= e($row['tanggal']) ?>: <?= e(money($row['pendapatan'])) ?>">
              <span class="report-bar-value"><?= money($row['pendapatan']) ?></span>
              <span class="report-bar" style="height: <?= number_format($barHeight, 1, '.', '') ?>%"></span>
              <small><?= e(date('d/m', strtotime($row['tanggal']))) ?></small>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <p class="muted">Belum ada data penjualan pada rentang ini.</p>
      <?php endif; ?>
    </section>

    <h2>Laporan penjualan harian</h2>
    <div class="table-scroll">
      <table>
        <thead><tr><th>Tanggal</th><th>Jumlah transaksi</th><th>Transaksi lunas</th><th>Produk terjual (lunas)</th></tr></thead>
        <tbody>
          <?php foreach ($reports['daily'] as $row): ?>
            <tr><td><?= e($row['tanggal']) ?></td><td><?= (int)$row['jumlah_transaksi'] ?></td><td><?= (int)$row['jumlah_lunas'] ?></td><td><?= (int)$row['jumlah_produk_terjual'] ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php if (!$reports['daily']): ?><p>Tidak ada transaksi pada rentang tanggal ini.</p><?php endif; ?>

    <h2>Laporan transaksi berdasarkan status</h2>
    <div class="table-scroll">
      <table>
        <thead><tr><th>Status transaksi</th><th>Jumlah</th></tr></thead>
        <tbody>
          <?php foreach ($reports['statuses'] as $row): ?>
            <tr><td><?= e($row['status_transaksi'] ?? 'Tanpa status') ?></td><td><?= (int)$row['jumlah'] ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php if (!$reports['statuses']): ?><p>Tidak ada transaksi untuk dilaporkan.</p><?php endif; ?>

    <h2>Laporan pendapatan harian</h2>
    <div class="table-scroll">
      <table>
        <thead><tr><th>Tanggal</th><th>Pendapatan (transaksi lunas)</th></tr></thead>
        <tbody>
          <?php foreach ($reports['daily'] as $row): ?>
            <tr><td><?= e($row['tanggal']) ?></td><td><?= money($row['pendapatan']) ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>
