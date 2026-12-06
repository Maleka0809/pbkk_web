<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Sesi Anda telah berakhir. Silakan login kembali.');
        }

        $userRole = (string) session()->get('role_name');
        if (! empty($arguments) && ! in_array($userRole, $arguments, true)) {
            $target = match ($userRole) {
                'admin'     => '/admin/dashboard',
                'organizer' => '/organizer/dashboard',
                'officer'   => '/officer/scanner',
                default     => '/customer/dashboard',
            };
            return redirect()->to($target)->with('error', 'Otorisasi ditolak: Hak akses role (' . esc($userRole) . ') tidak mencukupi.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
