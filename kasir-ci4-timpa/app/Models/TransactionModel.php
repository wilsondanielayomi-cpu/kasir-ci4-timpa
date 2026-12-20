<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table            = 'transactions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'invoice_number', 'user_id', 'customer_name', 'customer_phone',
        'subtotal', 'discount_type', 'discount_value', 'tax_type', 'tax_value',
        'total', 'paid_amount', 'change_amount', 'payment_method', 'status', 'notes'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'invoice_number' => 'required|max_length[50]|is_unique[transactions.invoice_number,id,{id}]',
        'user_id'        => 'required|integer',
        'subtotal'       => 'required|numeric',
        'total'          => 'required|numeric',
        'paid_amount'    => 'required|numeric',
    ];

    public function getTransactionsWithUser()
    {
        return $this->select('transactions.*, users.username, users.full_name')
                    ->join('users', 'users.id = transactions.user_id', 'left')
                    ->orderBy('transactions.created_at', 'DESC')
                    ->findAll();
    }

    public function getTransactionWithItems($id)
    {
        $transaction = $this->select('transactions.*, users.username, users.full_name')
                            ->join('users', 'users.id = transactions.user_id', 'left')
                            ->where('transactions.id', $id)
                            ->first();

        if ($transaction) {
            $transaction['items'] = $this->db->table('transaction_items')
                                            ->where('transaction_id', $id)
                                            ->get()
                                            ->getResultArray();
        }

        return $transaction;
    }

    public function generateInvoiceNumber()
    {
        $date = date('Ymd');
        $lastInvoice = $this->like('invoice_number', 'INV-' . $date . '-', 'after')
                            ->orderBy('id', 'DESC')
                            ->first();

        $number = 1;
        if ($lastInvoice) {
            $parts = explode('-', $lastInvoice['invoice_number']);
            $number = (int)$parts[2] + 1;
        }

        return 'INV-' . $date . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    public function getTodayStats()
    {
        $today = date('Y-m-d');
        $builder = $this->db->table($this->table);
        $builder->select('COUNT(*) as total_transactions, SUM(total) as total_sales, SUM(paid_amount) as total_paid')
                ->where('DATE(created_at)', $today)
                ->where('status', 'completed');
        return $builder->get()->getRowArray();
    }
}
