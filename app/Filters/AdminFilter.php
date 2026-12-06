<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $role = session()->get('role_name');
        if (!session()->get('isLoggedIn') || !in_array($role, ['super_admin', 'event_organizer'])) {
            return redirect()->to('/')->with('error', 'Akses ditolak! Halaman ini khusus Admin / Event Organizer.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}