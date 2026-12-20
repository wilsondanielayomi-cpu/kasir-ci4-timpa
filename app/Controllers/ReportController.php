<?php

namespace App\Controllers;

use App\Libraries\XlsxWriter as X;
use App\Models\CategoryModel;
use App\Models\ReportModel;
use App\Models\UserModel;

class ReportController extends BaseController
{
    private const PRESETS = [
        'today'      => 'Hari ini',
        'yesterday'  => 'Kemarin',
        'last7'      => '7 hari terakhir',
        'last30'     => '30 hari terakhir',
        'this_month' => 'Bulan ini',
        'last_month' => 'Bulan lalu',
        'this_year'  => 'Tahun ini',
    ];

    // =====================================================================
    // LAPORAN PENJUALAN
    // =====================================================================
    public function sales()
    {
        [$from, $to, $preset] = $this->range();
        $f = [
            'user_id' => (int) $this->request->getGet('user_id'),
            'payment' => $this->payment(),
        ];
        $days  = (int) ((strtotime($to) - strtotime($from)) / 86400) + 1;
        $group = $days > 92 ? 'month' : 'day';

        $r       = new ReportModel();
        $summary = $r->summary($from, $to, $f);
        $periods = $r->periods($from, $to, $group, $f);
        $byPay   = $r->byPayment($from, $to, $f);
        $byCash  = $r->byCashier($from, $to, $f);
        $top     = $r->topProducts($from, $to, $f);

        if ($this->request->getGet('export') === 'xlsx') {
            return $this->exportSales($from, $to, $f, $summary, $periods, $byPay, $top, $r);
        }

        return view('reports/sales', [
            'title' => 'Laporan Penjualan', 'from' => $from, 'to' => $to, 'preset' => $preset, 'presets' => self::PRESETS,
            'f' => $f, 'group' => $group, 'summary' => $summary, 'periods' => $periods,
            'byPay' => $byPay, 'byCash' => $byCash, 'top' => $top,
            'cashiers' => model(UserModel::class)->orderBy('full_name')->findAll(),
        ]);
    }

    // =====================================================================
    // PRODUK TERJUAL
    // =====================================================================
    public function products()
    {
        [$from, $to, $preset] = $this->range();
        $order = in_array($this->request->getGet('order'), ['qty', 'revenue', 'profit'], true) ? $this->request->getGet('order') : 'qty';
        $rows  = (new ReportModel())->topProducts($from, $to, [], 0, $order);

        if ($this->request->getGet('export') === 'xlsx') {
            $data = [[['v' => 'No', 's' => X::S_HEAD], ['v' => 'Kode', 's' => X::S_HEAD], ['v' => 'Nama Produk', 's' => X::S_HEAD],
                ['v' => 'Qty Terjual', 's' => X::S_HEAD], ['v' => 'Penjualan', 's' => X::S_HEAD], ['v' => 'Modal (HPP)', 's' => X::S_HEAD], ['v' => 'Laba', 's' => X::S_HEAD]]];
            $n = 0;
            $tq = $tr = $tc = $tp = 0;
            foreach ($rows as $p) {
                $data[] = [++$n, $p['code'], $p['name'], $p['qty'], $p['revenue'], $p['cogs'], $p['profit']];
                $tq += $p['qty']; $tr += $p['revenue']; $tc += $p['cogs']; $tp += $p['profit'];
            }
            $data[] = ['', '', ['v' => 'TOTAL', 's' => X::S_BOLD], ['v' => $tq, 's' => X::S_BNUM], ['v' => $tr, 's' => X::S_BNUM], ['v' => $tc, 's' => X::S_BNUM], ['v' => $tp, 's' => X::S_BNUM]];
            $head = $this->sheetHead('LAPORAN PRODUK TERJUAL', $from, $to);

            return $this->xlsx('laporan-produk-terjual', $from, $to, [['Produk Terjual', array_merge($head, $data), [6, 14, 36, 14, 16, 16, 16]]]);
        }

        return view('reports/products', [
            'title' => 'Laporan Produk Terjual', 'from' => $from, 'to' => $to, 'preset' => $preset,
            'presets' => self::PRESETS, 'rows' => $rows, 'order' => $order,
        ]);
    }

