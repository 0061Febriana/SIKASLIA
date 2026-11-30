<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * TransaksiDisimpanModel
 *
 * MOD-04 Ekstensi: Fitur Simpan Transaksi (Park/Hold Order)
 * Digunakan saat pembeli perlu menunda pembayaran (misal: dompet ketinggalan)
 * agar kasir dapat melanjutkan transaksi berikutnya tanpa kehilangan keranjang.
 */
class TransaksiDisimpanModel extends Model
{
    protected $table         = 'transaksi_disimpan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'kode_hold',
        'tanggal',
        'user_id',
        'nama_pelanggan',
        'tipe_pesanan',
        'total_item',
        'total_bayar',
        'catatan',
        'items_json',
        'created_at',
        'updated_at',
    ];

    /**
     * Mengambil semua transaksi yang sedang disimpan (antrean tertunda)
     *
     * @return list<array<string, mixed>>
     */
    public function semuaDisimpan(): array
    {
        $builder = $this->db->table($this->table . ' td')
            ->select('td.*, u.nama_lengkap as nama_kasir, u.username as username_kasir')
            ->join('users u', 'u.id = td.user_id', 'left')
            ->orderBy('td.id', 'DESC');

        $rows = $builder->get()->getResultArray();

        foreach ($rows as &$r) {
            $r['items'] = json_decode($r['items_json'] ?? '[]', true) ?: [];
        }

        return $rows;
    }

    /**
     * Mengambil detail satu transaksi yang disimpan berdasarkan ID
     */
    public function detailDisimpan(int $id): ?array
    {
        $builder = $this->db->table($this->table . ' td')
            ->select('td.*, u.nama_lengkap as nama_kasir, u.username as username_kasir')
            ->join('users u', 'u.id = td.user_id', 'left')
            ->where('td.id', $id);

        $row = $builder->get()->getRowArray();

        if ($row !== null) {
            $row['items'] = json_decode($row['items_json'] ?? '[]', true) ?: [];
        }

        return $row;
    }

    /**
     * Menyimpan transaksi ke tabel hold
     *
     * @param int $userId
     * @param array{nama_pelanggan?:string, tipe_pesanan?:string, catatan?:string, items:array} $data
     * @return array{berhasil:bool, pesan:string, id?:int, kode_hold?:string}
     */
    public function simpanHold(int $userId, array $data): array
    {
        $items = $data['items'] ?? [];
        if (empty($items)) {
            return ['berhasil' => false, 'pesan' => 'Item keranjang tidak boleh kosong.'];
        }

        $totalItem  = 0;
        $totalBayar = 0.0;

        foreach ($items as $item) {
            $qty   = (int) ($item['jumlah'] ?? 0);
            $harga = (float) ($item['harga'] ?? 0);
            $totalItem  += $qty;
            $totalBayar += ($qty * $harga);
        }

        $namaPelanggan = trim((string) ($data['nama_pelanggan'] ?? ''));
        if ($namaPelanggan === '') {
            $namaPelanggan = 'Pelanggan (' . date('H:i') . ')';
        }

        $this->db->transBegin();
        try {
            $insertData = [
                'kode_hold'      => 'HLD-TMP',
                'tanggal'        => date('Y-m-d H:i:s'),
                'user_id'        => $userId,
                'nama_pelanggan' => $namaPelanggan,
                'tipe_pesanan'   => in_array($data['tipe_pesanan'] ?? '', ['makan_di_tempat', 'bungkus'], true) ? $data['tipe_pesanan'] : 'makan_di_tempat',
                'total_item'     => $totalItem,
                'total_bayar'    => $totalBayar,
                'catatan'        => trim((string) ($data['catatan'] ?? '')) ?: null,
                'items_json'     => json_encode($items, JSON_UNESCAPED_UNICODE),
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ];

            $this->insert($insertData);
            $id = (int) $this->getInsertID();

            $kodeHold = 'HLD-' . date('Ymd') . '-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT);
            $this->update($id, ['kode_hold' => $kodeHold]);

            $this->db->transCommit();

            return [
                'berhasil'        => true,
                'pesan'           => 'Transaksi berhasil disimpan sementara.',
                'id'              => $id,
                'kode_hold'       => $kodeHold,
                'jumlah_disimpan' => $this->jumlahDisimpan(),
            ];
        } catch (\Throwable $e) {
            $this->db->transRollback();
            return [
                'berhasil' => false,
                'pesan'    => 'Gagal menyimpan transaksi: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Jumlah transaksi yang sedang disimpan saat ini
     */
    public function jumlahDisimpan(): int
    {
        return $this->countAllResults();
    }
}

