<?php
/**
 * MOD-03 Master Data - Kelola Kategori
 */
echo view('partials/header', ['title' => $title, 'menuAktif' => 'kategori', 'pengaturan' => $pengaturan ?? []]);
?>

<div class="grid grid-3" id="kategoriGridMain">
    <!-- Form tambah kategori -->
    <div class="card">
        <div class="card-header">
            <h3>Tambah Kategori</h3>
            <small>Contoh: Aneka Gorengan, Jajanan Renceng, Minuman</small>
        </div>
        <div class="card-body">
            <form action="<?= base_url('kategori/simpan') ?>" method="post">
                <?= csrf_field() ?>
                <?= view('partials/honeypot') ?>

                <div class="form-group">
                    <label for="nama_kategori">Nama Kategori</label>
                    <input type="text" id="nama_kategori" name="nama_kategori" class="form-control"
                           value="<?= esc(old('nama_kategori')) ?>" required>
                </div>

                <div class="form-group">
                    <label for="keterangan">Keterangan</label>
                    <textarea id="keterangan" name="keterangan" class="form-control" rows="2"><?= esc(old('keterangan')) ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Simpan Kategori</button>
            </form>
        </div>
    </div>

    <!-- Tabel kategori -->
    <div class="card span-2 kategori-card-tabel">
        <div class="card-header">
            <h3>Daftar Kategori</h3>
            <small><?= count($kategori) ?> kategori terdaftar</small>
        </div>
        <div class="card-body kategori-card-body">
            <div class="table-wrap kategori-table-scroll">
                <table class="table" id="kategoriTable">
                    <thead>
                    <tr>
                        <th style="width:60px">#</th>
                        <th>Kategori</th>
                        <th class="text-center" style="width:120px">Jumlah Produk</th>
                        <th class="text-center" style="width:170px">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if ($kategori === []) : ?>
                        <tr><td colspan="4"><div class="empty-state">Belum ada kategori.</div></td></tr>
                    <?php endif; ?>

                    <?php foreach ($kategori as $index => $item) : ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td>
                                <strong><?= esc($item['nama_kategori']) ?></strong>
                                <small class="muted"><?= esc($item['keterangan'] ?: 'Tanpa keterangan') ?></small>
                            </td>
                            <td class="text-center"><?= (int) $item['jumlah_produk'] ?></td>
                            <td class="text-center">
                                <div class="table-actions">
                                    <button type="button" class="btn-action btn-action-edit"
                                            data-edit-kategori
                                            data-id="<?= (int) $item['id'] ?>"
                                            data-nama="<?= esc($item['nama_kategori']) ?>"
                                            data-keterangan="<?= esc($item['keterangan']) ?>">
                                        Ubah
                                    </button>
                                    <a href="<?= base_url('kategori/hapus/' . $item['id']) ?>"
                                       class="btn-action btn-action-delete"
                                       data-konfirmasi="Hapus kategori &quot;<?= esc($item['nama_kategori']) ?>&quot;?">
                                        Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Form ubah kategori (diisi lewat JavaScript) -->
<div class="modal" id="modalKategori" aria-hidden="true">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Ubah Kategori</h3>
            <button type="button" class="alert-close" data-modal-close>&times;</button>
        </div>
        <form action="<?= base_url('kategori/update') ?>" method="post">
            <?= csrf_field() ?>
            <?= view('partials/honeypot') ?>

            <div class="card-body">
                <input type="hidden" name="id" id="edit_kategori_id">

                <div class="form-group">
                    <label for="edit_nama_kategori">Nama Kategori</label>
                    <input type="text" id="edit_nama_kategori" name="nama_kategori" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="edit_keterangan">Keterangan</label>
                    <textarea id="edit_keterangan" name="keterangan" class="form-control" rows="2"></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
            </div>
        </form>
    </div>
</div>

<?= view('partials/footer') ?>