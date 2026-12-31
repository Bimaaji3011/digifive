<?php
class PaymentGatewayController {
    public function __construct(private $db) {}
    public function adminVerify(): void {
        require_admin(); verify_csrf();
        $id=(int)($_POST['id_transaksi']??0);
        $status=$_POST['status']??'';
        if (!in_array($status,['Lunas','Ditolak'],true)) {
            flash('Status pembayaran tidak valid.','error'); redirect('index.php?page=admin-payments');
        }
        if ((new Pembayaran($this->db))->updateStatus($id,$status)) {
            flash('Status pembayaran diperbarui.');
        } else {
            flash('Gagal memperbarui pembayaran.','error');
        }
        redirect('index.php?page=admin-payments');
    }
}
