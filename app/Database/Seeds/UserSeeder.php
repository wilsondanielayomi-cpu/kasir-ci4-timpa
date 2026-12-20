<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $now   = date('Y-m-d H:i:s');
        $users = [
            ['username' => 'admin', 'email' => 'admin@example.com', 'full_name' => 'Administrator', 'role' => 'admin', 'pass' => 'admin123'],
            ['username' => 'kasir', 'email' => 'kasir@example.com', 'full_name' => 'Kasir Demo',    'role' => 'kasir', 'pass' => 'kasir123'],
        ];

        foreach ($users as $u) {
            $exists = $this->db->table('users')->where('username', $u['username'])->countAllResults();
            if ($exists > 0) {
                continue; // jangan timpa user yang sudah ada
            }
            $this->db->table('users')->insert([
                'username'   => $u['username'],
                'email'      => $u['email'],
                'password'   => password_hash($u['pass'], PASSWORD_DEFAULT),
                'full_name'  => $u['full_name'],
                'role'       => $u['role'],
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
