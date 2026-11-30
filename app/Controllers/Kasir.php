<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\PengaturanModel;
use App\Models\ProdukModel;
use App\Models\TransaksiModel;
use App\Models\TransaksiDisimpanModel;

/**
 * Kasir
 *
 * MOD-04 Transaksi Kasir (Point of Sale) - katalog, keranjang,
 * pembayaran Tunai & QRIS, pengurangan stok otomatis.
 *
 * MOD-05 Cetak Struk - tampilan struk siap cetak.
 */
class Kasir extends BaseController
{
    public function index()
    {
        // Pastikan browser tidak meng-cache halaman kasir agar perubahan HTML
        // (termasuk atribut step pada input) langsung terlihat tanpa hard-reload.
        $this->response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate');
        $this->response->setHeader('Pragma', 'no-cache');
        $this->response->setHeader('Expires', '0');

        $kategori = (new KategoriModel())->semuaKategori();

        return view('kasir/index', [
            'title'           => 'Kasir',
            'kategori'        => $kategori,
            'produk'          => (new ProdukModel())->produkKatalog(),
            'pengaturan'      => (new PengaturanModel())->semuaPengaturan(),
            'hold_items'      => session()->getFlashdata('hold_items') ?? null,
            'hold_tipe'       => session()->getFlashdata('hold_tipe') ?? 'makan_di_tempat',
            'hold_catatan'    => session()->getFlashdata('hold_catatan') ?? '',
            'jumlah_disimpan' => (new TransaksiDisimpanModel())->jumlahDisimpan(),
        ]);
    }

    /**
     * Endpoint AJAX untuk mencari produk pada katalog kasir
     */
    public function ajaxProduk()
    {
        $cari      = trim((string) $this->request->getGet('cari'));
        $kategori  = (int) ($this->request->getGet('kategori') ?: 0);

        $produk = (new ProdukModel())->produkAktif($kategori > 0 ? $kategori : null);

        if ($cari !== '') {
            $produk = array_values(array_filter($produk, static function (array $p) use ($cari): bool {
                return str_contains(mb_strtolower($p['nama_produk']), mb_strtolower($cari))
                    || str_contains(mb_strtolower($p['kode_produk']), mb_strtolower($cari));
            }));
        }

        // Kirim data seperlunya saja (tidak mengirim harga modal ke browser)
        $data = array_map(static fn (array $p): array => [
            'id'         => (int) $p['id'],
            'nama'       => $p['nama_produk'],
            'kategori'   => $p['nama_kategori'],
            'harga'      => (float) $p['harga_jual'],
            'stok'       => (int) $p['stok'],
            'satuan'     => $p['satuan'],
            'foto'       => $p['foto'],
            'variasi'    => $p['variasi'] ?? '',
        ], $produk);

        return $this->response->setJSON($data);
    }

