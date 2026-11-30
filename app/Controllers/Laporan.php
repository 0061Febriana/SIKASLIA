<?php

namespace App\Controllers;

use App\Models\PengaturanModel;
use App\Models\TransaksiModel;

/**
 * Laporan
 *
 * MOD-07 Laporan Keuangan & Laba Bersih.
 * Menyediakan rekap omset, HPP, laba bersih, serta pemisahan
 * total uang tunai (kas fisik) dan total uang QRIS.
 */
class Laporan extends BaseController
{
    public function index()
    {
        [$dari, $sampai, $periode] = $this->periodeDefault();

        $dari    = (string) ($this->request->getGet('dari') ?: $dari);
        $sampai  = (string) ($this->request->getGet('sampai') ?: $sampai);
        $periode = (string) ($this->request->getGet('periode') ?: $periode);
        $hariIni = date('Y-m-d');

        if (strtotime($sampai) > strtotime($hariIni)) {
            $sampai = $hariIni;
        }
        if (strtotime($sampai) < strtotime($dari)) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        $transaksi = new TransaksiModel();

        return view('laporan/index', [
            'title'      => 'Laporan Keuangan',
            'rekap'      => $transaksi->rekapLabaRugi($dari, $sampai),
            'transaksi'  => $transaksi->laporanTransaksi($dari, $sampai),
            'terlaris'   => $transaksi->produkTerlaris($dari, $sampai, 10),
            'grafik'     => $this->grafikHarian($dari, $sampai),
            'dari'       => $dari,
            'sampai'     => $sampai,
            'periode'    => $periode,
            'pengaturan' => (new PengaturanModel())->semuaPengaturan(),
        ]);
    }

    /**
     * Halaman cetak laporan (dipakai window.print())
     */
    public function cetak()
    {
        [$dari, $sampai, $periode] = $this->periodeDefault();

        $dari    = (string) ($this->request->getGet('dari') ?: $dari);
        $sampai  = (string) ($this->request->getGet('sampai') ?: $sampai);
        $periode = (string) ($this->request->getGet('periode') ?: $periode);
        $hariIni = date('Y-m-d');

        if (strtotime($sampai) > strtotime($hariIni)) {
            $sampai = $hariIni;
        }
        if (strtotime($sampai) < strtotime($dari)) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        $transaksi = new TransaksiModel();

        return view('laporan/cetak', [
            'title'      => 'Cetak Laporan',
            'rekap'      => $transaksi->rekapLabaRugi($dari, $sampai),
            'transaksi'  => $transaksi->laporanTransaksi($dari, $sampai),
            'terlaris'   => $transaksi->produkTerlaris($dari, $sampai, 10),
            'grafik'     => $this->grafikHarian($dari, $sampai),
            'dari'       => $dari,
            'sampai'     => $sampai,
            'periode'    => $periode,
            'pengaturan' => (new PengaturanModel())->semuaPengaturan(),
        ]);
    }

    public function detailTransaksi(int $id)
    {
        $transaksi = (new TransaksiModel())->transaksiDetail($id);

        if ($transaksi === null) {
            return redirect()->to('/laporan')->with('error', 'Transaksi tidak ditemukan.');
        }

        return view('laporan/detail', [
            'title'      => 'Rincian ' . $transaksi['no_faktur'],
            'transaksi'  => $transaksi,
            'pengaturan' => (new PengaturanModel())->semuaPengaturan(),
        ]);
    }

    /**
     * Rentang tanggal default: bulan berjalan
     *
     * @return array{0: string, 1: string, 2: string}
     */
    private function periodeDefault(): array
    {
        $dari   = date('Y-m-01');
        $sampai = date('Y-m-d');

        return [$dari, $sampai, 'bulanan'];
    }

    /**
     * Data omset harian pada rentang tanggal (untuk grafik batang)
     *
     * @return list<array{label:string, omset:float}>
     */
    private function grafikHarian(string $dari, string $sampai): array
    {
        $hasil = [];
        $cursor = strtotime($dari);
        $akhir  = strtotime($sampai);

        // Batasi agar grafik tidak terlalu padat untuk laporan bulanan
        if (($akhir - $cursor) / 86400 > 31) {
            return [];
        }

        while ($cursor <= $akhir) {
            $tanggal = date('Y-m-d', $cursor);
            $hasil[] = [
                'label' => date('d/m', $cursor),
                'omset' => 0.0,
            ];
            $cursor += 86400;
        }

        foreach ((new TransaksiModel())->omsetHarian($dari, $sampai) as $baris) {
            $index = array_search(date('d/m', strtotime($baris['tanggal'])), array_column($hasil, 'label'), true);

            if ($index !== false) {
                $hasil[$index]['omset'] = (float) $baris['omset'];
            }
        }

        return $hasil;
    }
}