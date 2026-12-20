<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * Darurat: lupa password / akun admin tidak bisa login.
 *   php spark kasir:reset-admin            -> password admin menjadi admin123
 *   php spark kasir:reset-admin passbaru   -> password admin menjadi "passbaru"
 */
class ResetAdmin extends BaseCommand
{
    protected $group       = 'Kasir';
    protected $name        = 'kasir:reset-admin';
    protected $description = 'Reset password user "admin" (dibuat otomatis jika belum ada).';
    protected $usage       = 'kasir:reset-admin [password-baru]';

    public function run(array $params)
    {
        $pass = $params[0] ?? 'admin123';
        if (strlen($pass) < 6) {
            CLI::error('Password minimal 6 karakter.');

            return;
        }
        $db   = db_connect();
        $now  = date('Y-m-d H:i:s');
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $row  = $db->table('users')->where('username', 'admin')->get()->getRowArray();

        if ($row) {
            $db->table('users')->where('id', $row['id'])->update([
                'password' => $hash, 'role' => 'admin', 'is_active' => 1, 'deleted_at' => null, 'updated_at' => $now,
            ]);
        } else {
            $db->table('users')->insert([
                'username' => 'admin', 'email' => 'admin@example.com', 'password' => $hash, 'full_name' => 'Administrator',
                'role' => 'admin', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
        CLI::write('Selesai. Login dengan  username: admin  |  password: ' . $pass, 'green');
    }
}