    /**
     * Menyimpan transaksi kasir
     */
    public function proses()
    {
        $metode = (string) $this->request->getPost('metode_pembayaran');
        $uang   = (float) $this->request->getPost('jumlah_uang');

        $daftarItem = [];

        // 1. Coba baca dari cart_items (JSON dari frontend POS baru)
        $cartData = $this->request->getPost('cart_items');
        if (! empty($cartData)) {
            $decoded = is_string($cartData) ? json_decode($cartData, true) : $cartData;
            if (is_array($decoded)) {
                foreach ($decoded as $it) {
                    $pid = (int) ($it['id'] ?? ($it['produk_id'] ?? 0));
                    $qty = (int) ($it['jumlah'] ?? 0);
                    $var = trim((string) ($it['variasi'] ?? ''));
                    if ($pid > 0 && $qty > 0) {
                        $daftarItem[] = [
                            'produk_id' => $pid,
                            'jumlah'    => $qty,
                            'variasi'   => $var,
                        ];
                    }
                }
            }
        }

        // 2. Fallback baca dari items[index]
        if ($daftarItem === []) {
            $rawItems = $this->request->getPost('items');
            if (is_array($rawItems) && $rawItems !== []) {
                foreach ($rawItems as $it) {
                    $pid = (int) ($it['produk_id'] ?? 0);
                    $qty = (int) ($it['jumlah'] ?? 0);
                    $var = trim((string) ($it['variasi'] ?? ''));
                    if ($pid > 0 && $qty > 0) {
                        $daftarItem[] = [
                            'produk_id' => $pid,
                            'jumlah'    => $qty,
                            'variasi'   => $var,
                        ];
                    }
                }
            }
        }

        // 3. Fallback lama: baca dari produk_id[id] = jumlah
        if ($daftarItem === []) {
            $items = $this->request->getPost('produk_id') ?? [];
            if (is_array($items)) {
                foreach ($items as $produkId => $jumlah) {
                    $produkId = (int) $produkId;
                    $jumlah   = (int) $jumlah;
                    if ($produkId > 0 && $jumlah > 0) {
                        $daftarItem[] = [
                            'produk_id' => $produkId,
                            'jumlah'    => $jumlah,
                            'variasi'   => '',
                        ];
                    }
                }
            }
        }

        if ($daftarItem === []) {
            return redirect()->to('/kasir')->with('error', 'Keranjang belanja masih kosong.');
        }

        if (! in_array($metode, ['tunai', 'qris'], true)) {
            return redirect()->to('/kasir')->with('error', 'Metode pembayaran tidak valid.');
        }

        if ($metode === 'tunai' && $uang <= 0) {
            return redirect()->to('/kasir')->with('error', 'Masukkan nominal uang yang diterima dari pembeli.');
        }

        // Gabungkan item dengan produk_id dan variasi yang sama
        $gabung = [];
        foreach ($daftarItem as $item) {
            $kunci = $item['produk_id'] . '__' . $item['variasi'];
            if (! isset($gabung[$kunci])) {
                $gabung[$kunci] = $item;
            } else {
                $gabung[$kunci]['jumlah'] += $item['jumlah'];
            }
        }
        $daftarItem = array_values($gabung);

        $hasil = (new TransaksiModel())->simpanTransaksi(
            (int) session()->get('user_id'),
            $daftarItem,
            [
                'metode'       => $metode,
                'jumlah_uang'  => $uang,
                'tipe_pesanan' => in_array($this->request->getPost('tipe_pesanan'), ['makan_di_tempat', 'bungkus'], true) ? (string) $this->request->getPost('tipe_pesanan') : 'makan_di_tempat',
                'catatan'      => trim((string) $this->request->getPost('catatan')) ?: null,
            ]
        );

        if (! $hasil['berhasil']) {
            return redirect()->to('/kasir')->with('error', $hasil['pesan']);
        }

        $id = (int) $hasil['transaksi']['id'];

        if ($metode === 'qris') {
            // Kasir memverifikasi pembayaran QRIS pada jendela konfirmasi
            return redirect()->to('/kasir/qris/' . $id)->with(
                'success',
                'Total tagihan QRIS sebesar ' . rp($hasil['transaksi']['total_bayar'])
                . '.Tekan "Konfirmasi QRIS Berhasil" setelah pembayaran diterima.'
            );
        }

        return redirect()->to('/kasir/transaksi/' . $id)->with(
            'success',
            'Transaksi berhasil disimpan. Kembalian: ' . rp($hasil['transaksi']['kembalian'])
        );
    }

    /**
     * Halaman konfirmasi pembayaran QRIS (MOD-04)
     */
    public function qris(int $id)
    {
        $transaksi = (new TransaksiModel())->transaksiDetail($id);

        if ($transaksi === null) {
            return redirect()->to('/kasir')->with('error', 'Transaksi tidak ditemukan.');
        }

        return view('kasir/qris', [
            'title'      => 'Pembayaran QRIS',
            'transaksi'  => $transaksi,
            'pengaturan' => (new PengaturanModel())->semuaPengaturan(),
        ]);
    }

    /**
     * Ringkasan transaksi setelah pembayaran tunai berhasil
     */
    public function detailTransaksi(int $id)
    {
        $transaksi = (new TransaksiModel())->transaksiDetail($id);

        if ($transaksi === null) {
            return redirect()->to('/kasir')->with('error', 'Transaksi tidak ditemukan.');
        }

        return view('kasir/selesai', [
            'title'      => 'Transaksi Berhasil',
            'transaksi'  => $transaksi,
            'pengaturan' => (new PengaturanModel())->semuaPengaturan(),
        ]);
    }