    // =====================================================================
    // LAPORAN STOK
    // =====================================================================
    public function stock()
    {
        $f = [
            'category_id' => (int) $this->request->getGet('category_id'),
            'stock'       => in_array($this->request->getGet('stock'), ['low', 'empty'], true) ? $this->request->getGet('stock') : '',
        ];
        $rows = (new ReportModel())->stockReport($f);

        if ($this->request->getGet('export') === 'xlsx') {
            $data = [[['v' => 'Kode', 's' => X::S_HEAD], ['v' => 'Nama Produk', 's' => X::S_HEAD], ['v' => 'Kategori', 's' => X::S_HEAD], ['v' => 'Satuan', 's' => X::S_HEAD],
                ['v' => 'Stok', 's' => X::S_HEAD], ['v' => 'Stok Min', 's' => X::S_HEAD], ['v' => 'Harga Modal', 's' => X::S_HEAD], ['v' => 'Harga Jual', 's' => X::S_HEAD],
                ['v' => 'Nilai Modal', 's' => X::S_HEAD], ['v' => 'Nilai Jual', 's' => X::S_HEAD], ['v' => 'Status', 's' => X::S_HEAD]]];
            $tm = $tj = 0;
            foreach ($rows as $p) {
                $vm = (float) $p['cost_price'] * (int) $p['stock'];
                $vj = (float) $p['price'] * (int) $p['stock'];
                $tm += $vm; $tj += $vj;
                $status = (int) $p['stock'] <= 0 ? 'HABIS' : ((int) $p['stock'] <= (int) $p['min_stock'] ? 'MENIPIS' : 'Aman');
                $data[] = [$p['code'], $p['name'], $p['category_name'] ?? '-', $p['unit'], (int) $p['stock'], (int) $p['min_stock'],
                    (float) $p['cost_price'], (float) $p['price'], $vm, $vj, $status];
            }
            $data[] = ['', '', '', '', '', '', '', ['v' => 'TOTAL', 's' => X::S_BOLD], ['v' => $tm, 's' => X::S_BNUM], ['v' => $tj, 's' => X::S_BNUM], ''];
            $head = [[['v' => 'LAPORAN STOK BARANG', 's' => X::S_TITLE]], [setting('store_name')], [['v' => 'Per tanggal ' . tgl(date('Y-m-d H:i:s')), 's' => X::S_TEXT]], []];

            return $this->xlsxResponse('laporan-stok-' . date('Y-m-d'), [['Stok Barang', array_merge($head, $data), [14, 34, 18, 9, 9, 10, 15, 15, 17, 17, 11]]]);
        }

        return view('reports/stock', [
            'title' => 'Laporan Stok', 'rows' => $rows, 'f' => $f, 'categories' => (new CategoryModel())->activeList(),
        ]);
    }

    // =====================================================================
    // util
    // =====================================================================
    private function range(): array
    {
        $get    = $this->request->getGet();
        $from   = (string) ($get['from'] ?? '');
        $to     = (string) ($get['to'] ?? '');
        $preset = (string) ($get['preset'] ?? '');
        $ok     = static fn (string $d): bool => (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) && strtotime($d) !== false;

        if ($preset === 'custom' && $ok($from) && $ok($to)) {
            if ($from > $to) {
                [$from, $to] = [$to, $from];
            }

            return [$from, $to, 'custom'];
        }

        $today = date('Y-m-d');
        switch ($preset) {
            case 'today':      return [$today, $today, 'today'];
            case 'yesterday':  $y = date('Y-m-d', strtotime('-1 day')); return [$y, $y, 'yesterday'];
            case 'last7':      return [date('Y-m-d', strtotime('-6 days')), $today, 'last7'];
            case 'last30':     return [date('Y-m-d', strtotime('-29 days')), $today, 'last30'];
            case 'last_month': return [date('Y-m-01', strtotime('first day of last month')), date('Y-m-t', strtotime('first day of last month')), 'last_month'];
            case 'this_year':  return [date('Y-01-01'), $today, 'this_year'];
        }

        return [date('Y-m-01'), $today, 'this_month'];
    }

    private function payment(): string
    {
        $p = (string) $this->request->getGet('payment');

        return in_array($p, ['cash', 'card', 'qris', 'transfer'], true) ? $p : '';
    }

    private function sheetHead(string $title, string $from, string $to): array
    {
        return [
            [['v' => $title, 's' => X::S_TITLE]],
            [setting('store_name')],
            ['Periode: ' . tgl($from, false) . ' s/d ' . tgl($to, false)],
            ['Dicetak: ' . tgl(date('Y-m-d H:i:s'))],
            [],
        ];
    }

