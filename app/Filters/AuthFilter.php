<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * AuthFilter
 *
 * MOD-01 Autentikasi & Pengguna.
 *
 * Filter ini dipasang pada seluruh route yang terproteksi (lihat
 * app/Config/Filters.php). Jika pengguna belum memiliki sesi login
 * yang valid, request akan diarahkan ke halaman login.
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (session()->get('logged_in') === true) {
            return null;
        }

        // Simpan tujuan agar setelah login kasir kembali ke halaman tersebut
        session()->set('redirect_after_login', current_url());

        return redirect()->to('/login')
            ->with('error', 'Silakan login terlebih dahulu untuk mengakses sistem.');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return $response;
    }
}