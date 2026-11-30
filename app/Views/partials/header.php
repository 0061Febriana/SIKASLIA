<?php
/**
 * Layout utama (header)
 *
 * Berisi pembuka dokumen HTML, sidebar, dan topbar.
 * Variabel opsional: $title, $pengaturan
 */
$appJudul   = $pengaturan['nama_usaha'] ?? 'SikasLia';
$menuAktif  = $menuAktif  ?? '';
$role       = session()->get('role') ?? 'kasir';
$isAdmin    = $role === 'admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="base-url" content="<?= base_url() ?>">
    <title><?= esc($title ?? 'Dashboard') ?> | SikasLia</title>
    <link rel="icon" href="<?= base_url('assets/img/favicon.svg') ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= base_url('assets/css/sikaslia.css') ?>?v=<?= time() ?>">
</head>
<body class="<?= ($menuAktif === 'kasir') ? 'page-pos' : '' ?>">
<div class="app-wrapper">

    <!-- ================= SIDEBAR ================= -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <span class="brand-mark">SL</span>
            <div class="brand-text">
                <strong>SikasLia</strong>
                <small><?= esc($appJudul) ?></small>
            </div>
        </div>

        <nav class="sidebar-nav">
            <?php if ($isAdmin) : ?>
                <span class="nav-label">Utama</span>
                <a href="<?= base_url('dashboard') ?>" class="nav-item <?= $menuAktif === 'dashboard' ? 'active' : '' ?>">
                    <span class="nav-icon">&#9632;</span> Dashboard
                </a>

                <span class="nav-label">Pengelolaan</span>
                <a href="<?= base_url('transaksi-disimpan') ?>" class="nav-item <?= $menuAktif === 'transaksi-disimpan' ? 'active' : '' ?>">
                    <span class="nav-icon">&#128203;</span> Transaksi Disimpan
                </a>
                <a href="<?= base_url('produk') ?>" class="nav-item <?= $menuAktif === 'produk' ? 'active' : '' ?>">
                    <span class="nav-icon">&#9679;</span> Data Produk
                </a>
                <a href="<?= base_url('kategori') ?>" class="nav-item <?= $menuAktif === 'kategori' ? 'active' : '' ?>">
                    <span class="nav-icon">&#9707;</span> Data Kategori
                </a>
                <a href="<?= base_url('stok') ?>" class="nav-item <?= $menuAktif === 'stok' ? 'active' : '' ?>">
                    <span class="nav-icon">&#9635;</span> Manajemen Stok
                </a>
                <a href="<?= base_url('laporan') ?>" class="nav-item <?= $menuAktif === 'laporan' ? 'active' : '' ?>">
                    <span class="nav-icon">&#9634;</span> Laporan Keuangan
                </a>
                <a href="<?= base_url('pengaturan') ?>" class="nav-item <?= $menuAktif === 'pengaturan' ? 'active' : '' ?>">
                    <span class="nav-icon">&#9881;</span> Pengaturan
                </a>
                <a href="<?= base_url('pengguna') ?>" class="nav-item <?= $menuAktif === 'pengguna' ? 'active' : '' ?>">
                    <span class="nav-icon">&#128272;</span> Manajemen Pengguna
                </a>
            <?php else : ?>
                <span class="nav-label">Transaksi</span>
                <a href="<?= base_url('kasir') ?>" class="nav-item <?= $menuAktif === 'kasir' ? 'active' : '' ?>">
                    <span class="nav-icon">&#9635;</span> Transaksi Kasir
                </a>
                <a href="<?= base_url('transaksi-disimpan') ?>" class="nav-item <?= $menuAktif === 'transaksi-disimpan' ? 'active' : '' ?>">
                    <span class="nav-icon">&#128203;</span> Transaksi Disimpan
                </a>

                <span class="nav-label">Data Master</span>
                <a href="<?= base_url('produk') ?>" class="nav-item <?= $menuAktif === 'produk' ? 'active' : '' ?>">
                    <span class="nav-icon">&#9679;</span> Data Produk
                </a>
                <a href="<?= base_url('kategori') ?>" class="nav-item <?= $menuAktif === 'kategori' ? 'active' : '' ?>">
                    <span class="nav-icon">&#9707;</span> Data Kategori
                </a>
                <a href="<?= base_url('stok') ?>" class="nav-item <?= $menuAktif === 'stok' ? 'active' : '' ?>">
                    <span class="nav-icon">&#9635;</span> Manajemen Stok
                </a>
            <?php endif; ?>
        </nav>

        <div class="sidebar-foot">
            <div class="user-box">
                <div class="user-avatar"><?= esc(strtoupper(mb_substr(session()->get('nama_lengkap') ?? 'K', 0, 1))) ?></div>
                <div class="user-info">
                    <strong><?= esc(session()->get('nama_lengkap')) ?></strong>
                    <small><?= esc(ucfirst($role)) ?></small>
                </div>
            </div>
            <a href="<?= base_url('logout') ?>" class="btn btn-block btn-outline btn-danger btn-sm">
                Keluar
            </a>
        </div>
    </aside>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- ================= KONTEN ================= -->
    <div class="main-area">
        <header class="topbar">
            <button type="button" class="btn-toggle" id="btnToggleSidebar" aria-label="Buka menu">&hellip;</button>
            <div class="topbar-title">
                <h1><?= esc($title ?? 'Dashboard') ?></h1>
                <small id="realtimeDate"><?= hari_indonesia() ?></small>
            </div>
            <div class="topbar-action">
            </div>
        </header>

        <main class="content">
            <?= view('partials/flash') ?>