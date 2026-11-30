<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

/*
|--------------------------------------------------------------------------
| SIKASLIA - APPLICATION ROUTES
|--------------------------------------------------------------------------
| Modularisasi routes mengikuti 7 modul sistem informasi kasir SikasLia.
|
| MOD-01 Autentikasi      MOD-02 Dashboard      MOD-03 Master Data
| MOD-04 Transaksi Kasir  MOD-05 Cetak Struk     MOD-06 Manajemen Stok
| MOD-07 Laporan Keuangan
|
| Role-based access:
| - admin: Dashboard, Produk, Kategori, Stok, Laporan, Pengaturan, Pengguna
| - kasir: Kasir/POS only
*/

// Halaman awal diarahkan ke halaman login
$routes->get('/', 'Auth::index');

//=============================================================
// MOD-01 - AUTENTIKASI & PENGGUNA (Public + Authenticated)
//=============================================================
$routes->get('/login', 'Auth::index');
$routes->post('/login', 'Auth::login');
$routes->get('/logout', 'Auth::logout');
$routes->get('/ganti-password', 'Auth::gantiPassword', ['filter' => 'auth']);
$routes->post('/ganti-password', 'Auth::simpanPassword', ['filter' => 'auth']);

//=============================================================
// ADMIN ONLY ROUTES (Owner/Pemilik)
//=============================================================
$routes->group('', ['filter' => ['auth', 'role:admin']], function ($routes) {
    // MOD-02 - DASHBOARD & RINGKASAN CEPAT
    $routes->get('/dashboard', 'Dashboard::index');

    // MOD-07 - LAPORAN KEUANGAN & LABA BERSIH
    $routes->get('/laporan', 'Laporan::index');
    $routes->get('/laporan/cetak', 'Laporan::cetak');
    $routes->get('/laporan/transaksi/(:num)', 'Laporan::detailTransaksi/$1');

    // PENGATURAN (konfigurasi usaha & QRIS)
    $routes->get('/pengaturan', 'Pengaturan::index');
    $routes->post('/pengaturan/usaha', 'Pengaturan::simpanUsaha');
    $routes->post('/pengaturan/qris', 'Pengaturan::simpanQris');

    // MANAJEMEN PENGGUNA (Owner only)
    $routes->get('/pengguna', 'Pengguna::index');
    $routes->get('/pengguna/tambah', 'Pengguna::tambah');
    $routes->post('/pengguna/simpan', 'Pengguna::simpan');
    $routes->get('/pengguna/edit/(:num)', 'Pengguna::edit/$1');
    $routes->post('/pengguna/update/(:num)', 'Pengguna::update/$1');
    $routes->post('/pengguna/hapus/(:num)', 'Pengguna::hapus/$1');
});

//=============================================================
// ADMIN & KASIR ROUTES (Master Data, Stok, & Transaksi Kasir)
//=============================================================
$routes->group('', ['filter' => ['auth', 'role:admin,kasir']], function ($routes) {
    // MOD-03 - MASTER DATA PRODUK & KATEGORI
    $routes->get('/kategori', 'Kategori::index');
    $routes->post('/kategori/simpan', 'Kategori::simpan');
    $routes->post('/kategori/update', 'Kategori::update');
    $routes->get('/kategori/hapus/(:num)', 'Kategori::hapus/$1');

    $routes->get('/produk', 'Produk::index');
    $routes->get('/produk/tambah', 'Produk::tambah');
    $routes->get('/produk/kode-otomatis/(:num)', 'Produk::kodeOtomatis/$1');
    $routes->post('/produk/simpan', 'Produk::simpan');
    $routes->get('/produk/edit', static fn () => redirect()->to('/produk'));
    $routes->get('/produk/edit/(:num)', 'Produk::edit/$1');
    $routes->post('/produk/update/(:num)', 'Produk::update/$1');
    $routes->get('/produk/hapus/(:num)', 'Produk::hapus/$1');

    // MOD-06 - MANAJEMEN STOK BARANG
    $routes->get('/stok', 'Stok::index');
    $routes->post('/stok/tambah', 'Stok::tambah');
    $routes->get('/stok/riwayat', 'Stok::riwayat');

    // MOD-04 - TRANSAKSI KASIR (POINT OF SALE)
    $routes->get('/kasir', 'Kasir::index');
    $routes->get('/kasir/produk', 'Kasir::ajaxProduk');
    $routes->post('/kasir/proses', 'Kasir::proses');
    $routes->get('/kasir/transaksi/(:num)', 'Kasir::detailTransaksi/$1');
    $routes->get('/kasir/qris/(:num)', 'Kasir::qris/$1');

    // SIMPAN TRANSAKSI (Hold / Park Order)
    $routes->post('/kasir/simpan-hold', 'Kasir::simpanHold');
    $routes->get('/kasir/lanjutkan-hold/(:num)', 'Kasir::lanjutkanHold/$1');
    $routes->post('/kasir/batal-hold/(:num)', 'Kasir::batalHold/$1');
    $routes->get('/transaksi-disimpan', 'Kasir::transaksiDisimpan');
});

/*
|=============================================================
| MOD-05 - CETAK STRUK / NOTA
|=============================================================
| Diakses lewat JavaScript window.print() sehingga tidak perlu
| dilindungi filter auth agar kasir tetap bisa mencetak setelah
| transaksi. Struk bisa diakses oleh keduanya.
*/
$routes->get('/struk/(:num)', 'Kasir::struk/$1', ['filter' => 'auth']);

/*
|=============================================================
| CSRF TOKEN REFRESH
|=============================================================
| Endpoint publik untuk memperbarui CSRF token dari sisi JS.
| Diperlukan agar halaman kasir yang dibuka lama tidak gagal
| saat submit form akibat token CSRF expire (default 2 jam).
*/
$routes->get('/csrf-refresh', 'Auth::csrfRefresh');