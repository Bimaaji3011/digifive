<?php
class Produk {
    public function __construct(private $db) {}
    public function catalog(?int $kategori = null, string $search = ''): array {
        $sql = 'SELECT p.*, k.nama_kategori FROM public.produk p JOIN public.kategori k ON k.id_kategori=p.id_kategori WHERE p.status_aktif=true AND k.status_aktif=true';
        $params = [];
        if ($kategori) {
            $params[] = $kategori;
            $sql .= ' AND p.id_kategori=$' . count($params);
        }
        $search = mb_substr(trim($search), 0, 100);
        if ($search !== '') {
            $params[] = '%' . $search . '%';
            $sql .= ' AND (p.nama_produk ILIKE $' . count($params) . ' OR p.deskripsi_produk ILIKE $' . count($params) . ')';
        }
        $sql .= ' ORDER BY p.tgl_create DESC NULLS LAST';
        $q = $params ? pg_query_params($this->db,$sql,$params) : pg_query($this->db,$sql);
        return $q ? pg_fetch_all($q) ?: [] : [];
    }
    public function find(int $id): ?array {
        $q = pg_query_params($this->db,
            'SELECT p.*, k.nama_kategori, COALESCE(s.jumlah_stok, 0) AS jumlah_stok
             FROM public.produk p
             JOIN public.kategori k ON k.id_kategori=p.id_kategori
             LEFT JOIN public.stok s ON s.id_produk=p.id_produk
             WHERE p.id_produk=$1 AND p.status_aktif=true',
            [$id]);
        return $q ? (pg_fetch_assoc($q) ?: null) : null;
    }
    public function allForAdmin(): array {
        $q = pg_query($this->db, 'SELECT p.*, k.nama_kategori FROM public.produk p LEFT JOIN public.kategori k ON k.id_kategori=p.id_kategori ORDER BY p.id_produk DESC');
        return $q ? pg_fetch_all($q) ?: [] : [];
    }
    public function create(string $nama, string $deskripsi, float $harga, int $kategori, string $file, string $status='Aktif'): bool {
        return (bool)pg_query_params($this->db,
            'WITH new_product AS (
                INSERT INTO public.produk (nama_produk, deskripsi_produk, harga, id_kategori, file_produk, tgl_upload, status_produk, status_aktif)
                VALUES ($1,$2,$3,$4,$5,NOW(),$6,true)
                RETURNING id_produk
             )
             INSERT INTO public.stok (id_produk)
             SELECT id_produk FROM new_product',
            [$nama,$deskripsi,$harga,$kategori,$file,$status]);
    }
    public function update(int $id, string $nama, string $deskripsi, float $harga, int $kategori, string $status, bool $active): bool {
        return (bool)pg_query_params($this->db,
            'UPDATE public.produk SET nama_produk=$1, deskripsi_produk=$2, harga=$3, id_kategori=$4, status_produk=$5, status_aktif=$6, tgl_update=NOW() WHERE id_produk=$7',
            [$nama,$deskripsi,$harga,$kategori,$status,$active ? 'true' : 'false',$id]);
    }
    public function delete(int $id): bool {
        return (bool)pg_query_params($this->db, 'UPDATE public.produk SET status_aktif=false, tgl_update=NOW() WHERE id_produk=$1', [$id]);
    }
}
