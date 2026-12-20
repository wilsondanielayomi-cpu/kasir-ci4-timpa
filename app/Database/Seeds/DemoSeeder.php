<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/** OPSIONAL - php spark db:seed DemoSeeder -> kategori & produk contoh (hanya jika tabel produk kosong) */
class DemoSeeder extends Seeder
{
    public function run()
    {
        if ($this->db->table('products')->where('deleted_at', null)->countAllResults() > 0) {
            echo "Tabel produk sudah berisi data, DemoSeeder dilewati.\n";
            return;
        }

        $now  = date('Y-m-d H:i:s');
        $cats = ['Makanan', 'Minuman', 'Snack', 'Sembako', 'Kebutuhan Rumah'];
        $catId = [];
        foreach ($cats as $name) {
            $row = $this->db->table('categories')->where('name', $name)->where('deleted_at', null)->get()->getRowArray();
            if ($row) {
                $catId[$name] = (int) $row['id'];
                continue;
            }
            $this->db->table('categories')->insert(['name' => $name, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now]);
            $catId[$name] = (int) $this->db->insertID();
        }

        // [kode, nama, kategori, harga jual, harga modal, stok, min, satuan]
        $items = [
            ['MKN001', 'Indomie Goreng',          'Makanan',  3500,  2800, 120, 20, 'pcs'],
            ['MKN002', 'Indomie Soto',            'Makanan',  3300,  2600, 100, 20, 'pcs'],
            ['MKN003', 'Roti Tawar',              'Makanan', 16000, 13000,  25,  5, 'bks'],
            ['MNM001', 'Aqua 600ml',              'Minuman',  4000,  3000,  96, 24, 'btl'],
            ['MNM002', 'Teh Botol Sosro',         'Minuman',  5500,  4200,  48, 12, 'btl'],
            ['MNM003', 'Kopi Kapal Api Sachet',   'Minuman',  2000,  1500,  80, 20, 'sct'],
            ['SNK001', 'Chitato 68g',             'Snack',   11000,  9000,  30,  6, 'bks'],
            ['SNK002', 'Oreo Original',           'Snack',    9500,  7800,  24,  6, 'bks'],
            ['SMB001', 'Beras Premium 5kg',       'Sembako',  72000, 65000,  15,  5, 'krg'],
            ['SMB002', 'Minyak Goreng 1L',        'Sembako',  18000, 16000,  40, 10, 'btl'],
            ['SMB003', 'Gula Pasir 1kg',          'Sembako',  17500, 15500,  35, 10, 'kg'],
            ['KRT001', 'Sabun Mandi Lifebuoy',    'Kebutuhan Rumah', 4500, 3500, 3, 10, 'pcs'], // sengaja stok menipis
        ];
        foreach ($items as [$code, $name, $cat, $price, $cost, $stock, $min, $unit]) {
            $this->db->table('products')->insert([
                'category_id' => $catId[$cat], 'code' => $code, 'name' => $name,
                'price' => $price, 'cost_price' => $cost, 'stock' => $stock, 'min_stock' => $min,
                'unit' => $unit, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now,
            ]);
            $pid = (int) $this->db->insertID();
            $this->db->table('stock_logs')->insert([
                'product_id' => $pid, 'type' => 'initial', 'quantity' => $stock,
                'stock_before' => 0, 'stock_after' => $stock, 'note' => 'Stok awal (data contoh)', 'created_at' => $now,
            ]);
        }
        echo "Data contoh ditambahkan: " . count($cats) . " kategori, " . count($items) . " produk.\n";
    }
}
