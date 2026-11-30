<?php
/**
 * MOD-06 Manajemen Stok - Riwayat pergerakan stok
 */
echo view('partials/header', ['title' => $title, 'menuAktif' => 'stok', 'pengaturan' => $pengaturan ?? []]);
?>

<div class="card">
    <div class="card-header card-header-flex">
        <div>
            <h3>Riwayat Pergerakan Stok</h3>
            <small><?= count($riwayat) ?> catatan pergerakan stok</small>
        </div>
        <form action="<?= base_url('stok/riwayat') ?>" method="get" class="form-inline">
            <input type="date" name="dari" class="form-control" value="<?= esc($dari) ?>">
            <input type="date" name="sampai" class="form-control" value="<?= esc($sampai) ?>">
            <button type="submit" class="btn btn-primary btn-sm">Tampilkan</button>
            <a href="<?= base_url('stok/riwayat') ?>" class="btn btn-outline btn-sm">Reset</a>
        </form>
    </div>

    <div class="card-body">
        <div class="table-wrap">
            <table class="table">
                <thead>
                <tr>
                    <th style="width:150px">Waktu</th>
                    <th>Produk</th>
                    <th class="text-center" style="width:120px">Jenis</th>
                    <th class="text-center" style="width:90px">Jumlah</th>
                    <th>Keterangan</th>
                    <th style="width:160px">Petugas</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($riwayat === []) : ?>
                    <tr><td colspan="6"><div class="empty-state">Belum ada riwayat stok.</div></td></tr>
                <?php endif; ?>

                <?php foreach ($riwayat as $item) : ?>
                    <tr>
                        <td><?= tanggal_indonesia($item['tanggal']) ?></td>
                        <td>
                            <strong><?= esc($item['nama_produk']) ?></strong>
                            <small class="muted"><?= esc($item['kode_produk']) ?></small>
                        </td>
                        <td class="text-center">
                            <span class="badge badge-<?= $item['jenis'] === 'masuk' ? 'aman' : 'menipis' ?>">
                                <?= $item['jenis'] === 'masuk' ? 'Masuk' : 'Keluar' ?>
                            </span>
                        </td>
                        <td class="text-center"><?= (int) $item['jumlah'] ?> <?= esc($item['satuan']) ?></td>
                        <td><?= esc($item['keterangan'] ?: '-') ?></td>
                        <td><?= esc($item['nama_lengkap']) ?></td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= view('partials/footer') ?>