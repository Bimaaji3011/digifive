<section class="panel">
    <h1>Verifikasi Pembayaran</h1>
    <p class="muted">Periksa mutasi bank secara manual sebelum menandai transaksi sebagai Lunas.</p>
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th>Pembeli</th>
                    <th>Jumlah</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Keputusan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($payments as $p): ?>
                    <tr>
                        <td>#<?= (int)$p['id_transaksi'] ?></td>
                        <td><?= e($p['nama_user']) ?><br><small><?= e($p['email']) ?></small></td>
                        <td><?= e((string)$p['jumlah_pembayaran']) ?></td>
                        <td><?= e($p['metode_pembayaran']) ?></td>
                        <td><?= e($p['status_pembayaran']) ?></td>
                        <td>
                            <form method="post" action="<?= e(url()) ?>" class="inline-actions">
                                <input type="hidden" name="action" value="admin_verify_payment">
                                <input type="hidden" name="id_transaksi" value="<?= (int)$p['id_transaksi'] ?>">
                                <?= csrf_field() ?>
                                <button class="btn btn-small" name="status" value="Lunas">Lunas</button>
                                <button class="btn btn-small btn-danger" name="status" value="Ditolak">Tolak</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if(!$payments): ?>
        <p>Tidak ada pembayaran yang menunggu verifikasi.</p>
    <?php endif; ?>
</section>
