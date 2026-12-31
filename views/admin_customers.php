<section class="panel">
  <h1>Manajemen Pelanggan</h1>
  <p class="muted">Akun nonaktif tidak dapat login. Riwayat transaksi pelanggan tetap disimpan.</p>
  <div class="table-scroll">
    <table>
      <thead>
        <tr><th>ID</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Tanggal daftar</th><th>Status</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php foreach ($customers as $customer): ?>
          <?php $active = db_bool($customer['status_aktif'] ?? false); ?>
          <tr>
            <td><?= (int)$customer['id_user'] ?></td>
            <td><?= e($customer['nama_user']) ?></td>
            <td><?= e($customer['email']) ?></td>
            <td><?= e($customer['no_hp'] ?? '-') ?></td>
            <td><?= e($customer['tgl_daftar'] ?? '-') ?></td>
            <td><?= $active ? 'Aktif' : 'Nonaktif' ?></td>
            <td>
              <form method="post" action="<?= e(url()) ?>">
                <input type="hidden" name="action" value="admin_customer_status">
                <input type="hidden" name="id_user" value="<?= (int)$customer['id_user'] ?>">
                <?= csrf_field() ?>
                <button class="btn btn-small <?= $active ? 'btn-danger' : 'btn-light' ?>" name="status" value="<?= $active ? 'nonaktif' : 'aktif' ?>">
                  <?= $active ? 'Nonaktifkan' : 'Aktifkan' ?>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php if (!$customers): ?><p>Belum ada pelanggan terdaftar.</p><?php endif; ?>
</section>
