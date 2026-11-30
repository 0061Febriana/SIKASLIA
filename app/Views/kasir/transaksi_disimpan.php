<?php
/**
 * Halaman Transaksi Disimpan (Hold / Park Order)
 *
 * Menampilkan daftar transaksi yang ditunda sementara.
 * Kasir / Admin dapat melanjutkan atau membatalkan transaksi.
 */
echo view('partials/header', [
    'title'      => $title,
    'menuAktif'  => 'transaksi-disimpan',
    'pengaturan' => $pengaturan ?? [],
]);
?>

<div class="card">
    <div class="card-header card-header-flex">
        <div>
            <h3>Transaksi Disimpan</h3>
            <small>Transaksi yang ditunda sementara &mdash; misalnya pembeli ketinggalan dompet</small>
        </div>
        <a href="<?= base_url('kasir') ?>" class="btn btn-primary btn-sm">+ Transaksi Baru</a>
    </div>

    <div class="card-body">
        <?php if (empty($daftar)): ?>
            <div class="empty-state">
                <p>&#128203; Belum ada transaksi yang disimpan.</p>
                <small>Transaksi yang ditunda akan muncul di sini.</small>
            </div>
        <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode Hold</th>
                        <th>Pelanggan</th>
                        <th>Tipe Pesanan</th>
                        <th class="text-center">Total Item</th>
                        <th class="text-right">Total Bayar</th>
                        <th>Waktu Simpan</th>
                        <th>Kasir</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar as $hold): ?>
                    <tr>
                        <td><strong><?= esc($hold['kode_hold']) ?></strong></td>
                        <td><?= esc($hold['nama_pelanggan'] ?? '-') ?></td>
                        <td><?= esc(label_tipe_pesanan($hold['tipe_pesanan'] ?? '')) ?></td>
                        <td class="text-center"><?= (int) $hold['total_item'] ?></td>
                        <td class="text-right"><?= rp($hold['total_bayar']) ?></td>
                        <td><?= tanggal_indonesia($hold['tanggal']) ?></td>
                        <td><?= esc($hold['nama_kasir'] ?? '-') ?></td>
                        <td class="text-center" style="white-space:nowrap;">
                            <a href="<?= base_url('kasir/lanjutkan-hold/' . $hold['id']) ?>"
                               class="btn btn-primary btn-sm"
                               title="Muat ulang transaksi ini ke halaman kasir">
                                &#9654; Lanjutkan
                            </a>
                            <form method="post"
                                  action="<?= base_url('kasir/batal-hold/' . $hold['id']) ?>"
                                  style="display:inline;"
                                  onsubmit="return confirm('Batalkan transaksi <?= esc($hold['kode_hold'], 'js') ?>? Tindakan ini tidak dapat dibatalkan.')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline btn-danger"
                                        title="Batalkan dan hapus transaksi ini">
                                    &#10005; Batalkan
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="info-box" style="margin-top:1rem;">
            <p>
                <strong>Catatan:</strong> Menekan <em>Lanjutkan</em> akan memuat ulang keranjang ke halaman kasir.
                Stok belum dikurangi; pengurangan stok terjadi saat pembayaran diproses.
            </p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?= view('partials/footer') ?>
