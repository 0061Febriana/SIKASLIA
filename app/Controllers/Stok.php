<?php

namespace App\Controllers;

use App\Models\PengaturanModel;
use App\Models\ProdukModel;
use App\Models\RiwayatStokModel;

/**
 * Stok
 *
 * MOD-06 Manajemen Stok Barang: daftar stok beserta kondisinya,
 * form kulakan (restok), dan riwayat pergerakan stok.
 */
class Stok extends BaseController
{
    public function index()
    {
        $produk = (new ProdukModel())->semuaProduk();

        $daftar = [];

        foreach ($produk as $p) {
            $p['kondisi_stok'] = status_stok($p['stok']);
            $daftar[]          = $p;
        }

        return view('stok/index', [
            'title'         => 'Manajemen Stok',
            'produk'        => $daftar,
            'jumlahHabis'   => count(array_filter($daftar, static fn ($p) => $p['kondisi_stok'] === 'habis')),
            'jumlahMenipis' => count(array_filter($daftar, static fn ($p) => $p['kondisi_stok'] === 'menipis')),
            'pengaturan'    => (new PengaturanModel())->semuaPengaturan(),
        ]);
    }

    public function tambah()
    {
        $produkId = (int) $this->request->getPost('produk_id');
        $jumlah   = (int) $this->request->getPost('jumlah');
        $catatan  = trim((string) $this->request->getPost('keterangan'));

        if ($produkId <= 0 || $jumlah <= 0) {
            return redirect()->to('/stok')->with('error', 'Pilih produk dan isi jumlah kulakan lebih dari 0.');
        }

        $model  = new ProdukModel();
        $produk = $model->find($produkId);

        if ($produk === null) {
            return redirect()->to('/stok')->with('error', 'Produk tidak ditemukan.');
        }

        $db = $this->db;
        $db->transBegin();
        $db->transStrict();

        try {
            $model->tambahStok($produkId, $jumlah);

            (new RiwayatStokModel())->catat([
                'produk_id'  => $produkId,
                'user_id'    => (int) session()->get('user_id'),
                'jenis'      => 'masuk',
                'jumlah'     => $jumlah,
                'keterangan' => $catatan !== '' ? $catatan : 'Kulakan dari agen grosir',
            ]);

            $db->transComplete();
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->to('/stok')->with('error', 'Gagal menyimpan kulakan: ' . $e->getMessage());
        }

        return redirect()->to('/stok')->with(
            'success',
            'Stok ' . $produk['nama_produk'] . ' bertambah ' . $jumlah . ' ' . $produk['satuan'] . '.'
        );
    }

    public function riwayat()
    {
        $dari    = (string) ($this->request->getGet('dari') ?: '');
        $sampai  = (string) ($this->request->getGet('sampai') ?: '');

        return view('stok/riwayat', [
            'title'      => 'Riwayat Stok',
            'riwayat'    => (new RiwayatStokModel())->semuaRiwayat(
                $dari !== '' ? $dari : null,
                $sampai !== '' ? $sampai : null,
                300
            ),
            'dari'       => $dari,
            'sampai'     => $sampai,
            'pengaturan' => (new PengaturanModel())->semuaPengaturan(),
        ]);
    }
}