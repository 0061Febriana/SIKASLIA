<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\PengaturanModel;
use App\Models\ProdukModel;
use App\Models\TransaksiModel;

/**
 * Dashboard
 *
 * MOD-02 Dashboard & Ringkasan Cepat.
 * Menampilkan kartu indikator omset hari ini, pemisahan uang
 * tunai (kas fisik) dan QRIS, peringatan stok menipis, grafik
 * tren penjualan 7 hari, serta produk terlaris.
 * Hanya untuk role admin (Owner).
 */
class Dashboard extends BaseController
{
    public function index()
    {
        // Defense in depth: hanya admin yang bisa akses dashboard
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/kasir')
                ->with('error', 'Anda tidak memiliki akses ke dashboard.');
        }

        $transaksi = new TransaksiModel();
        $produk    = new ProdukModel();
        $kategori  = new KategoriModel();

        $hariIni  = date('Y-m-d');
        $seminggu = date('Y-m-d', strtotime('-6 days'));

        // Ringkasan penjualan hari ini
        $hariIniRekap = $transaksi->rekapLabaRugi($hariIni, $hariIni);

        // Grafik tren 7 hari terakhir
        $omsetHarian = [];
        foreach (tujuh_hari_terakhir() as $hari) {
            $cari = $transaksi->omsetHarian($hari['tanggal'], $hari['tanggal']);
            $omsetHarian[$hari['tanggal']] = [
                'label'            => $hari['label'],
                'omset'            => isset($cari[0]) ? (float) $cari[0]['omset'] : 0.0,
                'jumlah_transaksi' => isset($cari[0]) ? (int) $cari[0]['jumlah_transaksi'] : 0,
            ];
        }

        return view('dashboard/index', [
            'title'          => 'Dashboard',
            'rekap'          => $hariIniRekap,
            'stokMenipis'    => $produk->stokMenipis(5),
            'grafik'         => array_values($omsetHarian),
            'terlaris'       => $transaksi->produkTerlaris($seminggu, $hariIni, 5),
            'jumlahProduk'   => (int) $this->db->table('produk')->countAllResults(),
            'jumlahKategori' => (int) $this->db->table('kategori')->countAllResults(),
            'pengaturan'     => (new PengaturanModel())->semuaPengaturan(),
        ]);
    }
}