    /**
     * MOD-05 Cetak Struk. Halaman ini tidak dilindungi filter auth
     * agar dapat dipanggil dari JavaScript window.open().
     */
    public function struk(int $id)
    {
        $transaksi = (new TransaksiModel())->transaksiDetail($id);

        if ($transaksi === null) {
            return redirect()->to('/kasir')->with('error', 'Transaksi tidak ditemukan.');
        }

        return view('kasir/struk_print', [
            'title'      => 'Struk ' . $transaksi['no_faktur'],
            'transaksi'  => $transaksi,
            'pengaturan' => (new PengaturanModel())->semuaPengaturan(),
        ]);
    }

    // =========================================================
    // FITUR SIMPAN TRANSAKSI (Hold / Park Order)
    // =========================================================

    /**
     * POST /kasir/simpan-hold
     * Menyimpan keranjang sementara ke tabel transaksi_disimpan.
     * Stok TIDAK dikurangi; stok baru terpotong saat transaksi diproses.
     */
    public function simpanHold()
    {
        $itemsJson = $this->request->getPost('items_json');
        $items     = is_string($itemsJson) ? json_decode($itemsJson, true) : [];

        if (empty($items) || !is_array($items)) {
            return $this->response->setJSON(['berhasil' => false, 'pesan' => 'Keranjang kosong.']);
        }

        $hasil = (new TransaksiDisimpanModel())->simpanHold(
            (int) session()->get('user_id'),
            [
                'nama_pelanggan' => trim((string) $this->request->getPost('nama_pelanggan')),
                'tipe_pesanan'   => $this->request->getPost('tipe_pesanan'),
                'catatan'        => trim((string) $this->request->getPost('catatan')),
                'items'          => $items,
            ]
        );

        return $this->response->setJSON($hasil);
    }

    /**
     * GET /transaksi-disimpan
     * Daftar semua transaksi yang sedang ditangguhkan.
     * Dapat diakses oleh admin dan kasir.
     */
    public function transaksiDisimpan()
    {
        return view('kasir/transaksi_disimpan', [
            'title'      => 'Transaksi Disimpan',
            'daftar'     => (new TransaksiDisimpanModel())->semuaDisimpan(),
            'pengaturan' => (new PengaturanModel())->semuaPengaturan(),
        ]);
    }

    /**
     * GET /kasir/lanjutkan-hold/{id}
     * Muat ulang keranjang dari hold yang dipilih, lalu redirect ke kasir.
     * Hold dihapus setelah dimuat agar tidak terduplikasi.
     */
    public function lanjutkanHold(int $id)
    {
        $hold = (new TransaksiDisimpanModel())->detailDisimpan($id);

        if ($hold === null) {
            return redirect()->to('/transaksi-disimpan')->with('error', 'Data transaksi tidak ditemukan.');
        }

        // Simpan data ke session flash agar dibaca oleh halaman kasir
        session()->setFlashdata('hold_items',   $hold['items_json']);
        session()->setFlashdata('hold_tipe',    $hold['tipe_pesanan']);
        session()->setFlashdata('hold_catatan', $hold['catatan'] ?? '');

        // Hapus hold setelah dimuat agar tidak muncul lagi di daftar
        (new TransaksiDisimpanModel())->delete($id);

        return redirect()->to('/kasir')->with('info', 'Transaksi ' . $hold['kode_hold'] . ' dimuat ke kasir. Lanjutkan pembayaran.');
    }

    /**
     * POST /kasir/batal-hold/{id}
     * Membatalkan / menghapus transaksi yang sedang ditangguhkan.
     */
    public function batalHold(int $id)
    {
        $hold = (new TransaksiDisimpanModel())->find($id);

        if ($hold === null) {
            return redirect()->to('/transaksi-disimpan')->with('error', 'Data transaksi tidak ditemukan.');
        }

        (new TransaksiDisimpanModel())->delete($id);

        return redirect()->to('/transaksi-disimpan')->with('success', 'Transaksi ' . $hold['kode_hold'] . ' berhasil dibatalkan.');
    }
}