<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/** php spark db:seed DatabaseSeeder  -> user + pengaturan toko */
class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call('UserSeeder');
        $this->call('SettingSeeder');
    }
}
