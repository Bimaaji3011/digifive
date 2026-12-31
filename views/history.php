<?php
$paidTransactions = array_filter($transactions, static fn($transaction) => ($transaction['status_transaksi'] ?? '') === 'Lunas');
$pendingTransactions = array_filter($transactions, static fn($transaction) => in_array($transaction['status_transaksi'] ?? '', ['Menunggu Pembayaran', 'Menunggu Verifikasi'], true));
$pendingBankTransfers = array_filter($pendingTransactions, static fn($transaction) => ($transaction['metode_pembayaran'] ?? '') === 'Transfer Bank');
$paidTotal = array_sum(array_map(static fn($transaction) => (float)$transaction['total_harga'], $paidTransactions));
?>
<section class="customer-dashboard">
    <div class="dashboard-welcome"><div><p class="eyebrow">AKUN DIGIFIVE</p><h1>Dashboard Pelanggan</h1><p class="muted">Ringkasan pesanan dan produk digitalmu.</p></div><a class="btn btn-small" href="<?= e(url('index.php?page=downloads')) ?>">Produk Unduhan</a></div>
    <div class="stats customer-stats">
        <div><span>Total pesanan</span><strong><?= count($transactions) ?></strong></div>
        <div><span>Menunggu pembayaran</span><strong><?= count($pendingTransactions) ?></strong></div>
        <div><span>Total pembayaran lunas</span><strong><?= money($paidTotal) ?></strong></div>
    </div>
    <section class="panel customer-orders">
<h2>Pesanan Terbaru</h2>
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status transaksi</th>
                    <th>Status pembayaran</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($transactions as $t): ?>
                    <tr>
                        <td>#<?= (int)$t['id_transaksi'] ?></td>
                        <td><?= e($t['tgl_transaksi']??$t['tgl_create']) ?></td>
                        <td><?= money($t['total_harga']) ?></td>
                        <td><span class="tag"><?= e($t['status_transaksi']) ?></span></td>
                        <td><?= e($t['status_pembayaran']??'Belum ada') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if (!$transactions): ?>
        <p>Belum ada transaksi.</p>
    <?php endif; ?>
        <?php if ($pendingBankTransfers): ?>
            <div class="bank-transfer-details">
                <h3>Rekening tujuan transfer</h3>
                <dl>
                    <div><dt>Bank</dt><dd><?= e(PAYMENT_BANK_NAME) ?></dd></div>
                    <div><dt>Nomor rekening</dt><dd><strong><?= e(PAYMENT_ACCOUNT_NUMBER) ?></strong></dd></div>
                    <div><dt>Atas nama</dt><dd><?= e(PAYMENT_ACCOUNT_HOLDER) ?></dd></div>
                </dl>
                <p>Silakan transfer sesuai nominal pesanan yang berstatus menunggu pembayaran. Pembayaran akan diverifikasi admin.</p>
                <p class="muted">Rekening ini hanya untuk simulasi dan tidak dapat menerima transfer sungguhan. Untuk pembayaran nyata, gunakan rekening resmi toko.</p>
            </div>
        <?php endif; ?>
        <p class="muted">Setelah transfer, tunggu admin memverifikasi pembayaran. Produk yang lunas dapat diunduh dari menu Download.</p>
    </section>
</section>
