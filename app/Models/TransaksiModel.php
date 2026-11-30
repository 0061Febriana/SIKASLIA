<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * TransaksiModel
 *
 * MOD-04 Transaksi Kasir, MOD-05 Cetak Struk,
 * MOD-07 Laporan Keuangan & Laba Bersih.
 *
 * Menyimpan header setiap penjualan. Rincian item disimpan pada
 * tabel detail_transaksi (DetailTransaksiModel).
 */
class TransaksiModel extends Model
{
    protected $table         = 'transaksi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'no_faktur',
        'tanggal',
        'user_id',
        'total_item',
        'total_modal',
        'total_bayar',
        'laba_bersih',
        'metode_pembayaran',
        'tipe_pesanan',
        'jumlah_uang',
        'kembalian',
        'catatan',
    ];

    /**
     * Menyimpan transaksi beserta seluruh detail itemnya.
     * Perhitungan laba dilakukan di dalam fungsi ini agar data
     * yang tersimpan di database selalu konsisten.
     *
     * @param array<int, array{produk_id:int, jumlah:int}> $items
     * @param array{metode:string, jumlah_uang:float, catatan?:string} $pembayaran
     * @return array{berhasil:bool, pesan:string, transaksi?:array}
     */
    public function simpanTransaksi(int $userId, array $items, array $pembayaran): array
    {
        $db       = $this->db;
        $produk   = new ProdukModel();
        $riwayat  = new RiwayatStokModel();
        $metode   = $pembayaran['metode'] === 'qris' ? 'qris' : 'tunai';
        $uang     = (float) $pembayaran['jumlah_uang'];

        // Validasi total stok per produk sebelum transaksi disimpan
        $totalStokPerProduk = [];
        foreach ($items as $item) {
            $pid = (int) $item['produk_id'];
            $qty = (int) $item['jumlah'];
            $totalStokPerProduk[$pid] = ($totalStokPerProduk[$pid] ?? 0) + $qty;
        }

        foreach ($totalStokPerProduk as $pid => $totalQty) {
            $data = $produk->find($pid);

            if ($data === null) {
                return ['berhasil' => false, 'pesan' => 'Produk tidak ditemukan pada keranjang.'];
            }

            if ($data['stok'] < $totalQty) {
                return [
                    'berhasil' => false,
                    'pesan'    => 'Stok ' . $data['nama_produk'] . ' tidak cukup. Tersedia ' . $data['stok'] . ' ' . $data['satuan'] . '.',
                ];
            }
        }

        $rincian      = [];
        $totalItem    = 0;
        $totalBayar   = 0.0;
        $totalModal   = 0.0;

        foreach ($items as $item) {
            $data       = $produk->find($item['produk_id']);
            $jumlah     = (int) $item['jumlah'];
            $hargaJual  = (float) $data['harga_jual'];
            $hargaModal = (float) $data['harga_modal'];
            $subtotal   = $hargaJual * $jumlah;
            $variasi    = trim((string) ($item['variasi'] ?? ''));

            $namaProduk = $data['nama_produk'];
            if ($variasi !== '') {
                $namaProduk .= ' (' . $variasi . ')';
            }

            $rincian[] = [
                'produk_id'   => (int) $data['id'],
                'nama_produk' => $namaProduk,
                'harga_modal' => $hargaModal,
                'harga_jual'  => $hargaJual,
                'jumlah'      => $jumlah,
                'subtotal'    => $subtotal,
                'laba'        => ($hargaJual - $hargaModal) * $jumlah,
            ];

            $totalItem  += $jumlah;
            $totalBayar += $subtotal;
            $totalModal += $hargaModal * $jumlah;
        }

        // QRIS: pembayaran selalu pas, kembalian Rp 0
        if ($metode === 'qris') {
            $uang = $totalBayar;
        }

        if ($uang < $totalBayar) {
            return [
                'berhasil' => false,
                'pesan'    => 'Uang pembayaran tunai belum cukup untuk total belanja.',
            ];
        }

        $kembalian = $uang - $totalBayar;
        $laba      = $totalBayar - $totalModal;

        $db->transStrict();
        $db->transBegin();

        try {
            $this->insert([
                'no_faktur'        => 'TMP',
                'tanggal'          => date('Y-m-d H:i:s'),
                'user_id'          => $userId,
                'total_item'       => $totalItem,
                'total_modal'      => $totalModal,
                'total_bayar'      => $totalBayar,
                'laba_bersih'      => $laba,
                'metode_pembayaran' => $metode,
                'tipe_pesanan'     => $pembayaran['tipe_pesanan'] ?? 'makan_di_tempat',
                'jumlah_uang'      => $uang,
                'kembalian'        => $kembalian,
                'catatan'          => $pembayaran['catatan'] ?? null,
            ]);

            $transaksiId = $this->getInsertID();

            $this->update($transaksiId, ['no_faktur' => no_faktur_baru($transaksiId)]);

            $db->table('detail_transaksi')->insertBatch(array_map(
                static fn (array $r): array => $r + ['transaksi_id' => $transaksiId],
                $rincian
            ));

            // MOD-06: potong stok & catat riwayat
            foreach ($rincian as $r) {
                $produk->kurangiStok($r['produk_id'], $r['jumlah']);
                $riwayat->catat([
                    'produk_id'  => $r['produk_id'],
                    'user_id'    => $userId,
                    'jenis'      => 'keluar',
                    'jumlah'     => $r['jumlah'],
                    'keterangan' => 'Penjualan ' . no_faktur_baru($transaksiId),
                ]);
            }

            $db->transComplete();
        } catch (\Throwable $e) {
            $db->transRollback();

            return ['berhasil' => false, 'pesan' => 'Transaksi gagal disimpan: ' . $e->getMessage()];
        }

        return [
            'berhasil'    => true,
            'pesan'       => 'Transaksi berhasil disimpan.',
            'transaksi'   => $this->find($transaksiId),
        ];
    }

    /**
     * Detail transaksi beserta nama kasir dan rincian item
     */
    public function transaksiDetail(int $id): ?array
    {
        $trx = $this->select('transaksi.*, users.nama_lengkap, users.username')
            ->join('users', 'users.id = transaksi.user_id')
            ->where('transaksi.id', $id)
            ->first();

        if ($trx === null) {
            return null;
        }

        $trx['detail'] = $this->db->table('detail_transaksi')
            ->where('transaksi_id', $id)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        return $trx;
    }

    /**
     * Daftar transaksi pada rentang tanggal tertentu (MOD-07)
     */
    public function laporanTransaksi(string $dari, string $sampai): array
    {
        return $this->select('transaksi.*, users.nama_lengkap')
            ->join('users', 'users.id = transaksi.user_id')
            ->where('transaksi.tanggal >=', $dari . ' 00:00:00')
            ->where('transaksi.tanggal <=', $sampai . ' 23:59:59')
            ->orderBy('transaksi.tanggal', 'DESC')
            ->findAll();
    }

    /**
     * Rekapitulasi laba rugi serta pemisahan kanal pembayaran
     * Tunai dan QRIS pada rentang tanggal tertentu (MOD-07).
     */
    public function rekapLabaRugi(string $dari, string $sampai): array
    {
        $row = $this->db->table('transaksi')
            ->select('
                COUNT(*) AS jumlah_transaksi,
                COALESCE(SUM(total_item), 0) AS total_item,
                COALESCE(SUM(total_bayar), 0) AS total_omset,
                COALESCE(SUM(total_modal), 0) AS total_modal,
                COALESCE(SUM(laba_bersih), 0) AS laba_bersih,
                COALESCE(SUM(CASE WHEN metode_pembayaran = \'tunai\' THEN total_bayar ELSE 0 END), 0) AS total_tunai,
                COALESCE(SUM(CASE WHEN metode_pembayaran = \'qris\'  THEN total_bayar ELSE 0 END), 0) AS total_qris,
                COALESCE(SUM(CASE WHEN metode_pembayaran = \'tunai\' THEN 1 ELSE 0 END), 0) AS jumlah_tunai,
                COALESCE(SUM(CASE WHEN metode_pembayaran = \'qris\'  THEN 1 ELSE 0 END), 0) AS jumlah_qris,
                COALESCE(SUM(kembalian), 0) AS total_kembalian
            ')
            ->where('tanggal >=', $dari . ' 00:00:00')
            ->where('tanggal <=', $sampai . ' 23:59:59')
            ->get()
            ->getRowArray();

        if ($row === null) {
            $row = [];
        }

        $row += [
            'jumlah_transaksi' => 0, 'total_item' => 0, 'total_omset' => 0.0,
            'total_modal' => 0.0, 'laba_bersih' => 0.0, 'total_tunai' => 0.0,
            'total_qris' => 0.0, 'jumlah_tunai' => 0, 'jumlah_qris' => 0,
            'total_kembalian' => 0.0,
        ];

        $row['persen_tunai'] = $row['total_omset'] > 0
            ? ($row['total_tunai'] / $row['total_omset']) * 100
            : 0;
        $row['persen_qris'] = $row['total_omset'] > 0
            ? ($row['total_qris'] / $row['total_omset']) * 100
            : 0;

        return $row;
    }

    /**
     * Omset per hari untuk grafik batang 7 hari terakhir (MOD-02)
     */
    public function omsetHarian(string $dari, string $sampai): array
    {
        return $this->db->table('transaksi')
            ->select('DATE(tanggal) AS tanggal, COALESCE(SUM(total_bayar), 0) AS omset, COUNT(*) AS jumlah_transaksi')
            ->where('tanggal >=', $dari . ' 00:00:00')
            ->where('tanggal <=', $sampai . ' 23:59:59')
            ->groupBy('DATE(tanggal)')
            ->orderBy('tanggal', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Produk terlaris pada rentang tanggal tertentu (MOD-02 & MOD-07)
     */
    public function produkTerlaris(string $dari, string $sampai, int $limit = 5): array
    {
        return $this->db->table('detail_transaksi')
            ->select('detail_transaksi.nama_produk,
                      SUM(detail_transaksi.jumlah) AS total_terjual,
                      SUM(detail_transaksi.subtotal) AS total_pendapatan,
                      SUM(detail_transaksi.laba) AS total_laba')
            ->join('transaksi', 'transaksi.id = detail_transaksi.transaksi_id')
            ->where('transaksi.tanggal >=', $dari . ' 00:00:00')
            ->where('transaksi.tanggal <=', $sampai . ' 23:59:59')
            ->groupBy(['detail_transaksi.produk_id', 'detail_transaksi.nama_produk'])
            ->orderBy('total_terjual', 'DESC')
            ->get($limit)
            ->getResultArray();
    }
}