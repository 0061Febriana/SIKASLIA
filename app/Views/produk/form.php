<?php
/**
 * MOD-03 Master Data - Form Tambah / Ubah Produk
 *
 * @var array|null $produk
 * @var array      $kategori
 * @var string     $kodeOtomatis
 */
$menuAktif = 'produk';
$edit      = $produk !== null;

echo view('partials/header', ['title' => $title, 'menuAktif' => $menuAktif, 'pengaturan' => $pengaturan ?? []]);

$aksi = $edit ? base_url('produk/update/' . $produk['id']) : base_url('produk/simpan');
?>

<div class="card">
    <div class="card-header">
        <h3><?= $edit ? 'Ubah Produk' : 'Tambah Produk Baru' ?></h3>
        <small>Harga modal (HPP) diperlukan agar laba setiap transaksi dapat dihitung otomatis.</small>
    </div>

    <div class="card-body">
        <form action="<?= $aksi ?>" method="post" enctype="multipart/form-data" class="form-grid">
            <?= csrf_field() ?>
            <?= view('partials/honeypot') ?>

            <div class="form-group">
                <label for="kode_produk">Kode Produk</label>
                <input type="text" id="kode_produk" name="kode_produk" class="form-control"
                       value="<?= esc(old('kode_produk', $edit ? $produk['kode_produk'] : $kodeOtomatis)) ?>"
                       placeholder="Otomatis dari nama kategori">
                <small class="muted">Kode akan diisi otomatis sesuai kategori yang dipilih.</small>
            </div>

            <div class="form-group">
                <label for="nama_produk">Nama Produk</label>
                <input type="text" id="nama_produk" name="nama_produk" class="form-control"
                       value="<?= esc(old('nama_produk', $edit ? $produk['nama_produk'] : '')) ?>"
                       placeholder="Contoh: Bakwan Sayur Hangat" required>
            </div>

            <div class="form-group">
                <label for="kategori_id">Kategori</label>
                <select id="kategori_id" name="kategori_id" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php foreach ($kategori as $item) : ?>
                        <option value="<?= (int) $item['id'] ?>"
                            <?= (int) old('kategori_id', $edit ? $produk['kategori_id'] : 0) === (int) $item['id'] ? 'selected' : '' ?>>
                            <?= esc($item['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="harga_modal">Harga Modal (HPP)</label>
                <input type="number" id="harga_modal" name="harga_modal" class="form-control" min="0" step="100"
                       value="<?= esc(old('harga_modal', $edit ? $produk['harga_modal'] : '')) ?>" required>
            </div>

            <div class="form-group">
                <label for="harga_jual">Harga Jual</label>
                <input type="number" id="harga_jual" name="harga_jual" class="form-control" min="0" step="100"
                       value="<?= esc(old('harga_jual', $edit ? $produk['harga_jual'] : '')) ?>" required>
            </div>

            <div class="form-group">
                <label for="stok">Stok Awal</label>
                <input type="number" id="stok" name="stok" class="form-control" min="0"
                       value="<?= esc(old('stok', $edit ? $produk['stok'] : 0)) ?>" required>
            </div>

            <div class="form-group">
                <label for="satuan">Satuan</label>
                <select id="satuan" name="satuan" class="form-control">
                    <?php foreach (['pcs', 'bungkus', 'cup', 'cangkir', 'botol', 'porsi'] as $satuan) : ?>
                        <option value="<?= $satuan ?>" <?= old('satuan', $edit ? $produk['satuan'] : 'pcs') === $satuan ? 'selected' : '' ?>>
                            <?= ucfirst($satuan) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="variasi">Variasi Produk (opsional)</label>
                <textarea id="variasi" name="variasi" class="form-control" rows="3"
                          placeholder="Contoh: Keju, Ayam (pisahkan dengan koma)"><?= esc(old('variasi', $edit ? ($produk['variasi'] ?? '') : '')) ?></textarea>
                <small class="muted">Isi jika produk memiliki beberapa variasi. Harga jual tetap sama.</small>
            </div>

            <div class="form-group">
                <label for="foto">Foto Produk</label>
                <input type="file" id="foto" name="foto" class="form-control" accept="image/*">
                <?php if ($edit && ! empty($produk['foto'])) : ?>
                    <img src="<?= base_url('assets/img/produk/' . $produk['foto']) ?>"
                         alt="<?= esc($produk['nama_produk']) ?>" class="foto-review">
                <?php endif; ?>
            </div>

            <div class="form-group form-group-full">
                <button type="submit" class="btn btn-primary"><?= $edit ? 'Simpan Perubahan' : 'Simpan Produk' ?></button>
                <a href="<?= base_url('produk') ?>" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php if (! $edit) : ?>
<script>
(function () {
    var kategoriSelect = document.getElementById('kategori_id');
    var kodeInput = document.getElementById('kode_produk');
    var userModified = false;

    if (! kategoriSelect || ! kodeInput) {
        return;
    }

    // Tandai jika user mengetik sendiri di field kode
    kodeInput.addEventListener('input', function () {
        userModified = true;
    });

    kategoriSelect.addEventListener('change', function () {
        var kategoriId = this.value;

        if (kategoriId === '') {
            kodeInput.value = '';
            return;
        }

        // Jika user sudah mengetik kode sendiri, jangan timpa
        if (userModified) {
            return;
        }

        fetch('<?= base_url('produk/kode-otomatis/') ?>' + kategoriId, {
            credentials: 'same-origin'
        })
            .then(function (res) {
                if (! res.ok) {
                    throw new Error('HTTP ' + res.status);
                }
                return res.json();
            })
            .then(function (data) {
                if (data && data.kode) {
                    kodeInput.value = data.kode;
                }
            })
            .catch(function (err) {
                console.error('Gagal mengambil kode otomatis:', err);
                alert('Gagal memuat kode otomatis untuk kategori ini. Silakan coba lagi atau isi kode secara manual.');
            });
    });
})();
</script>
<?php endif; ?>

<?= view('partials/footer') ?>