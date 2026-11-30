<?php
/**
 * MOD-01 Manajemen Pengguna - Daftar Pengguna
 *
 * @var array $users
 * @var array $pengaturan
 */
echo view('partials/header', ['title' => $title, 'menuAktif' => 'pengguna', 'pengaturan' => $pengaturan]);
?>

<div class="card">
    <div class="card-header card-header-flex">
        <div>
            <h3>Manajemen Pengguna</h3>
            <small>Kelola akun kasir dan admin</small>
        </div>
        <a href="<?= base_url('pengguna/tambah') ?>" class="btn btn-primary">
            + Tambah Pengguna
        </a>
    </div>

    <div class="card-body">
        <?php if (empty($users)) : ?>
            <div class="empty-state">
                <p>Belum ada pengguna terdaftar.</p>
            </div>
        <?php else : ?>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Peran</th>
                            <th>Dibuat</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $index => $user) : ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= esc($user['username']) ?></td>
                                <td><?= esc($user['nama_lengkap']) ?></td>
                                <td>
                                    <span class="badge badge-<?= $user['role'] === 'admin' ? 'primary' : 'secondary' ?>">
                                        <?= ucfirst($user['role']) ?>
                                    </span>
                                </td>
                                <td><?= esc($user['created_at'] ?? '-') ?></td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="<?= base_url('pengguna/edit/' . $user['id']) ?>" class="btn btn-sm btn-outline" title="Edit">
                                            &#9998;
                                        </a>
                                        <form action="<?= base_url('pengguna/hapus/' . $user['id']) ?>" method="post" style="display:inline" onsubmit="return confirm('Hapus pengguna ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline btn-danger" title="Hapus">&#128465;</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= view('partials/footer') ?>