<section class="panel">
<h1>Produk yang dapat diunduh</h1>
    <p class="muted">Masukkan kode redeem produk untuk membuka tautan. Setiap produk hanya dapat diunduh satu kali.</p>
    <?php foreach($downloads as $d): $downloadId=(int)$d['id_download']; $used=(int)$d['status_download']===1; ?>
        <div class="download-row">
            <div>
                <strong><?= e($d['nama_produk']) ?></strong>
                <?php if ($used): ?>
                    <p class="muted">Status: sudah diunduh. Kode ini hanya dapat digunakan satu kali.</p>
                <?php else: ?>
                    <p class="muted">Kode redeem Anda: <code><?= e($d['code_redeem']) ?></code></p>
                    <?php if (!empty($_SESSION['download_ready'][$downloadId])): ?>
                        <form method="post" action="<?= e(url()) ?>" class="inline-actions">
                            <input type="hidden" name="action" value="download_file">
                            <input type="hidden" name="id_download" value="<?= $downloadId ?>">
                            <?= csrf_field() ?>
                            <button class="btn btn-small" type="submit">Download</button>
                        </form>
                    <?php else: ?>
                        <form method="post" action="<?= e(url()) ?>" class="inline-actions">
                            <input type="hidden" name="action" value="redeem_download">
                            <?= csrf_field() ?>
                            <label>
                                Masukkan kode redeem
                                <input type="text" name="code_redeem" required autocomplete="off">
                            </label>
                            <button class="btn btn-small" type="submit">Buka link download</button>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
    <?php if (!$downloads): ?>
        <p>Belum ada produk yang bisa diunduh. Pastikan pembayaran sudah diverifikasi Lunas.</p>
    <?php endif; ?>
</section>
