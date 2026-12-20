<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table         = 'settings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['key', 'value', 'description'];
    protected $useTimestamps = true;

    /** key => [nilai awal, keterangan] */
    public const DEFAULTS = [
        'store_name'         => ['Toko Saya', 'Nama toko (tampil di struk & login)'],
        'store_address'      => ['Jl. Contoh No. 1, Jayapura', 'Alamat toko'],
        'store_phone'        => ['0812-3456-7890', 'Nomor telepon / WhatsApp'],
        'receipt_footer'     => ['Terima kasih atas kunjungan Anda', 'Kalimat penutup di struk'],
        'receipt_note'       => ['Barang yang sudah dibeli tidak dapat ditukar/dikembalikan', 'Catatan kecil di bawah struk'],
        'receipt_paper'      => ['80', 'Ukuran struk bawaan: 58, 80, atau a4'],
        'receipt_auto_print' => ['0', 'Cetak struk otomatis setelah bayar (1/0)'],
        'tax_percent'        => ['0', 'Pajak/PPN dalam persen (0 = tanpa pajak)'],
    ];

    private static ?array $cache = null;

    public function allSettings(): array
    {
        if (self::$cache === null) {
            $map = [];
            try {
                foreach ($this->builder()->select('`key`, `value`', false)->get()->getResultArray() as $r) {
                    $map[$r['key']] = $r['value'];
                }
            } catch (\Throwable $e) {
                // tabel belum ada (sebelum migrate) -> pakai nilai bawaan
            }
            self::$cache = $map;
        }

        return self::$cache;
    }

    public function get(string $key, $default = null)
    {
        $all = $this->allSettings();
        if (array_key_exists($key, $all) && $all[$key] !== null) {
            return $all[$key];
        }

        return self::DEFAULTS[$key][0] ?? $default;
    }

    /** Semua pengaturan dengan nilai bawaan sebagai cadangan */
    public function allWithDefaults(): array
    {
        $out = [];
        foreach (self::DEFAULTS as $k => [$v]) {
            $out[$k] = $this->get($k, $v);
        }

        return $out;
    }

    public function setMany(array $data): void
    {
        $now = date('Y-m-d H:i:s');
        foreach ($data as $key => $value) {
            if (! isset(self::DEFAULTS[$key])) {
                continue;
            }
            $exists = $this->builder()->where('key', $key)->countAllResults() > 0;
            if ($exists) {
                $this->builder()->where('key', $key)->update(['value' => (string) $value, 'updated_at' => $now]);
            } else {
                $this->builder()->insert([
                    'key' => $key, 'value' => (string) $value, 'description' => self::DEFAULTS[$key][1],
                    'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        }
        self::$cache = null;
    }
}
