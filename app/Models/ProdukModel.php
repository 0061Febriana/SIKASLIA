<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * ProdukModel
 *
 * MOD-03 Master Data Produk, MOD-04 Katalog Kasir, MOD-06 Stok.
 * Menyimpan data barang dagangan beserta harga modal (HPP),
 * harga jual, dan stok fisik.
 */
class ProdukModel extends Model
{
    protected $table            = 'produk';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = false;
    protected $allowedFields    = [
        'kategori_id',
        'kode_produk',
        'nama_produk',
        'harga_modal',
        'harga_jual',
        'stok',
        'satuan',
        'foto',
        'variasi',
    ];

    /**
     * Daftar produk lengkap dengan nama kategori (untuk tabel master produk)
     */
    public function semuaProduk(?string $cari = null, ?int $kategoriId = null): array
    {
        $this->select('produk.*, kategori.nama_kategori');
        $this->join('kategori', 'kategori.id = produk.kategori_id');

        if ($cari !== null && $cari !== '') {
            $this->groupStart()
                ->like('produk.nama_produk', $cari, 'both', null, true)
                ->orLike('produk.kode_produk', $cari, 'both', null, true)
                ->groupEnd();
        }

        if ($kategoriId !== null) {
            $this->where('produk.kategori_id', $kategoriId);
        }

        $this->orderBy('produk.nama_produk', 'ASC');

        return $this->findAll();
    }

    /**
     * Produk yang masih memiliki stok (dipakai katalog kasir & restok)
     */
    public function produkAktif(?int $kategoriId = null): array
    {
        $this->select('produk.*, kategori.nama_kategori');
        $this->join('kategori', 'kategori.id = produk.kategori_id');
        $this->where('produk.stok >', 0);

        if ($kategoriId !== null) {
            $this->where('produk.kategori_id', $kategoriId);
        }

        $this->orderBy('kategori.nama_kategori', 'ASC');
        $this->orderBy('produk.nama_produk', 'ASC');

        return $this->findAll();
    }

    /**
     * Semua produk untuk katalog kasir — termasuk stok habis (stok = 0).
     * Produk stok habis ditampilkan abu-abu dan tidak bisa diklik di UI.
     * Urutan: produk stok > 0 muncul duluan, stok habis di belakang.
     */
    public function produkKatalog(?int $kategoriId = null): array
    {
        $this->select('produk.*, kategori.nama_kategori');
        $this->join('kategori', 'kategori.id = produk.kategori_id');
        $this->where('produk.stok >=', 0);

        if ($kategoriId !== null) {
            $this->where('produk.kategori_id', $kategoriId);
        }

        // Produk tersedia muncul duluan, stok habis di bawah
        $this->orderBy('CASE WHEN produk.stok > 0 THEN 0 ELSE 1 END', 'ASC', false);
        $this->orderBy('kategori.nama_kategori', 'ASC');
        $this->orderBy('produk.nama_produk', 'ASC');

        return $this->findAll();
    }

    /**
     * Data satu produk beserta nama kategori
     */
    public function produkDetail(int $id): ?array
    {
        return $this->select('produk.*, COALESCE(kategori.nama_kategori, \'-\') AS nama_kategori')
            ->join('kategori', 'kategori.id = produk.kategori_id', 'left')
            ->where('produk.id', $id)
            ->first();
    }

    /**
     * Produk dengan stok menipis (<= 5) atau habis - MOD-02 & MOD-06
     */
    public function stokMenipis(int $batas = 5): array
    {
        return $this->select('produk.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id = produk.kategori_id')
            ->where('produk.stok <=', $batas)
            ->orderBy('produk.stok', 'ASC')
            ->findAll();
    }

    /**
     * Kode produk berikutnya per kategori, contoh: GOR-007, MNM-004
     *
     * Mengambil prefix dari kode terakhir yang sudah ada dalam kategori
     * yang sama agar konsisten dengan data seed (GOR-, RCN-, MNM-, dst).
     * Jika belum ada kode dalam kategori, fallback pakai 3 huruf pertama
     * nama kategori.
     */
    public function kodeBerikutnya(int $kategoriId): string
    {
        $latest = $this->where('kategori_id', $kategoriId)
            ->orderBy('id', 'DESC')
            ->first();

        if ($latest !== null && ! empty($latest['kode_produk'])) {
            if (preg_match('/^([A-Z]+)-(\d+)$/', $latest['kode_produk'], $matches)) {
                $prefix = $matches[1];
                $number = (int) $matches[2] + 1;

                return $prefix . '-' . str_pad((string) $number, 3, '0', STR_PAD_LEFT);
            }
        }

        // Fallback: belum ada kode dalam kategori, pakai 3 huruf pertama nama kategori
        $namaKategori = $this->db->table('kategori')
            ->select('nama_kategori')
            ->where('id', $kategoriId)
            ->get()
            ->getRow('nama_kategori');

        $prefix = strtoupper(substr((string) $namaKategori, 0, 3));
        $prefix = preg_replace('/[^A-Z]/', '', $prefix);

        if ($prefix === '') {
            $prefix = 'PRD';
        }

        return $prefix . '-001';
    }

    /**
     * Mengurangi stok produk (dipanggil setelah transaksi kasir berhasil)
     */
    public function kurangiStok(int $produkId, int $jumlah): bool
    {
        $produk = $this->find($produkId);

        if ($produk === null || $produk['stok'] < $jumlah) {
            return false;
        }

        return $this->update($produkId, ['stok' => $produk['stok'] - $jumlah]);
    }

    /**
     * Menambah stok produk (dipakai form kulakan / restok)
     */
    public function tambahStok(int $produkId, int $jumlah): bool
    {
        $produk = $this->find($produkId);

        if ($produk === null) {
            return false;
        }

        return $this->update($produkId, ['stok' => $produk['stok'] + $jumlah]);
    }
}