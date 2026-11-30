<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\PengaturanModel;

/**
 * Kategori
 *
 * MOD-03 Master Data Produk & Kategori (bagian kategori).
 */
class Kategori extends BaseController
{
    public function index()
    {
        return view('kategori/index', [
            'title'      => 'Kelola Kategori',
            'kategori'   => (new KategoriModel())->denganJumlahProduk(),
            'pengaturan' => (new PengaturanModel())->semuaPengaturan(),
        ]);
    }

    public function simpan()
    {
        $nama      = trim((string) $this->request->getPost('nama_kategori'));
        $keterangan = trim((string) $this->request->getPost('keterangan'));

        if ($nama === '') {
            return redirect()->to('/kategori')->with('error', 'Nama kategori wajib diisi.');
        }

        $model = new KategoriModel();

        if ($this->sudahAda($model, $nama)) {
            return redirect()->to('/kategori')->with('error', 'Kategori "' . $nama . '" sudah ada.');
        }

        $model->save(['nama_kategori' => $nama, 'keterangan' => $keterangan]);

        return redirect()->to('/kategori')->with('success', 'Kategori "' . $nama . '" berhasil ditambahkan.');
    }

    public function update()
    {
        $id         = (int) $this->request->getPost('id');
        $nama       = trim((string) $this->request->getPost('nama_kategori'));
        $keterangan = trim((string) $this->request->getPost('keterangan'));

        if ($id <= 0 || $nama === '') {
            return redirect()->to('/kategori')->with('error', 'Data kategori tidak lengkap.');
        }

        $model = new KategoriModel();

        if ($this->sudahAda($model, $nama, $id)) {
            return redirect()->to('/kategori')->with('error', 'Kategori "' . $nama . '" sudah digunakan.');
        }

        $model->update($id, ['nama_kategori' => $nama, 'keterangan' => $keterangan]);

        return redirect()->to('/kategori')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function hapus(int $id)
    {
        $model = new KategoriModel();
        $kategori = $model->find($id);

        if ($kategori === null) {
            return redirect()->to('/kategori')->with('error', 'Kategori tidak ditemukan.');
        }

        $jumlahProduk = $this->db->table('produk')->where('kategori_id', $id)->countAllResults();

        if ($jumlahProduk > 0) {
            return redirect()->to('/kategori')->with(
                'error',
                'Kategori masih memiliki ' . $jumlahProduk . ' produk. Pindahkan atau hapus produk terlebih dahulu.'
            );
        }

        $model->delete($id);

        return redirect()->to('/kategori')->with('success', 'Kategori "' . $kategori['nama_kategori'] . '" berhasil dihapus.');
    }

    private function sudahAda(KategoriModel $model, string $nama, ?int $kecualiId = null): bool
    {
        $builder = $this->db->table('kategori')->where('nama_kategori', $nama);

        if ($kecualiId !== null) {
            $builder->where('id !=', $kecualiId);
        }

        return $builder->countAllResults() > 0;
    }
}