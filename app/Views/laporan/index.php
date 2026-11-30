<?php
/**
 * MOD-07 Laporan Keuangan & Laba Bersih
 *
 * @var array  $rekap
 * @var array  $transaksi
 * @var array  $terlaris
 * @var array  $grafik
 * @var string $dari
 * @var string $sampai
 * @var string $periode
 */
echo view('partials/header', ['title' => $title, 'menuAktif' => 'laporan', 'pengaturan' => $pengaturan]);
?>

<!-- Filter periode -->
<div class="card">
    <div class="card-body">
        <form action="<?= base_url('laporan') ?>" method="get" class="filter-form">
            <div class="form-inline">
                <label for="periode" class="form-label-inline">Periode</label>
                <select name="periode" id="periode" class="form-control">
                    <option value="harian" <?= $periode === 'harian' ? 'selected' : '' ?>>Harian</option>
                    <option value="mingguan" <?= $periode === 'mingguan' ? 'selected' : '' ?>>Mingguan</option>
                    <option value="bulanan" <?= $periode === 'bulanan' ? 'selected' : '' ?>>Bulanan</option>
                    <option value="custom" <?= $periode === 'custom' ? 'selected' : '' ?>>Rentang Tanggal</option>
                </select>
            </div>

            <div class="form-inline">
                <label for="dari" class="form-label-inline">Dari</label>
                <input type="date" name="dari" id="dari" class="form-control" value="<?= esc($dari) ?>">
            </div>

            <div class="form-inline">
                <label for="sampai" class="form-label-inline">Sampai</label>
                <input type="date" name="sampai" id="sampai" class="form-control" value="<?= esc($sampai) ?>" max="<?= date('Y-m-d') ?>">
            </div>

            <button type="submit" class="btn btn-primary btn-sm">Tampilkan Laporan</button>
            <button type="button" class="btn btn-outline btn-sm" data-cetak-laporan
                    data-url="<?= base_url('laporan/cetak') ?>?dari=<?= esc($dari) ?>&amp;sampai=<?= esc($sampai) ?>&amp;periode=<?= esc($periode) ?>">
                Cetak Laporan
            </button>
        </form>
    </div>
</div>

<!-- Ringkasan laba rugi -->
<div class="grid grid-4 mt">
    <div class="card card-stat">
        <div class="stat-label">Total Omset Kotor</div>
        <div class="stat-value"><?= rp($rekap['total_omset']) ?></div>
        <div class="stat-note"><?= (int) $rekap['jumlah_transaksi'] ?> transaksi</div>
    </div>
    <div class="card card-stat">
        <div class="stat-label">Total Modal / HPP</div>
        <div class="stat-value text-danger"><?= rp($rekap['total_modal']) ?></div>
        <div class="stat-note"><?= (int) $rekap['total_item'] ?> item terjual</div>
    </div>
    <div class="card card-stat">
        <div class="stat-label">Laba Kotor</div>
        <div class="stat-value text-success"><?= rp($rekap['laba_bersih']) ?></div>
        <div class="stat-note">Omset dikurangi HPP</div>
    </div>
    <div class="card card-stat">
        <div class="stat-label">Total Kembalian</div>
        <div class="stat-value"><?= rp($rekap['total_kembalian']) ?></div>
        <div class="stat-note">Uang kembali kepada pembeli</div>
    </div>
</div>

<!-- Pemisahan kanal pembayaran -->
<div class="grid grid-2 mt">
    <div class="card">
        <div class="card-header">
            <h3>Rincian Sumber Pembayaran</h3>
            
        </div>
        <div class="card-body">
            <div class="channel-split">
                <div class="channel channel-tunai">
                    <span class="channel-label">Uang Diterima Tunai</span>
                    <strong><?= rp($rekap['total_tunai']) ?></strong>
                    <small><?= (int) $rekap['jumlah_tunai'] ?> transaksi &bull; <?= round($rekap['persen_tunai'], 1) ?>% dari omset</small>
                    <span class="channel-hint">Cocok dengan uang fisik di laci kasir</span>
                </div>

                <div class="channel channel-qris">
                    <span class="channel-label">Uang Diterima QRIS</span>
                    <strong><?= rp($rekap['total_qris']) ?></strong>
                    <small><?= (int) $rekap['jumlah_qris'] ?> transaksi &bull; <?= round($rekap['persen_qris'], 1) ?>% dari omset</small>
                    <span class="channel-hint">Cocok dengan mutasi saldo bank / e-wallet</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Grafik Omset Periode Ini</h3>
            <small>Tren penjualan harian dalam rentang periode yang dipilih</small>
        </div>
        <div class="card-body">
            <?php if ($grafik === []) : ?>
                <div class="empty-state">
                    <p>Rentang tanggal lebih dari 31 hari. Grafik harian tidak ditampilkan.</p>
                </div>
            <?php else : ?>
                <div class="chart"
                     id="chartLaporan"
                     data-label="<?= esc(implode('|', array_column($grafik, 'label'))) ?>"
                     data-value="<?= esc(implode('|', array_map(static fn ($v) => (float) $v['omset'], $grafik))) ?>"></div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Rincian transaksi -->
