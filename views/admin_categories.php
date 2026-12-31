<section class="panel">
    <h1>Manajemen Kategori</h1>
    <form method="post" action="<?= e(url()) ?>" class="form-grid">
        <input type="hidden" name="action" value="admin_create_category">
        <?= csrf_field() ?>
        <div>
            <label>Nama kategori</label>
            <input name="nama_kategori" required>
        </div>
        <div>
            <label>Deskripsi</label>
            <input name="deskripsi_kategori" required>
        </div>
        <button class="btn" type="submit">Tambah Kategori</button>
    </form>

    <h2>Daftar kategori</h2>
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($categories as $c): $active=db_bool($c['status_aktif']??false); ?>
                    <tr>
                        <td><?= (int)$c['id_kategori'] ?></td>
                        <td><?= e($c['nama_kategori']) ?></td>
                        <td><?= e($c['deskripsi_kategori']) ?></td>
                        <td><?= $active?'Aktif':'Nonaktif' ?></td>
                        <td>
                            <div class="category-actions">
                                <details class="row-editor">
                                    <summary>Ubah</summary>
                                    <form method="post" action="<?= e(url()) ?>">
                                        <input type="hidden" name="action" value="admin_update_category">
                                        <input type="hidden" name="id_kategori" value="<?= (int)$c['id_kategori'] ?>">
                                        <?= csrf_field() ?>
                                        <label>Nama kategori</label>
                                        <input name="nama_kategori" value="<?= e($c['nama_kategori']) ?>" required>
                                        <label>Deskripsi</label>
                                        <input name="deskripsi_kategori" value="<?= e($c['deskripsi_kategori']) ?>" required>
                                        <button class="btn btn-small" type="submit">Simpan</button>
                                    </form>
                                </details>
                                <form method="post" action="<?= e(url()) ?>">
                                    <input type="hidden" name="action" value="admin_category_status">
                                    <input type="hidden" name="id_kategori" value="<?= (int)$c['id_kategori'] ?>">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-small <?= $active?'btn-light':' ' ?>" name="status" value="<?= $active?'nonaktif':'aktif' ?>" type="submit">
                                        <?= $active?'Nonaktifkan':'Aktifkan' ?>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
