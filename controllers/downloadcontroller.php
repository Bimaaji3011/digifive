<?php
class DownloadController {
    public function __construct(private $db) {}
    public function redeem(): void {
        require_login();
        verify_csrf();
        $code = trim((string)($_POST['code_redeem'] ?? ''));
        if ($code === '') {
            flash('Masukkan kode redeem terlebih dahulu.','error');
            redirect('index.php?page=downloads');
        }

        try {
            $downloadId = (new DownloadProduk($this->db))->redeem((int)current_user()['id_user'], $code);
        } catch (RuntimeException $e) {
            error_log($e->getMessage());
            flash('Kode redeem gagal diperiksa. Silakan coba lagi.','error');
            redirect('index.php?page=downloads');
        }
        if (!$downloadId) {
            flash('Kode redeem tidak valid, bukan milik akun ini, atau sudah digunakan.','error');
            redirect('index.php?page=downloads');
        }

        $_SESSION['download_ready'][$downloadId] = true;
        flash('Kode redeem valid. Link download sudah tersedia.');
        redirect('index.php?page=downloads');
    }

    public function download(int $downloadId): void {
        require_login();
        verify_csrf();
        $userId = (int)current_user()['id_user'];
        if (empty($_SESSION['download_ready'][$downloadId])) {
            http_response_code(403);
            exit('Masukkan kode redeem terlebih dahulu untuk membuka link download.');
        }

        $model = new DownloadProduk($this->db);
        try {
            $download = $model->fileForDownload($downloadId, $userId);
        } catch (RuntimeException $e) {
            error_log($e->getMessage());
            http_response_code(500);
            exit('Hak download tidak dapat diperiksa karena terjadi kesalahan database.');
        }
        if (!$download) {
            unset($_SESSION['download_ready'][$downloadId]);
            http_response_code(403);
            exit('Download hanya tersedia sekali untuk pembeli dengan pembayaran lunas.');
        }

        $relative = ltrim((string)$download['file_produk'], '/\\');
        $root=realpath(PRODUCT_STORAGE);
        $file=realpath(PRODUCT_STORAGE . DIRECTORY_SEPARATOR . $relative);
        if (!$root || !$file || !str_starts_with($file,$root . DIRECTORY_SEPARATOR) || !is_file($file) || !is_readable($file)) {
            http_response_code(404); exit('File produk tidak ditemukan. Hubungi admin.');
        }

        try {
            if (!$model->consume($downloadId, $userId)) {
                unset($_SESSION['download_ready'][$downloadId]);
                http_response_code(403);
                exit('Link download sudah digunakan atau tidak lagi tersedia.');
            }
        } catch (RuntimeException $e) {
            error_log($e->getMessage());
            http_response_code(500);
            exit('Download gagal disimpan karena terjadi kesalahan database.');
        }

        unset($_SESSION['download_ready'][$downloadId]);
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($file) . '"');
        header('Content-Length: ' . filesize($file));
        readfile($file);
        exit;
    }
}
