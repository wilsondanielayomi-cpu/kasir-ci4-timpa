<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function index()
    {
        return redirect()->to(session('logged_in') ? '/dashboard' : '/login');
    }

    public function login()
    {
        if (session('logged_in')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    public function attempt()
    {
        $throttler = service('throttler');
        if ($throttler->check('login-' . md5((string) $this->request->getIPAddress()), 10, MINUTE) === false) {
            return redirect()->to('/login')->withInput()->with('error', 'Terlalu banyak percobaan login. Tunggu sebentar lalu coba lagi.');
        }

        if (! $this->validate([
            'username' => 'required|max_length[100]',
            'password' => 'required|max_length[255]',
        ])) {
            return redirect()->to('/login')->withInput()->with('error', 'Username dan password wajib diisi.');
        }

        $login = trim((string) $this->request->getPost('username'));
        $user  = model(UserModel::class)
            ->groupStart()->where('username', $login)->orWhere('email', $login)->groupEnd()
            ->first();

        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->to('/login')->withInput()->with('error', 'Username atau password salah.');
        }
        if ((int) $user['is_active'] !== 1) {
            return redirect()->to('/login')->withInput()->with('error', 'Akun ini dinonaktifkan. Hubungi admin.');
        }

        $intended = (string) session('intended');
        session()->regenerate(true);
        session()->set([
            'logged_in' => true,
            'user_id'   => (int) $user['id'],
            'username'  => $user['username'],
            'full_name' => $user['full_name'],
            'role'      => $user['role'],
        ]);

        // hanya izinkan alamat di dalam aplikasi ini
        if ($intended !== '' && ! str_contains($intended, '://') && ! str_starts_with($intended, '//') && ! str_starts_with($intended, 'login')) {
            return redirect()->to('/' . ltrim($intended, '/'));
        }

        return redirect()->to($user['role'] === 'kasir' ? '/pos' : '/dashboard');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Anda sudah keluar.');
    }
}
