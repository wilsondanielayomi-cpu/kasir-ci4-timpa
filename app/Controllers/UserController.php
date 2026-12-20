<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class UserController extends BaseController
{
    private UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    public function index()
    {
        return view('users/index', ['title' => 'Pengguna', 'rows' => $this->users->orderBy('role')->orderBy('full_name')->findAll()]);
    }

    public function create()
    {
        return view('users/form', ['title' => 'Tambah Pengguna', 'user' => null]);
    }

    public function store()
    {
        $rules = $this->rules(null) + ['password' => 'required|min_length[6]|max_length[100]'];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->users->insert($this->payload() + ['password' => (string) $this->request->getPost('password')]);

        return redirect()->to('/users')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        return view('users/form', ['title' => 'Edit Pengguna', 'user' => $this->find($id)]);
    }

    public function update(int $id)
    {
        $user  = $this->find($id);
        $rules = $this->rules($id) + ['password' => 'permit_empty|min_length[6]|max_length[100]'];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->payload();
        if ($user['role'] === 'admin' && ($data['role'] !== 'admin' || $data['is_active'] !== 1)
            && $this->users->countActiveAdmins($id) === 0) {
            return redirect()->back()->withInput()->with('error', 'Minimal harus ada satu admin aktif. Perubahan dibatalkan.');
        }

        $pass = (string) $this->request->getPost('password');
        if ($pass !== '') {
            $data['password'] = $pass;
        }
        $this->users->update($id, $data);

        return redirect()->to('/users')->with('success', 'Data pengguna diperbarui.');
    }

    public function delete(int $id)
    {
        $user = $this->find($id);
        if ($id === (int) session('user_id')) {
            return redirect()->to('/users')->with('error', 'Anda tidak bisa menghapus akun yang sedang dipakai.');
        }
        if ($user['role'] === 'admin' && $this->users->countActiveAdmins($id) === 0) {
            return redirect()->to('/users')->with('error', 'Tidak bisa menghapus admin terakhir.');
        }
        $this->users->delete($id);

        return redirect()->to('/users')->with('success', 'Pengguna "' . $user['full_name'] . '" dihapus. Riwayat transaksinya tetap tersimpan.');
    }

    private function find(int $id): array
    {
        $u = $this->users->find($id);
        if (! $u) {
            throw PageNotFoundException::forPageNotFound('Pengguna tidak ditemukan.');
        }

        return $u;
    }

    private function rules(?int $id): array
    {
        $uUser  = $id ? "is_unique[users.username,id,{$id}]" : 'is_unique[users.username]';
        $uEmail = $id ? "is_unique[users.email,id,{$id}]" : 'is_unique[users.email]';

        return [
            'username'  => "required|alpha_dash|min_length[3]|max_length[50]|{$uUser}",
            'email'     => "required|valid_email|max_length[100]|{$uEmail}",
            'full_name' => 'required|max_length[100]',
            'role'      => 'required|in_list[admin,kasir]',
        ];
    }

    private function payload(): array
    {
        $r = $this->request;

        return [
            'username'  => trim((string) $r->getPost('username')),
            'email'     => trim((string) $r->getPost('email')),
            'full_name' => trim((string) $r->getPost('full_name')),
            'role'      => (string) $r->getPost('role'),
            'is_active' => $r->getPost('is_active') ? 1 : 0,
        ];
    }
}
