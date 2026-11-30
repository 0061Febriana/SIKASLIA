<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\PengaturanModel;
use App\Models\ProdukModel;

/**
 * Produk
 *
 * MOD-03 Master Data Produk (CRUD produk, harga modal, harga jual,
 * stok awal) dan pemotongan stok otomatis dari transaksi kasir.
 */
class Produk extends BaseController
{
    private ProdukModel $model;

    public function __construct()
    {
        parent::__construct();

        $this->model = new ProdukModel();
    }

    public function index()
    {
        $cari        = trim((string) $this->request->getGet('cari'));
        $kategoriId  = (int) ($this->request->getGet('kategori') ?: 0);

        return view('produk/index', [
            'title'      => 'Kelola Produk',
            'produk'     => $this->model->semuaProduk($cari !== '' ? $cari : null, $kategoriId > 0 ? $kategoriId : null),
            'kategori'   => (new KategoriModel())->semuaKategori(),
            'cari'       => $cari,
            'kategoriId' => $kategoriId,
            'pengaturan' => (new PengaturanModel())->semuaPengaturan(),
        ]);
    }

    public function tambah()
    {
        $kategori = (new KategoriModel())->semuaKategori();
        $kodeOtomatis = '';

        if ($kategori !== []) {
            $kodeOtomatis = $this->model->kodeBerikutnya((int) $kategori[0]['id']);
        }

        return view('produk/form', [
            'title'        => 'Tambah Produk',
            'produk'       => null,
            'kategori'     => $kategori,
            'kodeOtomatis' => $kodeOtomatis,
            'pengaturan'   => (new PengaturanModel())->semuaPengaturan(),
        ]);
    }

    public function kodeOtomatis(int $kategoriId)
    {
        return $this->response->setJSON([
            'kode' => $this->model->kodeBerikutnya($kategoriId),
        ]);
    }

