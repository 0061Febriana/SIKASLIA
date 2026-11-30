<?php
/**
 * MOD-04 - Konfirmasi pembayaran QRIS
 *
 * @var array $transaksi
 * @var array $pengaturan
 */
echo view('partials/header', ['title' => $title, 'menuAktif' => 'kasir', 'pengaturan' => $pengaturan]);
?>

<div class="grid grid-2">
    <div class="card">
        <div class="card-header">
            <h3>Pembayaran QRIS</h3>
            <small>Nomor faktur <?= esc($transaksi['no_faktur']) ?></small>
        </div>

        <div class="card-body text-center">
            <?php if (! empty($pengaturan['qris_gambar'])) : ?>
                <img src="<?= base_url('assets/uploads/qris/' . $pengaturan['qris_gambar']) ?>"
                     alt="QR Code QRIS <?= esc($pengaturan['nama_usaha']) ?>" class="qris-image">
                <p class="muted">NMID: <?= esc($pengaturan['qris_nmid']) ?></p>
            <?php else : ?>
                <div class="qris-placeholder">
                    <span>QR</span>
                </div>
                <p class="muted">
                    QR Code QRIS belum diunggah.<br>
                    Silakan unggah pada halaman <a href="<?= base_url('pengaturan') ?>">Pengaturan</a>.
                </p>
            <?php endif; ?>

            <div class="total-tagihan">
                <small>Total yang harus dibayar pembeli</small>
                <strong><?= rp($transaksi['total_bayar']) ?></strong>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Langkah Penyelesaian</h3>
        </div>
        <div class="card-body">
            <ol class="step-list">
                <li>Pembeli membuka aplikasi m-banking / e-wallet miliknya.</li>
                <li>Pembeli memilih menu Scan QR lalu memindai QR Code di layar.</li>
                <li>Pastikan nominal yang tertera sudah sesuai, lalu pembeli menekan Bayar.</li>
                <li>Setelah muncul notifikasi berhasil, tekan tombol konfirmasi di bawah.</li>
            </ol>

            <div class="table-wrap mt">
                <table class="table">
                    <thead>
                    <tr>
                        <th>Item</th>
                        <th class="text-center">Qty</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($transaksi['detail'] as $item) : ?>
                        <tr>
                            <td><?= esc($item['nama_produk']) ?></td>
                            <td class="text-center"><?= (int) $item['jumlah'] ?></td>
                            <td class="text-right"><?= rp($item['subtotal']) ?></td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            </div>

            <div class="quick-action">
                <button type="button" class="btn btn-primary btn-block"
                        data-konfirmasi-selesai
                        data-url="<?= base_url('kasir/transaksi/' . $transaksi['id']) ?>">
                    Konfirmasi QRIS Berhasil
                </button>
                <a href="<?= base_url('kasir') ?>" class="btn btn-outline btn-block">Kembali ke Kasir</a>
            </div>
        </div>
    </div>
</div>

<?= view('partials/footer') ?>