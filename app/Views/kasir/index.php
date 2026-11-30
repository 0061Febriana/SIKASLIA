<?php
/**
 * MOD-04 Transaksi Kasir (Point of Sale)
 *
 * Katalog menu interaktif, keranjang belanja, pembayaran Tunai & QRIS.
 */
echo view('partials/header', ['title' => $title, 'menuAktif' => 'kasir', 'pengaturan' => $pengaturan]);
?>

<?php if (!empty($hold_items)): ?>
<input type="hidden" id="holdItemsData" value="<?= esc($hold_items) ?>">
<input type="hidden" id="holdTipePesanan" value="<?= esc($hold_tipe ?? 'makan_di_tempat') ?>">
<input type="hidden" id="holdCatatan" value="<?= esc($hold_catatan ?? '') ?>">
<?php endif; ?>

<form action="<?= base_url('kasir/proses') ?>" method="post" id="formTransaksi">
    <?= csrf_field() ?>
    <?= view('partials/honeypot') ?>

    <!-- Multi-Step Progress Tracker Khusus Layar Mobile / Android -->
    <div class="pos-mobile-stepper" id="posMobileStepper">
        <button type="button" class="mobile-step-btn active" data-step="1" id="stepBtn1">
            <span class="step-num">1</span>
            <span class="step-txt">Pilih Menu</span>
        </button>
        <div class="mobile-step-divider"></div>
        <button type="button" class="mobile-step-btn" data-step="2" id="stepBtn2">
            <span class="step-num">2</span>
            <span class="step-txt">Keranjang</span>
            <span class="step-badge hidden" id="mobileCartBadge">0</span>
        </button>
        <div class="mobile-step-divider"></div>
        <button type="button" class="mobile-step-btn" data-step="3" id="stepBtn3">
            <span class="step-num">3</span>
            <span class="step-txt">Pembayaran</span>
        </button>
    </div>

    <div class="pos-layout mobile-step-1" id="posLayout">
        <!-- ================= KATALOG PRODUK ================= -->
        <section class="pos-catalog">
            <div class="card">
                <div class="card-header card-header-flex">
                    <div>
                        <h3>Katalog Menu</h3>
                    </div>
                    <div class="filter-form">
                        <input type="search" id="cariProduk" class="form-control" placeholder="Cari menu...">
                        <input type="hidden" id="filterKategori" value="">
                    </div>
                </div>

                <!-- Deretan Button Kategori Berbentuk Persegi -->
                <div class="category-strip-wrapper">
                    <div class="category-grid" id="categoryGrid">
                        <button type="button" class="category-btn active" data-kategori="" title="Semua Produk">
                            <span class="category-icon">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                                    <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                                    <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                                    <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                                </svg>
                            </span>
                            <span class="category-name">Semua Produk</span>
                        </button>
                        <?php foreach ($kategori as $item) : ?>
                            <button type="button" class="category-btn" data-kategori="<?= (int) $item['id'] ?>" title="<?= esc($item['nama_kategori']) ?>">
                                <span class="category-icon">
                                    <?= renderKategoriIcon($item['nama_kategori']) ?>
                                </span>
                                <span class="category-name"><?= esc($item['nama_kategori']) ?></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="card-body catalog-body">
                    <div class="catalog-scroll">
                    <div class="catalog-grid" id="katalogGrid">
                        <?php foreach ($produk as $item) : ?>
                            <?php $isHabis = ((int) $item['stok']) <= 0; ?>
                            <button type="button"
                                    class="product-card <?= $isHabis ? 'out-of-stock' : '' ?>"
                                    data-id="<?= (int) $item['id'] ?>"
                                    data-nama="<?= esc($item['nama_produk']) ?>"
                                    data-harga="<?= (float) $item['harga_jual'] ?>"
                                    data-stok="<?= (int) $item['stok'] ?>"
                                    data-satuan="<?= esc($item['satuan']) ?>"
                                    data-kategori="<?= (int) $item['kategori_id'] ?>"
                                    data-nama-kategori="<?= esc($item['nama_kategori']) ?>"
                                    data-variasi="<?= esc($item['variasi'] ?? '') ?>"
                                    <?= $isHabis ? 'disabled aria-disabled="true" tabindex="-1"' : '' ?>
                                    title="<?= $isHabis ? esc($item['nama_produk']) . ' — Stok habis' : esc($item['nama_produk']) ?>">
                                <span class="stock-badge-out">Habis</span>
                                <?php if (! empty($item['variasi'])) : ?>
                                    <span class="stock-badge-variasi">Variasi</span>
                                <?php endif; ?>
                                <div class="product-img-wrap">
                                    <?php if (! empty($item['foto'])) : ?>
                                        <img src="<?= base_url('assets/img/produk/' . $item['foto']) ?>" alt="<?= esc($item['nama_produk']) ?>">
                                    <?php else : ?>
                                        <span class="product-thumb"><?= esc(mb_strtoupper(mb_substr($item['nama_produk'], 0, 2))) ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="product-info">
                                    <span class="product-name"><?= esc($item['nama_produk']) ?></span>
                                    <span class="product-price"><?= rp($item['harga_jual']) ?></span>
                                    <span class="product-meta"><?= $isHabis ? 'Stok habis' : 'Stok ' . (int) $item['stok'] . ' ' . esc($item['satuan']) ?></span>
                                </div>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <div class="empty-state hidden" id="katalogKosong">
                        <p>Menu tidak ditemukan.</p>
                    </div>
                    </div><!-- /.catalog-scroll -->
                </div><!-- /.catalog-body -->
            </div>

            <!-- Floating Action Bar Mobile saat kasir memilih menu -->
            <div class="pos-mobile-floating-bar hidden" id="posMobileFloatingBar">
                <div class="mobile-floating-info">
                    <span class="mobile-floating-count" id="floatingCartCount">0 Menu</span>
                    <span class="mobile-floating-dot">&bull;</span>
                    <strong class="mobile-floating-total" id="floatingCartTotal">Rp 0</strong>
                </div>
                <button type="button" class="btn btn-primary btn-sm mobile-floating-btn" id="btnGoToCart">
                    <span>Lihat Keranjang</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </button>
            </div>
        </section>

        <!-- ================= 2. KERANJANG BELANJA ================= -->
        <section class="pos-cart">
            <div class="card">
                <div class="card-header card-header-flex cart-header">
                    <div>
                        <h3>Keranjang Belanja</h3>
                        <small>Daftar pesanan aktif</small>
                    </div>
                    <div class="cart-header-actions">
                        <a href="<?= base_url('transaksi-disimpan') ?>"
                           class="cart-hold-badge <?= (($jumlah_disimpan ?? 0) > 0) ? '' : 'hidden' ?>"
                           id="cartHoldBadge"
                           title="Ada <?= (int)($jumlah_disimpan ?? 0) ?> transaksi yang ditangguhkan — Klik untuk membuka">
                            <span class="hold-dot-pulse"></span>
                            <span class="cart-hold-text"><strong id="cartHoldCount"><?= (int)($jumlah_disimpan ?? 0) ?></strong> Disimpan</span>
                            <span class="cart-hold-arrow">&rarr;</span>
                        </a>
                        <button type="button" class="btn btn-sm btn-outline btn-danger" id="btnKosongkan" title="Kosongkan keranjang">Kosongkan</button>
                    </div>
                </div>

                <div class="card-body cart-body">
                    <div class="cart-list" id="cartList">
                        <div class="empty-state" id="cartKosong">
                            <p>Keranjang masih kosong.</p>
                            <small>Pilih menu pada katalog untuk memulai transaksi.</small>
                        </div>
                    </div>

                    <div id="inputKeranjang"></div>
                </div>

                <!-- Tombol Navigasi Mobile Step 2 -->
                <div class="pos-mobile-nav-buttons">
                    <button type="button" class="btn btn-outline btn-secondary" id="btnBackToMenu">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                        <span>Tambah Menu</span>
                    </button>
                    <button type="button" class="btn btn-primary" id="btnGoToPayment">
                        <span>Lanjut Bayar</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
        </section>

        <!-- ================= 3. TOTAL BAYAR & PEMBAYARAN ================= -->
        <aside class="pos-payment">
            <div class="card">
                <div class="card-header">
                    <h3>Total Bayar & Pembayaran</h3>
                    <small>Selesaikan transaksi & pilih metode bayar</small>
                </div>

                <div class="card-body payment-card-body">
                    <!-- Tombol Navigasi Kembali Mobile Step 3 -->
                    <div class="pos-mobile-payment-back">
                        <button type="button" class="btn btn-sm btn-outline btn-secondary" id="btnBackToCart">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                            <span>Kembali ke Keranjang</span>
                        </button>
                    </div>

                    <!-- Ringkasan Total Item & Subtotal (Disatukan dengan Total Bayar & Pembayaran Saja) -->
                    <div class="payment-order-summary">
                        <div class="payment-summary-row">
                            <span class="payment-summary-label">Total Item</span>
                            <strong class="payment-summary-val" id="totalItem">0 pcs</strong>
                        </div>
                        <div class="payment-summary-row">
                            <span class="payment-summary-label">Subtotal</span>
                            <strong class="payment-summary-val text-primary" id="subtotalKeranjang">Rp 0</strong>
                        </div>
                    </div>

                    <!-- Banner Total Tagihan -->
                    <div class="payment-total-banner">
                        <span class="payment-total-label">TOTAL TAGIHAN</span>
                        <strong id="totalBayar" class="payment-total-value">Rp 0</strong>
                    </div>

                    <div class="form-group">
                        <label>Tipe Pesanan</label>
                        <div class="payment-methods">
                            <label class="radio-card">
                                <input type="radio" name="tipe_pesanan" value="makan_di_tempat" checked>
                                <span>Makan di Tempat</span>
                            </label>
                            <label class="radio-card">
                                <input type="radio" name="tipe_pesanan" value="bungkus">
                                <span>Bungkus</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Metode Pembayaran</label>
                        <div class="payment-methods">
                            <label class="radio-card">
                                <input type="radio" name="metode_pembayaran" value="tunai" checked>
                                <span>Tunai</span>
                            </label>
                            <label class="radio-card">
                                <input type="radio" name="metode_pembayaran" value="qris">
                                <span>QRIS</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group" id="wrapTunai">
                        <label for="jumlah_uang">Uang Diterima</label>
                        <input type="number" id="jumlah_uang" name="jumlah_uang" class="form-control"
                               min="0" step="1" value="0">
                        <div class="kembalian-box">
                            <span>Perkiraan Kembalian</span>
                            <strong id="perkiraanKembalian">Rp 0</strong>
                        </div>
                        <div class="quick-cash" id="quickCash"></div>
                    </div>

                    <div class="form-group hidden" id="wrapQris">
                        <div class="info-box">
                            <p>
                                Pembayaran QRIS diproses setelah transaksi disimpan. Sistem menampilkan
                                QR Code warung dan nominal tagihan untuk discantum pembeli.
                            </p>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="catatan">Catatan (opsional)</label>
                        <input type="text" id="catatan" name="catatan" class="form-control"
                               placeholder="Contoh: pesanan dibungkus">
                    </div>

                    <div class="cart-action-buttons">
                        <button type="button" class="btn btn-hold-order" id="btnSimpanHold" title="Tunda transaksi sementara dan layani pembeli lain">
                            <span class="btn-action-icon">&#128203;</span>
                            <span class="btn-action-text">Simpan Transaksi</span>
                        </button>
                        <button type="submit" class="btn btn-pay-order" id="btnProses" title="Selesaikan transaksi dan proses pembayaran">
                            <span class="btn-action-icon">&#10003;</span>
                            <span class="btn-action-text">Proses Pembayaran</span>
                        </button>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</form>

<!-- Dropdown Pemilihan Variasi Produk -->
<div id="dropdownVariasiBackdrop" class="dropdown-variasi-backdrop" style="display:none;"></div>
<div id="dropdownVariasi" class="dropdown-variasi-popover" style="display:none;" role="dialog" aria-modal="true" aria-labelledby="dropdownVariasiNama">
    <div class="dropdown-variasi-header">
        <div class="dropdown-variasi-info">
            <span class="dropdown-variasi-title" id="dropdownVariasiNama">Pilih Variasi</span>
            <small class="dropdown-variasi-sub" id="dropdownVariasiHarga">Rp 0</small>
        </div>
        <button type="button" class="dropdown-variasi-close" id="btnTutupDropdownVariasi" aria-label="Tutup">&times;</button>
    </div>
    <div class="dropdown-variasi-body">
        <p class="variasi-instruction">Silakan pilih variasi menu:</p>
        <div class="dropdown-variasi-list" id="dropdownVariasiList">
            <!-- Pilihan variasi akan di-generate via JavaScript -->
        </div>
    </div>
</div>

<?= view('partials/footer') ?>
