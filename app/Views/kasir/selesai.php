<?php
/**
 * Ringkasan transaksi setelah pembayaran tunai berhasil.
 */
echo view('partials/header', ['title' => $title, 'menuAktif' => 'kasir', 'pengaturan' => $pengaturan]);
?>

<div class="grid grid-2">
    <div class="card">
        <div class="card-header">
            <h3>Transaksi Berhasil</h3>
            <small>Nomor faktur <?= esc($transaksi['no_faktur']) ?> &bull; <?= tanggal_indonesia($transaksi['tanggal']) ?></small>
        </div>
        <div class="card-body">
            <div class="table-wrap">
                <table class="table">
                    <thead>
                    <tr>
                        <th>Item</th>
                        <th class="text-center">Qty</th>
                        <th class="text-right">Harga</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($transaksi['detail'] as $item) : ?>
                        <tr>
                            <td><?= esc($item['nama_produk']) ?></td>
                            <td class="text-center"><?= (int) $item['jumlah'] ?></td>
                            <td class="text-right"><?= rp($item['harga_jual']) ?></td>
                            <td class="text-right"><?= rp($item['subtotal']) ?></td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Ringkasan Pembayaran</h3>
        </div>
        <div class="card-body">
            <ul class="list-info">
                <li><span>Total item terjual</span><strong><?= (int) $transaksi['total_item'] ?></strong></li>
                <li><span>Total belanja</span><strong><?= rp($transaksi['total_bayar']) ?></strong></li>
                <li><span>Tipe pesanan</span><strong><?= esc(label_tipe_pesanan($transaksi['tipe_pesanan'] ?? 'makan_di_tempat')) ?></strong></li>
                <li><span>Metode pembayaran</span><strong><?= esc(label_metode_bayar($transaksi['metode_pembayaran'])) ?></strong></li>
                <li><span>Uang diterima</span><strong><?= rp($transaksi['jumlah_uang']) ?></strong></li>
                <li><span>Kembalian</span><strong class="text-success"><?= rp($transaksi['kembalian']) ?></strong></li>
                <li><span>Kasir</span><strong><?= esc($transaksi['nama_lengkap']) ?></strong></li>
            </ul>

            <div class="quick-action">
                <button type="button" class="btn btn-primary btn-block btn-lg"
                        data-cetak-struk="<?= base_url('struk/' . $transaksi['id']) ?>">
                    Cetak Struk
                </button>
                <a href="<?= base_url('kasir') ?>" class="btn btn-outline btn-block">Transaksi Berikutnya</a>
            </div>
        </div>
    </div>
</div>

<?= view('partials/footer') ?>