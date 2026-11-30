<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * PengaturanModel
 *
 * Menyimpan konfigurasi usaha (nama warung, alamat, nama kasir) dan
 * konfigurasi pembayaran QRIS yang dipakai oleh MOD-04 Transaksi Kasir
 * serta MOD-05 Cetak Struk.
 *
 * Disimpan dalam bentuk key-value agar mudah dikembangkan tanpa
 * mengubah struktur tabel.
 */
class PengaturanModel extends Model
{
    protected $table         = 'pengaturan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['nama_setting', 'nilai'];

    /**
     * Nilai bawaan apabila setting belum pernah diisi
     *
     * @var array<string, string>
     */
    private array $default = [
        'nama_usaha'        => 'Warung Makanan Ringan',
        'nama_pemilik'      => 'Pemilik Warung',
        'alamat_usaha'      => '-',
        'telepon_usaha'     => '-',
        'qris_nmid'         => '-',
        'qris_nama_merchant' => '-',
        'qris_gambar'       => '',
    ];

    /**
     * Mengambil seluruh pengaturan dalam bentuk array asosiatif
     *
     * @return array<string, string>
     */
    public function semuaPengaturan(): array
    {
        $pengaturan = $this->findAll();
        $hasil      = $this->default;

        foreach ($pengaturan as $baris) {
            $hasil[$baris['nama_setting']] = $baris['nilai'];
        }

        return $hasil;
    }

    /**
     * Menyimpan satu nilai pengaturan (insert atau update)
     */
    public function simpan(string $nama, ?string $nilai): void
    {
        $nilai = $nilai ?? '';

        $ada = $this->where('nama_setting', $nama)->first();

        if ($ada === null) {
            $this->insert(['nama_setting' => $nama, 'nilai' => $nilai]);

            return;
        }

        $this->update($ada['id'], ['nilai' => $nilai]);
    }
}