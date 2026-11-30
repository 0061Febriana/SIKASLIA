-- =====================================================================
-- SIKASLIA - SUPABASE (POSTGRESQL) SCHEMA & INITIAL DATA
-- Sistem Kasir Berbasis Web untuk UMKM Makanan Ringan
-- =====================================================================

-- Hapus tabel lama jika sudah ada (urut sesuai dependensi FK)
DROP TABLE IF EXISTS riwayat_stok CASCADE;
DROP TABLE IF EXISTS detail_transaksi CASCADE;
DROP TABLE IF EXISTS transaksi CASCADE;
DROP TABLE IF EXISTS produk CASCADE;
DROP TABLE IF EXISTS kategori CASCADE;
DROP TABLE IF EXISTS pengaturan CASCADE;
DROP TABLE IF EXISTS users CASCADE;

-- Hapus tipe enum lama jika ada
DROP TYPE IF EXISTS user_role CASCADE;
DROP TYPE IF EXISTS payment_method CASCADE;
DROP TYPE IF EXISTS stock_type CASCADE;

-- Buat tipe enum
CREATE TYPE user_role AS ENUM ('admin', 'kasir');
CREATE TYPE payment_method AS ENUM ('tunai', 'qris');
CREATE TYPE stock_type AS ENUM ('masuk', 'keluar');

-- Fungsi trigger otomatis untuk memperbarui updated_at
CREATE OR REPLACE FUNCTION update_updated_at_column()
RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = NOW();
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

-- =====================================================================
-- TABEL 1 : users (MOD-01 Autentikasi & Pengguna)
-- =====================================================================
CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role user_role NOT NULL DEFAULT 'kasir',
    created_at TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT NOW()
);

CREATE TRIGGER trg_users_updated_at
BEFORE UPDATE ON users
FOR EACH ROW
EXECUTE FUNCTION update_updated_at_column();

-- =====================================================================
-- TABEL 2 : kategori (MOD-03 Master Data)
-- =====================================================================
CREATE TABLE kategori (
    id SERIAL PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL UNIQUE,
    keterangan VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT NOW()
);

-- =====================================================================
-- TABEL 3 : produk (MOD-03 Master Data, MOD-04 Kasir, MOD-06 Stok)
-- =====================================================================
CREATE TABLE produk (
    id SERIAL PRIMARY KEY,
    kategori_id INT NOT NULL REFERENCES kategori(id) ON DELETE CASCADE ON UPDATE CASCADE,
    kode_produk VARCHAR(50) NOT NULL UNIQUE,
    nama_produk VARCHAR(150) NOT NULL,
    harga_modal NUMERIC(12,2) NOT NULL DEFAULT 0.00,
    harga_jual NUMERIC(12,2) NOT NULL DEFAULT 0.00,
    stok INT NOT NULL DEFAULT 0,
    satuan VARCHAR(20) NOT NULL DEFAULT 'pcs',
    foto VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT NOW()
);

CREATE TRIGGER trg_produk_updated_at
BEFORE UPDATE ON produk
FOR EACH ROW
EXECUTE FUNCTION update_updated_at_column();

-- =====================================================================
-- TABEL 4 : transaksi (MOD-04 Transaksi Kasir, MOD-07 Laporan)
-- =====================================================================
CREATE TABLE transaksi (
    id SERIAL PRIMARY KEY,
    no_faktur VARCHAR(50) NOT NULL UNIQUE,
    tanggal TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT NOW(),
    user_id INT NOT NULL REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    total_item INT NOT NULL DEFAULT 0,
    total_modal NUMERIC(12,2) NOT NULL DEFAULT 0.00,
    total_bayar NUMERIC(12,2) NOT NULL DEFAULT 0.00,
    laba_bersih NUMERIC(12,2) NOT NULL DEFAULT 0.00,
    metode_pembayaran payment_method NOT NULL DEFAULT 'tunai',
    jumlah_uang NUMERIC(12,2) NOT NULL DEFAULT 0.00,
    kembalian NUMERIC(12,2) NOT NULL DEFAULT 0.00,
    catatan VARCHAR(255) DEFAULT NULL
);

