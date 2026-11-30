<?php
/**
 * MOD-05 Cetak Struk / Nota Transaksi
 *
 * Halaman khusus cetak (lebar 58 mm untuk printer thermal).
 * Dipanggil melalui window.open() lalu window.print().
 *
 * @var array $transaksi
 * @var array $pengaturan
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk <?= esc($transaksi['no_faktur']) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/struk.css') ?>">
</head>
<body>
<div class="struk" id="struk">
    <div class="struk-head">
        <h1><?= esc($pengaturan['nama_usaha']) ?></h1>
        <p><?= nl2br(esc($pengaturan['alamat_usaha'])) ?></p>
    </div>

    <div class="struk-info">
        <table class="struk-info-table">
            <tr>
                <td class="info-label">No. Faktur</td>
                <td class="info-colon">:</td>
                <td class="info-value"><?= esc($transaksi['no_faktur']) ?></td>
            </tr>
            <tr>
                <td class="info-label">Tanggal</td>
                <td class="info-colon">:</td>
                <td class="info-value" id="struk-tanggal"><?= tanggal_indonesia(date('Y-m-d H:i:s')) ?></td>
            </tr>
            <tr>
                <td class="info-label">Kasir</td>
                <td class="info-colon">:</td>
                <td class="info-value"><?= esc($transaksi['nama_lengkap']) ?></td>
            </tr>
            <tr>
                <td class="info-label">Pesanan</td>
                <td class="info-colon">:</td>
                <td class="info-value"><?= esc(label_tipe_pesanan($transaksi['tipe_pesanan'] ?? 'makan_di_tempat')) ?></td>
            </tr>
            <tr>
                <td class="info-label">Bayar</td>
                <td class="info-colon">:</td>
                <td class="info-value"><?= esc(label_metode_bayar($transaksi['metode_pembayaran'])) ?></td>
            </tr>
        </table>
    </div>

    <table class="struk-table">
        <colgroup>
            <col class="col-calc">
            <col class="col-colon">
            <col class="col-subtotal">
        </colgroup>
        <tbody>
        <?php foreach ($transaksi['detail'] as $item) : ?>
            <tr class="item-name-row">
                <td colspan="3"><?= esc($item['nama_produk']) ?></td>
            </tr>
            <tr class="item-detail-row">
                <td class="item-calc"><?= (int) $item['jumlah'] ?> X @<?= rp_angka($item['harga_jual']) ?></td>
                <td class="item-colon">:</td>
                <td class="item-subtotal"><?= rp_angka($item['subtotal']) ?></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>

    <div class="struk-total">
        <div><span>Total Item</span><span><?= (int) $transaksi['total_item'] ?></span></div>
        <div class="grand"><span>TOTAL</span><span><?= rp_angka($transaksi['total_bayar']) ?></span></div>
        <div><span>Bayar</span><span><?= rp_angka($transaksi['jumlah_uang']) ?></span></div>
        <div><span>Kembalian</span><span><?= rp_angka($transaksi['kembalian']) ?></span></div>
    </div>

    <div class="struk-foot">
        <p>Terima kasih telah berbelanja</p>
        <p>Kritik dan Saran</p>
        <p><?= esc($pengaturan['telepon_usaha']) ?></p>
    </div>
</div>

<script>
    (function () {
        function updateWaktuPrint() {
            const el = document.getElementById('struk-tanggal');
            if (el) {
                const now = new Date();
                const bulan = [
                    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                ];
                const tgl = now.getDate();
                const bln = bulan[now.getMonth()];
                const thn = now.getFullYear();
                const jam = String(now.getHours()).padStart(2, '0');
                const mnt = String(now.getMinutes()).padStart(2, '0');
                el.textContent = `${tgl} ${bln} ${thn} ${jam}:${mnt} WIB`;
            }
        }

        updateWaktuPrint();

        window.addEventListener('load', function () {
            updateWaktuPrint();
            window.print();
        });
    })();
</script>
</body>
</html>