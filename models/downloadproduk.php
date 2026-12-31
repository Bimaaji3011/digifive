<?php
class DownloadProduk {
    public function __construct(private $db) {}

    public function issueCodesForUser(int $userId): void {
        if (!pg_query($this->db, 'BEGIN')) {
            throw new RuntimeException('Gagal memulai pembuatan kode redeem: ' . pg_last_error($this->db));
        }

        try {
            $lock = pg_query_params($this->db, 'SELECT pg_advisory_xact_lock(146408, $1)', [$userId]);
            if (!$lock) {
                throw new RuntimeException('Gagal mengunci pembuatan kode redeem: ' . pg_last_error($this->db));
            }

            $products = pg_query_params($this->db,
                "SELECT DISTINCT d.id_produk
                 FROM public.transaksi t
                 JOIN public.detail_transaksi d ON d.id_transaksi=t.id_transaksi
                 JOIN public.pembayaran p ON p.id_transaksi=t.id_transaksi
                 WHERE t.id_user=$1
                   AND t.status_transaksi='Lunas'
                   AND p.status_pembayaran='Lunas'",
                [$userId]);
            if (!$products) {
                throw new RuntimeException('Gagal mengambil produk lunas: ' . pg_last_error($this->db));
            }

            while ($product = pg_fetch_assoc($products)) {
                $productId = (int)$product['id_produk'];
                $existing = pg_query_params($this->db,
                    'SELECT id_download, code_redeem
                     FROM public.download_produk
                     WHERE id_transaksi=$1 AND id_produk=$2
                     ORDER BY id_download
                     LIMIT 1',
                    [$userId, $productId]);
                if (!$existing) {
                    throw new RuntimeException('Gagal memeriksa kode redeem: ' . pg_last_error($this->db));
                }

                $row = pg_fetch_assoc($existing);
                if (!$row) {
                    // Existing schema links download_produk.id_transaksi to user.id_user.
                    $inserted = pg_query_params($this->db,
                        'INSERT INTO public.download_produk
                            (id_produk,id_transaksi,status_download,status_aktif,tgl_download,code_redeem)
                         VALUES ($1,$2,0,true,NULL,$3)',
                        [$productId, $userId, strtoupper(bin2hex(random_bytes(16)))]);
                    if (!$inserted) {
                        throw new RuntimeException('Gagal membuat kode redeem: ' . pg_last_error($this->db));
                    }
                    continue;
                }

                $updated = pg_query_params($this->db,
                    "UPDATE public.download_produk
                     SET code_redeem=CASE
                            WHEN code_redeem IS NULL OR btrim(code_redeem)='' THEN $1
                            ELSE code_redeem
                         END,
                         status_download=COALESCE(status_download,0)
                     WHERE id_download=$2",
                    [strtoupper(bin2hex(random_bytes(16))), (int)$row['id_download']]);
                if (!$updated) {
                    throw new RuntimeException('Gagal memperbarui kode redeem: ' . pg_last_error($this->db));
                }
            }

            if (!pg_query($this->db, 'COMMIT')) {
                throw new RuntimeException('Gagal menyimpan kode redeem: ' . pg_last_error($this->db));
            }
        } catch (Throwable $e) {
            pg_query($this->db, 'ROLLBACK');
            throw $e;
        }
    }

    public function forUser(int $userId): array {
        $q = pg_query_params($this->db,
            "SELECT DISTINCT ON (dp.id_produk)
                    dp.id_download, dp.id_produk, dp.code_redeem, dp.status_download,
                    p.nama_produk
             FROM public.download_produk dp
             JOIN public.produk p ON p.id_produk=dp.id_produk
             WHERE dp.id_transaksi=$1
               AND EXISTS (
                    SELECT 1
                    FROM public.transaksi t
                    JOIN public.detail_transaksi d ON d.id_transaksi=t.id_transaksi
                    JOIN public.pembayaran pay ON pay.id_transaksi=t.id_transaksi
                    WHERE t.id_user=dp.id_transaksi
                      AND d.id_produk=dp.id_produk
                      AND t.status_transaksi='Lunas'
                      AND pay.status_pembayaran='Lunas'
               )
             ORDER BY dp.id_produk, dp.id_download",
            [$userId]);
        if (!$q) {
            throw new RuntimeException('Gagal mengambil produk unduhan: ' . pg_last_error($this->db));
        }
        return pg_fetch_all($q) ?: [];
    }

