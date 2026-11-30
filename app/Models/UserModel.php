<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * UserModel
 *
 * MOD-01 Autentikasi & Pengguna.
 * Menyimpan data pengelola warung / kasir yang dapat mengakses sistem.
 */
class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = false;
    protected $allowedFields    = ['username', 'password', 'nama_lengkap', 'role'];

    /**
     * Validasi username + password menggunakan password_verify().
     * Mengembalikan data user bila valid, null bila tidak.
     */
    public function cekLogin(string $username, string $password): ?array
    {
        $user = $this->where('username', $username)->first();

        if ($user === null) {
            return null;
        }

        return password_verify($password, $user['password']) ? $user : null;
    }

    /**
     * Mengambil seluruh data pengguna
     */
    public function semuaPengguna(): array
    {
        return $this->orderBy('id', 'ASC')->findAll();
    }
}