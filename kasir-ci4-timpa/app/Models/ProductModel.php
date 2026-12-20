<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'category_id', 'code', 'name', 'description', 'price', 'cost_price',
        'stock', 'min_stock', 'unit', 'image', 'is_active'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'code'  => 'required|max_length[50]|is_unique[products.code,id,{id}]',
        'name'  => 'required|max_length[150]',
        'price' => 'required|numeric',
        'stock' => 'permit_empty|integer',
    ];

    public function getProductsWithCategory()
    {
        return $this->select('products.*, categories.name as category_name')
                    ->join('categories', 'categories.id = products.category_id', 'left')
                    ->where('products.is_active', 1)
                    ->orderBy('products.name', 'ASC')
                    ->findAll();
    }

    public function getLowStockProducts()
    {
        return $this->where('stock <= min_stock')
                    ->where('is_active', 1)
                    ->orderBy('stock', 'ASC')
                    ->findAll();
    }

    public function searchProducts($keyword)
    {
        return $this->select('products.*, categories.name as category_name')
                    ->join('categories', 'categories.id = products.category_id', 'left')
                    ->groupStart()
                        ->like('products.code', $keyword)
                        ->orLike('products.name', $keyword)
                    ->groupEnd()
                    ->where('products.is_active', 1)
                    ->orderBy('products.name', 'ASC')
                    ->findAll();
    }

    public function reduceStock($productId, $quantity)
    {
        return $this->db->table($this->table)
                        ->where('id', $productId)
                        ->set('stock', 'stock - ' . (int)$quantity, false)
                        ->update();
    }
}
