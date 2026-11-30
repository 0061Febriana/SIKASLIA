<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * RiwayatStokModel
 *
 * MOD-06 Manajemen Stok Barang.
 * Mencatat setiap perpindahan stok barang, baik masuk (kulakan)
 * maupun keluar (penjualan), beserta siapa yang melakukan.
 */
class RiwayatStokModel extends Model
{
    protected $table         = 'riwayat_stok';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['produk_id', 'user_id', 'jenis', 'jumlah', 'keterangan', 'tanggal'];

    /**
     * Mencatat satu aktivitas stok
     */
    public function catat(array $data): int
    {
        $data['tanggal'] ??= date('Y-m-d H:i:s');

        $this->insert($data);

        return $this->getInsertID();
    }

    /**
     * Riwayat stok lengkap dengan nama produk dan petugas
     */
    public function semuaRiwayat(?string $dari = null, ?string $sampai = null, int $limit = 100): array
    {
        $this->select('riwayat_stok.*, produk.nama_produk, produk.kode_produk, produk.satuan, users.nama_lengkap')
            ->join('produk', 'produk.id = riwayat_stok.produk_id')
            ->join('users', 'users.id = riwayat_stok.user_id');

        if ($dari !== null && $dari !== '') {
            $this->where('riwayat_stok.tanggal >=', $dari . ' 00:00:00');
        }

        if ($sampai !== null && $sampai !== '') {
            $this->where('riwayat_stok.tanggal <=', $sampai . ' 23:59:59');
        }

        $this->orderBy('riwayat_stok.tanggal', 'DESC');

        return $this->findAll($limit);
    }
}