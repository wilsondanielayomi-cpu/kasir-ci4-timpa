<?php

namespace App\Models;

use CodeIgniter\Database\BaseConnection;
use Config\Database;

/**
 * Semua query laporan. Hanya transaksi berstatus "completed" yang dihitung.
 * Filter ($f) yang dikenali: user_id, payment
 */
class ReportModel
{
    private BaseConnection $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    /** @return array{0:string,1:string} batas awal (>=) dan akhir (<) */
    private function bounds(string $from, string $to): array
    {
        return [$from . ' 00:00:00', date('Y-m-d', strtotime($to . ' +1 day')) . ' 00:00:00'];
    }

    private function cond(string $a, string $from, string $to, array $f, array &$binds): string
    {
        [$s, $e] = $this->bounds($from, $to);
        $binds   = [$s, $e];
        $sql     = " {$a}.status = 'completed' AND {$a}.deleted_at IS NULL AND {$a}.created_at >= ? AND {$a}.created_at < ? ";
        if (! empty($f['user_id'])) {
            $sql .= " AND {$a}.user_id = ? ";
            $binds[] = (int) $f['user_id'];
        }
        if (! empty($f['payment'])) {
            $sql .= " AND {$a}.payment_method = ? ";
            $binds[] = $f['payment'];
        }

        return $sql;
    }

    public function summary(string $from, string $to, array $f = []): array
    {
        $binds = [];
        $w     = $this->cond('t', $from, $to, $f, $binds);

        $t = $this->db->query(
            "SELECT COUNT(*) AS trx, COALESCE(SUM(t.subtotal),0) AS subtotal, COALESCE(SUM(t.discount_amount),0) AS discount,
                    COALESCE(SUM(t.tax_amount),0) AS tax, COALESCE(SUM(t.total),0) AS total
               FROM transactions t WHERE {$w}",
            $binds
        )->getRowArray();

        $i = $this->db->query(
            "SELECT COALESCE(SUM(ti.quantity),0) AS qty, COALESCE(SUM(ti.cost_price * ti.quantity),0) AS cogs
               FROM transaction_items ti JOIN transactions t ON t.id = ti.transaction_id WHERE {$w}",
            $binds
        )->getRowArray();

        $trx      = (int) $t['trx'];
        $subtotal = (float) $t['subtotal'];
        $discount = (float) $t['discount'];
        $cogs     = (float) $i['cogs'];

        return [
            'trx' => $trx, 'qty' => (int) $i['qty'], 'subtotal' => $subtotal, 'discount' => $discount,
            'tax' => (float) $t['tax'], 'total' => (float) $t['total'], 'cogs' => $cogs,
            'profit' => $subtotal - $discount - $cogs,
            'avg' => $trx > 0 ? (float) $t['total'] / $trx : 0.0,
        ];
    }

    /** Rekap per hari (group=day) atau per bulan (group=month); periode kosong diisi nol. */
    public function periods(string $from, string $to, string $group = 'day', array $f = []): array
    {
        $fmt   = $group === 'month' ? '%Y-%m' : '%Y-%m-%d';
        $binds = [];
        $w     = $this->cond('t', $from, $to, $f, $binds);

        $rows = $this->db->query(
            "SELECT DATE_FORMAT(t.created_at, '{$fmt}') AS period, COUNT(*) AS trx, SUM(t.subtotal) AS subtotal,
                    SUM(t.discount_amount) AS discount, SUM(t.tax_amount) AS tax, SUM(t.total) AS total
               FROM transactions t WHERE {$w} GROUP BY period ORDER BY period",
            $binds
        )->getResultArray();
        $items = $this->db->query(
            "SELECT DATE_FORMAT(t.created_at, '{$fmt}') AS period, SUM(ti.quantity) AS qty, SUM(ti.cost_price * ti.quantity) AS cogs
               FROM transaction_items ti JOIN transactions t ON t.id = ti.transaction_id WHERE {$w} GROUP BY period",
            $binds
        )->getResultArray();
        $itemMap = array_column($items, null, 'period');
        $map     = array_column($rows, null, 'period');

        $out = [];
        if ($group === 'month') {
            $cur = strtotime(date('Y-m-01', strtotime($from)));
            $end = strtotime(date('Y-m-01', strtotime($to)));
            for (; $cur <= $end; $cur = strtotime('+1 month', $cur)) {
                $key = date('Y-m', $cur);
                $out[$key] = $this->periodRow($key, nama_bulan((int) date('n', $cur)) . ' ' . date('Y', $cur), $map[$key] ?? null, $itemMap[$key] ?? null);
            }
        } else {
            $cur = strtotime($from);
            $end = strtotime($to);
            for (; $cur <= $end; $cur = strtotime('+1 day', $cur)) {
                $key = date('Y-m-d', $cur);
                $out[$key] = $this->periodRow($key, tgl($key, false), $map[$key] ?? null, $itemMap[$key] ?? null);
            }
        }

        return array_values($out);
    }

