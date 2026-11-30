<?php

/**
 * Helper SikasLia
 *
 * Berisi fungsi-fungsi bantu yang dipakai bersama oleh seluruh modul:
 * format Rupiah, tanggal Indonesia, nomor faktur, dan status stok.
 */

if (! function_exists('rp')) {
    /**
     * Format angka menjadi Rupiah, contoh: 12500 -> "Rp 12.500"
     */
    function rp($angka = 0)
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('rp_angka')) {
    /**
     * Format angka ke Rupiah tanpa simbol "Rp", contoh: 12500 -> "12.500"
     */
    function rp_angka($angka = 0)
    {
        return number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('tanggal_indonesia')) {
    /**
     * Ubah tanggal Y-m-d H:i:s menjadi format Indonesia
     * Bila tanggal kosong, memakai waktu saat ini.
     */
    function tanggal_indonesia($tanggal = null, $denganWaktu = true)
    {
        if (empty($tanggal)) {
            $tanggal = date('Y-m-d H:i:s');
        }

        $timestamp = strtotime($tanggal);
        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];

        $hasil = date('j', $timestamp) . ' ' . $bulan[(int) date('n', $timestamp)] . ' ' . date('Y', $timestamp);

        if ($denganWaktu) {
            $hasil .= ' ' . date('H:i', $timestamp) . ' WIB';
        }

        return $hasil;
    }
}

if (! function_exists('hari_indonesia')) {
    /**
     * Ubah tanggal Y-m-d menjadi nama hari + tanggal Indonesia
     */
    function hari_indonesia($tanggal = null)
    {
        $timestamp = $tanggal ? strtotime($tanggal) : time();
        $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        return $hari[(int) date('w', $timestamp)] . ', ' . tanggal_indonesia($tanggal, false);
    }
}

if (! function_exists('bulan_indonesia')) {
    /**
     * Ubah Y-m menjadi nama bulan Indonesia
     */
    function bulan_indonesia($periode)
    {
        $timestamp = strtotime($periode . '-01');
        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];

        return $bulan[(int) date('n', $timestamp)] . ' ' . date('Y', $timestamp);
    }
}

if (! function_exists('no_faktur_baru')) {
    /**
     * Membuat nomor faktur transaksi baru, contoh: TRX-20261003-0007
     */
    function no_faktur_baru($id_transaksi)
    {
        return 'TRX-' . date('Ymd') . '-' . str_pad((string) $id_transaksi, 4, '0', STR_PAD_LEFT);
    }
}

if (! function_exists('status_stok')) {
    /**
     * Menentukan kondisi stok barang:
     * - 'habis'  : stok = 0
     * - 'menipis': stok > 0 dan <= 5
     * - 'aman'   : stok > 5
     */
    function status_stok($stok)
    {
        $stok = (int) $stok;

        if ($stok <= 0) {
            return 'habis';
        }

        if ($stok <= 5) {
            return 'menipis';
        }

        return 'aman';
    }
}

if (! function_exists('label_metode_bayar')) {
    /**
     * Mengubah kode metode pembayaran menjadi label yang mudah dibaca
     */
    function label_metode_bayar($kode)
    {
        return $kode === 'qris' ? 'QRIS' : 'Tunai';
    }
}

if (! function_exists('label_tipe_pesanan')) {
    /**
     * Mengubah kode tipe pesanan menjadi label yang mudah dibaca
     */
    function label_tipe_pesanan($kode)
    {
        return $kode === 'bungkus' ? 'Bungkus' : 'Makan di Tempat';
    }
}

if (! function_exists('tujuh_hari_terakhir')) {
    /**
     * Daftar 7 hari terakhir untuk laporan grafik dashboard (MOD-02)
     *
     * @return list<array{tanggal: string, label: string}>
     */
    function tujuh_hari_terakhir()
    {
        $hasil = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal   = date('Y-m-d', strtotime("-{$i} days"));
            $hasil[] = [
                'tanggal' => $tanggal,
                'label'   => date('d/m', strtotime($tanggal)),
            ];
        }

        return $hasil;
    }
}

