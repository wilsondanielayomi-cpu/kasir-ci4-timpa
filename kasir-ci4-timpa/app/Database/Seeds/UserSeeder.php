<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'username'  => 'admin',
            'email'     => 'admin@example.com',
            'password'  => password_hash('admin123', PASSWORD_DEFAULT),
            'full_name' => 'Administrator',
            'role'      => 'admin',
            'is_active' => 1,
        ];

        $this->db->table('users')->insert($data);
        
        // Also add a kasir user
        $data2 = [
            'username'  => 'kasir',
            'email'     => 'kasir@example.com',
            'password'  => password_hash('kasir123', PASSWORD_DEFAULT),
            'full_name' => 'Kasir Demo',
            'role'      => 'kasir',
            'is_active' => 1,
        ];

        $this->db->table('users')->insert($data2);
    }
}