    private function periodRow(string $key, string $label, ?array $r, ?array $i): array
    {
        $subtotal = (float) ($r['subtotal'] ?? 0);
        $discount = (float) ($r['discount'] ?? 0);
        $cogs     = (float) ($i['cogs'] ?? 0);

        return [
            'period' => $key, 'label' => $label, 'trx' => (int) ($r['trx'] ?? 0), 'qty' => (int) ($i['qty'] ?? 0),
            'subtotal' => $subtotal, 'discount' => $discount, 'tax' => (float) ($r['tax'] ?? 0),
            'total' => (float) ($r['total'] ?? 0), 'cogs' => $cogs, 'profit' => $subtotal - $discount - $cogs,
        ];
    }

    public function byPayment(string $from, string $to, array $f = []): array
    {
        $binds = [];
        $w     = $this->cond('t', $from, $to, $f, $binds);

        return $this->db->query(
            "SELECT t.payment_method AS method, COUNT(*) AS trx, SUM(t.total) AS total
               FROM transactions t WHERE {$w} GROUP BY t.payment_method ORDER BY total DESC",
            $binds
        )->getResultArray();
    }

    public function byCashier(string $from, string $to, array $f = []): array
    {
        $binds = [];
        $w     = $this->cond('t', $from, $to, $f, $binds);

        return $this->db->query(
            "SELECT t.user_id, COALESCE(u.full_name, '(dihapus)') AS name, COUNT(*) AS trx, SUM(t.total) AS total
               FROM transactions t LEFT JOIN users u ON u.id = t.user_id
              WHERE {$w} GROUP BY t.user_id, u.full_name ORDER BY total DESC",
            $binds
        )->getResultArray();
    }

    public function topProducts(string $from, string $to, array $f = [], int $limit = 0, string $order = 'qty'): array
    {
        $binds = [];
        $w     = $this->cond('t', $from, $to, $f, $binds);
        $ord   = $order === 'revenue' ? 'revenue' : ($order === 'profit' ? 'profit' : 'qty');
        $lim   = $limit > 0 ? ' LIMIT ' . (int) $limit : '';

        $rows = $this->db->query(
            "SELECT ti.product_id, MAX(ti.product_code) AS code, MAX(ti.product_name) AS name,
                    SUM(ti.quantity) AS qty, SUM(ti.subtotal) AS revenue, SUM(ti.cost_price * ti.quantity) AS cogs,
                    SUM(ti.subtotal) - SUM(ti.cost_price * ti.quantity) AS profit
               FROM transaction_items ti JOIN transactions t ON t.id = ti.transaction_id
              WHERE {$w} GROUP BY ti.product_id ORDER BY {$ord} DESC, name ASC{$lim}",
            $binds
        )->getResultArray();

        foreach ($rows as &$r) {
            $r['qty']     = (int) $r['qty'];
            $r['revenue'] = (float) $r['revenue'];
            $r['cogs']    = (float) $r['cogs'];
            $r['profit']  = (float) $r['profit'];
        }

        return $rows;
    }

    /** Daftar transaksi lengkap (untuk ekspor) */
    public function transactions(string $from, string $to, array $f = []): array
    {
        $binds = [];
        $w     = $this->cond('t', $from, $to, $f, $binds);

        return $this->db->query(
            "SELECT t.*, u.full_name AS cashier_name,
                    (SELECT COALESCE(SUM(ti.quantity),0) FROM transaction_items ti WHERE ti.transaction_id = t.id) AS qty,
                    (SELECT COALESCE(SUM(ti.cost_price * ti.quantity),0) FROM transaction_items ti WHERE ti.transaction_id = t.id) AS cogs
               FROM transactions t LEFT JOIN users u ON u.id = t.user_id
              WHERE {$w} ORDER BY t.created_at",
            $binds
        )->getResultArray();
    }

    public function stockReport(array $f = []): array
    {
        $sql   = 'SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE p.deleted_at IS NULL';
        $binds = [];
        if (! empty($f['category_id'])) {
            $sql .= ' AND p.category_id = ?';
            $binds[] = (int) $f['category_id'];
        }
        if (($f['stock'] ?? '') === 'low') {
            $sql .= ' AND p.stock <= p.min_stock';
        } elseif (($f['stock'] ?? '') === 'empty') {
            $sql .= ' AND p.stock <= 0';
        }

        return $this->db->query($sql . ' ORDER BY c.name, p.name', $binds)->getResultArray();
    }

    public function lowStock(int $limit = 8): array
    {
        return $this->db->query(
            'SELECT id, code, name, stock, min_stock, unit FROM products
              WHERE deleted_at IS NULL AND is_active = 1 AND stock <= min_stock
              ORDER BY stock ASC, name ASC LIMIT ' . (int) $limit
        )->getResultArray();
    }

    public function lowStockCount(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) AS n FROM products WHERE deleted_at IS NULL AND is_active = 1 AND stock <= min_stock')->getRow()->n;
    }

    public function recent(int $limit = 8, ?int $userId = null): array
    {
        $sql   = 'SELECT t.id, t.invoice_number, t.total, t.status, t.payment_method, t.created_at, u.full_name AS cashier_name
                    FROM transactions t LEFT JOIN users u ON u.id = t.user_id WHERE t.deleted_at IS NULL';
        $binds = [];
        if ($userId) {
            $sql .= ' AND t.user_id = ?';
            $binds[] = $userId;
        }

        return $this->db->query($sql . ' ORDER BY t.id DESC LIMIT ' . (int) $limit, $binds)->getResultArray();
    }
}
