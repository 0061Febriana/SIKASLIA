<?php
/**
 * MOD-01 Autentikasi & Pengguna - Ubah Kata Sandi
 */
$menuAktif = '';
echo view('partials/header', ['title' => $title, 'menuAktif' => $menuAktif, 'pengaturan' => $pengaturan ?? []]);
?>

<div class="card">
    <div class="card-header">
        <h3>Ubah Kata Sandi</h3>
        <small>Gunakan kata sandi minimal 6 karakter untuk menjaga keamanan data warung.</small>
    </div>

    <div class="card-body">
        <form action="<?= base_url('ganti-password') ?>" method="post" class="form-grid">
            <?= csrf_field() ?>
            <?= view('partials/honeypot') ?>

            <div class="form-group">
                <label for="password_lama">Kata Sandi Lama</label>
                <input type="password" id="password_lama" name="password_lama" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="password_baru">Kata Sandi Baru</label>
                <input type="password" id="password_baru" name="password_baru" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="password_baru_konfirmasi">Ulangi Kata Sandi Baru</label>
                <input type="password" id="password_baru_konfirmasi" name="password_baru_konfirmasi" class="form-control" required>
            </div>

            <div class="form-group form-group-full">
                <button type="submit" class="btn btn-primary">Simpan Kata Sandi</button>
                <a href="<?= base_url('dashboard') ?>" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= view('partials/footer') ?>