    public function simpan()
    {
        [$valid, $pesan] = $this->validasiInput($this->request->getPost());

        if (! $valid) {
            return redirect()->to('/produk/tambah')->withInput()->with('error', $pesan);
        }

        $kategoriId = (int) $this->request->getPost('kategori_id');
        $kode       = trim((string) $this->request->getPost('kode_produk'));

        if ($kode === '') {
            $kode = $this->model->kodeBerikutnya($kategoriId);
        }

        if ($this->kodeSudahAda($kode)) {
            return redirect()->to('/produk/tambah')->withInput()->with('error', 'Kode produk "' . $kode . '" sudah digunakan.');
        }

        [$fotoValid, $pesanFoto] = $this->validasiFoto();

        if (! $fotoValid) {
            return redirect()->to('/produk/tambah')->withInput()->with('error', $pesanFoto);
        }

        $foto = $this->simpanFoto();

        $this->model->save([
            'kategori_id'  => $kategoriId,
            'kode_produk'  => $kode,
            'nama_produk'  => trim((string) $this->request->getPost('nama_produk')),
            'harga_modal'  => (float) $this->request->getPost('harga_modal'),
            'harga_jual'   => (float) $this->request->getPost('harga_jual'),
            'stok'         => (int) $this->request->getPost('stok'),
            'satuan'       => trim((string) $this->request->getPost('satuan')) ?: 'pcs',
            'variasi'      => trim((string) $this->request->getPost('variasi')),
            'foto'         => $foto,
        ]);

        return redirect()->to('/produk')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(?int $id = null)
    {
        if ($id === null || $id <= 0) {
            return redirect()->to('/produk')->with('error', 'Produk tidak ditemukan.');
        }

        $produk = $this->model->produkDetail($id);

        if ($produk === null) {
            $produk = $this->model->find($id);
            if ($produk !== null) {
                $produk['nama_kategori'] = '-';
            }
        }

        if ($produk === null) {
            return redirect()->to('/produk')->with('error', 'Produk tidak ditemukan.');
        }

        return view('produk/form', [
            'title'        => 'Ubah Produk',
            'produk'       => $produk,
            'kategori'     => (new KategoriModel())->semuaKategori(),
            'kodeOtomatis' => $produk['kode_produk'],
            'pengaturan'   => (new PengaturanModel())->semuaPengaturan(),
        ]);
    }

    public function update(int $id)
    {
        $produk = $this->model->find($id);

        if ($produk === null) {
            return redirect()->to('/produk')->with('error', 'Produk tidak ditemukan.');
        }

        [$valid, $pesan] = $this->validasiInput($this->request->getPost());

        if (! $valid) {
            return redirect()->to('/produk/edit/' . $id)->withInput()->with('error', $pesan);
        }

        $kode = trim((string) $this->request->getPost('kode_produk')) ?: $produk['kode_produk'];

        if ($this->kodeSudahAda($kode, $id)) {
            return redirect()->to('/produk/edit/' . $id)->withInput()->with('error', 'Kode produk "' . $kode . '" sudah digunakan.');
        }

        [$fotoValid, $pesanFoto] = $this->validasiFoto();

        if (! $fotoValid) {
            return redirect()->to('/produk/edit/' . $id)->withInput()->with('error', $pesanFoto);
        }

        $data = [
            'kategori_id' => (int) $this->request->getPost('kategori_id'),
            'kode_produk' => $kode,
            'nama_produk' => trim((string) $this->request->getPost('nama_produk')),
            'harga_modal' => (float) $this->request->getPost('harga_modal'),
            'harga_jual'  => (float) $this->request->getPost('harga_jual'),
            'stok'        => (int) $this->request->getPost('stok'),
            'satuan'      => trim((string) $this->request->getPost('satuan')) ?: 'pcs',
            'variasi'     => trim((string) $this->request->getPost('variasi')),
        ];

        if ($this->request->getFile('foto') !== null && $this->request->getFile('foto')->isValid() && ! $this->request->getFile('foto')->hasMoved()) {
            $this->hapusFotoLama($produk['foto']);
            $data['foto'] = $this->simpanFoto();
        }

        $this->model->update($id, $data);

        return redirect()->to('/produk')->with('success', 'Produk berhasil diperbarui.');
    }

    public function hapus(int $id)
    {
        $produk = $this->model->find($id);

        if ($produk === null) {
            return redirect()->to('/produk')->with('error', 'Produk tidak ditemukan.');
        }

        $dipakai = $this->db->table('detail_transaksi')->where('produk_id', $id)->countAllResults();

        if ($dipakai > 0) {
            return redirect()->to('/produk')->with(
                'error',
                'Produk sudah pernah terjual dan menjadi bagian riwayat transaksi, sehingga tidak dapat dihapus.'
            );
        }

        $this->hapusFotoLama($produk['foto']);
        $this->model->delete($id);

        return redirect()->to('/produk')->with('success', 'Produk "' . $produk['nama_produk'] . '" berhasil dihapus.');
    }

    /**
     * @param array<int|string, mixed> $input
     * @return array{0: bool, 1: string}
     */
    private function validasiInput(array $input): array
    {
        $nama      = trim((string) ($input['nama_produk'] ?? ''));
        $kategori  = (int) ($input['kategori_id'] ?? 0);
        $modal     = (float) ($input['harga_modal'] ?? 0);
        $jual      = (float) ($input['harga_jual'] ?? 0);

        if ($nama === '') {
            return [false, 'Nama produk wajib diisi.'];
        }

        if ($kategori <= 0) {
            return [false, 'Kategori produk wajib dipilih.'];
        }

        if ($modal <= 0) {
            return [false, 'Harga modal (HPP) harus lebih dari 0.'];
        }

        if ($jual <= 0) {
            return [false, 'Harga jual harus lebih dari 0.'];
        }

        if ($jual < $modal) {
            return [false, 'Harga jual tidak boleh lebih kecil dari harga modal.'];
        }

        if ((int) ($input['stok'] ?? 0) < 0) {
            return [false, 'Jumlah stok tidak boleh negatif.'];
        }

        return [true, ''];
    }

    private function kodeSudahAda(string $kode, ?int $kecualiId = null): bool
    {
        $builder = $this->db->table('produk')->where('kode_produk', $kode);

        if ($kecualiId !== null) {
            $builder->where('id !=', $kecualiId);
        }

        return $builder->countAllResults() > 0;
    }

    private function simpanFoto(): string
    {
        $file = $this->request->getFile('foto');

        if ($file === null || ! $file->isValid() || $file->hasMoved()) {
            return '';
        }

        $nama    = 'produk-' . time() . '-' . random_int(1000, 9999) . '.' . $file->getExtension();
        $storage = new \App\Libraries\SupabaseStorage();

        if ($storage->isConfigured()) {
            $url = $storage->upload($file->getTempName(), 'produk/' . $nama, $file->getMimeType());
            if ($url !== null) {
                return $url;
            }
        }

        $folder = FCPATH . 'assets/img/produk';

        if (! is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $file->move($folder, $nama);

        return $nama;
    }

    /**
     * Foto hanya boleh berupa gambar dengan ukuran wajar agar folder
     * assets tidak dipakai untuk menyimpan berkas berbahaya.
     *
     * @return array{0: bool, 1: string}
     */
    private function validasiFoto(): array
    {
        $file = $this->request->getFile('foto');

        if ($file === null || ! $file->isValid() || $file->hasMoved()) {
            return [true, ''];
        }

        $ekstensiAman = ['jpg', 'jpeg', 'png', 'webp'];
        $mimeAman     = ['image/jpeg', 'image/png', 'image/webp'];

        if (! in_array(strtolower($file->getExtension()), $ekstensiAman, true)) {
            return [false, 'Format foto harus JPG, PNG, atau WEBP.'];
        }

        if (! in_array($file->getMimeType(), $mimeAman, true)) {
            return [false, 'Berkas foto tidak dikenali sebagai gambar.'];
        }

        if ($file->getSize() > 1048576) {
            return [false, 'Ukuran foto maksimal 1 MB.'];
        }

        return [true, ''];
    }

    private function hapusFotoLama(?string $foto): void
    {
        if ($foto === null || $foto === '') {
            return;
        }

        if (str_starts_with($foto, 'http://') || str_starts_with($foto, 'https://')) {
            (new \App\Libraries\SupabaseStorage())->delete($foto);
            return;
        }

        $path = FCPATH . 'assets/img/produk/' . basename($foto);

        if (is_file($path)) {
            unlink($path);
        }
    }
}