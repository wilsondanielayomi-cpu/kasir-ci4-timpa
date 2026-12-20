<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\I18n\Time;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function attemptLogin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->where('username', $username)->first();

        if ($user && password_verify($password, $user['password']) && $user['is_active']) {
            session()->set([
                'user_id'      => $user['id'],
                'username'     => $user['username'],
                'full_name'    => $user['full_name'],
                'role'         => $user['role'],
                'isLoggedIn'   => true,
            ]);
            return redirect()->to('/dashboard');
        }

        return redirect()->back()->with('error', 'Username/password salah atau akun tidak aktif');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
