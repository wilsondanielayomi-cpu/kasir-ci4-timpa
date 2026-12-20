<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table          = 'products';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = [
        'category_id', 'code', 'name', 'description', 'price', 'cost_price',
        'stock', 'min_stock', 'unit', 'image', 'is_active',
    ];
    protected $useTimestamps = true;
    protected $deletedField  = 'deleted_at';

    /**
     * Query daftar produk dengan filter. Kembalikan model (siap paginate()).
     * $f: q, category_id, stock (low|empty|ok), status (1|0)
     */
    public function listing(array $f = []): self
    {
        $this->select('products.*, categories.name AS category_name')
             ->join('categories', 'categories.id = products.category_id', 'left');

        if (! empty($f['q'])) {
            $this->groupStart()
                 ->like('products.name', $f['q'])
                 ->orLike('products.code', $f['q'])
                 ->groupEnd();
        }
        if (! empty($f['category_id'])) {
            $this->where('products.category_id', (int) $f['category_id']);
        }
        if (($f['stock'] ?? '') === 'low') {
            $this->where('products.stock <= products.min_stock', null, false)->where('products.stock >', 0);
        } elseif (($f['stock'] ?? '') === 'empty') {
            $this->where('products.stock <=', 0);
        } elseif (($f['stock'] ?? '') === 'ok') {
            $this->where('products.stock > products.min_stock', null, false);
        }
        if (isset($f['status']) && $f['status'] !== '') {
            $this->where('products.is_active', (int) $f['status']);
        }

        return $this->orderBy('products.name', 'ASC');
    }

    /** Untuk layar kasir: semua produk aktif */
    public function forPos(): array
    {
        return $this->select('id, category_id, code, name, price, stock, unit, image')
                    ->where('is_active', 1)
                    ->orderBy('name')
                    ->findAll();
    }

    public function generateCode(): string
    {
        do {
            $code = 'PRD' . date('ymd') . random_int(100, 999);
        } while ($this->withDeleted()->where('code', $code)->countAllResults() > 0);

        return $code;
    }
}
