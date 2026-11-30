<?php

namespace App\Controllers;

use App\Models\PengaturanModel;
use App\Models\UserModel;

/**
 * Auth
 *
 * MOD-01 Autentikasi & Pengguna.
 * Menangani login, logout, session control, dan penggantian kata sandi.
 */
class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('logged_in')) {
            $role = session()->get('role');
            return redirect()->to($role === 'kasir' ? '/kasir' : '/dashboard');
        }

        return view('auth/login', [
            'title'      => 'Login',
            'pengaturan' => (new PengaturanModel())->semuaPengaturan(),
        ]);
    }

    public function login()
    {
        // Validasi CSRF + honeypot sudah ditangani oleh filter global
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        if ($username === '' || $password === '') {
            return redirect()->to('/login')->with('error', 'Username dan kata sandi wajib diisi.');
        }

        $user = (new UserModel())->cekLogin($username, $password);

        if ($user === null) {
            return redirect()->to('/login')->with('error', 'Username atau kata sandi salah.');
        }

        // Session Control: buat sesi baru setiap kali login berhasil
        session()->regenerate(true);
        session()->set([
            'logged_in'          => true,
            'user_id'            => $user['id'],
            'username'           => $user['username'],
            'nama_lengkap'       => $user['nama_lengkap'],
            'role'               => $user['role'],
            'login_pada'         => date('Y-m-d H:i:s'),
        ]);

        $tujuan = $user['role'] === 'kasir' ? '/kasir' : '/dashboard';

        return redirect()->to($tujuan)
            ->with('success', salam_waktu() . ', ' . $user['username'] . '!');
    }

    public function logout()
    {
        session()->remove([
            'logged_in',
            'user_id',
            'username',
            'nama_lengkap',
            'role',
            'login_pada',
            'redirect_after_login',
        ]);
        session()->regenerate();

        return redirect()->to('/login')->with('success', 'Anda telah keluar dari sistem.');
    }

    public function gantiPassword()
    {
        return view('auth/ganti_password', [
            'title'      => 'Ubah Kata Sandi',
            'pengaturan' => (new PengaturanModel())->semuaPengaturan(),
        ]);
    }

    public function simpanPassword()
    {
        $passwordLama = (string) $this->request->getPost('password_lama');
        $passwordBaru = (string) $this->request->getPost('password_baru');
        $konfirmasi   = (string) $this->request->getPost('password_baru_konfirmasi');

        if ($passwordLama === '' || $passwordBaru === '') {
            return redirect()->to('/ganti-password')->with('error', 'Semua kolom kata sandi wajib diisi.');
        }

        if (mb_strlen($passwordBaru) < 6) {
            return redirect()->to('/ganti-password')->with('error', 'Kata sandi baru minimal 6 karakter.');
        }

        if ($passwordBaru !== $konfirmasi) {
            return redirect()->to('/ganti-password')->with('error', 'Konfirmasi kata sandi tidak cocok.');
        }

        $model  = new UserModel();
        $user   = $model->find((int) session()->get('user_id'));

        if ($user === null || ! password_verify($passwordLama, $user['password'])) {
            return redirect()->to('/ganti-password')->with('error', 'Kata sandi lama tidak sesuai.');
        }

        $model->update($user['id'], ['password' => password_hash($passwordBaru, PASSWORD_DEFAULT)]);

        return redirect()->to('/ganti-password')->with('success', 'Kata sandi berhasil diperbarui.');
    }

    /**
     * Endpoint publik untuk memperbarui CSRF token.
     * Dipanggil via fetch() dari JS sebelum submit form kasir,
     * agar sesi yang lama terbuka tidak gagal karena token expired.
     */
    public function csrfRefresh()
    {
        $security = \Config\Services::security();
        return $this->response->setJSON([
            'token' => $security->getHash(),
            'name'  => $security->getTokenName(),
        ]);
    }
}