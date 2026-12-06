<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman tersebut.');
        }

        if ($arguments !== null && ! empty($arguments)) {
            $userRole = session()->get('role_name');
            if (! in_array($userRole, $arguments, true)) {
                return redirect()->to($this->dashboardByRole($userRole))
                    ->with('error', 'Akses ditolak: Anda tidak memiliki izin untuk halaman tersebut.');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }

    private function dashboardByRole(?string $role): string
    {
        return match ($role) {
            'admin'     => '/admin/dashboard',
            'organizer' => '/organizer/dashboard',
            'officer'   => '/officer/scanner',
            default     => '/customer/dashboard',
        };
    }
}
