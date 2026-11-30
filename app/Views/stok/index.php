<?php
/**
 * MOD-06 Manajemen Stok
 */
echo view('partials/header', ['title' => $title, 'menuAktif' => 'stok', 'pengaturan' => $pengaturan ?? []]);
?>

<div class="grid grid-4" id="stokStatCards">
    <div class="card card-stat">
        <div class="stat-label">Total Produk</div>
        <div class="stat-value"><?= count($produk) ?></div>
    </div>
    <div class="card card-stat">
        <div class="stat-label">Stok Aman</div>
        <div class="stat-value text-success"><?= count(array_filter($produk, static fn ($p) => $p['kondisi_stok'] === 'aman')) ?></div>
    </div>
    <div class="card card-stat">
        <div class="stat-label">Stok Menipis</div>
        <div class="stat-value text-warning"><?= $jumlahMenipis ?></div>
    </div>
    <div class="card card-stat">
        <div class="stat-label">Stok Habis</div>
        <div class="stat-value text-danger"><?= $jumlahHabis ?></div>
    </div>
</div>

<div class="grid grid-3 mt stok-grid-main" id="stokGridMain">
    <!-- Form kulakan -->
    <div class="card">
        <div class="card-header">
            <h3>Input Kulakan (Barang Masuk)</h3>
        </div>
        <div class="card-body">
            <form action="<?= base_url('stok/tambah') ?>" method="post">
                <?= csrf_field() ?>
                <?= view('partials/honeypot') ?>

                <div class="form-group">
                    <label for="produkTrigger">Pilih Produk</label>
                    <div class="custom-select-search" id="produkDropdownWrap">
                        <input type="hidden" id="produk_id" name="produk_id" value="">
                        <button type="button" id="produkTrigger" class="form-control custom-select-trigger"
                                aria-haspopup="listbox" aria-expanded="false">
                            <span class="custom-select-text is-placeholder" id="produkSelectedText">-- Pilih Produk --</span>
                            <span class="custom-select-arrow">&#9662;</span>
                        </button>

                        <div class="custom-select-panel hidden" id="produkDropdownPanel">
                            <div class="custom-select-search-box">
                                <span class="select-search-icon">&#128269;</span>
                                <input type="text" id="cariProdukStok" class="form-control select-search-input"
                                       placeholder="Cari kode atau nama produk…"
                                       autocomplete="off" spellcheck="false">
                                <button type="button" class="select-search-clear hidden" id="clearCariProduk" title="Hapus pencarian">&#10005;</button>
                            </div>
                            <ul class="custom-select-list" id="produkDropdownList" role="listbox">
                                <li class="custom-select-option is-selected" data-value="" data-label="-- Pilih Produk --" role="option">
                                    -- Pilih Produk --
                                </li>
                                <?php foreach ($produk as $item) : ?>
                                    <?php $labelOpt = $item['kode_produk'] . ' — ' . $item['nama_produk'] . ' (sisa ' . (int) $item['stok'] . ' ' . $item['satuan'] . ')'; ?>
                                    <li class="custom-select-option"
                                        data-value="<?= (int) $item['id'] ?>"
                                        data-label="<?= esc($labelOpt) ?>"
                                        data-cari="<?= esc(strtolower($item['kode_produk'] . ' ' . $item['nama_produk'])) ?>"
                                        role="option">
                                        <span class="opt-code"><?= esc($item['kode_produk']) ?></span>
                                        <span class="opt-sep">&mdash;</span>
                                        <span class="opt-name"><?= esc($item['nama_produk']) ?></span>
                                        <span class="opt-stok">(sisa <?= (int) $item['stok'] ?> <?= esc($item['satuan']) ?>)</span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <div class="custom-select-empty hidden" id="produkDropdownEmpty">Produk tidak ditemukan.</div>
                        </div>
                    </div>
                    <small class="custom-select-error hidden" id="produkDropdownError">Silakan pilih produk terlebih dahulu.</small>
                </div>

                <div class="form-group">
                    <label for="jumlah">Jumlah Masuk</label>
                    <input type="number" id="jumlah" name="jumlah" class="form-control" min="1" value="1" required>
                </div>

                <div class="form-group">
                    <label for="keterangan">Keterangan</label>
                    <input type="text" id="keterangan" name="keterangan" class="form-control"
                           placeholder="Contoh: kulakan dari agen">
                </div>

                <button type="submit" class="btn btn-primary btn-block">Simpan Kulakan</button>
            </form>

            <a href="<?= base_url('stok/riwayat') ?>" class="btn btn-outline btn-block mt">Lihat Riwayat Stok</a>
        </div>
    </div>

    <!-- Tabel stok -->
    <div class="card span-2 stok-card-tabel">
        <div class="card-header">
            <h3>Daftar Stok Barang</h3>
        
        </div>
        <div class="card-body stok-card-body">

            <!-- Toolbar: search + filter kondisi -->
            <div class="stok-toolbar">
                <div class="stok-search-wrap">
                    <span class="stok-search-icon">&#128269;</span>
                    <input type="text" id="stokSearch" class="form-control stok-search"
                           placeholder="Cari kode / nama produk…" autocomplete="off">
                </div>
                <div class="stok-filter-wrap">
                    <button type="button" class="btn btn-sm stok-filter-btn active" data-kondisi="">Semua</button>
                    <button type="button" class="btn btn-sm stok-filter-btn" data-kondisi="aman">Aman</button>
                    <button type="button" class="btn btn-sm stok-filter-btn" data-kondisi="menipis">Menipis</button>
                    <button type="button" class="btn btn-sm stok-filter-btn" data-kondisi="habis">Habis</button>
                </div>
            </div>

            <div class="table-wrap stok-table-scroll">
                <table class="table" id="stokTable">
                    <thead>
                    <tr>
                        <th style="width:110px">Kode</th>
                        <th>Produk</th>
                        <th class="text-center" style="width:150px">Kategori</th>
                        <th class="text-center sortable" style="width:130px" data-col="3" data-type="num">
                            Stok <span class="sort-icon">⇅</span>
                        </th>
                        <th class="text-center sortable" style="width:120px" data-col="4" data-type="str">
                            Kondisi <span class="sort-icon">⇅</span>
                        </th>
                        <th class="text-center" style="width:110px">Aksi</th>
                    </tr>
                    </thead>
                    <tbody id="stokTbody">
                    <?php foreach ($produk as $item) : ?>
                        <tr data-kondisi="<?= esc($item['kondisi_stok']) ?>">
                            <td><span class="code"><?= esc($item['kode_produk']) ?></span></td>
                            <td><strong><?= esc($item['nama_produk']) ?></strong></td>
                            <td class="text-center"><?= esc($item['nama_kategori']) ?></td>
                            <td class="text-center" data-stok="<?= (int) $item['stok'] ?>"><?= (int) $item['stok'] ?> <?= esc($item['satuan']) ?></td>
                            <td class="text-center">
                                <span class="badge badge-<?= $item['kondisi_stok'] ?>">
                                    <?= ['aman' => 'Aman', 'menipis' => 'Menipis', 'habis' => 'Habis'][$item['kondisi_stok']] ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="<?= base_url('produk/edit/' . $item['id']) ?>" class="btn btn-sm btn-outline">Ubah</a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
                <p id="stokEmpty" class="stok-empty" style="display:none">Tidak ada produk yang cocok.</p>
            </div>
        </div>
    </div>
