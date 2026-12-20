<?php

namespace App\Database\Seeds;

use App\Models\SettingModel;
use CodeIgniter\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        foreach (SettingModel::DEFAULTS as $key => [$value, $desc]) {
            $exists = $this->db->table('settings')->where('key', $key)->countAllResults();
            if ($exists > 0) {
                continue; // jangan timpa pengaturan yang sudah diubah
            }
            $this->db->table('settings')->insert([
                'key'         => $key,
                'value'       => $value,
                'description' => $desc,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        }
    }
}
