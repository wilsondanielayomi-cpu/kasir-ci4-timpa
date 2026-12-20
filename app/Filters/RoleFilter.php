<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/** Pemakaian di route: ['filter' => 'role:admin'] */
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $allowed = $arguments ?: ['admin'];
        if (in_array(session('role'), $allowed, true)) {
            return;
        }

        $isAjax = $request->isAJAX() || str_contains((string) $request->getHeaderLine('Accept'), 'application/json');
        if ($isAjax) {
            return service('response')->setStatusCode(403)->setJSON(['ok' => false, 'message' => 'Anda tidak punya akses.']);
        }

        return redirect()->to('/dashboard')->with('error', 'Anda tidak punya akses ke halaman tersebut.');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
