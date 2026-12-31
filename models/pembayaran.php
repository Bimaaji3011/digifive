<?php
class Pembayaran {
    public function __construct(private $db) {}
    public function create(int $transaksi, string $metode, float $jumlah): bool {
        return (bool)pg_query_params($this->db,
            "INSERT INTO public.pembayaran (id_transaksi,metode_pembayaran,jumlah_pembayaran,status_pembayaran,status_aktif)
             VALUES ($1,$2,$3,'Menunggu Verifikasi',true)",
            [$transaksi,$metode,$jumlah]);
    }
    public function updateStatus(int $id, string $status): bool {
        if (!pg_query($this->db, 'BEGIN')) {
            error_log('Gagal memulai pembaruan pembayaran: ' . pg_last_error($this->db));
            return false;
        }

        $q = pg_query_params($this->db,
            'UPDATE public.pembayaran
             SET status_pembayaran=$1::varchar,
                 tgl_pembayaran=CASE WHEN $1::varchar=\'Lunas\' THEN NOW() ELSE tgl_pembayaran END,
                 tgl_update=NOW()
             WHERE id_transaksi=$2',
            [$status,$id]);
        if (!$q || pg_affected_rows($q) < 1) {
            error_log('Gagal memperbarui status pembayaran: ' . pg_last_error($this->db));
            pg_query($this->db, 'ROLLBACK');
            return false;
        }

        $transStatus = $status === 'Lunas' ? 'Lunas' : ($status === 'Ditolak' ? 'Dibatalkan' : 'Menunggu Pembayaran');
        $transaction = pg_query_params($this->db,
            'UPDATE public.transaksi SET status_transaksi=$1,tgl_update=NOW() WHERE id_transaksi=$2',
            [$transStatus,$id]);
        if (!$transaction || pg_affected_rows($transaction) < 1) {
            error_log('Gagal memperbarui status transaksi: ' . pg_last_error($this->db));
            pg_query($this->db, 'ROLLBACK');
            return false;
        }

        if (!pg_query($this->db, 'COMMIT')) {
            error_log('Gagal menyimpan pembaruan pembayaran: ' . pg_last_error($this->db));
            pg_query($this->db, 'ROLLBACK');
            return false;
        }
        return true;
    }
    public function allPending(): array {
        $q = pg_query($this->db,
            "SELECT p.*, t.id_user, t.total_harga, u.nama_user, u.email FROM public.pembayaran p
             JOIN public.transaksi t ON t.id_transaksi=p.id_transaksi
             JOIN public.\"user\" u ON u.id_user=t.id_user
             WHERE p.status_pembayaran='Menunggu Verifikasi' ORDER BY p.id_pembayaran DESC");
        return $q ? pg_fetch_all($q) ?: [] : [];
    }
}
