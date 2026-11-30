<?php

namespace App\Controllers;

use App\Models\PengaturanModel;

/**
 * Pengaturan
 *
 * Konfigurasi identitas usaha yang dipakai pada struk (MOD-05)
 * dan konfigurasi QRIS yang dipakai pada modul kasir (MOD-04).
 */
class Pengaturan extends BaseController
{
    public function index()
    {
        return view('pengaturan/index', [
            'title'      => 'Pengaturan',
            'pengaturan' => (new PengaturanModel())->semuaPengaturan(),
        ]);
    }

    public function simpanUsaha()
    {
        $model = new PengaturanModel();

        $model->simpan('nama_usaha', trim((string) $this->request->getPost('nama_usaha')));
        $model->simpan('nama_pemilik', trim((string) $this->request->getPost('nama_pemilik')));
        $model->simpan('alamat_usaha', trim((string) $this->request->getPost('alamat_usaha')));
        $model->simpan('telepon_usaha', trim((string) $this->request->getPost('telepon_usaha')));

        return redirect()->to('/pengaturan')->with('success', 'Identitas usaha berhasil disimpan.');
    }

    public function simpanQris()
    {
        $model = new PengaturanModel();

        $model->simpan('qris_nmid', trim((string) $this->request->getPost('qris_nmid')));
        $model->simpan('qris_nama_merchant', trim((string) $this->request->getPost('qris_nama_merchant')));

        $file = $this->request->getFile('qris_gambar');

        if ($file !== null && $file->isValid() && ! $file->hasMoved()) {
            $ekstensiAman = ['jpg', 'jpeg', 'png', 'webp'];
            $mimeAman     = ['image/jpeg', 'image/png', 'image/webp'];

            if (! in_array(strtolower($file->getExtension()), $ekstensiAman, true)
                || ! in_array($file->getMimeType(), $mimeAman, true)
                || $file->getSize() > 1048576
            ) {
                return redirect()->to('/pengaturan')->with(
                    'error',
                    'Gambar QRIS harus berupa JPG, PNG, atau WEBP dengan ukuran maksimal 1 MB.'
                );
            }

            $lama    = $model->semuaPengaturan()['qris_gambar'] ?? '';
            $nama    = 'qris-' . time() . '.' . $file->getExtension();
            $storage = new \App\Libraries\SupabaseStorage();

            if ($storage->isConfigured()) {
                if ($lama !== '' && (str_starts_with($lama, 'http://') || str_starts_with($lama, 'https://'))) {
                    $storage->delete($lama);
                }

                $url = $storage->upload($file->getTempName(), 'qris/' . $nama, $file->getMimeType());
                if ($url !== null) {
                    $model->simpan('qris_gambar', $url);
                    return redirect()->to('/pengaturan')->with('success', 'Konfigurasi QRIS berhasil disimpan.');
                }
            }

            $folder = FCPATH . 'assets/uploads/qris';

            if (! is_dir($folder)) {
                mkdir($folder, 0777, true);
            }

            // Hapus gambar lama agar folder tidak menumpuk
            if ($lama !== '' && ! str_starts_with($lama, 'http') && is_file($folder . '/' . basename($lama))) {
                unlink($folder . '/' . basename($lama));
            }

            $file->move($folder, $nama);

            $model->simpan('qris_gambar', $nama);
        }

        return redirect()->to('/pengaturan')->with('success', 'Konfigurasi QRIS berhasil disimpan.');
    }
}