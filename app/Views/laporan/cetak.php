<?php
/**
 * MOD-07 Laporan Keuangan - Halaman Cetak (A4)
 *
 * @var array  $rekap
 * @var array  $transaksi
 * @var array  $terlaris
 * @var array  $grafik
 * @var string $dari
 * @var string $sampai
 * @var array  $pengaturan
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan | SikasLia</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/sikaslia.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/laporan-print.css') ?>">
</head>
<body class="cetak-body">

<div class="cetak-sheet">
    <header class="cetak-head">
        <div>
            <h1><?= esc($pengaturan['nama_usaha']) ?></h1>
            <p><?= esc($pengaturan['alamat_usaha']) ?> &bull; Telp. <?= esc($pengaturan['telepon_usaha']) ?></p>
        </div>
        <div class="cetak-meta">
            <strong>LAPORAN KEUANGAN &amp; LABA KOTOR</strong>
            <span>Periode: <?= tanggal_indonesia($dari, false) ?> s/d <?= tanggal_indonesia($sampai, false) ?></span>
            <span>Dicetak: <?= tanggal_indonesia() ?> oleh <?= esc(session()->get('nama_lengkap')) ?></span>
        </div>
    </header>

    <section class="cetak-ringkas">
        <table>
            <tr>
                <th>Total Omset</th>
                <th>Total Modal</th>
                <th>Laba Kotor</th>
                <th>Transaksi</th>
            </tr>
            <tr>
                <td><?= rp($rekap['total_omset']) ?></td>
                <td><?= rp($rekap['total_modal']) ?></td>
                <td><?= rp($rekap['laba_bersih']) ?></td>
                <td><?= (int) $rekap['jumlah_transaksi'] ?></td>
            </tr>
        </table>
    </section>

    <section class="cetak-kanal">
        <h2>Rincian Kanal Pembayaran</h2>
        <table>
            <thead>
            <tr>
                <th>Kanal</th>
                <th>Jumlah Transaksi</th>
                <th>Total Diterima</th>
                <th>Porsi</th>
                <th>Catatan Rekonsiliasi</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>Tunai (kas laci)</td>
                <td class="center"><?= (int) $rekap['jumlah_tunai'] ?></td>
                <td class="right"><?= rp($rekap['total_tunai']) ?></td>
                <td class="center"><?= round($rekap['persen_tunai'], 1) ?>%</td>
                <td>Dicocokkan dengan uang fisik di laci</td>
            </tr>
            <tr>
                <td>QRIS</td>
                <td class="center"><?= (int) $rekap['jumlah_qris'] ?></td>
                <td class="right"><?= rp($rekap['total_qris']) ?></td>
                <td class="center"><?= round($rekap['persen_qris'], 1) ?>%</td>
                <td>Dicocokkan dengan mutasi saldo bank / e-wallet</td>
            </tr>
            </tbody>
            <tfoot>
            <tr>
                <th>Total</th>
                <th class="center"><?= (int) $rekap['jumlah_transaksi'] ?></th>
                <th class="right"><?= rp($rekap['total_omset']) ?></th>
                <th class="center">100%</th>
                <th></th>
            </tr>
            </tfoot>
        </table>
    </section>

    <section class="cetak-terlaris">
        <h2>Rekap Produk Terlaris</h2>
        <table>
            <thead>
            <tr>
                <th>#</th>
                <th>Produk</th>
                <th class="center">Terjual</th>
                <th class="right">Pendapatan</th>
                <th class="right">Laba</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($terlaris as $index => $item) : ?>
                <tr>
                    <td class="center"><?= $index + 1 ?></td>
                    <td><?= esc($item['nama_produk']) ?></td>
                    <td class="center"><?= (int) $item['total_terjual'] ?></td>
                    <td class="right"><?= rp($item['total_pendapatan']) ?></td>
                    <td class="right"><?= rp($item['total_laba']) ?></td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </section>

    <section class="cetak-transaksi">
        <h2>Rincian Transaksi</h2>
        <table>
            <thead>
            <tr>
                <th>No. Faktur</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th class="center">Item</th>
                <th class="right">Omset</th>
                <th class="right">Modal</th>
                <th class="right">Laba</th>
                <th class="center">Bayar</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($transaksi as $item) : ?>
                <tr>
                    <td><?= esc($item['no_faktur']) ?></td>
                    <td><?= tanggal_indonesia($item['tanggal']) ?></td>
                    <td><?= esc($item['nama_lengkap']) ?></td>
                    <td class="center"><?= (int) $item['total_item'] ?></td>
                    <td class="right"><?= rp($item['total_bayar']) ?></td>
                    <td class="right"><?= rp($item['total_modal']) ?></td>
                    <td class="right"><?= rp($item['laba_bersih']) ?></td>
                    <td class="center"><?= esc(label_metode_bayar($item['metode_pembayaran'])) ?></td>
                </tr>
            <?php endforeach ?>
            </tbody>
            <tfoot>
            <tr>
                <th colspan="3" class="right">TOTAL</th>
                <th class="center"><?= (int) $rekap['total_item'] ?></th>
                <th class="right"><?= rp($rekap['total_omset']) ?></th>
                <th class="right"><?= rp($rekap['total_modal']) ?></th>
                <th class="right"><?= rp($rekap['laba_bersih']) ?></th>
                <th></th>
            </tr>
            </tfoot>
        </table>
    </section>

    <footer class="cetak-foot">
        <p>Dicetak oleh sistem SikasLia &mdash; dicatat otomatis oleh kasir <?= esc(session()->get('nama_lengkap')) ?>.</p>
    </footer>
</div>

<script>
    window.addEventListener('load', function () {
        window.print();
    });
</script>
</body>
</html>