CREATE INDEX idx_transaksi_tanggal ON transaksi(tanggal);
CREATE INDEX idx_transaksi_user_id ON transaksi(user_id);

-- =====================================================================
-- TABEL 5 : detail_transaksi (MOD-05 Struk, MOD-07 Laporan)
-- =====================================================================
CREATE TABLE detail_transaksi (
    id SERIAL PRIMARY KEY,
    transaksi_id INT NOT NULL REFERENCES transaksi(id) ON DELETE CASCADE ON UPDATE CASCADE,
    produk_id INT NOT NULL REFERENCES produk(id) ON DELETE CASCADE ON UPDATE CASCADE,
    nama_produk VARCHAR(150) NOT NULL,
    harga_modal NUMERIC(12,2) NOT NULL DEFAULT 0.00,
    harga_jual NUMERIC(12,2) NOT NULL DEFAULT 0.00,
    jumlah INT NOT NULL DEFAULT 1,
    subtotal NUMERIC(12,2) NOT NULL DEFAULT 0.00,
    laba NUMERIC(12,2) NOT NULL DEFAULT 0.00
);

CREATE INDEX idx_detail_transaksi_id ON detail_transaksi(transaksi_id);
CREATE INDEX idx_detail_produk_id ON detail_transaksi(produk_id);

-- =====================================================================
-- TABEL 6 : riwayat_stok (MOD-06 Manajemen Stok)
-- =====================================================================
CREATE TABLE riwayat_stok (
    id SERIAL PRIMARY KEY,
    produk_id INT NOT NULL REFERENCES produk(id) ON DELETE CASCADE ON UPDATE CASCADE,
    user_id INT NOT NULL REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    jenis stock_type NOT NULL,
    jumlah INT NOT NULL,
    keterangan VARCHAR(255) DEFAULT NULL,
    tanggal TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT NOW()
);

CREATE INDEX idx_riwayat_produk_id ON riwayat_stok(produk_id);
CREATE INDEX idx_riwayat_user_id ON riwayat_stok(user_id);

-- =====================================================================
-- TABEL 7 : pengaturan (Identitas usaha & Konfigurasi QRIS)
-- =====================================================================
CREATE TABLE pengaturan (
    id SERIAL PRIMARY KEY,
    nama_setting VARCHAR(50) NOT NULL UNIQUE,
    nilai TEXT DEFAULT NULL
);

-- =====================================================================
-- TABEL 8 : transaksi_disimpan (MOD-04 Transaksi Disimpan / Tahan Kasir)
-- =====================================================================
CREATE TABLE transaksi_disimpan (
    id SERIAL PRIMARY KEY,
    kode_hold VARCHAR(50) NOT NULL UNIQUE,
    tanggal TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT NOW(),
    user_id INT NOT NULL REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    nama_pelanggan VARCHAR(100) DEFAULT NULL,
    tipe_pesanan VARCHAR(50) NOT NULL DEFAULT 'makan_di_tempat',
    total_item INT NOT NULL DEFAULT 0,
    total_bayar NUMERIC(12,2) NOT NULL DEFAULT 0.00,
    catatan VARCHAR(255) DEFAULT NULL,
    items_json TEXT NOT NULL,
    created_at TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT NOW()
);

CREATE INDEX idx_transaksi_disimpan_user ON transaksi_disimpan(user_id);
CREATE INDEX idx_transaksi_disimpan_tanggal ON transaksi_disimpan(tanggal);

-- =====================================================================
-- DATA AWAL (SEED)
-- =====================================================================

