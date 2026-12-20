<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/** Wajib login. Role & status user dicek ulang ke database tiap request. */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $isAjax  = $request->isAJAX() || str_contains((string) $request->getHeaderLine('Accept'), 'application/json');

        $user = null;
        if ($session->get('logged_in') && $session->get('user_id')) {
            $user = model(UserModel::class)->find((int) $session->get('user_id'));
            if ($user && (int) $user['is_active'] !== 1) {
                $user = null;
            }
        }

        if (! $user) {
            $session->remove(['logged_in', 'user_id', 'username', 'full_name', 'role']);

            if ($isAjax) {
                return service('response')->setStatusCode(401)->setJSON([
                    'ok' => false, 'message' => 'Sesi login berakhir, silakan login ulang.',
                ]);
            }
            if ($request->is('get')) {
                $path = trim(uri_string(), '/');
                $qs   = $request->getUri()->getQuery();
                $session->set('intended', $path . ($qs !== '' ? '?' . $qs : ''));
            }

            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // sinkronkan data sesi dengan database
        $session->set([
            'full_name' => $user['full_name'],
            'role'      => $user['role'],
            'username'  => $user['username'],
        ]);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
