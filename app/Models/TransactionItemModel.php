<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionItemModel extends Model
{
    protected $table         = 'transaction_items';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'transaction_id', 'product_id', 'product_name', 'product_code',
        'price', 'cost_price', 'quantity', 'subtotal',
    ];
    protected $useTimestamps  = true;
    protected $skipValidation = true;

    public function forTransaction(int $transactionId): array
    {
        return $this->where('transaction_id', $transactionId)->orderBy('id')->findAll();
    }
}
