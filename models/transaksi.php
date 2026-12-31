<?php
class Transaksi {
    public function __construct(private $db) {}
    public function create(int $userId, float $total): ?int {
        $q = pg_query_params($this->db,
            "INSERT INTO public.transaksi (id_user,tgl_transaksi,total_harga,status_transaksi,status_aktif)
             VALUES ($1,NOW(),$2,'Menunggu Pembayaran',true) RETURNING id_transaksi",
            [$userId,$total]);
        $r = $q ? pg_fetch_assoc($q) : false;
        return $r ? (int)$r['id_transaksi'] : null;
    }
    public function byUser(int $userId): array {
        $q = pg_query_params($this->db,
            'SELECT t.*, p.status_pembayaran, p.metode_pembayaran FROM public.transaksi t
             LEFT JOIN public.pembayaran p ON p.id_transaksi=t.id_transaksi
             WHERE t.id_user=$1 ORDER BY t.id_transaksi DESC', [$userId]);
        return $q ? pg_fetch_all($q) ?: [] : [];
    }
    public function all(): array {
        $q = pg_query($this->db,
            'SELECT t.*, u.nama_user, u.email, p.status_pembayaran FROM public.transaksi t
             JOIN public."user" u ON u.id_user=t.id_user
             LEFT JOIN public.pembayaran p ON p.id_transaksi=t.id_transaksi
             ORDER BY t.id_transaksi DESC');
        return $q ? pg_fetch_all($q) ?: [] : [];
    }

    public function reports(string $startDate, string $endDate): ?array {
        $daily = pg_query_params($this->db,
            "SELECT t.tgl_transaksi::date AS tanggal,
                    COUNT(t.id_transaksi) AS jumlah_transaksi,
                    COUNT(t.id_transaksi) FILTER (WHERE p.status_pembayaran='Lunas') AS jumlah_lunas,
                    COALESCE(SUM(d.jumlah_produk) FILTER (WHERE p.status_pembayaran='Lunas'), 0) AS jumlah_produk_terjual,
                    COALESCE(SUM(t.total_harga) FILTER (WHERE p.status_pembayaran='Lunas'), 0) AS pendapatan
             FROM public.transaksi t
             LEFT JOIN (
                 SELECT DISTINCT ON (id_transaksi) id_transaksi, status_pembayaran
                 FROM public.pembayaran
                 ORDER BY id_transaksi, id_pembayaran DESC
             ) p ON p.id_transaksi=t.id_transaksi
             LEFT JOIN (
                 SELECT id_transaksi, SUM(jumlah) AS jumlah_produk
                 FROM public.detail_transaksi
                 GROUP BY id_transaksi
             ) d ON d.id_transaksi=t.id_transaksi
             WHERE t.tgl_transaksi::date BETWEEN $1::date AND $2::date
             GROUP BY t.tgl_transaksi::date
             ORDER BY tanggal DESC",
            [$startDate, $endDate]);
        if (!$daily) {
            error_log('Gagal mengambil laporan harian: ' . pg_last_error($this->db));
            return null;
        }

        $statuses = pg_query_params($this->db,
            "SELECT t.status_transaksi, COUNT(DISTINCT t.id_transaksi) AS jumlah
             FROM public.transaksi t
             WHERE t.tgl_transaksi::date BETWEEN $1::date AND $2::date
             GROUP BY t.status_transaksi
             ORDER BY t.status_transaksi",
            [$startDate, $endDate]);
        if (!$statuses) {
            error_log('Gagal mengambil ringkasan status transaksi: ' . pg_last_error($this->db));
            return null;
        }

        return [
            'daily' => pg_fetch_all($daily) ?: [],
            'statuses' => pg_fetch_all($statuses) ?: [],
        ];
    }

    public function findForUser(int $id, int $userId): ?array {
        $q = pg_query_params($this->db,'SELECT * FROM public.transaksi WHERE id_transaksi=$1 AND id_user=$2',[$id,$userId]);
        return $q ? (pg_fetch_assoc($q) ?: null) : null;
    }
}
