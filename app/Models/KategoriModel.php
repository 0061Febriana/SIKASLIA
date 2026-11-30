<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * KategoriModel
 *
 * MOD-03 Master Data Produk & Kategori.
 * Pengelompokan barang dagangan, contoh: Aneka Gorengan,
 * Jajanan Renceng, Minuman.
 */
class KategoriModel extends Model
{
    protected $table            = 'kategori';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = false;
    protected $allowedFields    = ['nama_kategori', 'keterangan'];

    public function semuaKategori(): array
    {
        return $this->orderBy('nama_kategori', 'ASC')->findAll();
    }

    /**
     * Daftar kategori beserta jumlah produk di dalamnya
     */
    public function denganJumlahProduk(): array
    {
        $db = $this->db;

        return $db->table('kategori')
            ->select('kategori.*, COUNT(produk.id) AS jumlah_produk')
            ->join('produk', 'produk.kategori_id = kategori.id', 'left')
            ->groupBy('kategori.id')
            ->orderBy('kategori.nama_kategori', 'ASC')
            ->get()
            ->getResultArray();
    }
}