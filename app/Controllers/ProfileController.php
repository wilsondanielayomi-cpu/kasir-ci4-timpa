<?php

namespace App\Controllers;

use App\Models\UserModel;

class ProfileController extends BaseController
{
    public function index()
    {
        return view('profile/index', ['title' => 'Profil Saya', 'user' => model(UserModel::class)->find((int) session('user_id'))]);
    }

    public function update()
    {
        $id = (int) session('user_id');
        if (! $this->validate([
            'full_name' => 'required|max_length[100]',
            'email'     => "required|valid_email|max_length[100]|is_unique[users.email,id,{$id}]",
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        model(UserModel::class)->update($id, [
            'full_name' => trim((string) $this->request->getPost('full_name')),
            'email'     => trim((string) $this->request->getPost('email')),
        ]);

        return redirect()->to('/profile')->with('success', 'Profil diperbarui.');
    }

    public function password()
    {
        $id   = (int) session('user_id');
        $user = model(UserModel::class)->find($id);

        if (! $this->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min_length[6]|max_length[100]',
            'confirm_password' => 'required|matches[new_password]',
        ])) {
            return redirect()->to('/profile')->with('errors', $this->validator->getErrors());
        }
        if (! password_verify((string) $this->request->getPost('current_password'), $user['password'])) {
            return redirect()->to('/profile')->with('errors', ['current_password' => 'Password saat ini salah.']);
        }

        model(UserModel::class)->update($id, ['password' => (string) $this->request->getPost('new_password')]);

        return redirect()->to('/profile')->with('success', 'Password berhasil diganti.');
    }
}