    public function redeem(int $userId, string $code): ?int {
        $q = pg_query_params($this->db,
            "SELECT dp.id_download
             FROM public.download_produk dp
            WHERE dp.id_transaksi=$1
               AND dp.code_redeem=$2
               AND COALESCE(dp.status_download,0)=0
               AND EXISTS (
                    SELECT 1
                    FROM public.transaksi t
                    JOIN public.detail_transaksi d ON d.id_transaksi=t.id_transaksi
                    JOIN public.pembayaran p ON p.id_transaksi=t.id_transaksi
                    WHERE t.id_user=dp.id_transaksi
                      AND d.id_produk=dp.id_produk
                      AND t.status_transaksi='Lunas'
                      AND p.status_pembayaran='Lunas'
               )
             LIMIT 1",
            [$userId, $code]);
        if (!$q) {
            throw new RuntimeException('Gagal memvalidasi kode redeem: ' . pg_last_error($this->db));
        }
        $row = pg_fetch_assoc($q);
        return $row ? (int)$row['id_download'] : null;
    }

    public function fileForDownload(int $downloadId, int $userId): ?array {
        $q = pg_query_params($this->db,
            "SELECT p.id_produk, p.file_produk, p.nama_produk
             FROM public.download_produk dp
             JOIN public.produk p ON p.id_produk=dp.id_produk
             WHERE dp.id_download=$1
               AND dp.id_transaksi=$2
               AND COALESCE(dp.status_download,0)=0
               AND COALESCE(dp.status_aktif,true)=true
               AND EXISTS (
                    SELECT 1
                    FROM public.transaksi t
                    JOIN public.detail_transaksi d ON d.id_transaksi=t.id_transaksi
                    JOIN public.pembayaran pay ON pay.id_transaksi=t.id_transaksi
                    WHERE t.id_user=dp.id_transaksi
                      AND d.id_produk=dp.id_produk
                      AND t.status_transaksi='Lunas'
                      AND pay.status_pembayaran='Lunas'
               )",
            [$downloadId, $userId]);
        if (!$q) {
            throw new RuntimeException('Gagal memeriksa hak unduh: ' . pg_last_error($this->db));
        }
        return pg_fetch_assoc($q) ?: null;
    }

    public function consume(int $downloadId, int $userId): bool {
        $q = pg_query_params($this->db,
            "UPDATE public.download_produk dp
             SET status_download=1,
                 tgl_download=NOW(),
                 tgl_update=NOW()
             WHERE dp.id_download=$1
               AND dp.id_transaksi=$2
               AND COALESCE(dp.status_download,0)=0
               AND COALESCE(dp.status_aktif,true)=true
               AND EXISTS (
                    SELECT 1
                    FROM public.transaksi t
                    JOIN public.detail_transaksi d ON d.id_transaksi=t.id_transaksi
                    JOIN public.pembayaran p ON p.id_transaksi=t.id_transaksi
                    WHERE t.id_user=dp.id_transaksi
                      AND d.id_produk=dp.id_produk
                      AND t.status_transaksi='Lunas'
                      AND p.status_pembayaran='Lunas'
               )",
            [$downloadId, $userId]);
        if (!$q) {
            throw new RuntimeException('Gagal menandai unduhan: ' . pg_last_error($this->db));
        }
        return pg_affected_rows($q) === 1;
    }
}
