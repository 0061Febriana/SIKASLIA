# SIKASLIA

**Sistem Kasir Berbasis Web untuk UMKM Makanan Ringan**
Metode Pembuatan *Rapid Application Development (RAD)* — Framework **CodeIgniter 4**

SikasLia adalah aplikasi kasir (point of sale) untuk UMKM makanan ringan. Aplikasi
mencatat penjualan, memotong stok secara otomatis, menghitung laba kotor dari
selisih harga jual dan harga pokok penjualan (HPP), serta menyusun laporan keuangan
harian, mingguan, dan bulanan.

---

## 1. Kebutuhan Sistem

| Komponen | Kebutuhan |
|---|---|
| Web Server | Apache (XAMPP) dengan `mod_rewrite` aktif |
| PHP | 8.2 atau lebih tinggi |
| Ekstensi PHP | `intl`, `mbstring`, `json`, `mysqlnd`, `mysqli` |
| Database | MySQL / MariaDB 10.4+ |
| Browser | Chrome, Edge, atau Firefox versi terbaru |

> **Penting:** ekstensi `intl` **wajib** aktif. Tanpa `intl`, CodeIgniter 4 berhenti
> berjalan dan menampilkan pesan *"The framework needs the following extension(s)
> installed and loaded: intl"* dengan status 503. Setelah mengubah `php.ini`,
> **restart Apache** karena `php.ini` hanya dibaca sekali saat Apache mulai.

Pemeriksaan cepat lewat Command Prompt:

```bat
php -m | findstr /I "intl mbstring mysqli"
```

---

## 2. Cara Instalasi

### Langkah 1 — Salin Proyek ke Folder `htdocs`

Letak proyek pada mesin ini adalah `C:\xampp\htdocs\SISTEM_SIKAS-LIA`. Bila
DocumentRoot Apache menunjuk ke folder lain, buat *junction* supaya hanya satu
salinan proyek yang dipakai:

```bat
mklink /J "C:\Users\User\xampp\htdocs\SISTEM_SIKAS-LIA" "C:\xampp\htdocs\SISTEM_SIKAS-LIA"
```

### Langkah 2 — Impor Basis Data

Buka `http://localhost/phpmyadmin`, pilih tab **Import**, lalu pilih berkas
`database.sql` yang berada di akar proyek. Basis data `sikaslia` beserta data awal
(4 kategori, 19 produk, konfigurasi usaha) akan dibuat otomatis.

### Langkah 3 — Sesuaikan `.env`

Berkas `.env` pada akar proyek sudah disesuaikan untuk XAMPP. Pastikan nilai
`app.baseURL` sama dengan alamat akses aplikasi:

```ini
app.baseURL = 'http://localhost/SISTEM_SIKAS-LIA/'
```

Bagian database memakai user `root` tanpa kata sandi (standar XAMPP).

### Langkah 4 — Restart Apache, lalu Buka Aplikasi

```bat
http://localhost/SISTEM_SIKAS-LIA/
```

### Akun Bawaan

| Peran | Username | Kata Sandi |
|---|---|---|
| Admin | `admin` | `admin123` |
| Kasir | `kasir` | `kasir123` |

Ganti kata sandi bawaan melalui menu **Ganti Kata Sandi** sebelum sistem dipakai
sungguhan.

---

## 3. Daftar Modul

| Kode | Modul | Rute Utama |
|---|---|---|
| MOD-01 | Autentikasi & Pengguna | `/login`, `/logout`, `/ganti-password` |
| MOD-02 | Dashboard & Ringkasan Cepat | `/dashboard` |
| MOD-03 | Master Data Produk & Kategori | `/produk`, `/kategori` |
| MOD-04 | Transaksi Kasir (POS) | `/kasir` |
| MOD-05 | Cetak Struk | `/struk/{id}` |
| MOD-06 | Manajemen Stok | `/stok`, `/stok/riwayat` |
| MOD-07 | Laporan Keuangan | `/laporan`, `/laporan/cetak` |

Pendukung: `/pengaturan` untuk identitas usaha dan konfigurasi QRIS.

### Alur transaksi kasir

1. Kasir memilih produk dari katalog, barang masuk ke keranjang.
2. Kasir memilih metode pembayaran **Tunai** atau **QRIS**.
3. Untuk tunai, sistem menghitung kembalian dan menolak pembayaran bila uang
   diterima lebih kecil dari total belanja.
4. Setelah pembayaran dikonfirmasi, sistem dalam satu transaksi basis data:
   membuat nomor faktur `TRX-YYYYMMDD-XXXX`, menyimpan detail penjualan,
   **memotong stok produk**, dan mencatat riwayat stok.
5. Kasir mencetak struk dan dapat melihat rincian transaksi.

### Perhitungan keuangan

- Omset = jumlah seluruh subtotal penjualan.
- HPP = jumlah `harga_modal × jumlah` saat transaksi dicatat.
- Laba bersih = omset − HPP.
- Laporan menampilkan rincian terpisah antara **uang diterima tunai** (cocok
  dengan uang fisik di laci) dan **saldo QRIS** (cocok dengan mutasi bank/e-wallet).

---

## 4. Struktur Proyek

```
SISTEM_SIKAS-LIA/
├── app/
│   ├── Controllers/     Auth, Dashboard, Kategori, Produk, Kasir, Stok,
│   │                    Laporan, Pengaturan
│   ├── Models/          User, Kategori, Produk, Transaksi, DetailTransaksi,
│   │                    RiwayatStok, Pengaturan
│   ├── Views/           auth, dashboard, produk, kategori, kasir, stok,
│   │                    laporan, pengaturan, partials
│   ├── Filters/         AuthFilter
│   ├── Helpers/         sikaslia_helper.php
│   └── Config/          Routes, Filters, App, Database, Honeypot, ...
├── assets/
│   ├── css/             sikaslia.css, struk.css, laporan-print.css
│   ├── js/              sikaslia.js
│   ├── img/produk/      foto produk (eksekusi skrip dimatikan)
│   └── uploads/qris/    gambar QRIS (eksekusi skrip dimatikan)
├── system/              CodeIgniter 4
├── writable/            cache, logs, session
├── .env                 konfigurasi aplikasi
├── .htaccess            aturan rewrite dan pengaman folder
├── database.sql         struktur basis data + data awal
└── index.php            front controller
```

---

## 5. Pengamanan

- Kata sandi disimpan dengan `password_hash()` (bcrypt) dan diperiksa dengan
  `password_verify()`.
- Setiap form POST dilindungi token **CSRF** dan filter **honeypot**.
- Seluruh modul kecuali `/struk/{id}` berada di balik `AuthFilter`.
- Folder `app/`, `system/`, dan `writable/` dilindungi `.htaccess` sehingga tidak
  dapat diakses langsung dari browser.
- Unggahan foto produk dan gambar QRIS dibatasi pada format JPG, PNG, dan WEBP
  maksimal 1 MB, serta foldernya dinonaktifkan untuk eksekusi skrip.
- `<?=` pada view selalu dibungkus `esc()` untuk mencegah Cross-Site Scripting.

---

## 6. Catatan dan Batasan

- Autentikasi bersifat satu tingkat: kolom `role` (`admin` / `kasir`) disimpan dan
  ditampilkan, namun seluruh pengguna yang berhasil login memiliki akses ke
  seluruh modul.
- Nilai uang memakai tipe `DECIMAL(12,2)` sehingga tidak terkena galat pembulatan
  floating point.
- Stok hanya ditambah melalui menu kulakan. Koreksi stok akibat barang rusak atau
  selisih opname belum disediakan di dalam aplikasi.
