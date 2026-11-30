<?php
/**
 * MOD-03 Master Data - Daftar Produk
 */
echo view('partials/header', ['title' => $title, 'menuAktif' => 'produk', 'pengaturan' => $pengaturan ?? []]);
?>

<div class="card produk-card-fit" id="produkCard">
    <div class="card-header card-header-flex">
        <div>
            <h3>Daftar Produk</h3>
            <small><?= count($produk) ?> produk ditampilkan</small>
        </div>
        <div class="filter-form">
            <form action="<?= base_url('produk') ?>" method="get" class="form-inline">
                <input type="text" id="inputCariProduk" name="cari" class="form-control" placeholder="Cari nama / kode produk"
                       value="<?= esc($cari) ?>" autocomplete="off">
                <select name="kategori" class="form-control" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($kategori as $item) : ?>
                        <option value="<?= (int) $item['id'] ?>" <?= $kategoriId === (int) $item['id'] ? 'selected' : '' ?>>
                            <?= esc($item['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Cari</button>
                <a href="<?= base_url('produk') ?>" class="btn btn-outline btn-sm">Reset</a>
            </form>
            <a href="<?= base_url('produk/tambah') ?>" class="btn btn-primary btn-sm">+ Tambah Produk</a>
        </div>
    </div>

    <div class="card-body produk-card-body">
        <div class="table-wrap produk-table-scroll">
            <table class="table" id="produkTable">
                <thead>
                <tr>
                    <th style="width:110px">Kode</th>
                    <th>Produk</th>
                    <th class="text-center" style="width:150px">Kategori</th>
                    <th class="text-right" style="width:110px">Modal</th>
                    <th class="text-right" style="width:110px">Harga Jual</th>
                    <th class="text-right" style="width:100px">Laba/Item</th>
                    <th class="text-center" style="width:120px">Stok</th>
                    <th class="text-center" style="width:160px">Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($produk === []) : ?>
                    <tr><td colspan="8"><div class="empty-state">Data produk tidak ditemukan.</div></td></tr>
                <?php endif; ?>

                <?php foreach ($produk as $item) : ?>
                    <tr>
                        <td><span class="code"><?= esc($item['kode_produk']) ?></span></td>
                        <td>
                            <strong><?= esc($item['nama_produk']) ?></strong>
                            <small class="muted">Satuan: <?= esc($item['satuan']) ?></small>
                        </td>
                        <td class="text-center"><?= esc($item['nama_kategori']) ?></td>
                        <td class="text-right"><?= rp($item['harga_modal']) ?></td>
                        <td class="text-right"><strong><?= rp($item['harga_jual']) ?></strong></td>
                        <td class="text-right text-success"><?= rp($item['harga_jual'] - $item['harga_modal']) ?></td>
                        <td class="text-center">
                            <span class="badge badge-<?= status_stok($item['stok']) ?>">
                                <?= (int) $item['stok'] ?> <?= esc($item['satuan']) ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="table-actions">
                                <a href="<?= base_url('produk/edit/' . $item['id']) ?>"
                                   class="btn-action btn-action-edit">Ubah</a>
                                <a href="<?= base_url('produk/hapus/' . $item['id']) ?>"
                                   class="btn-action btn-action-delete"
                                   data-konfirmasi="Hapus produk &quot;<?= esc($item['nama_produk']) ?>&quot;?">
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

<?= view('partials/footer') ?>

<script>
(function () {
    var input = document.getElementById('inputCariProduk');
    if (!input) return;

    var timer;
    input.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(function () {
            input.form.submit();
        }, 400); // tunggu 400ms setelah user berhenti mengetik
    });

    // Fokus otomatis ke akhir teks jika sedang melakukan pencarian
    if (input.value.length > 0 || new URLSearchParams(window.location.search).has('cari')) {
        input.focus();
        var len = input.value.length;
        input.setSelectionRange(len, len);
    }
}());
</script>