</div>

<style>
/* ════════════════════════════════════════════════════
   HALAMAN MANAJEMEN STOK — fit-to-screen laptop
   ════════════════════════════════════════════════════ */

/*
 * .content (global) sudah: flex, flex-direction:column, overflow:hidden
 * Kita jadikan isi halaman stok memenuhi sisa tinggi
 */

/* Grid stat cards — tinggi tetap/auto */
#stokStatCards {
    flex-shrink: 0;
}

/* Grid utama (form | tabel) — mengisi SISA tinggi .content */
#stokGridMain {
    flex: 1 1 0;
    min-height: 0;
    overflow: hidden;
    align-items: stretch;    /* kartu-kartu setinggi grid */
}

/* Kartu form kiri: flex column agar card-body scroll jika penuh */
#stokGridMain > .card:first-child {
    display: flex !important;
    flex-direction: column;
    overflow: hidden !important;
}
#stokGridMain > .card:first-child .card-body {
    flex: 1;
    min-height: 0;
    overflow-y: auto;
}

/* Kartu tabel kanan (span-2): flex column */
.stok-card-tabel {
    display: flex !important;
    flex-direction: column;
    overflow: hidden !important;
}
.stok-card-tabel .stok-card-body {
    flex: 1;
    min-height: 0;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    padding-bottom: 0;
}

