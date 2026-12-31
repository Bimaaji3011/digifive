<?php
class Kategori {
    public function __construct(private $db) {}
    public function allActive(): array {
        $q = pg_query($this->db, 'SELECT id_kategori, nama_kategori, deskripsi_kategori FROM public.kategori WHERE status_aktif=true ORDER BY nama_kategori');
        return $q ? pg_fetch_all($q) ?: [] : [];
    }
    public function all(): array {
        $q = pg_query($this->db, 'SELECT * FROM public.kategori ORDER BY id_kategori DESC');
        return $q ? pg_fetch_all($q) ?: [] : [];
    }
    public function create(string $nama, string $deskripsi): bool {
        return (bool)pg_query_params($this->db,
            'INSERT INTO public.kategori (nama_kategori, deskripsi_kategori, status_aktif) VALUES ($1,$2,true)',
            [$nama,$deskripsi]);
    }
    public function update(int $id, string $nama, string $deskripsi): bool {
        return (bool)pg_query_params($this->db,
            'UPDATE public.kategori SET nama_kategori=$1, deskripsi_kategori=$2, tgl_update=NOW() WHERE id_kategori=$3',
            [$nama,$deskripsi,$id]);
    }
    public function setActive(int $id, bool $active): bool {
        return (bool)pg_query_params($this->db,
            'UPDATE public.kategori SET status_aktif=$1, tgl_update=NOW() WHERE id_kategori=$2',
            [$active ? 'true' : 'false', $id]);
    }
    public function delete(int $id): bool {
        return (bool)pg_query_params($this->db, 'UPDATE public.kategori SET status_aktif=false, tgl_update=NOW() WHERE id_kategori=$1', [$id]);
    }
}
