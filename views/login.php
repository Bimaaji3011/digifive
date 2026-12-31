<section class="panel form-panel">
    <h1>Login</h1>
    <p class="muted">Masuk ke akun <?= e(APP_NAME) ?>.</p>
    <form method="post" action="<?= e(url()) ?>">
        <input type="hidden" name="action" value="login"><?= csrf_field() ?>
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button class="btn" type="submit">Login</button>
    </form>
    <p>Belum punya akun? <a href="<?= e(url('index.php?page=register')) ?>">Daftar</a></p>
</section>
