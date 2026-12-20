<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tambahan untuk versi lengkap:
 *  - kolom diskon/pajak dalam rupiah + info pembatalan di tabel transactions
 *  - harga modal (cost_price) per item agar laporan laba akurat
 *  - tabel stock_logs (riwayat keluar/masuk stok)
 *  - tabel invoice_counters (nomor invoice anti-kembar)
 * Aman dijalankan di database lama: data lama dihitung ulang otomatis.
 */
class AddPosFeatures extends Migration
{
    public function up()
    {
        $backfill = false;

        // ---------------- transactions ----------------
        if (! $this->db->fieldExists('discount_amount', 'transactions')) {
            $this->forge->addColumn('transactions', [
                'discount_amount' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0, 'after' => 'discount_value'],
            ]);
            $backfill = true;
        }
        if (! $this->db->fieldExists('tax_amount', 'transactions')) {
            $this->forge->addColumn('transactions', [
                'tax_amount' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0, 'after' => 'tax_value'],
            ]);
            $backfill = true;
        }
        if (! $this->db->fieldExists('cancelled_at', 'transactions')) {
            $this->forge->addColumn('transactions', [
                'cancelled_at'  => ['type' => 'DATETIME', 'null' => true],
                'cancelled_by'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'cancel_reason' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            ]);
        }

        // ---------------- transaction_items ----------------
        if (! $this->db->fieldExists('cost_price', 'transaction_items')) {
            $this->forge->addColumn('transaction_items', [
                'cost_price' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0, 'after' => 'price'],
            ]);
            $backfill = true;
        }

        // ---------------- hitung ulang data lama ----------------
        if ($backfill) {
            $this->db->query("UPDATE transactions SET discount_amount = CASE
                    WHEN discount_type = 'percent' THEN ROUND(subtotal * discount_value / 100)
                    ELSE LEAST(discount_value, subtotal) END
                WHERE discount_amount = 0 AND discount_value > 0");
            $this->db->query("UPDATE transactions SET tax_amount = CASE
                    WHEN tax_type = 'percent' THEN ROUND((subtotal - discount_amount) * tax_value / 100)
                    ELSE tax_value END
                WHERE tax_amount = 0 AND tax_value > 0");
            $this->db->query('UPDATE transaction_items ti JOIN products p ON p.id = ti.product_id
                SET ti.cost_price = p.cost_price WHERE ti.cost_price = 0');
        }

        // ---------------- indeks untuk laporan ----------------
        $this->addIndexIfMissing('transactions', 'idx_trx_created', 'created_at');
        $this->addIndexIfMissing('transactions', 'idx_trx_status', 'status');

        // ---------------- stock_logs ----------------
        if (! $this->db->tableExists('stock_logs')) {
            $this->forge->addField([
                'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'product_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
                'user_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'type'         => ['type' => 'ENUM', 'constraint' => ['initial', 'in', 'out', 'adjust', 'sale', 'cancel'], 'default' => 'adjust'],
                'quantity'     => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
                'stock_before' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
                'stock_after'  => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
                'note'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'created_at'   => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('product_id');
            $this->forge->addKey('created_at');
            $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
            $this->forge->createTable('stock_logs');
        }

        // ---------------- invoice_counters ----------------
        if (! $this->db->tableExists('invoice_counters')) {
            $this->forge->addField([
                'counter_date' => ['type' => 'DATE'],
                'last_number'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            ]);
            $this->forge->addKey('counter_date', true);
            $this->forge->createTable('invoice_counters');
        }
    }

    public function down()
    {
        $this->forge->dropTable('invoice_counters', true);
        $this->forge->dropTable('stock_logs', true);

        foreach (['cost_price' => 'transaction_items'] as $col => $table) {
            if ($this->db->fieldExists($col, $table)) {
                $this->forge->dropColumn($table, $col);
            }
        }
        foreach (['discount_amount', 'tax_amount', 'cancelled_at', 'cancelled_by', 'cancel_reason'] as $col) {
            if ($this->db->fieldExists($col, 'transactions')) {
                $this->forge->dropColumn('transactions', $col);
            }
        }
    }

    private function addIndexIfMissing(string $table, string $name, string $column): void
    {
        $exists = $this->db->query("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$name])->getNumRows() > 0;
        if (! $exists) {
            $this->db->query("CREATE INDEX `{$name}` ON `{$table}` (`{$column}`)");
        }
    }
}
