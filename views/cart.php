<section class="panel">
    <div class="cart-heading">
        <h1>Keranjang</h1>
        <?php if ($items): ?>
            <form method="post" action="<?= e(url()) ?>" class="cart-clear-form" onsubmit="return confirm('Kosongkan semua produk dari keranjang?')">
                <input type="hidden" name="action" value="clear_cart">
                <?= csrf_field() ?>
                <button class="btn btn-small btn-light" type="submit">Kosongkan keranjang</button>
            </form>
        <?php endif; ?>
    </div>
    <?php if (!$items): ?>
        <p>Keranjang masih kosong.</p>
        <a class="btn" href="<?= e(url()) ?>">Lihat katalog</a>
    <?php else: ?>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($items as $it): ?>
                        <tr>
                            <td><?= e($it['p']['nama_produk']) ?></td>
                            <td><?= money($it['p']['harga']) ?></td>
                            <td><?= $it['qty'] ?></td>
                            <td><?= money((float)$it['p']['harga']*$it['qty']) ?></td>
                            <td>
                                <form method="post" action="<?= e(url()) ?>" class="cart-remove-form">
                                    <input type="hidden" name="action" value="remove_cart">
                                    <input type="hidden" name="id_produk" value="<?= (int)$it['p']['id_produk'] ?>">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-small btn-danger" type="submit" aria-label="Hapus <?= e($it['p']['nama_produk']) ?> dari keranjang">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <h2>Total: <?= money($total) ?></h2>
        <?php if (current_user()): ?>
            <form method="post" action="<?= e(url()) ?>" class="form-narrow">
                <input type="hidden" name="action" value="checkout">
                <?= csrf_field() ?>
                <p><strong>Metode pembayaran:</strong> Transfer Bank</p>
                <div class="bank-transfer-details">
                    <h3>Rekening tujuan</h3>
                    <dl>
                        <div><dt>Bank</dt><dd><?= e(PAYMENT_BANK_NAME) ?></dd></div>
                        <div><dt>Nomor rekening</dt><dd><strong><?= e(PAYMENT_ACCOUNT_NUMBER) ?></strong></dd></div>
                        <div><dt>Atas nama</dt><dd><?= e(PAYMENT_ACCOUNT_HOLDER) ?></dd></div>
                        <div><dt>Nominal transfer</dt><dd><strong><?= money($total) ?></strong></dd></div>
                    </dl>
                    <p class="muted">Rekening ini hanya untuk simulasi dan tidak dapat menerima transfer sungguhan. Untuk pembayaran nyata, gunakan rekening resmi toko.</p>
                </div>
                <p class="muted">Pembayaran diverifikasi admin secara manual. Pesanan belum lunas sampai diverifikasi.</p>
                <button class="btn" type="submit">Buat Pesanan</button>
            </form>
<?php else: ?><p>Login terlebih dahulu untuk checkout.</p><a class="btn" href="<?= e(url('index.php?page=login')) ?>">Login</a><?php endif; ?>
<?php endif; ?></section>
