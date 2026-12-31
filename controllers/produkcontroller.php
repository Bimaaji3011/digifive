<?php
class ProdukController {
    public function __construct(private $db) {}
    public function catalog(): array {
        $kategori = isset($_GET['kategori']) ? max(0,(int)$_GET['kategori']) : null;
        $search = is_string($_GET['q'] ?? null) ? $_GET['q'] : '';
        return [(new Produk($this->db))->catalog($kategori ?: null, $search),(new Kategori($this->db))->allActive()];
    }
    public function detail(int $id): array {
        return [(new Produk($this->db))->find($id),(new ReviewProduk($this->db))->forProduct($id)];
    }
}
