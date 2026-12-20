<?php

namespace App\Libraries;

use App\Models\SettingModel;
use App\Models\TransactionItemModel;
use App\Models\TransactionModel;
use CodeIgniter\Database\BaseConnection;
use Config\Database;

/**
 * Semua proses yang mengubah uang & stok ada di sini, dalam satu transaksi database:
 *  - checkout()    : penjualan baru (harga selalu diambil dari database, stok dikunci)
 *  - cancel()      : batalkan transaksi & kembalikan stok
 *  - adjustStock() : stok masuk / keluar / koreksi manual
 */
class SaleService
{
    public const PAYMENT_METHODS = ['cash', 'card', 'qris', 'transfer'];

    private BaseConnection $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // ------------------------------------------------------------------
    // PENJUALAN
    // ------------------------------------------------------------------
    public function checkout(int $userId, array $in): array
    {
        // ---- 1. rapikan & validasi input ----
        $qtyById = [];
        foreach ((array) ($in['items'] ?? []) as $row) {
            $id  = (int) ($row['id'] ?? 0);
            $qty = (int) ($row['qty'] ?? 0);
            if ($id <= 0 || $qty <= 0 || $qty > 99999) {
                return $this->fail('Data keranjang tidak valid.');
            }
            $qtyById[$id] = ($qtyById[$id] ?? 0) + $qty;
        }
        if (! $qtyById) {
            return $this->fail('Keranjang masih kosong.');
        }
        if (count($qtyById) > 300) {
            return $this->fail('Terlalu banyak jenis barang dalam satu transaksi.');
        }

        $discType = (($in['discount_type'] ?? 'nominal') === 'percent') ? 'percent' : 'nominal';
        $discVal  = max(0.0, (float) ($in['discount_value'] ?? 0));
        if ($discType === 'percent' && $discVal > 100) {
            return $this->fail('Diskon persen tidak boleh lebih dari 100%.');
        }

        $method = (string) ($in['payment_method'] ?? 'cash');
        if (! in_array($method, self::PAYMENT_METHODS, true)) {
            $method = 'cash';
        }
        $paidIn   = (float) ($in['paid_amount'] ?? 0);
        $customer = mb_substr(trim(strip_tags((string) ($in['customer_name'] ?? ''))), 0, 100);
        $notes    = mb_substr(trim(strip_tags((string) ($in['notes'] ?? ''))), 0, 255);

        $taxPct = (float) (new SettingModel())->get('tax_percent', '0');
        $taxPct = min(100.0, max(0.0, $taxPct));

        // ---- 2. proses di dalam transaksi database ----
        $this->db->transBegin();
        try {
            $ids = array_keys($qtyById);
            sort($ids);
            $ph   = implode(',', array_fill(0, count($ids), '?'));
            $rows = $this->db->query(
                "SELECT id, code, name, price, cost_price, stock, is_active
                   FROM products WHERE id IN ($ph) AND deleted_at IS NULL
                  ORDER BY id FOR UPDATE",
                $ids
            )->getResultArray();

            if (count($rows) !== count($ids)) {
                return $this->rollback('Ada produk di keranjang yang sudah dihapus. Muat ulang halaman kasir.');
            }

            $subtotal = 0.0;
            $lines    = [];
            foreach ($rows as $p) {
                $qty = $qtyById[(int) $p['id']];
                if ((int) $p['is_active'] !== 1) {
                    return $this->rollback('Produk "' . $p['name'] . '" sudah tidak aktif.');
                }
                if ((int) $p['stock'] < $qty) {
                    return $this->rollback('Stok "' . $p['name'] . '" tidak cukup (sisa ' . (int) $p['stock'] . ', diminta ' . $qty . ').');
                }
                $price = (float) $p['price'];
                $line  = round($price * $qty);
                $subtotal += $line;
                $lines[] = [
                    'product_id' => (int) $p['id'], 'product_name' => $p['name'], 'product_code' => $p['code'],
                    'price' => $price, 'cost_price' => (float) $p['cost_price'], 'quantity' => $qty, 'subtotal' => $line,
                    'stock_before' => (int) $p['stock'],
                ];
            }

            $discount = $discType === 'percent' ? round($subtotal * $discVal / 100) : round($discVal);
            if ($discount > $subtotal) {
                return $this->rollback('Diskon tidak boleh lebih besar dari subtotal belanja.');
            }
            $tax   = round(($subtotal - $discount) * $taxPct / 100);
            $total = $subtotal - $discount + $tax;

            if ($method === 'cash') {
                $paid = round($paidIn);
                if ($paid < $total) {
                    return $this->rollback('Uang yang dibayarkan kurang ' . rupiah($total - $paid) . '.');
                }
                $change = $paid - $total;
            } else {
                $paid   = $total;
                $change = 0.0;
            }

            // ---- 3. simpan transaksi ----
            $invoice = $this->nextInvoiceNumber();
            $trx     = new TransactionModel();
            $trxId   = $trx->insert([
                'invoice_number'  => $invoice,
                'user_id'         => $userId,
                'customer_name'   => $customer !== '' ? $customer : null,
                'subtotal'        => $subtotal,
                'discount_type'   => $discType,
                'discount_value'  => $discVal,
                'discount_amount' => $discount,
                'tax_type'        => 'percent',
                'tax_value'       => $taxPct,
                'tax_amount'      => $tax,
                'total'           => $total,
                'paid_amount'     => $paid,
                'change_amount'   => $change,
                'payment_method'  => $method,
                'status'          => 'completed',
                'notes'           => $notes !== '' ? $notes : null,
            ]);
            if (! $trxId) {
                throw new \RuntimeException('Gagal menyimpan transaksi.');
            }

            $now      = date('Y-m-d H:i:s');
            $itemRows = [];
            $logRows  = [];
            $stocks   = [];
            foreach ($lines as $l) {
                $itemRows[] = [
                    'transaction_id' => $trxId, 'product_id' => $l['product_id'],
                    'product_name' => $l['product_name'], 'product_code' => $l['product_code'],
                    'price' => $l['price'], 'cost_price' => $l['cost_price'],
                    'quantity' => $l['quantity'], 'subtotal' => $l['subtotal'],
                ];
                $after = $l['stock_before'] - $l['quantity'];
                $this->db->query('UPDATE products SET stock = ?, updated_at = ? WHERE id = ?', [$after, $now, $l['product_id']]);
                $stocks[$l['product_id']] = $after;
                $logRows[] = [
                    'product_id' => $l['product_id'], 'user_id' => $userId, 'type' => 'sale',
                    'quantity' => -$l['quantity'], 'stock_before' => $l['stock_before'], 'stock_after' => $after,
                    'note' => $invoice, 'created_at' => $now,
                ];
            }
            if (! (new TransactionItemModel())->insertBatch($itemRows)) {
                throw new \RuntimeException('Gagal menyimpan item transaksi.');
            }
            $this->db->table('stock_logs')->insertBatch($logRows);

            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            log_message('error', 'Checkout gagal: ' . $e->getMessage());

            return $this->fail('Transaksi gagal disimpan. Coba lagi. (' . $e->getMessage() . ')');
        }

        return [
            'ok' => true, 'id' => (int) $trxId, 'invoice' => $invoice,
            'subtotal' => $subtotal, 'discount' => $discount, 'tax' => $tax,
            'total' => $total, 'paid' => $paid, 'change' => $change, 'stocks' => $stocks,
        ];
    }

