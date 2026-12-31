<?php
class ReviewController {
    public function __construct(private $db) {}
    public function create(): void {
        require_login(); verify_csrf();
        $pid=(int)($_POST['id_produk']??0); $rating=(int)($_POST['rating']??0);
        $komentar=trim($_POST['komentar']??'');
        $model=new ReviewProduk($this->db);
        if ($rating<1 || $rating>5 || $komentar==='' || !$model->purchased((int)current_user()['id_user'],$pid)) {
            flash('Ulasan hanya dapat dikirim pembeli yang sudah lunas. Rating 1-5 dan komentar wajib diisi.','error');
            redirect('index.php?page=product&id='.$pid);
        }
        if ($model->create((int)current_user()['id_user'],$pid,$rating,$komentar)) flash('Ulasan berhasil dikirim.');
        else flash('Gagal menyimpan ulasan.','error');
        redirect('index.php?page=product&id='.$pid);
    }
}