-- 1. Pengguna bawaan (admin / admin123  &  kasir / kasir123)
INSERT INTO users (username, password, nama_lengkap, role) VALUES
('admin', '$2y$10$sfsfy6ZZFt6wl4C20NZ4aumr.NCxe.7ZZnAdWtj2.ivgikr8ElzAW', 'Pemilik Warung', 'admin'),
('kasir', '$2y$10$7ANArM.wNdG5bL6smQf0ieRKJf4JbfX2h4GmVp6mYd2NASp4EFtwO', 'Kasir Warung', 'kasir');

SELECT setval('users_id_seq', (SELECT MAX(id) FROM users));

-- 2. Kategori
INSERT INTO kategori (id, nama_kategori, keterangan) VALUES
(1, 'Gorengan', 'Gorengan hangat dan renyah produksi harian'),
(2, 'Jajanan Renceng', 'Snack kemasan untuk anak-anak'),
(3, 'Minuman', 'Minuman dingin dan hangat'),
(4, 'Makanan', 'Makanan siap saji dan hidangan ringan');

SELECT setval('kategori_id_seq', (SELECT MAX(id) FROM kategori));

-- 3. Produk
INSERT INTO produk (kategori_id, kode_produk, nama_produk, harga_modal, harga_jual, stok, satuan) VALUES
(1, 'GOR-001', 'Chikuwa',            2000.00,  3000.00,  24, 'pcs'),
(1, 'GOR-002', 'Dumpling',          1500.00,  2500.00,  24, 'pcs'),
(1, 'GOR-003', 'Bakso',              200.00,   500.00,  24, 'pcs'),
(1, 'GOR-004', 'Otk-otak',           200.00,   500.00,  24, 'pcs'),
(1, 'GOR-005', 'Sosis',              500.00,  1000.00,  24, 'pcs'),
(1, 'GOR-006', 'Bintang',            200.00,   500.00,  24, 'pcs'),
(2, 'RCN-001', 'Makaroni Pedas',        1500.00, 2500.00,  25, 'bungkus'),
(2, 'RCN-002', 'Keripik Kaca Pedas',    1800.00, 3000.00,  20, 'bungkus'),
(2, 'RCN-003', 'Chiki Renceng',         1600.00, 2000.00,   4, 'bungkus'),
(2, 'RCN-004', 'Biskuit Cokelat',       1500.00, 2000.00,  15, 'bungkus'),
(2, 'RCN-005', 'Permen Yupi',            400.00,  1000.00,  50, 'pcs'),
(3, 'MNM-001', 'Es Teh Manis',          1200.00,  3000.00,  60, 'cup'),
(3, 'MNM-002', 'Kopi Hitam Panas',      1500.00,  3000.00,  40, 'cangkir'),
(3, 'MNM-003', 'Air Mineral 600 ml',    2200.00,  3500.00,  24, 'botol');

-- Produk tambahan kategori Makanan
INSERT INTO produk (kategori_id, kode_produk, nama_produk, harga_modal, harga_jual, stok, satuan) VALUES
(4, 'MAK-001', 'Nasi Goreng',          5000.00,  8000.00,  30, 'porsi'),
(4, 'MAK-002', 'Mie Goreng',           4000.00,  7000.00,  25, 'porsi'),
(4, 'MAK-003', 'Bakso',               6000.00, 10000.00,  20, 'porsi'),
(4, 'MAK-004', 'Soto Ayam',           5500.00,  9000.00,  15, 'porsi'),
(4, 'MAK-005', 'Gado-gado',           4500.00,  8000.00,  18, 'porsi');

SELECT setval('produk_id_seq', (SELECT MAX(id) FROM produk));

-- 4. Pengaturan
INSERT INTO pengaturan (nama_setting, nilai) VALUES
('nama_usaha',         'Warung Makanan Ringan'),
('nama_pemilik',       'Pemilik Warung'),
('alamat_usaha',       'Kalimojosari, Pekalongan'),
('telepon_usaha',      '08xx-xxxx-xxxx'),
('qris_nmid',          '-'),
('qris_nama_merchant', '-'),
('qris_gambar',        '');

SELECT setval('pengaturan_id_seq', (SELECT MAX(id) FROM pengaturan));
