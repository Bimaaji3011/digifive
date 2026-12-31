<?php
class CheckoutController {
    public function __construct(private $db) {}
    public function addToCart(): void {
        require_login(); verify_csrf();
        $id=(int)($_POST['id_produk']??0);
        $p=(new Produk($this->db))->find($id);
        if (!$p) { flash('Produk tidak ditemukan.','error'); redirect(''); }
        try {
            (new Keranjang($this->db))->add((int)current_user()['id_user'], $id);
        } catch (RuntimeException $e) {
            error_log($e->getMessage());
            flash('Produk gagal ditambahkan ke keranjang. Silakan coba lagi.','error');
            redirect('index.php?page=product&id=' . $id);
        }
        flash('Produk ditambahkan ke keranjang.'); redirect('index.php?page=cart');
    }
    public function removeFromCart(): void {
        require_login(); verify_csrf();
        $id=(int)($_POST['id_produk']??0);
        if ($id<1) {
            flash('Produk tidak ditemukan di keranjang.','error');
            redirect('index.php?page=cart');
        }
        try {
            $removed=(new Keranjang($this->db))->remove((int)current_user()['id_user'], $id);
        } catch (RuntimeException $e) {
            error_log($e->getMessage());
            flash('Produk gagal dihapus dari keranjang. Silakan coba lagi.','error');
            redirect('index.php?page=cart');
        }
        if (!$removed) {
            flash('Produk tidak ditemukan di keranjang.','error');
            redirect('index.php?page=cart');
        }
        flash('Produk dihapus dari keranjang.');
        redirect('index.php?page=cart');
    }
    public function clearCart(): void {
        require_login(); verify_csrf();
        try {
            (new Keranjang($this->db))->clear((int)current_user()['id_user']);
        } catch (RuntimeException $e) {
            error_log($e->getMessage());
            flash('Keranjang gagal dikosongkan. Silakan coba lagi.','error');
            redirect('index.php?page=cart');
        }
        flash('Keranjang berhasil dikosongkan.');
        redirect('index.php?page=cart');
    }
    public function checkout(): void {
        require_login(); verify_csrf();
        try {
            $cartItems=(new Keranjang($this->db))->items((int)current_user()['id_user']);
        } catch (RuntimeException $e) {
            error_log($e->getMessage());
            flash('Keranjang gagal dibaca. Silakan coba lagi.','error');
            redirect('index.php?page=cart');
        }
        if (!$cartItems) { flash('Keranjang masih kosong.','error'); redirect('index.php?page=cart'); }
        $items=[]; $total=0;
        foreach ($cartItems as $it) {
            $qty=max(1,min(20,(int)$it['qty']));
            $items[]=['product'=>$it['p'],'qty'=>$qty];
            $total+=(float)$it['p']['harga']*$qty;
        }
        if (!pg_query($this->db,'BEGIN')) {
            error_log('Checkout gagal memulai transaksi database: ' . pg_last_error($this->db));
            flash('Checkout gagal karena terjadi kesalahan database. Silakan coba lagi.','error');
            redirect('index.php?page=cart');
        }
        try {
            $trx=(new Transaksi($this->db))->create((int)current_user()['id_user'],$total);
            if (!$trx) throw new RuntimeException('Gagal membuat transaksi.');
            $detail=new DetailTransaksi($this->db);
            foreach($items as $it) if (!$detail->add($trx,(int)$it['product']['id_produk'],(float)$it['product']['harga'],(int)$it['qty'])) throw new RuntimeException('Gagal menyimpan detail.');
            if (!(new Pembayaran($this->db))->create($trx,'Transfer Bank',$total)) throw new RuntimeException('Gagal membuat pembayaran.');
            (new Keranjang($this->db))->clear((int)current_user()['id_user']);
            if (!pg_query($this->db,'COMMIT')) throw new RuntimeException('Gagal menyelesaikan transaksi database: ' . pg_last_error($this->db));
            flash("Pesanan #{$trx} dibuat. Silakan lakukan transfer dan tunggu verifikasi admin.");
            redirect('index.php?page=history');
        } catch(Throwable $e) {
            pg_query($this->db,'ROLLBACK');
            error_log('Checkout gagal: ' . $e->getMessage());
            flash('Checkout gagal karena terjadi kesalahan database. Silakan coba lagi atau hubungi admin.','error');
            redirect('index.php?page=cart');
        }
    }
}
