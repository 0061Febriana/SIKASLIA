<?php
/**
 * Pengaturan usaha & konfigurasi QRIS
 */
echo view('partials/header', ['title' => $title, 'menuAktif' => 'pengaturan', 'pengaturan' => $pengaturan]);
?>

<div class="grid grid-2">
    <!-- Identitas usaha -->
    <div class="card">
        <div class="card-header">
            <h3>Identitas Usaha</h3>
            <small>Data ini dicetak pada struk (MOD-05)</small>
        </div>
        <div class="card-body">
            <form action="<?= base_url('pengaturan/usaha') ?>" method="post">
                <?= csrf_field() ?>
                <?= view('partials/honeypot') ?>

                <div class="form-group">
                    <label for="nama_usaha">Nama Usaha / Warung</label>
                    <input type="text" id="nama_usaha" name="nama_usaha" class="form-control"
                           value="<?= esc($pengaturan['nama_usaha']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="nama_pemilik">Nama Pemilik</label>
                    <input type="text" id="nama_pemilik" name="nama_pemilik" class="form-control"
                           value="<?= esc($pengaturan['nama_pemilik']) ?>">
                </div>

                <div class="form-group">
                    <label for="alamat_usaha">Alamat</label>
                    <textarea id="alamat_usaha" name="alamat_usaha" class="form-control" rows="3"><?= esc($pengaturan['alamat_usaha']) ?></textarea>
                    <small class="muted">Gunakan Enter jika ingin membagi alamat ke beberapa baris pada struk.</small>
                </div>

                <div class="form-group">
                    <label for="telepon_usaha">Nomor Telepon</label>
                    <input type="text" id="telepon_usaha" name="telepon_usaha" class="form-control"
                           value="<?= esc($pengaturan['telepon_usaha']) ?>">
                </div>

                <button type="submit" class="btn btn-primary btn-block">Simpan Identitas Usaha</button>
            </form>
        </div>
    </div>

    <!-- QRIS -->
    <div class="card">
        <div class="card-header">
            <h3>Konfigurasi Pembayaran QRIS</h3>

        </div>
        <div class="card-body">
    

            <?php if (! empty($pengaturan['qris_gambar'])) : ?>
                <div class="text-center mb">
                    <img src="<?= base_url('assets/uploads/qris/' . $pengaturan['qris_gambar']) ?>"
                         alt="QR Code QRIS" class="qris-image">
                </div>
            <?php endif; ?>

            <form action="<?= base_url('pengaturan/qris') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <?= view('partials/honeypot') ?>

                <div class="form-group">
                    <label for="qris_nmid">NMID QRIS</label>
                    <input type="text" id="qris_nmid" name="qris_nmid" class="form-control"
                           value="<?= esc($pengaturan['qris_nmid']) ?>" placeholder="ID102xxxxxxx">
                </div>

                <div class="form-group">
                    <label for="qris_nama_merchant">Nama Merchant QRIS</label>
                    <input type="text" id="qris_nama_merchant" name="qris_nama_merchant" class="form-control"
                           value="<?= esc($pengaturan['qris_nama_merchant']) ?>">
                </div>

                <div class="form-group">
                    <label for="qris_gambar">Upload QR Code QRIS</label>
                    <input type="file" id="qris_gambar" name="qris_gambar" class="form-control" accept="image/*">
                    <small class="muted">Gunakan file PNG atau JPG, maksimal 1 MB.</small>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Simpan Konfigurasi QRIS</button>
            </form>
        </div>
    </div>
</div>

<?= view('partials/footer') ?>