    // ------------------------------------------------------------------
    // PEMBATALAN
    // ------------------------------------------------------------------
    public function cancel(int $trxId, int $userId, string $reason): array
    {
        $this->db->transBegin();
        try {
            $trx = $this->db->query('SELECT id, invoice_number, status FROM transactions WHERE id = ? AND deleted_at IS NULL FOR UPDATE', [$trxId])->getRowArray();
            if (! $trx) {
                return $this->rollback('Transaksi tidak ditemukan.');
            }
            if ($trx['status'] !== 'completed') {
                return $this->rollback('Hanya transaksi berstatus "Selesai" yang bisa dibatalkan.');
            }

            $items = $this->db->query('SELECT product_id, quantity FROM transaction_items WHERE transaction_id = ?', [$trxId])->getResultArray();
            $now   = date('Y-m-d H:i:s');
            foreach ($items as $it) {
                $p = $this->db->query('SELECT id, stock FROM products WHERE id = ? FOR UPDATE', [$it['product_id']])->getRowArray();
                if (! $p) {
                    continue;
                }
                $before = (int) $p['stock'];
                $after  = $before + (int) $it['quantity'];
                $this->db->query('UPDATE products SET stock = ?, updated_at = ? WHERE id = ?', [$after, $now, $p['id']]);
                $this->db->table('stock_logs')->insert([
                    'product_id' => $p['id'], 'user_id' => $userId, 'type' => 'cancel',
                    'quantity' => (int) $it['quantity'], 'stock_before' => $before, 'stock_after' => $after,
                    'note' => 'Batal ' . $trx['invoice_number'], 'created_at' => $now,
                ]);
            }

            $this->db->query(
                "UPDATE transactions SET status = 'cancelled', cancelled_at = ?, cancelled_by = ?, cancel_reason = ?, updated_at = ? WHERE id = ?",
                [$now, $userId, mb_substr($reason, 0, 255), $now, $trxId]
            );
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            log_message('error', 'Cancel gagal: ' . $e->getMessage());

            return $this->fail('Pembatalan gagal: ' . $e->getMessage());
        }

        return ['ok' => true, 'invoice' => $trx['invoice_number']];
    }

