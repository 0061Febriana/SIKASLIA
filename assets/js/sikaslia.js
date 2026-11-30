/*=============================================================
   SIKASLIA - JAVASCRIPT UTAMA
   Berisi: keranjang kasir (MOD-04), grafik batang sederhana,
   modal, konfirmasi aksi, dan cetak struk/laporan (MOD-05).
=============================================================*/

(function () {
    'use strict';

    /* ---------------------------------------------------------
       UTILITAS
    --------------------------------------------------------- */

    function rupiah(angka) {
        return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
    }

    function formatRupiah(angka) {
        return Number(angka || 0).toLocaleString('id-ID');
    }

    function qs(selector, konteks) {
        return (konteks || document).querySelector(selector);
    }

    function qsa(selector, konteks) {
        return Array.prototype.slice.call((konteks || document).querySelectorAll(selector));
    }

    /* ---------------------------------------------------------
       TANGGAL & WAKTU REAL-TIME (Live Clock)
    --------------------------------------------------------- */

    var realtimeDateEl = qs('#realtimeDate') || qs('.topbar-title small');

    function updateRealtimeDate() {
        if (! realtimeDateEl) {
            return;
        }

        var now = new Date();
        var hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        var bulan = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        var namaHari  = hari[now.getDay()];
        var tgl       = now.getDate();
        var namaBulan = bulan[now.getMonth()];
        var thn       = now.getFullYear();

        var jam   = String(now.getHours()).padStart(2, '0');
        var menit = String(now.getMinutes()).padStart(2, '0');
        var detik = String(now.getSeconds()).padStart(2, '0');

        realtimeDateEl.innerHTML = namaHari + ', ' + tgl + ' ' + namaBulan + ' ' + thn + ' &bull; ' + jam + ':' + menit + ':' + detik + ' WIB';
    }

    if (realtimeDateEl) {
        updateRealtimeDate();
        setInterval(updateRealtimeDate, 1000);
    }

    /* ---------------------------------------------------------
       SIDEBAR (tampilan mobile)
    --------------------------------------------------------- */

    var btnToggle = qs('#btnToggleSidebar');
    var sidebar   = qs('#sidebar');
    var backdrop  = qs('#sidebarBackdrop');

    if (btnToggle && sidebar) {
        btnToggle.addEventListener('click', function () {
            sidebar.classList.toggle('open');
            if (backdrop) backdrop.classList.toggle('show', sidebar.classList.contains('open'));
        });
    }
    if (backdrop) {
        backdrop.addEventListener('click', function () {
            sidebar.classList.remove('open');
            backdrop.classList.remove('show');
        });
    }
    qsa('.sidebar-nav .nav-item').forEach(function (a) {
        a.addEventListener('click', function () {
            if (window.innerWidth <= 900 && sidebar) {
                sidebar.classList.remove('open');
                if (backdrop) backdrop.classList.remove('show');
            }
        });
    });

    /* ---------------------------------------------------------
       TUTUP FLASH MESSAGE
    --------------------------------------------------------- */

    qsa('[data-dismiss]').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            var alert = tombol.closest('.alert');

            if (alert) {
                alert.remove();
            }
        });
    });

    /* ---------------------------------------------------------
       KONFIRMASI AKSI BERBAHAYA (hapus data)
    --------------------------------------------------------- */

    qsa('a[data-konfirmasi]').forEach(function (tautan) {
        tautan.addEventListener('click', function (event) {
            if (! window.confirm(tautan.getAttribute('data-konfirmasi'))) {
                event.preventDefault();
            }
        });
    });

    /* ---------------------------------------------------------
       MODAL (ubah kategori)
    --------------------------------------------------------- */

    var modal = qs('#modalKategori');

    function bukaModal() {
        if (modal) {
            modal.classList.add('show');
        }
    }

    function tutupModal() {
        if (modal) {
            modal.classList.remove('show');
        }
    }

    qsa('[data-modal-close]').forEach(function (tombol) {
        tombol.addEventListener('click', tutupModal);
    });

    qsa('[data-edit-kategori]').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            if (! modal) {
                return;
            }

            qs('#edit_kategori_id', modal).value    = tombol.getAttribute('data-id');
            qs('#edit_nama_kategori', modal).value  = tombol.getAttribute('data-nama');
            qs('#edit_keterangan', modal).value     = tombol.getAttribute('data-keterangan') || '';

            bukaModal();
        });
    });

    /* ---------------------------------------------------------
       GRAFIK BATANG SEDERHANA (tanpa library eksternal)
    --------------------------------------------------------- */

    function rupiahSingkat(angka) {
        if (angka >= 1000000) {
            return (angka / 1000000).toFixed(1).replace('.', ',') + 'jt';
        }

        if (angka >= 1000) {
            return Math.round(angka / 1000) + 'rb';
        }

        return formatRupiah(angka);
    }

    qsa('.chart').forEach(function (wadah) {
        var label = (wadah.getAttribute('data-label') || '').split('|').filter(function (x) {
            return x !== '';
        });
        var value = (wadah.getAttribute('data-value') || '').split('|').filter(function (x) {
            return x !== '';
        });

        if (label.length === 0) {
            return;
        }

        var angka = value.map(function (x) {
            return Number(x) || 0;
        });
        var maksimal = Math.max.apply(null, angka.concat([1]));
        var html = '';

        label.forEach(function (nama, index) {
            var tinggi = (angka[index] / maksimal) * 100;
            var tinggiPx = Math.max(3, Math.round((tinggi / 100) * 165));

            html += '<div class="chart-col">' +
                '<div class="chart-bar" style="height:' + tinggiPx + 'px">' +
                '<span>' + rupiahSingkat(angka[index] || 0) + '</span>' +
                '</div>' +
                '<div class="chart-label">' + nama + '</div>' +
                '</div>';
        });

        wadah.innerHTML = html;
    });

    /* ---------------------------------------------------------
       CETAK STRUK (MOD-05)
    --------------------------------------------------------- */

    qsa('[data-cetak-struk]').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            window.open(tombol.getAttribute('data-cetak-struk'), '_blank', 'width=420,height=650');
        });
    });

    /* ---------------------------------------------------------
       CETAK LAPORAN & PERIODE OTOMATIS (MOD-07)
    --------------------------------------------------------- */

    var periodeEl = qs('#periode');
    var dariEl    = qs('#dari');
    var sampaiEl  = qs('#sampai');
    var cetakBtn  = qs('[data-cetak-laporan]');

    function formatTanggalLokal(dt) {
        var y = dt.getFullYear();
        var m = String(dt.getMonth() + 1).padStart(2, '0');
        var d = String(dt.getDate()).padStart(2, '0');
        return y + '-' + m + '-' + d;
    }

    function perbaruiUrlCetak() {
        if (! cetakBtn || ! dariEl || ! sampaiEl || ! periodeEl) {
            return;
        }
        var base = cetakBtn.getAttribute('data-url').split('?')[0];
        cetakBtn.setAttribute(
            'data-url',
            base + '?dari=' + encodeURIComponent(dariEl.value) +
            '&sampai=' + encodeURIComponent(sampaiEl.value) +
            '&periode=' + encodeURIComponent(periodeEl.value)
        );
    }

    if (periodeEl && dariEl && sampaiEl) {
        var hariIniDate = new Date();
        var hariIniStr  = formatTanggalLokal(hariIniDate);
        sampaiEl.setAttribute('max', hariIniStr);

        periodeEl.addEventListener('change', function () {
            var val   = periodeEl.value;
            var now   = new Date();
            var today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
            var start = new Date(today.getTime());
            var end   = new Date(today.getTime());

            if (val === 'harian') {
                // Hari ini s/d hari ini
                dariEl.value   = formatTanggalLokal(start);
                sampaiEl.value = formatTanggalLokal(end);
            } else if (val === 'mingguan') {
                // Senin minggu berjalan s/d maksimal hari ini
                var day = start.getDay(); // 0 = Minggu, 1 = Senin, ..., 6 = Sabtu
                var diffToMonday = day === 0 ? -6 : 1 - day;
                start.setDate(start.getDate() + diffToMonday);
                end = new Date(start.getFullYear(), start.getMonth(), start.getDate() + 6);
                if (end > today) {
                    end = today;
                }
                dariEl.value   = formatTanggalLokal(start);
                sampaiEl.value = formatTanggalLokal(end);
            } else if (val === 'bulanan') {
                // Tanggal 1 bulan berjalan s/d maksimal hari ini
                start = new Date(now.getFullYear(), now.getMonth(), 1);
                end   = new Date(now.getFullYear(), now.getMonth() + 1, 0);
                if (end > today) {
                    end = today;
                }
                dariEl.value   = formatTanggalLokal(start);
                sampaiEl.value = formatTanggalLokal(end);
            }

            perbaruiUrlCetak();
        });

        [dariEl, sampaiEl].forEach(function (inputEl) {
            inputEl.addEventListener('change', function () {
                if (inputEl === sampaiEl && sampaiEl.value > hariIniStr) {
                    sampaiEl.value = hariIniStr;
                }
                periodeEl.value = 'custom';
                perbaruiUrlCetak();
            });
        });
    }

    qsa('[data-cetak-laporan]').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            window.open(tombol.getAttribute('data-url'), '_blank');
        });
    });

    /* ---------------------------------------------------------
       KONFIRMASI PEMBAYARAN QRIS (MOD-04)
    --------------------------------------------------------- */

    qsa('[data-konfirmasi-selesai]').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            if (window.confirm('Uang QRIS dari pembeli sudah diterima?')) {
                window.location.href = tombol.getAttribute('data-url');
            }
        });
    });

    /* =========================================================
       KERANJANG BELANJA - MOD-04 TRANSAKSI KASIR
    ========================================================= */

    var formTransaksi   = qs('#formTransaksi');
    var posLayout       = qs('#posLayout');
    var katalogGrid     = qs('#katalogGrid');
    var katalogKosong   = qs('#katalogKosong');
    var cartList        = qs('#cartList');
    var cartKosong      = qs('#cartKosong');
    var inputKeranjang  = qs('#inputKeranjang');
    var totalItemEl     = qs('#totalItem');
    var subtotalKeranjangEl = qs('#subtotalKeranjang');
    var totalBayarEl    = qs('#totalBayar');
    var perkiraanKembalianEl = qs('#perkiraanKembalian');
    var jumlahUangEl    = qs('#jumlah_uang');
    var quickCashEl     = qs('#quickCash');
    var cariProdukEl    = qs('#cariProduk');
    var filterKategoriEl = qs('#filterKategori');
    var btnKosongkan    = qs('#btnKosongkan');
    var btnProses       = qs('#btnProses');
    var btnSimpanHold   = qs('#btnSimpanHold');
    var wrapTunai       = qs('#wrapTunai');
    var wrapQris        = qs('#wrapQris');
    var dropdownVariasi         = qs('#dropdownVariasi');
    var dropdownVariasiBackdrop = qs('#dropdownVariasiBackdrop');
    var dropdownVariasiNama     = qs('#dropdownVariasiNama');
    var dropdownVariasiHarga    = qs('#dropdownVariasiHarga');
    var dropdownVariasiList     = qs('#dropdownVariasiList');
    var btnTutupDropdownVariasi = qs('#btnTutupDropdownVariasi');
    var kartuAktifVariasi       = null;

    /* Elemen Navigasi Multi-Step Kasir Mobile */
    var posMobileStepper     = qs('#posMobileStepper');
    var mobileStepBtns       = qsa('.mobile-step-btn');
    var mobileCartBadge      = qs('#mobileCartBadge');
    var posMobileFloatingBar = qs('#posMobileFloatingBar');
    var floatingCartCount    = qs('#floatingCartCount');
    var floatingCartTotal    = qs('#floatingCartTotal');
    var btnGoToCart          = qs('#btnGoToCart');
    var btnBackToMenu        = qs('#btnBackToMenu');
    var btnGoToPayment       = qs('#btnGoToPayment');
    var btnBackToCart        = qs('#btnBackToCart');

    var currentMobileStep = 1;

    function setMobileStep(step) {
        currentMobileStep = parseInt(step, 10) || 1;
        if (posLayout) {
            posLayout.classList.remove('mobile-step-1', 'mobile-step-2', 'mobile-step-3');
            posLayout.classList.add('mobile-step-' + currentMobileStep);
        }

        mobileStepBtns.forEach(function (btn) {
            var s = parseInt(btn.getAttribute('data-step'), 10);
            btn.classList.toggle('active', s === currentMobileStep);
            btn.classList.toggle('completed', s < currentMobileStep);
        });

        if (posMobileFloatingBar) {
            var adaItem = Object.keys(keranjang).length > 0;
            if (currentMobileStep === 1 && adaItem) {
                posMobileFloatingBar.classList.remove('hidden');
            } else {
                posMobileFloatingBar.classList.add('hidden');
            }
        }

        if (window.innerWidth <= 900) {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }

    var keranjang = {};

    // ---- Muat ulang keranjang dari hold (session flash saat lanjutkan hold) ----
    var holdDataEl = qs('#holdItemsData');
    if (holdDataEl) {
        try {
            var holdItems = JSON.parse(holdDataEl.value);
            if (Array.isArray(holdItems)) {
                holdItems.forEach(function (item) {
                    var key = item.id + '__' + (item.variasi || '');
                    keranjang[key] = {
                        key:    key,
                        id:     item.id,
                        nama:   item.nama,
                        harga:  parseFloat(item.harga) || 0,
                        jumlah: parseInt(item.jumlah, 10) || 1,
                        variasi: item.variasi || '',
                        satuan: item.satuan || 'pcs',
                        stok:   999  // stok sementara; akan divalidasi saat proses
                    };
                });
            }
            var holdTipeEl = qs('#holdTipePesanan');
            if (holdTipeEl && holdTipeEl.value) {
                var tipeRadio = document.querySelector('input[name="tipe_pesanan"][value="' + holdTipeEl.value + '"]');
                if (tipeRadio) { tipeRadio.checked = true; }
            }
            var holdCatatanEl = qs('#holdCatatan');
            if (holdCatatanEl && holdCatatanEl.value && qs('#catatan')) {
                qs('#catatan').value = holdCatatanEl.value;
            }
        } catch (e) { /* abaikan jika JSON rusak */ }
    }
    // -------------------------------------------------------------------------

    if (! formTransaksi) {
        return;
    }

    /* ---------- Helper Variasi & Stok ---------- */

    function parseVariasi(str) {
        if (! str || ! str.trim()) {
            return [];
        }
        return str.split(/[,;\n]+/).map(function (s) {
            return s.trim();
        }).filter(function (s) {
            return s.length > 0;
        });
    }

    function totalJumlahProduk(id) {
        var total = 0;
        Object.keys(keranjang).forEach(function (k) {
            if (keranjang[k].id === id) {
                total += keranjang[k].jumlah;
            }
        });
        return total;
    }

    /* ---------- Render katalog (filter pencarian) ---------- */

    function filterKatalog() {
        var cari  = (cariProdukEl && cariProdukEl.value ? cariProdukEl.value : '').toLowerCase();
        var kat   = filterKategoriEl ? filterKategoriEl.value : '';
        var total = 0;

        qsa('.product-card', katalogGrid).forEach(function (kartu) {
            var nama = (kartu.getAttribute('data-nama') || '').toLowerCase();
            var id   = kartu.getAttribute('data-id');
            var katId = kartu.getAttribute('data-kategori');

            var cocokNama = cari === '' || nama.indexOf(cari) !== -1;
            var cocokKat  = kat === '' || kat === katId;
            var tampil     = cocokNama && cocokKat;

            kartu.classList.toggle('hidden', !tampil);

            if (tampil) {
                total += 1;
            }
        });

        if (katalogKosong) {
            katalogKosong.classList.toggle('hidden', total !== 0);
        }
    }

    if (cariProdukEl) {
        cariProdukEl.addEventListener('input', filterKatalog);
    }

    if (filterKategoriEl) {
        filterKategoriEl.addEventListener('change', filterKatalog);
    }

    /* ---------- Filter Tombol Kategori Persegi ---------- */

    var categoryBtns = qsa('.category-btn');
    categoryBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            categoryBtns.forEach(function (b) {
                b.classList.remove('active');
            });
            this.classList.add('active');
            if (filterKategoriEl) {
                filterKategoriEl.value = this.getAttribute('data-kategori') || '';
            }
            filterKatalog();
        });
    });

    /* ---------- Perbarui tampilan kartu produk ---------- */

    function segarkanKatalog() {
        qsa('.product-card', katalogGrid).forEach(function (kartu) {
            var id     = kartu.getAttribute('data-id');
            var stok   = parseInt(kartu.getAttribute('data-stok'), 10);
            var sisa   = stok - totalJumlahProduk(id);
            var satuan = kartu.getAttribute('data-satuan') || 'pcs';
            var metaEl = qs('.product-meta', kartu);

            if (sisa <= 0) {
                kartu.classList.add('out-of-stock');
                kartu.disabled = true;
                kartu.setAttribute('aria-disabled', 'true');
                if (metaEl) {
                    metaEl.textContent = 'Stok habis';
                }
            } else {
                kartu.classList.remove('out-of-stock');
                kartu.disabled = false;
                kartu.removeAttribute('aria-disabled');
                if (metaEl) {
                    metaEl.textContent = 'Stok ' + sisa + ' ' + satuan;
                }
            }
        });
    }

    /* ---------- Render keranjang ---------- */

    function renderKeranjang() {
        var itemKeys = Object.keys(keranjang);
        var totalItem = 0;
        var totalBayar = 0;

        if (itemKeys.length === 0) {
            cartList.innerHTML = '';
            cartList.appendChild(cartKosong);
            cartKosong.classList.remove('hidden');
        } else {
            cartKosong.classList.add('hidden');

            var html = '';

            itemKeys.forEach(function (key) {
                var data = keranjang[key];
                var subtotal = data.harga * data.jumlah;

                totalItem  += data.jumlah;
                totalBayar += subtotal;

                var variasiHtml = data.variasi ? '<div class="cart-item-variasi">Variasi: ' + data.variasi + '</div>' : '';

                html += '<div class="cart-item">' +
                    '<div>' +
                    '<div class="cart-item-name">' + data.nama + '</div>' +
                    variasiHtml +
                    '<div class="cart-item-meta">' + formatRupiah(data.harga) + ' / ' + data.satuan + '</div>' +
                    '<div class="qty-control">' +
                    '<button type="button" data-kurangi="' + key + '">&minus;</button>' +
                    '<input type="number" class="qty-input" data-qty-input="' + key + '" value="' + data.jumlah + '" min="1" max="' + (data.stok - (totalJumlahProduk(data.id) - data.jumlah)) + '" aria-label="Jumlah ' + data.nama + '">' +
                    '<button type="button" data-tambah="' + key + '">+</button>' +
                    '<button type="button" class="cart-item-remove" data-hapus="' + key + '">hapus</button>' +
                    '</div>' +
                    '</div>' +
                    '<div class="cart-item-side">' +
                    '<div class="cart-item-total">' + rupiah(subtotal) + '</div>' +
                    '<div class="cart-item-meta">sisa ' + (data.stok - totalJumlahProduk(data.id)) + ' ' + data.satuan + '</div>' +
                    '</div>' +
                    '</div>';
            });

            cartList.innerHTML = html;
        }

        // Input tersembunyi untuk dikirim ke server (JSON & input form array)
        var hidden = '';
        var cartDataArray = [];

        itemKeys.forEach(function (key, idx) {
            var d = keranjang[key];
            cartDataArray.push({
                id: d.id,
                jumlah: d.jumlah,
                variasi: d.variasi
            });
            hidden += '<input type="hidden" name="items[' + idx + '][produk_id]" value="' + d.id + '">';
            hidden += '<input type="hidden" name="items[' + idx + '][jumlah]" value="' + d.jumlah + '">';
            hidden += '<input type="hidden" name="items[' + idx + '][variasi]" value="' + d.variasi + '">';
            hidden += '<input type="hidden" name="produk_id[' + d.id + ']" value="' + d.jumlah + '">';
        });

        hidden += '<input type="hidden" name="cart_items" value=\'' + JSON.stringify(cartDataArray).replace(/'/g, "&apos;") + '\'>';

        inputKeranjang.innerHTML = hidden;

        totalItemEl.textContent  = totalItem + ' pcs';
        if (subtotalKeranjangEl) {
            subtotalKeranjangEl.textContent = rupiah(totalBayar);
        }
        totalBayarEl.textContent = rupiah(totalBayar);

        // Update indikator multi-step khusus mobile
        if (mobileCartBadge) {
            mobileCartBadge.textContent = totalItem;
            mobileCartBadge.classList.toggle('hidden', totalItem === 0);
        }
        if (floatingCartCount) {
            floatingCartCount.textContent = totalItem + ' Menu';
        }
        if (floatingCartTotal) {
            floatingCartTotal.textContent = rupiah(totalBayar);
        }
        if (posMobileFloatingBar) {
            if (currentMobileStep === 1 && totalItem > 0) {
                posMobileFloatingBar.classList.remove('hidden');
            } else {
                posMobileFloatingBar.classList.add('hidden');
            }
        }

        if (btnProses) {
            btnProses.disabled = itemKeys.length === 0;
        }

        segarkanKatalog();
        hitungKembalian();
        buatTombolUangCepat(totalBayar);
    }

    /* ---------- Tambah item ke keranjang ---------- */

    function tambahKeKeranjang(kartu, variasi) {
        var id     = kartu.getAttribute('data-id');
        var nama   = kartu.getAttribute('data-nama');
        var harga  = parseFloat(kartu.getAttribute('data-harga'));
        var stok   = parseInt(kartu.getAttribute('data-stok'), 10);
        var satuan = kartu.getAttribute('data-satuan') || 'pcs';

        if (totalJumlahProduk(id) >= stok) {
            window.alert('Stok ' + nama + ' hanya ' + stok + ' ' + satuan + '.');
            return;
        }

        var key = variasi ? (id + '__' + variasi) : id;

        if (! keranjang[key]) {
            keranjang[key] = {
                key: key,
                id: id,
                nama: nama,
                variasi: variasi || '',
                harga: harga,
                stok: stok,
                satuan: satuan,
                jumlah: 0
            };
        }

        keranjang[key].jumlah += 1;
        renderKeranjang();
    }

    /* ---------- Dropdown Popover Variasi ---------- */

    function bukaDropdownVariasi(kartu, variasiList) {
        // Jangan buka dropdown jika produk stok habis
        if (kartu.classList.contains('out-of-stock') || kartu.disabled) {
            return;
        }
        if (! dropdownVariasi || ! dropdownVariasiList) {
            tambahKeKeranjang(kartu, '');
            return;
        }

        var nama  = kartu.getAttribute('data-nama') || 'Menu';
        var harga = parseFloat(kartu.getAttribute('data-harga') || '0');

        if (dropdownVariasiNama) {
            dropdownVariasiNama.textContent = nama;
        }
        if (dropdownVariasiHarga) {
            dropdownVariasiHarga.textContent = formatRupiah(harga);
        }

        var html = '';
        variasiList.forEach(function (v) {
            html += '<button type="button" class="dropdown-variasi-btn" data-pilih-variasi="' + v + '">' +
                '<span>' + v + '</span>' +
                '<span class="variasi-arrow">&rarr;</span>' +
                '</button>';
        });

        dropdownVariasiList.innerHTML = html;
        kartuAktifVariasi = kartu;

        dropdownVariasi.style.display = 'block';
        if (dropdownVariasiBackdrop) {
            dropdownVariasiBackdrop.style.display = 'block';
        }
    }

    function tutupDropdownVariasi() {
        if (dropdownVariasi) {
            dropdownVariasi.style.display = 'none';
        }
        if (dropdownVariasiBackdrop) {
            dropdownVariasiBackdrop.style.display = 'none';
        }
        kartuAktifVariasi = null;
    }

    if (btnTutupDropdownVariasi) {
        btnTutupDropdownVariasi.addEventListener('click', tutupDropdownVariasi);
    }
    if (dropdownVariasiBackdrop) {
        dropdownVariasiBackdrop.addEventListener('click', tutupDropdownVariasi);
    }
    if (dropdownVariasiList) {
        dropdownVariasiList.addEventListener('click', function (e) {
            var btn = e.target.closest('.dropdown-variasi-btn');
            if (! btn || ! kartuAktifVariasi) {
                return;
            }
            var variasiDipilih = btn.getAttribute('data-pilih-variasi');
            tambahKeKeranjang(kartuAktifVariasi, variasiDipilih);
            tutupDropdownVariasi();
        });
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && dropdownVariasi && dropdownVariasi.style.display === 'block') {
            tutupDropdownVariasi();
        }
    });

    /* ---------- Perhitungan kembalian ---------- */

    function hitungKembalian() {
        if (! perkiraanKembalianEl || ! jumlahUangEl) {
            return;
        }

        var totalBayar = hitungTotalBayar();
        var uang       = parseInt(jumlahUangEl.value || '0', 10);
        var kembalian  = uang - totalBayar;

        if (kembalian < 0) {
            perkiraanKembalianEl.textContent = 'Uang belum cukup';
            perkiraanKembalianEl.style.color  = '';
        } else {
            perkiraanKembalianEl.textContent = rupiah(kembalian);
            perkiraanKembalianEl.style.color  = '';
        }
    }

    function hitungTotalBayar() {
        var total = 0;

        Object.keys(keranjang).forEach(function (id) {
            total += keranjang[id].harga * keranjang[id].jumlah;
        });

        return total;
    }

    /* ---------- Tombol uang cepat ---------- */

    var catatanUang = '';

    function buatTombolUangCepat(totalBayar) {
        if (! quickCashEl || totalBayar <= 0) {
            return;
        }

        var nilai = [totalBayar, 50000, 100000, 150000, 200000];
        var unik  = nilai.filter(function (v, i) {
            return v >= totalBayar && nilai.indexOf(v) === i;
        }).sort(function (a, b) {
            return a - b;
        }).slice(0, 4);

        var html = '';

        unik.forEach(function (v) {
            html += '<button type="button" data-uang="' + v + '">' + formatRupiah(v) + '</button>';
        });

        if (html !== catatanUang) {
            quickCashEl.innerHTML = html;
            catatanUang = html;
        }
    }

    /* ---------- Aksi keranjang ---------- */

    katalogGrid.addEventListener('click', function (event) {
        var kartu = event.target.closest('.product-card');

        if (! kartu || kartu.classList.contains('out-of-stock') || kartu.disabled) {
            return;
        }

        var variasiRaw  = kartu.getAttribute('data-variasi') || '';
        var variasiList = parseVariasi(variasiRaw);

        if (variasiList.length > 0) {
            bukaDropdownVariasi(kartu, variasiList);
        } else {
            tambahKeKeranjang(kartu, '');
        }
    });

    cartList.addEventListener('click', function (event) {
        var target = event.target;

        if (target.hasAttribute('data-tambah')) {
            var keyTambah = target.getAttribute('data-tambah');
            var itemD = keranjang[keyTambah];

            if (itemD && totalJumlahProduk(itemD.id) < itemD.stok) {
                itemD.jumlah += 1;
                renderKeranjang();
            } else if (itemD) {
                window.alert('Stok ' + itemD.nama + ' hanya ' + itemD.stok + ' ' + itemD.satuan + '.');
            }
        }

        if (target.hasAttribute('data-kurangi')) {
            var keyKurang = target.getAttribute('data-kurangi');

            if (keranjang[keyKurang]) {
                keranjang[keyKurang].jumlah -= 1;

                if (keranjang[keyKurang].jumlah <= 0) {
                    delete keranjang[keyKurang];
                }
                renderKeranjang();
            }
        }

        if (target.hasAttribute('data-hapus')) {
            delete keranjang[target.getAttribute('data-hapus')];
            renderKeranjang();
        }
    });

    /* Input manual jumlah item di keranjang */
    cartList.addEventListener('change', function (event) {
        var input = event.target;
        if (! input.hasAttribute('data-qty-input')) {
            return;
        }

        var key = input.getAttribute('data-qty-input');
        var itemD = keranjang[key];
        if (! itemD) {
            return;
        }

        var val = parseInt(input.value, 10);
        if (isNaN(val) || val <= 0) {
            val = 1;
        }

        var stokLain = totalJumlahProduk(itemD.id) - itemD.jumlah;
        var maxBisa = itemD.stok - stokLain;

        if (val > maxBisa) {
            val = maxBisa;
            window.alert('Stok ' + itemD.nama + ' tidak mencukupi. Maksimal yang dapat dipesan: ' + maxBisa + ' ' + itemD.satuan + '.');
        }

        itemD.jumlah = val;
        renderKeranjang();
    });

    cartList.addEventListener('keydown', function (event) {
        if (event.key === 'Enter' && event.target.hasAttribute('data-qty-input')) {
            event.preventDefault();
            event.target.blur();
        }
    });

    cartList.addEventListener('focusin', function (event) {
        if (event.target.hasAttribute('data-qty-input')) {
            event.target.select();
        }
    });

    if (btnKosongkan) {
        btnKosongkan.addEventListener('click', function () {
            if (Object.keys(keranjang).length === 0) {
                return;
            }

            if (window.confirm('Kosongkan seluruh isi keranjang?')) {
                keranjang = {};
                renderKeranjang();
                setMobileStep(1);
            }
        });
    }

    if (jumlahUangEl) {
        jumlahUangEl.addEventListener('input', hitungKembalian);
    }

    if (quickCashEl) {
        quickCashEl.addEventListener('click', function (event) {
            if (! event.target.hasAttribute('data-uang')) {
                return;
            }

            jumlahUangEl.value = event.target.getAttribute('data-uang');
            hitungKembalian();
        });
    }

    /* ---------- Pilihan metode pembayaran ---------- */

    qsa('input[name="metode_pembayaran"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            var qrIS = radio.value === 'qris';

            if (qrIS) {
                wrapTunai.classList.add('hidden');
                wrapQris.classList.remove('hidden');
                jumlahUangEl.value = 0;
                btnProses.innerHTML = '<span class="btn-action-icon">&#9889;</span> <span class="btn-action-text">Tampilkan QRIS</span>';
            } else {
                wrapTunai.classList.remove('hidden');
                wrapQris.classList.add('hidden');
                btnProses.innerHTML = '<span class="btn-action-icon">&#10003;</span> <span class="btn-action-text">Proses Pembayaran</span>';
            }

            hitungKembalian();
        });
    });

    /* ---------- Validasi sebelum submit ---------- */

    formTransaksi.addEventListener('submit', function (event) {
        if (Object.keys(keranjang).length === 0) {
            event.preventDefault();
            window.alert('Keranjang belanja masih kosong.');
            return;
        }

        var metode = qs('input[name="metode_pembayaran"]:checked');
        var metodeValue = metode ? metode.value : 'tunai';

        if (metodeValue === 'tunai') {
            var totalBayar = hitungTotalBayar();
            var uang = parseInt(jumlahUangEl.value || '0', 10);

            if (uang < totalBayar) {
                event.preventDefault();
                window.alert('Uang pembayaran tunai belum cukup untuk total belanja.');
                return;
            }
        }

        // Selalu refresh CSRF token sebelum submit agar sesi lama tidak gagal
        event.preventDefault();
        btnProses.classList.add('btn-clicked');
        btnProses.disabled = true;
        btnProses.innerHTML = '<span class="btn-action-icon">&#8987;</span> <span class="btn-action-text">Menyimpan...</span>';

        fetch(document.querySelector('meta[name="base-url"]') ? document.querySelector('meta[name="base-url"]').content + 'csrf-refresh' : '/SISTEM_SIKAS-LIA/csrf-refresh', {
            credentials: 'same-origin'
        })
        .then(function (res) { return res.ok ? res.json() : null; })
        .then(function (data) {
            if (data && data.token && data.name) {
                // Perbarui hidden input CSRF di dalam form
                var csrfInput = formTransaksi.querySelector('input[name="' + data.name + '"]');
                if (csrfInput) {
                    csrfInput.value = data.token;
                } else {
                    var newInput = document.createElement('input');
                    newInput.type  = 'hidden';
                    newInput.name  = data.name;
                    newInput.value = data.token;
                    formTransaksi.appendChild(newInput);
                }
            }
            formTransaksi.submit();
        })
        .catch(function () {
            // Jika fetch gagal (offline/dll), tetap submit dengan token lama
            formTransaksi.submit();
        });
    });


    /* ---------- Handler Simpan Transaksi (Hold / Park Order) ---------- */

    if (btnSimpanHold) {
        btnSimpanHold.addEventListener('click', function () {
            var itemKeys = Object.keys(keranjang);
            if (itemKeys.length === 0) {
                window.alert('Keranjang masih kosong. Tambahkan menu terlebih dahulu.');
                return;
            }

            var namaPelanggan = window.prompt('Nama pelanggan (opsional, untuk identifikasi hold):');
            if (namaPelanggan === null) { return; } // user tekan Cancel
            namaPelanggan = namaPelanggan.trim();

            var cartDataArray = itemKeys.map(function (key) {
                var d = keranjang[key];
                return {
                    id:     d.id,
                    nama:   d.nama,
                    harga:  d.harga,
                    jumlah: d.jumlah,
                    variasi: d.variasi || '',
                    satuan:  d.satuan  || 'pcs'
                };
            });

            var tipePesananEl = document.querySelector('input[name="tipe_pesanan"]:checked');
            var catatanEl     = qs('#catatan');
            var baseUrl       = (document.querySelector('meta[name="base-url"]') || {}).content || '/';

            btnSimpanHold.classList.add('btn-clicked');
            btnSimpanHold.disabled    = true;
            btnSimpanHold.innerHTML   = '<span class="btn-action-icon">&#8987;</span> <span class="btn-action-text">Menyimpan...</span>';

            fetch(baseUrl + 'csrf-refresh', { credentials: 'same-origin' })
                .then(function (r) { return r.ok ? r.json() : null; })
                .then(function (csrf) {
                    var body = new URLSearchParams();
                    if (csrf && csrf.name && csrf.token) {
                        body.append(csrf.name, csrf.token);
                    }
                    body.append('nama_pelanggan', namaPelanggan);
                    body.append('tipe_pesanan',   tipePesananEl ? tipePesananEl.value : 'makan_di_tempat');
                    body.append('catatan',         catatanEl ? catatanEl.value : '');
                    body.append('items_json',      JSON.stringify(cartDataArray));

                    return fetch(baseUrl + 'kasir/simpan-hold', {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: body.toString()
                    });
                })
                .then(function (r) { return r.json(); })
                .then(function (hasil) {
                    if (hasil.berhasil) {
                        keranjang = {};
                        renderKeranjang();
                        setMobileStep(1);

                        // Otomatis perbarui notifikasi jumlah transaksi disimpan di atas keranjang
                        var badgeEl = qs('#cartHoldBadge');
                        var countEl = qs('#cartHoldCount');
                        if (badgeEl) {
                            var newCount = (hasil.jumlah_disimpan !== undefined && hasil.jumlah_disimpan !== null)
                                ? parseInt(hasil.jumlah_disimpan, 10)
                                : ((parseInt(countEl ? countEl.textContent : '0', 10) || 0) + 1);

                            if (countEl) {
                                countEl.textContent = newCount;
                            }
                            badgeEl.setAttribute('title', 'Ada ' + newCount + ' transaksi yang ditangguhkan — Klik untuk membuka');
                            badgeEl.classList.remove('hidden');
                            badgeEl.style.display = 'inline-flex';
                        }

                        window.alert('Transaksi disimpan!\nKode: ' + hasil.kode_hold + '\n\nKasir dapat melanjutkan transaksi berikutnya.');
                    } else {
                        window.alert('Gagal menyimpan: ' + (hasil.pesan || 'Terjadi kesalahan.'));
                    }
                })
                .catch(function () {
                    window.alert('Terjadi kesalahan jaringan. Periksa koneksi internet.');
                })
                .finally(function () {
                    btnSimpanHold.classList.remove('btn-clicked');
                    btnSimpanHold.disabled    = false;
                    btnSimpanHold.innerHTML   = '<span class="btn-action-icon">&#128203;</span> <span class="btn-action-text">Simpan Transaksi</span>';
                });
        });
    }

    /* ---------- Navigasi Multi-Step Kasir Khusus Mobile ---------- */

    if (btnGoToCart) {
        btnGoToCart.addEventListener('click', function () {
            setMobileStep(2);
        });
    }

    if (btnBackToMenu) {
        btnBackToMenu.addEventListener('click', function () {
            setMobileStep(1);
        });
    }

    if (btnGoToPayment) {
        btnGoToPayment.addEventListener('click', function () {
            if (Object.keys(keranjang).length === 0) {
                window.alert('Keranjang masih kosong. Silakan pilih menu terlebih dahulu.');
                setMobileStep(1);
                return;
            }
            setMobileStep(3);
        });
    }

    if (btnBackToCart) {
        btnBackToCart.addEventListener('click', function () {
            setMobileStep(2);
        });
    }

    mobileStepBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var step = parseInt(this.getAttribute('data-step'), 10);
            if (step === 3 && Object.keys(keranjang).length === 0) {
                window.alert('Keranjang masih kosong. Silakan pilih menu terlebih dahulu.');
                setMobileStep(1);
                return;
            }
            setMobileStep(step);
        });
    });

    /* ---------- Inisialisasi ---------- */

    filterKatalog();
    renderKeranjang();
    setMobileStep(1);
}());