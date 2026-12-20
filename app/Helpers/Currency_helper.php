<?php

/**
 * Helper umum aplikasi kasir (otomatis dimuat lewat Config\Autoload).
 */

if (! function_exists('rupiah')) {
    function rupiah($number, bool $symbol = true): string
    {
        $n   = (float) $number;
        $neg = round($n) < 0 ? '-' : '';

        return $neg . ($symbol ? 'Rp ' : '') . number_format(abs($n), 0, ',', '.');
    }
}

if (! function_exists('angka')) {
    function angka($number, int $decimals = 0): string
    {
        return number_format((float) $number, $decimals, ',', '.');
    }
}

if (! function_exists('nama_bulan')) {
    function nama_bulan(int $m, bool $short = true): string
    {
        $long  = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $short_ = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        return ($short ? $short_ : $long)[$m] ?? '';
    }
}

if (! function_exists('tgl')) {
    /** 19 Des 2026 14:30  (atau tanpa jam) */
    function tgl($datetime, bool $withTime = true, bool $shortMonth = true): string
    {
        if (empty($datetime)) {
            return '-';
        }
        $ts = is_numeric($datetime) ? (int) $datetime : strtotime((string) $datetime);
        if (! $ts) {
            return '-';
        }
        $s = date('j', $ts) . ' ' . nama_bulan((int) date('n', $ts), $shortMonth) . ' ' . date('Y', $ts);

        return $withTime ? $s . ' ' . date('H:i', $ts) : $s;
    }
}

if (! function_exists('payment_label')) {
    function payment_label(?string $method): string
    {
        return [
            'cash'     => 'Tunai',
            'card'     => 'Kartu Debit/Kredit',
            'qris'     => 'QRIS',
            'transfer' => 'Transfer Bank',
        ][$method ?? ''] ?? ucfirst((string) $method);
    }
}

if (! function_exists('status_badge')) {
    function status_badge(?string $status): string
    {
        $map = [
            'completed' => ['success', 'Selesai'],
            'cancelled' => ['danger', 'Dibatalkan'],
            'pending'   => ['warning', 'Menunggu'],
            'refunded'  => ['secondary', 'Refund'],
        ];
        [$color, $label] = $map[$status ?? ''] ?? ['secondary', (string) $status];

        return '<span class="badge text-bg-' . $color . '">' . esc($label) . '</span>';
    }
}

if (! function_exists('role_label')) {
    function role_label(?string $role): string
    {
        return $role === 'admin' ? 'Admin' : 'Kasir';
    }
}

if (! function_exists('is_admin')) {
    function is_admin(): bool
    {
        return session('role') === 'admin';
    }
}

if (! function_exists('setting')) {
    /** Ambil pengaturan toko, mis. setting('store_name') */
    function setting(string $key, $default = null)
    {
        return (new \App\Models\SettingModel())->get($key, $default);
    }
}

if (! function_exists('menu_active')) {
    function menu_active(string $prefix, bool $exact = false): string
    {
        $uri = trim(uri_string(), '/');
        $hit = $exact ? ($uri === $prefix) : ($uri === $prefix || str_starts_with($uri, $prefix . '/'));

        return $hit ? 'active' : '';
    }
}

if (! function_exists('product_color')) {
    /** Warna pastel konsisten untuk placeholder produk tanpa gambar */
    function product_color(string $seed): string
    {
        $palette = ['#4361ee', '#2ec4b6', '#ff9f1c', '#e76f51', '#8338ec', '#06a77d', '#d62839', '#3a86ff'];

        return $palette[abs(crc32($seed)) % count($palette)];
    }
}
