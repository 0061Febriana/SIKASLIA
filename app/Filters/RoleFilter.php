<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * RoleFilter
 *
 * Role-based authorization filter.
 * Usage in routes: 'role:admin' or 'role:kasir'
 * Multiple roles: 'role:admin,kasir'
 */
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (session()->get('logged_in') !== true) {
            return redirect()->to('/login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses sistem.');
        }

        $userRole = session()->get('role');

        if ($arguments === null || $arguments === '') {
            return null;
        }

        // Handle both string and array arguments
        if (is_array($arguments)) {
            $allowedRoles = array_map('trim', $arguments);
        } else {
            $allowedRoles = array_map('trim', explode(',', $arguments));
        }

        if (!in_array($userRole, $allowedRoles, true)) {
            // Redirect to appropriate home based on role
            $home = $userRole === 'kasir' ? '/kasir' : '/dashboard';
            return redirect()->to($home)
                ->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return $response;
    }
}