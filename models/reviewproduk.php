<?php
class ReviewProduk {
    public function __construct(private $db) {}
    public function forProduct(int $productId): array {
        $q = pg_query_params($this->db,
            'SELECT r.*, u.nama_user
             FROM public.review_produk r
             JOIN public.transaksi t ON t.id_transaksi=r.id_transaksi
             JOIN public."user" u ON u.id_user=t.id_user
             WHERE r.id_produk=$1 AND r.status_aktif=true
             ORDER BY r.tgl_create DESC', [$productId]);
        return $q ? pg_fetch_all($q) ?: [] : [];
    }
    public function purchased(int $userId, int $productId): bool {
        $q = pg_query_params($this->db,
            "SELECT 1 FROM public.transaksi t JOIN public.detail_transaksi d ON d.id_transaksi=t.id_transaksi
             WHERE t.id_user=$1 AND d.id_produk=$2 AND t.status_transaksi='Lunas' LIMIT 1", [$userId,$productId]);
        return $q && pg_num_rows($q)>0;
    }
    public function create(int $userId, int $productId, int $rating, string $komentar): bool {
        $transaction = pg_query_params($this->db,
            "SELECT t.id_transaksi
             FROM public.transaksi t
             JOIN public.detail_transaksi d ON d.id_transaksi=t.id_transaksi
             WHERE t.id_user=$1 AND d.id_produk=$2 AND t.status_transaksi='Lunas'
             ORDER BY t.id_transaksi DESC LIMIT 1",
            [$userId,$productId]);
        if (!$transaction) {
            return false;
        }

        $row = pg_fetch_assoc($transaction);
        if (!$row || !isset($row['id_transaksi'])) {
            return false;
        }

        $transactionId = (int)$row['id_transaksi'];

        return (bool)pg_query_params($this->db,
            'INSERT INTO public.review_produk (id_transaksi,id_produk,rating,komentar,status_aktif)
             VALUES ($1,$2,$3,$4,true)',
            [$transactionId,$productId,(string)$rating,$komentar]);
    }
}
