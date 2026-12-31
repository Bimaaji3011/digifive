<section class="panel">
    <h1>Manajemen Produk</h1>
    <form method="post" enctype="multipart/form-data" action="<?= e(url()) ?>" class="form-grid">
        <input type="hidden" name="action" value="admin_create_product">
        <?= csrf_field() ?>
        <div>
            <label>Nama produk</label>
            <input name="nama_produk" required>
        </div>
        <div>
            <label>Harga (Rupiah)</label>
            <input type="number" name="harga" min="0" step="100" required>
        </div>
        <div>
            <label>Kategori</label>
            <select name="id_kategori" required>
                <?php foreach($categories as $c): ?>
                    <option value="<?= (int)$c['id_kategori'] ?>"><?= e($c['nama_kategori']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label>File produk (maks. 25 MB)</label>
            <input type="file" name="file_produk" required>
        </div>
        <div class="full">
            <label>Deskripsi</label>
            <textarea name="deskripsi_produk" required></textarea>
        </div>
        <button class="btn" type="submit">Tambah Produk</button>
    </form>

    <h2>Daftar produk</h2>
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>File server</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
<?php foreach($products as $p): $active=db_bool($p['status_aktif']??false); ?><tr><td><?= (int)$p['id_produk'] ?></td><td><?= e($p['nama_produk']) ?></td><td><?= e($p['nama_kategori']??'-') ?></td><td><?= money($p['harga']) ?></td><td><?= e($p['file_produk']) ?></td><td><?= $active?'Aktif':'Nonaktif' ?></td><td>
<details class="row-editor"><summary>Ubah</summary><form method="post" action="<?= e(url()) ?>"><input type="hidden" name="action" value="admin_update_product"><input type="hidden" name="id_produk" value="<?= (int)$p['id_produk'] ?>"><?= csrf_field() ?><label>Nama produk</label><input name="nama_produk" value="<?= e($p['nama_produk']) ?>" required><label>Harga</label><input type="number" name="harga" min="0" step="100" value="<?= e((string)$p['harga']) ?>" required><label>Kategori</label><select name="id_kategori" required><?php if(!in_array((string)$p['id_kategori'],array_map('strval',array_column($categories,'id_kategori')),true)): ?><option value="" selected disabled>Pilih kategori aktif</option><?php endif; ?><?php foreach($categories as $c): ?><option value="<?= (int)$c['id_kategori'] ?>" <?= (int)$p['id_kategori']===(int)$c['id_kategori']?'selected':'' ?>><?= e($c['nama_kategori']) ?></option><?php endforeach; ?></select><label>Deskripsi</label><textarea name="deskripsi_produk" required><?= e($p['deskripsi_produk']) ?></textarea><label>Status produk</label><select name="status_aktif"><option value="aktif" <?= $active?'selected':'' ?>>Aktif</option><option value="nonaktif" <?= !$active?'selected':'' ?>>Nonaktif</option></select><button class="btn btn-small" type="submit">Simpan</button></form></details>
</td></tr><?php endforeach; ?>
</tbody></table></div></section>
