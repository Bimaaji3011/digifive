<?php
class Keranjang {
    public function __construct(private $db) {}

    public function add(int $userId, int $productId): void {
        $q = pg_query_params($this->db,
            'INSERT INTO public.keranjang (id_user, id_produk, jumlah)
             VALUES ($1, $2, 1)
             ON CONFLICT (id_user, id_produk)
             DO UPDATE SET jumlah = keranjang.jumlah + 1, tgl_update = NOW()',
            [$userId, $productId]);
        if (!$q) {
            throw new RuntimeException('Gagal menambahkan produk ke keranjang: ' . pg_last_error($this->db));
        }
    }

    public function items(int $userId): array {
        $q = pg_query_params($this->db,
            'SELECT p.*, k.jumlah AS jumlah_keranjang
             FROM public.keranjang k
             JOIN public.produk p ON p.id_produk = k.id_produk
             WHERE k.id_user = $1
             ORDER BY k.id_keranjang',
            [$userId]);
        if (!$q) {
            throw new RuntimeException('Gagal mengambil isi keranjang: ' . pg_last_error($this->db));
        }

        $items = [];
        while ($row = pg_fetch_assoc($q)) {
            $qty = (int)$row['jumlah_keranjang'];
            unset($row['jumlah_keranjang']);
            $items[] = ['p' => $row, 'qty' => $qty];
        }
        return $items;
    }

    public function count(int $userId): int {
        $q = pg_query_params($this->db,
            'SELECT COALESCE(SUM(jumlah), 0) AS jumlah
             FROM public.keranjang WHERE id_user = $1',
            [$userId]);
        if (!$q) {
            throw new RuntimeException('Gagal menghitung isi keranjang: ' . pg_last_error($this->db));
        }
        $row = pg_fetch_assoc($q);
        return (int)$row['jumlah'];
    }

    public function remove(int $userId, int $productId): bool {
        $q = pg_query_params($this->db,
            'DELETE FROM public.keranjang WHERE id_user = $1 AND id_produk = $2',
            [$userId, $productId]);
        if (!$q) {
            throw new RuntimeException('Gagal menghapus produk dari keranjang: ' . pg_last_error($this->db));
        }
        return pg_affected_rows($q) > 0;
    }

    public function clear(int $userId): void {
        $q = pg_query_params($this->db,
            'DELETE FROM public.keranjang WHERE id_user = $1',
            [$userId]);
        if (!$q) {
            throw new RuntimeException('Gagal mengosongkan keranjang: ' . pg_last_error($this->db));
        }
    }
}
