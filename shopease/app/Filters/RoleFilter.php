<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $sesi = session();

        if ($sesi->get('isLoggedIn') !== true) {
            return redirect()->to('masuk')->with('galat', 'Silakan masuk terlebih dahulu.');
        }

        if ($arguments === null || $arguments === []) {
            return null;
        }

        if (! in_array((string) $sesi->get('role'), $arguments, true)) {
            return redirect()->to('/')->with('galat', 'Halaman tersebut tidak dapat diakses oleh peran Anda.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