    // ------------------------------------------------------------------
    // STOK MANUAL
    // ------------------------------------------------------------------
    /** $mode: in (tambah) | out (kurangi) | set (koreksi ke jumlah tertentu) */
    public function adjustStock(int $productId, int $userId, string $mode, int $qty, string $note = ''): array
    {
        if ($qty < 0 || $qty > 9999999) {
            return $this->fail('Jumlah tidak valid.');
        }
        $this->db->transBegin();
        try {
            $p = $this->db->query('SELECT id, name, stock FROM products WHERE id = ? AND deleted_at IS NULL FOR UPDATE', [$productId])->getRowArray();
            if (! $p) {
                return $this->rollback('Produk tidak ditemukan.');
            }
            $before = (int) $p['stock'];
            if ($mode === 'in') {
                $after = $before + $qty; $type = 'in'; $delta = $qty;
            } elseif ($mode === 'out') {
                if ($qty > $before) {
                    return $this->rollback('Jumlah keluar (' . $qty . ') melebihi stok saat ini (' . $before . ').');
                }
                $after = $before - $qty; $type = 'out'; $delta = -$qty;
            } else {
                $after = $qty; $type = 'adjust'; $delta = $qty - $before;
            }
            $now = date('Y-m-d H:i:s');
            $this->db->query('UPDATE products SET stock = ?, updated_at = ? WHERE id = ?', [$after, $now, $productId]);
            $this->db->table('stock_logs')->insert([
                'product_id' => $productId, 'user_id' => $userId, 'type' => $type, 'quantity' => $delta,
                'stock_before' => $before, 'stock_after' => $after,
                'note' => mb_substr(trim($note), 0, 255) ?: null, 'created_at' => $now,
            ]);
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();

            return $this->fail('Gagal mengubah stok: ' . $e->getMessage());
        }

        return ['ok' => true, 'name' => $p['name'], 'before' => $before, 'after' => $after];
    }

    // ------------------------------------------------------------------
    // util
    // ------------------------------------------------------------------
    /** Nomor invoice INV-YYYYMMDD-0001 yang aman walau ada dua kasir bayar bersamaan. */
    private function nextInvoiceNumber(): string
    {
        $date   = date('Y-m-d');
        $prefix = 'INV-' . date('Ymd') . '-';

        // baris awal: lanjutkan dari nomor terbesar yang sudah ada hari ini (jika ada data lama)
        $this->db->query(
            "INSERT IGNORE INTO invoice_counters (counter_date, last_number)
             SELECT ?, COALESCE(MAX(CAST(SUBSTRING_INDEX(invoice_number, '-', -1) AS UNSIGNED)), 0)
               FROM transactions WHERE invoice_number LIKE ?",
            [$date, $prefix . '%']
        );
        $this->db->query('UPDATE invoice_counters SET last_number = LAST_INSERT_ID(last_number + 1) WHERE counter_date = ?', [$date]);
        $n = (int) $this->db->query('SELECT LAST_INSERT_ID() AS n')->getRow()->n;

        return $prefix . str_pad((string) $n, 4, '0', STR_PAD_LEFT);
    }

    private function fail(string $message): array
    {
        return ['ok' => false, 'message' => $message];
    }

    private function rollback(string $message): array
    {
        $this->db->transRollback();

        return $this->fail($message);
    }
}
