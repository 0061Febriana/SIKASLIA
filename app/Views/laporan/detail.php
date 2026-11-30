<?php
/**
 * MOD-07 - Rincian satu transaksi
 */
echo view('partials/header', ['title' => $title, 'menuAktif' => 'laporan', 'pengaturan' => $pengaturan]);
?>

<div class="grid grid-2">
    <div class="card">
        <div class="card-header">
            <h3>Rincian Transaksi <?= esc($transaksi['no_faktur']) ?></h3>
            <small><?= tanggal_indonesia($transaksi['tanggal']) ?> &bull; Kasir: <?= esc($transaksi['nama_lengkap']) ?></small>
        </div>
        <div class="card-body">
            <div class="table-wrap">
                <table class="table">
                    <thead>
                    <tr>
                        <th>Produk</th>
                        <th class="text-center" style="width:70px">Qty</th>
                        <th class="text-right" style="width:110px">Harga Jual</th>
                        <th class="text-right" style="width:110px">Harga Modal</th>
                        <th class="text-right" style="width:110px">Subtotal</th>
                        <th class="text-right" style="width:110px">Laba</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($transaksi['detail'] as $item) : ?>
                        <tr>
                            <td><?= esc($item['nama_produk']) ?></td>
                            <td class="text-center"><?= (int) $item['jumlah'] ?></td>
                            <td class="text-right"><?= rp($item['harga_jual']) ?></td>
                            <td class="text-right"><?= rp($item['harga_modal']) ?></td>
                            <td class="text-right"><?= rp($item['subtotal']) ?></td>
                            <td class="text-right text-success"><?= rp($item['laba']) ?></td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Ringkasan</h3>
        </div>
        <div class="card-body">
            <ul class="list-info">
                <li><span>Total item</span><strong><?= (int) $transaksi['total_item'] ?></strong></li>
                <li><span>Total omset</span><strong><?= rp($transaksi['total_bayar']) ?></strong></li>
                <li><span>Total modal</span><strong><?= rp($transaksi['total_modal']) ?></strong></li>
                <li><span>Laba kotor</span><strong class="text-success"><?= rp($transaksi['laba_bersih']) ?></strong></li>
                <li><span>Tipe pesanan</span><strong><?= esc(label_tipe_pesanan($transaksi['tipe_pesanan'] ?? 'makan_di_tempat')) ?></strong></li>
                <li><span>Metode pembayaran</span><strong><?= esc(label_metode_bayar($transaksi['metode_pembayaran'])) ?></strong></li>
                <li><span>Uang diterima</span><strong><?= rp($transaksi['jumlah_uang']) ?></strong></li>
                <li><span>Kembalian</span><strong><?= rp($transaksi['kembalian']) ?></strong></li>
                <li><span>Catatan</span><strong><?= esc($transaksi['catatan'] ?: '-') ?></strong></li>
            </ul>

            <div class="quick-action">
                <a href="<?= base_url('laporan') ?>" class="btn btn-outline btn-block">Kembali ke Laporan</a>
            </div>
        </div>
    </div>
</div>

<?= view('partials/footer') ?>