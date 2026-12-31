<section class="panel form-panel">
    <h1>Buat akun</h1>
    <p class="muted">Daftar untuk membeli dan mengunduh produk digital.</p>
    <form method="post" action="<?= e(url()) ?>">
        <input type="hidden" name="action" value="register"><?= csrf_field() ?>
        <label>Nama lengkap</label>
        <input name="nama" required maxlength="120">
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Password</label>
        <input type="password" name="password" minlength="8" required>
<button class="btn" type="submit">Daftar</button>
</form><p>Sudah punya akun? <a href="<?= e(url('index.php?page=login')) ?>">Login</a></p></section>