    private function exportSales(string $from, string $to, array $f, array $s, array $periods, array $byPay, array $top, ReportModel $r)
    {
        $h = static fn (string $t): array => ['v' => $t, 's' => X::S_HEAD];
        $b = static fn ($v): array => ['v' => $v, 's' => X::S_BOLD];
        $bn = static fn ($v): array => ['v' => $v, 's' => X::S_BNUM];

        // --- sheet 1: ringkasan
        $rows = $this->sheetHead('LAPORAN PENJUALAN', $from, $to);
        $rows[] = [$b('Jumlah transaksi'), $s['trx']];
        $rows[] = [$b('Barang terjual (item)'), $s['qty']];
        $rows[] = [$b('Subtotal'), $s['subtotal']];
        $rows[] = [$b('Diskon'), $s['discount']];
        $rows[] = [$b('Pajak'), $s['tax']];
        $rows[] = [$b('TOTAL PENJUALAN'), $bn($s['total'])];
        $rows[] = [$b('Modal barang (HPP)'), $s['cogs']];
        $rows[] = [$b('LABA KOTOR'), $bn($s['profit'])];
        $rows[] = [$b('Rata-rata per transaksi'), round($s['avg'])];
        $rows[] = [];
        $rows[] = [$h('Periode'), $h('Transaksi'), $h('Item'), $h('Subtotal'), $h('Diskon'), $h('Pajak'), $h('Total'), $h('Modal (HPP)'), $h('Laba')];
        foreach ($periods as $p) {
            $rows[] = [$p['label'], $p['trx'], $p['qty'], $p['subtotal'], $p['discount'], $p['tax'], $p['total'], $p['cogs'], $p['profit']];
        }
        $rows[] = [$b('TOTAL'), $bn($s['trx']), $bn($s['qty']), $bn($s['subtotal']), $bn($s['discount']), $bn($s['tax']), $bn($s['total']), $bn($s['cogs']), $bn($s['profit'])];
        $rows[] = [];
        $rows[] = [$h('Metode Bayar'), $h('Transaksi'), $h('Total')];
        foreach ($byPay as $p) {
            $rows[] = [payment_label($p['method']), (int) $p['trx'], (float) $p['total']];
        }

        // --- sheet 2: daftar transaksi
        $tr = $this->sheetHead('DAFTAR TRANSAKSI', $from, $to);
        $tr[] = [$h('No. Invoice'), $h('Tanggal'), $h('Kasir'), $h('Pelanggan'), $h('Metode'), $h('Item'), $h('Subtotal'), $h('Diskon'), $h('Pajak'), $h('Total'), $h('Dibayar'), $h('Kembali'), $h('Laba')];
        foreach ($r->transactions($from, $to, $f) as $t) {
            $tr[] = [$t['invoice_number'], tgl($t['created_at']), $t['cashier_name'] ?? '-', $t['customer_name'] ?: '-', payment_label($t['payment_method']),
                (int) $t['qty'], (float) $t['subtotal'], (float) $t['discount_amount'], (float) $t['tax_amount'], (float) $t['total'],
                (float) $t['paid_amount'], (float) $t['change_amount'], (float) $t['subtotal'] - (float) $t['discount_amount'] - (float) $t['cogs']];
        }

        // --- sheet 3: produk terjual
        $pr = $this->sheetHead('PRODUK TERJUAL', $from, $to);
        $pr[] = [$h('Kode'), $h('Nama Produk'), $h('Qty'), $h('Penjualan'), $h('Modal (HPP)'), $h('Laba')];
        foreach ($r->topProducts($from, $to, $f) as $p) {
            $pr[] = [$p['code'], $p['name'], $p['qty'], $p['revenue'], $p['cogs'], $p['profit']];
        }

        return $this->xlsx('laporan-penjualan', $from, $to, [
            ['Ringkasan', $rows, [26, 12, 10, 16, 14, 14, 16, 16, 16]],
            ['Transaksi', $tr, [22, 18, 18, 18, 18, 8, 14, 12, 12, 14, 14, 12, 14]],
            ['Produk Terjual', $pr, [14, 36, 10, 16, 16, 16]],
        ]);
    }

    private function xlsx(string $base, string $from, string $to, array $sheets)
    {
        return $this->xlsxResponse("{$base}_{$from}_sd_{$to}", $sheets);
    }

    /** @param array<int, array{0:string,1:array,2:array}> $sheets */
    private function xlsxResponse(string $filename, array $sheets)
    {
        if (! X::available()) {
            return redirect()->back()->with('error', 'Ekstensi PHP "zip" belum aktif. Aktifkan extension=zip di php.ini untuk ekspor Excel.');
        }
        $x = new X();
        foreach ($sheets as [$name, $rows, $widths]) {
            $x->addSheet($name, $rows, $widths);
        }

        return $this->response->download($filename . '.xlsx', $x->build());
    }
}