/* Wrapper tabel — scroll vertikal, header sticky */
.stok-table-scroll {
    flex: 1;
    min-height: 0;
    overflow-y: auto;
    overflow-x: auto;
}
.stok-table-scroll::-webkit-scrollbar {
    width: 5px;
}
.stok-table-scroll::-webkit-scrollbar-thumb {
    background: #d1d5db;
    border-radius: 4px;
}

/* Kepala tabel tetap terlihat saat scroll */
#stokTable thead th {
    position: sticky;
    top: 0;
    z-index: 2;
    background: #F9FAFB;
    box-shadow: 0 1px 0 #E5E7EB;
}

/* ── Garis rule antar baris ── */
#stokTable tbody tr {
    border-bottom: 1px solid #E5E7EB;
}
#stokTable tbody tr:last-child {
    border-bottom: none;
}

/* ── Stok toolbar ── */
.stok-toolbar {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 14px;
    flex-shrink: 0;
}
.stok-search-wrap {
    position: relative;
    flex: 1;
    min-width: 180px;
}
.stok-search-icon {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 14px;
    pointer-events: none;
    opacity: .5;
}
.stok-search { padding-left: 32px !important; }
.stok-filter-wrap { display: flex; gap: 6px; flex-wrap: wrap; }
.stok-filter-btn {
    border: 1.5px solid var(--line, #e5e7eb);
    background: transparent;
    color: var(--ink, #1f2937);
    padding: 5px 14px;
    border-radius: 20px;
    font-size: 12px;
    cursor: pointer;
    transition: all .18s;
}
.stok-filter-btn:hover { background: #fff3eb; }
.stok-filter-btn.active {
    background: #F97316;
    color: #fff;
    border-color: #F97316;
}

/* ── Sortable headers ── */
.sortable { cursor: pointer; user-select: none; white-space: nowrap; }
.sortable:hover { background: rgba(249,115,22,.07); }
.sort-icon { font-size: 11px; opacity: .45; margin-left: 4px; }
.sortable.asc  .sort-icon, .sortable.desc .sort-icon { font-size: 0; }
.sortable.asc  .sort-icon::before { content: '▲'; font-size: 11px; opacity: 1; }
.sortable.desc .sort-icon::before { content: '▼'; font-size: 11px; opacity: 1; }

.stok-empty {
    text-align: center;
    color: #999;
    padding: 24px 0;
    font-size: 14px;
}

/* ── Custom Searchable Dropdown di form kulakan ── */
.custom-select-search {
    position: relative;
}
.custom-select-trigger {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    width: 100%;
    text-align: left;
    background: #fff;
    cursor: pointer;
}
.custom-select-trigger.is-invalid {
    border-color: #ef4444;
}
.custom-select-text {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    flex: 1;
}
.custom-select-text.is-placeholder {
    color: #6b7280;
}
.custom-select-arrow {
    font-size: 12px;
    color: #6b7280;
    flex-shrink: 0;
}
.custom-select-panel {
    position: absolute;
    top: calc(100% + 4px);
    left: 0;
    right: 0;
    background: #fff;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, .12);
    z-index: 50;
    overflow: hidden;
}
.custom-select-panel.hidden {
    display: none;
}
.custom-select-search-box {
    position: relative;
    padding: 8px;
    border-bottom: 1px solid #e5e7eb;
    background: #f9fafb;
}
.select-search-icon {
    position: absolute;
    left: 18px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 13px;
    opacity: .45;
    pointer-events: none;
}
.select-search-input {
    padding-left: 30px !important;
    padding-right: 28px !important;
    height: 34px;
    font-size: 13px;
}
.select-search-clear {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #9ca3af;
    cursor: pointer;
    font-size: 13px;
    line-height: 1;
    padding: 4px;
}
.select-search-clear:hover {
    color: #374151;
}
.select-search-clear.hidden {
    display: none;
}
.custom-select-list {
    list-style: none;
    margin: 0;
    padding: 4px 0;
    max-height: 240px;
    overflow-y: auto;
}
.custom-select-option {
    padding: 8px 12px;
    font-size: 13.5px;
    cursor: pointer;
    display: flex;
    flex-wrap: wrap;
    align-items: baseline;
    gap: 4px;
    color: #1f2937;
}
.custom-select-option:hover {
    background: #fff7ed;
    color: #c2410c;
}
.custom-select-option.is-selected {
    background: #f97316;
    color: #fff;
}
.custom-select-option.is-selected .opt-code,
.custom-select-option.is-selected .opt-stok {
    color: #fff;
    opacity: .9;
}
.custom-select-option.hidden {
    display: none;
}
.opt-code {
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    font-size: 12px;
    font-weight: 600;
    color: #4b5563;
}
.opt-stok {
    font-size: 12px;
    color: #6b7280;
}
.custom-select-empty {
    padding: 14px 12px;
    text-align: center;
    font-size: 13px;
    color: #9ca3af;
}
.custom-select-empty.hidden {
    display: none;
}
.custom-select-error {
    display: block;
    margin-top: 4px;
    font-size: 12px;
    color: #dc2626;
}
.custom-select-error.hidden {
    display: none;
}
</style>

<script>
(function () {
    const table    = document.getElementById('stokTable');
    const tbody    = document.getElementById('stokTbody');
    const searchEl = document.getElementById('stokSearch');
    const emptyEl  = document.getElementById('stokEmpty');
    const filterBtns = document.querySelectorAll('.stok-filter-btn');

    let sortCol  = -1;
    let sortDir  = 'asc';
    let filterKondisi = '';
    let searchQ  = '';

    /* ── helper: ambil teks kolom ke-n dari <tr> ── */
    function cellText(tr, col) {
        const td = tr.querySelectorAll('td')[col];
        if (!td) return '';
        if (col === 3) return td.dataset.stok || '0';   // kolom stok: pakai angka murni
        return td.innerText.trim().toLowerCase();
    }

    /* ── render: tampilkan baris sesuai filter & sort ── */
    function render() {
        let rows = Array.from(tbody.querySelectorAll('tr'));

        /* filter kondisi */
        rows.forEach(tr => {
            const kondisi = tr.dataset.kondisi || '';
            const matchK  = !filterKondisi || kondisi === filterKondisi;
            const matchS  = !searchQ ||
                tr.innerText.toLowerCase().includes(searchQ);
            tr.style.display = matchK && matchS ? '' : 'none';
        });

        /* sort */
        if (sortCol >= 0) {
            const visibleRows = rows.filter(tr => tr.style.display !== 'none');
            const th = table.querySelectorAll('thead .sortable')[sortCol > 4 ? 4 : sortCol];
            const isNum = th && th.dataset.type === 'num';

            visibleRows.sort((a, b) => {
                const va = cellText(a, parseInt(th ? th.dataset.col : sortCol));
                const vb = cellText(b, parseInt(th ? th.dataset.col : sortCol));
                let cmp;
                if (isNum) {
                    cmp = parseFloat(va) - parseFloat(vb);
                } else {
                    cmp = va.localeCompare(vb, 'id');
                }
                return sortDir === 'asc' ? cmp : -cmp;
            });

            visibleRows.forEach(tr => tbody.appendChild(tr));
        }

        /* empty state */
        const anyVisible = rows.some(tr => tr.style.display !== 'none');
        emptyEl.style.display = anyVisible ? 'none' : '';
    }

    /* ── klik header untuk sort ── */
    table.querySelectorAll('thead .sortable').forEach((th, idx) => {
        th.addEventListener('click', () => {
            if (sortCol === idx) {
                sortDir = sortDir === 'asc' ? 'desc' : 'asc';
            } else {
                sortCol = idx;
                sortDir = 'asc';
            }
            /* reset semua ikon */
            table.querySelectorAll('thead .sortable').forEach(h => h.classList.remove('asc','desc'));
            th.classList.add(sortDir);
            render();
        });
    });

    /* ── searchbar ── */
    searchEl.addEventListener('input', () => {
        searchQ = searchEl.value.trim().toLowerCase();
        render();
    });

    /* ── tombol filter kondisi ── */
    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            filterKondisi = btn.dataset.kondisi;
            render();
        });
    });

    /* ── custom searchable dropdown pada Input Kulakan ── */
    const wrapEl       = document.getElementById('produkDropdownWrap');
    const triggerEl    = document.getElementById('produkTrigger');
    const panelEl      = document.getElementById('produkDropdownPanel');
    const hiddenInput  = document.getElementById('produk_id');
    const selectedText = document.getElementById('produkSelectedText');
    const cariProdukEl = document.getElementById('cariProdukStok');
    const clearCariEl  = document.getElementById('clearCariProduk');
    const listEl       = document.getElementById('produkDropdownList');
    const emptyOptEl   = document.getElementById('produkDropdownEmpty');
    const errorEl      = document.getElementById('produkDropdownError');

    if (wrapEl && triggerEl && panelEl && hiddenInput && listEl) {
        const optionEls = Array.from(listEl.querySelectorAll('.custom-select-option'));
        const formEl    = wrapEl.closest('form');

        function openDropdown() {
            panelEl.classList.remove('hidden');
            triggerEl.setAttribute('aria-expanded', 'true');
            if (cariProdukEl) {
                cariProdukEl.focus();
            }
        }

        function closeDropdown() {
            panelEl.classList.add('hidden');
            triggerEl.setAttribute('aria-expanded', 'false');
        }

        function filterOptions() {
            const q = (cariProdukEl ? cariProdukEl.value : '').trim().toLowerCase();
            if (clearCariEl) {
                clearCariEl.classList.toggle('hidden', q === '');
            }

            let visibleCount = 0;
            optionEls.forEach(opt => {
                const val = opt.dataset.value || '';
                if (!val) {
                    opt.classList.toggle('hidden', q !== '');
                    return;
                }
                const haystack = (opt.dataset.cari || opt.textContent).toLowerCase();
                const match = !q || haystack.includes(q);
                opt.classList.toggle('hidden', !match);
                if (match) visibleCount++;
            });

            if (emptyOptEl) {
                emptyOptEl.classList.toggle('hidden', visibleCount > 0);
            }
        }

        triggerEl.addEventListener('click', () => {
            const isHidden = panelEl.classList.contains('hidden');
            if (isHidden) {
                openDropdown();
            } else {
                closeDropdown();
            }
        });

        listEl.addEventListener('click', e => {
            const opt = e.target.closest('.custom-select-option');
            if (!opt) return;

            const val   = opt.dataset.value || '';
            const label = opt.dataset.label || '-- Pilih Produk --';

            hiddenInput.value = val;
            selectedText.textContent = label;
            selectedText.classList.toggle('is-placeholder', val === '');

            optionEls.forEach(o => o.classList.remove('is-selected'));
            opt.classList.add('is-selected');

            if (val !== '') {
                triggerEl.classList.remove('is-invalid');
                if (errorEl) errorEl.classList.add('hidden');
            }

            closeDropdown();
        });

        if (cariProdukEl) {
            cariProdukEl.addEventListener('input', filterOptions);
            cariProdukEl.addEventListener('keydown', e => {
                if (e.key === 'Escape') {
                    closeDropdown();
                    triggerEl.focus();
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                    const firstVisible = optionEls.find(o => o.dataset.value && !o.classList.contains('hidden'));
                    if (firstVisible) firstVisible.click();
                }
            });
        }

        if (clearCariEl) {
            clearCariEl.addEventListener('click', () => {
                cariProdukEl.value = '';
                filterOptions();
                cariProdukEl.focus();
            });
        }

        document.addEventListener('click', e => {
            if (!wrapEl.contains(e.target)) {
                closeDropdown();
            }
        });

        if (formEl) {
            formEl.addEventListener('submit', e => {
                if (!hiddenInput.value) {
                    e.preventDefault();
                    triggerEl.classList.add('is-invalid');
                    if (errorEl) errorEl.classList.remove('hidden');
                    openDropdown();
                }
            });
        }
    }
})();
</script>

<?= view('partials/footer') ?>