<div class="card mt">
    <div class="card-header">
        <h3>Rincian Transaksi</h3>
        <small><?= count($transaksi) ?> transaksi pada periode terpilih</small>
    </div>
    <div class="card-body">
        <div class="table-wrap">
            <table class="table">
                <thead>
                <tr>
                    <th style="width:60px">#</th>
                    <th style="width:150px">No. Faktur</th>
                    <th style="width:170px">Tanggal</th>
                    <th>Kasir</th>
                    <th class="text-center" style="width:100px">Item</th>
                    <th class="text-right" style="width:120px">Omset</th>
                    <th class="text-right" style="width:120px">Modal</th>
                    <th class="text-right" style="width:120px">Laba</th>
                    <th class="text-center" style="width:100px">Bayar</th>
                    <th class="text-center" style="width:80px">Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($transaksi === []) : ?>
                    <tr><td colspan="10"><div class="empty-state">Tidak ada transaksi pada periode ini.</div></td></tr>
                <?php endif; ?>

                <?php foreach ($transaksi as $index => $item) : ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><span class="code"><?= esc($item['no_faktur']) ?></span></td>
                        <td><?= tanggal_indonesia($item['tanggal']) ?></td>
                        <td><?= esc($item['nama_lengkap']) ?></td>
                        <td class="text-center"><?= (int) $item['total_item'] ?></td>
                        <td class="text-right"><?= rp($item['total_bayar']) ?></td>
                        <td class="text-right text-danger"><?= rp($item['total_modal']) ?></td>
                        <td class="text-right text-success"><?= rp($item['laba_bersih']) ?></td>
                        <td class="text-center">
                            <span class="badge badge-<?= $item['metode_pembayaran'] === 'tunai' ? 'aman' : 'info' ?>">
                                <?= esc(label_metode_bayar($item['metode_pembayaran'])) ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="<?= base_url('laporan/transaksi/' . $item['id']) ?>" class="btn btn-sm btn-outline">Detail</a>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
                <tfoot>
                <tr>
                    <th colspan="4" class="text-right">TOTAL</th>
                    <th class="text-center"><?= (int) $rekap['total_item'] ?></th>
                    <th class="text-right"><?= rp($rekap['total_omset']) ?></th>
                    <th class="text-right"><?= rp($rekap['total_modal']) ?></th>
                    <th class="text-right"><?= rp($rekap['laba_bersih']) ?></th>
                    <th colspan="2"></th>
                </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Produk terlaris -->
<div class="card mt">
    <div class="card-header">
        <h3>Rekap Produk Terlaris</h3>
        <small>Daftar produk paling laku dan kontribusi laba pada periode terpilih</small>
    </div>
    <div class="card-body">
        <?php if ($terlaris === []) : ?>
            <div class="empty-state"><p>Belum ada data penjualan pada periode ini.</p></div>
        <?php else : ?>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                    <tr>
                        <th style="width:60px">#</th>
                        <th>Produk</th>
                        <th class="text-center" style="width:120px">Terjual</th>
                        <th class="text-right" style="width:150px">Pendapatan</th>
                        <th class="text-right" style="width:150px">Laba</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($terlaris as $index => $item) : ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= esc($item['nama_produk']) ?></td>
                            <td class="text-center"><?= (int) $item['total_terjual'] ?></td>
                            <td class="text-right"><?= rp($item['total_pendapatan']) ?></td>
                            <td class="text-right text-success"><?= rp($item['total_laba']) ?></td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= view('partials/footer') ?>