if (! function_exists('salam_waktu')) {
    /**
     * Menghasilkan salam berdasarkan jam:
     * 04:00 - 10:59 => Selamat pagi
     * 11:00 - 14:59 => Selamat siang
     * 15:00 - 17:59 => Selamat sore
     * 18:00 - 03:59 => Selamat malam
     */
    function salam_waktu($jam = null)
    {
        $jam = $jam !== null ? (int) $jam : (int) date('H');

        if ($jam >= 4 && $jam < 11) {
            return 'Selamat pagi';
        }
        if ($jam >= 11 && $jam < 15) {
            return 'Selamat siang';
        }
        if ($jam >= 15 && $jam < 18) {
            return 'Selamat sore';
        }
        return 'Selamat malam';
    }
}

if (! function_exists('renderKategoriIcon')) {
    /**
     * Render SVG icon sesuai nama kategori
     */
    function renderKategoriIcon(string $nama): string
    {
        $namaLower = strtolower(trim($nama));

        if (str_contains($namaLower, 'goreng')) {
            return '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">'
                 . '<path d="M12 2c1.2 2.8 4 5.3 4 9a6 6 0 1 1-10 0c0-3.7 2.8-6.2 4-9z"></path>'
                 . '<path d="M9.5 13.5a2.5 2.5 0 0 0 5 0c0-1.5-1-2.5-2.5-3.5-1.5 1-2.5 2-2.5 3.5z"></path>'
                 . '</svg>';
        }

        if (str_contains($namaLower, 'renceng') || str_contains($namaLower, 'snack') || str_contains($namaLower, 'jajan')) {
            return '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">'
                 . '<path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>'
                 . '<line x1="3" y1="6" x2="21" y2="6"></line>'
                 . '<path d="M16 10a4 4 0 0 1-8 0"></path>'
                 . '</svg>';
        }

        if (str_contains($namaLower, 'minum') || str_contains($namaLower, 'teh') || str_contains($namaLower, 'kopi') || str_contains($namaLower, 'drink') || str_contains($namaLower, 'jus') || str_contains($namaLower, 'air')) {
            return '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">'
                 . '<path d="M5 8h14l-1.5 11.5a2 2 0 0 1-2 1.5H8.5a2 2 0 0 1-2-1.5L5 8z"></path>'
                 . '<path d="M4 8h16"></path>'
                 . '<path d="M15 2l-3 6"></path>'
                 . '</svg>';
        }

        return '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">'
             . '<path d="M12 4v2"></path>'
             . '<path d="M4 18h16"></path>'
             . '<path d="M4 18a8 8 0 0 1 16 0"></path>'
             . '<circle cx="12" cy="4" r="1"></circle>'
             . '</svg>';
    }
}

if (! function_exists('url_foto_produk')) {
    /**
     * Mengembalikan URL foto produk baik yang tersimpan di Supabase Storage (URL penuh)
     * maupun yang masih berada di folder lokal assets/img/produk/.
     */
    function url_foto_produk(?string $foto): string
    {
        if ($foto === null || $foto === '') {
            return '';
        }

        if (str_starts_with($foto, 'http://') || str_starts_with($foto, 'https://')) {
            return $foto;
        }

        return base_url('assets/img/produk/' . $foto);
    }
}

if (! function_exists('url_gambar_qris')) {
    /**
     * Mengembalikan URL gambar QRIS baik yang tersimpan di Supabase Storage (URL penuh)
     * maupun yang masih berada di folder lokal assets/uploads/qris/.
     */
    function url_gambar_qris(?string $gambar): string
    {
        if ($gambar === null || $gambar === '') {
            return '';
        }

        if (str_starts_with($gambar, 'http://') || str_starts_with($gambar, 'https://')) {
            return $gambar;
        }

        return base_url('assets/uploads/qris/' . $gambar);
    }
}
