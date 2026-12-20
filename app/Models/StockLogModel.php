<?php

namespace App\Models;

use CodeIgniter\Model;

class StockLogModel extends Model
{
    protected $table         = 'stock_logs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['product_id', 'user_id', 'type', 'quantity', 'stock_before', 'stock_after', 'note', 'created_at'];
    protected $useTimestamps = false;

    public function forProduct(int $productId, int $limit = 15): array
    {
        return $this->select('stock_logs.*, users.full_name AS user_name')
                    ->join('users', 'users.id = stock_logs.user_id', 'left')
                    ->where('product_id', $productId)
                    ->orderBy('stock_logs.id', 'DESC')
                    ->findAll($limit);
    }
}
