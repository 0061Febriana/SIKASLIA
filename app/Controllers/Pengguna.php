<?php

namespace App\Controllers;

use App\Models\PengaturanModel;
use App\Models\UserModel;

/**
 * Pengguna
 *
 * MOD-01 Autentikasi & Pengguna - Manajemen Pengguna.
 * Hanya untuk role admin (Owner).
 * CRUD akun kasir/admin.
 */
class Pengguna extends BaseController
{
    public function index()
    {
        $model = new UserModel();
        $users = $model->orderBy('id', 'ASC')->findAll();

        return view('pengguna/index', [
            'title'      => 'Manajemen Pengguna',
            'users'      => $users,
            'pengaturan' => (new PengaturanModel())->semuaPengaturan(),
        ]);
    }

    public function tambah()
    {
        return view('pengguna/form', [
            'title'      => 'Tambah Pengguna',
            'user'       => null,
            'pengaturan' => (new PengaturanModel())->semuaPengaturan(),
        ]);
    }

    public function simpan()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');
        $namaLengkap = trim((string) $this->request->getPost('nama_lengkap'));
        $role = (string) $this->request->getPost('role');

        // Validasi
        $errors = [];
        if ($username === '') {
            $errors[] = 'Username wajib diisi.';
        }
        if ($password === '') {
            $errors[] = 'Kata sandi wajib diisi.';
        }
        if (mb_strlen($password) < 6) {
            $errors[] = 'Kata sandi minimal 6 karakter.';
        }
        if ($namaLengkap === '') {
            $errors[] = 'Nama lengkap wajib diisi.';
        }
        if (!in_array($role, ['admin', 'kasir'], true)) {
            $errors[] = 'Peran tidak valid.';
        }

        // Cek username unik
        $model = new UserModel();
        if ($model->where('username', $username)->first()) {
            $errors[] = 'Username sudah digunakan.';
        }

        if (!empty($errors)) {
            return redirect()->to('/pengguna/tambah')
                ->with('errors', $errors)
                ->withInput();
        }

        $model->insert([
            'username'      => $username,
            'password'      => password_hash($password, PASSWORD_DEFAULT),
            'nama_lengkap'  => $namaLengkap,
            'role'          => $role,
        ]);

        return redirect()->to('/pengguna')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit($id = null)
    {
        $model = new UserModel();
        $user = $model->find((int) $id);

        if ($user === null) {
            return redirect()->to('/pengguna')
                ->with('error', 'Pengguna tidak ditemukan.');
        }

        return view('pengguna/form', [
            'title'      => 'Edit Pengguna',
            'user'       => $user,
            'pengaturan' => (new PengaturanModel())->semuaPengaturan(),
        ]);
    }

    public function update($id = null)
    {
        $model = new UserModel();
        $user = $model->find((int) $id);

        if ($user === null) {
            return redirect()->to('/pengguna')
                ->with('error', 'Pengguna tidak ditemukan.');
        }

        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');
        $namaLengkap = trim((string) $this->request->getPost('nama_lengkap'));
        $role = (string) $this->request->getPost('role');

        // Validasi
        $errors = [];
        if ($username === '') {
            $errors[] = 'Username wajib diisi.';
        }
        if ($namaLengkap === '') {
            $errors[] = 'Nama lengkap wajib diisi.';
        }
        if (!in_array($role, ['admin', 'kasir'], true)) {
            $errors[] = 'Peran tidak valid.';
        }

        // Cek username unik (kecuali user ini sendiri)
        $existing = $model->where('username', $username)->first();
        if ($existing && (int) $existing['id'] !== (int) $id) {
            $errors[] = 'Username sudah digunakan.';
        }

        if (!empty($errors)) {
            return redirect()->to('/pengguna/edit/' . $id)
                ->with('errors', $errors)
                ->withInput();
        }

        $data = [
            'username'      => $username,
            'nama_lengkap'  => $namaLengkap,
            'role'          => $role,
        ];

        // Hanya update password jika diisi
        if ($password !== '') {
            if (mb_strlen($password) < 6) {
                return redirect()->to('/pengguna/edit/' . $id)
                    ->with('error', 'Kata sandi minimal 6 karakter.')
                    ->withInput();
            }
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $model->update((int) $id, $data);

        return redirect()->to('/pengguna')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function hapus($id = null)
    {
        $model = new UserModel();
        $user = $model->find((int) $id);

        if ($user === null) {
            return redirect()->to('/pengguna')
                ->with('error', 'Pengguna tidak ditemukan.');
        }

        // Proteksi: tidak bisa hapus diri sendiri
        $currentUserId = (int) session()->get('user_id');
        if ((int) $id === $currentUserId) {
            return redirect()->to('/pengguna')
                ->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        $model->delete((int) $id);

        return redirect()->to('/pengguna')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}