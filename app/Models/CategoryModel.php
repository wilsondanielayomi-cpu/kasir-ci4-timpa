<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table          = 'categories';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = ['name', 'description', 'is_active'];
    protected $useTimestamps  = true;
    protected $deletedField   = 'deleted_at';

    /** Daftar kategori + jumlah produk aktif */
    public function withProductCount(): array
    {
        return $this->db->query(
            'SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.deleted_at IS NULL) AS product_count
             FROM categories c WHERE c.deleted_at IS NULL ORDER BY c.name'
        )->getResultArray();
    }

    public function activeList(): array
    {
        return $this->where('is_active', 1)->orderBy('name')->findAll();
    }
}
