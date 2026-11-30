<?php
/**
 * MOD-02 Dashboard & Ringkasan Cepat
 *
 * @var array $rekap
 * @var array $stokMenipis
 * @var array $grafik
 * @var array $terlaris
 * @var int   $jumlahProduk
 * @var int   $jumlahKategori
 * @var array $pengaturan
 */
echo view('partials/header', ['title' => $title, 'menuAktif' => 'dashboard', 'pengaturan' => $pengaturan]);

$omsetMinggu = 0;
foreach ($grafik as $hari) {
    $omsetMinggu += $hari['omset'];
}
?>

<!-- Kartu indikator utama -->
<div class="grid grid-4">
    <div class="card card-stat">
        <div class="stat-label">Omset Hari Ini</div>
        <div class="stat-value"><?= rp($rekap['total_omset']) ?></div>
        <div class="stat-note"><?= (int) $rekap['jumlah_transaksi'] ?> transaksi &bull; <?= (int) $rekap['total_item'] ?> item</div>
    </div>

    <div class="card card-stat">
        <div class="stat-label">Laba Kotor Hari Ini</div>
        <div class="stat-value text-success"><?= rp($rekap['laba_bersih']) ?></div>
        <div class="stat-note">Modal barang <?= rp($rekap['total_modal']) ?></div>
    </div>

    <div class="card card-stat stat-tunai">
        <div class="stat-label">Kas Tunai (Laci)</div>
        <div class="stat-value"><?= rp($rekap['total_tunai']) ?></div>
        <div class="stat-note"><?= (int) $rekap['jumlah_tunai'] ?> transaksi tunai</div>
    </div>

    <div class="card card-stat stat-qris">
        <div class="stat-label">Saldo QRIS</div>
        <div class="stat-value"><?= rp($rekap['total_qris']) ?></div>
        <div class="stat-note"><?= (int) $rekap['jumlah_qris'] ?> transaksi QRIS</div>
    </div>
</div>

<div class="grid grid-2 mt">
    <!-- Grafik tren penjualan -->
    <div class="card">
        <div class="card-header">
            <h3>Grafik Tren Penjualan</h3>
            <small>Omset 7 hari terakhir &mdash; total <?= rp($omsetMinggu) ?></small>
        </div>
        <div class="card-body">
            <div class="chart" id="chartPenjualan"
                 data-label="<?= esc(implode('|', array_column($grafik, 'label'))) ?>"
                 data-value="<?= esc(implode('|', array_map(static fn ($v) => (float) $v['omset'], $grafik))) ?>"></div>
        </div>
    </div>

    <!-- Peringatan stok menipis -->
    <div class="card">
        <div class="card-header">
            <h3>Peringatan Stok Menipis</h3>
            <small>Barang dengan sisa stok &le; 5 perlu segera dikulakan</small>
        </div>
        <div class="card-body">
            <?php if ($stokMenipis === []) : ?>
                <div class="empty-state">
                    <p>Semua barang stok aman.</p>
                </div>
            <?php else : ?>
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                        <tr>
                            <th>Produk</th>
                            <th class="text-center">Sisa Stok</th>
                            <th class="text-center">Kondisi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($stokMenipis as $baris) : ?>
                            <tr>
                                <td>
                                    <strong><?= esc($baris['nama_produk']) ?></strong>
                                    <small class="muted"><?= esc($baris['kode_produk']) ?> &middot; <?= esc($baris['nama_kategori']) ?></small>
                                </td>
                                <td class="text-center"><?= (int) $baris['stok'] ?> <?= esc($baris['satuan']) ?></td>
                                <td class="text-center">
                                    <span class="badge badge-<?= status_stok($baris['stok']) ?>">
                                        <?= ['aman' => 'Aman', 'menipis' => 'Menipis', 'habis' => 'Habis'][status_stok($baris['stok'])] ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="grid grid-2 mt">
    <!-- Produk terlaris -->
    <div class="card">
        <div class="card-header">
            <h3>Produk Terlaris (7 Hari)</h3>
        </div>
        <div class="card-body">
            <?php if ($terlaris === []) : ?>
                <div class="empty-state"><p>Belum ada transaksi pada 7 hari terakhir.</p></div>
            <?php else : ?>
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                        <tr>
                            <th>Produk</th>
                            <th class="text-center">Terjual</th>
                            <th class="text-right">Pendapatan</th>
                            <th class="text-right">Laba</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($terlaris as $baris) : ?>
                            <tr>
                                <td><?= esc($baris['nama_produk']) ?></td>
                                <td class="text-center"><?= (int) $baris['total_terjual'] ?></td>
                                <td class="text-right"><?= rp($baris['total_pendapatan']) ?></td>
                                <td class="text-right text-success"><?= rp($baris['total_laba']) ?></td>
                            </tr>
                        <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Ringkasan master data -->
    <div class="card">
        <div class="card-header">
            <h3>Data Warung</h3>
        </div>
        <div class="card-body">
            <ul class="list-info">
                <li><span>Nama usaha</span><strong><?= esc($pengaturan['nama_usaha']) ?></strong></li>
                <li><span>Pemilik</span><strong><?= esc($pengaturan['nama_pemilik']) ?></strong></li>
                <li><span>Alamat</span><strong><?= esc($pengaturan['alamat_usaha']) ?></strong></li>
                <li><span>Telepon</span><strong><?= esc($pengaturan['telepon_usaha']) ?></strong></li>
                <li><span>Jumlah kategori</span><strong><?= (int) $jumlahKategori ?></strong></li>
                <li><span>Jumlah produk</span><strong><?= (int) $jumlahProduk ?></strong></li>
            </ul>

            <div class="quick-action">
                <a href="<?= base_url('kasir') ?>" class="btn btn-primary btn-block">Buka Kasir</a>
                <a href="<?= base_url('laporan') ?>" class="btn btn-outline btn-block">Lihat Laporan Keuangan</a>
            </div>
        </div>
    </div>
</div>

<?= view('partials/footer') ?>