<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table          = 'transactions';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = [
        'invoice_number', 'user_id', 'customer_name', 'customer_phone',
        'subtotal', 'discount_type', 'discount_value', 'discount_amount',
        'tax_type', 'tax_value', 'tax_amount', 'total',
        'paid_amount', 'change_amount', 'payment_method', 'status', 'notes',
        'cancelled_at', 'cancelled_by', 'cancel_reason',
    ];
    protected $useTimestamps  = true;
    protected $deletedField   = 'deleted_at';
    protected $skipValidation = true;

    private function applyFilters(array $f): self
    {
        if (! empty($f['user_id'])) {
            $this->where('transactions.user_id', (int) $f['user_id']);
        }
        if (! empty($f['q'])) {
            $this->groupStart()
                 ->like('transactions.invoice_number', $f['q'])
                 ->orLike('transactions.customer_name', $f['q'])
                 ->groupEnd();
        }
        if (! empty($f['status'])) {
            $this->where('transactions.status', $f['status']);
        }
        if (! empty($f['payment'])) {
            $this->where('transactions.payment_method', $f['payment']);
        }
        if (! empty($f['from'])) {
            $this->where('transactions.created_at >=', $f['from'] . ' 00:00:00');
        }
        if (! empty($f['to'])) {
            $this->where('transactions.created_at <', date('Y-m-d', strtotime($f['to'] . ' +1 day')) . ' 00:00:00');
        }

        return $this;
    }

    /** Daftar transaksi + nama kasir, dengan filter. Siap paginate(). */
    public function listing(array $f = []): self
    {
        $this->select('transactions.*, users.full_name AS cashier_name')
             ->join('users', 'users.id = transactions.user_id', 'left');

        return $this->applyFilters($f)->orderBy('transactions.id', 'DESC');
    }

    /** Ringkasan (jumlah & total transaksi selesai) untuk filter yang sama */
    public function summary(array $f = []): array
    {
        $row = $this->applyFilters($f)
            ->select("COUNT(*) AS cnt, COALESCE(SUM(CASE WHEN transactions.status = 'completed' THEN transactions.total ELSE 0 END), 0) AS sum_total", false)
            ->first();

        return ['count' => (int) ($row['cnt'] ?? 0), 'total' => (float) ($row['sum_total'] ?? 0)];
    }

    public function detail(int $id): ?array
    {
        return $this->select('transactions.*, users.full_name AS cashier_name, canc.full_name AS cancelled_by_name')
                    ->join('users', 'users.id = transactions.user_id', 'left')
                    ->join('users AS canc', 'canc.id = transactions.cancelled_by', 'left')
                    ->where('transactions.id', $id)
                    ->first();
    }
}
