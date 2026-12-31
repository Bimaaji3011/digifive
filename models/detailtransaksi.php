<?php
class DetailTransaksi {
    public function __construct(private $db) {}
    public function add(int $transaksi, int $produk, float $harga, int $jumlah): bool {
        return (bool)pg_query_params($this->db,
            'INSERT INTO public.detail_transaksi (id_transaksi,id_produk,harga_produk,jumlah,subtotal,status_aktif)
             VALUES ($1,$2,$3,$4,$5,true)',
            [$transaksi,$produk,$harga,$jumlah,$harga*$jumlah]);
    }
    public function forTransaction(int $id): array {
        $q = pg_query_params($this->db,
            'SELECT d.*, p.nama_produk FROM public.detail_transaksi d JOIN public.produk p ON p.id_produk=d.id_produk WHERE d.id_transaksi=$1',
            [$id]);
        return $q ? pg_fetch_all($q) ?: [] : [];
    }
}
