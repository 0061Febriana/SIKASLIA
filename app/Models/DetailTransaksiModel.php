<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * DetailTransaksiModel
 *
 * MOD-05 Cetak Struk & MOD-07 Laporan Keuangan.
 * Menyimpan rincian item yang dibeli pada setiap transaksi
 * (nilai harga dan laba disimpan sebagai salinan agar laporan
 * tetap benar walaupun harga produk berubah di kemudian hari).
 */
class DetailTransaksiModel extends Model
{
    protected $table         = 'detail_transaksi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'transaksi_id',
        'produk_id',
        'nama_produk',
        'harga_modal',
        'harga_jual',
        'jumlah',
        'subtotal',
        'laba',
    ];

    /**
     * Rincian item dari sebuah transaksi
     */
    public function detailTransaksi(int $transaksiId): array
    {
        return $this->where('transaksi_id', $transaksiId)
            ->orderBy('id', 'ASC')
            ->findAll();
    }

    /**
     * Menghapus rincian item (dipakai bila transaksi dibatalkan)
     */
    public function hapusDetail(int $transaksiId): bool
    {
        return $this->where('transaksi_id', $transaksiId)->delete();
    }
}