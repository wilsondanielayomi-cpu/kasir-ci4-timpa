<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = ['username', 'email', 'password', 'full_name', 'role', 'is_active'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $skipValidation = true; // validasi dilakukan di controller

    protected $allowCallbacks = true;
    protected $beforeInsert   = ['hashPassword'];
    protected $beforeUpdate   = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (! empty($data['data']['password'])) {
            // jangan hash dua kali kalau sudah berbentuk hash bcrypt/argon
            if (! preg_match('/^\$(2y|argon2id?)\$/', $data['data']['password'])) {
                $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
            }
        } else {
            unset($data['data']['password']);
        }

        return $data;
    }

    public function countActiveAdmins(?int $exceptId = null): int
    {
        $b = $this->where('role', 'admin')->where('is_active', 1);
        if ($exceptId) {
            $b->where('id !=', $exceptId);
        }

        return $b->countAllResults();
    }
}
