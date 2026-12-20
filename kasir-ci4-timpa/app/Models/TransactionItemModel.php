<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionItemModel extends Model
{
    protected $table            = 'transaction_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'transaction_id', 'product_id', 'product_name', 'product_code',
        'price', 'quantity', 'subtotal'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'transaction_id' => 'required|integer',
        'product_id'     => 'required|integer',
        'quantity'       => 'required|integer|greater_than[0]',
        'price'          => 'required|numeric',
    ];

    public function getItemsByTransaction($transactionId)
    {
        return $this->where('transaction_id', $transactionId)->findAll();
    }
}
