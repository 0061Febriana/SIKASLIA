<?php
/**
 * MOD-01 Manajemen Pengguna - Form Tambah/Edit
 *
 * @var array|null $user
 * @var array $pengaturan
 */
$isEdit = $user !== null;
$formAction = $isEdit ? base_url('pengguna/update/' . $user['id']) : base_url('pengguna/simpan');

echo view('partials/header', ['title' => $title, 'menuAktif' => 'pengguna', 'pengaturan' => $pengaturan]);
?>

<div class="card">
    <div class="card-header">
        <h3><?= $isEdit ? 'Edit' : 'Tambah' ?> Pengguna</h3>
    </div>

    <div class="card-body">
        <form action="<?= $formAction ?>" method="post" autocomplete="off">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="username">Username <span class="text-danger">*</span></label>
                <input type="text" id="username" name="username" class="form-control"
                       value="<?= esc($user['username'] ?? old('username')) ?>" required
                       <?= $isEdit ? '' : 'autofocus' ?>>
                <small class="text-muted">Hanya huruf, angka, dan underscore. Tidak bisa diubah setelah dibuat.</small>
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi <span class="text-danger">*</span></label>
                <input type="password" id="password" name="password" class="form-control"
                       value="" <?= $isEdit ? '' : 'required' ?>>
                <?php if ($isEdit) : ?>
                    <small class="text-muted">Kosongkan jika tidak ingin mengubah kata sandi. Minimal 6 karakter.</small>
                <?php else : ?>
                    <small class="text-muted">Minimal 6 karakter.</small>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control"
                       value="<?= esc($user['nama_lengkap'] ?? old('nama_lengkap')) ?>" required>
            </div>

            <div class="form-group">
                <label for="role">Peran <span class="text-danger">*</span></label>
                <select id="role" name="role" class="form-control" required>
                    <option value="kasir" <?= (($user['role'] ?? old('role')) === 'kasir') ? 'selected' : '' ?>>Kasir</option>
                    <option value="admin" <?= (($user['role'] ?? old('role')) === 'admin') ? 'selected' : '' ?>>Admin (Owner)</option>
                </select>
                <small class="text-muted">
                    Kasir: hanya akses transaksi kasir.<br>
                    Admin: akses penuh ke dashboard, master data, laporan, pengaturan, dan manajemen pengguna.
                </small>
            </div>

            <div class="form-actions">
                <a href="<?= base_url('pengguna') ?>" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<?= view('partials/footer') ?>